<?php

namespace App\Services;

use App\Models\Booking;
use App\Models\Doctor;
use App\Models\DoctorLeave;
use App\Models\Patient;
use App\Models\Queue;
use App\Models\Schedule;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\ValidationException;

class BookingService
{
    /**
     * Parse and normalize start & end time strings to H:i:s.
     *
     * @return array{jam_mulai: string, jam_selesai: string, display: string}
     */
    public function parseBookingTimes(?string $jamMulai, ?string $jamSelesai, ?string $bookingTime = null): array
    {
        // 1. If explicit jam_mulai and jam_selesai provided
        if (! empty($jamMulai)) {
            $parsedStart = date('H:i:s', strtotime(trim($jamMulai)));

            if (! empty($jamSelesai)) {
                $parsedEnd = date('H:i:s', strtotime(trim($jamSelesai)));
            } else {
                $parsedEnd = date('H:i:s', strtotime('+1 hour', strtotime($parsedStart)));
            }

            if ($parsedEnd <= $parsedStart) {
                throw ValidationException::withMessages([
                    'jam_selesai' => 'Jam selesai harus lebih besar dari jam mulai.',
                ]);
            }

            return [
                'jam_mulai' => $parsedStart,
                'jam_selesai' => $parsedEnd,
                'display' => date('H:i', strtotime($parsedStart)).' - '.date('H:i', strtotime($parsedEnd)),
            ];
        }

        // 2. Parse from booking_time string (e.g. '09:00', '13:00', '13:00 WIB', '09:00 AM', '09:00 - 10:00')
        if (! empty($bookingTime)) {
            $clean = trim(preg_replace('/\s*(WIB|WITA|WIT)\s*/i', '', trim($bookingTime)));

            if (preg_match('/(\d{1,2}:\d{2})\s*(AM|PM)?\s*[-–]\s*(\d{1,2}:\d{2})\s*(AM|PM)?/i', $clean, $m)) {
                $t1 = $m[1].' '.($m[2] ?? '');
                $t2 = $m[3].' '.($m[4] ?? $m[2] ?? '');
                $ts1 = strtotime(trim($t1));
                $ts2 = strtotime(trim($t2));

                if ($ts1 && $ts2) {
                    $parsedStart = date('H:i:s', $ts1);
                    $parsedEnd = date('H:i:s', $ts2);

                    if ($parsedEnd > $parsedStart) {
                        return [
                            'jam_mulai' => $parsedStart,
                            'jam_selesai' => $parsedEnd,
                            'display' => date('H:i', $ts1).' - '.date('H:i', $ts2),
                        ];
                    }
                }
            }

            $ts = strtotime($clean);
            if ($ts !== false) {
                $parsedStart = date('H:i:s', $ts);
                $parsedEnd = date('H:i:s', strtotime('+1 hour', $ts));

                return [
                    'jam_mulai' => $parsedStart,
                    'jam_selesai' => $parsedEnd,
                    'display' => date('H:i', $ts).' - '.date('H:i', strtotime('+1 hour', $ts)),
                ];
            }
        }

        // Default fallback: 09:00 - 10:00
        return [
            'jam_mulai' => '09:00:00',
            'jam_selesai' => '10:00:00',
            'display' => '09:00 - 10:00',
        ];
    }

    /**
     * Match the most appropriate specialist doctor based on patient symptoms using weighted scoring.
     */
    public function matchDoctorBySymptoms(?string $symptoms): ?Doctor
    {
        $q = strtolower(trim((string) $symptoms));
        if ($q === '') {
            return null;
        }

        $rules = [
            'Cardiologist' => [
                'jantung' => 4, 'nyeri dada' => 4, 'dada tertekan' => 4, 'dada sebelah kiri' => 4,
                'dada panas' => 3, 'angina' => 4, 'aritmia' => 4, 'berdebar' => 3, 'debar' => 3,
                'palpitasi' => 3, 'sesak napas' => 3, 'sesak' => 2, 'napas pendek' => 3, 'engap' => 2,
                'ngos-ngosan' => 2, 'susah bernapas' => 3, 'hipertensi' => 3, 'darah tinggi' => 3,
                'tensi tinggi' => 3, 'tensi' => 2, 'darah rendah' => 2, 'hipotensi' => 2,
                'kolesterol' => 3, 'pingsan' => 2, 'keringat dingin' => 2, 'mudah lelah' => 2,
                'dada' => 2,
            ],
            'Neurologist' => [
                'saraf kejepit' => 4, 'saraf' => 4, 'neurologi' => 4, 'stroke' => 4, 'kejang' => 4,
                'epilepsi' => 4, 'vertigo' => 4, 'migrain' => 4, 'pusing berputar' => 4,
                'sakit kepala' => 3, 'kepala berdenyut' => 3, 'kepala berat' => 3, 'kepala' => 2,
                'pusing' => 3, 'puyeng' => 3, 'kesemutan' => 3, 'kebas' => 3, 'baal' => 3,
                'mati rasa' => 3, 'tremor' => 3, 'gemetar' => 3, 'kedutan' => 2, 'pelo' => 4,
                'cadel' => 3, 'lemah sebelah' => 4, 'sempoyongan' => 3, 'insomnia' => 3,
                'susah tidur' => 3, 'gangguan tidur' => 3, 'pelupa' => 2, 'pikun' => 2,
                'mual' => 1, 'demam' => 1,
            ],
            'Orthopedist' => [
                'ortopedi' => 4, 'patah tulang' => 4, 'tulang patah' => 4, 'retak' => 3, 'fraktur' => 4,
                'dislokasi' => 4, 'tulang' => 3, 'sendi' => 3, 'nyeri sendi' => 4, 'radang sendi' => 4,
                'pengapuran' => 3, 'asam urat' => 3, 'rematik' => 3, 'keseleo' => 4, 'terkilir' => 4,
                'salah urat' => 3, 'cedera' => 3, 'lutut' => 3, 'sakit pinggang' => 3, 'pinggang' => 3,
                'nyeri punggung' => 3, 'punggung' => 3, 'boyok' => 3, 'bahu kaku' => 3, 'bahu' => 2,
                'engkel' => 3, 'pergelangan' => 2, 'tumit' => 2, 'otot' => 2, 'kram' => 2,
                'pegal' => 2, 'kaku' => 2, 'bengkak' => 2, 'jatuh' => 2, 'benturan' => 2,
                'nyeri kaki' => 2, 'nyeri tangan' => 2, 'susah jalan' => 2,
            ],
        ];

        $scores = [];
        foreach ($rules as $category => $keywordWeights) {
            $score = 0;
            foreach ($keywordWeights as $kw => $weight) {
                if (str_contains($q, $kw)) {
                    $score += $weight;
                }
            }
            if ($score > 0) {
                $scores[$category] = $score;
            }
        }

        if (! empty($scores)) {
            arsort($scores);
            $bestCategory = array_key_first($scores);

            $matched = Doctor::with(['poli', 'schedules'])
                ->where(function ($query) use ($bestCategory) {
                    $query->whereHas('poli', fn ($p) => $p->where('slug', $bestCategory))
                        ->orWhere('spesialisasi', 'like', '%'.$bestCategory.'%');
                })
                ->first();

            if ($matched) {
                return $matched;
            }
        }

        // Dynamic fallback: match against any doctor's poli/specialty name in database
        $allDoctors = Doctor::with(['poli', 'schedules'])->get();
        foreach ($allDoctors as $doc) {
            $terms = array_filter([
                strtolower((string) $doc->spesialisasi),
                strtolower((string) ($doc->poli?->nama_poli ?? '')),
                strtolower((string) ($doc->poli?->name_en ?? '')),
                strtolower((string) ($doc->poli?->deskripsi ?? '')),
            ]);
            foreach ($terms as $term) {
                if ($term !== '' && str_contains($term, $q)) {
                    return $doc;
                }
            }
        }

        return null;
    }

    /**
     * Validate schedule availability and store consultation booking using database transaction & lock.
     *
     * @param  array<string, mixed>  $data
     *
     * @throws ValidationException
     */
    public function createBooking(array $data, ?User $user = null): Booking
    {
        $doctor = null;
        if (! empty($data['auto_match_doctor']) || empty($data['doctor_id'])) {
            $doctor = $this->matchDoctorBySymptoms($data['symptoms'] ?? null);
        }

        if (! $doctor) {
            $doctorId = (int) ($data['doctor_id'] ?? 1);
            $doctor = Doctor::with(['poli', 'schedules'])->find($doctorId);
        }

        if (! $doctor) {
            $doctor = Doctor::with(['poli', 'schedules'])->first();
            if (! $doctor) {
                throw ValidationException::withMessages([
                    'doctor_id' => 'Data dokter tidak ditemukan.',
                ]);
            }
        }

        $bookingDate = Carbon::parse($data['booking_date'] ?? now()->toDateString())->toDateString();
        $resolved = $this->resolveScheduleAndTimes($doctor, $bookingDate, $data);
        $schedule = $resolved['schedule'];
        $jamMulai = $resolved['jam_mulai'];
        $jamSelesai = $resolved['jam_selesai'];
        $timeDisplay = $resolved['display'];

        // Perform transactional re-check with pessimistic locking
        return DB::transaction(function () use ($data, $doctor, $schedule, $bookingDate, $jamMulai, $jamSelesai, $timeDisplay, $user) {
            // 1. Lock doctor row for race-condition prevention and re-check leave status
            Doctor::where('id', $doctor->id)->lockForUpdate()->first();
            $this->assertDoctorNotOnLeave($doctor, $bookingDate);

            // 4. Resolve Patient
            $patient = null;
            if (! empty($data['patient_id'])) {
                $patient = Patient::find($data['patient_id']);
            }

            if (! $patient && ! empty($data['phone'])) {
                $patient = Patient::firstOrCreate(
                    ['phone' => $data['phone']],
                    [
                        'mrn' => '#GM-'.fake()->unique()->numerify('####'),
                        'full_name' => $data['patient_name'] ?? ($user?->name ?? 'Pasien'),
                        'user_id' => $user?->id,
                    ]
                );
            }

            if (! $patient) {
                $patient = Patient::firstOrCreate(
                    ['full_name' => $data['patient_name'] ?? ($user?->name ?? 'Pasien')],
                    [
                        'mrn' => '#GM-'.fake()->unique()->numerify('####'),
                        'phone' => '0812-0000-0000',
                        'user_id' => $user?->id,
                    ]
                );
            }

            $bookingCode = $data['booking_code'] ?? ('BK-'.now()->format('Ymd').'-'.strtoupper(substr(uniqid(), -4)));
            $amount = (float) ($data['total_amount'] ?? ($doctor->price_num ?? 180000.00));
            $slotDisplay = $timeDisplay;

            $booking = Booking::create([
                'booking_code' => $bookingCode,
                'patient_id' => $patient->id,
                'doctor_id' => $doctor->id,
                'schedule_id' => $schedule?->id,
                'booking_date' => $bookingDate,
                'booking_time' => $slotDisplay,
                'jam_mulai' => $jamMulai,
                'jam_selesai' => $jamSelesai,
                'booking_source' => $data['booking_source'] ?? 'online',
                'symptoms' => $data['symptoms'] ?? 'Pemeriksaan konsultasi',
                'duration' => $data['duration'] ?? '1 - 3 Hari',
                'severity' => $data['severity'] ?? 'Sedang',
                'notes' => $data['notes'] ?? null,
                'status' => $data['status'] ?? 'confirmed',
                'tariff_plan' => $data['tariff_plan'] ?? 'consultation_only',
                'total_amount' => $amount,
                'payment_status' => $data['payment_status'] ?? 'unpaid',
            ]);

            // Create Daily Queue per Doctor
            $prefix = $this->resolveQueuePrefix($doctor->id);
            $queueCount = Queue::whereDate('queue_date', $bookingDate)
                ->whereHas('booking', fn ($q) => $q->where('doctor_id', $doctor->id))
                ->count();
            $queue = Queue::create([
                'booking_id' => $booking->id,
                'queue_number' => $prefix.'-'.str_pad((string) ($queueCount + 1), 2, '0', STR_PAD_LEFT),
                'queue_date' => $bookingDate,
                'time_slot' => $slotDisplay,
                'status' => $booking->payment_status === 'paid' ? 'completed' : 'waiting',
            ]);

            return $booking->load(['patient', 'doctor.poli', 'queue', 'schedule']);
        });
    }

    /**
     * Cancel an existing booking, freeing up the schedule slot.
     */
    public function cancelBooking(Booking $booking, ?User $user = null): Booking
    {
        // Authorization check: Admin can cancel any booking; patient can cancel their own
        if ($user && ! $user->isAdmin()) {
            $patient = Patient::where('user_id', $user->id)->first();
            if ($booking->patient_id !== $patient?->id && $booking->patient?->phone !== $user->phone) {
                abort(403, 'Anda tidak memiliki hak untuk membatalkan booking ini.');
            }
        }

        $booking->update([
            'status' => 'cancelled',
        ]);

        if ($booking->queue) {
            $booking->queue->update(['status' => 'cancelled']);
        }

        return $booking;
    }

    /**
     * Reschedule an existing booking to a new date/time with collision & schedule checks.
     *
     * @param  array<string, mixed>  $data
     *
     * @throws ValidationException
     */
    public function rescheduleBooking(Booking $booking, array $data, ?User $user = null): Booking
    {
        if ($user && ! $user->isAdmin()) {
            $patient = Patient::where('user_id', $user->id)->first();
            if ($booking->patient_id !== $patient?->id && $booking->patient?->phone !== $user->phone) {
                abort(403, 'Anda tidak memiliki hak untuk mengubah jadwal booking ini.');
            }
        }

        if (in_array($booking->status, ['completed', 'cancelled', 'batal'], true)) {
            throw ValidationException::withMessages([
                'booking' => 'Booking yang sudah selesai atau dibatalkan tidak dapat diubah jadwalnya.',
            ]);
        }

        $doctor = Doctor::with('schedules')->findOrFail($booking->doctor_id);
        $bookingDate = Carbon::parse($data['booking_date'])->toDateString();
        $resolved = $this->resolveScheduleAndTimes($doctor, $bookingDate, $data);
        $schedule = $resolved['schedule'];
        $jamMulai = $resolved['jam_mulai'];
        $jamSelesai = $resolved['jam_selesai'];
        $slotDisplay = $resolved['display'];

        return DB::transaction(function () use ($booking, $doctor, $schedule, $bookingDate, $jamMulai, $jamSelesai, $slotDisplay) {
            Doctor::where('id', $doctor->id)->lockForUpdate()->first();

            $booking->update([
                'schedule_id' => $schedule?->id ?? $booking->schedule_id,
                'booking_date' => $bookingDate,
                'booking_time' => $slotDisplay,
                'jam_mulai' => $jamMulai,
                'jam_selesai' => $jamSelesai,
            ]);

            if ($booking->queue) {
                $booking->queue->update([
                    'queue_date' => $bookingDate,
                    'time_slot' => $slotDisplay,
                ]);
            }

            return $booking->fresh(['doctor', 'queue', 'patient']);
        });
    }

    /**
     * Validate booking date rules and resolve schedule + time slots:
     * - Today (H-0): Clinic queue mode (no hourly slot selection).
     * - H+1 & H+2: Rejected because hourly booking requires at least 3 days advance notice (H-3).
     * - H+3 to H+14: Hourly booking mode with practice-hour validation.
     *
     * @param  array<string, mixed>  $data
     * @return array{schedule: ?Schedule, jam_mulai: string, jam_selesai: string, display: string}
     */
    private function resolveScheduleAndTimes(Doctor $doctor, string $bookingDate, array $data): array
    {
        $today = Carbon::today()->toDateString();
        $minHourlyDate = Carbon::today()->addDays(3)->toDateString();
        $maxBookingDate = Carbon::today()->addDays(14)->toDateString();

        if ($bookingDate < $today) {
            throw ValidationException::withMessages([
                'booking_date' => 'Tanggal booking tidak boleh di masa lalu (sudah terlewati).',
            ]);
        }

        if ($bookingDate > $today && $bookingDate < $minHourlyDate) {
            throw ValidationException::withMessages([
                'booking_date' => 'Booking per jam hanya tersedia minimal 3 hari sebelum kedatangan (H-3). Untuk hari ini, gunakan Antrean Klinik.',
            ]);
        }

        if ($bookingDate > $maxBookingDate) {
            throw ValidationException::withMessages([
                'booking_date' => 'Tanggal booking maksimal 14 hari ke depan.',
            ]);
        }

        $this->assertDoctorNotOnLeave($doctor, $bookingDate);

        $dateCarbon = Carbon::parse($bookingDate);
        $dayName = $dateCarbon->translatedFormat('l');
        $englishDay = $dateCarbon->format('l');

        /** @var Schedule|null $schedule */
        $schedule = $doctor->schedules->first(function (Schedule $s) use ($dayName, $englishDay) {
            return $s->appliesToDay($dayName) || $s->appliesToDay($englishDay);
        }) ?: Schedule::where('doctor_id', $doctor->id)->first();

        if ($bookingDate === $today) {
            $schedStart = ($schedule && ! empty($schedule->jam_mulai))
                ? date('H:i:s', strtotime($schedule->jam_mulai))
                : '08:00:00';
            $schedEnd = ($schedule && ! empty($schedule->jam_selesai))
                ? date('H:i:s', strtotime($schedule->jam_selesai))
                : '20:00:00';

            return [
                'schedule' => $schedule,
                'jam_mulai' => $schedStart,
                'jam_selesai' => $schedEnd,
                'display' => 'Antrean Klinik',
            ];
        }

        $times = $this->parseBookingTimes(
            $data['jam_mulai'] ?? null,
            $data['jam_selesai'] ?? null,
            $data['booking_time'] ?? null
        );
        $jamMulai = $times['jam_mulai'];
        $jamSelesai = $times['jam_selesai'];
        $display = ! empty($data['booking_time']) ? (string) $data['booking_time'] : $times['display'];

        if ($schedule && ! empty($schedule->jam_mulai) && ! empty($schedule->jam_selesai)) {
            $schedStart = date('H:i:s', strtotime($schedule->jam_mulai));
            $schedEnd = date('H:i:s', strtotime($schedule->jam_selesai));

            if ($jamMulai < $schedStart || $jamSelesai > $schedEnd) {
                throw ValidationException::withMessages([
                    'jam_mulai' => 'Jam booking ('.substr($jamMulai, 0, 5).' - '.substr($jamSelesai, 0, 5).') berada di luar jam praktik dokter ('.substr($schedStart, 0, 5).' - '.substr($schedEnd, 0, 5).').',
                ]);
            }
        }

        return [
            'schedule' => $schedule,
            'jam_mulai' => $jamMulai,
            'jam_selesai' => $jamSelesai,
            'display' => $display,
        ];
    }

    /**
     * Resolve the daily queue prefix letter for a doctor.
     */
    private function resolveQueuePrefix(int $doctorId): string
    {
        return match ($doctorId) {
            1 => 'B',
            2 => 'A',
            3 => 'C',
            default => chr(65 + (($doctorId - 1) % 26)),
        };
    }

    /**
     * Build calendar events & daily queue overview for a doctor or all doctors on a specific date.
     *
     * @return array<string, mixed>
     */
    public function getCalendarData(?int $doctorId = null, ?string $date = null, ?User $viewer = null): array
    {
        $targetDate = $date ? Carbon::parse($date)->toDateString() : now()->toDateString();
        $doctorsQuery = Doctor::with(['poli', 'schedules']);

        if ($doctorId) {
            $doctorsQuery->where('id', $doctorId);
        }

        $doctors = $doctorsQuery->get();

        $isStaff = $viewer ? ($viewer->isAdmin() || $viewer->isApoteker() || $viewer->isDoctor()) : false;
        $viewerPatientIds = ($viewer && ! $isStaff && Schema::hasTable('patients'))
            ? Patient::where('user_id', $viewer->id)->pluck('id')->all()
            : [];

        // Fetch bookings for the date with queue info
        $bookingsQuery = Booking::with(['patient', 'doctor.poli', 'queue'])
            ->whereDate('booking_date', $targetDate)
            ->orderBy('jam_mulai')
            ->orderBy('id');

        if ($doctorId) {
            $bookingsQuery->where('doctor_id', $doctorId);
        }

        $rawBookings = $bookingsQuery->get();

        // Summarize daily queue counts & queue progression per doctor
        $dailyQueues = [];
        foreach ($doctors as $doc) {
            $docBookings = $rawBookings->where('doctor_id', $doc->id)->values();
            $activeBookings = $docBookings->filter(fn (Booking $b) => ! in_array(strtolower((string) $b->status), ['cancelled', 'batal'], true));
            $cancelledCount = $docBookings->count() - $activeBookings->count();

            $byHour = [];
            foreach ($activeBookings as $b) {
                $hourKey = $b->jam_mulai
                    ? substr((string) $b->jam_mulai, 0, 2).':00'
                    : substr((string) ($b->booking_time ?? '09:00'), 0, 5);
                $byHour[$hourKey] = ($byHour[$hourKey] ?? 0) + 1;
            }

            $waitingBookings = $activeBookings->filter(function (Booking $b): bool {
                $qs = strtolower((string) ($b->queue?->status ?? 'waiting'));

                return $qs === 'waiting' && strtolower((string) $b->status) !== 'completed';
            });
            $inProgressBookings = $activeBookings->filter(fn (Booking $b): bool => strtolower((string) ($b->queue?->status ?? '')) === 'in_progress');
            $completedBookings = $activeBookings->filter(fn (Booking $b): bool => strtolower((string) ($b->queue?->status ?? '')) === 'completed' || strtolower((string) $b->status) === 'completed');

            $currentQueueNumber = $inProgressBookings->first()?->queue?->queue_number;
            $lastCompletedQueueNumber = $completedBookings->last()?->queue?->queue_number;
            $lastQueueNumber = $activeBookings->filter(fn (Booking $b): bool => ! empty($b->queue?->queue_number))->last()?->queue?->queue_number;

            if ($currentQueueNumber) {
                $progressLabel = "Sedang dilayani: {$currentQueueNumber}";
            } elseif ($completedBookings->isNotEmpty() && $waitingBookings->isEmpty() && $lastCompletedQueueNumber) {
                $progressLabel = "Selesai s/d {$lastCompletedQueueNumber}";
            } elseif ($completedBookings->isNotEmpty() && $lastCompletedQueueNumber) {
                $nextWaiting = $waitingBookings->first()?->queue?->queue_number;
                $progressLabel = $nextWaiting
                    ? "Selesai {$lastCompletedQueueNumber} · Lanjut {$nextWaiting}"
                    : "Selesai s/d {$lastCompletedQueueNumber}";
            } elseif ($activeBookings->isNotEmpty()) {
                $progressLabel = $lastQueueNumber
                    ? "Terdaftar s/d {$lastQueueNumber} (Menunggu)"
                    : "{$activeBookings->count()} pasien menunggu";
            } else {
                $progressLabel = 'Belum ada antrean';
            }

            $totalQueueRows = Queue::whereDate('queue_date', $targetDate)
                ->whereHas('booking', fn ($q) => $q->where('doctor_id', $doc->id))
                ->count();
            $prefix = $this->resolveQueuePrefix($doc->id);

            $bookingsList = $docBookings->map(function (Booking $b) use ($doc, $isStaff, $viewerPatientIds): array {
                $isOwn = ! empty($viewerPatientIds) && in_array($b->patient_id, $viewerPatientIds, true);
                $displayName = $this->formatQueueDisplayName($b->patient?->full_name, $isStaff || $isOwn);
                $rawStatus = strtolower((string) ($b->status ?? 'confirmed'));
                $queueStatus = strtolower((string) ($b->queue?->status ?? ($rawStatus === 'completed' ? 'completed' : ($rawStatus === 'cancelled' || $rawStatus === 'batal' ? 'cancelled' : 'waiting'))));

                return [
                    'id' => $b->id,
                    'doctor_id' => $doc->id,
                    'doctor_name' => $doc->nama_dokter,
                    'queue_number' => $b->queue?->queue_number ?: '-',
                    'display_name' => $displayName,
                    'is_own' => $isOwn,
                    'booking_time' => $b->booking_time ?: ($b->jam_mulai ? substr((string) $b->jam_mulai, 0, 5) : '-'),
                    'jam_mulai' => $b->jam_mulai,
                    'jam_selesai' => $b->jam_selesai,
                    'status' => $rawStatus,
                    'queue_status' => $queueStatus,
                ];
            })->values()->all();

            $dailyQueues[$doc->id] = [
                'doctor_id' => $doc->id,
                'doctor_name' => $doc->nama_dokter,
                'active_count' => $activeBookings->count(),
                'total_count' => $docBookings->count(),
                'waiting_count' => $waitingBookings->count(),
                'in_progress_count' => $inProgressBookings->count(),
                'completed_count' => $completedBookings->count(),
                'cancelled_count' => $cancelledCount,
                'current_queue_number' => $currentQueueNumber,
                'last_completed_queue_number' => $lastCompletedQueueNumber,
                'last_queue_number' => $lastQueueNumber,
                'queue_progress_label' => $progressLabel,
                'next_queue_number' => $prefix.'-'.str_pad((string) ($totalQueueRows + 1), 2, '0', STR_PAD_LEFT),
                'bookings_list' => $bookingsList,
                'by_hour' => $byHour,
            ];
        }

        // Mask sensitive clinical/contact fields for other patients when viewed by a patient account
        $bookings = $rawBookings->map(function (Booking $b) use ($isStaff, $viewerPatientIds): array {
            $isOwn = ! empty($viewerPatientIds) && in_array($b->patient_id, $viewerPatientIds, true);
            $canSeeFull = $isStaff || $isOwn;
            $displayName = $this->formatQueueDisplayName($b->patient?->full_name, $canSeeFull);

            $row = $b->toArray();
            $row['booking_date'] = Carbon::parse($b->booking_date)->toDateString();
            $row['display_name'] = $displayName;
            $row['is_own'] = $isOwn;

            if (! $canSeeFull) {
                $row['booking_code'] = null;
                $row['symptoms'] = null;
                $row['notes'] = null;
                $row['patient'] = [
                    'id' => $b->patient_id,
                    'full_name' => $displayName,
                ];
            }

            return $row;
        })->values()->all();

        $leavesByDoctor = $this->getDoctorLeavesForDate($targetDate);

        return [
            'date' => $targetDate,
            'doctors' => $doctors,
            'bookings' => $bookings,
            'daily_queues' => $dailyQueues,
            'doctor_leaves' => $leavesByDoctor,
        ];
    }

    /**
     * Format a patient name for calendar queue display while respecting privacy rules.
     */
    private function formatQueueDisplayName(?string $fullName, bool $canSeeFull): string
    {
        $clean = trim((string) $fullName);
        if ($clean === '') {
            return 'Pasien';
        }

        if ($canSeeFull) {
            return $clean;
        }

        $parts = preg_split('/\s+/', $clean) ?: [];
        if (count($parts) <= 1) {
            return $parts[0];
        }

        $first = array_shift($parts);
        $lastInitial = strtoupper(mb_substr((string) end($parts), 0, 1));

        return "{$first} {$lastInitial}.";
    }

    /**
     * Get doctor leave records keyed by doctor ID for a specific date.
     *
     * @return array<int, array{doctor_id: int, leave_date: string, reason: string}>
     */
    public function getDoctorLeavesForDate(string $targetDate): array
    {
        if (! Schema::hasTable('doctor_leaves')) {
            return [];
        }

        $leavesByDoctor = [];
        $leaves = DoctorLeave::whereDate('leave_date', $targetDate)->get();
        foreach ($leaves as $leave) {
            $leavesByDoctor[$leave->doctor_id] = [
                'doctor_id' => $leave->doctor_id,
                'leave_date' => Carbon::parse($leave->leave_date)->toDateString(),
                'reason' => $leave->reason ?: 'Dokter sedang izin/cuti',
            ];
        }

        return $leavesByDoctor;
    }

    /**
     * Ensure the selected doctor is not on leave on the given booking date.
     *
     * @throws ValidationException
     */
    private function assertDoctorNotOnLeave(Doctor $doctor, string $bookingDate): void
    {
        if (! Schema::hasTable('doctor_leaves')) {
            return;
        }

        $leave = DoctorLeave::where('doctor_id', $doctor->id)
            ->whereDate('leave_date', $bookingDate)
            ->first();

        if (! $leave) {
            return;
        }

        $formattedDate = Carbon::parse($bookingDate)->locale('id')->translatedFormat('d M Y');
        $reasonSuffix = ! empty($leave->reason) ? " ({$leave->reason})" : '';

        throw ValidationException::withMessages([
            'doctor_id' => "{$doctor->nama_dokter} sedang izin/cuti pada tanggal {$formattedDate}{$reasonSuffix} dan tidak dapat dipesan.",
        ]);
    }
}
