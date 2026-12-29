<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
  <meta name="theme-color" content="#012D68">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>@yield('title', 'Master Data') | Klinik Maristella</title>
  <link rel="icon" type="image/png" href="{{ asset('images/maristella-icon.png') }}">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Mono:wght@500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
    @vite(['resources/css/app.css', 'resources/js/app.js'])
  @else
    <script src="https://unpkg.com/@tailwindcss/browser@4"></script>
  @endif
  <style>
    :root {
      --brand-primary: #012D68;
      --brand-hover: #083E88;
      --bg-canvas: #F4F7FB;
      --border-subtle: #DCE4EE;
      --font-sans: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
      --font-mono: 'IBM Plex Mono', ui-monospace, SFMono-Regular, Menlo, monospace;
    }
    html { scrollbar-gutter: stable; }
    html, body {
      font-family: var(--font-sans) !important;
      background: var(--bg-canvas);
      color: #0F172A;
      -webkit-font-smoothing: antialiased;
    }
    .font-mono-num {
      font-family: var(--font-mono);
      font-variant-numeric: tabular-nums;
    }
    .no-scrollbar::-webkit-scrollbar { display: none; }
    .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
    .master-mobile-bar { display: none; }
    @media (max-width: 960px) {
      .master-mobile-bar { display: flex; }
    }
    .master-modal-backdrop {
      position: fixed;
      inset: 0;
      background: rgba(15, 23, 42, 0.45);
      backdrop-filter: blur(4px);
      z-index: 60;
      display: none;
      align-items: center;
      justify-content: center;
      padding: 16px;
    }
    .master-modal-backdrop.open { display: flex; }
    .master-modal {
      width: 100%;
      max-width: 560px;
      max-height: 90dvh;
      overflow-y: auto;
      background: #FFFFFF;
      border-radius: 20px;
      border: 1px solid #E2E8F0;
      box-shadow: 0 24px 60px -16px rgba(1, 45, 104, 0.28);
    }
  </style>
</head>
<body>
  @php
    $navKey = $activeNav ?? 'doctors';
    $sidebarUserData = $user ?? [
      'name' => auth()->user()?->name ?? 'Administrator',
      'initials' => auth()->user()?->initials ?? 'AD',
      'avatar_url' => auth()->user()?->avatar_url ?? '',
      'is_logged_in' => true,
      'is_admin' => true,
    ];
  @endphp

  <div class="min-h-screen w-full max-w-[1440px] mx-auto flex bg-[#F4F7FB]">
    @include('layouts.portal-sidebar', [
      'portalRole' => 'admin',
      'activeNav' => $navKey,
      'sidebarUser' => $sidebarUserData,
    ])

    <main class="flex-1 min-w-0">
      <div class="master-mobile-bar sticky top-0 z-30 bg-white/95 backdrop-blur-sm border-b border-slate-200 px-4 flex items-center justify-between gap-3" style="padding-top: max(10px, env(safe-area-inset-top, 0px)); padding-bottom: 10px;">
        <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2 no-underline min-w-0">
          <img src="{{ asset('images/maristella-logo-horizontal.png') }}" alt="Klinik Maristella" class="h-7 w-auto object-contain">
        </a>
        <div class="flex items-center gap-2 shrink-0">
          <span class="px-2.5 py-0.5 rounded-full text-[10.5px] font-bold uppercase tracking-wider bg-[#EFF6FF] text-[#012D68] border border-[#BFDBFE]">Admin</span>
          <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="w-9 h-9 rounded-xl bg-rose-50 text-rose-600 grid place-items-center cursor-pointer" title="Keluar" aria-label="Keluar">
              <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
            </button>
          </form>
        </div>
      </div>

      <div class="w-full px-4 sm:px-6 lg:px-8 pt-5 sm:pt-6 pb-[calc(104px+env(safe-area-inset-bottom,0px))] lg:pb-16 space-y-5">
        @include('admin.master.tabs', ['activeTab' => $navKey])

        @include('layouts.flash-toast', ['duration' => 2500])

        @if ($errors->any())
          <div class="p-3.5 bg-rose-50 border border-rose-200 rounded-2xl text-rose-800 text-[13px]" role="alert">
            <div class="font-bold mb-1">Periksa kembali input Anda:</div>
            <ul class="list-disc list-inside text-xs space-y-0.5 text-rose-700">
              @foreach ($errors->all() as $err)
                <li>{{ $err }}</li>
              @endforeach
            </ul>
          </div>
        @endif

        @yield('content')
      </div>
    </main>
  </div>

  @include('layouts.portal-mobile-nav', [
    'portalRole' => 'admin',
    'activeNav' => 'doctors',
  ])

  @yield('scripts')
</body>
</html>
