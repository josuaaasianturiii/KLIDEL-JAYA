<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Patient;
use App\Models\Payment;
use Carbon\Carbon;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class AdminPatientController extends Controller
{
    /**
     * Display a searchable, paginated listing of clinic patients.
     */
    public function index(Request $request): View|JsonResponse
    {
        $search = trim((string) $request->get('q', ''));
        $gender = trim((string) $request->get('gender', ''));

        $query = Patient::with('user')
            ->withCount(['bookings', 'payments'])
            ->latest('id');

        if ($search !== '') {
            $query->where(function ($q) use ($search): void {
                $q->where('full_name', 'like', "%{$search}%")
                    ->orWhere('mrn', 'like', "%{$search}%")
                    ->orWhere('nik', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%")
                    ->orWhereHas('user', fn ($uq) => $uq->where('email', 'like', "%{$search}%"));
            });
        }

        if ($gender !== '') {
            $query->where('gender', $gender);
        }

        $patients = $query->paginate(12)->withQueryString();
        $stats = [
            'total_patients' => Patient::count(),
            'with_account' => Patient::whereNotNull('user_id')->count(),
            'with_bookings' => Patient::has('bookings')->count(),
            'new_this_month' => Patient::whereMonth('created_at', Carbon::now()->month)
                ->whereYear('created_at', Carbon::now()->year)
                ->count(),
        ];

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'patients' => $patients,
                'stats' => $stats,
            ]);
        }

        return view('admin.patients.index', [
            'user' => $this->resolveAdminUser(),
            'patients' => $patients,
            'search' => $search,
            'selectedGender' => $gender,
            'stats' => $stats,
        ]);
    }

    /**
     * Show detailed patient demographics, medical history, bookings, and payments.
     */
    public function show(Request $request, Patient $patient): View|JsonResponse
    {
        $patient->load('user');
        $bookings = Booking::with(['doctor.poli', 'queue', 'medicalRecord'])
            ->where('patient_id', $patient->id)
            ->orderByDesc('booking_date')
            ->orderByDesc('id')
            ->paginate(10, ['*'], 'bookings_page')
            ->withQueryString();
        $payments = Payment::where('patient_id', $patient->id)
            ->orderByDesc('paid_at')
            ->orderByDesc('id')
            ->limit(15)
            ->get();

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'patient' => $patient,
                'bookings' => $bookings,
                'payments' => $payments,
            ]);
        }

        return view('admin.patients.show', [
            'user' => $this->resolveAdminUser(),
            'patient' => $patient,
            'bookings' => $bookings,
            'payments' => $payments,
        ]);
    }

    /**
     * Store a new patient master record.
     */
    public function store(Request $request): RedirectResponse|JsonResponse
    {
        $validated = $this->validatePatient($request);

        if (empty($validated['mrn'])) {
            $validated['mrn'] = $this->generateUniqueMrn();
        }

        $patient = Patient::create($validated);

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => "Data pasien {$patient->full_name} ({$patient->mrn}) berhasil ditambahkan.",
                'patient' => $patient,
            ], 201);
        }

        return redirect()->route('admin.patients.index')
            ->with('success', "Data pasien {$patient->full_name} ({$patient->mrn}) berhasil ditambahkan.");
    }

    /**
     * Update an existing patient master record.
     */
    public function update(Request $request, Patient $patient): RedirectResponse|JsonResponse
    {
        $validated = $this->validatePatient($request, $patient);

        if (empty($validated['mrn'])) {
            $validated['mrn'] = $patient->mrn;
        }

        $patient->update($validated);

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => "Data pasien {$patient->full_name} berhasil diperbarui.",
                'patient' => $patient->fresh(),
            ]);
        }

        $redirectTo = $request->boolean('stay_on_detail')
            ? route('admin.patients.show', $patient)
            : route('admin.patients.index');

        return redirect($redirectTo)
            ->with('success', "Data pasien {$patient->full_name} berhasil diperbarui.");
    }

    /**
     * Delete a patient record only if no bookings or payments reference it.
     */
    public function destroy(Request $request, Patient $patient): RedirectResponse|JsonResponse
    {
        $bookingsCount = $patient->bookings()->count();
        $paymentsCount = $patient->payments()->count();

        if ($bookingsCount > 0 || $paymentsCount > 0) {
            $message = "Pasien {$patient->full_name} tidak dapat dihapus karena memiliki riwayat {$bookingsCount} booking dan {$paymentsCount} pembayaran.";

            if ($request->wantsJson()) {
                return response()->json(['success' => false, 'message' => $message], 422);
            }

            return redirect()->route('admin.patients.index')->with('error', $message);
        }

        $name = $patient->full_name;
        $patient->delete();

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => "Data pasien {$name} berhasil dihapus.",
            ]);
        }

        return redirect()->route('admin.patients.index')
            ->with('success', "Data pasien {$name} berhasil dihapus.");
    }

    /**
     * Validate and normalize patient fields.
     *
     * @return array<string, mixed>
     */
    private function validatePatient(Request $request, ?Patient $patient = null): array
    {
        $mrnRule = ['nullable', 'string', 'max:32', Rule::unique('patients', 'mrn')];
        $nikRule = ['nullable', 'string', 'max:20', Rule::unique('patients', 'nik')];

        if ($patient) {
            $mrnRule = ['nullable', 'string', 'max:32', Rule::unique('patients', 'mrn')->ignore($patient->id)];
            $nikRule = ['nullable', 'string', 'max:20', Rule::unique('patients', 'nik')->ignore($patient->id)];
        }

        $validated = $request->validate([
            'full_name' => ['required', 'string', 'max:255'],
            'mrn' => $mrnRule,
            'nik' => $nikRule,
            'dob' => ['nullable', 'date', 'before_or_equal:today'],
            'gender' => ['nullable', 'string', Rule::in(['Laki-laki', 'Perempuan'])],
            'blood_type' => ['nullable', 'string', Rule::in(['A', 'B', 'AB', 'O', 'A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-'])],
            'phone' => ['nullable', 'string', 'max:30'],
            'address' => ['nullable', 'string', 'max:500'],
            'allergies_text' => ['nullable', 'string', 'max:500'],
            'past_illnesses_text' => ['nullable', 'string', 'max:500'],
            'regular_meds_text' => ['nullable', 'string', 'max:500'],
        ], [
            'full_name.required' => 'Nama lengkap pasien wajib diisi.',
            'mrn.unique' => 'Nomor Rekam Medis (MRN) sudah terdaftar.',
            'nik.unique' => 'NIK sudah terdaftar pada pasien lain.',
            'dob.before_or_equal' => 'Tanggal lahir tidak boleh di masa depan.',
        ]);

        return [
            'full_name' => trim($validated['full_name']),
            'mrn' => ! empty($validated['mrn']) ? trim((string) $validated['mrn']) : null,
            'nik' => ! empty($validated['nik']) ? trim((string) $validated['nik']) : null,
            'dob' => $validated['dob'] ?? null,
            'gender' => $validated['gender'] ?? null,
            'blood_type' => $validated['blood_type'] ?? null,
            'phone' => ! empty($validated['phone']) ? trim((string) $validated['phone']) : null,
            'address' => ! empty($validated['address']) ? trim((string) $validated['address']) : null,
            'allergies' => $this->splitCsv($validated['allergies_text'] ?? null),
            'past_illnesses' => $this->splitCsv($validated['past_illnesses_text'] ?? null),
            'regular_meds' => $this->splitCsv($validated['regular_meds_text'] ?? null),
        ];
    }

    /**
     * Parse a comma-separated string into a clean array of unique non-empty values.
     *
     * @return array<int, string>|null
     */
    private function splitCsv(?string $value): ?array
    {
        if ($value === null || trim($value) === '') {
            return null;
        }

        $items = array_values(array_unique(array_filter(array_map('trim', explode(',', $value)), fn (string $v): bool => $v !== '')));

        return empty($items) ? null : $items;
    }

    /**
     * Generate a unique Medical Record Number (#GM-XXXX).
     */
    private function generateUniqueMrn(): string
    {
        do {
            $mrn = '#GM-'.str_pad((string) random_int(1, 9999), 4, '0', STR_PAD_LEFT);
        } while (Patient::where('mrn', $mrn)->exists());

        return $mrn;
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
