<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Doctor;
use App\Models\DoctorLeave;
use App\Models\MedicalRecord;
use App\Models\Obat;
use App\Models\Patient;
use App\Models\Queue;
use App\Models\Schedule;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\ValidationException;

class DoctorController extends Controller
{
    /**
     * Resolve the current authenticated doctor model.
     */
    private function resolveCurrentDoctor(): ?Doctor
    {
        /** @var User|null $authUser */
        $authUser = Auth::user();

        if (! $authUser) {
            return null;
        }

        // 1. Direct relationship user_id
        $doctor = Doctor::with('poli')
            ->where('user_id', $authUser->id)
            ->first();

        // 2. Fallback matching doctor name
        if (! $doctor && ! empty($authUser->name)) {
            $cleanName = trim(str_replace(
                ['Dr. ', ', Sp.S', ', Sp.JP', ', Sp.OT'],
                '',
                $authUser->name
            ));

            $doctor = Doctor::with('poli')
                ->where('nama_dokter', 'like', '%'.$cleanName.'%')
                ->first();
        }

        // 3. Fallback matching email prefix
        if (! $doctor && ! empty($authUser->email)) {
            $prefix = explode('@', $authUser->email)[0];

            $doctor = Doctor::with('poli')
                ->where('nama_dokter', 'like', '%'.$prefix.'%')
                ->first();
        }

        return $doctor;
    }

    /**
     * Get queues & patient cases STRICTLY for the specified doctor.
     * Enforces privacy: doctors can NEVER see other doctors' queues or patients!
     *
     * @return array<string, mixed>
     */
    private function getDoctorQueues(Doctor $doctor): array
    {
        $queues = [];

        if (Schema::hasTable('queues')) {
            $dbQueues = Queue::with([
                'booking.patient',
                'booking.doctor',
                'booking.medicalRecord',
            ])
                ->whereHas('booking', function ($q) use ($doctor) {
                    $q->where('doctor_id', $doctor->id);
                })
                ->orderBy('id', 'asc')
                ->get();

            foreach ($dbQueues as $dbQueue) {
                $qKey = 'Q-'.str_pad(
                    (string) $dbQueue->id,
                    3,
                    '0',
                    STR_PAD_LEFT
                );

                $booking = $dbQueue->booking;
                $patient = $booking?->patient;

                // STRICT PRIVACY RULE:
                // Doctor can ONLY see medical history examined by THIS doctor!
                $patientHistory = [];

                if ($patient) {
                    $pastRecords = MedicalRecord::whereHas(
                        'booking',
                        function ($q) use ($patient, $doctor) {
                            $q->where('patient_id', $patient->id)
                                ->where('doctor_id', $doctor->id)
                                ->where('status', 'completed');
                        }
                    )
                        ->with('booking.doctor')
                        ->latest('id')
                        ->get();

                    foreach ($pastRecords as $rec) {
                        $medsList = '';

                        if (
                            ! empty($rec->plan['medications'])
                            && is_array($rec->plan['medications'])
                        ) {
                            $medsList = collect(
                                $rec->plan['medications']
                            )->pluck('name')->implode(', ');
                        } elseif (! empty($rec->plan['clinical_action'])) {
                            $medsList = $rec->plan['clinical_action'];
                        }

                        $patientHistory[] = [
                            'date' => $rec->created_at
                                ? $rec->created_at->format('d M Y')
                                : now()->format('d M Y'),

                            'doctor' => $doctor->nama_dokter.' ('.
                                ($doctor->poli?->nama_poli ?? $doctor->spesialisasi).
                                ')',

                            'diagnosis' => $rec->assessmen['primary_diagnosis']
                                ?? 'Pemeriksaan Klinis',

                            'therapy' => $medsList
                                ?: 'Terapi simtomatik & observasi',
                        ];
                    }
                }

                $rec = $booking?->medicalRecord;
                $soap = null;

                if ($rec) {
                    $soap = [
                        'subjective' => $rec->subjective
                            ?? $booking?->symptoms
                            ?? '',

                        'objective' => $rec->objective ?? [],

                        'assessment' => $rec->assessmen ?? [],

                        'plan' => $rec->plan ?? [],
                    ];
                }

                $queues[$qKey] = [
                    'id' => $qKey,
                    'db_id' => $dbQueue->id,
                    'booking_id' => $booking?->id,
                    'queue_no' => $dbQueue->queue_number,
                    'time_slot' => $dbQueue->time_slot ?? '09:00 AM',
                    'status' => $dbQueue->status,

                    'patient' => [
                        'id' => 'P-'.($patient?->id ?? $dbQueue->id),
                        'mrn' => $patient?->mrn
                            ?? '#GM-0'.($patient?->id ?? $dbQueue->id),

                        'nik' => $patient?->nik
                            ?? '31710'.str_pad(
                                (string) $dbQueue->id,
                                11,
                                '0',
                                STR_PAD_LEFT
                            ),

                        'name' => $patient?->full_name ?? 'Pasien',

                        'initials' => strtoupper(
                            substr($patient?->full_name ?? 'P', 0, 1).
                            substr(
                                trim(
                                    strstr($patient?->full_name ?? ' P', ' ')
                                    ?: 'P'
                                ),
                                1,
                                1
                            )
                        ),

                        'age' => $patient?->dob
                            ? Carbon::parse($patient->dob)->age.' tahun'
                            : '32 tahun',

                        'dob' => $patient?->dob
                            ? Carbon::parse($patient->dob)->isoFormat('D MMMM Y')
                            : '12 Juni 1994',

                        'gender' => $patient?->gender ?? 'Perempuan',
                        'blood_type' => $patient?->blood_type ?? 'B+',
                        'phone' => $patient?->phone ?? '+62 812-9988-7766',
                        'address' => $patient?->address ?? 'Jakarta Selatan',
                        'allergies' => $patient?->allergies ?? [],
                        'past_illnesses' => $patient?->past_illnesses ?? [],
                        'regular_meds' => $patient?->regular_meds ?? [],
                    ],

                    'complaint' => [
                        'symptoms' => $booking?->symptoms ?? 'Konsultasi keluhan umum',
                        'duration' => $booking?->duration ?? '1 - 3 Hari',
                        'severity' => $booking?->severity ?? 'Sedang',
                        'notes' => $booking?->notes
                            ?? 'Pendaftaran konsultasi online',
                    ],

                    'soap' => $soap,
                    'history' => $patientHistory,
                ];
            }
        }

        return $queues;
    }

    /**
     * Display the Doctor Portal Dashboard (4 Use Cases).
     */
    public function index(Request $request): View
    {
        /** @var User|null $authUser */
        $authUser = Auth::user();

        $doctorModel = $this->resolveCurrentDoctor();
        if (! $doctorModel) {
            abort(403, 'Akun Anda belum terhubung dengan profil dokter di klinik.');
        }

        $doctor = [
            'id' => $doctorModel?->id ?? 1,

            'name' => $doctorModel?->nama_dokter
                ?? ($authUser?->name ?? 'Dr. Dokter Spesialis'),

            'specialty' => $doctorModel?->poli?->nama_poli
                ? 'Poli '.$doctorModel->poli->nama_poli
                : ($doctorModel?->spesialisasi ?? 'Dokter Spesialis'),

            'hospital' => 'Klinik Maristella',

            'initials' => $authUser ? $authUser->initials : ($doctorModel?->initials ?: 'DR'),

            'email' => $authUser?->email
                ?? ($doctorModel?->user?->email ?? 'dokter@aihealth.com'),

            'role' => 'Dokter Spesialis',
            'image' => $authUser?->avatar_url ?: ($doctorModel?->image ?: 'images/doctors/doctor-1.png'),

            'is_doctor' => true,
        ];

        $queues = $this->getDoctorQueues($doctorModel);
        $hasRealQueues = ! empty($queues);

        if (! $hasRealQueues) {
            $queues['Q-NONE'] = [
                'id' => 'Q-NONE',
                'db_id' => 0,
                'booking_id' => null,
                'queue_no' => '00',
                'time_slot' => '-',
                'status' => 'waiting',

                'patient' => [
                    'id' => 'P-0',
                    'mrn' => '#GM-0000',
                    'nik' => '-',
                    'name' => 'Belum Ada Antrean',
                    'initials' => '--',
                    'age' => '-',
                    'dob' => '-',
                    'gender' => '-',
                    'blood_type' => '-',
                    'phone' => '-',
                    'address' => '-',
                    'allergies' => [],
                    'past_illnesses' => [],
                    'regular_meds' => [],
                ],

                'complaint' => [
                    'symptoms' => 'Belum ada antrean pasien untuk jadwal Anda hari ini.',
                    'duration' => '-',
                    'severity' => '-',
                    'notes' => '',
                ],

                'soap' => null,
                'history' => [],
            ];
        }

        // Selected active queue for examination
        $activeQueueId = $request->get('queue_id');

        if (! $activeQueueId || ! isset($queues[$activeQueueId])) {
            $waitingQueue = collect($queues)->firstWhere('status', 'waiting')
                ?: collect($queues)->firstWhere('status', 'in_progress');

            $activeQueueId = $waitingQueue['id']
                ?? (array_key_last($queues) ?: array_key_first($queues));
        }

        $activeQueue = $queues[$activeQueueId];

        // Summary Statistics
        $totalPatients = $hasRealQueues ? count($queues) : 0;

        $waitingCount = $hasRealQueues
            ? count(array_filter(
                $queues,
                fn ($q) => $q['status'] === 'waiting'
            ))
            : 0;

        $inProgressCount = $hasRealQueues
            ? count(array_filter(
                $queues,
                fn ($q) => $q['status'] === 'in_progress'
            ))
            : 0;

        $completedCount = $hasRealQueues
            ? count(array_filter(
                $queues,
                fn ($q) => $q['status'] === 'completed'
            ))
            : 0;

        // Riwayat Pasien Saya (strictly scoped to this doctor)
        $completedDoctorBookings = Booking::with(['patient', 'medicalRecord'])
            ->where('doctor_id', $doctorModel->id)
            ->where('status', 'completed')
            ->latest('booking_date')
            ->latest('id')
            ->get();

        $doctorPatients = $completedDoctorBookings
            ->filter(fn (Booking $b) => $b->patient !== null)
            ->groupBy('patient_id')
            ->map(function ($group) {
                /** @var Booking $latest */
                $latest = $group->first();
                $p = $latest->patient;
                $rec = $latest->medicalRecord;
                $meds = is_array($rec?->plan['medications'] ?? null) ? $rec->plan['medications'] : [];

                return [
                    'id' => $p->id,
                    'mrn' => $p->mrn ?? '#GM-0'.$p->id,
                    'name' => $p->full_name,
                    'gender' => $p->gender ?? '-',
                    'age' => $p->dob ? Carbon::parse($p->dob)->age.' tahun' : '-',
                    'phone' => $p->phone ?? '-',
                    'visit_count' => $group->count(),
                    'last_visit' => $latest->booking_date ? Carbon::parse($latest->booking_date)->locale('id')->translatedFormat('d M Y') : '-',
                    'last_diagnosis' => $rec?->assessmen['primary_diagnosis'] ?? 'Pemeriksaan Klinis',
                    'last_therapy' => count($meds) > 0
                        ? collect($meds)->pluck('name')->implode(', ')
                        : ($rec?->plan['clinical_action'] ?? 'Konsultasi & edukasi medis'),
                ];
            })
            ->values();

        // Jadwal Praktik, Booking Mendatang & Izin Dokter
        $doctorSchedules = Schedule::where('doctor_id', $doctorModel->id)->get();
        $upcomingBookings = Booking::with(['patient', 'queue'])
            ->where('doctor_id', $doctorModel->id)
            ->whereDate('booking_date', '>=', Carbon::today())
            ->whereNotIn('status', ['cancelled', 'batal'])
            ->orderBy('booking_date')
            ->orderBy('jam_mulai')
            ->get();

        $calendarStart = Carbon::today()->startOfMonth()->subDays(7);
        $calendarEnd = Carbon::today()->endOfMonth()->addDays(14);
        $calendarBookings = Booking::with(['patient', 'queue'])
            ->where('doctor_id', $doctorModel->id)
            ->whereBetween('booking_date', [$calendarStart->toDateString(), $calendarEnd->toDateString()])
            ->whereNotIn('status', ['cancelled', 'batal'])
            ->orderBy('booking_date')
            ->orderBy('jam_mulai')
            ->get();

        $calendarBookingsByDate = $calendarBookings
            ->groupBy(fn (Booking $b) => Carbon::parse($b->booking_date)->toDateString())
            ->map(function ($group) {
                return $group->map(function (Booking $b) {
                    $p = $b->patient;
                    $q = $b->queue;
                    $dateStr = Carbon::parse($b->booking_date)->toDateString();
                    $createdSameDay = $b->created_at && Carbon::parse($b->created_at)->toDateString() === $dateStr;
                    $status = $q?->status ?? $b->status ?? 'pending';

                    return [
                        'id' => $b->id,
                        'queue_db_id' => $q?->id,
                        'queue_key' => $q ? 'Q-'.str_pad((string) $q->id, 3, '0', STR_PAD_LEFT) : null,
                        'queue_no' => $q?->queue_number ?? '-',
                        'patient_name' => $p?->full_name ?? $b->patient_name ?? 'Pasien',
                        'age' => $p?->dob ? Carbon::parse($p->dob)->age : null,
                        'gender' => $p?->gender ?? '-',
                        'time_slot' => substr((string) ($b->jam_mulai ?? '09:00'), 0, 5).' - '.substr((string) ($b->jam_selesai ?? '10:00'), 0, 5),
                        'complaint' => $b->complaint ?? 'Konsultasi medis',
                        'status' => $status,
                        'is_prebooked' => ! $createdSameDay,
                        'booking_date' => $dateStr,
                    ];
                })->values();
            });

        $doctorLeaves = Schema::hasTable('doctor_leaves')
            ? DoctorLeave::where('doctor_id', $doctorModel->id)
                ->whereDate('leave_date', '>=', Carbon::today())
                ->orderBy('leave_date')
                ->get()
            : collect();

        $doctorLeavesByDate = $doctorLeaves->keyBy(fn (DoctorLeave $l) => Carbon::parse($l->leave_date)->toDateString())
            ->map(fn (DoctorLeave $l) => [
                'id' => $l->id,
                'leave_date' => Carbon::parse($l->leave_date)->toDateString(),
                'reason' => $l->reason,
            ]);

        // Rekap Jasa & Statistik Medis (CliniQ Overview)
        $allDoctorBookings = Booking::where('doctor_id', $doctorModel->id)
            ->whereNotIn('status', ['cancelled', 'batal'])
            ->get();
        $totalAppointments = $allDoctorBookings->count();
        $completedTotal = $completedDoctorBookings->count();
        $completionRate = $totalAppointments > 0 ? round(($completedTotal / $totalAppointments) * 100, 1) : 0.0;
        $withMedicineCount = $completedDoctorBookings->filter(fn (Booking $b) => ($b->tariff_plan ?? '') === 'with_medicine')->count();
        $consultOnlyCount = $completedTotal - $withMedicineCount;
        $totalDoctorFee = $completedDoctorBookings->sum(function (Booking $b) use ($doctorModel) {
            return (float) ($b->medicalRecord?->plan['consultation_fee'] ?? $doctorModel->price_num ?? 180000);
        });
        $monthlyTargetFee = max(5000000, (int) (ceil(max($totalDoctorFee, 1) / 1000000) * 1000000));

        $dailyTrend = collect(range(6, 0))->map(function (int $daysAgo) use ($allDoctorBookings) {
            $d = Carbon::today()->subDays($daysAgo)->locale('id');
            $ds = $d->toDateString();

            return [
                'label' => $d->translatedFormat('d M'),
                'count' => $allDoctorBookings->filter(fn (Booking $b) => $b->booking_date && Carbon::parse($b->booking_date)->toDateString() === $ds)->count(),
            ];
        })->values();

        $weekStart = Carbon::today()->startOfWeek();
        $weeklyBars = collect(range(0, 6))->map(function (int $offset) use ($weekStart, $allDoctorBookings) {
            $d = $weekStart->copy()->addDays($offset)->locale('id');
            $ds = $d->toDateString();
            $cnt = $allDoctorBookings->filter(fn (Booking $b) => $b->booking_date && Carbon::parse($b->booking_date)->toDateString() === $ds)->count();

            return [
                'day' => $d->translatedFormat('D'),
                'count' => $cnt,
                'is_today' => $d->isToday(),
            ];
        })->values();

        $weeklyCapacity = max(1, (int) ($doctorSchedules->sum('kuota') ?: 30));
        $weeklyBookedCount = $weeklyBars->sum('count');
        $occupancyPercent = min(100, (int) round(($weeklyBookedCount / $weeklyCapacity) * 100));

        return view('doctor.dashboard', [
            'doctor' => $doctor,
            'queues' => $queues,
            'activeQueue' => $activeQueue,
            'activeQueueId' => $activeQueueId,
            'doctorPatients' => $doctorPatients,
            'doctorSchedules' => $doctorSchedules,
            'upcomingBookings' => $upcomingBookings,
            'calendarBookingsByDate' => $calendarBookingsByDate,
            'doctorLeaves' => $doctorLeaves,
            'doctorLeavesByDate' => $doctorLeavesByDate,
            'medicalStats' => [
                'total_appointments' => $totalAppointments,
                'completed_total' => $completedTotal,
                'completion_rate' => $completionRate,
                'with_medicine' => $withMedicineCount,
                'consultation_only' => $consultOnlyCount,
                'total_fee' => $totalDoctorFee,
                'monthly_target_fee' => $monthlyTargetFee,
                'daily_trend' => $dailyTrend,
                'weekly_bars' => $weeklyBars,
                'weekly_booked_count' => $weeklyBookedCount,
                'weekly_capacity' => $weeklyCapacity,
                'occupancy_percent' => $occupancyPercent,
                'recent_records' => $completedDoctorBookings->take(10),
            ],

            'stats' => [
                'total' => $totalPatients,
                'waiting' => $waitingCount,
                'in_progress' => $inProgressCount,
                'completed' => $completedCount,
            ],
        ]);
    }

    /**
     * Store a leave/off-duty date for the authenticated doctor.
     */
    public function storeLeave(Request $request): RedirectResponse|JsonResponse
    {
        $doctorModel = $this->resolveCurrentDoctor();
        if (! $doctorModel) {
            abort(403, 'Akun Anda belum terhubung dengan profil dokter di klinik.');
        }

        $validated = $request->validate([
            'leave_date' => ['required', 'date', 'after_or_equal:today'],
            'reason' => ['nullable', 'string', 'max:255'],
        ], [
            'leave_date.required' => 'Tanggal izin wajib dipilih.',
            'leave_date.after_or_equal' => 'Tanggal izin tidak boleh di masa lalu.',
        ]);

        $leaveDate = Carbon::parse($validated['leave_date'])->toDateString();

        $leave = DoctorLeave::updateOrCreate(
            [
                'doctor_id' => $doctorModel->id,
                'leave_date' => $leaveDate,
            ],
            [
                'reason' => ! empty($validated['reason']) ? trim((string) $validated['reason']) : 'Izin tidak dapat praktik',
            ]
        );

        $formatted = Carbon::parse($leaveDate)->translatedFormat('d M Y');
        $message = "Izin praktik pada {$formatted} berhasil disimpan. Pasien tidak dapat memesan Anda pada tanggal tersebut.";

        if ($request->wantsJson()) {
            return response()->json(['success' => true, 'message' => $message, 'leave' => $leave], 201);
        }

        return redirect()->route('doctor.dashboard', ['menu' => 'leave'])->with('success', $message);
    }

    /**
     * Remove a scheduled doctor leave.
     */
    public function destroyLeave(Request $request, DoctorLeave $leave): RedirectResponse|JsonResponse
    {
        $doctorModel = $this->resolveCurrentDoctor();
        if (! $doctorModel || $leave->doctor_id !== $doctorModel->id) {
            abort(403, 'Anda tidak berwenang menghapus jadwal izin ini.');
        }

        $leave->delete();

        if ($request->wantsJson()) {
            return response()->json(['success' => true, 'message' => 'Izin praktik berhasil dibatalkan.']);
        }

        return redirect()->route('doctor.dashboard', ['menu' => 'leave'])
            ->with('success', 'Izin praktik berhasil dibatalkan. Jadwal kembali tersedia untuk pasien.');
    }

    /**
     * Terima Permintaan & Mulai Periksa Pasien
     * (Logika Langkah 2: Dokter menerima permintaan dan memeriksa pasien).
     */
    public function startExam(Request $request, string $queueId): RedirectResponse|JsonResponse
    {
        $doctorModel = $this->resolveCurrentDoctor();
        if (! $doctorModel) {
            abort(403, 'Akun Anda belum terhubung dengan profil dokter di klinik.');
        }

        $queues = $this->getDoctorQueues($doctorModel);

        if (! isset($queues[$queueId])) {
            if ($request->wantsJson()) {
                return response()->json(['success' => false, 'message' => 'Data antrean tidak ditemukan.'], 404);
            }

            return back()->with('error', 'Data antrean tidak ditemukan atau bukan wewenang Anda.');
        }

        $queueData = $queues[$queueId];

        if (! empty($queueData['db_id'])) {
            Queue::where('id', $queueData['db_id'])->update(['status' => 'in_progress']);
        }

        if (! empty($queueData['booking_id'])) {
            Booking::where('id', $queueData['booking_id'])->update(['status' => 'in_progress']);
        }

        $patientName = $queueData['patient']['name'] ?? 'Pasien';

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => "Pemeriksaan pasien {$patientName} dimulai.",
                'queue_id' => $queueId,
                'status' => 'in_progress',
            ]);
        }

        return redirect()->route('doctor.dashboard', ['queue_id' => $queueId])
            ->with('success', "Permintaan diterima! Anda sedang memeriksa pasien {$patientName}.");
    }

    /**
     * Save SOAP Medical Record & Complete Examination
     * (Logika Langkah 3: Dokter membuat ACC pemeriksaan & teruskan resep ke Apoteker).
     */
    public function saveSoap(
        Request $request,
        string $queueId
    ): RedirectResponse|JsonResponse {
        $validated = $request->validate([
            'subjective' => ['required', 'string'],
            'bp' => ['nullable', 'string'],
            'hr' => ['nullable', 'string'],
            'rr' => ['nullable', 'string'],
            'temp' => ['nullable', 'string'],
            'spo2' => ['nullable', 'string'],
            'weight' => ['nullable', 'string'],
            'height' => ['nullable', 'string'],
            'physical_exam' => ['nullable', 'string'],
            'primary_diagnosis' => ['required', 'string'],
            'secondary_diagnosis' => ['nullable', 'string'],
            'clinical_notes' => ['nullable', 'string'],
            'therapy_plan' => ['nullable', 'string'],
            'medications_json' => ['nullable', 'string'],
            'return_date' => ['nullable', 'string'],
            'consultation_fee' => ['nullable', 'numeric', 'min:0'],
        ]);

        $doctorModel = $this->resolveCurrentDoctor();
        if (! $doctorModel) {
            abort(403, 'Akun Anda belum terhubung dengan profil dokter di klinik.');
        }

        $queues = $this->getDoctorQueues($doctorModel);

        if (! isset($queues[$queueId])) {
            return back()->with(
                'error',
                'Data antrean tidak ditemukan atau bukan wewenang Anda.'
            );
        }

        if (($queues[$queueId]['status'] ?? '') === 'completed') {
            return redirect()
                ->route('doctor.dashboard', ['queue_id' => $queueId])
                ->with('error', 'Pemeriksaan pasien ini sudah selesai dan terkunci.');
        }

        // Parse medication lines or structured medications_json into structured array
        $meds = [];
        $totalMedCost = 0;

        $decision = $request->input('service_decision', $request->input('needs_medicine'));
        $forceConsultOnly = in_array($decision, ['no', '0', 'consultation_only', 'konsul_saja'], true);

        if (! $forceConsultOnly && $request->filled('medications_json')) {
            $parsed = json_decode($request->input('medications_json'), true);
            if (is_array($parsed) && count($parsed) > 0) {
                foreach ($parsed as $p) {
                    $kode = $p['kode_obat'] ?? '';
                    $name = $p['name'] ?? 'Obat';
                    $qty = (int) ($p['quantity'] ?? $p['qty'] ?? 1);
                    $dose = $p['dose'] ?? '1 tablet';
                    $freq = $p['frequency'] ?? '3x1 sehari sesudah makan';
                    $notes = $p['notes'] ?? '';
                    $satuan = $p['satuan'] ?? 'Strip';

                    $obatDb = null;
                    if ($kode) {
                        $obatDb = Obat::where('kode_obat', $kode)->first();
                    }
                    if (! $obatDb && $name) {
                        $cleanName = trim(explode('—', $name)[0]);
                        $obatDb = Obat::where('nama_obat', 'like', "%{$cleanName}%")->first();
                    }

                    if ($obatDb && $obatDb->stok < $qty) {
                        throw ValidationException::withMessages([
                            'medications_json' => "Stok obat {$obatDb->nama_obat} tidak mencukupi (tersedia: {$obatDb->stok}, diminta: {$qty}).",
                        ]);
                    }

                    $itemHarga = isset($p['harga']) && (float) $p['harga'] > 0
                        ? (float) $p['harga']
                        : ((float) ($obatDb?->harga ?? 2000));

                    $subtotal = $qty * $itemHarga;
                    $totalMedCost += $subtotal;

                    $meds[] = [
                        'obat_id' => $obatDb?->id ?? ($p['obat_id'] ?? null),
                        'kode_obat' => $obatDb?->kode_obat ?? $kode,
                        'name' => $obatDb?->nama_obat ?? $name,
                        'satuan' => $obatDb?->satuan ?? $satuan,
                        'deskripsi' => $obatDb?->deskripsi ?? ($p['deskripsi'] ?? ''),
                        'harga' => $itemHarga,
                        'quantity' => $qty,
                        'dose' => $dose,
                        'frequency' => $freq,
                        'subtotal' => $subtotal,
                        'notes' => $notes,
                    ];
                }
            }
        }

        if (! $forceConsultOnly && empty($meds) && ! empty($validated['therapy_plan'])) {
            $lines = explode("\n", trim($validated['therapy_plan']));

            foreach ($lines as $line) {
                if (trim($line)) {
                    $cleanLine = trim($line);
                    $freq = '3x1 sehari sesudah makan';
                    $dose = '1 tablet';

                    if (preg_match('/(1x1|2x1|3x1|4x1[^\n\r\)]*)/i', $cleanLine, $fMatches)) {
                        $freq = trim($fMatches[1]);
                    }

                    $itemHarga = 2000;
                    $qty = 10;
                    $subtotal = $qty * $itemHarga;
                    $totalMedCost += $subtotal;

                    $meds[] = [
                        'name' => $cleanLine,
                        'dose' => $dose,
                        'frequency' => $freq,
                        'quantity' => $qty,
                        'harga' => $itemHarga,
                        'subtotal' => $subtotal,
                        'notes' => '',
                    ];
                }
            }
        }

        $hasMedicine = ! empty($meds) && ! $forceConsultOnly;
        $consultationFee = $request->filled('consultation_fee')
            ? (float) $validated['consultation_fee']
            : (float) ($doctorModel?->price_num ?? 180000.00);
        $totalAmount = $hasMedicine ? ($consultationFee + $totalMedCost) : $consultationFee;

        $soapData = [
            'subjective' => $validated['subjective'],

            'objective' => [
                'bp' => $validated['bp'] ?? '120/80',
                'hr' => $validated['hr'] ?? '80',
                'rr' => $validated['rr'] ?? '18',
                'temp' => $validated['temp'] ?? '36.5',
                'spo2' => $validated['spo2'] ?? '99',
                'weight' => $validated['weight'] ?? '',
                'height' => $validated['height'] ?? '',
                'physical_exam' => $validated['physical_exam'] ?? 'Dalam batas normal.',
            ],

            'assessment' => [
                'primary_diagnosis' => $validated['primary_diagnosis'],
                'secondary_diagnosis' => $validated['secondary_diagnosis'] ?? '',
                'clinical_notes' => $validated['clinical_notes'] ?? '',
            ],

            'plan' => [
                'medications' => $meds,
                'clinical_action' => $validated['therapy_plan'] ?? ($hasMedicine ? 'Pemberian terapi farmasi klinik.' : 'Konsultasi dan edukasi medis pasien tanpa resep obat.'),
                'return_date' => $validated['return_date'] ?? '14 hari ke depan',
                'prescription_status' => $hasMedicine ? 'perlu_diproses' : 'tidak_ada_resep',
                'prescribed_at' => now()->toIso8601String(),
                'doctor_acc' => true,
                'doctor_acc_at' => now()->format('Y-m-d H:i'),
                'doctor_name' => $doctorModel?->nama_dokter,
                'tariff_plan' => $hasMedicine ? 'with_medicine' : 'consultation_only',
                'consultation_fee' => $consultationFee,
                'medicine_cost' => $totalMedCost,
                'total_amount' => $totalAmount,
            ],
        ];

        // Update database booking & queue
        $booking = null;

        if (! empty($queues[$queueId]['booking_id'])) {
            $booking = Booking::with('patient')
                ->find($queues[$queueId]['booking_id']);
        }

        if (! $booking && session('current_booking_id')) {
            $booking = Booking::with('patient')
                ->find(session('current_booking_id'));
        }

        if ($booking) {
            MedicalRecord::updateOrCreate(
                ['booking_id' => $booking->id],
                [
                    'subjective' => $validated['subjective'],
                    'objective' => $soapData['objective'],
                    'assessmen' => $soapData['assessment'],
                    'plan' => $soapData['plan'],
                ]
            );

            $booking->update([
                'status' => 'completed',
                'tariff_plan' => $hasMedicine ? 'with_medicine' : 'consultation_only',
                'total_amount' => $totalAmount,
                'payment_status' => $booking->payment_status ?: 'unpaid',
            ]);

            Queue::where('booking_id', $booking->id)
                ->update(['status' => 'completed']);

            if (! empty($queues[$queueId]['db_id'])) {
                Queue::where('id', $queues[$queueId]['db_id'])
                    ->update(['status' => 'completed']);
            }

            session()->put('last_examined_booking_id', $booking->id);
            session()->put('last_examined_doctor_id', $doctorModel->id);
            session()->put(
                'last_examined_doctor_name',
                $doctorModel->nama_dokter
            );
            session()->put(
                'last_examined_patient',
                $booking->patient?->full_name
                    ?? $queues[$queueId]['patient']['name']
            );
            session()->put('last_examined_at', now()->toIso8601String());
            session()->forget('just_paid_booking_id');
        }

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'ACC Pemeriksaan & Rekam Medis SOAP berhasil disimpan untuk pasien '.
                    $queues[$queueId]['patient']['name'].($hasMedicine ? '. Rikues resep obat telah masuk ke Apoteker.' : '.'),
                'queue_id' => $queueId,
            ]);
        }

        return redirect()
            ->route('doctor.dashboard', ['queue_id' => $queueId])
            ->with(
                'success',
                'ACC Pemeriksaan & Rekam Medis SOAP untuk '.
                $queues[$queueId]['patient']['name'].
                ' berhasil disimpan'.($hasMedicine ? ' dan rikues daftar obat diteruskan ke Apoteker.' : '.')
            );
    }

    /**
     * Search medicines from the existing obats table.
     * This endpoint is read-only for doctors.
     */
    public function searchObat(Request $request): JsonResponse
    {
        $search = trim($request->query('q', ''));

        // Require at least 2 characters
        if (strlen($search) < 2) {
            return response()->json([]);
        }

        $obats = Obat::query()
            ->where('is_active', true)
            ->where(function ($query) use ($search) {
                $query->where('nama_obat', 'like', "%{$search}%")
                    ->orWhere('kode_obat', 'like', "%{$search}%")
                    ->orWhere('kategori', 'like', "%{$search}%");
            })
            ->orderBy('nama_obat')
            ->limit(10)
            ->get([
                'id',
                'kode_obat',
                'nama_obat',
                'kategori',
                'satuan',
                'harga',
                'stok',
                'deskripsi',
            ]);

        return response()->json($obats);
    }

    /**
     * Return lightweight queue summary for real-time polling in doctor dashboard.
     */
    public function queueSummary(): JsonResponse
    {
        $doctorModel = $this->resolveCurrentDoctor();
        if (! $doctorModel) {
            return response()->json(['total_count' => 0, 'waiting_count' => 0, 'in_progress_count' => 0], 403);
        }

        $waitingCount = Queue::whereHas('booking', fn ($q) => $q->where('doctor_id', $doctorModel->id))
            ->where('status', 'waiting')
            ->count();
        $inProgressCount = Queue::whereHas('booking', fn ($q) => $q->where('doctor_id', $doctorModel->id))
            ->where('status', 'in_progress')
            ->count();
        $totalCount = Queue::whereHas('booking', fn ($q) => $q->where('doctor_id', $doctorModel->id))->count();

        return response()->json([
            'total_count' => $totalCount,
            'waiting_count' => $waitingCount,
            'in_progress_count' => $inProgressCount,
        ]);
    }
}
