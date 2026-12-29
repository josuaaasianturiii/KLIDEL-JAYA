<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="theme-color" content="#012D68">
    <title>{{ config('app.name', 'Klinik Maristella') }} — Layanan Kesehatan Modern & Terintegrasi</title>
    <link rel="icon" type="image/png" href="{{ asset('images/maristella-icon.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/@tailwindcss/browser@4"></script>
    <style>
        body {
            font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif;
            background-color: #F4F7FB;
            background-image:
                radial-gradient(at 10% 6%, rgba(14, 124, 144, 0.11) 0px, transparent 48%),
                radial-gradient(at 92% 10%, rgba(1, 45, 104, 0.10) 0px, transparent 44%);
            background-attachment: fixed;
            font-variant-numeric: tabular-nums;
        }
        .km-surface {
            background: rgba(255, 255, 255, 0.92);
            border: 1px solid #DCE4EE;
            box-shadow: 0 8px 24px -10px rgba(1, 45, 104, 0.10);
        }
        .km-nav {
            background: rgba(255, 255, 255, 0.88);
            backdrop-filter: blur(18px) saturate(180%);
            -webkit-backdrop-filter: blur(18px) saturate(180%);
            border-bottom: 1px solid rgba(220, 228, 238, 0.9);
        }
        a, button {
            touch-action: manipulation;
            -webkit-tap-highlight-color: transparent;
        }
        a:focus-visible, button:focus-visible {
            outline: 2px solid #0E7C90;
            outline-offset: 2px;
        }
        .no-scrollbar::-webkit-scrollbar { display: none; }
        .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
        @media (prefers-reduced-transparency: reduce) {
            .km-nav {
                backdrop-filter: none;
                -webkit-backdrop-filter: none;
                background: #ffffff;
            }
        }
        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after {
                animation-duration: 0.01ms !important;
                animation-iteration-count: 1 !important;
                transition-duration: 0.01ms !important;
                scroll-behavior: auto !important;
            }
        }
    </style>
</head>
<body class="text-[#0B1727] antialiased selection:bg-[#012D68] selection:text-white overflow-x-hidden">
    <a href="#tentang" class="sr-only focus:not-sr-only focus:fixed focus:top-3 focus:left-3 focus:z-50 focus:px-4 focus:py-2.5 focus:rounded-xl focus:bg-[#012D68] focus:text-white focus:text-sm focus:font-bold">Lewati ke konten utama</a>

    <!-- Navbar -->
    <header class="sticky top-0 z-40 km-nav" style="padding-top: env(safe-area-inset-top, 0px);">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between gap-3">
            <a href="{{ route('home') }}" class="flex items-center gap-2 no-underline shrink-0">
                <img src="{{ asset('images/maristella-logo-horizontal.png') }}" alt="Klinik Maristella" class="h-8 sm:h-9 w-auto object-contain">
            </a>

            <nav class="hidden md:flex items-center gap-7 text-sm font-semibold text-[#4E5E73]" aria-label="Navigasi Utama">
                <a href="#tentang" class="hover:text-[#012D68] transition-colors">Tentang Klinik</a>
                <a href="#layanan" class="hover:text-[#012D68] transition-colors">Poliklinik</a>
                <a href="#dokter" class="hover:text-[#012D68] transition-colors">Tim Dokter</a>
                <a href="#alur" class="hover:text-[#012D68] transition-colors">Alur Layanan</a>
            </nav>

            <div class="flex items-center gap-2">
                @auth
                    @php
                        $authUser = auth()->user();
                        $portalUrl = $authUser->isAdmin()
                            ? route('admin.dashboard')
                            : ($authUser->isDoctor()
                                ? route('doctor.dashboard')
                                : ($authUser->isApoteker() ? route('apoteker.dashboard') : route('patient.dashboard')));
                    @endphp
                    <a href="{{ $portalUrl }}" class="inline-flex items-center gap-2 min-h-[44px] px-4 rounded-xl bg-[#012D68] hover:bg-[#001C42] text-white text-sm font-bold shadow-sm transition-colors">
                        <span>Buka Portal</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6"/></svg>
                    </a>
                @else
                    <a href="{{ route('register') }}" class="hidden sm:inline-flex items-center min-h-[44px] px-4 rounded-xl border border-[#DCE4EE] bg-white hover:bg-slate-50 text-[#0B1727] text-sm font-semibold transition-colors">
                        Daftar Pasien
                    </a>
                    <a href="{{ route('login') }}" class="inline-flex items-center gap-1.5 min-h-[44px] px-4 sm:px-5 rounded-xl bg-[#012D68] hover:bg-[#001C42] text-white text-sm font-bold shadow-sm transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M15 3h4a2 2 0 012 2v14a2 2 0 01-2 2h-4M10 17l5-5-5-5M15 12H3"/></svg>
                        <span>Login</span>
                    </a>
                @endauth
            </div>
        </div>
    </header>

    <!-- Hero Section -->
    <section id="tentang" class="relative overflow-hidden bg-gradient-to-br from-[#012D68] via-[#013982] to-[#0E7C90] text-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-9 pb-10 sm:py-20 grid grid-cols-1 lg:grid-cols-12 gap-7 lg:gap-10 items-center">
            <div class="lg:col-span-7 space-y-4 sm:space-y-6">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/14 border border-white/22 text-xs font-semibold">
                    <span class="w-2 h-2 rounded-full bg-emerald-300" aria-hidden="true"></span>
                    <span>Layanan klinik terintegrasi</span>
                </div>
                <h1 class="text-[28px] leading-[1.18] sm:text-5xl sm:leading-[1.12] font-extrabold tracking-tight">
                    Layanan kesehatan profesional &amp; cepat di Klinik Maristella
                </h1>
                <p class="text-[14.5px] sm:text-lg text-blue-100/95 leading-relaxed max-w-xl">
                    Buat janji temu dokter spesialis, pantau antrean hari ini atau pesan jadwal per jam (H-3), hingga akses rekam medis digital &amp; resep apotek dalam satu portal.
                </p>

                <div class="grid grid-cols-1 sm:flex sm:flex-wrap items-stretch sm:items-center gap-2.5 sm:gap-3 pt-1">
                    <a href="{{ auth()->check() ? route('patient.dashboard') : route('login') }}" class="inline-flex items-center justify-center gap-2 min-h-[48px] px-6 rounded-2xl bg-white text-[#012D68] hover:bg-sky-50 font-bold text-[14.5px] shadow-md transition-colors">
                        <span>{{ auth()->check() ? 'Masuk ke Portal Pasien' : 'Login & Buat Janji Temu' }}</span>
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                    </a>
                    <div class="grid grid-cols-2 sm:flex gap-2.5">
                        <a href="#dokter" class="inline-flex items-center justify-center min-h-[46px] px-4 sm:px-5 rounded-2xl bg-white/12 hover:bg-white/20 border border-white/25 text-white font-semibold text-[13.5px] transition-colors">
                            Jadwal dokter
                        </a>
                        @guest
                            <a href="{{ route('register') }}" class="sm:hidden inline-flex items-center justify-center min-h-[46px] px-4 rounded-2xl bg-white/12 hover:bg-white/20 border border-white/25 text-white font-semibold text-[13.5px] transition-colors">
                                Daftar pasien
                            </a>
                        @endguest
                    </div>
                </div>
            </div>

            <!-- Compact 2x2 Operational Summary -->
            <div class="lg:col-span-5">
                <div class="bg-white/10 backdrop-blur-md border border-white/20 rounded-[22px] p-4 sm:p-6 space-y-3 sm:space-y-4">
                    <h2 class="text-sm sm:text-base font-bold text-white">Informasi operasional klinik</h2>
                    <div class="grid grid-cols-2 gap-2.5 sm:gap-3.5">
                        <div class="bg-white/10 rounded-2xl p-3 sm:p-4 border border-white/15">
                            <p class="text-[11px] sm:text-xs text-blue-100/90 font-medium">Jam layanan</p>
                            <p class="text-[14px] sm:text-base font-bold mt-1 leading-tight">08:00 - 21:00</p>
                            <p class="text-[11px] text-blue-100/80 mt-0.5">Senin - Sabtu</p>
                        </div>
                        <div class="bg-white/10 rounded-2xl p-3 sm:p-4 border border-white/15">
                            <p class="text-[11px] sm:text-xs text-blue-100/90 font-medium">Poliklinik aktif</p>
                            <p class="text-[14px] sm:text-base font-bold mt-1 leading-tight">{{ $polis->count() ?: 3 }} Spesialis</p>
                            <p class="text-[11px] text-blue-100/80 mt-0.5">Jantung, Saraf, Ortopedi</p>
                        </div>
                        <div class="bg-white/10 rounded-2xl p-3 sm:p-4 border border-white/15">
                            <p class="text-[11px] sm:text-xs text-blue-100/90 font-medium">Apotek klinik</p>
                            <p class="text-[14px] sm:text-base font-bold mt-1 leading-tight">Resep digital</p>
                            <p class="text-[11px] text-blue-100/80 mt-0.5">Terhubung ke dokter</p>
                        </div>
                        <div class="bg-white/10 rounded-2xl p-3 sm:p-4 border border-white/15">
                            <p class="text-[11px] sm:text-xs text-blue-100/90 font-medium">Rekam medis</p>
                            <p class="text-[14px] sm:text-base font-bold mt-1 leading-tight">Aman &amp; privat</p>
                            <p class="text-[11px] text-blue-100/80 mt-0.5">Riwayat SOAP tersimpan</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Quick Section Jump Pills (Mobile) -->
    <nav class="md:hidden bg-white border-b border-[#DCE4EE] px-4 py-2.5 flex items-center justify-between gap-1.5 overflow-x-auto no-scrollbar" aria-label="Pintasan bagian halaman">
        <a href="#layanan" class="shrink-0 inline-flex items-center justify-center min-h-[36px] px-3 rounded-full bg-[#F4F7FB] border border-[#DCE4EE] text-xs font-semibold text-[#012D68]">Poliklinik</a>
        <a href="#dokter" class="shrink-0 inline-flex items-center justify-center min-h-[36px] px-3 rounded-full bg-[#F4F7FB] border border-[#DCE4EE] text-xs font-semibold text-[#012D68]">Dokter</a>
        <a href="#alur" class="shrink-0 inline-flex items-center justify-center min-h-[36px] px-3 rounded-full bg-[#F4F7FB] border border-[#DCE4EE] text-xs font-semibold text-[#012D68]">Alur</a>
        <a href="{{ route('login') }}" class="shrink-0 inline-flex items-center justify-center min-h-[36px] px-3.5 rounded-full bg-[#EFF6FF] border border-[#BFDBFE] text-xs font-bold text-[#012D68]">Portal</a>
    </nav>

    <!-- Poliklinik Section -->
    <section id="layanan" class="py-10 sm:py-16 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="sm:text-center max-w-2xl sm:mx-auto mb-6 sm:mb-10">
            <h2 class="text-[22px] sm:text-3xl font-extrabold text-[#0B1727] tracking-tight">Poliklinik &amp; spesialisasi</h2>
            <p class="text-sm sm:text-base text-[#4E5E73] mt-1.5">Ditangani dokter spesialis berpengalaman dengan pencatatan medis terstruktur.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-3 sm:gap-6">
            @forelse ($polis as $poli)
                @php
                    $poliName = strtolower($poli->nama_poli ?? '');
                    $iconTheme = str_contains($poliName, 'jantung') || str_contains($poliName, 'kardio')
                        ? ['bg' => 'bg-rose-50 text-rose-700 border-rose-100', 'key' => 'heart']
                        : (str_contains($poliName, 'saraf') || str_contains($poliName, 'neuro')
                            ? ['bg' => 'bg-indigo-50 text-indigo-700 border-indigo-100', 'key' => 'neuro']
                            : ['bg' => 'bg-sky-50 text-[#012D68] border-sky-100', 'key' => 'ortho']);
                @endphp
                <div class="km-surface rounded-2xl p-4 sm:p-6 flex items-start gap-3.5 sm:block">
                    <div class="w-11 h-11 rounded-xl border {{ $iconTheme['bg'] }} flex items-center justify-center shrink-0 sm:mb-4" aria-hidden="true">
                        @if($iconTheme['key'] === 'heart')
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><path d="M19.5 12.57 12 20l-7.5-7.43A5 5 0 1 1 12 6.01a5 5 0 1 1 7.5 6.56z"/><path d="M3 12h4l2-3 2 6 2-3h3"/></svg>
                        @elseif($iconTheme['key'] === 'neuro')
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><path d="M3 12h4l3-8 4 16 3-8h4"/></svg>
                        @else
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><path d="M12 3v18M3 12h18"/><circle cx="12" cy="12" r="9"/></svg>
                        @endif
                    </div>
                    <div class="min-w-0">
                        <h3 class="text-[16px] sm:text-lg font-bold text-[#0B1727]">{{ $poli->nama_poli }}</h3>
                        <p class="text-[13px] sm:text-sm text-[#4E5E73] mt-1 leading-relaxed">
                            {{ $poli->deskripsi ?: 'Layanan konsultasi, diagnosis, dan terapi medis terpadu untuk kesehatan Anda.' }}
                        </p>
                    </div>
                </div>
            @empty
                <div class="km-surface rounded-2xl p-5">
                    <h3 class="text-lg font-bold text-[#0B1727]">Poli Jantung, Saraf &amp; Ortopedi</h3>
                    <p class="text-sm text-[#4E5E73] mt-1.5">Layanan pemeriksaan medis spesialis terpadu di Klinik Maristella.</p>
                </div>
            @endforelse
        </div>
    </section>

    <!-- Tim Dokter Section -->
    <section id="dokter" class="py-10 sm:py-14 bg-white border-y border-[#DCE4EE]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-2 sm:gap-4 mb-6 sm:mb-10">
                <div>
                    <h2 class="text-[22px] sm:text-3xl font-extrabold text-[#0B1727] tracking-tight">Dokter spesialis kami</h2>
                    <p class="text-sm text-[#4E5E73] mt-1">Ketuk untuk masuk dan memilih antrean harian atau jadwal H-3.</p>
                </div>
                <a href="{{ auth()->check() ? route('patient.dashboard') : route('login') }}" class="text-sm font-bold text-[#012D68] hover:underline inline-flex items-center gap-1 min-h-[40px] w-fit">
                    <span>Buat janji temu</span>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                </a>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3 sm:gap-5">
                @foreach ($doctors as $doc)
                    <a href="{{ auth()->check() ? route('patient.dashboard') : route('login') }}" class="group km-surface rounded-2xl p-3.5 sm:p-5 flex items-center gap-3.5 no-underline hover:border-[#0E7C90]/60 transition-colors">
                        <div class="w-16 h-16 sm:w-[72px] sm:h-[72px] rounded-2xl bg-[#EEF4FB] border border-[#DCE4EE] overflow-hidden shrink-0 flex items-end justify-center">
                            <img src="{{ asset($doc->image ?: 'images/doctors/doctor-1.png') }}" alt="{{ $doc->nama_dokter }}" class="w-full h-full object-cover object-top" onerror="this.style.display='none'">
                        </div>
                        <div class="min-w-0 flex-1">
                            <h3 class="font-bold text-[15px] sm:text-base text-[#0B1727] truncate">{{ $doc->nama_dokter }}</h3>
                            <p class="text-[12.5px] font-semibold text-[#0E7C90] mt-0.5 truncate">{{ $doc->poli?->nama_poli ?? $doc->spesialisasi }}</p>
                            <span class="mt-2 inline-flex items-center px-2.5 py-0.5 rounded-full bg-[#F4F7FB] border border-[#DCE4EE] text-[11px] font-medium text-[#4E5E73]">
                                Antrean harian tersedia
                            </span>
                        </div>
                        <svg class="w-5 h-5 text-slate-400 group-hover:text-[#012D68] shrink-0 transition-colors" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Alur Layanan Section (Timeline on mobile, 4-col grid on desktop) -->
    <section id="alur" class="py-10 sm:py-16 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="sm:text-center max-w-2xl sm:mx-auto mb-6 sm:mb-10">
            <h2 class="text-[22px] sm:text-3xl font-extrabold text-[#0B1727] tracking-tight">Alur layanan pasien</h2>
            <p class="text-sm text-[#4E5E73] mt-1">Empat langkah dari pendaftaran hingga penebusan obat apotek.</p>
        </div>

        <ol class="relative space-y-3 sm:space-y-0 sm:grid sm:grid-cols-2 lg:grid-cols-4 sm:gap-5 before:content-[''] before:absolute before:left-[19px] before:top-5 before:bottom-5 before:w-px before:bg-[#CBD5E1] sm:before:hidden">
            @php
                $steps = [
                    ['num' => 1, 'title' => 'Login & pilih jadwal', 'desc' => 'Masuk ke portal, tulis keluhan Anda, lalu daftar antrean hari ini atau jadwal per jam (H-3).'],
                    ['num' => 2, 'title' => 'Pemeriksaan dokter', 'desc' => 'Dokter menerima antrean Anda, melakukan pemeriksaan medis, dan mencatat diagnosis SOAP.'],
                    ['num' => 3, 'title' => 'ACC & resep digital', 'desc' => 'Dokter membuat ACC pemeriksaan dan meneruskan resep obat langsung ke apoteker.'],
                    ['num' => 4, 'title' => 'Peracikan obat apotek', 'desc' => 'Apoteker memproses dan menyiapkan obat sesuai resep hingga siap diambil di loket.'],
                ];
            @endphp
            @foreach ($steps as $step)
                <li class="relative flex items-start gap-3.5 sm:block km-surface rounded-2xl p-4 sm:p-5">
                    <span class="relative z-10 inline-flex w-8 h-8 rounded-xl bg-[#012D68] text-white font-bold text-sm items-center justify-center shrink-0 sm:mb-3">{{ $step['num'] }}</span>
                    <div class="min-w-0">
                        <h3 class="font-bold text-[15px] text-[#0B1727]">{{ $step['title'] }}</h3>
                        <p class="text-[13px] text-[#4E5E73] mt-1 leading-relaxed">{{ $step['desc'] }}</p>
                    </div>
                </li>
            @endforeach
        </ol>
    </section>

    <!-- Footer -->
    <footer class="bg-[#0B1727] text-slate-300 py-7 sm:py-8" style="padding-bottom: max(28px, env(safe-area-inset-bottom, 0px));">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row items-center justify-between gap-3 text-xs text-center sm:text-left">
            <p class="font-medium">&copy; {{ date('Y') }} Klinik Maristella. Sistem Layanan Kesehatan Terpadu.</p>
            <div class="flex items-center gap-5">
                <a href="{{ route('login') }}" class="text-white font-semibold hover:underline min-h-[36px] inline-flex items-center">Login Portal</a>
                <a href="{{ route('patient.dashboard') }}" class="hover:text-white transition-colors min-h-[36px] inline-flex items-center">Portal Pasien</a>
            </div>
        </div>
    </footer>

</body>
</html>
