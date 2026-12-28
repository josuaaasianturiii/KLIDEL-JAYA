<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Klinik Maristella') }} — Layanan Kesehatan Modern & Terintegrasi</title>
    <link rel="icon" type="image/png" href="{{ asset('images/maristella-icon.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/@tailwindcss/browser@4"></script>
    <style>
        body {
            font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif;
            background-color: #F2F7FB;
            background-image:
                radial-gradient(at 12% 8%, rgba(8, 145, 178, 0.14) 0px, transparent 48%),
                radial-gradient(at 88% 12%, rgba(1, 45, 104, 0.12) 0px, transparent 45%),
                radial-gradient(at 50% 88%, rgba(16, 185, 129, 0.08) 0px, transparent 50%);
            background-attachment: fixed;
        }
        .liquid-glass-card {
            background: linear-gradient(145deg, rgba(255, 255, 255, 0.82), rgba(255, 255, 255, 0.62));
            backdrop-filter: blur(20px) saturate(180%);
            -webkit-backdrop-filter: blur(20px) saturate(180%);
            border: 1px solid rgba(255, 255, 255, 0.78);
            box-shadow: 0 12px 32px -8px rgba(1, 45, 104, 0.10), inset 0 1px 0 rgba(255, 255, 255, 0.9);
        }
        .liquid-glass-nav {
            background: rgba(255, 255, 255, 0.74);
            backdrop-filter: blur(22px) saturate(185%);
            -webkit-backdrop-filter: blur(22px) saturate(185%);
            border-bottom: 1px solid rgba(255, 255, 255, 0.72);
            box-shadow: 0 6px 24px -6px rgba(1, 45, 104, 0.08);
        }
        a:focus-visible, button:focus-visible {
            outline: 2px solid #0891B2;
            outline-offset: 2px;
        }
        @media (prefers-reduced-transparency: reduce) {
            .liquid-glass-card, .liquid-glass-nav {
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
<body class="text-slate-900 antialiased selection:bg-[#012D68] selection:text-white">
    <a href="#tentang" class="sr-only focus:not-sr-only focus:fixed focus:top-3 focus:left-3 focus:z-50 focus:px-4 focus:py-2 focus:rounded-xl focus:bg-[#012D68] focus:text-white focus:text-sm focus:font-bold">Lewati ke konten utama</a>

    <!-- Navbar -->
    <header class="sticky top-0 z-40 liquid-glass-nav">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-18 flex items-center justify-between gap-4 py-3">
            <a href="{{ route('home') }}" class="flex items-center gap-2.5 no-underline">
                <img src="{{ asset('images/maristella-logo-horizontal.png') }}" alt="Klinik Maristella" class="h-8 sm:h-9 w-auto object-contain">
            </a>

            <nav class="hidden md:flex items-center gap-7 text-sm font-semibold text-slate-600">
                <a href="#tentang" class="hover:text-[#012D68] transition-colors">Tentang Klinik</a>
                <a href="#layanan" class="hover:text-[#012D68] transition-colors">Poliklinik</a>
                <a href="#dokter" class="hover:text-[#012D68] transition-colors">Tim Dokter</a>
                <a href="#alur" class="hover:text-[#012D68] transition-colors">Alur Layanan</a>
            </nav>

            <div class="flex items-center gap-2.5">
                @auth
                    @php
                        $authUser = auth()->user();
                        $portalUrl = $authUser->isAdmin()
                            ? route('admin.dashboard')
                            : ($authUser->isDoctor()
                                ? route('doctor.dashboard')
                                : ($authUser->isApoteker() ? route('apoteker.dashboard') : route('patient.dashboard')));
                    @endphp
                    <a href="{{ $portalUrl }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-[#012D68] hover:bg-[#023E8A] text-white text-sm font-bold shadow-sm transition-all">
                        <span>Buka Portal</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6"/></svg>
                    </a>
                @else
                    <a href="{{ route('register') }}" class="hidden sm:inline-flex items-center px-4 py-2.5 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 text-sm font-bold transition-all">
                        Daftar Pasien
                    </a>
                    <a href="{{ route('login') }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-[#012D68] hover:bg-[#023E8A] text-white text-sm font-bold shadow-sm transition-all">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 3h4a2 2 0 012 2v14a2 2 0 01-2 2h-4M10 17l5-5-5-5M15 12H3"/></svg>
                        <span>Login</span>
                    </a>
                @endauth
            </div>
        </div>
    </header>

    <!-- Hero Section -->
    <section id="tentang" class="relative overflow-hidden bg-gradient-to-br from-[#012D68] via-[#013982] to-[#0249A3] text-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 sm:py-24 grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
            <div class="lg:col-span-7 space-y-6">
                <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-white/15 border border-white/25 text-xs font-semibold tracking-wide">
                    <span class="w-2 h-2 rounded-full bg-emerald-400"></span>
                    Sistem Informasi Klinik Terintegrasi
                </div>
                <h1 class="text-3xl sm:text-5xl font-extrabold leading-tight tracking-tight">
                    Layanan Kesehatan Profesional &amp; Cepat di <span class="text-sky-300">Klinik Maristella</span>
                </h1>
                <p class="text-base sm:text-lg text-blue-100/90 leading-relaxed max-w-2xl">
                    Nikmati kemudahan membuat janji temu dokter spesialis, konsultasi medis dengan rekam medis digital (SOAP), hingga penebusan resep obat apotek yang terhubung secara real-time.
                </p>
                <div class="flex flex-wrap items-center gap-3 pt-2">
                    <a href="{{ auth()->check() ? route('patient.dashboard') : route('login') }}" class="inline-flex items-center gap-2 px-6 py-3.5 rounded-2xl bg-white text-[#012D68] hover:bg-sky-50 font-bold text-sm sm:text-base shadow-lg transition-all">
                        <span>{{ auth()->check() ? 'Masuk ke Portal Pasien' : 'Login & Buat Janji Temu' }}</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6"/></svg>
                    </a>
                    <a href="#dokter" class="inline-flex items-center gap-2 px-5 py-3.5 rounded-2xl bg-white/10 hover:bg-white/20 border border-white/25 text-white font-semibold text-sm sm:text-base transition-all">
                        Lihat Jadwal Dokter
                    </a>
                </div>
            </div>

            <div class="lg:col-span-5">
                <div class="bg-white/10 backdrop-blur-md border border-white/20 rounded-3xl p-6 sm:p-7 space-y-5 shadow-2xl">
                    <h2 class="text-lg font-bold text-white">Informasi Operasional Klinik</h2>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                        <div class="bg-white/10 rounded-2xl p-4 border border-white/15">
                            <p class="text-xs text-blue-200 font-medium">Jam Layanan</p>
                            <p class="text-base font-bold mt-1">08:00 - 21:00 WIB</p>
                            <p class="text-[11px] text-blue-100/80 mt-0.5">Senin – Sabtu</p>
                        </div>
                        <div class="bg-white/10 rounded-2xl p-4 border border-white/15">
                            <p class="text-xs text-blue-200 font-medium">Poliklinik Aktif</p>
                            <p class="text-base font-bold mt-1">{{ $polis->count() ?: 3 }} Spesialis</p>
                            <p class="text-[11px] text-blue-100/80 mt-0.5">Jantung, Saraf, Ortopedi</p>
                        </div>
                        <div class="bg-white/10 rounded-2xl p-4 border border-white/15">
                            <p class="text-xs text-blue-200 font-medium">Farmasi &amp; Apotek</p>
                            <p class="text-base font-bold mt-1">Resep Digital</p>
                            <p class="text-[11px] text-blue-100/80 mt-0.5">Terhubung langsung ke dokter</p>
                        </div>
                        <div class="bg-white/10 rounded-2xl p-4 border border-white/15">
                            <p class="text-xs text-blue-200 font-medium">Rekam Medis</p>
                            <p class="text-base font-bold mt-1">Aman &amp; Privat</p>
                            <p class="text-[11px] text-blue-100/80 mt-0.5">Riwayat konsultasi tersimpan</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Poliklinik Section -->
    <section id="layanan" class="py-16 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-2xl mx-auto mb-10">
            <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900">Poliklinik &amp; Spesialisasi</h2>
            <p class="text-sm sm:text-base text-slate-500 mt-2">Ditangani oleh dokter spesialis berpengalaman dengan fasilitas pemeriksaan modern.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @forelse ($polis as $poli)
                <div class="liquid-glass-card rounded-2xl p-6 transition-all duration-200 hover:-translate-y-0.5 hover:shadow-lg">
                    <div class="w-11 h-11 rounded-xl bg-blue-50/90 text-[#012D68] flex items-center justify-center font-extrabold text-lg mb-4 border border-blue-100">
                        +
                    </div>
                    <h3 class="text-lg font-bold text-slate-900">{{ $poli->nama_poli }}</h3>
                    <p class="text-xs font-semibold text-[#023E8A] mt-0.5">Poliklinik Spesialis</p>
                    <p class="text-sm text-slate-600 mt-3 leading-relaxed">
                        {{ $poli->deskripsi ?: 'Layanan konsultasi, diagnosis, dan terapi medis terpadu untuk kesehatan Anda.' }}
                    </p>
                </div>
            @empty
                <div class="liquid-glass-card rounded-2xl p-6">
                    <h3 class="text-lg font-bold text-slate-900">Poli Jantung, Saraf &amp; Ortopedi</h3>
                    <p class="text-sm text-slate-600 mt-2">Layanan pemeriksaan medis spesialis terpadu di Klinik Maristella.</p>
                </div>
            @endforelse
        </div>
    </section>

    <!-- Tim Dokter Section -->
    <section id="dokter" class="py-14 bg-white/50 backdrop-blur-sm border-y border-white/70">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-10">
                <div>
                    <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900">Dokter Spesialis Kami</h2>
                    <p class="text-sm text-slate-500 mt-1">Pilih jadwal pemeriksaan dengan dokter spesialis Klinik Maristella.</p>
                </div>
                <a href="{{ auth()->check() ? route('patient.dashboard') : route('login') }}" class="text-sm font-bold text-[#012D68] hover:underline inline-flex items-center gap-1">
                    <span>Buat Janji Temu Sekarang</span>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                </a>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach ($doctors as $doc)
                    <div class="liquid-glass-card rounded-2xl p-5 flex items-start gap-4 hover:border-[#0891B2]/45 transition-all duration-200 hover:-translate-y-0.5">
                        <img src="{{ asset($doc->image ?: 'images/doctors/doctor-1.png') }}" alt="{{ $doc->nama_dokter }}" class="w-16 h-16 rounded-2xl object-cover object-top bg-blue-50 border border-blue-100 shrink-0" onerror="this.style.display='none'">
                        <div class="min-w-0 flex-1">
                            <h3 class="font-bold text-base text-slate-900 truncate">{{ $doc->nama_dokter }}</h3>
                            <p class="text-xs font-semibold text-[#023E8A] mt-0.5">{{ $doc->poli?->nama_poli ?? $doc->spesialisasi }}</p>
                            <div class="mt-2.5 flex flex-wrap items-center gap-2 text-xs text-slate-500">
                                <span class="px-2 py-0.5 rounded-md bg-white border border-slate-200 font-medium">Antrean Harian</span>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Alur Layanan Section -->
    <section id="alur" class="py-16 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-2xl mx-auto mb-10">
            <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900">Alur Layanan Pasien</h2>
            <p class="text-sm text-slate-500 mt-1.5">Empat langkah terintegrasi dari pendaftaran hingga penebusan obat apotek.</p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
            <div class="liquid-glass-card rounded-2xl p-5 transition-all duration-200 hover:-translate-y-0.5 hover:shadow-lg hover:border-[#0891B2]/45">
                <span class="inline-flex w-8 h-8 rounded-lg bg-[#012D68] text-white font-bold text-sm items-center justify-center mb-3">1</span>
                <h3 class="font-bold text-slate-900">Login &amp; Pilih Jadwal</h3>
                <p class="text-xs text-slate-600 mt-1.5 leading-relaxed">Masuk ke Portal Pasien, sampaikan keluhan Anda, lalu daftar Antrean Klinik hari ini atau pilih jadwal per jam (minimal H-3).</p>
            </div>
            <div class="liquid-glass-card rounded-2xl p-5 transition-all duration-200 hover:-translate-y-0.5 hover:shadow-lg hover:border-[#0891B2]/45">
                <span class="inline-flex w-8 h-8 rounded-lg bg-[#012D68] text-white font-bold text-sm items-center justify-center mb-3">2</span>
                <h3 class="font-bold text-slate-900">Pemeriksaan Dokter</h3>
                <p class="text-xs text-slate-600 mt-1.5 leading-relaxed">Dokter menerima antrean Anda, melakukan pemeriksaan medis, dan mencatat diagnosis SOAP.</p>
            </div>
            <div class="liquid-glass-card rounded-2xl p-5 transition-all duration-200 hover:-translate-y-0.5 hover:shadow-lg hover:border-[#0891B2]/45">
                <span class="inline-flex w-8 h-8 rounded-lg bg-[#012D68] text-white font-bold text-sm items-center justify-center mb-3">3</span>
                <h3 class="font-bold text-slate-900">ACC &amp; Resep Digital</h3>
                <p class="text-xs text-slate-600 mt-1.5 leading-relaxed">Dokter membuat ACC pemeriksaan dan meneruskan daftar resep obat langsung ke apoteker.</p>
            </div>
            <div class="liquid-glass-card rounded-2xl p-5 transition-all duration-200 hover:-translate-y-0.5 hover:shadow-lg hover:border-[#0891B2]/45">
                <span class="inline-flex w-8 h-8 rounded-lg bg-[#012D68] text-white font-bold text-sm items-center justify-center mb-3">4</span>
                <h3 class="font-bold text-slate-900">Peracikan Obat Apotek</h3>
                <p class="text-xs text-slate-600 mt-1.5 leading-relaxed">Apoteker memproses dan meracik obat sesuai resep dokter hingga siap diserahkan kepada pasien.</p>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-slate-900 text-slate-300 py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs">
            <p class="font-medium">&copy; {{ date('Y') }} Klinik Maristella. Sistem Layanan Kesehatan Terpadu.</p>
            <div class="flex items-center gap-4">
                <a href="{{ route('login') }}" class="text-white font-semibold hover:underline">Login Portal</a>
                <a href="{{ route('patient.dashboard') }}" class="hover:text-white transition-colors">Portal Pasien</a>
            </div>
        </div>
    </footer>

</body>
</html>
