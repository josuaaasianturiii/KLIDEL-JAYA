<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    /**
     * Display the login view.
     */
    public function showLoginForm(): View|RedirectResponse
    {
        if (Auth::check()) {
            /** @var User $user */
            $user = Auth::user();

            if ($user->isAdmin()) {
                return redirect()->route('admin.dashboard');
            }

            if ($user->isDoctor()) {
                return redirect()->route('doctor.dashboard');
            }

            if ($user->isApoteker()) {
                return redirect()->route('apoteker.dashboard');
            }

            return redirect()->route('patient.dashboard');
        }

        return view('auth.login', [
            'initialRole' => request('role', 'user'),
        ]);
    }

    /**
     * Display the dedicated doctor login view.
     */
    public function showDoctorLoginForm(): View|RedirectResponse
    {
        if (Auth::check()) {
            return Auth::user()->isDoctor()
                ? redirect()->route('doctor.dashboard')
                : redirect()->route('patient.dashboard');
        }

        return view('auth.login', ['initialRole' => 'doctor']);
    }

    /**
     * Display the patient registration view.
     */
    public function showRegisterForm(): View|RedirectResponse
    {
        if (Auth::check()) {
            return redirect()->route('patient.dashboard');
        }

        return view('auth.register');
    }

    /**
     * Register a new patient user and create their linked Patient record.
     */
    public function register(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'phone' => ['required', 'string', 'max:30'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ]);

        $user = DB::transaction(function () use ($validated) {
            $newUser = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'phone' => $validated['phone'],
                'password' => Hash::make($validated['password']),
                'role' => 'user',
            ]);

            do {
                $mrn = '#GM-'.str_pad((string) random_int(1000, 9999), 4, '0', STR_PAD_LEFT);
            } while (Patient::where('mrn', $mrn)->exists());

            Patient::create([
                'user_id' => $newUser->id,
                'full_name' => $newUser->name,
                'phone' => $validated['phone'],
                'mrn' => $mrn,
            ]);

            return $newUser;
        });

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('patient.dashboard')
            ->with('success', 'Pendaftaran berhasil! Selamat datang di Klinik Maristella, '.$user->name);
    }

    /**
     * Handle an authentication attempt.
     */
    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $remember = $request->boolean('remember');

        if (Auth::attempt($credentials, $remember)) {
            $request->session()->regenerate();

            /** @var User $user */
            $user = Auth::user();

            if ($user->isAdmin()) {
                return redirect()->intended(route('admin.dashboard'))
                    ->with('success', 'Selamat datang kembali di Portal Administrator, '.$user->name);
            }

            if ($user->isDoctor()) {
                return redirect()->intended(route('doctor.dashboard'))
                    ->with('success', 'Selamat datang di Portal Layanan Dokter, '.$user->name);
            }

            if ($user->isApoteker()) {
                return redirect()->intended(route('apoteker.dashboard'))
                    ->with('success', 'Selamat datang di Portal Apoteker, '.$user->name);
            }

            return redirect()->intended(route('patient.dashboard'))
                ->with('success', 'Selamat datang kembali, '.$user->name);
        }

        return back()->withInput($request->only('email', 'remember'))
            ->withErrors([
                'email' => 'Kombinasi email dan kata sandi tidak cocok dengan data kami.',
            ]);
    }

    /**
     * Handle quick demo login for testing purposes.
     */
    public function quickLogin(string $role): RedirectResponse
    {
        if (! app()->environment(['local', 'testing'])) {
            abort(404);
        }

        $email = match ($role) {
            'admin' => 'admin@aihealth.com',
            'lina' => 'lina@aihealth.com',
            'saran' => 'saran@aihealth.com',
            'anaya', 'doctor', 'dokter' => 'anaya@aihealth.com',
            'apoteker', 'pharmacist' => 'apoteker@aihealth.com',
            default => 'user@aihealth.com',
        };

        $user = User::where('email', $email)->first();

        // Fallback for doctor default if anaya@ is not yet seeded.
        if (! $user && in_array($role, ['anaya', 'doctor', 'dokter'])) {
            $user = User::where('email', 'dokter@aihealth.com')->first();
        }

        if ($user) {
            Auth::login($user);
            request()->session()->regenerate();

            if ($user->isAdmin()) {
                return redirect()->route('admin.dashboard')
                    ->with('success', 'Masuk cepat sebagai Administrator ('.$user->name.')');
            }

            if ($user->isDoctor()) {
                return redirect()->route('doctor.dashboard')
                    ->with('success', 'Masuk cepat sebagai '.$user->name);
            }

            if ($user->isApoteker()) {
                return redirect()->route('apoteker.dashboard')
                    ->with('success', 'Masuk cepat sebagai Apoteker ('.$user->name.')');
            }

            return redirect()->route('patient.dashboard')
                ->with('success', 'Masuk cepat sebagai Pasien / User ('.$user->name.')');
        }

        return redirect()->route('login')
            ->with('error', 'Akun demo tidak ditemukan.');
    }

    /**
     * Log the user out of the application.
     */
    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')
            ->with('info', 'Anda telah berhasil keluar.');
    }
}
