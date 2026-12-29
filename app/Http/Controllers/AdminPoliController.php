<?php

namespace App\Http\Controllers;

use App\Models\Doctor;
use App\Models\Poli;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class AdminPoliController extends Controller
{
    /**
     * Display a listing of clinic departments (Poliklinik).
     */
    public function index(Request $request): View|JsonResponse
    {
        $search = trim((string) $request->get('q', ''));

        $query = Poli::withCount('doctors')->orderBy('nama_poli');

        if ($search !== '') {
            $query->where(function ($q) use ($search): void {
                $q->where('nama_poli', 'like', "%{$search}%")
                    ->orWhere('name_en', 'like', "%{$search}%")
                    ->orWhere('slug', 'like', "%{$search}%")
                    ->orWhere('deskripsi', 'like', "%{$search}%");
            });
        }

        $polis = $query->paginate(12)->withQueryString();
        $stats = [
            'total_polis' => Poli::count(),
            'total_doctors' => Doctor::count(),
            'empty_polis' => Poli::doesntHave('doctors')->count(),
        ];

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'polis' => $polis,
                'stats' => $stats,
            ]);
        }

        return view('admin.polis.index', [
            'user' => $this->resolveAdminUser(),
            'polis' => $polis,
            'search' => $search,
            'stats' => $stats,
        ]);
    }

    /**
     * Store a newly created poliklinik.
     */
    public function store(Request $request): RedirectResponse|JsonResponse
    {
        $rawSlug = trim((string) $request->input('slug', ''));
        $fallbackSlug = Str::studly(Str::ascii((string) ($request->input('name_en') ?: $request->input('nama_poli'))));
        $request->merge([
            'slug' => $rawSlug !== '' ? Str::studly(Str::ascii($rawSlug)) : $fallbackSlug,
        ]);

        $validated = $request->validate([
            'nama_poli' => ['required', 'string', 'max:120'],
            'name_en' => ['nullable', 'string', 'max:120'],
            'slug' => ['required', 'string', 'max:100', 'alpha_dash', 'unique:polis,slug'],
            'deskripsi' => ['nullable', 'string', 'max:500'],
        ], [
            'nama_poli.required' => 'Nama poliklinik wajib diisi.',
            'slug.unique' => 'Slug poliklinik sudah digunakan.',
            'slug.alpha_dash' => 'Slug hanya boleh berisi huruf, angka, tanda hubung, atau garis bawah.',
        ]);

        $poli = Poli::create($validated);

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => "Poliklinik {$poli->nama_poli} berhasil ditambahkan.",
                'poli' => $poli,
            ], 201);
        }

        return redirect()->route('admin.polis.index')
            ->with('success', "Poliklinik {$poli->nama_poli} berhasil ditambahkan.");
    }

    /**
     * Update an existing poliklinik.
     */
    public function update(Request $request, Poli $poli): RedirectResponse|JsonResponse
    {
        $rawSlug = trim((string) $request->input('slug', ''));
        if ($rawSlug !== '') {
            $request->merge(['slug' => Str::studly(Str::ascii($rawSlug))]);
        }

        $validated = $request->validate([
            'nama_poli' => ['required', 'string', 'max:120'],
            'name_en' => ['nullable', 'string', 'max:120'],
            'slug' => ['required', 'string', 'max:100', 'alpha_dash', Rule::unique('polis', 'slug')->ignore($poli->id)],
            'deskripsi' => ['nullable', 'string', 'max:500'],
        ], [
            'nama_poli.required' => 'Nama poliklinik wajib diisi.',
            'slug.unique' => 'Slug poliklinik sudah digunakan.',
        ]);

        $poli->update($validated);

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => "Poliklinik {$poli->nama_poli} berhasil diperbarui.",
                'poli' => $poli->fresh(),
            ]);
        }

        return redirect()->route('admin.polis.index')
            ->with('success', "Poliklinik {$poli->nama_poli} berhasil diperbarui.");
    }

    /**
     * Remove a poliklinik if no doctors are assigned to it.
     */
    public function destroy(Request $request, Poli $poli): RedirectResponse|JsonResponse
    {
        $doctorCount = $poli->doctors()->count();
        if ($doctorCount > 0) {
            $message = "Poliklinik {$poli->nama_poli} tidak dapat dihapus karena masih memiliki {$doctorCount} dokter terhubung.";

            if ($request->wantsJson()) {
                return response()->json(['success' => false, 'message' => $message], 422);
            }

            return redirect()->route('admin.polis.index')->with('error', $message);
        }

        $name = $poli->nama_poli;
        $poli->delete();

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => "Poliklinik {$name} berhasil dihapus.",
            ]);
        }

        return redirect()->route('admin.polis.index')
            ->with('success', "Poliklinik {$name} berhasil dihapus.");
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
