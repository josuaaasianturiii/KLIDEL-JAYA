<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>Manajemen Dokter &amp; Akun Login | Klinik Maristella</title>
  <link rel="icon" type="image/png" href="{{ asset('images/maristella-icon.png') }}">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
    @vite(['resources/css/app.css', 'resources/js/app.js'])
  @else
    <script src="https://unpkg.com/@tailwindcss/browser@4"></script>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <script src="{{ asset('js/app.js') }}" defer></script>
  @endif
  <style>
    :root {
      --brand-primary: #123F70;
      --brand-primary-hover: #0E3259;
      --brand-primary-tint: #EFF5FB;
      --brand-primary-border: #C7D9EE;
      --bg-canvas: #F7F9FC;
      --bg-card: #FFFFFF;
      --border-subtle: #E5EAF2;
      --text-main: #0F172A;
      --text-muted: #64748B;
      --status-active: #10B981;
      --font-sans: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
    }

    html, body {
      font-family: var(--font-sans) !important;
      background-color: var(--bg-canvas);
      color: var(--text-main);
      -webkit-font-smoothing: antialiased;
      -moz-osx-font-smoothing: grayscale;
    }

    .sidebar-nav-link {
      display: flex;
      align-items: center;
      gap: 12px;
      padding: 10px 12px;
      border-radius: 12px;
      font-size: 13.5px;
      font-weight: 500;
      color: #475569;
      text-decoration: none;
      position: relative;
      transition: background-color 0.15s ease, color 0.15s ease;
    }

    .sidebar-nav-link svg {
      width: 18px;
      height: 18px;
      stroke: currentColor;
      fill: none;
      stroke-width: 1.8;
      stroke-linecap: round;
      stroke-linejoin: round;
      flex-shrink: 0;
      color: #64748B;
      transition: color 0.15s ease;
    }

    .sidebar-nav-link:hover {
      background-color: var(--brand-primary-tint);
      color: var(--brand-primary);
    }

    .sidebar-nav-link:hover svg {
      color: var(--brand-primary);
    }

    .sidebar-nav-link.is-active {
      background-color: var(--brand-primary-tint);
      color: var(--brand-primary);
      font-weight: 600;
    }

    .sidebar-nav-link.is-active svg {
      color: var(--brand-primary);
    }

    .sidebar-nav-link.is-active::before {
      content: "";
      position: absolute;
      left: -16px;
      top: 8px;
      bottom: 8px;
      width: 3.5px;
      border-radius: 0 4px 4px 0;
      background-color: var(--brand-primary);
    }

    .custom-scrollbar::-webkit-scrollbar {
      width: 6px;
      height: 6px;
    }

    .custom-scrollbar::-webkit-scrollbar-track {
      background: transparent;
    }

    .custom-scrollbar::-webkit-scrollbar-thumb {
      background: #CBD5E1;
      border-radius: 9999px;
    }

    .custom-scrollbar::-webkit-scrollbar-thumb:hover {
      background: #94A3B8;
    }

    /* Floating Action Tooltip */
    #floating-tooltip {
      position: fixed;
      z-index: 90;
      pointer-events: none;
      opacity: 0;
      transform: translate(-50%, -4px);
      transition: opacity 0.14s ease, transform 0.14s ease;
      background-color: #0F172A;
      color: #FFFFFF;
      font-size: 11.5px;
      font-weight: 500;
      line-height: 1.2;
      padding: 6px 10px;
      border-radius: 8px;
      white-space: nowrap;
      box-shadow: 0 8px 20px -4px rgba(15, 23, 42, 0.28);
    }

    #floating-tooltip.is-visible {
      opacity: 1;
      transform: translate(-50%, 0);
    }

    #floating-tooltip::after {
      content: "";
      position: absolute;
      left: 50%;
      transform: translateX(-50%);
      border-width: 5px;
      border-style: solid;
    }

    #floating-tooltip[data-placement="top"]::after {
      top: 100%;
      border-color: #0F172A transparent transparent transparent;
    }

    #floating-tooltip[data-placement="bottom"]::after {
      bottom: 100%;
      border-color: transparent transparent #0F172A transparent;
    }

    .poli-filter-select {
      -webkit-appearance: none;
      -moz-appearance: none;
      appearance: none;
      line-height: 1.5;
    }
  </style>
</head>
<body class="min-h-screen bg-[#F7F9FC] text-slate-900 antialiased overflow-x-hidden">

  <!-- SVG Sprite Definitions -->
  <svg width="0" height="0" class="hidden" style="position: absolute; width: 0; height: 0; overflow: hidden;" aria-hidden="true">
    <defs>
      <symbol id="i-cal" viewBox="0 0 24 24"><rect x="3" y="5" width="18" height="16" rx="3"/><path d="M8 3v4M16 3v4M3 10h18"/></symbol>
      <symbol id="i-bill" viewBox="0 0 24 24"><rect width="20" height="14" x="2" y="5" rx="2"/><line x1="2" x2="22" y1="10" y2="10"/><path d="M7 15h2M12 15h5"/></symbol>
      <symbol id="i-doctor" viewBox="0 0 24 24"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M19 8v6M22 11h-6"/></symbol>
      <symbol id="i-logout" viewBox="0 0 24 24"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></symbol>
      <symbol id="i-search" viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><path d="m21 21-4.3-4.3"/></symbol>
      <symbol id="i-plus" viewBox="0 0 24 24"><path d="M12 5v14M5 12h14"/></symbol>
      <symbol id="i-check" viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></symbol>
      <symbol id="i-edit" viewBox="0 0 24 24"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></symbol>
      <symbol id="i-trash" viewBox="0 0 24 24"><polyline points="3 6 5 6 21 6"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/></symbol>
      <symbol id="i-lock" viewBox="0 0 24 24"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></symbol>
      <symbol id="i-eye" viewBox="0 0 24 24"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></symbol>
      <symbol id="i-gear" viewBox="0 0 24 24"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1 0 2.83 2 2 0 0 1-2.83 0l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-2 2 2 2 0 0 1-2-2v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83 0 2 2 0 0 1 0-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1-2-2 2 2 0 0 1 2-2h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 0-2.83 2 2 0 0 1 2.83 0l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 2-2 2 2 0 0 1 2 2v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 0 2 2 0 0 1 0 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 2 2 2 2 0 0 1-2 2h-.09a1.65 1.65 0 0 0-1.51 1z"/></symbol>
      <symbol id="i-menu" viewBox="0 0 24 24"><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/></symbol>
      <symbol id="i-clock" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></symbol>
      <symbol id="i-building" viewBox="0 0 24 24"><path d="M3 21h18"/><path d="M5 21V7l8-4v18"/><path d="M19 21V11l-6-4"/><path d="M9 9v.01M9 12v.01M9 15v.01M9 18v.01"/></symbol>
      <symbol id="i-users" viewBox="0 0 24 24"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></symbol>
      <symbol id="i-external" viewBox="0 0 24 24"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/><polyline points="15 3 21 3 21 9"/><line x1="10" y1="14" x2="21" y2="3"/></symbol>
    </defs>
  </svg>

  @php
    $roleBadgeText = !empty($user['role']) && strtoupper($user['role']) === 'APOTEKER' ? 'Apoteker' : 'Admin';
    $doctorsPayload = $doctors->mapWithKeys(function ($doc) {
        return [
            $doc->id => [
                'id' => $doc->id,
                'code' => '#DOC-' . str_pad((string) $doc->id, 3, '0', STR_PAD_LEFT),
                'nama_dokter' => $doc->nama_dokter,
                'poli_id' => $doc->poli_id,
                'poli_nama' => $doc->poli?->nama_poli ?? 'Umum',
                'poli_en' => $doc->poli?->name_en ?? $doc->poli?->slug ?? '',
                'spesialisasi' => $doc->spesialisasi,
                'price' => $doc->price ?: ('Rp ' . number_format((float) $doc->price_num, 0, ',', '.')),
                'price_num' => (float) $doc->price_num,
                'availability' => $doc->availability ?: '09:00 - 17:00 WIB',
                'experience' => $doc->experience ?: '5 tahun',
                'patients' => $doc->patients,
                'bookings_count' => (int) ($doc->bookings_count ?? 0),
                'image' => $doc->image ?: 'images/doctors/doctor-1.png',
                'user' => $doc->user ? [
                    'id' => $doc->user->id,
                    'email' => $doc->user->email,
                    'role' => $doc->user->role,
                ] : null,
                'schedules' => $doc->schedules->map(function ($s) {
                    return [
                        'hari' => $s->hari,
                        'jam_mulai' => $s->jam_mulai,
                        'jam_selesai' => $s->jam_selesai,
                        'kuota' => $s->kuota,
                    ];
                })->values(),
            ],
        ];
    });
  @endphp

  <!-- Floating Tooltip Element -->
  <div id="floating-tooltip" role="tooltip" data-placement="top"></div>

  <div class="min-h-screen w-full flex flex-col lg:flex-row bg-[#F7F9FC]">

    <!-- ===================================================================== -->
    <!-- DESKTOP SIDEBAR (KONSISTEN DENGAN DESAIN UTAMA KLINIK MARISTELLA)     -->
    <!-- ===================================================================== -->
    <aside class="hidden lg:flex lg:flex-col lg:w-[248px] lg:shrink-0 bg-white border-r border-[#E5EAF2] lg:sticky lg:top-0 lg:h-screen px-4 py-6 z-30">
      <!-- Brand & Role Badge -->
      <div class="flex items-center justify-between gap-2 px-2 pb-5 mb-5 border-b border-slate-100">
        <a href="{{ route('home') }}" title="Klinik Maristella" class="flex items-center min-w-0">
          <img src="{{ asset('images/maristella-logo-horizontal.png') }}" alt="Klinik Maristella" class="h-8 w-auto object-contain" />
        </a>
        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-[#EFF5FB] text-[#123F70] border border-[#C7D9EE] shrink-0">
          {{ $roleBadgeText }}
        </span>
      </div>

      <!-- Navigation -->
      <div class="px-2 mb-2">
        <span class="text-[10.5px] font-semibold uppercase tracking-wider text-slate-400">Menu Utama</span>
      </div>
      <nav class="flex flex-col gap-1" aria-label="Navigasi admin">
        <a href="{{ route('admin.calendar') }}" class="sidebar-nav-link" title="Jadwal Dokter">
          <svg><use href="#i-cal"/></svg>
          <span>Jadwal Dokter</span>
        </a>

        <a href="{{ route('admin.dashboard') }}" class="sidebar-nav-link" title="Riwayat Pembayaran">
          <svg><use href="#i-bill"/></svg>
          <span>Riwayat Pembayaran</span>
        </a>

        <a href="{{ route('admin.doctors.index') }}" class="sidebar-nav-link is-active" aria-current="page" title="Manajemen Dokter">
          <svg><use href="#i-doctor"/></svg>
          <span>Manajemen Dokter</span>
        </a>

        <a href="{{ route('profile.edit') }}" class="sidebar-nav-link" title="Profil Saya">
          <svg><use href="#i-gear"/></svg>
          <span>Profil Saya</span>
        </a>
      </nav>

      <div class="flex-1"></div>

      <!-- Bottom User Card & Logout -->
      <div class="pt-4 border-t border-slate-100 space-y-2.5">
        <a href="{{ route('profile.edit') }}" class="flex items-center gap-3 p-2.5 rounded-xl bg-[#F7F9FC] border border-[#E5EAF2] hover:border-[#C7D9EE] hover:bg-[#EFF5FB]/60 transition-colors no-underline" title="Kelola Profil Saya">
          <div class="relative w-9 h-9 rounded-xl bg-[#123F70] text-white font-bold text-xs flex items-center justify-center shrink-0 overflow-hidden">
            @if(!empty($user['avatar_url']))
              <img src="{{ $user['avatar_url'] }}" alt="{{ $user['name'] }}" class="w-full h-full object-cover object-top">
            @else
              {{ $user['initials'] ?? 'AL' }}
            @endif
            <span class="w-2.5 h-2.5 rounded-full bg-emerald-500 ring-2 ring-white absolute -bottom-0.5 -right-0.5"></span>
          </div>
          <div class="min-w-0 flex-1">
            <strong class="block text-[13px] font-semibold text-slate-900 truncate">{{ $user['name'] ?? 'Administrator' }}</strong>
            <small class="block text-[11px] text-slate-500 truncate">{{ $user['role'] ?? 'Administrator' }} · Aktif</small>
          </div>
        </a>

        <form action="{{ route('logout') }}" method="POST">
          @csrf
          <button type="submit" class="w-full h-9 px-3 rounded-xl border border-[#E5EAF2] bg-white hover:bg-rose-50 hover:border-rose-200 text-slate-600 hover:text-rose-600 text-xs font-semibold flex items-center justify-center gap-2 transition-colors cursor-pointer" title="Keluar dari Portal Admin">
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2"><use href="#i-logout"/></svg>
            <span>Keluar Portal</span>
          </button>
        </form>
      </div>
    </aside>

    <!-- ===================================================================== -->
    <!-- MOBILE & TABLET TOP BAR + SLIDE-OVER SIDEBAR DRAWER                   -->
    <!-- ===================================================================== -->
    <div class="lg:hidden sticky top-0 z-30 bg-white/95 backdrop-blur-sm border-b border-[#E5EAF2] px-4 sm:px-6 h-15 flex items-center justify-between gap-3">
      <div class="flex items-center gap-3 min-w-0">
        <button type="button" onclick="openMobileSidebar()" class="w-10 h-10 rounded-xl border border-[#E5EAF2] bg-white hover:bg-[#F7F9FC] text-slate-700 flex items-center justify-center shrink-0 transition-colors cursor-pointer" aria-label="Buka menu navigasi">
          <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2"><use href="#i-menu"/></svg>
        </button>
        <a href="{{ route('home') }}" class="flex items-center gap-2 min-w-0">
          <img src="{{ asset('images/maristella-logo-horizontal.png') }}" alt="Klinik Maristella" class="h-7 w-auto object-contain" />
        </a>
      </div>

      <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-[#EFF5FB] text-[#123F70] border border-[#C7D9EE] shrink-0">
        {{ $roleBadgeText }}
      </span>
    </div>

    <!-- Mobile / Tablet Slide-over Sidebar Backdrop & Drawer -->
    <div id="mobileSidebarBackdrop" class="lg:hidden fixed inset-0 bg-slate-900/50 backdrop-blur-[2px] z-50 hidden opacity-0 transition-opacity duration-200" onclick="closeMobileSidebar()"></div>
    <aside id="mobileSidebarDrawer" class="lg:hidden fixed top-0 left-0 bottom-0 w-72 max-w-[85vw] bg-white border-r border-[#E5EAF2] z-50 px-4 py-5 flex flex-col transform -translate-x-full transition-transform duration-200 shadow-2xl" aria-label="Menu navigasi mobile">
      <div class="flex items-center justify-between pb-4 mb-4 border-b border-slate-100">
        <div class="flex items-center gap-2">
          <img src="{{ asset('images/maristella-logo-horizontal.png') }}" alt="Klinik Maristella" class="h-7 w-auto object-contain" />
          <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10.5px] font-semibold bg-[#EFF5FB] text-[#123F70] border border-[#C7D9EE]">
            {{ $roleBadgeText }}
          </span>
        </div>
        <button type="button" onclick="closeMobileSidebar()" class="w-8 h-8 rounded-lg text-slate-400 hover:text-slate-700 hover:bg-slate-100 flex items-center justify-center cursor-pointer" aria-label="Tutup menu">✕</button>
      </div>

      <nav class="flex flex-col gap-1">
        <a href="{{ route('admin.calendar') }}" class="sidebar-nav-link">
          <svg><use href="#i-cal"/></svg>
          <span>Jadwal Dokter</span>
        </a>
        <a href="{{ route('admin.dashboard') }}" class="sidebar-nav-link">
          <svg><use href="#i-bill"/></svg>
          <span>Riwayat Pembayaran</span>
        </a>
        <a href="{{ route('admin.doctors.index') }}" class="sidebar-nav-link is-active" aria-current="page">
          <svg><use href="#i-doctor"/></svg>
          <span>Manajemen Dokter</span>
        </a>
        <a href="{{ route('profile.edit') }}" class="sidebar-nav-link">
          <svg><use href="#i-gear"/></svg>
          <span>Profil Saya</span>
        </a>
      </nav>

      <div class="flex-1"></div>

      <div class="pt-4 border-t border-slate-100 space-y-2.5">
        <a href="{{ route('profile.edit') }}" class="flex items-center gap-3 p-2.5 rounded-xl bg-[#F7F9FC] border border-[#E5EAF2] no-underline">
          <div class="relative w-9 h-9 rounded-xl bg-[#123F70] text-white font-bold text-xs flex items-center justify-center shrink-0 overflow-hidden">
            @if(!empty($user['avatar_url']))
              <img src="{{ $user['avatar_url'] }}" alt="{{ $user['name'] }}" class="w-full h-full object-cover object-top">
            @else
              {{ $user['initials'] ?? 'AL' }}
            @endif
            <span class="w-2.5 h-2.5 rounded-full bg-emerald-500 ring-2 ring-white absolute -bottom-0.5 -right-0.5"></span>
          </div>
          <div class="min-w-0 flex-1">
            <strong class="block text-[13px] font-semibold text-slate-900 truncate">{{ $user['name'] ?? 'Administrator' }}</strong>
            <small class="block text-[11px] text-slate-500 truncate">{{ $user['role'] ?? 'Administrator' }} · Aktif</small>
          </div>
        </a>

        <form action="{{ route('logout') }}" method="POST">
          @csrf
          <button type="submit" class="w-full h-9 px-3 rounded-xl border border-[#E5EAF2] bg-white hover:bg-rose-50 hover:border-rose-200 text-slate-600 hover:text-rose-600 text-xs font-semibold flex items-center justify-center gap-2 transition-colors cursor-pointer">
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2"><use href="#i-logout"/></svg>
            <span>Keluar Portal</span>
          </button>
        </form>
      </div>
    </aside>

    <!-- ===================================================================== -->
    <!-- MAIN CONTENT AREA                                                     -->
    <!-- ===================================================================== -->
    <main class="flex-1 min-w-0 bg-[#F7F9FC]">
      <div class="max-w-[1360px] mx-auto px-4 sm:px-6 lg:px-8 py-6 lg:py-8 space-y-6">

        <!-- Flash Notification: Success -->
        @if (session('success'))
          <div class="p-4 bg-emerald-50 border border-emerald-200 rounded-2xl flex items-center justify-between gap-3 text-emerald-800 text-[13px] font-medium shadow-[0_1px_2px_rgba(15,23,42,0.03)]">
            <div class="flex items-center gap-2.5 min-w-0">
              <span class="w-6 h-6 rounded-full bg-emerald-100 text-emerald-700 flex items-center justify-center shrink-0">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg>
              </span>
              <span class="leading-snug">{{ session('success') }}</span>
            </div>
            <button type="button" onclick="this.parentElement.remove()" class="w-7 h-7 rounded-lg text-emerald-600 hover:bg-emerald-100 flex items-center justify-center shrink-0 cursor-pointer" aria-label="Tutup notifikasi">✕</button>
          </div>
        @endif

        <!-- Flash Notification: Validation Errors -->
        @if ($errors->any())
          <div class="p-4 bg-rose-50 border border-rose-200 rounded-2xl text-rose-800 text-[13px] shadow-[0_1px_2px_rgba(15,23,42,0.03)]">
            <div class="font-semibold mb-1.5 flex items-center gap-2 text-rose-900">
              <svg class="w-4 h-4 text-rose-600 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
              <span>Terdapat beberapa kesalahan input:</span>
            </div>
            <ul class="list-disc list-inside text-xs space-y-1 text-rose-700">
              @foreach ($errors->all() as $err)
                <li>{{ $err }}</li>
              @endforeach
            </ul>
          </div>
        @endif

        <!-- 1. PAGE HEADER -->
        <header class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
          <div class="min-w-0">
            <p class="text-[11.5px] font-semibold uppercase tracking-wider text-[#123F70]/80 mb-1">
              Portal Administrasi Klinik Maristella
            </p>
            <div class="flex flex-wrap items-center gap-2.5">
              <h1 class="text-xl sm:text-2xl font-bold text-slate-900 tracking-tight">
                Manajemen Dokter &amp; Akun Login
              </h1>
              <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-[#EFF5FB] text-[#123F70] border border-[#C7D9EE]">
                {{ $stats['total_doctors'] }} Dokter
              </span>
            </div>
            <p class="text-[13.5px] text-slate-500 mt-1 leading-relaxed max-w-2xl">
              Kelola profil dokter, spesialisasi poliklinik, tarif konsultasi, jam praktik, dan kredensial akun portal dokter.
            </p>
          </div>

          <div class="flex flex-wrap items-center gap-2.5 shrink-0">
            <a href="{{ route('home') }}" target="_blank" class="h-10 px-4 rounded-xl border border-[#DCE3EC] bg-white hover:bg-[#EFF5FB]/60 hover:border-[#C7D9EE] text-slate-700 hover:text-[#123F70] font-semibold text-[13px] inline-flex items-center gap-2 transition-all shadow-[0_1px_2px_rgba(15,23,42,0.03)]">
              <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" stroke-width="1.9"><use href="#i-external"/></svg>
              <span>Lihat Tampilan Pasien</span>
            </a>

            <button type="button" onclick="openAddDoctorModal()" class="h-10 px-4.5 rounded-xl bg-[#123F70] hover:bg-[#0E3259] text-white font-semibold text-[13px] inline-flex items-center gap-2 transition-all shadow-xs active:scale-[0.99] cursor-pointer">
              <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2"><use href="#i-plus"/></svg>
              <span>Tambah Dokter</span>
            </button>
          </div>
        </header>

        <!-- 2. COMPACT & PROPORTIONAL KPI STAT CARDS -->
        <section class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4" aria-label="Statistik dokter">
          <!-- Stat 1: Total Dokter -->
          <div class="bg-white rounded-2xl border border-[#E5EAF2] p-4.5 shadow-[0_1px_2px_rgba(15,23,42,0.03)] flex items-start justify-between gap-3 hover:border-[#C7D9EE] transition-colors">
            <div class="min-w-0">
              <span class="text-[11px] font-semibold text-slate-500 uppercase tracking-wider block">Total Dokter</span>
              <strong class="text-2xl font-bold text-slate-900 mt-1.5 block tabular-nums leading-none">{{ $stats['total_doctors'] }}</strong>
              <span class="text-xs text-slate-500 mt-2 block">Tampil di portal pasien</span>
            </div>
            <div class="w-10 h-10 rounded-xl bg-[#EFF5FB] text-[#123F70] border border-[#DCE8F6] flex items-center justify-center shrink-0">
              <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8"><use href="#i-doctor"/></svg>
            </div>
          </div>

          <!-- Stat 2: Akun Portal Aktif -->
          <div class="bg-white rounded-2xl border border-[#E5EAF2] p-4.5 shadow-[0_1px_2px_rgba(15,23,42,0.03)] flex items-start justify-between gap-3 hover:border-emerald-200 transition-colors">
            <div class="min-w-0">
              <span class="text-[11px] font-semibold text-slate-500 uppercase tracking-wider block">Akun Portal Aktif</span>
              <strong class="text-2xl font-bold text-emerald-600 mt-1.5 block tabular-nums leading-none">{{ $stats['doctors_with_account'] }}</strong>
              <span class="inline-flex items-center gap-1.5 text-xs font-medium text-emerald-700 mt-2">
                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                Siap login ke /login/dokter
              </span>
            </div>
            <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-600 border border-emerald-100 flex items-center justify-center shrink-0">
              <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8"><use href="#i-lock"/></svg>
            </div>
          </div>

          <!-- Stat 3: Poliklinik Aktif -->
          <div class="bg-white rounded-2xl border border-[#E5EAF2] p-4.5 shadow-[0_1px_2px_rgba(15,23,42,0.03)] flex items-start justify-between gap-3 hover:border-[#C7D9EE] transition-colors">
            <div class="min-w-0">
              <span class="text-[11px] font-semibold text-slate-500 uppercase tracking-wider block">Poliklinik Aktif</span>
              <strong class="text-2xl font-bold text-slate-900 mt-1.5 block tabular-nums leading-none">{{ $stats['total_polis'] }}</strong>
              <span class="text-xs text-slate-500 mt-2 block">Departemen spesialisasi</span>
            </div>
            <div class="w-10 h-10 rounded-xl bg-sky-50 text-sky-700 border border-sky-100 flex items-center justify-center shrink-0">
              <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8"><use href="#i-building"/></svg>
            </div>
          </div>

          <!-- Stat 4: Rata-rata Tarif Sesi -->
          <div class="bg-white rounded-2xl border border-[#E5EAF2] p-4.5 shadow-[0_1px_2px_rgba(15,23,42,0.03)] flex items-start justify-between gap-3 hover:border-[#C7D9EE] transition-colors">
            <div class="min-w-0">
              <span class="text-[11px] font-semibold text-slate-500 uppercase tracking-wider block">Rata-rata Tarif</span>
              <strong class="text-xl sm:text-2xl font-bold text-slate-900 mt-1.5 block tabular-nums leading-none whitespace-nowrap">Rp {{ number_format($stats['avg_fee'], 0, ',', '.') }}</strong>
              <span class="text-xs text-slate-500 mt-2 block">Sesi konsultasi dasar</span>
            </div>
            <div class="w-10 h-10 rounded-xl bg-amber-50 text-amber-600 border border-amber-100 flex items-center justify-center shrink-0">
              <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8"><use href="#i-bill"/></svg>
            </div>
          </div>
        </section>

        <!-- 3. SEARCH & POLIKLINIK FILTER BAR -->
        <section aria-label="Pencarian dan filter dokter">
          <form method="GET" action="{{ route('admin.doctors.index') }}" class="bg-white rounded-2xl border border-[#E5EAF2] p-4 shadow-[0_1px_2px_rgba(15,23,42,0.03)] flex flex-col md:flex-row md:items-center gap-3">
            <div class="relative flex-1 min-w-0">
              <svg class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" stroke-width="2"><use href="#i-search"/></svg>
              <input
                type="text"
                name="q"
                value="{{ $search }}"
                placeholder="Cari nama dokter, spesialisasi, poliklinik, atau email..."
                class="w-full h-10 pl-10 pr-4 rounded-xl border border-[#DCE3EC] bg-[#F7F9FC] text-[13px] text-slate-900 placeholder:text-slate-400 focus:bg-white focus:border-[#123F70] focus:ring-2 focus:ring-[#123F70]/15 outline-none transition-all"
              >
            </div>

            <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2.5 shrink-0">
              <div class="relative">
                <select
                  name="poli_id"
                  onchange="this.form.submit()"
                  aria-label="Filter Poliklinik"
                  class="poli-filter-select w-full sm:w-auto h-10 pl-3.5 pr-9 rounded-xl border border-[#DCE3EC] bg-[#F7F9FC] text-[13px] font-medium text-slate-700 outline-none focus:bg-white focus:border-[#123F70] focus:ring-2 focus:ring-[#123F70]/15 transition-all cursor-pointer"
                >
                  <option value="">Semua Poliklinik ({{ $stats['total_polis'] }})</option>
                  @foreach ($polis as $poli)
                    <option value="{{ $poli->id }}" {{ (string)$selectedPoliId === (string)$poli->id ? 'selected' : '' }}>
                      {{ $poli->nama_poli }} ({{ $poli->name_en ?? $poli->slug }})
                    </option>
                  @endforeach
                </select>
                <svg class="w-4 h-4 text-slate-400 pointer-events-none absolute right-3 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
              </div>

              <button type="submit" class="h-10 px-4 rounded-xl bg-[#123F70] hover:bg-[#0E3259] text-white font-semibold text-[13px] inline-flex items-center justify-center gap-1.5 transition-all cursor-pointer">
                <span>Filter</span>
              </button>

              @if ($search !== '' || !empty($selectedPoliId))
                <a href="{{ route('admin.doctors.index') }}" class="h-10 px-3.5 rounded-xl border border-[#DCE3EC] bg-white hover:bg-slate-50 text-slate-600 text-[13px] font-semibold inline-flex items-center justify-center transition-colors">
                  Reset
                </a>
              @endif
            </div>
          </form>
        </section>

        <!-- 4. DOCTORS DIRECTORY TABLE (DESKTOP/TABLET) & CARDS (MOBILE) -->
        <section aria-label="Daftar dokter">
          <div class="bg-white rounded-2xl border border-[#E5EAF2] shadow-[0_1px_2px_rgba(15,23,42,0.03)] overflow-hidden">

            <!-- Table Card Header -->
            <div class="px-5 py-4 border-b border-[#EEF2F7] flex flex-wrap items-center justify-between gap-2">
              <div class="flex items-center gap-2.5">
                <h2 class="text-[15px] font-semibold text-slate-900">Daftar Dokter Terdaftar</h2>
                <span class="px-2 py-0.5 rounded-md bg-slate-100 text-slate-600 text-[11.5px] font-semibold tabular-nums">
                  {{ $doctors->count() }} hasil
                </span>
              </div>
              @if ($search !== '' || !empty($selectedPoliId))
                <span class="text-xs text-slate-500">
                  Filter aktif
                  @if ($search !== '') · Kata kunci: <strong class="text-slate-700">"{{ $search }}"</strong> @endif
                </span>
              @else
                <span class="text-xs text-slate-500 hidden sm:inline">Klik ikon aksi untuk melihat detail, mengedit akun, atau menghapus dokter</span>
              @endif
            </div>

            <!-- Desktop Table View (>= xl) -->
            <div class="hidden xl:block overflow-x-auto custom-scrollbar">
              <table class="w-full text-left border-collapse">
                <thead class="bg-[#F7F9FC] border-b border-[#E5EAF2] text-slate-500 uppercase font-semibold text-[11px] tracking-wider">
                  <tr>
                    <th class="py-3.5 px-5 whitespace-nowrap">Dokter</th>
                    <th class="py-3.5 px-4 whitespace-nowrap">Poliklinik &amp; Spesialisasi</th>
                    <th class="py-3.5 px-4 whitespace-nowrap">Akun Login Portal</th>
                    <th class="py-3.5 px-4 whitespace-nowrap">Tarif Sesi</th>
                    <th class="py-3.5 px-4 whitespace-nowrap">Jam Praktik &amp; Pengalaman</th>
                    <th class="py-3.5 px-4 text-center whitespace-nowrap">Pasien</th>
                    <th class="py-3.5 px-5 text-right whitespace-nowrap">Aksi</th>
                  </tr>
                </thead>
                <tbody class="divide-y divide-[#EEF2F7] text-[13px] text-slate-600">
                  @forelse ($doctors as $doc)
                    <tr class="hover:bg-[#F7F9FC]/80 transition-colors">

                      <!-- 1. Foto, Nama & ID Dokter -->
                      <td class="py-4 px-5">
                        <div class="flex items-center gap-3.5">
                          <div class="w-11 h-11 rounded-xl bg-[#EFF5FB] border border-[#DCE6F3] overflow-hidden flex items-end justify-center shrink-0">
                            <img
                              src="{{ asset($doc->image ?: 'images/doctors/doctor-1.png') }}"
                              alt="{{ $doc->nama_dokter }}"
                              class="w-full h-full object-contain object-bottom"
                              onerror="this.src='{{ asset('images/doctors/doctor-1.png') }}'"
                            >
                          </div>
                          <div class="min-w-0">
                            <strong class="text-[13.5px] font-semibold text-slate-900 block leading-snug">
                              {{ $doc->nama_dokter }}
                            </strong>
                            <span class="text-slate-400 font-mono text-[11px] mt-0.5 block">
                              #DOC-{{ str_pad((string) $doc->id, 3, '0', STR_PAD_LEFT) }}
                            </span>
                          </div>
                        </div>
                      </td>

                      <!-- 2. Poliklinik & Spesialisasi -->
                      <td class="py-4 px-4">
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-md text-[11px] font-semibold bg-[#EFF5FB] text-[#123F70] border border-[#D4E2F4]">
                          {{ $doc->poli?->nama_poli ?? 'Umum' }}
                        </span>
                        <span class="block text-[12.5px] font-medium text-slate-700 mt-1.5 leading-snug max-w-[230px]">
                          {{ $doc->spesialisasi }}
                        </span>
                      </td>

                      <!-- 3. Akun Login Portal -->
                      <td class="py-4 px-4">
                        @if ($doc->user)
                          <div class="space-y-1">
                            <span class="font-medium text-slate-800 block text-[12.5px] break-all sm:break-normal">
                              {{ $doc->user->email }}
                            </span>
                            <span class="inline-flex items-center gap-1.5 text-[11px] font-semibold text-emerald-700 bg-emerald-50 px-2 py-0.5 rounded-full border border-emerald-200/80">
                              <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                              Aktif · Role Dokter
                            </span>
                          </div>
                        @else
                          <span class="inline-flex items-center gap-1.5 text-[11px] font-semibold text-amber-700 bg-amber-50 px-2.5 py-1 rounded-full border border-amber-200">
                            <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                            Belum ada akun login
                          </span>
                        @endif
                      </td>

                      <!-- 4. Tarif Konsultasi -->
                      <td class="py-4 px-4 whitespace-nowrap">
                        <span class="font-semibold text-slate-900 text-[13px] tabular-nums block">
                          {{ $doc->price ?: 'Rp ' . number_format((float) $doc->price_num, 0, ',', '.') }}
                        </span>
                        <span class="text-[11px] text-slate-400 block mt-0.5">/ sesi konsultasi</span>
                      </td>

                      <!-- 5. Jam Praktik & Pengalaman -->
                      <td class="py-4 px-4">
                        <div class="space-y-1">
                          <span class="inline-flex items-center gap-1.5 text-[12.5px] font-medium text-slate-800 whitespace-nowrap">
                            <svg class="w-3.5 h-3.5 text-slate-400 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8"><use href="#i-clock"/></svg>
                            {{ $doc->availability ?: '09:00 - 17:00 WIB' }}
                          </span>
                          <span class="block text-[11.5px] text-slate-500">
                            Pengalaman: {{ $doc->experience ?: '5 tahun' }}
                          </span>
                        </div>
                      </td>

                      <!-- 6. Jumlah Pasien -->
                      <td class="py-4 px-4 text-center">
                        <span
                          class="inline-flex items-center justify-center gap-1 min-w-[36px] h-7 px-2.5 rounded-full font-semibold bg-slate-100 text-slate-700 text-xs tabular-nums"
                          data-tooltip="Total {{ $doc->bookings_count ?? 0 }} janji temu pasien"
                        >
                          {{ $doc->bookings_count ?? 0 }}
                        </span>
                      </td>

                      <!-- 7. Aksi (Detail, Edit, Hapus dengan Tooltip) -->
                      <td class="py-4 px-5 text-right whitespace-nowrap">
                        <div class="inline-flex items-center justify-end gap-1.5">
                          <button
                            type="button"
                            onclick="openDetailDoctorModal({{ $doc->id }})"
                            data-tooltip="Lihat Detail Dokter"
                            aria-label="Lihat Detail Dokter {{ $doc->nama_dokter }}"
                            class="w-8 h-8 rounded-lg border border-[#DCE3EC] bg-white hover:border-[#123F70]/40 hover:bg-[#EFF5FB] text-slate-600 hover:text-[#123F70] inline-flex items-center justify-center transition-all cursor-pointer"
                          >
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8"><use href="#i-eye"/></svg>
                          </button>

                          <button
                            type="button"
                            onclick="openEditDoctorModal({{ $doc->id }})"
                            data-tooltip="Edit Data &amp; Akun Dokter"
                            aria-label="Edit Data &amp; Akun Dokter {{ $doc->nama_dokter }}"
                            class="w-8 h-8 rounded-lg border border-[#DCE3EC] bg-white hover:border-[#123F70]/40 hover:bg-[#EFF5FB] text-slate-600 hover:text-[#123F70] inline-flex items-center justify-center transition-all cursor-pointer"
                          >
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="1.8"><use href="#i-edit"/></svg>
                          </button>

                          <button
                            type="button"
                            onclick="confirmDeleteDoctor({{ $doc->id }}, {{ \Illuminate\Support\Js::from($doc->nama_dokter) }})"
                            data-tooltip="Hapus Dokter"
                            aria-label="Hapus Dokter {{ $doc->nama_dokter }}"
                            class="w-8 h-8 rounded-lg border border-[#DCE3EC] bg-white hover:border-rose-300 hover:bg-rose-50 text-slate-500 hover:text-rose-600 inline-flex items-center justify-center transition-all cursor-pointer"
                          >
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="1.8"><use href="#i-trash"/></svg>
                          </button>
                        </div>
                      </td>

                    </tr>
                  @empty
                    <tr>
                      <td colspan="7" class="py-14 px-6 text-center text-slate-400">
                        <div class="max-w-sm mx-auto">
                          <div class="w-12 h-12 rounded-2xl bg-slate-100 text-slate-400 flex items-center justify-center mx-auto mb-3">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><line x1="18" y1="8" x2="23" y2="13"/><line x1="23" y1="8" x2="18" y2="13"/></svg>
                          </div>
                          <p class="font-semibold text-sm text-slate-800">Tidak ada dokter ditemukan</p>
                          <p class="text-xs text-slate-500 mt-1">Coba sesuaikan kata kunci pencarian, ubah filter poliklinik, atau tambahkan dokter baru.</p>
                        </div>
                      </td>
                    </tr>
                  @endforelse
                </tbody>
              </table>
            </div>

            <!-- Tablet & Mobile Card Grid View (< xl) -->
            <div class="xl:hidden grid grid-cols-1 md:grid-cols-2 gap-4 p-4 bg-[#F7F9FC]/40">
              @forelse ($doctors as $doc)
                <div class="p-4 rounded-2xl bg-white border border-[#E5EAF2] shadow-[0_1px_2px_rgba(15,23,42,0.03)] flex flex-col justify-between space-y-3.5">
                  <!-- Top: Photo + Name + ID + Poli -->
                  <div class="flex items-start justify-between gap-3">
                    <div class="flex items-center gap-3 min-w-0">
                      <div class="w-12 h-12 rounded-xl bg-[#EFF5FB] border border-[#DCE6F3] overflow-hidden flex items-end justify-center shrink-0">
                        <img
                          src="{{ asset($doc->image ?: 'images/doctors/doctor-1.png') }}"
                          alt="{{ $doc->nama_dokter }}"
                          class="w-full h-full object-contain object-bottom"
                          onerror="this.src='{{ asset('images/doctors/doctor-1.png') }}'"
                        >
                      </div>
                      <div class="min-w-0">
                        <strong class="text-sm font-semibold text-slate-900 block leading-snug">{{ $doc->nama_dokter }}</strong>
                        <span class="text-[11px] font-mono text-slate-400 block mt-0.5">#DOC-{{ str_pad((string) $doc->id, 3, '0', STR_PAD_LEFT) }}</span>
                      </div>
                    </div>
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-md text-[11px] font-semibold bg-[#EFF5FB] text-[#123F70] border border-[#D4E2F4] shrink-0">
                      {{ $doc->poli?->nama_poli ?? 'Umum' }}
                    </span>
                  </div>

                  <!-- Details Grid -->
                  <div class="grid grid-cols-2 gap-3 p-3 rounded-xl bg-[#F7F9FC] border border-[#EEF2F7] text-xs">
                    <div class="col-span-2">
                      <span class="text-[10.5px] font-semibold uppercase tracking-wider text-slate-400 block">Spesialisasi</span>
                      <span class="font-medium text-slate-700 mt-0.5 block">{{ $doc->spesialisasi }}</span>
                    </div>

                    <div class="col-span-2">
                      <span class="text-[10.5px] font-semibold uppercase tracking-wider text-slate-400 block">Akun Login Portal</span>
                      @if ($doc->user)
                        <div class="flex flex-wrap items-center gap-2 mt-0.5">
                          <span class="font-medium text-slate-800 break-all">{{ $doc->user->email }}</span>
                          <span class="inline-flex items-center gap-1 text-[10.5px] font-semibold text-emerald-700 bg-emerald-50 px-2 py-0.5 rounded-full border border-emerald-200/80">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                            Aktif
                          </span>
                        </div>
                      @else
                        <span class="inline-flex items-center gap-1 text-[10.5px] font-semibold text-amber-700 bg-amber-50 px-2 py-0.5 rounded-full border border-amber-200 mt-1">
                          Belum ada akun login
                        </span>
                      @endif
                    </div>

                    <div>
                      <span class="text-[10.5px] font-semibold uppercase tracking-wider text-slate-400 block">Tarif Sesi</span>
                      <span class="font-semibold text-slate-900 mt-0.5 block tabular-nums">{{ $doc->price ?: 'Rp ' . number_format((float) $doc->price_num, 0, ',', '.') }}</span>
                    </div>

                    <div>
                      <span class="text-[10.5px] font-semibold uppercase tracking-wider text-slate-400 block">Jumlah Pasien</span>
                      <span class="font-semibold text-slate-900 mt-0.5 block tabular-nums">{{ $doc->bookings_count ?? 0 }} pasien</span>
                    </div>

                    <div>
                      <span class="text-[10.5px] font-semibold uppercase tracking-wider text-slate-400 block">Jam Praktik</span>
                      <span class="font-medium text-slate-700 mt-0.5 block">{{ $doc->availability ?: '09:00 - 17:00 WIB' }}</span>
                    </div>

                    <div>
                      <span class="text-[10.5px] font-semibold uppercase tracking-wider text-slate-400 block">Pengalaman</span>
                      <span class="font-medium text-slate-700 mt-0.5 block">{{ $doc->experience ?: '5 tahun' }}</span>
                    </div>
                  </div>

                  <!-- Mobile Actions -->
                  <div class="flex items-center gap-2">
                    <button
                      type="button"
                      onclick="openDetailDoctorModal({{ $doc->id }})"
                      class="flex-1 h-9 px-3 rounded-xl border border-[#DCE3EC] bg-white hover:bg-[#EFF5FB] text-slate-700 hover:text-[#123F70] text-xs font-semibold inline-flex items-center justify-center gap-1.5 transition-colors cursor-pointer"
                    >
                      <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="1.8"><use href="#i-eye"/></svg>
                      <span>Detail</span>
                    </button>

                    <button
                      type="button"
                      onclick="openEditDoctorModal({{ $doc->id }})"
                      class="flex-1 h-9 px-3 rounded-xl border border-[#DCE3EC] bg-white hover:bg-[#EFF5FB] text-slate-700 hover:text-[#123F70] text-xs font-semibold inline-flex items-center justify-center gap-1.5 transition-colors cursor-pointer"
                    >
                      <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="1.8"><use href="#i-edit"/></svg>
                      <span>Edit</span>
                    </button>

                    <button
                      type="button"
                      onclick="confirmDeleteDoctor({{ $doc->id }}, {{ \Illuminate\Support\Js::from($doc->nama_dokter) }})"
                      class="h-9 px-3 rounded-xl border border-rose-200 bg-rose-50/70 hover:bg-rose-100 text-rose-600 text-xs font-semibold inline-flex items-center justify-center gap-1.5 transition-colors cursor-pointer"
                      aria-label="Hapus Dokter {{ $doc->nama_dokter }}"
                    >
                      <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="1.8"><use href="#i-trash"/></svg>
                      <span>Hapus</span>
                    </button>
                  </div>
                </div>
              @empty
                <div class="md:col-span-2 py-12 px-4 text-center text-slate-400">
                  <p class="font-semibold text-sm text-slate-700">Tidak ada dokter ditemukan</p>
                  <p class="text-xs text-slate-500 mt-1">Coba sesuaikan kata kunci pencarian atau tambahkan dokter baru.</p>
                </div>
              @endforelse
            </div>

          </div>
        </section>

      </div>
    </main>
  </div>

  <!-- ========================================================================= -->
  <!-- MODAL: DETAIL DOKTER & AKUN PORTAL                                        -->
  <!-- ========================================================================= -->
  <div id="detailDoctorModalBackdrop" class="fixed inset-0 bg-slate-900/55 backdrop-blur-[2px] z-50 hidden opacity-0 transition-opacity duration-200 flex items-center justify-center p-4">
    <div id="detailDoctorModal" class="bg-white w-full max-w-xl rounded-2xl shadow-2xl border border-[#E5EAF2] flex flex-col max-h-[92vh] overflow-hidden transform scale-95 transition-all duration-200" role="dialog" aria-modal="true" aria-labelledby="detail-doctor-title">

      <!-- Modal Header -->
      <div class="px-6 py-4 border-b border-[#EEF2F7] flex items-center justify-between bg-[#F7F9FC]">
        <div class="flex items-center gap-3 min-w-0">
          <div class="w-9 h-9 rounded-xl bg-[#EFF5FB] text-[#123F70] border border-[#C7D9EE] flex items-center justify-center shrink-0">
            <svg class="w-4.5 h-4.5" fill="none" stroke="currentColor" stroke-width="1.8"><use href="#i-eye"/></svg>
          </div>
          <div class="min-w-0">
            <h3 id="detail-doctor-title" class="text-base font-bold text-slate-900">Detail Profil Dokter</h3>
            <p class="text-xs text-slate-500 truncate">Informasi profil klinis, jadwal praktik, dan akun login portal</p>
          </div>
        </div>
        <button type="button" onclick="closeDetailDoctorModal()" class="w-8 h-8 rounded-full text-slate-400 hover:text-slate-700 hover:bg-slate-200/60 flex items-center justify-center transition-colors cursor-pointer" aria-label="Tutup modal detail">✕</button>
      </div>

      <!-- Modal Body -->
      <div class="overflow-y-auto p-6 space-y-5 custom-scrollbar">
        <!-- Profile Summary -->
        <div class="flex flex-col sm:flex-row sm:items-center gap-4 p-4 rounded-2xl bg-[#F7F9FC] border border-[#E5EAF2]">
          <div class="w-16 h-16 rounded-2xl bg-[#EFF5FB] border border-[#DCE6F3] overflow-hidden flex items-end justify-center shrink-0">
            <img id="detail-doctor-img" src="{{ asset('images/doctors/doctor-1.png') }}" alt="Foto Dokter" class="w-full h-full object-contain object-bottom">
          </div>
          <div class="min-w-0 flex-1">
            <div class="flex flex-wrap items-center gap-2">
              <span id="detail-doctor-code" class="text-[11px] font-mono font-semibold text-slate-500 bg-white px-2 py-0.5 rounded-md border border-[#E5EAF2]">#DOC-001</span>
              <span id="detail-doctor-poli" class="inline-flex items-center px-2.5 py-0.5 rounded-md text-[11px] font-semibold bg-[#EFF5FB] text-[#123F70] border border-[#D4E2F4]">Poliklinik</span>
            </div>
            <h4 id="detail-doctor-name" class="text-base font-bold text-slate-900 mt-1.5">-</h4>
            <p id="detail-doctor-specialty" class="text-xs font-medium text-slate-600 mt-0.5">-</p>
          </div>
        </div>

        <!-- Metrics Grid -->
        <div class="grid grid-cols-2 sm:grid-cols-3 gap-3">
          <div class="p-3.5 rounded-xl border border-[#E5EAF2] bg-white">
            <span class="text-[11px] font-semibold uppercase tracking-wider text-slate-400 block">Tarif Konsultasi</span>
            <strong id="detail-doctor-price" class="text-sm font-bold text-slate-900 mt-1 block tabular-nums">-</strong>
          </div>
          <div class="p-3.5 rounded-xl border border-[#E5EAF2] bg-white">
            <span class="text-[11px] font-semibold uppercase tracking-wider text-slate-400 block">Jam Praktik</span>
            <strong id="detail-doctor-availability" class="text-sm font-semibold text-slate-800 mt-1 block">-</strong>
          </div>
          <div class="p-3.5 rounded-xl border border-[#E5EAF2] bg-white col-span-2 sm:col-span-1">
            <span class="text-[11px] font-semibold uppercase tracking-wider text-slate-400 block">Pengalaman</span>
            <strong id="detail-doctor-experience" class="text-sm font-semibold text-slate-800 mt-1 block">-</strong>
          </div>
        </div>

        <!-- Account & Patient Stats -->
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
          <div class="p-4 rounded-xl border border-[#E5EAF2] bg-white space-y-1.5">
            <span class="text-[11px] font-semibold uppercase tracking-wider text-slate-400 block">Akun Login Portal</span>
            <div id="detail-doctor-account" class="text-xs font-medium text-slate-800">-</div>
          </div>
          <div class="p-4 rounded-xl border border-[#E5EAF2] bg-white space-y-1.5">
            <span class="text-[11px] font-semibold uppercase tracking-wider text-slate-400 block">Total Pasien / Janji Temu</span>
            <div class="flex items-center gap-2">
              <strong id="detail-doctor-bookings" class="text-base font-bold text-[#123F70] tabular-nums">0</strong>
              <span class="text-xs text-slate-500">tercatat di sistem</span>
            </div>
          </div>
        </div>

        <!-- Schedules -->
        <div class="p-4 rounded-xl border border-[#E5EAF2] bg-white space-y-2.5">
          <span class="text-[11px] font-semibold uppercase tracking-wider text-slate-400 block">Jadwal Praktik Mingguan</span>
          <div id="detail-doctor-schedules" class="space-y-2 text-xs text-slate-600">
            <span class="text-slate-400">Belum ada jadwal terdaftar.</span>
          </div>
        </div>
      </div>

      <!-- Modal Footer -->
      <div class="px-6 py-4 border-t border-[#EEF2F7] bg-[#F7F9FC] flex items-center justify-end gap-2.5">
        <button type="button" onclick="closeDetailDoctorModal()" class="h-10 px-4 rounded-xl border border-[#DCE3EC] bg-white hover:bg-slate-50 text-slate-700 font-semibold text-xs transition-colors cursor-pointer">
          Tutup
        </button>
        <button type="button" id="detail-edit-trigger" class="h-10 px-5 rounded-xl bg-[#123F70] hover:bg-[#0E3259] text-white font-semibold text-xs inline-flex items-center gap-2 transition-all shadow-xs cursor-pointer">
          <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2"><use href="#i-edit"/></svg>
          <span>Edit Data &amp; Akun</span>
        </button>
      </div>
    </div>
  </div>

  <!-- ========================================================================= -->
  <!-- MODAL: TAMBAH DOKTER BARU + AKUN LOGIN DOKTER                             -->
  <!-- ========================================================================= -->
  <div id="addDoctorModalBackdrop" class="fixed inset-0 bg-slate-900/55 backdrop-blur-[2px] z-50 hidden opacity-0 transition-opacity duration-200 flex items-center justify-center p-4">
    <div id="addDoctorModal" class="bg-white w-full max-w-2xl rounded-2xl shadow-2xl border border-[#E5EAF2] flex flex-col max-h-[92vh] overflow-hidden transform scale-95 transition-all duration-200" role="dialog" aria-modal="true" aria-labelledby="add-doctor-modal-title">

      <!-- Modal Header -->
      <div class="px-6 py-4 border-b border-[#EEF2F7] flex items-center justify-between bg-[#F7F9FC] sticky top-0 z-10">
        <div class="flex items-center gap-3 min-w-0">
          <div class="w-10 h-10 rounded-xl bg-[#EFF5FB] text-[#123F70] border border-[#C7D9EE] flex items-center justify-center shrink-0">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8"><use href="#i-doctor"/></svg>
          </div>
          <div class="min-w-0">
            <h3 id="add-doctor-modal-title" class="text-base font-bold text-slate-900">Pendaftaran Dokter &amp; Akun Baru</h3>
            <p class="text-xs text-slate-500">Profil dokter akan langsung tampil di portal pasien dan dokter bisa login ke sistem.</p>
          </div>
        </div>
        <button type="button" onclick="closeAddDoctorModal()" class="w-8 h-8 rounded-full text-slate-400 hover:text-slate-700 hover:bg-slate-200/60 flex items-center justify-center transition-colors cursor-pointer" aria-label="Tutup modal tambah dokter">✕</button>
      </div>

      <form action="{{ route('admin.doctors.store') }}" method="POST" enctype="multipart/form-data" class="flex-1 min-h-0 flex flex-col">
        @csrf

        <div class="flex-1 overflow-y-auto p-6 space-y-6 custom-scrollbar">
          <!-- SECTION 1: PROFIL & PRAKTIK DOKTER -->
        <div class="space-y-4">
          <div class="flex items-center gap-2 pb-2 border-b border-slate-100">
            <span class="w-5 h-5 rounded-full bg-[#123F70] text-white text-[11px] font-bold flex items-center justify-center">1</span>
            <h4 class="font-semibold text-slate-900 text-sm">Informasi Profil &amp; Praktik Dokter</h4>
          </div>

          <div class="space-y-4">
            <div>
              <label class="block text-xs font-semibold text-slate-700 mb-1.5">
                Nama Lengkap Dokter &amp; Gelar <span class="text-rose-500">*</span>
              </label>
              <input type="text" name="nama_dokter" required placeholder="Contoh: Dr. Budi Santoso, Sp.A" class="w-full px-3.5 py-2.5 rounded-xl border border-[#DCE3EC] text-[13px] focus:border-[#123F70] focus:ring-2 focus:ring-[#123F70]/15 outline-none transition-all placeholder:text-slate-400 bg-white">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
              <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1.5">
                  Poliklinik / Departemen <span class="text-rose-500">*</span>
                </label>
                <select name="poli_id" id="add-poli-id" required class="w-full px-3.5 py-2.5 rounded-xl border border-[#DCE3EC] bg-white text-[13px] focus:border-[#123F70] focus:ring-2 focus:ring-[#123F70]/15 outline-none transition-all">
                  <option value="">Pilih Poliklinik...</option>
                  @foreach ($polis as $poli)
                    <option value="{{ $poli->id }}" data-name="{{ $poli->name_en ?? $poli->nama_poli }}">
                      {{ $poli->nama_poli }} ({{ $poli->name_en ?? $poli->slug }})
                    </option>
                  @endforeach
                </select>
              </div>

              <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1.5">
                  Spesialisasi Klinis
                </label>
                <input type="text" name="spesialisasi" placeholder="Contoh: Dokter Spesialis Anak" class="w-full px-3.5 py-2.5 rounded-xl border border-[#DCE3EC] text-[13px] focus:border-[#123F70] focus:ring-2 focus:ring-[#123F70]/15 outline-none transition-all placeholder:text-slate-400 bg-white">
              </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
              <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1.5">
                  Tarif Sesi (Rp) <span class="text-rose-500">*</span>
                </label>
                <input type="number" name="price_num" value="180000" min="0" step="5000" required placeholder="180000" class="w-full px-3.5 py-2.5 rounded-xl border border-[#DCE3EC] text-[13px] focus:border-[#123F70] focus:ring-2 focus:ring-[#123F70]/15 outline-none transition-all bg-white">
              </div>

              <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1.5">
                  Jam Praktik
                </label>
                <input type="text" name="availability" value="09:00 - 17:00 WIB" placeholder="09:00 - 17:00 WIB" class="w-full px-3.5 py-2.5 rounded-xl border border-[#DCE3EC] text-[13px] focus:border-[#123F70] focus:ring-2 focus:ring-[#123F70]/15 outline-none transition-all bg-white">
              </div>

              <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1.5">
                  Pengalaman
                </label>
                <input type="text" name="experience" value="5 tahun" placeholder="5 tahun" class="w-full px-3.5 py-2.5 rounded-xl border border-[#DCE3EC] text-[13px] focus:border-[#123F70] focus:ring-2 focus:ring-[#123F70]/15 outline-none transition-all bg-white">
              </div>
            </div>

            <!-- Foto Profil Dokter -->
            <div>
              <label class="block text-xs font-semibold text-slate-700 mb-1.5">
                Foto Profil Dokter
              </label>
              <div class="flex items-center gap-4 p-3.5 bg-[#F7F9FC] rounded-2xl border border-[#E5EAF2]">
                <div class="relative w-16 h-16 rounded-2xl overflow-hidden bg-[#EFF5FB] border border-[#DCE6F3] shrink-0 flex items-center justify-center">
                  <img id="add-doctor-img-preview" src="{{ asset('images/doctors/doctor-1.png') }}" alt="Preview Foto Dokter" class="w-full h-full object-contain">
                </div>

                <div class="flex-1 min-w-0">
                  <label for="add-doctor-file-input" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-white border border-[#DCE3EC] hover:border-[#123F70] hover:bg-[#EFF5FB]/50 text-[#123F70] text-xs font-semibold cursor-pointer transition-all">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/></svg>
                    <span>Upload Foto Dokter</span>
                  </label>
                  <input type="file" id="add-doctor-file-input" name="image_file" accept="image/*" class="hidden" onchange="previewAddDoctorImage(this)">
                  <span id="add-doctor-filename" class="text-[11px] text-slate-500 block mt-1.5 leading-relaxed">Format: JPG, PNG, WEBP (Maks. 2 MB). Default foto klinik digunakan jika kosong.</span>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- SECTION 2: AKUN LOGIN PORTAL DOKTER -->
        <div class="space-y-4">
          <div class="flex items-center gap-2 pb-2 border-b border-slate-100">
            <span class="w-5 h-5 rounded-full bg-emerald-600 text-white text-[11px] font-bold flex items-center justify-center">2</span>
            <h4 class="font-semibold text-slate-900 text-sm">Pendaftaran Akun Login Portal Dokter</h4>
          </div>

          <div class="p-3.5 bg-[#EFF5FB] border border-[#D4E2F4] rounded-xl text-xs text-[#123F70] flex items-start gap-2.5">
            <svg class="w-4 h-4 text-[#123F70] shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/></svg>
            <span>Akun ini otomatis dibuatkan hak akses role <b>Dokter</b>. Dokter dapat langsung login ke portal <code class="font-mono bg-white/70 px-1 py-0.5 rounded">/login/dokter</code> menggunakan email dan password di bawah ini.</span>
          </div>

          <div class="space-y-4">
            <div>
              <label class="block text-xs font-semibold text-slate-700 mb-1.5">
                Email Login Dokter <span class="text-rose-500">*</span>
              </label>
              <input type="email" name="email" required placeholder="Contoh: budi@aihealth.com" class="w-full px-3.5 py-2.5 rounded-xl border border-[#DCE3EC] text-[13px] focus:border-[#123F70] focus:ring-2 focus:ring-[#123F70]/15 outline-none transition-all placeholder:text-slate-400 bg-white">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
              <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1.5">
                  Kata Sandi (Password) <span class="text-rose-500">*</span>
                </label>
                <input type="password" name="password" required minlength="6" placeholder="Minimal 6 karakter" class="w-full px-3.5 py-2.5 rounded-xl border border-[#DCE3EC] text-[13px] focus:border-[#123F70] focus:ring-2 focus:ring-[#123F70]/15 outline-none transition-all bg-white">
              </div>

              <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1.5">
                  Ulangi Kata Sandi <span class="text-rose-500">*</span>
                </label>
                <input type="password" name="password_confirmation" required minlength="6" placeholder="Ketik ulang kata sandi" class="w-full px-3.5 py-2.5 rounded-xl border border-[#DCE3EC] text-[13px] focus:border-[#123F70] focus:ring-2 focus:ring-[#123F70]/15 outline-none transition-all bg-white">
              </div>
            </div>
          </div>
        </div>
        </div>

        <!-- Sticky Action Footer -->
        <div class="px-6 py-4 border-t border-[#EEF2F7] bg-[#F7F9FC] flex items-center justify-end gap-2.5 shrink-0">
          <button type="button" onclick="closeAddDoctorModal()" class="h-10 px-4.5 rounded-xl border border-[#DCE3EC] bg-white hover:bg-slate-50 text-slate-700 font-semibold text-xs transition-colors cursor-pointer">
            Batal
          </button>
          <button type="submit" class="h-10 px-5 rounded-xl bg-[#123F70] hover:bg-[#0E3259] text-white font-semibold text-xs inline-flex items-center gap-2 transition-all shadow-xs cursor-pointer">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2"><use href="#i-check"/></svg>
            <span>Simpan &amp; Daftarkan Dokter</span>
          </button>
        </div>
      </form>
    </div>
  </div>

  <!-- ========================================================================= -->
  <!-- MODAL: EDIT DOKTER & AKUN                                                 -->
  <!-- ========================================================================= -->
  <div id="editDoctorModalBackdrop" class="fixed inset-0 bg-slate-900/55 backdrop-blur-[2px] z-50 hidden opacity-0 transition-opacity duration-200 flex items-center justify-center p-4">
    <div id="editDoctorModal" class="bg-white w-full max-w-2xl rounded-2xl shadow-2xl border border-[#E5EAF2] flex flex-col max-h-[92vh] overflow-hidden transform scale-95 transition-all duration-200" role="dialog" aria-modal="true" aria-labelledby="edit-doctor-modal-title">

      <!-- Modal Header -->
      <div class="px-6 py-4 border-b border-[#EEF2F7] flex items-center justify-between bg-[#F7F9FC] sticky top-0 z-10">
        <div class="flex items-center gap-3 min-w-0">
          <div class="w-10 h-10 rounded-xl bg-[#EFF5FB] text-[#123F70] border border-[#C7D9EE] flex items-center justify-center shrink-0">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8"><use href="#i-edit"/></svg>
          </div>
          <div class="min-w-0">
            <h3 id="edit-doctor-modal-title" class="text-base font-bold text-slate-900">Perbarui Data Dokter &amp; Akun</h3>
            <p class="text-xs text-slate-500">Ubah profil dokter, tarif konsultasi, jam praktik, dan kredensial login portal.</p>
          </div>
        </div>
        <button type="button" onclick="closeEditDoctorModal()" class="w-8 h-8 rounded-full text-slate-400 hover:text-slate-700 hover:bg-slate-200/60 flex items-center justify-center transition-colors cursor-pointer" aria-label="Tutup modal edit">✕</button>
      </div>

      <form id="editDoctorForm" method="POST" enctype="multipart/form-data" class="flex-1 min-h-0 flex flex-col">
        @csrf
        @method('PUT')

        <div class="flex-1 overflow-y-auto p-6 space-y-6 custom-scrollbar">
          <!-- SECTION 1: PROFIL & PRAKTIK DOKTER -->
        <div class="space-y-4">
          <div class="flex items-center gap-2 pb-2 border-b border-slate-100">
            <span class="w-5 h-5 rounded-full bg-[#123F70] text-white text-[11px] font-bold flex items-center justify-center">1</span>
            <h4 class="font-semibold text-slate-900 text-sm">Informasi Profil &amp; Praktik Dokter</h4>
          </div>

          <div class="space-y-4">
            <div>
              <label class="block text-xs font-semibold text-slate-700 mb-1.5">
                Nama Lengkap Dokter &amp; Gelar <span class="text-rose-500">*</span>
              </label>
              <input type="text" id="edit-nama-dokter" name="nama_dokter" required class="w-full px-3.5 py-2.5 rounded-xl border border-[#DCE3EC] text-[13px] focus:border-[#123F70] focus:ring-2 focus:ring-[#123F70]/15 outline-none transition-all bg-white">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
              <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1.5">
                  Poliklinik / Departemen <span class="text-rose-500">*</span>
                </label>
                <select name="poli_id" id="edit-poli-id" required class="w-full px-3.5 py-2.5 rounded-xl border border-[#DCE3EC] bg-white text-[13px] focus:border-[#123F70] focus:ring-2 focus:ring-[#123F70]/15 outline-none transition-all">
                  @foreach ($polis as $poli)
                    <option value="{{ $poli->id }}">{{ $poli->nama_poli }} ({{ $poli->name_en ?? $poli->slug }})</option>
                  @endforeach
                </select>
              </div>

              <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1.5">
                  Spesialisasi Klinis
                </label>
                <input type="text" id="edit-spesialisasi" name="spesialisasi" class="w-full px-3.5 py-2.5 rounded-xl border border-[#DCE3EC] text-[13px] focus:border-[#123F70] focus:ring-2 focus:ring-[#123F70]/15 outline-none transition-all bg-white">
              </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
              <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1.5">
                  Tarif Sesi (Rp) <span class="text-rose-500">*</span>
                </label>
                <input type="number" id="edit-price-num" name="price_num" min="0" step="5000" required class="w-full px-3.5 py-2.5 rounded-xl border border-[#DCE3EC] text-[13px] focus:border-[#123F70] focus:ring-2 focus:ring-[#123F70]/15 outline-none transition-all bg-white">
              </div>

              <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1.5">
                  Jam Praktik
                </label>
                <input type="text" id="edit-availability" name="availability" class="w-full px-3.5 py-2.5 rounded-xl border border-[#DCE3EC] text-[13px] focus:border-[#123F70] focus:ring-2 focus:ring-[#123F70]/15 outline-none transition-all bg-white">
              </div>

              <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1.5">
                  Pengalaman
                </label>
                <input type="text" id="edit-experience" name="experience" class="w-full px-3.5 py-2.5 rounded-xl border border-[#DCE3EC] text-[13px] focus:border-[#123F70] focus:ring-2 focus:ring-[#123F70]/15 outline-none transition-all bg-white">
              </div>
            </div>

            <!-- Foto Profil Dokter -->
            <div>
              <label class="block text-xs font-semibold text-slate-700 mb-1.5">
                Foto Profil Dokter
              </label>
              <div class="flex items-center gap-4 p-3.5 bg-[#F7F9FC] rounded-2xl border border-[#E5EAF2]">
                <div class="relative w-16 h-16 rounded-2xl overflow-hidden bg-[#EFF5FB] border border-[#DCE6F3] shrink-0 flex items-center justify-center">
                  <img id="edit-doctor-img-preview" src="{{ asset('images/doctors/doctor-1.png') }}" alt="Foto Dokter" class="w-full h-full object-contain">
                </div>

                <div class="flex-1 min-w-0">
                  <label for="edit-doctor-file-input" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-white border border-[#DCE3EC] hover:border-[#123F70] hover:bg-[#EFF5FB]/50 text-[#123F70] text-xs font-semibold cursor-pointer transition-all">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/></svg>
                    <span>Ganti Foto Dokter</span>
                  </label>
                  <input type="file" id="edit-doctor-file-input" name="image_file" accept="image/*" class="hidden" onchange="previewEditDoctorImage(this)">
                  <span id="edit-doctor-filename" class="text-[11px] text-slate-500 block mt-1.5 leading-relaxed">Biarkan kosong jika tidak ingin mengganti foto saat ini.</span>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- SECTION 2: AKUN LOGIN PORTAL DOKTER -->
        <div class="space-y-4">
          <div class="flex items-center gap-2 pb-2 border-b border-slate-100">
            <span class="w-5 h-5 rounded-full bg-emerald-600 text-white text-[11px] font-bold flex items-center justify-center">2</span>
            <h4 class="font-semibold text-slate-900 text-sm">Akun Login Portal Dokter</h4>
          </div>

          <div class="space-y-4">
            <div>
              <label class="block text-xs font-semibold text-slate-700 mb-1.5">
                Email Login Dokter <span class="text-rose-500">*</span>
              </label>
              <input type="email" id="edit-email" name="email" required class="w-full px-3.5 py-2.5 rounded-xl border border-[#DCE3EC] text-[13px] focus:border-[#123F70] focus:ring-2 focus:ring-[#123F70]/15 outline-none transition-all bg-white">
            </div>

            <div class="p-4 bg-[#F7F9FC] border border-[#E5EAF2] rounded-2xl space-y-3">
              <span class="text-xs font-semibold text-slate-700 block">Ganti Kata Sandi (Kosongkan jika tidak ingin mengubah password)</span>
              <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                <div>
                  <input type="password" name="password" minlength="6" placeholder="Password baru..." class="w-full px-3.5 py-2.5 rounded-xl border border-[#DCE3EC] text-[13px] focus:border-[#123F70] focus:ring-2 focus:ring-[#123F70]/15 outline-none transition-all bg-white">
                </div>
                <div>
                  <input type="password" name="password_confirmation" minlength="6" placeholder="Konfirmasi password baru..." class="w-full px-3.5 py-2.5 rounded-xl border border-[#DCE3EC] text-[13px] focus:border-[#123F70] focus:ring-2 focus:ring-[#123F70]/15 outline-none transition-all bg-white">
                </div>
              </div>
            </div>
          </div>
        </div>
        </div>

        <!-- Sticky Action Footer -->
        <div class="px-6 py-4 border-t border-[#EEF2F7] bg-[#F7F9FC] flex items-center justify-end gap-2.5 shrink-0">
          <button type="button" onclick="closeEditDoctorModal()" class="h-10 px-4.5 rounded-xl border border-[#DCE3EC] bg-white hover:bg-slate-50 text-slate-700 font-semibold text-xs transition-colors cursor-pointer">
            Batal
          </button>
          <button type="submit" class="h-10 px-5 rounded-xl bg-[#123F70] hover:bg-[#0E3259] text-white font-semibold text-xs inline-flex items-center gap-2 transition-all shadow-xs cursor-pointer">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2"><use href="#i-check"/></svg>
            <span>Simpan Perubahan</span>
          </button>
        </div>

      </form>
    </div>
  </div>

  <!-- ========================================================================= -->
  <!-- MODAL: KONFIRMASI HAPUS DOKTER                                            -->
  <!-- ========================================================================= -->
  <div id="deleteDoctorModalBackdrop" class="fixed inset-0 bg-slate-900/55 backdrop-blur-[2px] z-50 hidden opacity-0 transition-opacity duration-200 flex items-center justify-center p-4">
    <div id="deleteDoctorModal" class="bg-white w-full max-w-md rounded-2xl shadow-2xl border border-[#E5EAF2] p-6 text-center transform scale-95 transition-all duration-200" role="dialog" aria-modal="true" aria-labelledby="delete-doctor-title">
      <div class="w-12 h-12 rounded-full bg-rose-100 text-rose-600 flex items-center justify-center mx-auto mb-3.5">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.8"><use href="#i-trash"/></svg>
      </div>
      <h3 id="delete-doctor-title" class="text-base font-bold text-slate-900 mb-1.5">Hapus Dokter?</h3>
      <p class="text-[13px] text-slate-500 mb-5 leading-relaxed">
        Apakah Anda yakin ingin menghapus data <b id="delete-doctor-name" class="text-slate-800"></b> beserta akun login terkait? Tindakan ini tidak dapat dibatalkan.
      </p>

      <form id="deleteDoctorForm" method="POST" class="flex items-center justify-center gap-2.5">
        @csrf
        @method('DELETE')
        <button type="button" onclick="closeDeleteDoctorModal()" class="h-10 px-4.5 rounded-xl border border-[#DCE3EC] bg-white hover:bg-slate-50 text-slate-700 font-semibold text-xs transition-colors cursor-pointer">
          Batal
        </button>
        <button type="submit" class="h-10 px-5 rounded-xl bg-rose-600 hover:bg-rose-700 text-white font-semibold text-xs inline-flex items-center gap-1.5 transition-all shadow-xs cursor-pointer">
          <span>Ya, Hapus Dokter</span>
        </button>
      </form>
    </div>
  </div>

  <!-- Inline Script for Modals, Tooltips & Responsive Sidebar -->
  <script>
    const doctorsById = @json($doctorsPayload);

    function resolveImagePath(path) {
      if (!path) return '/images/doctors/doctor-1.png';
      return path.startsWith('http') ? path : ('/' + path.replace(/^\//, ''));
    }

    function escapeHtml(value) {
      return String(value ?? '')
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#39;');
    }

    /* ----- Mobile Sidebar Drawer ----- */
    function openMobileSidebar() {
      const backdrop = document.getElementById('mobileSidebarBackdrop');
      const drawer = document.getElementById('mobileSidebarDrawer');
      if (!backdrop || !drawer) return;
      backdrop.classList.remove('hidden');
      setTimeout(() => {
        backdrop.classList.remove('opacity-0');
        drawer.classList.remove('-translate-x-full');
      }, 10);
    }

    function closeMobileSidebar() {
      const backdrop = document.getElementById('mobileSidebarBackdrop');
      const drawer = document.getElementById('mobileSidebarDrawer');
      if (!backdrop || !drawer) return;
      backdrop.classList.add('opacity-0');
      drawer.classList.add('-translate-x-full');
      setTimeout(() => backdrop.classList.add('hidden'), 200);
    }

    /* ----- Image Previews ----- */
    function previewAddDoctorImage(input) {
      if (input.files && input.files[0]) {
        const file = input.files[0];
        const reader = new FileReader();
        reader.onload = function(e) {
          const preview = document.getElementById('add-doctor-img-preview');
          if (preview) preview.src = e.target.result;
        };
        reader.readAsDataURL(file);
        const nameEl = document.getElementById('add-doctor-filename');
        if (nameEl) nameEl.textContent = 'Foto terpilih: ' + file.name;
      }
    }

    function previewEditDoctorImage(input) {
      if (input.files && input.files[0]) {
        const file = input.files[0];
        const reader = new FileReader();
        reader.onload = function(e) {
          const preview = document.getElementById('edit-doctor-img-preview');
          if (preview) preview.src = e.target.result;
        };
        reader.readAsDataURL(file);
        const nameEl = document.getElementById('edit-doctor-filename');
        if (nameEl) nameEl.textContent = 'Foto baru terpilih: ' + file.name;
      }
    }

    /* ----- Modal Open / Close Helpers ----- */
    function showModal(backdropId, modalId) {
      const b = document.getElementById(backdropId);
      const m = document.getElementById(modalId);
      if (!b || !m) return;
      b.classList.remove('hidden');
      setTimeout(() => {
        b.classList.remove('opacity-0');
        m.classList.remove('scale-95');
      }, 10);
    }

    function hideModal(backdropId, modalId) {
      const b = document.getElementById(backdropId);
      const m = document.getElementById(modalId);
      if (!b || !m) return;
      b.classList.add('opacity-0');
      m.classList.add('scale-95');
      setTimeout(() => b.classList.add('hidden'), 200);
    }

    /* ----- Detail Doctor Modal ----- */
    function openDetailDoctorModal(doctorOrId) {
      const doctor = typeof doctorOrId === 'object' ? doctorOrId : doctorsById[doctorOrId];
      if (!doctor) return;

      document.getElementById('detail-doctor-img').src = resolveImagePath(doctor.image);
      document.getElementById('detail-doctor-code').textContent = doctor.code || ('#DOC-' + String(doctor.id).padStart(3, '0'));
      document.getElementById('detail-doctor-poli').textContent = doctor.poli_nama || 'Umum';
      document.getElementById('detail-doctor-name').textContent = doctor.nama_dokter || '-';
      document.getElementById('detail-doctor-specialty').textContent = doctor.spesialisasi || '-';
      document.getElementById('detail-doctor-price').textContent = doctor.price || '-';
      document.getElementById('detail-doctor-availability').textContent = doctor.availability || '09:00 - 17:00 WIB';
      document.getElementById('detail-doctor-experience').textContent = doctor.experience || '5 tahun';
      document.getElementById('detail-doctor-bookings').textContent = doctor.bookings_count ?? 0;

      const accountEl = document.getElementById('detail-doctor-account');
      if (doctor.user && doctor.user.email) {
        accountEl.innerHTML =
          '<span class="block font-semibold text-slate-900 break-all">' + escapeHtml(doctor.user.email) + '</span>' +
          '<span class="inline-flex items-center gap-1.5 text-[11px] font-semibold text-emerald-700 bg-emerald-50 px-2 py-0.5 rounded-full border border-emerald-200 mt-1.5">' +
            '<span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>Aktif · Role Dokter' +
          '</span>';
      } else {
        accountEl.innerHTML =
          '<span class="inline-flex items-center gap-1.5 text-[11px] font-semibold text-amber-700 bg-amber-50 px-2.5 py-1 rounded-full border border-amber-200">' +
            '<span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>Belum ada akun login' +
          '</span>';
      }

      const schedulesEl = document.getElementById('detail-doctor-schedules');
      const schedules = Array.isArray(doctor.schedules) ? doctor.schedules : [];
      if (schedules.length > 0) {
        schedulesEl.innerHTML = schedules.map(s => (
          '<div class="flex items-center justify-between gap-2 px-3 py-2 rounded-lg bg-[#F7F9FC] border border-[#EEF2F7]">' +
            '<span class="font-semibold text-slate-800">' + escapeHtml(s.hari) + '</span>' +
            '<span class="text-slate-600">' + escapeHtml(s.jam_mulai) + ' - ' + escapeHtml(s.jam_selesai) + ' WIB · Kuota ' + escapeHtml(s.kuota) + '</span>' +
          '</div>'
        )).join('');
      } else {
        schedulesEl.innerHTML = '<span class="text-slate-400">Belum ada jadwal mingguan terdaftar.</span>';
      }

      const editTrigger = document.getElementById('detail-edit-trigger');
      if (editTrigger) {
        editTrigger.onclick = function() {
          closeDetailDoctorModal();
          setTimeout(() => openEditDoctorModal(doctor.id), 210);
        };
      }

      showModal('detailDoctorModalBackdrop', 'detailDoctorModal');
    }

    function closeDetailDoctorModal() {
      hideModal('detailDoctorModalBackdrop', 'detailDoctorModal');
    }

    /* ----- Add Doctor Modal ----- */
    function openAddDoctorModal() {
      showModal('addDoctorModalBackdrop', 'addDoctorModal');
    }

    function closeAddDoctorModal() {
      hideModal('addDoctorModalBackdrop', 'addDoctorModal');
    }

    /* ----- Edit Doctor Modal ----- */
    function openEditDoctorModal(doctorOrId) {
      const doctor = typeof doctorOrId === 'object' ? doctorOrId : doctorsById[doctorOrId];
      if (!doctor) return;

      const form = document.getElementById('editDoctorForm');
      form.action = '/admin/doctors/' + doctor.id;
      document.getElementById('edit-nama-dokter').value = doctor.nama_dokter || '';
      document.getElementById('edit-poli-id').value = doctor.poli_id || '';
      document.getElementById('edit-spesialisasi').value = doctor.spesialisasi || '';
      document.getElementById('edit-price-num').value = doctor.price_num || 180000;
      document.getElementById('edit-availability').value = doctor.availability || '';
      document.getElementById('edit-experience').value = doctor.experience || '';
      document.getElementById('edit-email').value = (doctor.user && doctor.user.email) ? doctor.user.email : '';

      const editImg = document.getElementById('edit-doctor-img-preview');
      if (editImg) {
        editImg.src = resolveImagePath(doctor.image);
      }
      const editFilename = document.getElementById('edit-doctor-filename');
      if (editFilename) {
        editFilename.textContent = 'Biarkan kosong jika tidak ingin mengubah foto saat ini.';
      }

      showModal('editDoctorModalBackdrop', 'editDoctorModal');
    }

    function closeEditDoctorModal() {
      hideModal('editDoctorModalBackdrop', 'editDoctorModal');
    }

    /* ----- Delete Doctor Modal ----- */
    function confirmDeleteDoctor(id, name) {
      document.getElementById('deleteDoctorForm').action = '/admin/doctors/' + id;
      document.getElementById('delete-doctor-name').textContent = name;
      showModal('deleteDoctorModalBackdrop', 'deleteDoctorModal');
    }

    function closeDeleteDoctorModal() {
      hideModal('deleteDoctorModalBackdrop', 'deleteDoctorModal');
    }

    /* ----- Floating Tooltips (Zero Clipping) ----- */
    (function initTooltips() {
      const tip = document.getElementById('floating-tooltip');
      if (!tip) return;

      let activeTarget = null;

      function showTooltip(el) {
        const text = el.getAttribute('data-tooltip');
        if (!text) return;
        activeTarget = el;
        tip.textContent = text;
        tip.classList.add('is-visible');

        const rect = el.getBoundingClientRect();
        const tipRect = tip.getBoundingClientRect();
        const margin = 8;

        let placement = 'top';
        let top = rect.top - tipRect.height - margin;
        if (top < 12) {
          placement = 'bottom';
          top = rect.bottom + margin;
        }

        let left = rect.left + rect.width / 2;
        const halfWidth = tipRect.width / 2;
        left = Math.max(halfWidth + 12, Math.min(window.innerWidth - halfWidth - 12, left));

        tip.setAttribute('data-placement', placement);
        tip.style.top = top + 'px';
        tip.style.left = left + 'px';
      }

      function hideTooltip() {
        activeTarget = null;
        tip.classList.remove('is-visible');
      }

      document.querySelectorAll('[data-tooltip]').forEach(el => {
        el.addEventListener('mouseenter', () => showTooltip(el));
        el.addEventListener('mouseleave', hideTooltip);
        el.addEventListener('focus', () => showTooltip(el));
        el.addEventListener('blur', hideTooltip);
      });

      window.addEventListener('scroll', () => {
        if (activeTarget) hideTooltip();
      }, true);
    })();

    /* ----- Backdrop & Escape Close Handlers ----- */
    ['detailDoctorModalBackdrop', 'addDoctorModalBackdrop', 'editDoctorModalBackdrop', 'deleteDoctorModalBackdrop'].forEach(id => {
      document.getElementById(id)?.addEventListener('click', (e) => {
        if (e.target.id === id) {
          if (id === 'detailDoctorModalBackdrop') closeDetailDoctorModal();
          if (id === 'addDoctorModalBackdrop') closeAddDoctorModal();
          if (id === 'editDoctorModalBackdrop') closeEditDoctorModal();
          if (id === 'deleteDoctorModalBackdrop') closeDeleteDoctorModal();
        }
      });
    });

    document.addEventListener('keydown', (e) => {
      if (e.key === 'Escape') {
        closeDetailDoctorModal();
        closeAddDoctorModal();
        closeEditDoctorModal();
        closeDeleteDoctorModal();
        closeMobileSidebar();
      }
    });
  </script>

</body>
</html>
