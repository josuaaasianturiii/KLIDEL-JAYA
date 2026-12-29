<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
  <title>Portal Dokter — Klinik Maristella</title>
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
      --color-primary: #012D68;
      --color-primary-hover: #083E88;
      --color-primary-tint: #EFF6FF;
      --color-primary-soft: #DBEAFE;
      --color-surface: #FFFFFF;
      --color-bg-app: #F8FAFC;
      --color-border: #E2E8F0;
      --color-text-main: #0F172A;
      --color-text-muted: #64748B;
    }

    body {
      background-color: var(--color-bg-app);
      font-family: "Plus Jakarta Sans", "Inter", sans-serif;
      color: var(--color-text-main);
    }

    .doc-sidebar-link.active {
      background: #EFF6FF;
      color: #012D68;
      font-weight: 700;
    }
    .doc-sidebar-link.active svg {
      color: #012D68;
    }
    .doc-sidebar-link.active .doc-active-bar {
      display: block;
    }
    .doc-mobile-header {
      display: block;
    }
    @media (min-width: 961px) {
      .doc-mobile-header {
        display: none;
      }
    }
  </style>
</head>

@php
  $activeDocMenu = in_array(request('menu'), ['exam', 'patients', 'schedule', 'leave', 'stats'], true) ? request('menu') : 'exam';
@endphp

<body class="min-h-screen bg-slate-50 antialiased">
  <div class="max-w-[1440px] mx-auto min-h-screen flex bg-slate-50">

    <!-- ================= SIDEBAR PORTAL DOKTER (SERAGAM LINTAS PORTAL) ================= -->
    @include('layouts.portal-sidebar', [
        'portalRole' => 'doctor',
        'activeNav' => $activeDocMenu,
        'spaDoctor' => true,
        'sidebarUser' => [
            'name' => $doctor['name'] ?? 'Dokter',
            'initials' => $doctor['initials'] ?? 'DR',
            'avatar_url' => !empty($doctor['image']) ? asset($doctor['image']) : '',
            'is_logged_in' => true,
            'is_doctor' => true,
        ],
        'doctorMeta' => [
            'specialty' => $doctor['specialty'] ?? 'Dokter Spesialis',
            'waiting' => $stats['waiting'] ?? 0,
            'patients' => count($doctorPatients ?? []),
            'upcoming' => count($upcomingBookings ?? []),
            'leaves' => count($doctorLeaves ?? []),
        ],
    ])

    <!-- ================= KONTEN UTAMA PORTAL DOKTER ================= -->
    <div class="flex-1 flex flex-col min-w-0">

      <!-- Compact Mobile Header (Primary nav lives in bottom dock) -->
      <header class="doc-mobile-header bg-[#012D68] text-white sticky top-0 z-30 shadow-sm px-4" style="padding-top: max(10px, env(safe-area-inset-top, 0px)); padding-bottom: 10px;">
        <div class="flex items-center justify-between gap-2 min-h-[44px]">
          <a href="{{ route('doctor.dashboard') }}" class="flex items-center gap-2 shrink-0">
            <img src="{{ asset('images/maristella-logo-white.png') }}" alt="Klinik Maristella" class="h-6 w-auto object-contain" />
          </a>
          <div class="flex items-center gap-2">
            <a href="{{ route('profile.edit') }}" class="inline-flex items-center justify-center min-h-[40px] px-3 rounded-xl bg-white/15 hover:bg-white/25 text-xs font-semibold text-white no-underline">Profil</a>
            <form action="{{ route('logout') }}" method="POST" class="inline">
              @csrf
              <button type="submit" class="inline-flex items-center justify-center min-h-[40px] px-3 rounded-xl bg-rose-500/90 hover:bg-rose-500 text-xs font-semibold text-white cursor-pointer">Keluar</button>
            </form>
          </div>
        </div>
      </header>

      <!-- Flash Messages -->
      @if(session('success'))
        <div class="bg-emerald-600 text-white px-4 py-2.5 text-center text-xs font-semibold shadow-sm flex items-center justify-center gap-2">
          <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
          </svg>
          <span>{{ session('success') }}</span>
        </div>

        <script>
          try {
            localStorage.setItem('klinik_doctor_examination_completed', Date.now().toString());
          } catch (e) {}
        </script>
      @endif

      @if($errors->any())
        <div class="bg-rose-600 text-white px-4 py-2.5 text-center text-xs font-semibold shadow-sm">
          @foreach($errors->all() as $err)
            <div>{{ $err }}</div>
          @endforeach
        </div>
      @endif

      <!-- ================= MAIN DOCTOR WORKSPACE ================= -->
      <main class="px-4 sm:px-6 pt-4 sm:py-6 pb-[calc(104px+env(safe-area-inset-bottom,0px))] lg:pb-6 w-full flex-1">
        <div id="doc-section-exam" class="{{ $activeDocMenu === 'exam' ? '' : 'hidden' }} space-y-4 sm:space-y-5">

    <!-- Compact Clinical Workspace Bar -->
    <div class="flex flex-col sm:flex-row sm:flex-wrap sm:items-center sm:justify-between gap-3 pb-4 border-b border-slate-200/80">
      <div>
        <h1 class="text-xl sm:text-lg font-extrabold sm:font-bold text-slate-900 tracking-tight">Ruang Pemeriksaan Klinis</h1>
        <p class="text-xs text-slate-500 mt-0.5">
          {{ now()->locale('id')->isoFormat('dddd, D MMMM Y') }} · {{ $doctor['hospital'] }}
        </p>
      </div>

      <div class="grid grid-cols-4 sm:flex sm:items-center gap-1.5 sm:gap-2">
        <div class="flex flex-col sm:flex-row sm:items-center sm:gap-1.5 px-2 sm:px-3 py-2 sm:py-1.5 rounded-xl bg-white border border-slate-200 text-center sm:text-left">
          <span class="text-[10.5px] sm:text-xs text-slate-500 leading-tight">Total</span>
          <b class="text-base sm:text-xs text-slate-900 tabular-nums mt-0.5 sm:mt-0">{{ $stats['total'] }}</b>
        </div>
        <div class="flex flex-col sm:flex-row sm:items-center sm:gap-1.5 px-2 sm:px-3 py-2 sm:py-1.5 rounded-xl bg-amber-50/90 border border-amber-200/90 text-center sm:text-left">
          <span class="text-[10.5px] sm:text-xs text-amber-800 leading-tight">Tunggu</span>
          <b class="text-base sm:text-xs text-amber-900 tabular-nums mt-0.5 sm:mt-0">{{ $stats['waiting'] }}</b>
        </div>
        <div class="flex flex-col sm:flex-row sm:items-center sm:gap-1.5 px-2 sm:px-3 py-2 sm:py-1.5 rounded-xl bg-blue-50/90 border border-blue-200/90 text-center sm:text-left">
          <span class="text-[10.5px] sm:text-xs text-[#012D68] leading-tight">Periksa</span>
          <b class="text-base sm:text-xs text-[#012D68] tabular-nums mt-0.5 sm:mt-0">{{ $stats['in_progress'] }}</b>
        </div>
        <div class="flex flex-col sm:flex-row sm:items-center sm:gap-1.5 px-2 sm:px-3 py-2 sm:py-1.5 rounded-xl bg-emerald-50/90 border border-emerald-200/90 text-center sm:text-left">
          <span class="text-[10.5px] sm:text-xs text-emerald-800 leading-tight">Selesai</span>
          <b class="text-base sm:text-xs text-emerald-900 tabular-nums mt-0.5 sm:mt-0">{{ $stats['completed'] }}</b>
        </div>
      </div>
    </div>

    <!-- 2-Column Focused Clinical Layout -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-4 sm:gap-5 items-start">

      <!-- ============================================================ -->
      <!-- LEFT RAIL: ANTREAN HARIAN PASIEN                             -->
      <!-- ============================================================ -->
      <aside class="lg:col-span-4 bg-white rounded-2xl border border-slate-200/90 overflow-hidden shadow-xs lg:sticky lg:top-5">

        <div class="p-4 border-b border-slate-100 space-y-3">
          <div class="flex items-center justify-between">
            <h2 class="text-sm font-bold text-slate-900">Antrean Hari Ini</h2>
            <span class="text-[11px] font-semibold text-slate-500">{{ count($queues) }} terdaftar</span>
          </div>

          <!-- Search Queue -->
          <div class="flex items-center gap-2 rounded-xl border border-slate-200 bg-slate-50 px-3 py-1.5 focus-within:border-[#012D68] focus-within:bg-white transition-colors">
            <svg class="w-3.5 h-3.5 text-slate-400 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
            <input type="text" id="queue-search-input" oninput="filterQueueSearch()" placeholder="Cari nama pasien atau keluhan..." class="w-full bg-transparent border-0 p-0 text-xs text-slate-800 focus:outline-none focus:ring-0">
          </div>

          <!-- Segmented Filter Pills -->
          <div class="grid grid-cols-3 gap-1 p-1 rounded-xl bg-slate-100/90" id="queue-filter-buttons">
            <button type="button" onclick="filterQueues('all')" class="queue-filter-btn active text-[11px] py-1.5 rounded-lg font-semibold bg-[#012D68] text-white transition-colors cursor-pointer">
              Semua
            </button>
            <button type="button" onclick="filterQueues('waiting')" class="queue-filter-btn text-[11px] py-1.5 rounded-lg font-semibold text-slate-600 hover:text-slate-900 transition-colors cursor-pointer">
              Menunggu ({{ $stats['waiting'] }})
            </button>
            <button type="button" onclick="filterQueues('completed')" class="queue-filter-btn text-[11px] py-1.5 rounded-lg font-semibold text-slate-600 hover:text-slate-900 transition-colors cursor-pointer">
              Selesai ({{ $stats['completed'] }})
            </button>
          </div>
        </div>

        <!-- Queue Rows -->
        <div class="divide-y divide-slate-100 max-h-[620px] overflow-y-auto" id="queue-cards-list">

          @foreach($queues as $q)

            @php
              $isActive = ($q['id'] === $activeQueueId);

              $statusBadge = match($q['status']) {
                'in_progress' => [
                  'bg' => 'bg-blue-50',
                  'text' => 'text-[#012D68]',
                  'label' => 'Diperiksa',
                  'dot' => 'bg-blue-600 animate-ping'
                ],
                'completed' => [
                  'bg' => 'bg-emerald-50',
                  'text' => 'text-emerald-700',
                  'label' => 'Selesai',
                  'dot' => 'bg-emerald-500'
                ],
                default => [
                  'bg' => 'bg-amber-50',
                  'text' => 'text-amber-700',
                  'label' => 'Menunggu',
                  'dot' => 'bg-amber-500'
                ],
              };
            @endphp

            <a
              href="{{ route('doctor.dashboard', ['queue_id' => $q['id']]) }}"
              class="queue-card relative block px-4 py-3.5 transition-colors text-left no-underline {{ $isActive ? 'bg-blue-50/70' : 'bg-white hover:bg-slate-50/80' }}"
              data-status="{{ $q['status'] }}"
              data-search="{{ strtolower(($q['patient']['name'] ?? '') . ' ' . ($q['complaint']['symptoms'] ?? '') . ' ' . ($q['queue_no'] ?? '')) }}"
            >
              @if($isActive)
                <span class="absolute left-0 top-2 bottom-2 w-1 rounded-r bg-[#012D68]"></span>
              @endif

              <div class="flex items-center justify-between gap-2 mb-1.5">
                <div class="flex items-center gap-2">
                  <span class="font-bold text-[11px] px-2 py-0.5 rounded-md {{ $isActive ? 'bg-[#012D68] text-white' : 'bg-slate-100 text-slate-700' }}">
                    {{ $q['queue_no'] }}
                  </span>
                  <span class="text-[11px] text-slate-400 font-medium">{{ $q['time_slot'] }}</span>
                </div>

                <span class="inline-flex items-center gap-1.5 text-[10.5px] font-semibold px-2 py-0.5 rounded-full {{ $statusBadge['bg'] }} {{ $statusBadge['text'] }}">
                  <span class="w-1.5 h-1.5 rounded-full {{ $statusBadge['dot'] }}"></span>
                  {{ $statusBadge['label'] }}
                </span>
              </div>

              <div class="flex items-center gap-2.5">
                <div class="w-8 h-8 rounded-full {{ $isActive ? 'bg-[#012D68] text-white' : 'bg-slate-100 text-slate-700' }} flex items-center justify-center font-bold text-xs shrink-0">
                  {{ $q['patient']['initials'] }}
                </div>
                <div class="min-w-0 flex-1">
                  <b class="text-[13px] font-bold text-slate-900 block truncate">{{ $q['patient']['name'] }}</b>
                  <small class="text-[11px] text-slate-500 block truncate">{{ $q['patient']['gender'] }} · {{ $q['patient']['age'] }}</small>
                </div>
              </div>

              <p class="mt-2 text-[11.5px] text-slate-500 line-clamp-1">
                {{ $q['complaint']['symptoms'] }}
              </p>
            </a>

          @endforeach

        </div>
      </aside>

      <!-- ============================================================ -->
      <!-- RIGHT PANE: CLINICAL CHART WORKSPACE                         -->
      <!-- ============================================================ -->
      <section class="lg:col-span-8 space-y-5">

        <!-- Unified Patient Header & Workspace Tabs -->
        <div class="bg-white rounded-2xl border border-slate-200/90 shadow-xs overflow-hidden">
          <div class="p-5 flex flex-wrap items-center justify-between gap-4">
            <div class="flex items-center gap-3.5 min-w-0">
              <div class="w-12 h-12 rounded-2xl bg-[#012D68] text-white flex items-center justify-center font-bold text-base shrink-0">
                {{ $activeQueue['patient']['initials'] }}
              </div>
              <div class="min-w-0">
                <div class="flex items-center gap-2 flex-wrap">
                  <h2 class="text-base font-bold text-slate-900 truncate">{{ $activeQueue['patient']['name'] }}</h2>
                  <span class="text-[11px] font-semibold px-2 py-0.5 bg-slate-100 text-slate-700 rounded-md">{{ $activeQueue['patient']['mrn'] }}</span>
                  @if(!empty($activeQueue['patient']['allergies']) && !in_array('Tidak ada', $activeQueue['patient']['allergies']))
                    <span class="text-[11px] font-bold px-2 py-0.5 bg-rose-50 text-rose-700 rounded-md border border-rose-200">
                      Alergi: {{ implode(', ', $activeQueue['patient']['allergies']) }}
                    </span>
                  @endif
                </div>
                <p class="text-xs text-slate-500 mt-1">
                  {{ $activeQueue['patient']['gender'] }} · {{ $activeQueue['patient']['age'] }} · Gol. Darah <b class="text-slate-700">{{ $activeQueue['patient']['blood_type'] }}</b>
                </p>
              </div>
            </div>

            <!-- Single Clean Status / Primary Action -->
            <div class="flex items-center gap-2 shrink-0">
              <span class="text-xs px-3 py-1.5 rounded-xl font-bold bg-slate-100 text-slate-800">
                Antrean {{ $activeQueue['queue_no'] }}
              </span>

              @if($activeQueue['id'] !== 'Q-NONE')
                @if($activeQueue['status'] === 'waiting')
                  <form action="{{ route('doctor.terimaPeriksa', $activeQueue['id']) }}" method="POST" class="inline">
                    @csrf
                    <button type="submit" class="px-4 py-1.5 rounded-xl bg-[#012D68] hover:bg-[#083E88] text-white font-bold text-xs transition-colors flex items-center gap-1.5 cursor-pointer">
                      <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                      <span>Mulai Pemeriksaan</span>
                    </button>
                  </form>
                @elseif($activeQueue['status'] === 'in_progress')
                  <span class="px-3 py-1.5 rounded-xl bg-blue-50 text-[#012D68] border border-blue-200 font-bold text-xs inline-flex items-center gap-1.5">
                    <span class="w-2 h-2 rounded-full bg-blue-600 animate-ping"></span>
                    <span>Sedang Diperiksa</span>
                  </span>
                @else
                  <span class="px-3 py-1.5 rounded-xl bg-emerald-50 text-emerald-700 border border-emerald-200 font-bold text-xs inline-flex items-center gap-1.5">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                    <span>Selesai &amp; Di-ACC</span>
                  </span>
                @endif
              @endif
            </div>
          </div>

          <!-- Clean Integrated Tab Bar -->
          <div class="flex border-t border-slate-100 bg-slate-50/50 px-4 sm:px-5 gap-5 sm:gap-6 overflow-x-auto" role="tablist" style="scrollbar-width:none;">
            <button type="button" onclick="switchMainTab('soap')" id="tab-btn-soap" class="main-tab-btn active py-3 min-h-[44px] text-xs font-bold border-b-2 border-[#012D68] text-[#012D68] flex items-center gap-1.5 cursor-pointer whitespace-nowrap shrink-0">
              <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
              <span>Rekam Medis SOAP</span>
            </button>
            <button type="button" onclick="switchMainTab('patient-data')" id="tab-btn-patient-data" class="main-tab-btn py-3 min-h-[44px] text-xs font-semibold border-b-2 border-transparent text-slate-500 hover:text-slate-800 flex items-center gap-1.5 cursor-pointer whitespace-nowrap shrink-0">
              <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
              <span>Data Pasien</span>
            </button>
            <button type="button" onclick="switchMainTab('medical-history')" id="tab-btn-medical-history" class="main-tab-btn py-3 min-h-[44px] text-xs font-semibold border-b-2 border-transparent text-slate-500 hover:text-slate-800 flex items-center gap-1.5 cursor-pointer whitespace-nowrap shrink-0">
              <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
              <span>Riwayat Medis</span>
            </button>
          </div>
        </div>

        <!-- ============================================================ -->
        <!-- TAB 1: ISI REKAM MEDIS SOAP (ATAU LAPORAN JIKA SUDAH SELESAI)-->
        <!-- ============================================================ -->
        <div id="tab-content-soap" class="tab-pane">

          @if($activeQueue['status'] === 'completed' && $activeQueue['id'] !== 'Q-NONE')
            @php
              $soapData = $activeQueue['soap'] ?? [];
              $vitals = $soapData['objective'] ?? [];
              $assess = $soapData['assessment'] ?? [];
              $plan = $soapData['plan'] ?? [];
              $prescribedList = is_array($plan['medications'] ?? null) ? $plan['medications'] : [];
            @endphp

            <div class="bg-white rounded-2xl border border-slate-200/90 shadow-xs overflow-hidden">
              <div class="px-5 py-4 bg-emerald-50/70 border-b border-emerald-200/80 flex flex-wrap items-center justify-between gap-3">
                <div>
                  <h3 class="text-sm font-bold text-emerald-950">Laporan Hasil Pemeriksaan Klinis (Terkunci)</h3>
                  <p class="text-[11.5px] text-emerald-700 mt-0.5">Rekam medis telah di-ACC dan tidak dapat diubah kembali.</p>
                </div>
                <span class="px-3 py-1 rounded-full bg-emerald-600 text-white text-[11px] font-bold">Selesai &amp; Terkunci</span>
              </div>

              <div class="p-5 space-y-5 text-xs">
                <div>
                  <div class="text-[11px] font-bold uppercase tracking-wider text-slate-400 mb-1">S · Subjektif (Anamnesis)</div>
                  <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200/80 text-slate-800 leading-relaxed">
                    {{ $soapData['subjective'] ?? $activeQueue['complaint']['symptoms'] ?? '-' }}
                  </div>
                </div>

                <div>
                  <div class="text-[11px] font-bold uppercase tracking-wider text-slate-400 mb-2">O · Objektif (Tanda Vital &amp; Pemeriksaan Fisik)</div>
                  <div class="grid grid-cols-2 sm:grid-cols-5 gap-2.5 mb-2.5">
                    <div class="p-2.5 rounded-xl bg-slate-50 border border-slate-200/80">
                      <span class="text-[10px] text-slate-400 block">Tekanan Darah</span>
                      <b class="text-slate-900">{{ $vitals['bp'] ?? '-' }} mmHg</b>
                    </div>
                    <div class="p-2.5 rounded-xl bg-slate-50 border border-slate-200/80">
                      <span class="text-[10px] text-slate-400 block">Nadi</span>
                      <b class="text-slate-900">{{ $vitals['hr'] ?? '-' }} x/mnt</b>
                    </div>
                    <div class="p-2.5 rounded-xl bg-slate-50 border border-slate-200/80">
                      <span class="text-[10px] text-slate-400 block">Suhu</span>
                      <b class="text-slate-900">{{ $vitals['temp'] ?? '-' }} °C</b>
                    </div>
                    <div class="p-2.5 rounded-xl bg-slate-50 border border-slate-200/80">
                      <span class="text-[10px] text-slate-400 block">SpO2</span>
                      <b class="text-slate-900">{{ $vitals['spo2'] ?? '-' }} %</b>
                    </div>
                    <div class="p-2.5 rounded-xl bg-slate-50 border border-slate-200/80">
                      <span class="text-[10px] text-slate-400 block">BB / TB</span>
                      <b class="text-slate-900">{{ $vitals['weight'] ?? '-' }} kg / {{ $vitals['height'] ?? '-' }} cm</b>
                    </div>
                  </div>
                  @if(!empty($vitals['physical_exam']))
                    <div class="p-3 rounded-xl bg-slate-50 border border-slate-200/80 text-slate-700">{{ $vitals['physical_exam'] }}</div>
                  @endif
                </div>

                <div>
                  <div class="text-[11px] font-bold uppercase tracking-wider text-slate-400 mb-1.5">A · Asesmen (Diagnosis)</div>
                  <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200/80 space-y-1">
                    <div class="font-bold text-slate-900">Diagnosis Utama: {{ $assess['primary_diagnosis'] ?? '-' }}</div>
                    @if(!empty($assess['secondary_diagnosis']))
                      <div class="text-slate-600">Diagnosis Sekunder: {{ $assess['secondary_diagnosis'] }}</div>
                    @endif
                    @if(!empty($assess['clinical_notes']))
                      <div class="text-slate-500">Catatan Klinis: {{ $assess['clinical_notes'] }}</div>
                    @endif
                  </div>
                </div>

                <div>
                  <div class="text-[11px] font-bold uppercase tracking-wider text-slate-400 mb-1.5">P · Terapi, Resep &amp; Kontrol</div>
                  <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200/80 space-y-2.5">
                    @if(count($prescribedList) > 0)
                      <div class="space-y-1.5">
                        <div class="font-bold text-slate-800">Resep Obat Diteruskan ke Farmasi:</div>
                        @foreach($prescribedList as $med)
                          <div class="flex flex-wrap items-center justify-between gap-2 px-3 py-2 rounded-lg bg-white border border-slate-200">
                            <span class="font-semibold text-slate-900">{{ $med['name'] ?? 'Obat' }}</span>
                            <span class="text-slate-600">{{ $med['quantity'] ?? $med['qty'] ?? 1 }} {{ $med['satuan'] ?? 'Strip' }} · {{ $med['frequency'] ?? '-' }} ({{ $med['dose'] ?? '-' }})</span>
                          </div>
                        @endforeach
                      </div>
                    @else
                      <div class="text-slate-700 font-medium">Layanan: Konsultasi &amp; Edukasi Non-Obat</div>
                    @endif

                    @if(!empty($plan['clinical_action']))
                      <div class="text-slate-600">Ringkasan Terapi: {{ $plan['clinical_action'] }}</div>
                    @endif

                    <div class="flex flex-wrap items-center justify-between gap-2 pt-2 border-t border-slate-200/70">
                      <span class="text-slate-600">Rencana Kontrol: <b class="text-slate-900">{{ $plan['return_date'] ?: '-' }}</b></span>
                      <span class="font-bold text-[#012D68]">Jasa Konsultasi: Rp {{ number_format((int) ($plan['consultation_fee'] ?? 0), 0, ',', '.') }}</span>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          @else
          <form action="{{ route('doctor.saveSoap', $activeQueue['id']) }}" method="POST" class="space-y-4">
            @csrf

            <!-- Minimalist Chief Complaint Ribbon -->
            <div class="bg-white rounded-xl border border-slate-200/90 border-l-4 border-l-[#0891B2] px-4 py-3 flex flex-wrap items-center justify-between gap-2">
              <div class="text-xs text-slate-700">
                <span class="font-semibold text-slate-900">Keluhan Awal:</span>
                <span class="italic text-slate-600 ml-1">"{{ $activeQueue['complaint']['symptoms'] }}"</span>
              </div>
              <span class="text-[11px] font-medium text-slate-500">
                Durasi {{ $activeQueue['complaint']['duration'] }} · Skala {{ $activeQueue['complaint']['severity'] }}
              </span>
            </div>

            <!-- SECTION S: SUBJEKTIF -->
            <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-xs">

              <div class="flex items-center gap-2 mb-3">
                <span class="w-6 h-6 rounded-lg bg-[#012D68] text-white flex items-center justify-center font-bold text-xs">S</span>
                <h3 class="text-sm font-bold text-slate-900 uppercase">
                  Subjektif (Anamnesis &amp; Keluhan Pasien)
                </h3>
              </div>

              <div>
                <label for="subjective" class="block text-xs font-semibold text-slate-700 mb-1">
                  Keluhan Utama &amp; Riwayat Perjalanan Penyakit (RPS)
                  <span class="text-rose-500">*</span>
                </label>

                <textarea
                  id="subjective"
                  name="subjective"
                  rows="3"
                  required
                  placeholder="Tuliskan hasil tanya jawab anamnesis, onset, frekuensi, pemicu nyeri..."
                  class="w-full text-xs p-3 rounded-xl border border-slate-200 focus:border-[#012D68] focus:ring-2 focus:ring-blue-100 outline-none transition-all"
                >{{ old('subjective', $activeQueue['soap']['subjective'] ?? $activeQueue['complaint']['symptoms']) }}</textarea>
              </div>

            </div>

            <!-- SECTION O: OBJEKTIF -->
            <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-xs">

              <div class="flex items-center gap-2 mb-3">
                <span class="w-6 h-6 rounded-lg bg-[#012D68] text-white flex items-center justify-center font-bold text-xs">O</span>
                <h3 class="text-sm font-bold text-slate-900 uppercase">
                  Objektif (Tanda Vital &amp; Pemeriksaan Fisik)
                </h3>
              </div>

              <!-- Vital Signs Grid -->
              <div class="grid grid-cols-2 sm:grid-cols-4 md:grid-cols-7 gap-2.5 mb-4">

                <div class="bg-slate-50 p-2.5 rounded-xl border border-slate-200/70">
                  <label class="block text-[10px] text-slate-500 font-semibold uppercase">TD (mmHg)</label>
                  <input type="text" name="bp" value="{{ old('bp', $activeQueue['soap']['objective']['bp'] ?? '') }}" placeholder="120/80" class="w-full text-xs font-bold text-slate-900 bg-transparent border-0 outline-none p-0 mt-0.5">
                </div>

                <div class="bg-slate-50 p-2.5 rounded-xl border border-slate-200/70">
                  <label class="block text-[10px] text-slate-500 font-semibold uppercase">Nadi (x/m)</label>
                  <input type="text" name="hr" value="{{ old('hr', $activeQueue['soap']['objective']['hr'] ?? '') }}" placeholder="80" class="w-full text-xs font-bold text-slate-900 bg-transparent border-0 outline-none p-0 mt-0.5">
                </div>

                <div class="bg-slate-50 p-2.5 rounded-xl border border-slate-200/70">
                  <label class="block text-[10px] text-slate-500 font-semibold uppercase">RR (x/m)</label>
                  <input type="text" name="rr" value="{{ old('rr', $activeQueue['soap']['objective']['rr'] ?? '') }}" placeholder="18" class="w-full text-xs font-bold text-slate-900 bg-transparent border-0 outline-none p-0 mt-0.5">
                </div>

                <div class="bg-slate-50 p-2.5 rounded-xl border border-slate-200/70">
                  <label class="block text-[10px] text-slate-500 font-semibold uppercase">Suhu (°C)</label>
                  <input type="text" name="temp" value="{{ old('temp', $activeQueue['soap']['objective']['temp'] ?? '') }}" placeholder="36.5" class="w-full text-xs font-bold text-slate-900 bg-transparent border-0 outline-none p-0 mt-0.5">
                </div>

                <div class="bg-slate-50 p-2.5 rounded-xl border border-slate-200/70">
                  <label class="block text-[10px] text-slate-500 font-semibold uppercase">SpO2 (%)</label>
                  <input type="text" name="spo2" value="{{ old('spo2', $activeQueue['soap']['objective']['spo2'] ?? '') }}" placeholder="99" class="w-full text-xs font-bold text-slate-900 bg-transparent border-0 outline-none p-0 mt-0.5">
                </div>

                <div class="bg-slate-50 p-2.5 rounded-xl border border-slate-200/70">
                  <label class="block text-[10px] text-slate-500 font-semibold uppercase">BB (kg)</label>
                  <input type="text" name="weight" value="{{ old('weight', $activeQueue['soap']['objective']['weight'] ?? '') }}" placeholder="56" class="w-full text-xs font-bold text-slate-900 bg-transparent border-0 outline-none p-0 mt-0.5">
                </div>

                <div class="bg-slate-50 p-2.5 rounded-xl border border-slate-200/70">
                  <label class="block text-[10px] text-slate-500 font-semibold uppercase">TB (cm)</label>
                  <input type="text" name="height" value="{{ old('height', $activeQueue['soap']['objective']['height'] ?? '') }}" placeholder="162" class="w-full text-xs font-bold text-slate-900 bg-transparent border-0 outline-none p-0 mt-0.5">
                </div>

              </div>

              <!-- Physical Examination Notes -->
              <div>
                <label for="physical_exam" class="block text-xs font-semibold text-slate-700 mb-1">
                  Hasil Pemeriksaan Fisik &amp; Status Lokalis
                </label>

                <textarea
                  id="physical_exam"
                  name="physical_exam"
                  rows="2"
                  placeholder="Kesadaran, kepala/leher, thoraks, abdomen, ekstremitas, pemeriksaan neurologis..."
                  class="w-full text-xs p-3 rounded-xl border border-slate-200 focus:border-[#012D68] focus:ring-2 focus:ring-blue-100 outline-none transition-all"
                >{{ old('physical_exam', $activeQueue['soap']['objective']['physical_exam'] ?? '') }}</textarea>
              </div>

            </div>

            <!-- SECTION A: ASESMEN / DIAGNOSIS -->
            <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-xs">

              <div class="flex items-center gap-2 mb-3">
                <span class="w-6 h-6 rounded-lg bg-[#012D68] text-white flex items-center justify-center font-bold text-xs">A</span>
                <h3 class="text-sm font-bold text-slate-900 uppercase">
                  Asesmen (Diagnosis Kerja / ICD-10)
                </h3>
              </div>

              <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 mb-3">

                <div class="relative">
                  <label for="primary_diagnosis" class="block text-xs font-semibold text-slate-700 mb-1 flex items-center justify-between">
                    <span>Diagnosis Utama (ICD-10) <span class="text-rose-500">*</span></span>
                    <span class="text-[10px] font-medium text-[#0891B2]">Terhubung API ICD-10</span>
                  </label>

                  <input
                    type="text"
                    id="primary_diagnosis"
                    name="primary_diagnosis"
                    autocomplete="off"
                    required
                    data-icd10-url="{{ route('api.v1.icd10.search') }}"
                    value="{{ old('primary_diagnosis', $activeQueue['soap']['assessment']['primary_diagnosis'] ?? '') }}"
                    placeholder="Ketik penyakit/kode (mis: migraine, hipertensi, G43)..."
                    class="w-full text-xs p-3 rounded-xl border border-slate-200 focus:border-[#012D68] focus:ring-2 focus:ring-blue-100 outline-none transition-all"
                  >
                  <div id="icd10-results" class="hidden absolute z-30 left-0 right-0 mt-1.5 bg-white/95 backdrop-blur-md border border-slate-200 rounded-xl shadow-lg max-h-56 overflow-y-auto divide-y divide-slate-100"></div>
                </div>

                <div>
                  <label for="secondary_diagnosis" class="block text-xs font-semibold text-slate-700 mb-1">
                    Diagnosis Sekunder / Banding
                  </label>

                  <input
                    type="text"
                    id="secondary_diagnosis"
                    name="secondary_diagnosis"
                    value="{{ old('secondary_diagnosis', $activeQueue['soap']['assessment']['secondary_diagnosis'] ?? '') }}"
                    placeholder="Diagnosis pembanding (opsional)"
                    class="w-full text-xs p-3 rounded-xl border border-slate-200 focus:border-[#012D68] focus:ring-2 focus:ring-blue-100 outline-none transition-all"
                  >
                </div>

              </div>

              <div>
                <label for="clinical_notes" class="block text-xs font-semibold text-slate-700 mb-1">
                  Catatan Klinis Dokter
                </label>

                <input
                  type="text"
                  id="clinical_notes"
                  name="clinical_notes"
                  value="{{ old('clinical_notes', $activeQueue['soap']['assessment']['clinical_notes'] ?? '') }}"
                  placeholder="Catatan perkembangan atau observasi tambahan"
                  class="w-full text-xs p-3 rounded-xl border border-slate-200 focus:border-[#012D68] focus:ring-2 focus:ring-blue-100 outline-none transition-all"
                >
              </div>

            </div>

            <!-- ============================================================ -->
            <!-- SECTION P: PLAN (RENCANA TERAPI & RESEP) -->
            <!-- ============================================================ -->
            <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-xs">

              <div class="flex items-center gap-2 mb-3">
                <span class="w-6 h-6 rounded-lg bg-[#012D68] text-white flex items-center justify-center font-bold text-xs">P</span>

                <h3 class="text-sm font-bold text-slate-900 uppercase">
                  Plan (Rencana Terapi, Resep &amp; Tindakan)
                </h3>
              </div>

              <!-- KEPUTUSAN LAYANAN & ESTIMASI BIAYA DOKTER -->
              <div class="mb-4 p-3.5 bg-blue-50/70 border border-blue-200/90 rounded-xl">
                <label class="block text-xs font-bold text-slate-800 mb-2">
                  KEPUTUSAN MEDIS DOKTER (PENENTU LAYANAN &amp; BIAYA):
                </label>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
                  <label class="flex items-start gap-2.5 p-2.5 rounded-lg border-2 cursor-pointer transition-all bg-white border-[#012D68] shadow-xs" id="lbl-dec-meds">
                    <input type="radio" name="service_decision" value="with_medicine" id="dec-with-meds" checked class="mt-1 text-[#012D68] focus:ring-0">
                    <div>
                      <b class="text-xs text-slate-900 block">Butuh Resep Obat Farmasi</b>
                      <small class="text-[11px] text-slate-500 block leading-tight">Dokter meresepkan obat. Biaya = Jasa Konsultasi + Total Harga Obat. Resep diteruskan ke Apoteker.</small>
                    </div>
                  </label>
                  <label class="flex items-start gap-2.5 p-2.5 rounded-lg border cursor-pointer transition-all bg-white/70 border-slate-200 hover:border-slate-300" id="lbl-dec-consult">
                    <input type="radio" name="service_decision" value="consultation_only" id="dec-consult-only" class="mt-1 text-[#012D68] focus:ring-0">
                    <div>
                      <b class="text-xs text-slate-900 block">Hanya Konsultasi / Edukasi</b>
                      <small class="text-[11px] text-slate-500 block leading-tight">Pasien hanya butuh konsultasi/terapi non-obat. Biaya = Hanya Jasa Dokter. Tidak dikirim ke Apoteker.</small>
                    </div>
                  </label>
                </div>
                
                <!-- Ringkasan Penetapan Biaya oleh Dokter -->
                <div class="mt-3 pt-2.5 border-t border-blue-100 flex flex-wrap items-center justify-between text-xs gap-3">
                  <div class="flex flex-wrap items-center gap-2 text-slate-600">
                    <label for="doctor-consultation-fee" class="font-semibold text-slate-700">Harga Pemeriksaan (Rp):</label>
                    <input
                      type="number"
                      name="consultation_fee"
                      id="doctor-consultation-fee"
                      min="0"
                      step="1000"
                      value="{{ old('consultation_fee', (int) ($activeQueue['soap']['plan']['consultation_fee'] ?? $doctor['price_num'] ?? 180000)) }}"
                      class="w-32 px-2.5 py-1.5 rounded-lg border border-blue-200 bg-white text-xs font-bold text-slate-900 focus:border-[#012D68] focus:ring-2 focus:ring-blue-100 outline-none"
                    >
                    <span id="doc-calc-med-plus" class="inline"> + Biaya Obat: <b id="doc-calc-med-cost" class="text-emerald-700">Rp 0</b></span>
                  </div>
                  <div class="text-right">
                    <span class="text-slate-500 text-[11px]">Total Tagihan Ditetapkan:</span>
                    <b id="doc-calc-total-cost" class="text-sm font-extrabold text-[#012D68]">Rp {{ number_format((float) ($activeQueue['soap']['plan']['consultation_fee'] ?? $doctor['price_num'] ?? 180000), 0, ',', '.') }}</b>
                  </div>
                </div>
              </div>

              <div id="doctor-meds-section">
                <!-- Pencarian Obat -->
                <div class="mb-4">

                  <label for="search_obat" class="block text-xs font-semibold text-slate-700 mb-1">
                    Cari Obat dari Database Klinik
                  </label>

                  <div class="relative">
                    <input
                      type="text"
                      id="search_obat"
                      autocomplete="off"
                      placeholder="Ketik nama obat, kode obat, atau kategori (misal: Paracetamol, Amoxicillin)..."
                      data-search-url="{{ route('doctor.obat.search') }}"
                      class="w-full text-xs p-3 pr-10 rounded-xl border border-slate-200 focus:border-[#012D68] focus:ring-2 focus:ring-blue-100 outline-none transition-all"
                    >
                    <div class="absolute right-3 top-3 text-slate-400 pointer-events-none">
                      <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    </div>
                  </div>

                  <p class="text-[11px] text-slate-400 mt-1">
                    Ketik minimal 2 karakter untuk mencari obat dari database klinik.
                  </p>

                  <!-- Hasil Pencarian -->
                  <div
                    id="hasil-pencarian-obat"
                    class="mt-2 space-y-2 max-h-60 overflow-y-auto"
                    aria-live="polite"
                  ></div>

                </div>

                <!-- Daftar Resep Obat Terpilih -->
                <div class="mb-4">
                  <div class="flex items-center justify-between mb-2">
                    <label class="block text-xs font-bold text-slate-800">
                      Daftar Resep Obat Pasien (Tersinkron ke Apoteker)
                    </label>
                    <span id="selected-meds-count" class="text-[11px] font-semibold text-slate-500">0 obat dipilih</span>
                  </div>

                  <!-- Hidden Input for structured JSON submitted to server -->
                  <input type="hidden" name="medications_json" id="medications_json" value="">

                  <!-- Selected Medications Container -->
                  <div id="prescribed-medications-list" class="space-y-2.5">
                    <!-- Rendered dynamically by JavaScript -->
                  </div>

                  <!-- Empty State -->
                  <div id="empty-meds-alert" class="p-3.5 rounded-xl border border-dashed border-slate-200 bg-slate-50/70 text-center text-xs text-slate-500">
                    Belum ada obat yang dipilih dari database. Cari obat di atas dan klik <b>"+ Tambah ke Resep"</b>.
                  </div>
                </div>
              </div>

              <!-- Resep Obat / Terapi Farmakologi -->
              <div class="mb-3">

                <label for="therapy_plan" class="block text-xs font-semibold text-slate-700 mb-1 flex items-center justify-between">
                  <span>Ringkasan / Catatan Terapi Farmakologi</span>
                  <span class="text-[10px] text-slate-400 font-normal">Tersinkron otomatis</span>
                </label>

                @php
                  $medLines = [];

                  if (!empty($activeQueue['soap']['plan']['medications'])) {
                    foreach ($activeQueue['soap']['plan']['medications'] as $m) {
                      $medLines[] = ($m['name'] ?? 'Obat').' — '.($m['quantity'] ?? 10).' '.($m['satuan'] ?? 'item').' · ('.($m['frequency'] ?? '3x1').')';
                    }
                  }

                  $medText = implode("\n", $medLines);
                @endphp

                <textarea
                  id="therapy_plan"
                  name="therapy_plan"
                  rows="3"
                  placeholder="Obat yang dipilih akan muncul di sini beserta aturan pakainya."
                  class="w-full text-xs p-3 rounded-xl border border-slate-200 focus:border-[#012D68] focus:ring-2 focus:ring-blue-100 outline-none transition-all font-mono"
                >{{ old('therapy_plan', $medText ?? '') }}</textarea>

                <p class="text-[11px] text-slate-400 mt-1">
                  Resep akan langsung diteruskan ke Apoteker dengan status <b>Perlu Diproses</b> setelah disimpan.
                </p>

              </div>

              <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">

                <div>
                  <label for="return_date" class="block text-xs font-semibold text-slate-700 mb-1">
                    Rencana Tanggal Kontrol Ulang
                  </label>

                  <input
                    type="text"
                    id="return_date"
                    name="return_date"
                    value="{{ old('return_date', $activeQueue['soap']['plan']['return_date'] ?? '') }}"
                    placeholder="Contoh: 18 Nov 2026 atau 14 hari ke depan"
                    class="w-full text-xs p-3 rounded-xl border border-slate-200 focus:border-[#012D68] focus:ring-2 focus:ring-blue-100 outline-none transition-all"
                  >
                </div>

                <div class="flex items-end">
                  <div class="text-[11px] text-slate-500 bg-slate-50 p-2.5 rounded-xl border border-slate-200 w-full flex items-center gap-2">
                    <svg class="w-4 h-4 text-[#012D68] shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <span>Setelah disimpan, status antrean pasien otomatis menjadi <b>Selesai</b>.</span>
                  </div>
                </div>

              </div>
            </div>

            <!-- Submit CTA -->
            <div class="flex items-center justify-end gap-3 pt-2">

              <button type="submit" class="px-6 py-3 rounded-xl bg-[#012D68] hover:bg-[#083E88] text-white font-bold text-xs shadow-md transition-all flex items-center gap-2 cursor-pointer">

                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                </svg>

                <span>✓ ACC Pemeriksaan &amp; Simpan Rekam Medis</span>

              </button>

            </div>

          </form>
          @endif
        </div>

        <!-- ============================================================ -->
        <!-- TAB 2: LIHAT DATA PASIEN -->
        <!-- ============================================================ -->
        <div id="tab-content-patient-data" class="tab-pane hidden space-y-5">

          <div class="bg-white rounded-2xl border border-slate-200/80 p-6 shadow-xs">

            <div class="flex items-center justify-between mb-4 pb-3 border-b border-slate-100">

              <h3 class="text-sm font-bold text-slate-900 uppercase">
                Data Demografis &amp; Profil Pasien
              </h3>

              <span class="text-xs bg-blue-50 text-[#012D68] font-bold px-2.5 py-1 rounded-full border border-blue-200">
                Terverifikasi
              </span>

            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-xs">

              <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200/70">
                <small class="text-slate-400 font-semibold block uppercase text-[10px]">Nama Lengkap</small>
                <b class="text-slate-900 text-sm mt-0.5 block">{{ $activeQueue['patient']['name'] }}</b>
              </div>

              <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200/70">
                <small class="text-slate-400 font-semibold block uppercase text-[10px]">Nomor Rekam Medis (MRN)</small>
                <b class="text-slate-900 text-sm mt-0.5 block">{{ $activeQueue['patient']['mrn'] }}</b>
              </div>

              <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200/70">
                <small class="text-slate-400 font-semibold block uppercase text-[10px]">Nomor Induk Kependudukan (NIK)</small>
                <b class="text-slate-900 text-sm mt-0.5 block">{{ $activeQueue['patient']['nik'] }}</b>
              </div>

              <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200/70">
                <small class="text-slate-400 font-semibold block uppercase text-[10px]">Tanggal Lahir &amp; Usia</small>
                <b class="text-slate-900 text-sm mt-0.5 block">{{ $activeQueue['patient']['dob'] }} ({{ $activeQueue['patient']['age'] }})</b>
              </div>

              <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200/70">
                <small class="text-slate-400 font-semibold block uppercase text-[10px]">Jenis Kelamin &amp; Golongan Darah</small>
                <b class="text-slate-900 text-sm mt-0.5 block">
                  {{ $activeQueue['patient']['gender'] }} · Gol. Darah {{ $activeQueue['patient']['blood_type'] }}
                </b>
              </div>

              <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200/70">
                <small class="text-slate-400 font-semibold block uppercase text-[10px]">No. WhatsApp / Telepon</small>
                <b class="text-slate-900 text-sm mt-0.5 block">{{ $activeQueue['patient']['phone'] }}</b>
              </div>

              <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200/70 md:col-span-2">
                <small class="text-slate-400 font-semibold block uppercase text-[10px]">Alamat Domisili</small>
                <b class="text-slate-900 text-sm mt-0.5 block">{{ $activeQueue['patient']['address'] }}</b>
              </div>

            </div>

            <!-- Health Flags -->
            <div class="mt-5 pt-4 border-t border-slate-100 grid grid-cols-1 md:grid-cols-2 gap-4">

              <div class="p-4 rounded-xl bg-rose-50/70 border border-rose-200">

                <span class="text-xs font-bold text-rose-800 flex items-center gap-1.5 mb-1.5">
                  <svg class="w-4 h-4 text-rose-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                  </svg>
                  Riwayat Alergi Pasien
                </span>

                @if(!empty($activeQueue['patient']['allergies']))
                  <ul class="list-disc list-inside text-xs text-rose-900 space-y-0.5 font-medium">
                    @foreach($activeQueue['patient']['allergies'] as $allergy)
                      <li>{{ $allergy }}</li>
                    @endforeach
                  </ul>
                @else
                  <p class="text-xs text-slate-500">Tidak ada riwayat alergi yang dilaporkan.</p>
                @endif

              </div>

              <div class="p-4 rounded-xl bg-slate-50 border border-slate-200">

                <span class="text-xs font-bold text-slate-800 flex items-center gap-1.5 mb-1.5">
                  <svg class="w-4 h-4 text-slate-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                  </svg>
                  Riwayat Penyakit Terdahulu &amp; Obat Rutin
                </span>

                @if(!empty($activeQueue['patient']['past_illnesses']))
                  <ul class="list-disc list-inside text-xs text-slate-700 space-y-0.5">
                    @foreach($activeQueue['patient']['past_illnesses'] as $illness)
                      <li>{{ $illness }}</li>
                    @endforeach
                  </ul>
                @else
                  <p class="text-xs text-slate-500">Tidak ada data penyakit terdahulu.</p>
                @endif

              </div>

            </div>

          </div>
        </div>

        <!-- ============================================================ -->
        <!-- TAB 3: LIHAT RIWAYAT MEDIS -->
        <!-- ============================================================ -->
        <div id="tab-content-medical-history" class="tab-pane hidden space-y-4">

          <div class="bg-white rounded-2xl border border-slate-200/80 p-6 shadow-xs">

            <div class="flex items-center justify-between mb-4 pb-3 border-b border-slate-100">

              <div>
                <h3 class="text-sm font-bold text-slate-900 uppercase">
                  Riwayat Kunjungan &amp; Rekam Medis Masa Lalu
                </h3>

                <p class="text-xs text-slate-500 mt-0.5">
                  Daftar pemeriksaan klinis pasien {{ $activeQueue['patient']['name'] }} sebelumnya
                </p>
              </div>

            </div>

            @if(!empty($activeQueue['history']) && count($activeQueue['history']) > 0)

              <div class="relative border-l-2 border-blue-200 pl-4 space-y-6 ml-2 my-2">

                @foreach($activeQueue['history'] as $item)

                  <div class="relative">

                    <!-- Timeline Node Dot -->
                    <span class="absolute -left-[23px] top-1 w-3.5 h-3.5 rounded-full bg-[#012D68] border-2 border-white"></span>

                    <div class="bg-slate-50 border border-slate-200 rounded-xl p-4 shadow-2xs">

                      <div class="flex items-center justify-between mb-1.5 flex-wrap gap-2">

                        <span class="text-xs font-bold text-[#012D68]">
                          {{ $item['date'] }}
                        </span>

                        <span class="text-[11px] text-slate-500 font-medium">
                          Pemeriksa: <b>{{ $item['doctor'] }}</b>
                        </span>

                      </div>

                      <div class="text-xs text-slate-800 font-semibold mb-1">
                        Diagnosis:
                        <span class="text-slate-900 font-bold">{{ $item['diagnosis'] }}</span>
                      </div>

                      <div class="text-xs text-slate-600 bg-white p-2.5 rounded-lg border border-slate-200/80 mt-2">
                        <span class="font-medium text-slate-700 block text-[11px]">
                          Terapi &amp; Pengobatan Diberikan:
                        </span>
                        {{ $item['therapy'] }}
                      </div>

                    </div>
                  </div>

                @endforeach

              </div>

            @else

              <div class="text-center py-10 bg-slate-50 rounded-xl border border-dashed border-slate-200">

                <svg class="w-10 h-10 text-slate-300 mx-auto mb-2" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>

                <b class="text-xs text-slate-700 block">
                  Belum Ada Riwayat Kunjungan Sebelumnya
                </b>

                <p class="text-[11px] text-slate-400 mt-0.5">
                  Ini adalah sesi konsultasi pertama pasien di Klinik Maristella.
                </p>

              </div>

            @endif

          </div>
        </div>

      </section>
    </div>
        </div> <!-- /#doc-section-exam -->

        <!-- ============================================================ -->
        <!-- MENU 2: RIWAYAT PASIEN SAYA                                  -->
        <!-- ============================================================ -->
        <div id="doc-section-patients" class="{{ $activeDocMenu === 'patients' ? '' : 'hidden' }} space-y-5">
          <div class="bg-white/90 backdrop-blur-md rounded-2xl p-5 border border-slate-200/80 shadow-xs flex flex-wrap items-center justify-between gap-4">
            <div>
              <h2 class="text-lg font-bold text-slate-900">Riwayat Pasien Saya</h2>
              <p class="text-xs text-slate-500 mt-0.5">Daftar pasien yang pernah ditangani oleh {{ $doctor['name'] }} beserta ringkasan diagnosis terakhir.</p>
            </div>
            <div class="relative w-full sm:w-72">
              <input type="text" id="doc-patient-search" oninput="filterDoctorPatients()" placeholder="Cari nama pasien atau diagnosis..." class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3.5 py-2 text-xs text-slate-800 focus:border-[#012D68] focus:bg-white focus:outline-none">
            </div>
          </div>

          <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden">
            @if(!empty($doctorPatients) && count($doctorPatients) > 0)
              <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                  <thead>
                    <tr class="bg-slate-50 border-b border-slate-200 text-[11px] font-bold uppercase tracking-wider text-slate-500">
                      <th class="py-3 px-4">Pasien</th>
                      <th class="py-3 px-4">Kunjungan</th>
                      <th class="py-3 px-4">Terakhir Diperiksa</th>
                      <th class="py-3 px-4">Diagnosis Terakhir</th>
                      <th class="py-3 px-4">Terapi / Obat</th>
                    </tr>
                  </thead>
                  <tbody class="divide-y divide-slate-100 text-xs">
                    @foreach($doctorPatients as $pat)
                      <tr class="doc-patient-row hover:bg-blue-50/40 transition-colors" data-search="{{ strtolower(($pat['name'] ?? '') . ' ' . ($pat['last_diagnosis'] ?? '') . ' ' . ($pat['mrn'] ?? '') . ' ' . ($pat['phone'] ?? '')) }}">
                        <td class="py-3 px-4">
                          <div class="font-bold text-slate-900">{{ $pat['name'] ?? '-' }}</div>
                          <div class="text-[11px] text-slate-400">{{ $pat['mrn'] ?? '-' }} · {{ $pat['phone'] ?? '-' }}</div>
                        </td>
                        <td class="py-3 px-4">
                          <span class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-blue-50 text-[#012D68] font-bold text-[11px]">{{ $pat['visit_count'] ?? 0 }}x</span>
                        </td>
                        <td class="py-3 px-4 text-slate-600 font-medium">{{ $pat['last_visit'] ?? '-' }}</td>
                        <td class="py-3 px-4 font-semibold text-slate-800">{{ $pat['last_diagnosis'] ?? '-' }}</td>
                        <td class="py-3 px-4 text-slate-600 max-w-xs truncate" title="{{ $pat['last_therapy'] ?? '-' }}">{{ $pat['last_therapy'] ?? '-' }}</td>
                      </tr>
                    @endforeach
                  </tbody>
                </table>
              </div>
            @else
              <div class="p-10 text-center text-xs text-slate-500">Belum ada pasien yang selesai diperiksa oleh Anda.</div>
            @endif
          </div>
        </div>

        <!-- ============================================================ -->
        <!-- MENU 3: JADWAL & KALENDER DOKTER (TERINTEGRASI ANTREAN)      -->
        <!-- ============================================================ -->
        <div id="doc-section-schedule" class="{{ $activeDocMenu === 'schedule' ? '' : 'hidden' }} space-y-5">
          <!-- Header & Jadwal Mingguan Compact -->
          <div class="bg-white/95 backdrop-blur-md rounded-2xl p-5 border border-slate-200/80 shadow-xs space-y-4">
            <div class="flex flex-wrap items-center justify-between gap-3">
              <div>
                <h2 class="text-lg font-bold text-slate-900">Kalender Jadwal Praktik &amp; Antrean</h2>
                <p class="text-xs text-slate-500 mt-0.5">Pantau jadwal pasien yang sudah booking sebelumnya serta antrean hari ini secara bersamaan dalam satu kalender.</p>
              </div>
              <div class="flex items-center gap-2">
                <button type="button" onclick="selectDoctorCalendarToday()" class="px-3 py-1.5 rounded-xl bg-[#012D68] hover:bg-[#083E88] text-white text-xs font-semibold transition-colors cursor-pointer">
                  Fokus Hari Ini
                </button>
                <button type="button" onclick="switchDoctorMenu('leave')" class="px-3 py-1.5 rounded-xl bg-amber-50 hover:bg-amber-100 border border-amber-200 text-amber-800 text-xs font-semibold transition-colors cursor-pointer">
                  Atur Izin Praktik
                </button>
              </div>
            </div>

            <!-- Jadwal Mingguan Real Day Names -->
            @if(!empty($doctorSchedules) && count($doctorSchedules) > 0)
              <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-2.5 pt-2 border-t border-slate-100">
                @foreach($doctorSchedules as $sch)
                  <div class="p-2.5 rounded-xl bg-slate-50/90 border border-slate-200/80">
                    <div class="flex items-center justify-between gap-1">
                      <span class="text-xs font-bold text-slate-900 capitalize">{{ $sch->hari ?? 'Harian' }}</span>
                      <span class="text-[10px] font-bold px-1.5 py-0.5 rounded bg-blue-50 text-[#012D68]">Kuota {{ $sch->kuota ?? 10 }}</span>
                    </div>
                    <div class="text-[11px] font-semibold text-slate-600 mt-1">{{ substr((string) ($sch->jam_mulai ?? '08:00'), 0, 5) }} - {{ substr((string) ($sch->jam_selesai ?? '17:00'), 0, 5) }}</div>
                  </div>
                @endforeach
              </div>
            @endif
          </div>

          <!-- Split Calendar (Left) & Day Agenda + Queue (Right) -->
          <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-start">
            <!-- Monthly Interactive Calendar -->
            <div class="lg:col-span-7 bg-white rounded-2xl border border-slate-200/80 p-5 shadow-xs">
              <div class="flex items-center justify-between gap-3 mb-4">
                <div>
                  <h3 id="doc-cal-month-label" class="text-base font-bold text-slate-900">Desember 2026</h3>
                  <p class="text-[11px] text-slate-500">Klik tanggal untuk melihat daftar booking &amp; antrean</p>
                </div>
                <div class="flex items-center gap-1.5">
                  <button type="button" onclick="changeDoctorCalendarMonth(-1)" class="w-8 h-8 rounded-lg border border-slate-200 bg-white hover:bg-slate-50 flex items-center justify-center text-slate-600 cursor-pointer" aria-label="Bulan sebelumnya">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
                  </button>
                  <button type="button" onclick="selectDoctorCalendarToday()" class="px-2.5 h-8 rounded-lg border border-slate-200 bg-slate-50 hover:bg-slate-100 text-[11px] font-semibold text-slate-700 cursor-pointer">
                    Hari Ini
                  </button>
                  <button type="button" onclick="changeDoctorCalendarMonth(1)" class="w-8 h-8 rounded-lg border border-slate-200 bg-white hover:bg-slate-50 flex items-center justify-center text-slate-600 cursor-pointer" aria-label="Bulan berikutnya">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                  </button>
                </div>
              </div>

              <div class="grid grid-cols-7 gap-1.5 text-center text-[11px] font-bold text-slate-400 uppercase tracking-wider mb-2">
                <div>Sen</div><div>Sel</div><div>Rab</div><div>Kam</div><div>Jum</div><div>Sab</div><div>Min</div>
              </div>

              <div id="doc-cal-grid" class="grid grid-cols-7 gap-1.5"></div>

              <!-- Legend -->
              <div class="flex flex-wrap items-center gap-4 mt-4 pt-3 border-t border-slate-100 text-[11px] text-slate-500">
                <span class="inline-flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-full bg-[#012D68]"></span> Hari Ini / Terpilih</span>
                <span class="inline-flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-full bg-emerald-500"></span> Ada Pasien Booking</span>
                <span class="inline-flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-full bg-amber-500"></span> Sedang Izin (Diblokir)</span>
              </div>
            </div>

            <!-- Selected Date Detail: Antrean & Booking Terjadwal -->
            <div class="lg:col-span-5 bg-white rounded-2xl border border-slate-200/80 p-5 shadow-xs space-y-4">
              <div class="flex items-center justify-between gap-2 pb-3 border-b border-slate-100">
                <div>
                  <span id="doc-cal-selected-badge" class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold bg-blue-50 text-[#012D68] uppercase">Hari Ini</span>
                  <h3 id="doc-cal-selected-title" class="text-sm font-bold text-slate-900 mt-1">Agenda Tanggal Terpilih</h3>
                </div>
                <span id="doc-cal-selected-count" class="text-xs font-bold px-2.5 py-1 rounded-full bg-slate-100 text-slate-700">0 Pasien</span>
              </div>

              <div id="doc-cal-leave-alert" class="hidden p-3 rounded-xl bg-amber-50 border border-amber-200 text-xs text-amber-900"></div>

              <div id="doc-cal-agenda-list" class="space-y-3 max-h-[460px] overflow-y-auto pr-1"></div>
            </div>
          </div>
        </div>

        <!-- ============================================================ -->
        <!-- MENU 4: IZIN PRAKTIK (SECTION TERPISAH)                      -->
        <!-- ============================================================ -->
        <div id="doc-section-leave" class="{{ $activeDocMenu === 'leave' ? '' : 'hidden' }} space-y-6">
          <div class="bg-white/95 backdrop-blur-md rounded-2xl p-5 border border-slate-200/80 shadow-xs flex flex-wrap items-center justify-between gap-3">
            <div>
              <h2 class="text-lg font-bold text-slate-900">Pengajuan Izin Praktik</h2>
              <p class="text-xs text-slate-500 mt-0.5">Tanggal izin yang Anda ajukan akan otomatis menandai kalender dan memblokir pemesanan pasien pada portal pasien.</p>
            </div>
            <button type="button" onclick="switchDoctorMenu('schedule')" class="px-3.5 py-2 rounded-xl border border-slate-200 bg-slate-50 hover:bg-slate-100 text-xs font-semibold text-slate-700 cursor-pointer">
              Lihat di Kalender Jadwal
            </button>
          </div>

          <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
            <div class="lg:col-span-5 bg-white rounded-2xl border border-slate-200/80 p-5 shadow-xs space-y-4">
              <h3 class="text-sm font-bold text-slate-900">Ajukan Tanggal Izin Baru</h3>
              <form action="{{ route('doctor.leaves.store') }}" method="POST" class="space-y-3.5">
                @csrf
                <div>
                  <label for="leave_date" class="block text-xs font-semibold text-slate-700 mb-1">Tanggal Izin</label>
                  <input type="date" id="leave_date" name="leave_date" min="{{ now()->toDateString() }}" required class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3.5 py-2.5 text-xs text-slate-800 focus:border-[#012D68] focus:bg-white focus:outline-none">
                </div>
                <div>
                  <label for="leave_reason" class="block text-xs font-semibold text-slate-700 mb-1">Alasan Izin (Opsional)</label>
                  <input type="text" id="leave_reason" name="reason" maxlength="255" placeholder="Contoh: Seminar medis / Cuti keluarga" class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3.5 py-2.5 text-xs text-slate-800 focus:border-[#012D68] focus:bg-white focus:outline-none">
                </div>
                <button type="submit" class="w-full py-2.5 px-4 rounded-xl bg-[#012D68] hover:bg-[#083E88] text-white text-xs font-bold transition-colors cursor-pointer">
                  Simpan Izin &amp; Blokir Jadwal
                </button>
              </form>
            </div>

            <div class="lg:col-span-7 bg-white rounded-2xl border border-slate-200/80 p-5 shadow-xs space-y-4">
              <div class="flex items-center justify-between">
                <h3 class="text-sm font-bold text-slate-900">Daftar Tanggal Izin Aktif</h3>
                <span class="text-xs font-bold px-2.5 py-0.5 rounded-full bg-amber-50 text-amber-800">{{ count($doctorLeaves ?? []) }} Aktif</span>
              </div>

              @if(!empty($doctorLeaves) && count($doctorLeaves) > 0)
                <div class="space-y-2.5">
                  @foreach($doctorLeaves as $leave)
                    <div class="flex items-center justify-between gap-3 p-3.5 rounded-xl bg-amber-50/70 border border-amber-200/80">
                      <div>
                        <div class="text-xs font-bold text-amber-950">{{ \Carbon\Carbon::parse($leave->leave_date)->isoFormat('dddd, D MMMM Y') }}</div>
                        <div class="text-[11px] text-amber-700 mt-0.5">{{ $leave->reason ?: 'Tidak praktik (pemesanan pasien diblokir)' }}</div>
                      </div>
                      <form action="{{ route('doctor.leaves.destroy', $leave->id) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="px-3 py-1.5 rounded-lg bg-white border border-rose-200 text-rose-600 hover:bg-rose-50 text-xs font-semibold cursor-pointer transition-colors">Batalkan</button>
                      </form>
                    </div>
                  @endforeach
                </div>
              @else
                <div class="p-8 text-center rounded-xl border border-dashed border-slate-200 bg-slate-50/60 text-xs text-slate-500">
                  Belum ada tanggal izin yang terdaftar. Semua hari praktik Anda tersedia untuk pemesanan pasien.
                </div>
              @endif
            </div>
          </div>
        </div>

        <!-- ============================================================ -->
        <!-- MENU 5: REKAP STATISTIK MEDIS (CLINIQ DRIBBBLE STYLE)        -->
        <!-- ============================================================ -->
        <div id="doc-section-stats" class="{{ $activeDocMenu === 'stats' ? '' : 'hidden' }} space-y-5">
          @php
            $statTotalApt = (int) ($medicalStats['total_appointments'] ?? 0);
            $statCompleted = (int) ($medicalStats['completed_total'] ?? 0);
            $statRate = (float) ($medicalStats['completion_rate'] ?? 0);
            $statWithMed = (int) ($medicalStats['with_medicine'] ?? 0);
            $statConsult = (int) ($medicalStats['consultation_only'] ?? 0);
            $statFee = (int) ($medicalStats['total_fee'] ?? 0);
            $statTarget = max(1, (int) ($medicalStats['monthly_target_fee'] ?? 5000000));
            $feeProgress = min(100, (int) round(($statFee / $statTarget) * 100));
            $trendItems = collect($medicalStats['daily_trend'] ?? []);
            $maxTrend = max(1, (int) ($trendItems->max('count') ?? 1));
            $svgPoints = $trendItems->values()->map(function ($item, $idx) use ($trendItems, $maxTrend) {
                $countPts = max(1, $trendItems->count() - 1);
                $x = round(10 + ($idx / $countPts) * 260, 1);
                $y = round(78 - (($item['count'] / $maxTrend) * 58), 1);
                return $x . ',' . $y;
            })->implode(' ');
            $weeklyBars = collect($medicalStats['weekly_bars'] ?? []);
            $maxBar = max(1, (int) ($weeklyBars->max('count') ?? 1));
          @endphp

          <!-- Top 4 KPI Cards (CliniQ Style) -->
          <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="bg-white rounded-2xl p-4 border border-slate-200/80 shadow-xs">
              <div class="flex items-center gap-2 text-xs font-medium text-slate-500">
                <span class="w-6 h-6 rounded-lg bg-slate-100 flex items-center justify-center text-slate-600">
                  <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                </span>
                Total Kunjungan
              </div>
              <div class="flex items-end justify-between mt-3">
                <span class="text-2xl font-extrabold text-slate-900">{{ $statTotalApt }}</span>
                <span class="px-2 py-0.5 rounded-full text-[10.5px] font-bold bg-[#012D68] text-white">Aktif</span>
              </div>
            </div>

            <div class="bg-white rounded-2xl p-4 border border-slate-200/80 shadow-xs">
              <div class="flex items-center gap-2 text-xs font-medium text-slate-500">
                <span class="w-6 h-6 rounded-lg bg-emerald-50 flex items-center justify-center text-emerald-600">
                  <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                </span>
                Tingkat Penyelesaian
              </div>
              <div class="flex items-end justify-between mt-3">
                <span class="text-2xl font-extrabold text-slate-900">{{ number_format($statRate, 1) }}%</span>
                <span class="px-2 py-0.5 rounded-full text-[10.5px] font-bold bg-emerald-50 text-emerald-700">{{ $statCompleted }} Selesai</span>
              </div>
            </div>

            <div class="bg-white rounded-2xl p-4 border border-slate-200/80 shadow-xs">
              <div class="flex items-center gap-2 text-xs font-medium text-slate-500">
                <span class="w-6 h-6 rounded-lg bg-cyan-50 flex items-center justify-center text-cyan-700">
                  <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"/></svg>
                </span>
                Dengan Resep Obat
              </div>
              <div class="flex items-end justify-between mt-3">
                <span class="text-2xl font-extrabold text-slate-900">{{ $statWithMed }}</span>
                <span class="px-2 py-0.5 rounded-full text-[10.5px] font-bold bg-slate-100 text-slate-600">{{ $statConsult }} Konsultasi</span>
              </div>
            </div>

            <div class="bg-white rounded-2xl p-4 border border-slate-200/80 shadow-xs">
              <div class="flex items-center gap-2 text-xs font-medium text-slate-500">
                <span class="w-6 h-6 rounded-lg bg-blue-50 flex items-center justify-center text-[#012D68]">
                  <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </span>
                Total Jasa Konsultasi
              </div>
              <div class="flex items-end justify-between mt-3">
                <span class="text-xl font-extrabold text-slate-900">Rp {{ number_format($statFee, 0, ',', '.') }}</span>
                <span class="px-2 py-0.5 rounded-full text-[10.5px] font-bold bg-emerald-50 text-emerald-700">{{ $feeProgress }}%</span>
              </div>
            </div>
          </div>

          <!-- Practice Overview (3-Column CliniQ Bento Card) -->
          <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-xs space-y-4">
            <div class="flex flex-wrap items-center justify-between gap-2">
              <div class="flex items-center gap-2">
                <span class="w-7 h-7 rounded-lg bg-slate-100 flex items-center justify-center text-slate-700">
                  <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                </span>
                <h3 class="text-base font-bold text-slate-900">Ringkasan Praktik</h3>
              </div>
              <span class="text-[11px] font-semibold px-3 py-1 rounded-full bg-slate-100 text-slate-600">{{ now()->locale('id')->translatedFormat('F Y') }}</span>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-4">
              <!-- Card 1: Jasa Konsultasi & Target -->
              <div class="rounded-2xl border border-slate-200/80 bg-slate-50/40 p-4 flex flex-col justify-between space-y-4">
                <div class="flex items-center justify-between text-xs text-slate-500">
                  <span class="font-semibold">Akumulasi Jasa Medis</span>
                  <span>Target Rp {{ number_format($statTarget, 0, ',', '.') }}</span>
                </div>
                <div>
                  <div class="text-2xl font-extrabold text-slate-900">Rp {{ number_format($statFee, 0, ',', '.') }}</div>
                  <div class="text-[11px] text-slate-500 mt-0.5">{{ $feeProgress }}% dari target praktik bulanan</div>
                </div>
                <div>
                  <div class="w-full h-5 rounded-lg bg-slate-200/80 overflow-hidden p-0.5">
                    <div class="h-full rounded-md bg-gradient-to-r from-[#012D68] to-[#0891B2]" style="width: {{ max(6, $feeProgress) }}%"></div>
                  </div>
                  <div class="grid grid-cols-2 gap-2 mt-3 pt-3 border-t border-slate-200/70 text-xs">
                    <div>
                      <div class="font-bold text-slate-900">{{ $statWithMed }} pasien</div>
                      <div class="text-[10.5px] text-slate-500">Dengan Resep Obat</div>
                    </div>
                    <div>
                      <div class="font-bold text-slate-900">{{ $statConsult }} pasien</div>
                      <div class="text-[10.5px] text-slate-500">Konsultasi Saja</div>
                    </div>
                  </div>
                </div>
              </div>

              <!-- Card 2: Tren Konsultasi 7 Hari -->
              <div class="rounded-2xl border border-slate-200/80 bg-slate-50/40 p-4 flex flex-col justify-between space-y-3">
                <div class="flex items-center justify-between text-xs text-slate-500">
                  <span class="font-semibold">Tren Konsultasi (7 Hari)</span>
                  <span class="px-2 py-0.5 rounded-full bg-emerald-50 text-emerald-700 font-bold text-[10.5px]">{{ $trendItems->sum('count') }} Kunjungan</span>
                </div>
                <div class="w-full">
                  <svg viewBox="0 0 280 90" class="w-full h-24 overflow-visible">
                    <line x1="10" y1="78" x2="270" y2="78" stroke="#E2E8F0" stroke-width="1" stroke-dasharray="3 3" />
                    <line x1="10" y1="45" x2="270" y2="45" stroke="#E2E8F0" stroke-width="1" stroke-dasharray="3 3" />
                    @if($svgPoints)
                      <polyline fill="none" stroke="#16A34A" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" points="{{ $svgPoints }}" />
                    @endif
                  </svg>
                  <div class="flex justify-between text-[10px] text-slate-400 px-1">
                    <span>{{ $trendItems->first()['label'] ?? '-' }}</span>
                    <span>{{ $trendItems->last()['label'] ?? 'Hari Ini' }}</span>
                  </div>
                </div>
              </div>

              <!-- Card 3: Okupansi Jadwal Mingguan -->
              <div class="rounded-2xl border border-slate-200/80 bg-slate-50/40 p-4 flex flex-col justify-between space-y-3">
                <div class="flex items-center justify-between text-xs text-slate-500">
                  <span class="font-semibold">Okupansi Jadwal</span>
                  <span>Minggu Ini</span>
                </div>
                <div class="flex items-end justify-between gap-3">
                  <div>
                    <div class="text-3xl font-extrabold text-slate-900">{{ $medicalStats['occupancy_percent'] ?? 0 }}%</div>
                    <div class="text-[11px] text-slate-500 mt-0.5">{{ $medicalStats['weekly_booked_count'] ?? 0 }} dari {{ $medicalStats['weekly_capacity'] ?? 30 }} slot terisi</div>
                  </div>
                  <div class="flex items-end gap-1.5 h-16">
                    @foreach($weeklyBars as $wb)
                      @php
                        $barH = max(18, (int) round(($wb['count'] / $maxBar) * 100));
                      @endphp
                      <div class="flex flex-col items-center gap-1 h-full justify-end">
                        <div class="w-3 rounded-t-md {{ $wb['is_today'] ? 'bg-[#012D68]' : ($wb['count'] > 0 ? 'bg-cyan-500/80' : 'bg-slate-200') }}" style="height: {{ $barH }}%" title="{{ $wb['day'] }}: {{ $wb['count'] }} pasien"></div>
                        <span class="text-[9px] font-semibold {{ $wb['is_today'] ? 'text-[#012D68]' : 'text-slate-400' }}">{{ substr((string) $wb['day'], 0, 2) }}</span>
                      </div>
                    @endforeach
                  </div>
                </div>
                <div class="grid grid-cols-3 gap-2 pt-3 border-t border-slate-200/70 text-[11px]">
                  <div>
                    <div class="font-bold text-slate-900">{{ $stats['waiting'] ?? 0 }}</div>
                    <div class="text-slate-400">Menunggu</div>
                  </div>
                  <div>
                    <div class="font-bold text-slate-900">{{ $stats['completed'] ?? 0 }}</div>
                    <div class="text-slate-400">Selesai Hari Ini</div>
                  </div>
                  <div>
                    <div class="font-bold text-slate-900">{{ count($doctorLeaves ?? []) }}</div>
                    <div class="text-slate-400">Hari Izin</div>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <!-- Your Day / Pemeriksaan Terbaru (CliniQ Style Table) -->
          <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-xs space-y-4">
            <div class="flex flex-wrap items-center justify-between gap-3">
              <div class="flex items-center gap-2">
                <h3 class="text-base font-bold text-slate-900">Riwayat &amp; Agenda Konsultasi</h3>
              </div>
              <div class="flex flex-wrap items-center gap-2">
                <input type="text" id="doc-stats-search" oninput="filterStatsRecords()" placeholder="Cari pasien atau diagnosis..." class="rounded-xl border border-slate-200 bg-slate-50 px-3 py-1.5 text-xs text-slate-800 focus:border-[#012D68] focus:bg-white focus:outline-none">
                <button type="button" onclick="switchDoctorMenu('schedule')" class="px-3 py-1.5 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-xs font-semibold text-slate-700 cursor-pointer">
                  Kalender Penuh &rsaquo;
                </button>
              </div>
            </div>

            @if(!empty($medicalStats['recent_records']) && count($medicalStats['recent_records']) > 0)
              <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                  <thead>
                    <tr class="border-b border-slate-200 text-[11px] font-bold uppercase tracking-wider text-slate-400">
                      <th class="py-2.5 px-3">Pasien</th>
                      <th class="py-2.5 px-3">Diagnosis</th>
                      <th class="py-2.5 px-3">Tanggal</th>
                      <th class="py-2.5 px-3">Jenis Layanan</th>
                      <th class="py-2.5 px-3 text-right">Status</th>
                    </tr>
                  </thead>
                  <tbody class="divide-y divide-slate-100 text-xs">
                    @foreach($medicalStats['recent_records'] as $rec)
                      @php
                        $recOutcome = ($rec->tariff_plan ?? '') === 'with_medicine' ? 'with_medicine' : 'consultation_only';
                        $recName = $rec->patient?->full_name ?? $rec->patient_name ?? 'Pasien';
                        $recDiag = $rec->medicalRecord?->assessmen['primary_diagnosis'] ?? 'Pemeriksaan Klinis';
                      @endphp
                      <tr class="doc-stats-row hover:bg-slate-50/80 transition-colors" data-search="{{ strtolower($recName . ' ' . $recDiag) }}">
                        <td class="py-3 px-3 font-bold text-slate-900">{{ $recName }}</td>
                        <td class="py-3 px-3 text-slate-600">{{ $recDiag }}</td>
                        <td class="py-3 px-3 text-slate-500">{{ $rec->booking_date ? \Carbon\Carbon::parse($rec->booking_date)->locale('id')->translatedFormat('d M Y') : '-' }}</td>
                        <td class="py-3 px-3 text-slate-600">{{ $recOutcome === 'with_medicine' ? 'Dengan Resep Obat' : 'Konsultasi Saja' }}</td>
                        <td class="py-3 px-3 text-right">
                          <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10.5px] font-bold bg-emerald-50 text-emerald-700">Selesai</span>
                        </td>
                      </tr>
                    @endforeach
                  </tbody>
                </table>
              </div>
            @else
              <p class="text-xs text-slate-400 py-4 text-center">Belum ada rekap pemeriksaan yang selesai.</p>
            @endif
          </div>
        </div>

      </main>
    </div> <!-- /.flex-1 -->
  </div> <!-- /.max-w-[1440px] -->

  <!-- ============================================================ -->
  <!-- JAVASCRIPT: TABS, FILTER ANTREAN, DAN PENCARIAN OBAT -->
  <!-- ============================================================ -->
  <script>

    // ==========================================
    // SWITCH TAB DOKTER
    // ==========================================
    function switchMainTab(tabName) {

      // Hide all panes
      document.querySelectorAll('.tab-pane').forEach(el => {
        el.classList.add('hidden');
      });

      document.querySelectorAll('.main-tab-btn').forEach(btn => {
        btn.classList.remove(
          'active',
          'border-[#012D68]',
          'text-[#012D68]'
        );

        btn.classList.add(
          'border-transparent',
          'text-slate-500'
        );
      });

      // Show selected pane
      const targetPane = document.getElementById('tab-content-' + tabName);
      const targetBtn = document.getElementById('tab-btn-' + tabName);

      if (targetPane) {
        targetPane.classList.remove('hidden');
      }

      if (targetBtn) {
        targetBtn.classList.add(
          'active',
          'border-[#012D68]',
          'text-[#012D68]'
        );

        targetBtn.classList.remove(
          'border-transparent',
          'text-slate-500'
        );
      }
    }


    // ==========================================
    // FILTER ANTREAN PASIEN
    // ==========================================
    function filterQueues(status) {

      const buttons = document.querySelectorAll('.queue-filter-btn');

      buttons.forEach(btn => {
        btn.classList.remove(
          'bg-[#012D68]',
          'text-white'
        );

        btn.classList.add(
          'bg-slate-100',
          'text-slate-600'
        );
      });

      // Menggunakan tombol yang diklik
      const clickedButton = Array.from(buttons).find(btn => {
        return btn.getAttribute('onclick') === `filterQueues('${status}')`;
      });

      if (clickedButton) {
        clickedButton.classList.add(
          'bg-[#012D68]',
          'text-white'
        );

        clickedButton.classList.remove(
          'bg-slate-100',
          'text-slate-600'
        );
      }

      const cards = document.querySelectorAll('.queue-card');

      cards.forEach(card => {

        if (status === 'all') {
          card.style.display = 'block';
        } else {
          card.style.display =
            (card.dataset.status === status) ? 'block' : 'none';
        }

      });
    }


    // ==========================================
    // MANAJEMEN RESEP & PENCARIAN OBAT DOKTER
    // ==========================================
    document.addEventListener('DOMContentLoaded', function () {

      const searchInput = document.getElementById('search_obat');
      const resultContainer = document.getElementById('hasil-pencarian-obat');
      const therapyPlan = document.getElementById('therapy_plan');
      const medsListEl = document.getElementById('prescribed-medications-list');
      const emptyAlert = document.getElementById('empty-meds-alert');
      const medsCountEl = document.getElementById('selected-meds-count');
      const medsJsonInput = document.getElementById('medications_json');

      if (!searchInput || !resultContainer || !therapyPlan) {
        return;
      }

      // Initial data dari server (jika sudah ada rekam medis sebelumnya)
      const rawInitialMeds = @json($activeQueue['soap']['plan']['medications'] ?? []);
      let selectedMedications = [];

      if (Array.isArray(rawInitialMeds) && rawInitialMeds.length > 0) {
        selectedMedications = rawInitialMeds.map((m, idx) => ({
          id: 'init_' + idx + '_' + Date.now(),
          obat_id: m.obat_id || null,
          kode_obat: m.kode_obat || '',
          name: m.name || 'Obat',
          satuan: m.satuan || 'Item',
          stok: m.stok || 100,
          harga: parseFloat(m.harga || 15000),
          quantity: parseInt(m.quantity || m.qty || 10),
          frequency: m.frequency || '3x1 sehari sesudah makan',
          custom_frequency: '',
          dose: m.dose || '1 tablet',
          notes: m.notes || ''
        }));
      }

      const doctorPriceNum = {{ (float) ($doctor['price_num'] ?? 180000) }};
      const decWithMeds = document.getElementById('dec-with-meds');
      const decConsultOnly = document.getElementById('dec-consult-only');
      const lblDecMeds = document.getElementById('lbl-dec-meds');
      const lblDecConsult = document.getElementById('lbl-dec-consult');
      const medsSection = document.getElementById('doctor-meds-section');
      const docMedPlus = document.getElementById('doc-calc-med-plus');
      const docMedCost = document.getElementById('doc-calc-med-cost');
      const docTotalCost = document.getElementById('doc-calc-total-cost');
      const docFeeInput = document.getElementById('doctor-consultation-fee');

      function updatePricingAndDecision() {
        const isWithMeds = decWithMeds && decWithMeds.checked;
        const currentDoctorFee = docFeeInput ? (parseFloat(docFeeInput.value) || 0) : doctorPriceNum;
        if (lblDecMeds && lblDecConsult) {
          if (isWithMeds) {
            lblDecMeds.className = 'flex items-start gap-2.5 p-2.5 rounded-lg border-2 cursor-pointer transition-all bg-white border-[#012D68] shadow-xs';
            lblDecConsult.className = 'flex items-start gap-2.5 p-2.5 rounded-lg border cursor-pointer transition-all bg-white/70 border-slate-200 hover:border-slate-300';
            if (medsSection) medsSection.style.display = 'block';
            if (docMedPlus) docMedPlus.style.display = 'inline';
          } else {
            lblDecConsult.className = 'flex items-start gap-2.5 p-2.5 rounded-lg border-2 cursor-pointer transition-all bg-white border-[#012D68] shadow-xs';
            lblDecMeds.className = 'flex items-start gap-2.5 p-2.5 rounded-lg border cursor-pointer transition-all bg-white/70 border-slate-200 hover:border-slate-300';
            if (medsSection) medsSection.style.display = 'none';
            if (docMedPlus) docMedPlus.style.display = 'none';
          }
        }

        let totalMed = 0;
        if (isWithMeds) {
          selectedMedications.forEach(m => {
            const h = parseFloat(m.harga || 0) || 15000;
            const q = parseInt(m.quantity || 1) || 1;
            totalMed += (h * q);
          });
        }

        if (docMedCost) {
          docMedCost.textContent = 'Rp ' + totalMed.toLocaleString('id-ID');
        }
        if (docTotalCost) {
          const grandTotal = isWithMeds ? (currentDoctorFee + totalMed) : currentDoctorFee;
          docTotalCost.textContent = 'Rp ' + grandTotal.toLocaleString('id-ID');
        }
      }

      if (decWithMeds && decConsultOnly) {
        decWithMeds.addEventListener('change', updatePricingAndDecision);
        decConsultOnly.addEventListener('change', updatePricingAndDecision);
      }
      if (docFeeInput) {
        docFeeInput.addEventListener('input', updatePricingAndDecision);
      }

      // Common frequency presets
      const FREQ_OPTIONS = [
        '3x1 sehari sesudah makan',
        '2x1 sehari sesudah makan',
        '1x1 sehari sesudah makan',
        '3x1 sehari sebelum makan',
        '2x1 sehari sebelum makan',
        '1x1 malam sebelum tidur',
        'Bila demam / nyeri (PRN)',
        'Oles tipis pada area sakit',
        'Tetes pada mata/telinga',
        'Kustom / Aturan Lain...'
      ];

      function syncToForm() {
        if (medsJsonInput) {
          medsJsonInput.value = JSON.stringify(selectedMedications);
        }

        if (medsCountEl) {
          medsCountEl.textContent = `${selectedMedications.length} obat dipilih`;
        }

        if (emptyAlert) {
          emptyAlert.style.display = selectedMedications.length === 0 ? 'block' : 'none';
        }

        updatePricingAndDecision();

        // Sinkronisasi teks therapy_plan
        if (selectedMedications.length > 0) {
          const lines = selectedMedications.map(m => {
            const freq = m.frequency === 'Kustom / Aturan Lain...' && m.custom_frequency ? m.custom_frequency : m.frequency;
            return `${m.name} — ${m.quantity} ${m.satuan || 'item'} · (${freq}, ${m.dose || '1 tablet'})`;
          });
          therapyPlan.value = lines.join('\n');
        }
      }

      function renderPrescribedList() {
        if (!medsListEl) return;
        medsListEl.innerHTML = '';

        selectedMedications.forEach((med, index) => {
          const card = document.createElement('div');
          card.className = 'border border-slate-200 rounded-xl p-3.5 bg-slate-50/80 hover:bg-white hover:border-[#012D68]/30 transition-all shadow-xs';
          card.dataset.id = med.id;

          // Header: Nama obat, kode, sisa stok, & tombol hapus
          const header = document.createElement('div');
          header.className = 'flex items-center justify-between gap-2 pb-2.5 mb-2.5 border-b border-slate-200/80';
          header.innerHTML = `
            <div class="flex items-center gap-2 flex-wrap">
              <span class="w-2 h-2 rounded-full bg-[#012D68]"></span>
              <strong class="text-xs font-bold text-slate-900">${med.name}</strong>
              ${med.kode_obat ? `<span class="font-mono text-[10px] bg-slate-200 text-slate-700 font-bold px-1.5 py-0.5 rounded">${med.kode_obat}</span>` : ''}
              ${med.stok !== undefined ? `<span class="text-[10px] text-emerald-700 bg-emerald-50 border border-emerald-200 px-1.5 py-0.5 rounded font-medium">Stok: ${med.stok} ${med.satuan || 'Strip'}</span>` : ''}
              <span class="text-[10px] text-[#012D68] bg-blue-50 border border-blue-200 px-1.5 py-0.5 rounded font-bold">Rp ${Number(med.harga || 8000).toLocaleString('id-ID')}/${med.satuan || 'Strip'}</span>
              ${med.deskripsi ? `<span class="text-[10px] text-amber-800 bg-amber-50 border border-amber-200 px-1.5 py-0.5 rounded font-medium">${med.deskripsi.split('.')[0]}</span>` : ''}
            </div>
            <button type="button" class="btn-remove-med text-red-500 hover:text-red-700 hover:bg-red-50 p-1 rounded-lg transition-colors" title="Hapus dari resep">
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
            </button>
          `;

          // Inputs Row
          const inputsGrid = document.createElement('div');
          inputsGrid.className = 'grid grid-cols-1 sm:grid-cols-3 gap-2.5';

          // Kolom 1: Jumlah / Qty
          const colQty = document.createElement('div');
          colQty.innerHTML = `
            <label class="block text-[10px] font-bold text-slate-600 uppercase mb-1">Jumlah (${med.satuan || 'Item'})</label>
            <div class="flex items-center gap-1.5">
              <input type="number" min="1" class="inp-med-qty w-full text-xs p-2 rounded-lg border border-slate-200 focus:border-[#012D68] focus:ring-1 focus:ring-blue-100 bg-white" value="${med.quantity || 10}">
            </div>
          `;

          // Kolom 2: Berapa kali penggunaan obat (Frekuensi)
          const colFreq = document.createElement('div');
          const isCustomFreq = !FREQ_OPTIONS.includes(med.frequency) || med.frequency === 'Kustom / Aturan Lain...';
          const selectedFreq = isCustomFreq ? 'Kustom / Aturan Lain...' : med.frequency;

          let freqOptionsHtml = FREQ_OPTIONS.map(opt => `<option value="${opt}" ${opt === selectedFreq ? 'selected' : ''}>${opt}</option>`).join('');

          colFreq.innerHTML = `
            <label class="block text-[10px] font-bold text-slate-600 uppercase mb-1">Berapa Kali Penggunaan / Aturan</label>
            <select class="sel-med-freq w-full text-xs p-2 rounded-lg border border-slate-200 focus:border-[#012D68] focus:ring-1 focus:ring-blue-100 bg-white">
              ${freqOptionsHtml}
            </select>
            <input type="text" placeholder="Tuliskan frekuensi kustom..." class="inp-custom-freq mt-1.5 w-full text-xs p-2 rounded-lg border border-amber-300 focus:border-[#012D68] bg-amber-50/50 ${isCustomFreq ? '' : 'hidden'}" value="${isCustomFreq ? (med.custom_frequency || med.frequency) : ''}">
          `;

          // Kolom 3: Dosis / Petunjuk Khusus
          const colDose = document.createElement('div');
          colDose.innerHTML = `
            <label class="block text-[10px] font-bold text-slate-600 uppercase mb-1">Dosis / Petunjuk Khusus</label>
            <input type="text" placeholder="mis. 1 tablet / 1 sendok takar" class="inp-med-dose w-full text-xs p-2 rounded-lg border border-slate-200 focus:border-[#012D68] focus:ring-1 focus:ring-blue-100 bg-white" value="${med.dose || '1 tablet'}">
          `;

          inputsGrid.append(colQty, colFreq, colDose);
          card.append(header, inputsGrid);
          medsListEl.appendChild(card);

          // Event Listeners pada item
          card.querySelector('.btn-remove-med').addEventListener('click', () => {
            selectedMedications = selectedMedications.filter(item => item.id !== med.id);
            renderPrescribedList();
            syncToForm();
          });

          const qtyInput = card.querySelector('.inp-med-qty');
          qtyInput.addEventListener('input', (e) => {
            med.quantity = Math.max(1, parseInt(e.target.value) || 1);
            syncToForm();
          });

          const freqSelect = card.querySelector('.sel-med-freq');
          const customFreqInput = card.querySelector('.inp-custom-freq');
          freqSelect.addEventListener('change', (e) => {
            med.frequency = e.target.value;
            if (e.target.value === 'Kustom / Aturan Lain...') {
              customFreqInput.classList.remove('hidden');
              customFreqInput.focus();
            } else {
              customFreqInput.classList.add('hidden');
            }
            syncToForm();
          });

          customFreqInput.addEventListener('input', (e) => {
            med.custom_frequency = e.target.value;
            syncToForm();
          });

          const doseInput = card.querySelector('.inp-med-dose');
          doseInput.addEventListener('input', (e) => {
            med.dose = e.target.value;
            syncToForm();
          });
        });

        syncToForm();
      }

      // Initial render
      renderPrescribedList();

      let searchTimeout;

      searchInput.addEventListener('input', function () {
        clearTimeout(searchTimeout);
        const keyword = this.value.trim();

        if (keyword.length < 2) {
          resultContainer.replaceChildren();
          return;
        }

        resultContainer.innerHTML = '<div class="p-3 text-xs text-slate-500 bg-slate-50 rounded-xl border border-slate-200 flex items-center gap-2"><svg class="animate-spin h-3.5 w-3.5 text-[#012D68]" viewBox="0 0 24 24" fill="none"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path></svg> Mencari obat di database klinik...</div>';

        searchTimeout = setTimeout(async function () {
          try {
            const response = await fetch(
              searchInput.dataset.searchUrl + '?q=' + encodeURIComponent(keyword),
              {
                headers: {
                  'Accept': 'application/json',
                  'X-Requested-With': 'XMLHttpRequest'
                }
              }
            );

            if (!response.ok) {
              throw new Error('Gagal mengambil data obat.');
            }

            const obats = await response.json();
            resultContainer.replaceChildren();

            if (!Array.isArray(obats) || obats.length === 0) {
              resultContainer.innerHTML = '<div class="p-3 text-xs text-slate-500 bg-slate-50 rounded-xl border border-slate-200">Obat tidak ditemukan dalam database.</div>';
              return;
            }

            obats.forEach(function (obat) {
              const card = document.createElement('div');
              card.className = 'border border-slate-200 hover:border-[#012D68]/40 rounded-xl p-3 flex flex-wrap items-center justify-between gap-3 bg-white shadow-xs transition-all';

              const info = document.createElement('div');
              info.className = 'flex-1 min-w-0';

              const name = document.createElement('strong');
              name.className = 'block text-xs font-bold text-slate-900';
              name.textContent = obat.nama_obat;

              const details = document.createElement('p');
              details.className = 'text-[11px] text-slate-500 mt-0.5';
              details.innerHTML = `<span class="font-mono font-bold text-slate-700">${obat.kode_obat}</span> · Kategori: <b>${obat.kategori}</b> · Satuan: <b>${obat.satuan || 'Strip'}</b>${obat.deskripsi ? ` · <span class="text-amber-700 font-semibold">${obat.deskripsi.split('.')[0]}</span>` : ''}`;

              const stockPrice = document.createElement('p');
              stockPrice.className = 'text-[11px] mt-1 flex items-center gap-2';
              stockPrice.innerHTML = `
                <span class="font-bold text-[#012D68]">Rp ${Number(obat.harga).toLocaleString('id-ID')}/${obat.satuan || 'Strip'}</span>
                <span class="text-slate-300">|</span>
                <span class="font-semibold ${obat.stok > 10 ? 'text-emerald-600' : 'text-amber-600'}">Sisa Stok: ${obat.stok} ${obat.satuan || 'Strip'}</span>
              `;

              info.append(name, details, stockPrice);

              const button = document.createElement('button');
              button.type = 'button';
              button.className = 'px-3.5 py-2 rounded-xl bg-[#012D68] hover:bg-[#083E88] text-white text-xs font-bold transition-all shadow-xs flex items-center gap-1.5';
              button.innerHTML = `
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                <span>+ Tambah ke Resep</span>
              `;

              button.addEventListener('click', function () {
                // Periksa apakah obat sudah ada di daftar resep
                const existing = selectedMedications.find(m => m.kode_obat === obat.kode_obat || m.obat_id === obat.id);
                if (existing) {
                  existing.quantity += 1;
                } else {
                  selectedMedications.push({
                    id: 'med_' + obat.id + '_' + Date.now(),
                    obat_id: obat.id,
                    kode_obat: obat.kode_obat,
                    name: obat.nama_obat,
                    satuan: obat.satuan || 'Strip',
                    deskripsi: obat.deskripsi || '',
                    stok: obat.stok,
                    harga: parseFloat(obat.harga || 0),
                    quantity: 1,
                    frequency: '3x1 sehari sesudah makan',
                    custom_frequency: '',
                    dose: '1 tablet',
                    notes: ''
                  });
                }

                // Kosongkan pencarian
                searchInput.value = '';
                resultContainer.replaceChildren();

                // Re-render list resep
                renderPrescribedList();
              });

              card.append(info, button);
              resultContainer.appendChild(card);
            });

          } catch (error) {
            resultContainer.innerHTML = '<div class="p-3 text-xs text-red-500 bg-red-50 rounded-xl border border-red-200">Terjadi kesalahan saat mencari obat.</div>';
            console.error(error);
          }
        }, 250);
      });

    });


    // ==========================================
    // SAAT HALAMAN SELESAI DIMUAT
    // ==========================================
    window.addEventListener('DOMContentLoaded', () => {

      const tabParam =
        new URLSearchParams(window.location.search).get('tab');

      if (tabParam) {
        switchMainTab(tabParam);
      }

      @if(session('success'))
        try {
          localStorage.setItem(
            'klinik_doctor_examination_completed',
            Date.now().toString()
          );
        } catch (e) {}
      @endif

      // Real-time polling for new incoming patient queues
      let knownQueueTotal = {{ isset($queues['Q-NONE']) ? 0 : count($queues) }};
      let knownWaitingCount = {{ collect($queues)->where('status', 'waiting')->count() }};
      setInterval(async () => {
        try {
          const activeEl = document.activeElement;
          const isTyping = activeEl && ['INPUT', 'TEXTAREA', 'SELECT'].includes(activeEl.tagName);
          if (isTyping) return;

          const res = await fetch("{{ route('doctor.queueSummary') }}", { headers: { 'Accept': 'application/json' } });
          if (!res.ok) return;
          const summary = await res.json();
          if (summary.total_count > knownQueueTotal || summary.waiting_count > knownWaitingCount) {
            window.location.reload();
          }
        } catch (_) {}
      }, 15000);

      // ICD-10 API Autocomplete
      const icdInput = document.getElementById('primary_diagnosis');
      const icdResults = document.getElementById('icd10-results');
      let icdTimeout = null;

      if (icdInput && icdResults && icdInput.dataset.icd10Url) {
        icdInput.addEventListener('input', function () {
          clearTimeout(icdTimeout);
          const q = this.value.trim();
          if (q.length < 2) {
            icdResults.classList.add('hidden');
            icdResults.replaceChildren();
            return;
          }

          icdTimeout = setTimeout(async () => {
            try {
              const res = await fetch(icdInput.dataset.icd10Url + '?q=' + encodeURIComponent(q), {
                headers: { 'Accept': 'application/json' }
              });
              if (!res.ok) return;
              const payload = await res.json();
              const items = Array.isArray(payload.data) ? payload.data : [];

              icdResults.replaceChildren();
              if (items.length === 0) {
                icdResults.classList.add('hidden');
                return;
              }

              items.forEach(item => {
                const btn = document.createElement('button');
                btn.type = 'button';
                btn.className = 'w-full text-left px-3 py-2 text-xs hover:bg-blue-50 transition-colors flex items-center justify-between gap-2 cursor-pointer';
                btn.innerHTML = `
                  <span class="font-medium text-slate-800 truncate"><b class="text-[#012D68] font-mono mr-1.5">${item.code}</b>${item.name}</span>
                  <span class="text-[10px] text-slate-400 shrink-0">ICD-10</span>
                `;
                btn.addEventListener('click', () => {
                  icdInput.value = item.label;
                  icdResults.classList.add('hidden');
                });
                icdResults.appendChild(btn);
              });

              icdResults.classList.remove('hidden');
            } catch (_) {
              icdResults.classList.add('hidden');
            }
          }, 250);
        });

        document.addEventListener('click', (e) => {
          if (!icdInput.contains(e.target) && !icdResults.contains(e.target)) {
            icdResults.classList.add('hidden');
          }
        });
      }

    });

    function switchDoctorMenu(menu) {
      const sections = ['exam', 'patients', 'schedule', 'leave', 'stats'];
      sections.forEach((sec) => {
        const el = document.getElementById('doc-section-' + sec);
        const nav = document.getElementById('doc-nav-' + sec);
        const mNav = document.getElementById('m-doc-nav-' + sec);
        if (el) {
          el.classList.toggle('hidden', sec !== menu);
        }
        if (nav) {
          nav.classList.toggle('active', sec === menu);
        }
        if (mNav) {
          mNav.classList.toggle('active', sec === menu);
          if (sec === menu) {
            mNav.setAttribute('aria-current', 'page');
          } else {
            mNav.removeAttribute('aria-current');
          }
        }
      });
      if (window.innerWidth <= 960) {
        window.scrollTo({ top: 0, behavior: 'smooth' });
      }
    }

    function filterDoctorPatients() {
      const input = document.getElementById('doc-patient-search');
      const query = (input ? input.value : '').trim().toLowerCase();
      document.querySelectorAll('.doc-patient-row').forEach((row) => {
        const hay = row.dataset.search || '';
        row.style.display = (!query || hay.includes(query)) ? '' : 'none';
      });
    }

    function filterQueueSearch() {
      const input = document.getElementById('queue-search-input');
      const query = (input ? input.value : '').trim().toLowerCase();
      document.querySelectorAll('.queue-card').forEach((card) => {
        const hay = card.dataset.search || '';
        card.style.display = (!query || hay.includes(query)) ? '' : 'none';
      });
    }

    function filterStatsRecords() {
      const input = document.getElementById('doc-stats-search');
      const query = (input ? input.value : '').trim().toLowerCase();
      document.querySelectorAll('.doc-stats-row').forEach((row) => {
        const hay = row.dataset.search || '';
        row.style.display = (!query || hay.includes(query)) ? '' : 'none';
      });
    }

    // ==========================================
    // KALENDER JADWAL DOKTER & ANTREAN HARI INI
    // ==========================================
    const docCalendarBookings = @json($calendarBookingsByDate ?? (object) []);
    const docCalendarLeaves = @json($doctorLeavesByDate ?? (object) []);
    const docTodayStr = @json(now()->toDateString());
    let docCalYear = Number(docTodayStr.slice(0, 4));
    let docCalMonth = Number(docTodayStr.slice(5, 7)) - 1;
    let docCalSelectedDate = docTodayStr;

    const docMonthNames = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];

    function changeDoctorCalendarMonth(delta) {
      docCalMonth += delta;
      if (docCalMonth < 0) {
        docCalMonth = 11;
        docCalYear -= 1;
      } else if (docCalMonth > 11) {
        docCalMonth = 0;
        docCalYear += 1;
      }
      renderDoctorCalendar();
    }

    function selectDoctorCalendarToday() {
      docCalYear = Number(docTodayStr.slice(0, 4));
      docCalMonth = Number(docTodayStr.slice(5, 7)) - 1;
      docCalSelectedDate = docTodayStr;
      renderDoctorCalendar();
    }

    function selectDoctorCalendarDate(dateStr) {
      docCalSelectedDate = dateStr;
      renderDoctorCalendar();
    }

    function renderDoctorCalendar() {
      const grid = document.getElementById('doc-cal-grid');
      const monthLabel = document.getElementById('doc-cal-month-label');
      if (!grid || !monthLabel) return;

      monthLabel.textContent = `${docMonthNames[docCalMonth]} ${docCalYear}`;
      grid.innerHTML = '';

      const firstDay = new Date(docCalYear, docCalMonth, 1);
      const daysInMonth = new Date(docCalYear, docCalMonth + 1, 0).getDate();
      const startOffset = (firstDay.getDay() + 6) % 7;

      for (let i = 0; i < startOffset; i++) {
        const blank = document.createElement('div');
        blank.className = 'h-16 rounded-xl bg-slate-50/40';
        grid.appendChild(blank);
      }

      for (let d = 1; d <= daysInMonth; d++) {
        const mm = String(docCalMonth + 1).padStart(2, '0');
        const dd = String(d).padStart(2, '0');
        const dateStr = `${docCalYear}-${mm}-${dd}`;
        const items = Array.isArray(docCalendarBookings[dateStr]) ? docCalendarBookings[dateStr] : [];
        const leave = docCalendarLeaves[dateStr] || null;
        const isToday = dateStr === docTodayStr;
        const isSelected = dateStr === docCalSelectedDate;

        const btn = document.createElement('button');
        btn.type = 'button';
        btn.onclick = () => selectDoctorCalendarDate(dateStr);

        let cls = 'h-16 rounded-xl p-1.5 flex flex-col justify-between items-start text-left border transition-all cursor-pointer ';
        if (isSelected) {
          cls += 'bg-[#012D68] text-white border-[#012D68] shadow-sm';
        } else if (leave) {
          cls += 'bg-amber-50/80 text-amber-950 border-amber-200 hover:border-amber-400';
        } else if (isToday) {
          cls += 'bg-blue-50 text-[#012D68] border-blue-300 font-bold';
        } else {
          cls += 'bg-white text-slate-800 border-slate-200/80 hover:border-blue-300 hover:bg-blue-50/30';
        }
        btn.className = cls;

        const topRow = document.createElement('div');
        topRow.className = 'w-full flex items-center justify-between';
        topRow.innerHTML = `<span class="text-xs font-bold">${d}</span>${isToday ? `<span class="w-1.5 h-1.5 rounded-full ${isSelected ? 'bg-cyan-300' : 'bg-[#012D68]'}"></span>` : ''}`;
        btn.appendChild(topRow);

        const bottomRow = document.createElement('div');
        bottomRow.className = 'w-full flex items-center gap-1 flex-wrap';
        if (leave) {
          bottomRow.innerHTML += `<span class="px-1.5 py-0.5 rounded text-[9px] font-bold ${isSelected ? 'bg-amber-400 text-slate-900' : 'bg-amber-200/80 text-amber-900'}">Izin</span>`;
        }
        if (items.length > 0) {
          bottomRow.innerHTML += `<span class="px-1.5 py-0.5 rounded text-[9px] font-bold ${isSelected ? 'bg-white/20 text-white' : 'bg-emerald-100 text-emerald-800'}">${items.length} Pasien</span>`;
        }
        btn.appendChild(bottomRow);
        grid.appendChild(btn);
      }

      renderDoctorCalendarAgenda();
    }

    function renderDoctorCalendarAgenda() {
      const titleEl = document.getElementById('doc-cal-selected-title');
      const badgeEl = document.getElementById('doc-cal-selected-badge');
      const countEl = document.getElementById('doc-cal-selected-count');
      const leaveEl = document.getElementById('doc-cal-leave-alert');
      const listEl = document.getElementById('doc-cal-agenda-list');
      if (!titleEl || !listEl) return;

      const items = Array.isArray(docCalendarBookings[docCalSelectedDate]) ? docCalendarBookings[docCalSelectedDate] : [];
      const leave = docCalendarLeaves[docCalSelectedDate] || null;
      const isToday = docCalSelectedDate === docTodayStr;

      const dt = new Date(docCalSelectedDate + 'T00:00:00');
      titleEl.textContent = dt.toLocaleDateString('id-ID', { weekday: 'long', day: 'numeric', month: 'long', year: 'numeric' });
      if (badgeEl) {
        badgeEl.textContent = isToday ? 'Hari Ini' : (docCalSelectedDate > docTodayStr ? 'Jadwal Mendatang' : 'Riwayat Tanggal');
        badgeEl.className = isToday
          ? 'inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold bg-[#012D68] text-white uppercase'
          : 'inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold bg-blue-50 text-[#012D68] uppercase';
      }
      if (countEl) {
        countEl.textContent = `${items.length} Pasien`;
      }

      if (leaveEl) {
        if (leave) {
          leaveEl.classList.remove('hidden');
          leaveEl.innerHTML = `<strong>Status Izin Aktif:</strong> Anda terdaftar izin pada tanggal ini${leave.reason ? ' (' + leave.reason + ')' : ''}. Pemesanan pasien baru diblokir.`;
        } else {
          leaveEl.classList.add('hidden');
        }
      }

      if (items.length === 0) {
        listEl.innerHTML = `<div class="p-6 text-center rounded-xl border border-dashed border-slate-200 bg-slate-50/60 text-xs text-slate-400">Tidak ada pasien terdaftar pada tanggal ini.</div>`;
        return;
      }

      const statusLabels = {
        waiting: ['Menunggu', 'bg-amber-50 text-amber-700 border-amber-200'],
        in_progress: ['Diperiksa', 'bg-blue-50 text-[#012D68] border-blue-200'],
        completed: ['Selesai', 'bg-emerald-50 text-emerald-700 border-emerald-200'],
        confirmed: ['Terjadwal', 'bg-cyan-50 text-cyan-800 border-cyan-200'],
        pending: ['Menunggu', 'bg-slate-100 text-slate-700 border-slate-200'],
      };

      const queueItems = items.filter(it => it.queue_no && it.queue_no !== '-');
      const prebookedItems = items.filter(it => !it.queue_no || it.queue_no === '-');

      let html = '';
      const renderCard = (it) => {
        const [stText, stCls] = statusLabels[it.status] || ['Terdaftar', 'bg-slate-100 text-slate-700 border-slate-200'];
        const modeTag = it.is_prebooked ? 'Booking Sebelumnya' : 'Antrean Hari Ini';
        const actionBtn = it.queue_key
          ? `<a href="{{ route('doctor.dashboard') }}?menu=exam&queue_id=${encodeURIComponent(it.queue_key)}" class="px-2.5 py-1 rounded-lg bg-[#012D68] text-white text-[10.5px] font-semibold hover:bg-[#083E88] no-underline">Buka</a>`
          : '';
        return `
          <div class="p-3 rounded-xl border border-slate-200/80 bg-slate-50/70 flex items-start justify-between gap-2.5">
            <div class="min-w-0">
              <div class="flex items-center gap-1.5 flex-wrap">
                ${it.queue_no && it.queue_no !== '-' ? `<span class="px-1.5 py-0.5 rounded bg-[#012D68] text-white text-[10px] font-bold">${it.queue_no}</span>` : ''}
                <span class="text-xs font-bold text-slate-900 truncate">${it.patient_name}</span>
                <span class="text-[10px] px-1.5 py-0.5 rounded bg-white border border-slate-200 text-slate-500">${modeTag}</span>
              </div>
              <div class="text-[11px] text-slate-500 mt-1">${it.time_slot} · ${it.complaint}</div>
            </div>
            <div class="flex items-center gap-1.5 shrink-0">
              <span class="px-2 py-0.5 rounded-full border text-[10px] font-bold ${stCls}">${stText}</span>
              ${actionBtn}
            </div>
          </div>`;
      };

      if (queueItems.length > 0) {
        html += `<div class="text-[10.5px] font-bold uppercase tracking-wider text-slate-400">Antrean Klinik (${queueItems.length})</div>`;
        html += queueItems.map(renderCard).join('');
      }
      if (prebookedItems.length > 0) {
        html += `<div class="text-[10.5px] font-bold uppercase tracking-wider text-slate-400 pt-1">Booking Terjadwal Sebelumnya (${prebookedItems.length})</div>`;
        html += prebookedItems.map(renderCard).join('');
      }
      listEl.innerHTML = html;
    }

    document.addEventListener('DOMContentLoaded', renderDoctorCalendar);

  </script>

  <!-- Unified Labeled Mobile Bottom Navigation -->
  @include('layouts.portal-mobile-nav', [
      'portalRole' => 'doctor',
      'activeNav' => $activeDocMenu,
      'spaDoctor' => true,
      'doctorMeta' => [
          'waiting' => $stats['waiting'] ?? 0,
      ],
  ])

</body>
</html>