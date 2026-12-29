<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>Riwayat Pembayaran &amp; Statistik | Klinik Maristella</title>
  <link rel="icon" type="image/png" href="{{ asset('images/maristella-icon.png') }}">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
  @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
    @vite(['resources/css/app.css', 'resources/js/app.js'])
  @else
    <script src="https://unpkg.com/@tailwindcss/browser@4"></script>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <script src="{{ asset('js/app.js') }}" defer></script>
  @endif
  <style>
    :root {
      --bg-page: #ffffff;
      --bg-muted: #f8fafc;
      --bg-subtle: #f1f5f9;
      --border: #e2e8f0;
      --border-light: #f1f5f9;
      
      --text-primary: #0f172a;
      --text-secondary: #475569;
      --text-tertiary: #94a3b8;
      --icon-default: #64748b;
      
      /* Klinik Maristella Navy Brand Colors */
      --brand-primary: #012D68;
      --brand-primary-hover: #083E88;
      --brand-primary-tint: #EFF6FF;
      --brand-dark: #001F4D;
      --action-bg: #012D68;
      --action-text: #ffffff;

      --status-online: #10B981;
      --now-indicator: #012D68;

      --font-sans: "Plus Jakarta Sans", "Inter", system-ui, -apple-system, sans-serif;
      --radius-sm: 6px;
      --radius-md: 8px;
      --radius-lg: 14px;
      --radius-full: 999px;
      --shadow-xs: 0 1px 2px rgba(15, 23, 42, 0.05);
      --shadow-md: 0 4px 12px rgba(15, 23, 42, 0.08);
      --shadow-lg: 0 12px 28px rgba(15, 23, 42, 0.12);
      
      --sidebar-w: 240px;
    }

    * { box-sizing: border-box; }
    html { scrollbar-gutter: stable; }
    body {
      font-family: var(--font-sans);
      font-size: 13px;
      line-height: 20px;
      color: var(--text-secondary);
      background: var(--bg-muted);
      -webkit-font-smoothing: antialiased;
      margin: 0;
      padding: 0;
    }

    .app {
      display: flex;
      min-height: 100vh;
      background: var(--bg-muted);
      max-width: 1440px;
      width: 100%;
      margin: 0 auto;
    }

    /* ===== Sidebar (Matching Patient Home & Admin Calendar - Gambar 1) ===== */
    .sidebar {
      width: var(--sidebar-w);
      flex-shrink: 0;
      border-right: 1px solid var(--border);
      padding: 20px;
      display: flex;
      flex-direction: column;
      gap: 6px;
      background: var(--bg-page);
      position: sticky;
      top: 0;
      height: 100vh;
      box-sizing: border-box;
      z-index: 20;
    }
    .brand {
      display: flex;
      align-items: center;
      gap: 10px;
      margin-bottom: 24px;
      padding: 0;
    }
    .brand img {
      height: 36px;
      width: auto;
      object-fit: contain;
    }
    .role-indicator-badge {
      font-size: 10px;
      font-weight: 700;
      background: var(--brand-primary-tint);
      border: 1px solid #BFDBFE;
      color: var(--brand-primary);
      border-radius: 4px;
      padding: 2px 6px;
      margin-left: auto;
      text-transform: uppercase;
      letter-spacing: 0.5px;
    }

    /* Admin Nav */
    .sidebar-nav {
      display: flex;
      flex-direction: column;
      gap: 4px;
      width: 100%;
    }
    .sidebar-nav .nav-item {
      display: flex;
      align-items: center;
      gap: 12px;
      padding: 10px 12px;
      border-radius: 12px;
      color: var(--text-secondary);
      font-size: 14px;
      font-weight: 500;
      text-decoration: none;
      text-align: left;
      width: 100%;
      background: transparent;
      border: none;
      cursor: pointer;
      position: relative;
      box-sizing: border-box;
      transition: background-color 0.15s ease, color 0.15s ease;
      font-family: inherit;
    }
    .sidebar-nav .nav-item svg {
      width: 20px;
      height: 20px;
      stroke: currentColor;
      fill: none;
      stroke-width: 1.75;
      stroke-linecap: round;
      stroke-linejoin: round;
      flex-shrink: 0;
      color: var(--text-secondary);
      transition: color 0.15s ease;
    }
    .sidebar-nav .nav-item:hover {
      background-color: rgba(239, 246, 255, 0.6);
      color: var(--brand-primary);
    }
    .sidebar-nav .nav-item:hover svg {
      color: var(--brand-primary);
    }
    .sidebar-nav .nav-item.active {
      background-color: var(--brand-primary-tint);
      color: var(--brand-primary);
      font-weight: 600;
    }
    .sidebar-nav .nav-item.active svg {
      color: var(--brand-primary);
    }
    .sidebar-nav .nav-item .active-indicator {
      display: block;
      position: absolute;
      left: -20px;
      top: 10px;
      bottom: 10px;
      width: 3px;
      border-radius: 0 4px 4px 0;
      background-color: var(--brand-primary);
    }
    hr.divider {
      border: 0;
      border-top: 1px solid var(--border);
      margin: 12px 0;
    }

    .spacer { flex: 1; }
    .user-card {
      display: flex;
      align-items: center;
      gap: 10px;
      border: 1px solid var(--border);
      border-radius: var(--radius-lg);
      padding: 10px;
      box-shadow: var(--shadow-xs);
      background: #fff;
    }
    .avatar {
      width: 34px;
      height: 34px;
      border-radius: 50%;
      display: grid;
      place-items: center;
      font-size: 12px;
      font-weight: 700;
      color: #fff;
      background: var(--brand-primary);
      position: relative;
      flex-shrink: 0;
    }
    .avatar .status {
      position: absolute;
      right: -1px;
      bottom: -1px;
      width: 9px;
      height: 9px;
      border-radius: 50%;
      background: var(--status-online);
      border: 2px solid #fff;
    }
    .user-card strong { display: block; font-size: 12px; color: var(--text-primary); line-height: 16px; font-weight: 600; }
    .user-card small { display: block; font-size: 11px; color: var(--text-tertiary); line-height: 14px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; max-width: 110px; }
    
    .logout-btn {
      margin-top: 8px;
      width: 100%;
      height: 32px;
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 6px;
      font-size: 11.5px;
      font-weight: 500;
      border-radius: var(--radius-md);
      border: 1px solid var(--border);
      background: #fff;
      color: var(--text-secondary);
      transition: all .15s;
      cursor: pointer;
    }
    .logout-btn:hover { background: #fee2e2; border-color: #fca5a5; color: #dc2626; }

    /* ===== Main Content Area ===== */
    .main {
      flex: 1;
      min-width: 0;
      padding: 24px 32px 48px;
      background: #F8FAFC;
      overflow-x: hidden;
    }

    .custom-scrollbar::-webkit-scrollbar { width: 6px; height: 6px; }
    .custom-scrollbar::-webkit-scrollbar-thumb { background: #CBD5E1; border-radius: 999px; }

    select.no-native-arrow {
      -webkit-appearance: none !important;
      -moz-appearance: none !important;
      appearance: none !important;
      background-image: none !important;
    }

    svg.icon-stroke,
    .floating-bottom-nav svg {
      fill: none;
      stroke: currentColor;
      stroke-width: 2;
      stroke-linecap: round;
      stroke-linejoin: round;
    }

    /* Mobile responsive layout */
    .admin-mobile-header { display: none; }
    @media (max-width: 960px) {
      .sidebar { display: none; }
      .admin-mobile-header {
        display: flex;
        position: sticky;
        top: 0;
        z-index: 30;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        padding: max(10px, env(safe-area-inset-top, 0px)) 16px 10px;
        background: rgba(255, 255, 255, 0.94);
        backdrop-filter: blur(14px);
        -webkit-backdrop-filter: blur(14px);
        border-bottom: 1px solid var(--border);
      }
      .main {
        padding: 16px 16px calc(104px + env(safe-area-inset-bottom, 0px));
        width: 100%;
        min-width: 0;
      }
      input, select, textarea { font-size: 16px !important; }
    }
    @media (min-width: 961px) {
      .floating-bottom-nav, .admin-mobile-header { display: none; }
    }
  </style>
</head>
<body class="text-slate-800 antialiased min-h-screen">

  <!-- SVG Sprite -->
  <svg width="0" height="0" style="position:absolute;width:0;height:0;overflow:hidden;" aria-hidden="true">
    <defs>
      <symbol id="i-cal" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="5" width="18" height="16" rx="3"/><path d="M8 3v4M16 3v4M3 10h18"/></symbol>
      <symbol id="i-bill" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="20" height="14" x="2" y="5" rx="2"/><line x1="2" x2="22" y1="10" y2="10"/><path d="M7 15h2M12 15h5"/></symbol>
      <symbol id="i-logout" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></symbol>
      <symbol id="i-user" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="8" r="4"/><path d="M4 21a8 8 0 0 1 16 0"/></symbol>
      <symbol id="i-search" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="7"/><path d="m21 21-4.3-4.3"/></symbol>
      <symbol id="i-filter" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="22 3 2 3 10 12.46 10 19 14 21 14 12.46 22 3"/></symbol>
      <symbol id="i-plus" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 5v14M5 12h14"/></symbol>
      <symbol id="i-download" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4M7 10l5 5 5-5M12 15V3"/></symbol>
      <symbol id="i-check" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></symbol>
      <symbol id="i-doctor" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M19 8v6M22 11h-6"/></symbol>
      <symbol id="i-gear" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1 0 2.83 2 2 0 0 1-2.83 0l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-2 2 2 2 0 0 1-2-2v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83 0 2 2 0 0 1 0-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1-2-2 2 2 0 0 1 2-2h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 0-2.83 2 2 0 0 1 2.83 0l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 2-2 2 2 0 0 1 2 2v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 0 2 2 0 0 1 0 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 2 2 2 2 0 0 1-2 2h-.09a1.65 1.65 0 0 0-1.51 1z"/></symbol>
    </defs>
  </svg>

  <div class="app">

    <!-- ====================================================================== -->
    <!-- SIDEBAR (Seragam lintas portal)                                        -->
    <!-- ====================================================================== -->
    @include('layouts.portal-sidebar', [
        'portalRole' => 'admin',
        'activeNav' => 'dashboard',
        'sidebarUser' => $user,
    ])

    <!-- ====================================================================== -->
    <!-- MAIN CONTENT: RIWAYAT PEMBAYARAN SESUAI DESAIN KLINIK MARISTELLA       -->
    <!-- ====================================================================== -->
    <div class="flex-1 min-w-0 flex flex-col">
      <!-- Compact Mobile Header -->
      <div class="admin-mobile-header">
        <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2 min-w-0">
          <img src="{{ asset('images/maristella-logo-horizontal.png') }}" alt="Klinik Maristella" class="h-7 w-auto object-contain" />
        </a>
        <div class="flex items-center gap-2 shrink-0">
          <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10.5px] font-bold bg-[#EFF6FF] text-[#012D68] border border-[#BFDBFE]">ADMIN</span>
          <form action="{{ route('logout') }}" method="POST" style="margin:0;">
            @csrf
            <button type="submit" class="w-10 h-10 rounded-xl bg-rose-50 hover:bg-rose-100 text-rose-600 grid place-items-center cursor-pointer" title="Keluar Portal" aria-label="Keluar dari portal">
              <svg class="w-4 h-4 icon-stroke" fill="none" stroke="currentColor" stroke-width="2"><use href="#i-logout"/></svg>
            </button>
          </form>
        </div>
      </div>

    <main class="main space-y-5 sm:space-y-6">

      <!-- Topbar Header -->
      <header class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 sm:gap-4 pb-4 border-b border-slate-200/80">
        <div>
          <div class="flex items-center gap-2.5 flex-wrap">
            <h1 class="text-xl sm:text-2xl font-extrabold text-[#012D68] tracking-tight">
              Riwayat Pembayaran
            </h1>
            <span class="hidden sm:inline-flex text-[11px] font-semibold px-2.5 py-0.5 rounded-full bg-blue-50 text-[#012D68] border border-blue-200">
              Klinik Maristella
            </span>
          </div>
          <p class="text-xs text-slate-500 font-medium mt-0.5">
            Manajemen transaksi &amp; ringkasan keuangan klinik
          </p>
        </div>

        <!-- Right Action Controls -->
        <div class="grid grid-cols-2 sm:flex sm:items-center gap-2.5 w-full sm:w-auto">
          
          <!-- Timeframe Selector -->
          <div class="w-full sm:w-auto">
            <select id="timeframe-select" onchange="window.location.href='{{ route('admin.dashboard') }}?timeframe=' + this.value" class="w-full sm:w-auto min-h-[44px] sm:min-h-0 h-11 sm:h-9.5 px-3.5 bg-white border border-slate-200 rounded-xl text-xs font-bold text-slate-700 hover:border-slate-300 focus:outline-none focus:ring-2 focus:ring-[#012D68]/20 cursor-pointer shadow-xs transition-all">
              <option value="week" {{ ($timeframe ?? 'week') === 'week' ? 'selected' : '' }}>Minggu Ini</option>
              <option value="month" {{ ($timeframe ?? 'week') === 'month' ? 'selected' : '' }}>Bulan Ini</option>
              <option value="year" {{ ($timeframe ?? 'week') === 'year' ? 'selected' : '' }}>Tahun Ini</option>
              <option value="all" {{ ($timeframe ?? 'week') === 'all' ? 'selected' : '' }}>Semua Waktu</option>
            </select>
          </div>

          <!-- Export CSV Button -->
          <a href="{{ route('admin.exportCsv', ['timeframe' => $timeframe ?? 'all']) }}" class="min-h-[44px] sm:min-h-0 h-11 sm:h-9.5 px-4 rounded-xl bg-[#012D68] hover:bg-[#083E88] active:scale-[0.98] text-white text-xs font-bold flex items-center justify-center gap-2 shadow-xs transition-all" title="Unduh data pembayaran dalam format CSV">
            <svg class="w-4 h-4 icon-stroke" fill="none" stroke="currentColor" stroke-width="2"><use href="#i-download"/></svg>
            <span>Ekspor CSV</span>
          </a>

        </div>
      </header>

      @if (session('success'))
        <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 rounded-xl flex items-center justify-between text-xs font-semibold shadow-xs">
          <div class="flex items-center gap-2">
            <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
            <span>{{ session('success') }}</span>
          </div>
          <button type="button" onclick="this.parentElement.remove()" class="text-emerald-600 hover:text-emerald-900 font-bold" aria-label="Tutup notifikasi">Tutup</button>
        </div>
      @endif

      <!-- ====================================================================== -->
      <!-- ROW 1: 3 KPI METRIC SUMMARY CARDS                                      -->
      <!-- ====================================================================== -->
      <section class="grid grid-cols-2 md:grid-cols-3 gap-3 sm:gap-4">

        <!-- Card 1: Total Pasien -->
        <div class="bg-white rounded-2xl border border-slate-200/80 p-3.5 sm:p-5 shadow-xs relative overflow-hidden transition-all hover:border-blue-200">
          <div class="flex items-center justify-between text-slate-500 text-xs mb-1.5 sm:mb-2">
            <span class="font-semibold text-slate-600 text-[11.5px] sm:text-xs leading-tight">Total Pasien</span>
            <span class="w-7 h-7 rounded-lg bg-blue-50 text-[#012D68] flex items-center justify-center shrink-0">
              <svg class="w-4 h-4 icon-stroke" fill="none" stroke="currentColor" stroke-width="2"><use href="#i-user"/></svg>
            </span>
          </div>
          <div class="flex items-baseline justify-between mt-1">
            <div class="flex items-baseline gap-1.5 sm:gap-2 flex-wrap">
              <span class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight tabular-nums">{{ $totalVisitors }}</span>
              <span class="inline-flex items-center gap-0.5 text-[11px] sm:text-xs font-bold {{ ($visitorsGrowthPositive ?? true) ? 'text-emerald-600 bg-emerald-50' : 'text-rose-600 bg-rose-50' }} px-1.5 py-0.5 rounded-md tabular-nums">
                {{ ($visitorsGrowthPositive ?? true) ? '+' : '-' }}{{ abs($visitorsGrowth ?? 0) }}%
              </span>
            </div>
          </div>
          <p class="text-[11px] sm:text-[11.5px] text-slate-400 mt-1.5 sm:mt-2 font-medium">vs minggu lalu</p>
        </div>

        <!-- Card 2: Pemeriksaan Selesai -->
        <div class="bg-white rounded-2xl border border-slate-200/80 p-3.5 sm:p-5 shadow-xs relative overflow-hidden transition-all hover:border-blue-200">
          <div class="flex items-center justify-between text-slate-500 text-xs mb-1.5 sm:mb-2">
            <span class="font-semibold text-slate-600 text-[11.5px] sm:text-xs leading-tight">Selesai Periksa</span>
            <span class="w-7 h-7 rounded-lg bg-emerald-50 text-emerald-700 flex items-center justify-center shrink-0">
              <svg class="w-4 h-4 icon-stroke" fill="none" stroke="currentColor" stroke-width="2"><use href="#i-check"/></svg>
            </span>
          </div>
          <div class="flex items-baseline justify-between mt-1">
            <div class="flex items-baseline gap-1.5 sm:gap-2 flex-wrap">
              <span class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight tabular-nums">{{ $totalSurgeries }}</span>
              <span class="inline-flex items-center gap-0.5 text-[11px] sm:text-xs font-bold {{ ($surgeriesGrowthPositive ?? true) ? 'text-emerald-600 bg-emerald-50' : 'text-rose-600 bg-rose-50' }} px-1.5 py-0.5 rounded-md tabular-nums">
                {{ ($surgeriesGrowthPositive ?? true) ? '+' : '-' }}{{ abs($surgeriesGrowth ?? 0) }}%
              </span>
            </div>
          </div>
          <p class="text-[11px] sm:text-[11.5px] text-slate-400 mt-1.5 sm:mt-2 font-medium">vs minggu lalu</p>
        </div>

        <!-- Card 3: Pendapatan Klinik -->
        <div class="col-span-2 md:col-span-1 bg-white rounded-2xl border border-slate-200/80 p-3.5 sm:p-5 shadow-xs relative overflow-hidden transition-all hover:border-blue-200">
          <div class="flex items-center justify-between text-slate-500 text-xs mb-1.5 sm:mb-2">
            <span class="font-semibold text-slate-600 text-xs">Pendapatan Klinik</span>
            <span class="w-7 h-7 rounded-lg bg-amber-50 text-amber-700 flex items-center justify-center shrink-0">
              <svg class="w-4 h-4 icon-stroke" fill="none" stroke="currentColor" stroke-width="2"><use href="#i-bill"/></svg>
            </span>
          </div>
          <div class="flex items-baseline justify-between mt-1">
            <div class="flex items-baseline gap-2 flex-wrap">
              <span class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight tabular-nums">
                Rp {{ number_format($totalRevenue, 0, ',', '.') }}
              </span>
              <span class="inline-flex items-center gap-0.5 text-xs font-bold {{ ($revenueGrowthPositive ?? false) ? 'text-emerald-600 bg-emerald-50' : 'text-rose-600 bg-rose-50' }} px-1.5 py-0.5 rounded-md tabular-nums">
                {{ ($revenueGrowthPositive ?? false) ? '+' : '-' }}{{ abs($revenueGrowth ?? 0) }}%
              </span>
            </div>
          </div>
          <p class="text-[11.5px] text-slate-400 mt-1.5 sm:mt-2 font-medium">Dibandingkan minggu lalu</p>
        </div>

      </section>

      <!-- ====================================================================== -->
      <!-- ROW 2: STATISTIK HARIAN & MINI KALENDER                                -->
      <!-- ====================================================================== -->
      <section class="grid grid-cols-1 lg:grid-cols-3 gap-5">

        <!-- Column Left (2 cols): Statistik Harian -->
        <div class="lg:col-span-2 bg-white rounded-2xl border border-slate-200/80 p-5 shadow-xs flex flex-col justify-between min-w-0">
          
          <div class="flex flex-wrap items-center justify-between gap-2 mb-4">
            <div>
              <h2 class="text-sm font-bold text-slate-900 tracking-tight">Statistik Harian</h2>
              <p class="text-[11px] text-slate-400 font-medium">Perbandingan pasien selesai diperiksa &amp; pasien terjadwal</p>
            </div>
            <div class="flex items-center gap-3 text-xs font-semibold flex-wrap">
              <div class="flex items-center gap-1.5">
                <span class="w-2.5 h-2.5 rounded-full bg-[#012D68]"></span>
                <span class="text-slate-600 text-[11px]">Selesai Diperiksa</span>
              </div>
              <div class="flex items-center gap-1.5">
                <span class="w-2.5 h-2.5 rounded-full bg-blue-300"></span>
                <span class="text-slate-500 text-[11px]">Pasien Terjadwal</span>
              </div>
            </div>
          </div>

          <!-- Visual Bar Chart (Dynamic from Database) -->
          <div class="relative pt-6 pb-2 pl-5">
            <!-- Y-Axis Gridlines -->
            @php
              $s100 = $maxChartVal ?? 4;
              $s75 = (int) round($s100 * 0.75);
              $s50 = (int) round($s100 * 0.5);
              $s25 = (int) round($s100 * 0.25);
            @endphp
            <div class="absolute inset-x-0 top-0 bottom-8 flex flex-col justify-between pointer-events-none text-[10px] text-slate-400">
              <div class="border-b border-dashed border-slate-100 flex items-center justify-between pb-0.5"><span>{{ $s100 }}</span></div>
              <div class="border-b border-dashed border-slate-100 flex items-center justify-between pb-0.5"><span>{{ $s75 }}</span></div>
              <div class="border-b border-dashed border-slate-100 flex items-center justify-between pb-0.5"><span>{{ $s50 }}</span></div>
              <div class="border-b border-dashed border-slate-100 flex items-center justify-between pb-0.5"><span>{{ $s25 }}</span></div>
              <div class="border-b border-slate-200 flex items-center justify-between pb-0.5 text-slate-500 font-bold"><span>0</span></div>
            </div>

            <!-- Bar Columns (SEN - MIN) -->
            <div class="relative h-44 flex items-end justify-between px-1 sm:px-3 pt-4 z-10">
              @foreach (($dailyStats ?? []) as $stat)
                <div class="flex flex-col items-center gap-2 group flex-1 min-w-0">
                  <div class="flex items-end gap-1 h-36">
                    <div class="w-2.5 sm:w-5 bg-[#012D68] rounded-t-md transition-all group-hover:opacity-90 relative" style="height: {{ $stat['medical_pct'] }}%;" title="{{ $stat['day'] }} ({{ $stat['date'] }}) - Selesai: {{ $stat['medical'] }}">
                      @if (($stat['medical'] ?? 0) > 0)
                        <span class="opacity-0 group-hover:opacity-100 absolute -top-5 left-1/2 -translate-x-1/2 bg-[#012D68] text-white text-[9px] font-bold py-0.5 px-1 rounded pointer-events-none transition-opacity z-20">{{ $stat['medical'] }}</span>
                      @endif
                    </div>
                    <div class="w-2.5 sm:w-5 bg-blue-200 rounded-t-md transition-all group-hover:opacity-90 relative" style="height: {{ $stat['appointed_pct'] }}%;" title="{{ $stat['day'] }} ({{ $stat['date'] }}) - Terjadwal: {{ $stat['appointed'] }}">
                      @if (($stat['appointed'] ?? 0) > 0)
                        <span class="opacity-0 group-hover:opacity-100 absolute -top-5 left-1/2 -translate-x-1/2 bg-blue-600 text-white text-[9px] font-bold py-0.5 px-1 rounded pointer-events-none transition-opacity z-20">{{ $stat['appointed'] }}</span>
                      @endif
                    </div>
                  </div>
                  <span class="text-[10px] sm:text-[11px] font-bold {{ ($stat['is_today'] ?? false) ? 'text-[#012D68] font-extrabold underline underline-offset-4' : 'text-slate-400' }} group-hover:text-slate-700">{{ $stat['day'] }}</span>
                </div>
              @endforeach
            </div>
          </div>

        </div>

        <!-- Column Right (1 col): Dynamic Mini Calendar Widget -->
        <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-xs flex flex-col justify-between min-w-0">
          
          <div class="flex items-center justify-between mb-3">
            <div>
              <h2 class="text-sm font-bold text-slate-900 tracking-tight" id="calendar-header-title">{{ $calendarMonthName ?? 'Desember' }} {{ $calendarYear ?? 2026 }}</h2>
            </div>
            <div class="flex items-center gap-1 text-slate-400">
              <a href="{{ route('admin.dashboard', ['month' => $prevMonth ?? 11, 'year' => $prevYear ?? 2026, 'timeframe' => $timeframe ?? 'week']) }}" class="p-1 hover:text-slate-700 rounded-lg hover:bg-slate-100 transition-colors" title="Bulan Sebelumnya">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
              </a>
              <a href="{{ route('admin.dashboard', ['month' => $nextMonth ?? 1, 'year' => $nextYear ?? 2027, 'timeframe' => $timeframe ?? 'week']) }}" class="p-1 hover:text-slate-700 rounded-lg hover:bg-slate-100 transition-colors" title="Bulan Selanjutnya">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
              </a>
            </div>
          </div>

          <!-- Calendar Grid -->
          <div class="text-xs">
            <div class="grid grid-cols-7 text-center font-bold text-[10.5px] text-slate-400 mb-2">
              <span>SEN</span><span>SEL</span><span>RAB</span><span>KAM</span><span>JUM</span><span>SAB</span><span>MIN</span>
            </div>
            
            <div class="grid grid-cols-7 text-center gap-y-1.5 text-xs text-slate-700 font-medium">
              @foreach (($calendarGrid ?? []) as $cell)
                <div class="py-1 flex flex-col items-center justify-center relative">
                  @if (!empty($cell['is_today']) && !empty($cell['date']))
                    <a href="{{ route('admin.calendar', ['date' => $cell['date']]) }}" class="w-6.5 h-6.5 rounded-full bg-[#012D68] text-white font-bold flex items-center justify-center shadow-xs hover:bg-blue-900 transition-colors" title="Lihat jadwal {{ $cell['date'] }}">
                      {{ $cell['day'] }}
                    </a>
                  @elseif (empty($cell['is_current_month']))
                    <span class="text-slate-300">{{ $cell['day'] }}</span>
                  @elseif (!empty($cell['date']))
                    <a href="{{ route('admin.calendar', ['date' => $cell['date']]) }}" class="w-6.5 h-6.5 rounded-full flex items-center justify-center text-slate-700 font-medium hover:bg-blue-50 hover:text-[#012D68] transition-colors" title="Lihat jadwal {{ $cell['date'] }}">
                      {{ $cell['day'] }}
                    </a>
                  @else
                    <span class="text-slate-700 font-medium">{{ $cell['day'] }}</span>
                  @endif
                  @if (!empty($cell['has_booking']))
                    <span class="w-1.5 h-1.5 rounded-full bg-blue-500 absolute bottom-0"></span>
                  @endif
                </div>
              @endforeach
            </div>
          </div>

          <!-- Bottom link to full calendar -->
          <div class="pt-3 border-t border-slate-100 flex items-center justify-between text-xs">
            <span class="text-slate-400 font-medium">Jadwal Praktik Hari Ini</span>
            <a href="{{ route('admin.calendar') }}" class="font-bold text-[#012D68] hover:underline flex items-center gap-1">
              <span>Buka Jadwal</span>
              <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
            </a>
          </div>

        </div>

      </section>

      <!-- ====================================================================== -->
      <!-- ROW 3: TODAY'S APPOINTMENTS, RIWAYAT PEMBAYARAN & SEMUA PASIEN (ADMIN) -->
      <!-- ====================================================================== -->
      <section class="bg-white rounded-2xl border border-slate-200/80 p-4 sm:p-5 shadow-xs space-y-4 min-w-0 max-w-full overflow-hidden">
        
        <!-- Section Header with View Mode Switcher -->
        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 pb-3">
          <div class="flex items-center gap-2 flex-wrap">
            <button type="button" id="admin-tab-btn-workflow" onclick="switchAdminView('workflow')" class="px-3.5 py-1.5 rounded-xl text-xs font-bold bg-[#012D68] text-white transition-all shadow-xs">
              Semua Hasil Alur Pasien (Langkah 1-6)
              <span class="ml-1 px-1.5 py-0.5 rounded-full text-[10px] bg-white/20 text-white font-bold">{{ $allBookings->count() }}</span>
            </button>
            <button type="button" id="admin-tab-btn-payments" onclick="switchAdminView('payments')" class="px-3.5 py-1.5 rounded-xl text-xs font-semibold bg-slate-100 text-slate-600 hover:bg-slate-200 hover:text-slate-900 transition-all">
              Jadwal Hari Ini &amp; Riwayat Pembayaran
              <span class="ml-1 px-1.5 py-0.5 rounded-full text-[10px] bg-slate-200 text-slate-800 font-bold">{{ $payments->count() }}</span>
            </button>
            <button type="button" id="admin-tab-btn-results" onclick="switchAdminView('results')" class="px-3.5 py-1.5 rounded-xl text-xs font-semibold bg-slate-100 text-slate-600 hover:bg-slate-200 hover:text-slate-900 transition-all">
              Semua Hasil Pemeriksaan &amp; Resep Farmasi
              <span class="ml-1 px-1.5 py-0.5 rounded-full text-[10px] bg-blue-100 text-[#012D68] font-bold">{{ $consultations->count() }}</span>
            </button>
            <button type="button" id="admin-tab-btn-patients" onclick="switchAdminView('patients')" class="px-3.5 py-1.5 rounded-xl text-xs font-semibold bg-slate-100 text-slate-600 hover:bg-slate-200 hover:text-slate-900 transition-all">
              Daftar Seluruh Pasien (Semua Dokter)
              <span class="ml-1 px-1.5 py-0.5 rounded-full text-[10px] bg-slate-200 text-slate-800 font-bold">{{ $patients->count() }}</span>
            </button>
          </div>
          <span class="text-xs text-slate-400 font-medium hidden sm:inline">Portal Admin: Akses Penuh Semua Dokter, Pasien &amp; Apotek</span>
        </div>

        <!-- VIEW 1: COMPLETE CLINICAL WORKFLOW & RESULTS (LANGKAH 1 s/d 6) -->
        <div id="view-workflow" class="space-y-4">
          <!-- Summary Cards / Info -->
          <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 text-xs">
            <div class="p-3 bg-blue-50/70 rounded-xl border border-blue-200">
              <span class="text-slate-500 font-semibold block text-[11px]">1. Permintaan Konsultasi</span>
              <b class="text-base font-bold text-[#012D68]">{{ $totalBookings }} Pasien</b>
            </div>
            <div class="p-3 bg-indigo-50/70 rounded-xl border border-indigo-200">
              <span class="text-slate-500 font-semibold block text-[11px]">2 &amp; 3. Diperiksa &amp; ACC Dokter</span>
              <b class="text-base font-bold text-indigo-800">{{ $totalExamined }} Selesai</b>
            </div>
            <div class="p-3 bg-emerald-50/70 rounded-xl border border-emerald-200">
              <span class="text-slate-500 font-semibold block text-[11px]">4 &amp; 5. Resep Masuk Apoteker</span>
              <b class="text-base font-bold text-emerald-800">{{ $totalPrescriptions }} Resep</b>
            </div>
            <div class="p-3 bg-amber-50/70 rounded-xl border border-amber-200">
              <span class="text-slate-500 font-semibold block text-[11px]">6. Total Pendapatan Kasir</span>
              <b class="text-base font-bold text-amber-800">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</b>
            </div>
          </div>

          <!-- Search & Filter Controls -->
          <div class="flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-3 text-xs">
            <div class="relative flex-1 max-w-sm">
              <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                <svg class="w-4 h-4 icon-stroke" fill="none" stroke="currentColor" stroke-width="2"><use href="#i-search"/></svg>
              </div>
              <input 
                type="text" 
                id="workflow-search-input"
                placeholder="Cari pasien, kode booking, dokter, diagnosa..." 
                class="w-full h-9.5 pl-9 pr-3 rounded-xl bg-slate-50 border border-slate-200 text-slate-800 placeholder-slate-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#012D68]/20 focus:border-[#012D68] transition-all"
              >
            </div>
            <div class="flex items-center gap-2 flex-wrap">
              <button 
                type="button" 
                onclick="document.getElementById('quick-booking-modal').classList.remove('hidden')" 
                class="h-9.5 px-3.5 rounded-xl bg-[#012D68] hover:bg-[#083E88] text-white font-bold flex items-center gap-1.5 shadow-xs active:scale-[0.98] transition-all cursor-pointer"
              >
                <svg class="w-4 h-4 icon-stroke" fill="none" stroke="currentColor" stroke-width="2.2"><use href="#i-plus"/></svg>
                <span>Janji Temu Baru</span>
              </button>
            </div>
          </div>

          <!-- Table Container -->
          <div class="overflow-x-auto custom-scrollbar border border-slate-100 rounded-xl">
            <table class="w-full text-left text-xs whitespace-nowrap">
              <thead class="bg-slate-50 text-slate-400 font-bold uppercase tracking-wider text-[10px] border-b border-slate-100">
                <tr>
                  <th class="py-3 px-3.5 font-semibold text-slate-600">Pasien / MRN</th>
                  <th class="py-3 px-3 font-semibold text-slate-600">1. Jadwal &amp; Dokter</th>
                  <th class="py-3 px-3 font-semibold text-slate-600">2 &amp; 3. Status Periksa &amp; ACC</th>
                  <th class="py-3 px-3 font-semibold text-slate-600">4 &amp; 5. Resep Apoteker</th>
                  <th class="py-3 px-3 font-semibold text-slate-600">6. Biaya &amp; Kasir</th>
                  <th class="py-3 px-3 font-semibold text-slate-600 text-center">Aksi Alur</th>
                </tr>
              </thead>
              <tbody id="workflow-table-body" class="divide-y divide-slate-100 font-medium">
                @forelse($allBookings as $bk)
                  @php
                    $rec = $bk->medicalRecord;
                    $plan = $rec?->plan ?? [];
                    $meds = $plan['medications'] ?? [];
                    $rxStatus = $plan['prescription_status'] ?? ($rec ? 'tidak_ada_resep' : null);
                    $isPaid = ($bk->payment_status === 'paid');
                    $patient = $bk->patient;
                    $doctor = $bk->doctor;
                    
                    $examBadge = match($bk->status) {
                      'completed' => [
                        'label' => 'Selesai & Di-ACC',
                        'bg' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                        'dot' => 'bg-emerald-500'
                      ],
                      'in_progress' => [
                        'label' => 'Sedang Diperiksa',
                        'bg' => 'bg-blue-50 text-blue-700 border-blue-200',
                        'dot' => 'bg-blue-500'
                      ],
                      default => [
                        'label' => 'Menunggu Dokter',
                        'bg' => 'bg-amber-50 text-amber-700 border-amber-200',
                        'dot' => 'bg-amber-500'
                      ],
                    };

                    $rxBadge = match($rxStatus) {
                      'selesai' => [
                        'label' => 'Obat Selesai Diserahkan',
                        'bg' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                        'dot' => 'bg-emerald-500'
                      ],
                      'sedang_diracik' => [
                        'label' => 'Sedang Diracik Apoteker',
                        'bg' => 'bg-blue-50 text-blue-700 border-blue-200',
                        'dot' => 'bg-blue-500'
                      ],
                      'perlu_diproses' => [
                        'label' => 'Perlu Diproses Apoteker',
                        'bg' => 'bg-amber-50 text-amber-700 border-amber-200',
                        'dot' => 'bg-amber-500'
                      ],
                      'tidak_ada_resep' => [
                        'label' => 'Tanpa Resep Obat',
                        'bg' => 'bg-slate-50 text-slate-600 border-slate-200',
                        'dot' => 'bg-slate-400'
                      ],
                      default => [
                        'label' => 'Belum Ada Resep',
                        'bg' => 'bg-slate-50 text-slate-400 border-slate-200',
                        'dot' => 'bg-slate-300'
                      ],
                    };

                    $modalPayload = [
                      'booking_code' => $bk->booking_code,
                      'patient_name' => $patient?->full_name ?? 'Pasien',
                      'patient_phone' => $patient?->phone ?? '-',
                      'patient_mrn' => $patient?->mrn ?? '-',
                      'patient_gender' => $patient?->gender ?? '-',
                      'doctor_name' => $doctor?->nama_dokter ?? '-',
                      'doctor_specialty' => $doctor?->spesialisasi ?? ($doctor?->poli?->nama_poli ?? '-'),
                      'booking_date' => $bk->booking_date ? \Carbon\Carbon::parse($bk->booking_date)->translatedFormat('d M Y') : '-',
                      'booking_time' => ($bk->jam_mulai ? substr($bk->jam_mulai, 0, 5) : ($bk->booking_time ?: '09:00')).' WIB',
                      'symptoms' => $bk->symptoms,
                      'duration' => $bk->duration,
                      'severity' => $bk->severity,
                      'exam_status' => $bk->status,
                      'primary_diagnosis' => $rec?->assessmen['primary_diagnosis'] ?? 'Belum ada',
                      'secondary_diagnosis' => $rec?->assessmen['secondary_diagnosis'] ?? '-',
                      'subjective' => $rec?->subjective ?? '-',
                      'vital_bp' => $rec?->objective['bp'] ?? '-',
                      'vital_hr' => $rec?->objective['hr'] ?? '-',
                      'vital_temp' => $rec?->objective['temp'] ?? '-',
                      'vital_spo2' => $rec?->objective['spo2'] ?? '-',
                      'physical_exam' => $rec?->objective['physical_exam'] ?? '-',
                      'clinical_action' => $plan['clinical_action'] ?? '-',
                      'rx_status' => $rxStatus,
                      'pharmacist_name' => $plan['pharmacist_name'] ?? '-',
                      'acc_at' => $plan['acc_at'] ?? '-',
                      'completed_at' => $plan['completed_at'] ?? '-',
                      'medications' => $meds,
                      'consultation_fee' => (float) ($plan['consultation_fee'] ?? 180000),
                      'medicine_cost' => (float) ($plan['medicine_cost'] ?? 0),
                      'total_amount' => (float) ($bk->total_amount ?: 180000),
                      'payment_status' => $bk->payment_status,
                      'is_paid' => $isPaid,
                    ];
                  @endphp
                  <tr class="workflow-row hover:bg-slate-50/80 transition-colors"
                      data-patient="{{ strtolower($patient?->full_name ?? '') }}"
                      data-code="{{ strtolower($bk->booking_code) }}"
                      data-doctor="{{ strtolower($doctor?->nama_dokter ?? '') }}"
                      data-diagnosis="{{ strtolower($rec?->assessmen['primary_diagnosis'] ?? '') }}"
                  >
                    <!-- Pasien -->
                    <td class="py-3 px-3.5">
                      <div class="flex items-center gap-2.5">
                        <div class="w-8 h-8 rounded-full bg-slate-100 border border-slate-200 text-[#012D68] font-bold text-xs flex items-center justify-center flex-shrink-0">
                          {{ strtoupper(substr($patient?->full_name ?? 'P', 0, 1)) }}
                        </div>
                        <div>
                          <b class="text-xs text-slate-900 block">{{ $patient?->full_name ?? 'Pasien' }}</b>
                          <small class="text-[11px] text-slate-400 font-mono">{{ $bk->booking_code }} · {{ $patient?->mrn ?? '#MRN' }}</small>
                        </div>
                      </div>
                    </td>

                    <!-- 1. Jadwal & Dokter -->
                    <td class="py-3 px-3">
                      <div class="text-slate-800 font-semibold">{{ $doctor?->nama_dokter ?? '-' }}</div>
                      <div class="text-[11px] text-slate-500">
                        {{ $bk->booking_date ? \Carbon\Carbon::parse($bk->booking_date)->translatedFormat('d M Y') : 'Hari ini' }} · {{ $bk->jam_mulai ? substr($bk->jam_mulai, 0, 5) : ($bk->booking_time ?: '09:00') }} WIB
                      </div>
                      <div class="text-[10.5px] text-slate-400 truncate max-w-[180px]" title="{{ $bk->symptoms }}">
                        Keluhan: {{ $bk->symptoms }}
                      </div>
                    </td>

                    <!-- 2 & 3. Status Periksa & ACC -->
                    <td class="py-3 px-3">
                      <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[11px] font-bold border {{ $examBadge['bg'] }}">
                        <span class="w-1.5 h-1.5 rounded-full {{ $examBadge['dot'] }}"></span>
                        {{ $examBadge['label'] }}
                      </span>
                      @if($rec && !empty($rec->assessmen['primary_diagnosis']))
                        <div class="text-[11px] font-semibold text-slate-800 mt-1 max-w-[200px] truncate" title="{{ $rec->assessmen['primary_diagnosis'] }}">
                          Dx: {{ $rec->assessmen['primary_diagnosis'] }}
                        </div>
                      @endif
                    </td>

                    <!-- 4 & 5. Resep Apoteker -->
                    <td class="py-3 px-3">
                      <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[11px] font-bold border {{ $rxBadge['bg'] }}">
                        <span class="w-1.5 h-1.5 rounded-full {{ $rxBadge['dot'] }}"></span>
                        {{ $rxBadge['label'] }}
                      </span>
                      @if(!empty($meds))
                        <div class="text-[11px] text-slate-600 mt-1 max-w-[200px] truncate" title="{{ collect($meds)->pluck('name')->implode(', ') }}">
                          Obat: {{ collect($meds)->pluck('name')->implode(', ') }}
                        </div>
                      @endif
                    </td>

                    <!-- 6. Biaya & Kasir -->
                    <td class="py-3 px-3">
                      <div class="text-xs font-bold text-slate-900">
                        Rp {{ number_format((float) ($bk->total_amount ?: 180000), 0, ',', '.') }}
                      </div>
                      <div class="mt-0.5 flex items-center gap-1">
                        @if($isPaid)
                          <span class="inline-flex items-center gap-1 text-[10.5px] font-bold px-2.5 py-0.5 rounded-md bg-emerald-50 text-emerald-700 border border-emerald-200">
                            Dibayar
                          </span>
                        @else
                          <span class="inline-flex items-center gap-1 text-[10.5px] font-bold px-2 py-0.5 rounded-md bg-amber-50 text-amber-700 border border-amber-200">
                            Menunggu Kasir
                          </span>
                          @if($bk->status === 'completed')
                            <form action="{{ route('admin.confirmPayment', $bk->id) }}" method="POST" class="inline">
                              @csrf
                              <button type="submit" class="text-[10px] px-2 py-0.5 rounded bg-[#012D68] text-white font-bold hover:bg-blue-900 transition-colors" title="Konfirmasi Pembayaran di Kasir">
                                Dibayar
                              </button>
                            </form>
                          @endif
                        @endif
                      </div>
                    </td>

                    <!-- Aksi Detail Alur -->
                    <td class="py-3 px-3 text-center">
                      <button 
                        type="button" 
                        onclick='showWorkflowModal(@json($modalPayload))'
                        class="px-2.5 py-1 rounded-lg text-xs font-bold text-[#012D68] bg-blue-50 hover:bg-blue-100 border border-blue-200 transition-colors shadow-xs"
                      >
                        Detail Hasil
                      </button>
                    </td>
                  </tr>
                @empty
                  <tr>
                    <td colspan="6" class="py-8 text-center text-slate-400">Belum ada aktivitas konsultasi yang tercatat.</td>
                  </tr>
                @endforelse
              </tbody>
            </table>
          </div>
        </div><!-- End #view-workflow -->

        <!-- VIEW 2: PAYMENTS & TRANSACTIONS TABLE (KASIR) -->
        <div id="view-payments" class="space-y-4 hidden">
        <!-- Filter & Search Controls Bar -->
        <div class="flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-3 text-xs">
          
          <!-- Search Box -->
          <div class="relative flex-1 max-w-sm">
            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
              <svg class="w-4 h-4"><use href="#i-search"/></svg>
            </div>
            <input 
              type="text" 
              id="payment-search-input"
              placeholder="Cari nama pasien, ID, dokter..." 
              class="w-full h-9.5 pl-9 pr-3 rounded-xl bg-slate-50 border border-slate-200 text-slate-800 placeholder-slate-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#012D68]/20 focus:border-[#012D68] transition-all"
            >
          </div>

          <!-- Action Buttons Group -->
          <div class="flex items-center gap-2 flex-wrap">
            
            <!-- Filter Button -->
            <button 
              type="button" 
              onclick="document.getElementById('status-filter-bar').classList.toggle('hidden')" 
              class="h-9.5 px-3.5 rounded-xl border border-slate-200 bg-white text-slate-700 font-bold hover:bg-slate-50 flex items-center gap-1.5 shadow-xs transition-all"
            >
              <svg class="w-3.5 h-3.5 text-slate-500"><use href="#i-filter"/></svg>
              <span>Filter Status</span>
            </button>

            <!-- New Appointment Button -->
            <button 
              type="button" 
              onclick="document.getElementById('quick-booking-modal').classList.remove('hidden')" 
              class="h-9.5 px-3.5 rounded-xl bg-[#012D68] hover:bg-[#083E88] text-white font-bold flex items-center gap-1.5 shadow-xs active:scale-[0.98] transition-all"
            >
              <svg class="w-4 h-4"><use href="#i-plus"/></svg>
              <span>Janji Temu Baru</span>
            </button>

            <!-- Sort Dropdown -->
            <div class="relative">
              <select id="sort-select" onchange="sortPaymentTable(this.value)" class="appearance-none h-9.5 pl-3 pr-8 bg-white border border-slate-200 rounded-xl text-xs font-bold text-slate-700 hover:border-slate-300 focus:outline-none focus:ring-2 focus:ring-[#012D68]/20 cursor-pointer shadow-xs">
                <option value="newest" selected>Terbaru ke terlama</option>
                <option value="oldest">Terlama ke terbaru</option>
                <option value="amount_high">Nominal: Tertinggi ke Terendah</option>
                <option value="amount_low">Nominal: Terendah ke Tertinggi</option>
              </select>
              <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-2 text-slate-400">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
              </div>
            </div>

          </div>

        </div>

        <!-- Optional Status Filter Pill Bar -->
        <div id="status-filter-bar" class="hidden flex items-center gap-2 pt-2 border-t border-slate-100 text-xs">
          <span class="text-slate-400 font-semibold">Status:</span>
          <button type="button" onclick="filterByStatus('all')" class="px-2.5 py-1 rounded-lg bg-[#012D68] text-white font-bold filter-btn" data-status="all">Semua</button>
          <button type="button" onclick="filterByStatus('confirmed')" class="px-2.5 py-1 rounded-lg bg-emerald-50 text-emerald-700 border border-emerald-200 font-semibold filter-btn" data-status="confirmed">Terkonfirmasi</button>
          <button type="button" onclick="filterByStatus('changed')" class="px-2.5 py-1 rounded-lg bg-blue-50 text-blue-700 border border-blue-200 font-semibold filter-btn" data-status="changed">Diubah</button>
          <button type="button" onclick="filterByStatus('canceled')" class="px-2.5 py-1 rounded-lg bg-rose-50 text-rose-700 border border-rose-200 font-semibold filter-btn" data-status="canceled">Dibatalkan</button>
        </div>

        <!-- Table Container -->
        <div id="table-container" class="overflow-x-auto custom-scrollbar border border-slate-100 rounded-xl">
          <table class="w-full text-left text-xs whitespace-nowrap">
            <thead class="bg-slate-50 text-slate-400 font-bold uppercase tracking-wider text-[10px] border-b border-slate-100">
              <tr>
                <th class="py-3 px-3.5 w-8">
                  <input type="checkbox" id="check-all" class="rounded border-slate-300 text-[#012D68] focus:ring-[#012D68]/20">
                </th>
                <th class="py-3 px-3 font-semibold text-slate-600">Nama Pasien</th>
                <th class="py-3 px-3 font-semibold text-slate-600">No. ID / Tagihan</th>
                <th class="py-3 px-3 font-semibold text-slate-600">Tanggal &amp; Waktu</th>
                <th class="py-3 px-3 font-semibold text-slate-600">Tipe Layanan</th>
                <th class="py-3 px-3 font-semibold text-slate-600">Dokter Pemeriksa</th>
                <th class="py-3 px-3 font-semibold text-slate-600">Status</th>
                <th class="py-3 px-3 font-semibold text-slate-600 text-center">Aksi</th>
              </tr>
            </thead>
            <tbody id="payment-table-body" class="divide-y divide-slate-100 font-medium">
              @forelse ($payments as $payment)
                @php
                  $status = strtolower($payment->status ?? 'confirmed');
                  $statusConfig = match($status) {
                    'confirmed', 'paid' => [
                      'label' => 'Terkonfirmasi',
                      'dot' => 'bg-emerald-500',
                      'badge' => 'text-emerald-700 bg-emerald-50 border-emerald-200',
                    ],
                    'changed', 'pending' => [
                      'label' => 'Diubah',
                      'dot' => 'bg-blue-500',
                      'badge' => 'text-blue-700 bg-blue-50 border-blue-200',
                    ],
                    'canceled' => [
                      'label' => 'Dibatalkan',
                      'dot' => 'bg-rose-500',
                      'badge' => 'text-rose-700 bg-rose-50 border-rose-200',
                    ],
                    default => [
                      'label' => 'Terkonfirmasi',
                      'dot' => 'bg-emerald-500',
                      'badge' => 'text-emerald-700 bg-emerald-50 border-emerald-200',
                    ]
                  };
                  $displayId = $payment->invoice_number ?: ($payment->booking?->booking_code ?: '#BILL' . str_pad($payment->id, 5, '0', STR_PAD_LEFT));
                  $timestamp = $payment->paid_at ? $payment->paid_at->timestamp : ($payment->created_at ? $payment->created_at->timestamp : 0);
                  $docName = $payment->doctor?->nama_dokter ?? ($payment->doctor_name ?: '-');
                  $serviceName = $payment->service_type ?? ($payment->booking?->doctor?->spesialisasi ?: 'Pemeriksaan Klinis');
                @endphp
                <tr 
                  class="payment-row hover:bg-slate-50/80 transition-colors" 
                  data-name="{{ strtolower($payment->patient_name) }}" 
                  data-invoice="{{ strtolower($displayId) }}" 
                  data-doctor="{{ strtolower($docName) }}" 
                  data-service="{{ strtolower($serviceName) }}"
                  data-amount="{{ (float) $payment->amount }}"
                  data-date="{{ $timestamp }}"
                  data-status="{{ $status }}"
                >
                  
                  <td class="py-3 px-3.5">
                    <input type="checkbox" class="payment-check rounded border-slate-300 text-[#012D68] focus:ring-[#012D68]/20">
                  </td>

                  <!-- Patient Name with initials avatar -->
                  <td class="py-3 px-3">
                    <div class="flex items-center gap-2.5">
                      <div class="w-7 h-7 rounded-full bg-slate-100 border border-slate-200 text-[#012D68] font-bold text-[11px] flex items-center justify-center flex-shrink-0">
                        {{ strtoupper(substr($payment->patient_name, 0, 1)) }}
                      </div>
                      <span class="font-bold text-slate-800 text-xs">{{ $payment->patient_name }}</span>
                    </div>
                  </td>

                  <!-- ID Number -->
                  <td class="py-3 px-3 text-slate-500 font-mono text-[11.5px]">
                    {{ $displayId }}
                  </td>

                  <!-- Date & Time -->
                  <td class="py-3 px-3 text-slate-600">
                    {{ $payment->paid_at ? \Carbon\Carbon::parse($payment->paid_at)->format('M d - H:i') : ($payment->created_at ? \Carbon\Carbon::parse($payment->created_at)->format('M d - H:i') : '-') }}
                  </td>

                  <!-- Type / Layanan -->
                  <td class="py-3 px-3 text-slate-700 font-medium">
                    {{ $serviceName }}
                  </td>

                  <!-- Doctor -->
                  <td class="py-3 px-3 text-slate-600">
                    {{ $docName }}
                  </td>

                  <!-- Status with indicator dot -->
                  <td class="py-3 px-3">
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[11px] font-bold border {{ $statusConfig['badge'] }}">
                      <span class="w-1.5 h-1.5 rounded-full {{ $statusConfig['dot'] }}"></span>
                      <span>{{ $statusConfig['label'] }}</span>
                    </span>
                  </td>

                  <!-- Actions dot -->
                  <td class="py-3 px-3 text-center">
                    <button 
                      type="button" 
                      class="p-1 rounded-lg text-slate-400 hover:text-slate-700 hover:bg-slate-100 transition-colors" 
                      title="Aksi Transaksi"
                      onclick="alert('Detail Pembayaran:\nInvoice: {{ $displayId }}\nPasien: {{ $payment->patient_name }}\nNominal: Rp {{ number_format($payment->amount, 0, ',', '.') }}\nStatus: {{ ucfirst($payment->status) }}\nDokter: {{ $docName }}')"
                    >
                      <svg class="w-4 h-4 mx-auto" fill="currentColor" viewBox="0 0 20 20"><circle cx="4" cy="10" r="1.5"/><circle cx="10" cy="10" r="1.5"/><circle cx="16" cy="10" r="1.5"/></svg>
                    </button>
                  </td>

                </tr>
              @empty
                <tr>
                  <td colspan="8" class="py-8 text-center text-slate-400">
                    Belum ada riwayat pembayaran yang tercatat dalam database.
                  </td>
                </tr>
              @endforelse
            </tbody>
          </table>
        </div>

        <!-- Pagination / Footer Info -->
        <div class="flex items-center justify-between text-xs text-slate-500 pt-2">
          <span>Menampilkan {{ $payments->count() }} transaksi pembayaran terhubung database</span>
          <div class="flex items-center gap-1">
            <button type="button" class="px-2.5 py-1 rounded-lg border border-slate-200 text-slate-400 cursor-not-allowed">Previous</button>
            <button type="button" class="px-2.5 py-1 rounded-lg bg-[#012D68] text-white font-bold">1</button>
            <button type="button" class="px-2.5 py-1 rounded-lg border border-slate-200 text-slate-600 hover:bg-slate-50">Next</button>
          </div>
        </div>
        </div><!-- End #view-payments -->

        <!-- VIEW 2: ALL PATIENTS & MEDICAL RECORDS ACROSS ALL DOCTORS (ADMIN PRIVILEGE) -->
        <div id="view-patients" class="space-y-4 hidden">
          <div class="flex items-center justify-between text-xs pb-1">
            <p class="text-slate-600 font-medium">Administrator dapat memantau data seluruh rekam medis &amp; pasien dari semua dokter spesialis.</p>
            <span class="font-bold text-[#012D68] bg-blue-50 border border-blue-200 px-2.5 py-1 rounded-lg">Akses Menyeluruh</span>
          </div>

          <div class="overflow-x-auto custom-scrollbar border border-slate-100 rounded-xl">
            <table class="w-full text-left text-xs whitespace-nowrap">
              <thead class="bg-slate-50 text-slate-400 font-bold uppercase tracking-wider text-[10px] border-b border-slate-100">
                <tr>
                  <th class="py-3 px-3.5 font-semibold text-slate-600">Pasien / MRN</th>
                  <th class="py-3 px-3 font-semibold text-slate-600">Gender &amp; Usia</th>
                  <th class="py-3 px-3 font-semibold text-slate-600">No. Kontak</th>
                  <th class="py-3 px-3 font-semibold text-slate-600">Dokter Spesialis</th>
                  <th class="py-3 px-3 font-semibold text-slate-600">Diagnosis Klinis</th>
                  <th class="py-3 px-3 font-semibold text-slate-600">Terapi / Obat</th>
                  <th class="py-3 px-3 font-semibold text-slate-600 text-center">Status Rekam Medis</th>
                </tr>
              </thead>
              <tbody class="divide-y divide-slate-100 font-medium">
                @forelse($patients as $pat)
                  @php
                    $lastBooking = $pat->bookings->sortByDesc('id')->first();
                    $lastDoctor = $lastBooking?->doctor;
                    $lastRecord = $lastBooking?->medicalRecord;
                    $docBadge = match($lastDoctor?->nama_dokter) {
                      'Dr. Lina Wijaya' => ['bg' => 'bg-rose-50', 'text' => 'text-rose-700', 'border' => 'border-rose-200', 'dot' => '#E11D48'],
                      'Dr. Anaya Kapoor' => ['bg' => 'bg-indigo-50', 'text' => 'text-indigo-700', 'border' => 'border-indigo-200', 'dot' => '#4F46E5'],
                      default => ['bg' => 'bg-blue-50', 'text' => 'text-[#012D68]', 'border' => 'border-blue-200', 'dot' => '#012D68'],
                    };
                    $age = $pat->dob ? \Carbon\Carbon::parse($pat->dob)->age . ' thn' : '-';
                  @endphp
                  <tr class="hover:bg-slate-50/80 transition-colors">
                    <td class="py-3 px-3.5">
                      <div class="flex items-center gap-2.5">
                        <div class="w-8 h-8 rounded-full bg-slate-100 border border-slate-200 text-[#012D68] font-bold text-xs flex items-center justify-center flex-shrink-0">
                          {{ strtoupper(substr($pat->full_name, 0, 1)) }}
                        </div>
                        <div>
                          <b class="text-xs text-slate-900 block">{{ $pat->full_name }}</b>
                          <small class="text-[11px] text-slate-400 font-mono">{{ $pat->mrn }}</small>
                        </div>
                      </div>
                    </td>
                    <td class="py-3 px-3 text-slate-600">
                      {{ $pat->gender ?? '-' }} · {{ $age }}
                    </td>
                    <td class="py-3 px-3 font-mono text-[11.5px] text-slate-600">
                      {{ $pat->phone ?? '-' }}
                    </td>
                    <td class="py-3 px-3">
                      @if($lastDoctor)
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg text-xs font-bold {{ $docBadge['bg'] }} {{ $docBadge['text'] }} border {{ $docBadge['border'] }}">
                          <span class="w-2 h-2 rounded-full" style="background-color: {{ $docBadge['dot'] }}"></span>
                          {{ $lastDoctor->nama_dokter }}
                        </span>
                      @else
                        <span class="text-slate-400">-</span>
                      @endif
                    </td>
                    <td class="py-3 px-3 text-slate-800 max-w-xs truncate">
                      @if($lastRecord && !empty($lastRecord->assessmen['primary_diagnosis']))
                        <span class="font-semibold">{{ $lastRecord->assessmen['primary_diagnosis'] }}</span>
                      @elseif($lastBooking)
                        <span class="text-slate-500 italic">{{ $lastBooking->symptoms }}</span>
                      @else
                        <span class="text-slate-400">Belum ada diagnosis</span>
                      @endif
                    </td>
                    <td class="py-3 px-3 text-slate-600 max-w-xs truncate">
                      @if($lastRecord && !empty($lastRecord->plan['medications']))
                        {{ collect($lastRecord->plan['medications'])->pluck('name')->implode(', ') }}
                      @elseif($lastRecord && !empty($lastRecord->plan['clinical_action']))
                        {{ $lastRecord->plan['clinical_action'] }}
                      @else
                        <span class="text-slate-400">-</span>
                      @endif
                    </td>
                    <td class="py-3 px-3 text-center">
                      @if($lastRecord)
                        <span class="inline-flex items-center gap-1 text-[11px] font-bold px-2 py-0.5 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200">
                          <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> Selesai Diperiksa
                        </span>
                      @else
                        <span class="inline-flex items-center gap-1 text-[11px] font-bold px-2 py-0.5 rounded-full bg-amber-50 text-amber-700 border border-amber-200">
                          <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span> Terdaftar
                        </span>
                      @endif
                    </td>
                  </tr>
                @empty
                  <tr>
                    <td colspan="7" class="py-8 text-center text-slate-400">Belum ada pasien terdaftar.</td>
                  </tr>
                @endforelse
              </tbody>
            </table>
          </div>
          <div class="text-xs text-slate-500 pt-1">
            Total terdaftar: <b>{{ $patients->count() }} Pasien</b> di semua poliklinik spesialis
          </div>
        </div><!-- End #view-patients -->

        <!-- VIEW 3: SEMUA HASIL PEMERIKSAAN & RESEP FARMASI (ADMINISTRATOR ACCESS) -->
        <div id="view-results" class="space-y-4 hidden">
          <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3 text-xs pb-1">
            <div>
              <h3 class="font-bold text-sm text-slate-900">Semua Hasil Pemeriksaan Dokter &amp; Resep Apotek</h3>
              <p class="text-slate-500 font-medium">Rekapitulasi lengkap alur 6 langkah: Permintaan Pasien &rarr; Pemeriksaan Dokter &rarr; ACC SOAP &rarr; Farmasi Apoteker &rarr; Laporan Administrator.</p>
            </div>
            <span class="font-bold text-emerald-800 bg-emerald-50 border border-emerald-200 px-3 py-1.5 rounded-xl shadow-xs">
              ✓ {{ $consultations->where('status', 'completed')->count() }} Selesai Diperiksa
            </span>
          </div>

          <div class="overflow-x-auto custom-scrollbar border border-slate-100 rounded-xl">
            <table class="w-full text-left text-xs whitespace-nowrap">
              <thead class="bg-slate-50 text-slate-500 font-bold uppercase tracking-wider text-[10px] border-b border-slate-100">
                <tr>
                  <th class="py-3 px-3.5">Kode &amp; Pasien</th>
                  <th class="py-3 px-3.5">Dokter Pemeriksa</th>
                  <th class="py-3 px-3.5">Status Pertemuan</th>
                  <th class="py-3 px-3.5">Hasil ACC Pemeriksaan</th>
                  <th class="py-3 px-3.5">Resep ke Apoteker</th>
                  <th class="py-3 px-3.5">Total &amp; Pembayaran</th>
                  <th class="py-3 px-3.5 text-center">Aksi Detail</th>
                </tr>
              </thead>
              <tbody class="divide-y divide-slate-100 font-medium">
                @forelse($consultations as $consult)
                  @php
                    $rec = $consult->medicalRecord;
                    $plan = $rec?->plan ?? [];
                    $meds = $plan['medications'] ?? [];
                    $rxStatus = $plan['prescription_status'] ?? (count($meds) > 0 ? 'perlu_diproses' : 'tidak_ada_resep');
                    $primaryDiag = $rec?->assessmen['primary_diagnosis'] ?? null;
                  @endphp
                  <tr class="hover:bg-slate-50/80 transition-colors">
                    <td class="py-3.5 px-3.5">
                      <div class="flex items-center gap-2">
                        <span class="font-mono text-[11px] font-bold text-[#012D68] bg-blue-50 px-2 py-0.5 rounded border border-blue-100">
                          {{ $consult->booking_code }}
                        </span>
                        <div>
                          <b class="text-slate-900 block">{{ $consult->patient?->full_name ?? 'Pasien' }}</b>
                          <small class="text-slate-400 block text-[10.5px]">MRN: {{ $consult->patient?->mrn ?? '-' }} · {{ $consult->patient?->phone ?? '-' }}</small>
                        </div>
                      </div>
                    </td>
                    <td class="py-3.5 px-3.5">
                      <b class="text-slate-800 block">{{ $consult->doctor?->nama_dokter ?? '-' }}</b>
                      <small class="text-slate-500 block text-[11px]">{{ $consult->doctor?->poli?->nama_poli ?? $consult->doctor?->spesialisasi ?? 'Spesialis' }}</small>
                    </td>
                    <td class="py-3.5 px-3.5">
                      @if($consult->status === 'completed')
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                          <span class="w-1.5 h-1.5 rounded-full bg-emerald-600"></span> Selesai
                        </span>
                      @elseif($consult->status === 'in_progress')
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-semibold bg-blue-50 text-blue-700 border border-blue-200">
                          <span class="w-1.5 h-1.5 rounded-full bg-blue-600 animate-ping"></span> Diperiksa
                        </span>
                      @elseif(in_array($consult->status, ['confirmed', 'pending', 'waiting']))
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-semibold bg-amber-50 text-amber-700 border border-amber-200">
                          <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span> Menunggu Dokter
                        </span>
                      @else
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-semibold bg-slate-100 text-slate-600">
                          {{ ucfirst($consult->status) }}
                        </span>
                      @endif
                      <small class="block text-[10.5px] text-slate-400 mt-0.5">{{ $consult->booking_date }} · {{ $consult->booking_time }}</small>
                    </td>
                    <td class="py-3.5 px-3.5">
                      @if($rec)
                        <div class="max-w-[200px]">
                          <span class="inline-block text-[10px] font-bold px-1.5 py-0.5 rounded bg-emerald-100 text-emerald-800 border border-emerald-200 mb-0.5">
                            ✓ ACC Dokter Selesai
                          </span>
                          <b class="text-slate-900 block truncate text-[11.5px]" title="{{ $primaryDiag }}">{{ $primaryDiag ?: 'Pemeriksaan Klinis' }}</b>
                          <small class="text-slate-500 block truncate text-[10.5px]">Keluhan: {{ $rec->subjective ?: $consult->symptoms }}</small>
                        </div>
                      @else
                        <span class="text-slate-400 text-xs italic">Belum diperiksa dokter</span>
                      @endif
                    </td>
                    <td class="py-3.5 px-3.5">
                      @if(count($meds) > 0 || $rxStatus !== 'tidak_ada_resep')
                        <div>
                          @if($rxStatus === 'selesai')
                            <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[10.5px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                              ✓ Obat Selesai Dibuat
                            </span>
                            <small class="text-emerald-700 block text-[10.5px] mt-0.5">Diserahkan oleh: {{ $plan['pharmacist_name'] ?? 'Apoteker' }}</small>
                          @elseif($rxStatus === 'sedang_diracik')
                            <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[10.5px] font-bold bg-amber-50 text-amber-700 border border-amber-200">
                              🧪 Sedang Diracik
                            </span>
                            <small class="text-amber-700 block text-[10.5px] mt-0.5">Apoteker: {{ $plan['pharmacist_name'] ?? 'Apoteker' }}</small>
                          @else
                            <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[10.5px] font-bold bg-rose-50 text-rose-700 border border-rose-200">
                              ⏳ Perlu Diproses Apoteker
                            </span>
                          @endif
                          <small class="text-slate-500 block text-[10.5px]">{{ count($meds) }} jenis obat diresepkan</small>
                        </div>
                      @else
                        <span class="text-slate-400 text-[11px]">Konsultasi saja (Tanpa obat)</span>
                      @endif
                    </td>
                    <td class="py-3.5 px-3.5">
                      <b class="text-slate-900 font-bold block">Rp {{ number_format((float)$consult->total_amount, 0, ',', '.') }}</b>
                      @if($consult->payment_status === 'paid')
                        <span class="text-[10px] font-bold text-emerald-700 bg-emerald-50 border border-emerald-200 px-2 py-0.5 rounded-full inline-block mt-0.5">✓ LUNAS</span>
                      @else
                        <span class="text-[10px] font-bold text-rose-700 bg-rose-50 border border-rose-200 px-2 py-0.5 rounded-full inline-block mt-0.5">MENUNGGU BAYAR</span>
                      @endif
                    </td>
                    <td class="py-3.5 px-3.5 text-center">
                      <button 
                        type="button"
                        onclick="showConsultationDetail({{ json_encode([
                          'booking_code' => $consult->booking_code,
                          'patient_name' => $consult->patient?->full_name ?? 'Pasien',
                          'mrn' => $consult->patient?->mrn ?? '-',
                          'doctor_name' => $consult->doctor?->nama_dokter ?? '-',
                          'poli' => $consult->doctor?->poli?->nama_poli ?? $consult->doctor?->spesialisasi ?? 'Poli',
                          'booking_date' => $consult->booking_date,
                          'booking_time' => $consult->booking_time,
                          'status' => $consult->status,
                          'symptoms' => $consult->symptoms,
                          'subjective' => $rec?->subjective ?? '-',
                          'objective' => $rec?->objective ?? [],
                          'primary_diagnosis' => $primaryDiag ?? 'Belum ada',
                          'secondary_diagnosis' => $rec?->assessmen['secondary_diagnosis'] ?? '-',
                          'therapy_plan' => $plan['clinical_action'] ?? '-',
                          'medications' => $meds,
                          'rx_status' => $rxStatus,
                          'pharmacist_name' => $plan['pharmacist_name'] ?? 'Apoteker',
                          'acc_at' => $plan['acc_at'] ?? '-',
                          'completed_at' => $plan['completed_at'] ?? '-',
                          'total_amount' => 'Rp ' . number_format((float)$consult->total_amount, 0, ',', '.'),
                          'payment_status' => $consult->payment_status,
                        ]) }})"
                        class="px-3 py-1.5 rounded-lg bg-[#012D68] hover:bg-[#083E88] text-white text-[11px] font-bold shadow-xs transition-all cursor-pointer inline-flex items-center gap-1"
                      >
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                        <span>Detail Hasil</span>
                      </button>
                    </td>
                  </tr>
                @empty
                  <tr>
                    <td colspan="7" class="py-8 text-center text-slate-400">
                      Belum ada data pemeriksaan pasien.
                    </td>
                  </tr>
                @endforelse
              </tbody>
            </table>
          </div>
          <div class="text-xs text-slate-500 pt-1">
            Total rekam workflow: <b>{{ $consultations->count() }} Permintaan &amp; Pemeriksaan Pasien</b>
          </div>
        </div><!-- End #view-results -->

      </section>

    </main>
    </div>

  </div>

  <!-- Quick Add Appointment / Payment Modal (Integrated with Database) -->
  <div id="quick-booking-modal" class="fixed inset-0 z-50 bg-slate-900/40 backdrop-blur-xs flex items-center justify-center p-4 hidden">
    <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-xl border border-slate-100">
      <div class="flex items-center justify-between pb-3 border-b border-slate-100 mb-4">
        <div>
          <h3 class="text-sm font-bold text-slate-900">Buat Jadwal &amp; Transaksi Pasien</h3>
          <p class="text-[11px] text-slate-400">Terintegrasi langsung ke tabel database</p>
        </div>
        <button type="button" onclick="document.getElementById('quick-booking-modal').classList.add('hidden')" class="text-slate-400 hover:text-slate-600">✕</button>
      </div>
      <form action="{{ route('admin.storeTransaction') }}" method="POST" class="space-y-3.5 text-xs">
        @csrf
        <div class="grid grid-cols-2 gap-3">
          <div>
            <label class="block font-bold text-slate-700 mb-1">Nama Pasien</label>
            <input type="text" name="patient_name" placeholder="cth: Rina Anggraini" required class="w-full h-9 px-3 rounded-xl border border-slate-200 text-slate-800 focus:outline-none focus:ring-2 focus:ring-[#012D68]/20 focus:border-[#012D68]">
          </div>
          <div>
            <label class="block font-bold text-slate-700 mb-1">No. WhatsApp / HP</label>
            <input type="text" name="phone" placeholder="cth: 0812-3456-7890" required class="w-full h-9 px-3 rounded-xl border border-slate-200 text-slate-800 focus:outline-none focus:ring-2 focus:ring-[#012D68]/20 focus:border-[#012D68]">
          </div>
        </div>

        <div>
          <label class="block font-bold text-slate-700 mb-1">Pilih Dokter Spesialis</label>
          <select name="doctor_id" required class="w-full h-9 px-3 rounded-xl border border-slate-200 text-slate-800">
            @foreach(($doctors ?? []) as $doc)
              <option value="{{ $doc->id }}">{{ $doc->nama_dokter }} ({{ $doc->spesialisasi ?? $doc->poli?->nama_poli ?? 'Spesialis' }})</option>
            @endforeach
          </select>
        </div>

        <div class="grid grid-cols-2 gap-3">
          <div>
            <label class="block font-bold text-slate-700 mb-1">Tanggal</label>
            <input type="date" name="booking_date" value="{{ now()->toDateString() }}" min="{{ now()->toDateString() }}" max="{{ now()->addDays(2)->toDateString() }}" required class="w-full h-9 px-3 rounded-xl border border-slate-200 text-slate-800">
          </div>
          <div>
            <label class="block font-bold text-slate-700 mb-1">Jam Konsultasi</label>
            <select name="booking_time" class="w-full h-9 px-3 rounded-xl border border-slate-200 text-slate-800">
              <option value="09:00 AM">09:00 AM</option>
              <option value="10:00 AM">10:00 AM</option>
              <option value="11:00 AM">11:00 AM</option>
              <option value="01:00 PM">01:00 PM</option>
              <option value="02:30 PM">02:30 PM</option>
              <option value="03:30 PM">03:30 PM</option>
            </select>
          </div>
        </div>

        <div class="grid grid-cols-2 gap-3">
          <div>
            <label class="block font-bold text-slate-700 mb-1">Layanan / Tarif</label>
            <select name="tariff_plan" class="w-full h-9 px-3 rounded-xl border border-slate-200 text-slate-800">
              <option value="with_medicine">Konsultasi + Obat (Rp 435.000)</option>
              <option value="consultation_only">Konsultasi Saja (Rp 180.000)</option>
            </select>
          </div>
          <div>
            <label class="block font-bold text-slate-700 mb-1">Metode Bayar</label>
            <select name="payment_method" class="w-full h-9 px-3 rounded-xl border border-slate-200 text-slate-800">
              <option value="cash">Cash / Tunai</option>
              <option value="credit_card">Kartu Kredit / Debit</option>
              <option value="qris">QRIS</option>
              <option value="bank_transfer">Transfer Bank</option>
            </select>
          </div>
        </div>

        <div class="grid grid-cols-2 gap-3">
          <div>
            <label class="block font-bold text-slate-700 mb-1">Status Pembayaran</label>
            <select name="payment_status" class="w-full h-9 px-3 rounded-xl border border-slate-200 text-slate-800">
              <option value="paid">Lunas (Paid)</option>
              <option value="unpaid">Belum Bayar (Unpaid)</option>
            </select>
          </div>
          <div>
            <label class="block font-bold text-slate-700 mb-1">Keluhan / Catatan</label>
            <input type="text" name="symptoms" placeholder="cth: Nyeri sendi lutut" class="w-full h-9 px-3 rounded-xl border border-slate-200 text-slate-800">
          </div>
        </div>

        <div class="flex justify-end gap-2 pt-3 border-t border-slate-100">
          <button type="button" onclick="document.getElementById('quick-booking-modal').classList.add('hidden')" class="px-4 py-2 rounded-xl border border-slate-200 font-semibold text-slate-600 hover:bg-slate-50">Batal</button>
          <button type="submit" class="px-4 py-2 rounded-xl bg-[#012D68] hover:bg-[#083E88] text-white font-bold shadow-xs">Simpan ke Database</button>
        </div>
      </form>
    </div>
  </div>

  <!-- Modal Detail Hasil Pemeriksaan & Resep Farmasi (Administrator) -->
  <div id="consultation-detail-modal" class="fixed inset-0 z-50 bg-slate-900/50 backdrop-blur-xs flex items-center justify-center p-4 hidden">
    <div class="bg-white rounded-2xl max-w-2xl w-full p-6 shadow-2xl border border-slate-100 max-h-[90vh] overflow-y-auto custom-scrollbar">
      <div class="flex items-center justify-between pb-3 border-b border-slate-100 mb-4">
        <div>
          <span id="dtl-booking-code" class="font-mono text-xs font-bold text-[#012D68] bg-blue-50 px-2 py-0.5 rounded border border-blue-100">#BK-0000</span>
          <h3 class="text-base font-bold text-slate-900 mt-1" id="dtl-patient-title">Hasil Pemeriksaan Klinis &amp; Farmasi</h3>
          <p class="text-[11px] text-slate-400">Arsip data lengkap untuk Administrator Klinik</p>
        </div>
        <button type="button" onclick="document.getElementById('consultation-detail-modal').classList.add('hidden')" class="w-8 h-8 rounded-full bg-slate-100 hover:bg-slate-200 text-slate-600 flex items-center justify-center text-sm font-bold">✕</button>
      </div>

      <div class="space-y-4 text-xs">
        <!-- Info Pasien & Dokter -->
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 p-3.5 bg-slate-50 rounded-xl border border-slate-200">
          <div>
            <span class="text-[10px] text-slate-400 font-bold uppercase tracking-wider block">Data Pasien</span>
            <b class="text-slate-900 text-sm block" id="dtl-patient-name">-</b>
            <span class="text-slate-500 block" id="dtl-patient-mrn">MRN: -</span>
          </div>
          <div>
            <span class="text-[10px] text-slate-400 font-bold uppercase tracking-wider block">Dokter Pemeriksa</span>
            <b class="text-slate-900 text-sm block" id="dtl-doctor-name">-</b>
            <span class="text-slate-500 block" id="dtl-doctor-poli">Poli: -</span>
          </div>
        </div>

        <!-- Alur Status Workflow -->
        <div class="p-3 bg-blue-50/60 rounded-xl border border-blue-100 flex flex-wrap items-center justify-between gap-2">
          <div>
            <span class="text-[10px] text-blue-700 font-bold uppercase block">Status Pemeriksaan Dokter</span>
            <b class="text-[#012D68] text-xs" id="dtl-exam-status">Selesai &amp; ACC Dokter</b>
          </div>
          <div>
            <span class="text-[10px] text-purple-700 font-bold uppercase block">Status Resep Apoteker</span>
            <b class="text-purple-900 text-xs" id="dtl-rx-status">Selesai Dibuat</b>
          </div>
          <div>
            <span class="text-[10px] text-emerald-700 font-bold uppercase block">Status Pembayaran</span>
            <b class="text-emerald-900 text-xs" id="dtl-pay-status">Lunas</b>
          </div>
        </div>

        <!-- Rekam Medis SOAP -->
        <div class="border border-slate-200 rounded-xl p-3.5 space-y-2.5">
          <b class="text-xs text-slate-900 uppercase tracking-wide block border-b border-slate-100 pb-1.5 font-bold">1. Catatan Medis SOAP (Dokter)</b>
          
          <div>
            <span class="text-[10.5px] font-bold text-slate-500 uppercase block">Subjektif (Keluhan &amp; Anamnesa):</span>
            <p class="text-slate-800 bg-slate-50 p-2 rounded-lg mt-0.5" id="dtl-subjective">-</p>
          </div>

          <div>
            <span class="text-[10.5px] font-bold text-slate-500 uppercase block">Asesmen / Diagnosis Utama:</span>
            <p class="text-slate-900 font-bold bg-amber-50 border border-amber-100 p-2 rounded-lg mt-0.5" id="dtl-diagnosis">-</p>
          </div>

          <div>
            <span class="text-[10.5px] font-bold text-slate-500 uppercase block">Rencana Tindakan Klinis:</span>
            <p class="text-slate-800 bg-slate-50 p-2 rounded-lg mt-0.5" id="dtl-therapy">-</p>
          </div>
        </div>

        <!-- Rincian Resep Obat yang Masuk ke Apoteker -->
        <div class="border border-slate-200 rounded-xl p-3.5 space-y-2.5">
          <div class="flex items-center justify-between border-b border-slate-100 pb-1.5">
            <b class="text-xs text-slate-900 uppercase tracking-wide font-bold">2. Permintaan Resep Obat (Farmasi Apotek)</b>
            <span class="text-[11px] text-slate-500" id="dtl-pharmacist-info">Apoteker: -</span>
          </div>

          <div id="dtl-meds-list" class="space-y-1.5">
            <!-- Dynamic medicine items -->
          </div>
        </div>

        <!-- Total Transaksi -->
        <div class="flex items-center justify-between p-3.5 bg-slate-900 text-white rounded-xl">
          <div>
            <span class="text-[10px] text-slate-400 uppercase tracking-wider block">Total Tagihan Konsultasi &amp; Resep</span>
            <b class="text-base font-bold text-emerald-400" id="dtl-total-amount">Rp 0</b>
          </div>
          <button type="button" onclick="document.getElementById('consultation-detail-modal').classList.add('hidden')" class="px-4 py-2 rounded-lg bg-white/10 hover:bg-white/20 text-white font-bold text-xs transition-all">
            Tutup
          </button>
        </div>
      </div>
    </div>
  </div>

  <!-- Unified Labeled Mobile Bottom Navigation -->
  @include('layouts.portal-mobile-nav', [
      'portalRole' => 'admin',
      'activeNav' => 'dashboard',
  ])

  <!-- Modal Detail Alur Klinis Pasien (Langkah 1 s/d 6) -->
  <div id="workflow-detail-modal" class="fixed inset-0 z-50 bg-slate-900/50 backdrop-blur-xs flex items-center justify-center p-4 hidden">
    <div class="bg-white rounded-2xl max-w-2xl w-full p-6 shadow-2xl border border-slate-100 max-h-[90vh] overflow-y-auto">
      <div class="flex items-center justify-between pb-3 border-b border-slate-100 mb-4">
        <div>
          <div class="flex items-center gap-2">
            <h3 id="mdl-patient-name" class="text-base font-bold text-slate-900">Rincian Hasil Alur Pasien</h3>
            <span id="mdl-booking-code" class="text-xs font-mono font-bold px-2 py-0.5 rounded bg-blue-50 text-[#012D68] border border-blue-200">#BILL</span>
          </div>
          <p id="mdl-patient-sub" class="text-xs text-slate-500 mt-0.5">MRN: - · Telp: -</p>
        </div>
        <button type="button" onclick="closeWorkflowModal()" class="w-8 h-8 rounded-full bg-slate-100 text-slate-400 hover:text-slate-600 flex items-center justify-center font-bold">✕</button>
      </div>

      <div class="space-y-4 text-xs">
        <!-- TAHAP 1 -->
        <div class="p-3.5 rounded-xl bg-blue-50/60 border border-blue-100">
          <div class="flex items-center justify-between font-bold text-[#012D68] mb-1.5">
            <span class="flex items-center gap-1.5">
              <span class="w-5 h-5 rounded-full bg-[#012D68] text-white flex items-center justify-center text-[10px]">1</span>
              Permintaan Pertemuan Pasien
            </span>
            <span id="mdl-step1-time" class="text-[11px] font-normal text-slate-600">-</span>
          </div>
          <div class="grid grid-cols-2 gap-2 text-slate-700">
            <div>Dokter Dituju: <b id="mdl-doc-name" class="text-slate-900">-</b></div>
            <div>Spesialisasi: <span id="mdl-doc-spec">-</span></div>
            <div class="col-span-2">Keluhan Awal: <i id="mdl-symptoms" class="text-slate-800 font-medium">-</i> (Durasi: <span id="mdl-duration">-</span>, Skala: <span id="mdl-severity">-</span>)</div>
          </div>
        </div>

        <!-- TAHAP 2 & 3 -->
        <div class="p-3.5 rounded-xl bg-indigo-50/60 border border-indigo-100">
          <div class="flex items-center justify-between font-bold text-indigo-900 mb-1.5">
            <span class="flex items-center gap-1.5">
              <span class="w-5 h-5 rounded-full bg-indigo-800 text-white flex items-center justify-center text-[10px]">2-3</span>
              Pemeriksaan Dokter &amp; ACC Rekam Medis
            </span>
            <span id="mdl-exam-badge" class="px-2 py-0.5 rounded text-[11px] font-bold bg-white text-indigo-700 border border-indigo-200">-</span>
          </div>
          <div class="space-y-1.5 text-slate-700">
            <div>Diagnosis Utama (ICD-10): <b id="mdl-primary-dx" class="text-slate-900">-</b></div>
            <div>Diagnosis Sekunder: <span id="mdl-secondary-dx">-</span></div>
            <div>Anamnesis (Subjektif): <span id="mdl-subjective" class="text-slate-600 italic">-</span></div>
            <div class="grid grid-cols-4 gap-1 py-1 px-2 rounded bg-white/80 border border-indigo-100 text-[11px]">
              <div>TD: <b id="mdl-bp">-</b></div>
              <div>Nadi: <b id="mdl-hr">-</b></div>
              <div>Suhu: <b id="mdl-temp">-</b></div>
              <div>SpO2: <b id="mdl-spo2">-</b></div>
            </div>
            <div>Pemeriksaan Fisik: <span id="mdl-physical">-</span></div>
            <div>Tindakan Klinis: <span id="mdl-action">-</span></div>
          </div>
        </div>

        <!-- TAHAP 4 & 5 -->
        <div class="p-3.5 rounded-xl bg-emerald-50/60 border border-emerald-100">
          <div class="flex items-center justify-between font-bold text-emerald-900 mb-1.5">
            <span class="flex items-center gap-1.5">
              <span class="w-5 h-5 rounded-full bg-emerald-700 text-white flex items-center justify-center text-[10px]">4-5</span>
              Permintaan Resep &amp; Peracikan Obat oleh Apoteker
            </span>
            <span id="mdl-rx-badge" class="px-2 py-0.5 rounded text-[11px] font-bold bg-white text-emerald-700 border border-emerald-200">-</span>
          </div>
          <div class="text-slate-700 space-y-1.5">
            <div class="flex items-center justify-between text-[11px]">
              <span>Petugas Apoteker: <b id="mdl-pharmacist-name">-</b></span>
              <span>Waktu Selesai: <span id="mdl-rx-time">-</span></span>
            </div>
            <div class="font-bold text-slate-800 pt-1">Daftar Obat Resep:</div>
            <div id="mdl-meds-list" class="space-y-1">
              <!-- Rendered list of medications -->
            </div>
          </div>
        </div>

        <!-- TAHAP 6 -->
        <div class="p-3.5 rounded-xl bg-amber-50/60 border border-amber-100">
          <div class="flex items-center justify-between font-bold text-amber-900 mb-1.5">
            <span class="flex items-center gap-1.5">
              <span class="w-5 h-5 rounded-full bg-amber-700 text-white flex items-center justify-center text-[10px]">6</span>
              Administrasi, Kasir &amp; Billing
            </span>
            <span id="mdl-payment-badge" class="px-2 py-0.5 rounded text-[11px] font-bold bg-white text-amber-800 border border-amber-200">-</span>
          </div>
          <div class="flex items-center justify-between pt-1">
            <div class="space-y-0.5">
              <div>Jasa Dokter: <span id="mdl-fee-doctor" class="font-medium">-</span></div>
              <div>Biaya Obat: <span id="mdl-fee-meds" class="font-medium">-</span></div>
            </div>
            <div class="text-right">
              <span class="text-[11px] text-slate-500 block">Total Tagihan:</span>
              <b id="mdl-total-amount" class="text-base font-extrabold text-[#012D68]">Rp 0</b>
            </div>
          </div>
        </div>
      </div>

      <div class="pt-4 mt-2 border-t border-slate-100 flex justify-end">
        <button type="button" onclick="closeWorkflowModal()" class="px-5 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs transition-colors">
          Tutup
        </button>
      </div>
    </div>
  </div>

  <!-- Live Search, Filtering & Sorting Script -->
  <script>
    document.addEventListener('DOMContentLoaded', () => {
      const searchInput = document.getElementById('payment-search-input');
      const rows = document.querySelectorAll('.payment-row');
      const checkAll = document.getElementById('check-all');
      const checks = document.querySelectorAll('.payment-check');

      // Live Search Filter for Payments
      searchInput?.addEventListener('input', (e) => {
        const query = e.target.value.toLowerCase().trim();
        rows.forEach(row => {
          const name = row.dataset.name || '';
          const invoice = row.dataset.invoice || '';
          const doctor = row.dataset.doctor || '';
          const service = row.dataset.service || '';
          const matches = name.includes(query) || invoice.includes(query) || doctor.includes(query) || service.includes(query);
          row.style.display = matches ? '' : 'none';
        });
      });

      // Live Search Filter for Workflow Table
      const workflowSearch = document.getElementById('workflow-search-input');
      const workflowRows = document.querySelectorAll('.workflow-row');
      workflowSearch?.addEventListener('input', (e) => {
        const query = e.target.value.toLowerCase().trim();
        workflowRows.forEach(row => {
          const pat = row.dataset.patient || '';
          const code = row.dataset.code || '';
          const doc = row.dataset.doctor || '';
          const dx = row.dataset.diagnosis || '';
          const matches = pat.includes(query) || code.includes(query) || doc.includes(query) || dx.includes(query);
          row.style.display = matches ? '' : 'none';
        });
      });

      // Select All Checkbox
      checkAll?.addEventListener('change', (e) => {
        checks.forEach(c => c.checked = e.target.checked);
      });
    });

    // Client-side instant table sorting
    function sortPaymentTable(order) {
      const tbody = document.getElementById('payment-table-body');
      if (!tbody) return;
      const rows = Array.from(tbody.querySelectorAll('.payment-row'));

      rows.sort((a, b) => {
        if (order === 'newest') {
          return (Number(b.dataset.date) || 0) - (Number(a.dataset.date) || 0);
        } else if (order === 'oldest') {
          return (Number(a.dataset.date) || 0) - (Number(b.dataset.date) || 0);
        } else if (order === 'amount_high') {
          return (parseFloat(b.dataset.amount) || 0) - (parseFloat(a.dataset.amount) || 0);
        } else if (order === 'amount_low') {
          return (parseFloat(a.dataset.amount) || 0) - (parseFloat(b.dataset.amount) || 0);
        }
        return 0;
      });

      rows.forEach(row => tbody.appendChild(row));
    }

    // Filter table rows by payment status
    function filterByStatus(status) {
      const rows = document.querySelectorAll('.payment-row');
      const buttons = document.querySelectorAll('.filter-btn');

      buttons.forEach(btn => {
        if (btn.dataset.status === status) {
          btn.classList.add('bg-[#012D68]', 'text-white', 'font-bold');
        } else {
          btn.classList.remove('bg-[#012D68]', 'text-white', 'font-bold');
        }
      });

      rows.forEach(row => {
        if (status === 'all' || row.dataset.status === status) {
          row.style.display = '';
        } else {
          row.style.display = 'none';
        }
      });
    }

    // Switch between Workflow, Payments, and All-Patients views
    function switchAdminView(view) {
      const viewWorkflow = document.getElementById('view-workflow');
      const viewPayments = document.getElementById('view-payments');
      const viewPatients = document.getElementById('view-patients');
      const btnWorkflow = document.getElementById('admin-tab-btn-workflow');
      const btnPayments = document.getElementById('admin-tab-btn-payments');
      const btnPatients = document.getElementById('admin-tab-btn-patients');

      const activeClass = "px-3.5 py-1.5 rounded-xl text-xs font-bold bg-[#012D68] text-white transition-all shadow-xs";
      const inactiveClass = "px-3.5 py-1.5 rounded-xl text-xs font-semibold bg-slate-100 text-slate-600 hover:bg-slate-200 hover:text-slate-900 transition-all";

      viewWorkflow?.classList.add('hidden');
      viewPayments?.classList.add('hidden');
      viewPatients?.classList.add('hidden');
      if (btnWorkflow) btnWorkflow.className = inactiveClass;
      if (btnPayments) btnPayments.className = inactiveClass;
      if (btnPatients) btnPatients.className = inactiveClass;

      if (view === 'payments') {
        viewPayments?.classList.remove('hidden');
        if (btnPayments) btnPayments.className = activeClass;
      } else if (view === 'patients') {
        viewPatients?.classList.remove('hidden');
        if (btnPatients) btnPatients.className = activeClass;
      } else {
        viewWorkflow?.classList.remove('hidden');
        if (btnWorkflow) btnWorkflow.className = activeClass;
      }
    }

    // Show Workflow Details Modal
    function showWorkflowModal(data) {
      const modal = document.getElementById('workflow-detail-modal');
      if (!modal) return;

      document.getElementById('mdl-patient-name').textContent = data.patient_name;
      document.getElementById('mdl-booking-code').textContent = data.booking_code;
      document.getElementById('mdl-patient-sub').textContent = `MRN: ${data.patient_mrn} · Telp: ${data.patient_phone} · Gender: ${data.patient_gender}`;

      // Step 1
      document.getElementById('mdl-step1-time').textContent = `${data.booking_date} · ${data.booking_time}`;
      document.getElementById('mdl-doc-name').textContent = data.doctor_name;
      document.getElementById('mdl-doc-spec').textContent = data.doctor_specialty;
      document.getElementById('mdl-symptoms').textContent = data.symptoms || '-';
      document.getElementById('mdl-duration').textContent = data.duration || '-';
      document.getElementById('mdl-severity').textContent = data.severity || '-';

      // Step 2 & 3
      const examBadge = document.getElementById('mdl-exam-badge');
      if (data.exam_status === 'completed') {
        examBadge.textContent = 'Selesai & Di-ACC Dokter';
        examBadge.className = 'px-2 py-0.5 rounded text-[11px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200';
      } else if (data.exam_status === 'in_progress') {
        examBadge.textContent = 'Sedang Diperiksa';
        examBadge.className = 'px-2 py-0.5 rounded text-[11px] font-bold bg-blue-50 text-blue-700 border border-blue-200';
      } else {
        examBadge.textContent = 'Menunggu Dokter';
        examBadge.className = 'px-2 py-0.5 rounded text-[11px] font-bold bg-amber-50 text-amber-700 border border-amber-200';
      }
      document.getElementById('mdl-primary-dx').textContent = data.primary_diagnosis || '-';
      document.getElementById('mdl-secondary-dx').textContent = data.secondary_diagnosis || '-';
      document.getElementById('mdl-subjective').textContent = data.subjective || '-';
      document.getElementById('mdl-bp').textContent = data.vital_bp || '-';
      document.getElementById('mdl-hr').textContent = data.vital_hr || '-';
      document.getElementById('mdl-temp').textContent = data.vital_temp ? `${data.vital_temp} °C` : '-';
      document.getElementById('mdl-spo2').textContent = data.vital_spo2 ? `${data.vital_spo2} %` : '-';
      document.getElementById('mdl-physical').textContent = data.physical_exam || '-';
      document.getElementById('mdl-action').textContent = data.clinical_action || '-';

      // Step 4 & 5
      const rxBadge = document.getElementById('mdl-rx-badge');
      if (data.rx_status === 'selesai') {
        rxBadge.textContent = 'Obat Selesai & Diserahkan';
        rxBadge.className = 'px-2 py-0.5 rounded text-[11px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200';
      } else if (data.rx_status === 'sedang_diracik') {
        rxBadge.textContent = 'Sedang Diracik Apoteker';
        rxBadge.className = 'px-2 py-0.5 rounded text-[11px] font-bold bg-blue-50 text-blue-700 border border-blue-200';
      } else if (data.rx_status === 'perlu_diproses') {
        rxBadge.textContent = 'Perlu Diproses Apoteker';
        rxBadge.className = 'px-2 py-0.5 rounded text-[11px] font-bold bg-amber-50 text-amber-700 border border-amber-200';
      } else {
        rxBadge.textContent = 'Tanpa Resep Obat';
        rxBadge.className = 'px-2 py-0.5 rounded text-[11px] font-bold bg-slate-50 text-slate-600 border border-slate-200';
      }
      document.getElementById('mdl-pharmacist-name').textContent = data.pharmacist_name || '-';
      document.getElementById('mdl-rx-time').textContent = data.completed_at || data.acc_at || '-';

      const medsListEl = document.getElementById('mdl-meds-list');
      medsListEl.innerHTML = '';
      if (Array.isArray(data.medications) && data.medications.length > 0) {
        data.medications.forEach(m => {
          const item = document.createElement('div');
          item.className = 'p-2 rounded bg-white border border-emerald-100 flex items-center justify-between text-xs';
          item.innerHTML = `
            <div>
              <b class="text-slate-800">${m.name || 'Obat'}</b>
              <small class="text-slate-500 block">${m.dose || ''} · ${m.frequency || 'Aturan pakai standar'}</small>
            </div>
            <div class="text-right">
              <span class="font-bold text-slate-700">${m.quantity || 10} ${m.satuan || 'item'}</span>
              <small class="text-emerald-700 block font-semibold">Rp ${(Number(m.subtotal) || 0).toLocaleString('id-ID')}</small>
            </div>
          `;
          medsListEl.appendChild(item);
        });
      } else {
        medsListEl.innerHTML = '<p class="text-slate-400 italic">Tidak ada resep obat untuk konsultasi ini.</p>';
      }

      // Step 6
      const payBadge = document.getElementById('mdl-payment-badge');
      if (data.is_paid) {
        payBadge.textContent = '✓ Dibayar';
        payBadge.className = 'px-2 py-0.5 rounded text-[11px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200';
      } else {
        payBadge.textContent = 'Menunggu Pembayaran';
        payBadge.className = 'px-2 py-0.5 rounded text-[11px] font-bold bg-amber-50 text-amber-700 border border-amber-200';
      }
      document.getElementById('mdl-fee-doctor').textContent = `Rp ${(Number(data.consultation_fee) || 0).toLocaleString('id-ID')}`;
      document.getElementById('mdl-fee-meds').textContent = `Rp ${(Number(data.medicine_cost) || 0).toLocaleString('id-ID')}`;
      document.getElementById('mdl-total-amount').textContent = `Rp ${(Number(data.total_amount) || 0).toLocaleString('id-ID')}`;

      modal.classList.remove('hidden');
    }

    function closeWorkflowModal() {
      const modal = document.getElementById('workflow-detail-modal');
      modal?.classList.add('hidden');
    }

    // Close modal on Escape
    window.addEventListener('keydown', (e) => {
      if (e.key === 'Escape') {
        closeWorkflowModal();
      }
    });

    // Copy to clipboard helper
    function copyToClipboard(text) {
      if (navigator.clipboard) {
        navigator.clipboard.writeText(text).then(() => {
          alert('ID ' + text + ' berhasil disalin ke clipboard.');
        });
      } else {
        alert('ID ' + text + ' disalin.');
      }
    }
  </script>

</body>
</html>