<?php

namespace App\Http\Controllers;

use App\Models\Doctor;
use App\Models\Schedule;
use Carbon\Carbon;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class AdminScheduleController extends Controller
{
    /**
     * Valid day labels accepted for clinic schedules.
     *
     * @var array<int, string>
     */
    private const ALLOWED_DAYS = [
        'Senin',
        'Selasa',
        'Rabu',
        'Kamis',
        'Jumat',
        'Sabtu',
        'Minggu',
        'Senin - Jumat',
        'Senin - Sabtu',
        'Setiap Hari',
    ];

    /**
     * Display weekly practice schedules for all doctors.
     */
    public function index(Request $request): View|JsonResponse
    {
        $doctorId = $request->get('doctor_id');
        $hariFilter = trim((string) $request->get('hari', ''));

        $query = Schedule::with(['doctor.poli'])
            ->withCount('bookings')
            ->orderBy('doctor_id')
            ->orderBy('id');

        if (! empty($doctorId) && is_numeric($doctorId)) {
            $query->where('doctor_id', (int) $doctorId);
        }

        if ($hariFilter !== '') {
            $query->where('hari', $hariFilter);
        }

        $schedules = $query->paginate(15)->withQueryString();
        $doctors = Doctor::with('poli')->orderBy('nama_dokter')->get();

        $stats = [
            'total_schedules' => Schedule::count(),
            'doctors_scheduled' => Schedule::distinct('doctor_id')->count('doctor_id'),
            'total_quota' => (int) Schedule::sum('kuota'),
        ];

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'schedules' => $schedules,
                'stats' => $stats,
            ]);
        }

        return view('admin.schedules.index', [
            'user' => $this->resolveAdminUser(),
            'schedules' => $schedules,
            'doctors' => $doctors,
            'allowedDays' => self::ALLOWED_DAYS,
            'selectedDoctorId' => $doctorId,
            'selectedHari' => $hariFilter,
            'stats' => $stats,
        ]);
    }

    /**
     * Store a new practice schedule for a doctor.
     */
    public function store(Request $request): RedirectResponse|JsonResponse
    {
        $validated = $this->validateSchedule($request);

        $duplicateExists = Schedule::where('doctor_id', $validated['doctor_id'])
            ->where('hari', $validated['hari'])
            ->exists();

        if ($duplicateExists) {
            throw ValidationException::withMessages([
                'hari' => 'Jadwal untuk dokter dan hari tersebut sudah terdaftar. Silakan ubah jadwal yang ada.',
            ]);
        }

        $schedule = Schedule::create($validated);
        $schedule->load('doctor');

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => "Jadwal {$schedule->doctor?->nama_dokter} ({$schedule->hari}) berhasil ditambahkan.",
                'schedule' => $schedule,
            ], 201);
        }

        return redirect()->route('admin.schedules.index')
            ->with('success', "Jadwal {$schedule->doctor?->nama_dokter} ({$schedule->hari}) berhasil ditambahkan.");
    }

    /**
     * Update an existing doctor practice schedule.
     */
    public function update(Request $request, Schedule $schedule): RedirectResponse|JsonResponse
    {
        $validated = $this->validateSchedule($request);

        $duplicateExists = Schedule::where('doctor_id', $validated['doctor_id'])
            ->where('hari', $validated['hari'])
            ->where('id', '!=', $schedule->id)
            ->exists();

        if ($duplicateExists) {
            throw ValidationException::withMessages([
                'hari' => 'Jadwal lain untuk dokter dan hari tersebut sudah terdaftar.',
            ]);
        }

        $schedule->update($validated);
        $schedule->load('doctor');

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => "Jadwal {$schedule->doctor?->nama_dokter} ({$schedule->hari}) berhasil diperbarui.",
                'schedule' => $schedule,
            ]);
        }

        return redirect()->route('admin.schedules.index')
            ->with('success', "Jadwal {$schedule->doctor?->nama_dokter} ({$schedule->hari}) berhasil diperbarui.");
    }

    /**
     * Delete a schedule if no active upcoming bookings reference it.
     */
    public function destroy(Request $request, Schedule $schedule): RedirectResponse|JsonResponse
    {
        $activeBookingsCount = $schedule->bookings()
            ->whereNotIn('status', ['cancelled', 'batal'])
            ->whereDate('booking_date', '>=', Carbon::today())
            ->count();

        if ($activeBookingsCount > 0) {
            $message = "Jadwal tidak dapat dihapus karena masih memiliki {$activeBookingsCount} booking aktif mendatang.";

            if ($request->wantsJson()) {
                return response()->json(['success' => false, 'message' => $message], 422);
            }

            return redirect()->route('admin.schedules.index')->with('error', $message);
        }

        $label = ($schedule->doctor?->nama_dokter ?? 'Dokter')." ({$schedule->hari})";
        $schedule->delete();

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => "Jadwal {$label} berhasil dihapus.",
            ]);
        }

        return redirect()->route('admin.schedules.index')
            ->with('success', "Jadwal {$label} berhasil dihapus.");
    }

    /**
     * Validate incoming schedule fields.
     *
     * @return array{doctor_id: int, hari: string, jam_mulai: string, jam_selesai: string, kuota: int}
     */
    private function validateSchedule(Request $request): array
    {
        $validated = $request->validate([
            'doctor_id' => ['required', 'integer', 'exists:doctors,id'],
            'hari' => ['required', 'string', Rule::in(self::ALLOWED_DAYS)],
            'jam_mulai' => ['required', 'date_format:H:i'],
            'jam_selesai' => ['required', 'date_format:H:i', 'after:jam_mulai'],
            'kuota' => ['required', 'integer', 'min:1', 'max:200'],
        ], [
            'doctor_id.required' => 'Dokter wajib dipilih.',
            'hari.in' => 'Pilihan hari praktik tidak valid.',
            'jam_mulai.date_format' => 'Format jam mulai harus HH:MM (contoh: 08:00).',
            'jam_selesai.after' => 'Jam selesai harus lebih akhir dari jam mulai.',
            'kuota.min' => 'Kuota minimal 1 pasien.',
        ]);

        return [
            'doctor_id' => (int) $validated['doctor_id'],
            'hari' => (string) $validated['hari'],
            'jam_mulai' => (string) $validated['jam_mulai'],
            'jam_selesai' => (string) $validated['jam_selesai'],
            'kuota' => (int) $validated['kuota'],
        ];
    }

    /**
     * Build sidebar user metadata for admin views.
     *
     * @return array{name: string, email: string, phone: string, avatar_url: string, role: string, initials: string, is_logged_in: bool, is_admin: bool}
     */
    private function resolveAdminUser(): array
    {
        $admin = Auth::user();

        return [
            'name' => $admin?->name ?? 'Administrator',
            'email' => $admin?->email ?? 'admin@aihealth.com',
            'phone' => $admin?->phone ?? '',
            'avatar_url' => $admin?->avatar_url ?? '',
            'role' => $admin?->isApoteker() ? 'Apoteker' : 'Administrator',
            'initials' => $admin ? $admin->initials : 'AD',
            'is_logged_in' => true,
            'is_admin' => true,
        ];
    }
}
