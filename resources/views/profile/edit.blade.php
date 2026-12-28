<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Saya — {{ config('app.name', 'Klinik Maristella') }}</title>
    <link rel="icon" type="image/png" href="{{ asset('images/maristella-icon.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <script src="https://cdn.tailwindcss.com"></script>
    @endif
    <style>
        :root {
            --brand-primary: #012D68;
            --brand-hover: #023E8A;
            --brand-primary-tint: #EFF6FF;
            --sidebar-w: 240px;
            --border: #e2e8f0;
            --border-light: #f1f5f9;
            --text-primary: #0f172a;
            --text-secondary: #475569;
            --icon-default: #64748b;
        }
        html {
            scrollbar-gutter: stable;
        }
        body {
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
            background: #F8FAFC;
            color: #0F172A;
        }
        .app-layout {
            display: flex;
            max-width: 1440px;
            width: 100%;
            margin: 0 auto;
            min-height: 100vh;
        }
        .profile-sidebar {
            width: var(--sidebar-w);
            flex-shrink: 0;
            background-color: #ffffff;
            border-right: 1px solid var(--border);
            display: flex;
            flex-direction: column;
            position: sticky;
            top: 0;
            height: 100vh;
            z-index: 40;
            padding: 20px;
            box-sizing: border-box;
        }
        .profile-sidebar .brand {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            padding: 0;
            margin-bottom: 24px;
        }
        .profile-sidebar .brand img {
            height: 36px;
            width: auto;
            object-fit: contain;
        }
        .role-indicator-badge {
            display: inline-flex;
            align-items: center;
            padding: 2px 6px;
            border-radius: 4px;
            font-size: 10px;
            font-weight: 700;
            background-color: #EFF6FF;
            color: #012D68;
            border: 1px solid #BFDBFE;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .profile-sidebar .sidebar-nav {
            display: flex;
            flex-direction: column;
            gap: 4px;
            width: 100%;
        }
        .profile-sidebar .sidebar-nav .nav-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 10px 12px;
            border-radius: 12px;
            color: var(--text-secondary);
            font-size: 14px;
            font-weight: 500;
            text-decoration: none;
            position: relative;
            transition: all 0.15s ease;
        }
        .profile-sidebar .sidebar-nav .nav-item svg {
            width: 20px;
            height: 20px;
            stroke: currentColor;
            fill: none;
            stroke-width: 1.75;
            flex-shrink: 0;
            color: var(--icon-default);
        }
        .profile-sidebar .sidebar-nav .nav-item:hover {
            background-color: var(--brand-primary-tint);
            color: var(--brand-primary);
        }
        .profile-sidebar .sidebar-nav .nav-item:hover svg {
            color: var(--brand-primary);
        }
        .profile-sidebar .sidebar-nav .nav-item.active {
            background-color: var(--brand-primary-tint);
            color: var(--brand-primary);
            font-weight: 600;
        }
        .profile-sidebar .sidebar-nav .nav-item.active svg {
            color: var(--brand-primary);
        }
        .profile-sidebar .sidebar-nav .nav-item .active-indicator {
            display: block;
            position: absolute;
            left: -20px;
            top: 10px;
            bottom: 10px;
            width: 3px;
            border-radius: 0 4px 4px 0;
            background-color: var(--brand-primary);
        }
        .profile-sidebar .spacer {
            flex: 1;
        }
        .profile-main-area {
            flex: 1;
            min-width: 0;
            display: flex;
            flex-direction: column;
        }
        .profile-mobile-header {
            display: none;
        }
        .floating-bottom-nav {
            display: none;
        }
        .sidebar-nav .nav-item .nav-badge-count {
            margin-left: auto;
            font-size: 10px;
            font-weight: 700;
            padding: 2px 7px;
            border-radius: 999px;
            line-height: 1.4;
        }
        @media (max-width: 960px) {
            .profile-sidebar {
                display: none;
            }
            .profile-mobile-header {
                display: block;
            }
            .profile-main-area main {
                padding-bottom: 92px;
            }
            .floating-bottom-nav {
                position: fixed;
                left: 50%;
                transform: translateX(-50%);
                bottom: 16px;
                display: flex;
                gap: 8px;
                background: #ffffff;
                padding: 6px 12px;
                border-radius: 999px;
                box-shadow: 0 12px 30px rgba(15, 23, 42, 0.14);
                border: 1px solid var(--border);
                z-index: 40;
            }
            .floating-bottom-nav a {
                width: 44px;
                height: 44px;
                border-radius: 50%;
                background: transparent;
                color: var(--text-secondary);
                display: grid;
                place-items: center;
                text-decoration: none;
                transition: all 0.2s ease;
            }
            .floating-bottom-nav a.active {
                background: var(--brand-primary) !important;
                color: #ffffff !important;
            }
            .floating-bottom-nav svg {
                width: 20px;
                height: 20px;
                stroke: currentColor;
                fill: none;
                stroke-width: 1.9;
                stroke-linecap: round;
                stroke-linejoin: round;
            }
        }
    </style>
</head>
<body class="min-h-screen bg-slate-50 text-slate-900 antialiased">

    @php
        $backUrl = route('patient.dashboard');
        $roleShort = 'Pasien';
        $roleFull = 'Pasien';
        $doctorSpecialtyLabel = $sidebarMeta['doctor_specialty'] ?? 'Dokter Spesialis';
        if ($user->isAdmin()) {
            $backUrl = route('admin.dashboard');
            $roleShort = 'Admin';
            $roleFull = 'Administrator';
        } elseif ($user->isDoctor()) {
            $backUrl = route('doctor.dashboard');
            $roleShort = 'Dokter';
            $roleFull = 'Dokter Spesialis';
        } elseif ($user->isApoteker()) {
            $backUrl = route('apoteker.dashboard');
            $roleShort = 'Apoteker';
            $roleFull = 'Apoteker';
        }
    @endphp

    <!-- SVG Sprite Definitions -->
    <svg width="0" height="0" style="position:absolute;width:0;height:0;overflow:hidden;" aria-hidden="true">
        <defs>
            <symbol id="i-home" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></symbol>
            <symbol id="i-cal" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></symbol>
            <symbol id="i-doc" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></symbol>
            <symbol id="i-bill" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="4" width="20" height="16" rx="2"/><line x1="2" y1="10" x2="22" y2="10"/></symbol>
            <symbol id="i-doctor" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M19 8v6M16 11h6"/></symbol>
            <symbol id="i-pill" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m10.5 20.5 10-10a4.95 4.95 0 1 0-7-7l-10 10a4.95 4.95 0 1 0 7 7Z"/><path d="m8.5 8.5 7 7"/></symbol>
            <symbol id="i-gear" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1 0 2.83 2 2 0 0 1-2.83 0l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-4 0v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83 0 2 2 0 0 1 0-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1 0-4h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 0-2.83 2 2 0 0 1 2.83 0l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 0 2 2 0 0 1 0 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1z"/></symbol>
            <symbol id="i-logout" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></symbol>
            <symbol id="i-exam" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M9 5H7a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2h-2"/><rect x="9" y="3" width="6" height="4" rx="1"/><path d="m9 14 2 2 4-4"/></symbol>
            <symbol id="i-users" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M17 20h5v-2a3 3 0 0 0-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 0 1 5.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 0 1 9.288 0M15 7a3 3 0 1 1-6 0 3 3 0 0 1 6 0z"/></symbol>
            <symbol id="i-leave" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><line x1="5.636" y1="5.636" x2="18.364" y2="18.364"/></symbol>
            <symbol id="i-stats" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="20" x2="18" y2="10"/><line x1="12" y1="20" x2="12" y2="4"/><line x1="6" y1="20" x2="6" y2="14"/></symbol>
            <symbol id="i-profile" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M16 7a4 4 0 1 1-8 0 4 4 0 0 1 8 0zM12 14a7 7 0 0 0-7 7h14a7 7 0 0 0-7-7z"/></symbol>
        </defs>
    </svg>

    <div class="app-layout">
        <!-- ====================================================================== -->
        <!-- SIDEBAR NAVIGASI (SERAGAM LINTAS PORTAL & PERAN)                       -->
        <!-- ====================================================================== -->
        @include('layouts.portal-sidebar', [
            'activeNav' => 'profile',
            'asideClass' => 'profile-sidebar',
            'sidebarUser' => [
                'name' => $user->name,
                'initials' => $user->initials,
                'avatar_url' => $user->avatar_url ?? '',
                'is_logged_in' => true,
                'is_admin' => $user->isAdmin(),
                'is_doctor' => $user->isDoctor(),
                'is_apoteker' => $user->isApoteker(),
            ],
            'doctorMeta' => [
                'specialty' => $doctorSpecialtyLabel,
                'waiting' => $sidebarMeta['doc_waiting_count'] ?? 0,
                'patients' => $sidebarMeta['doc_patients_count'] ?? 0,
                'upcoming' => $sidebarMeta['doc_upcoming_count'] ?? 0,
                'leaves' => $sidebarMeta['doc_leaves_count'] ?? 0,
            ],
            'apotekerMeta' => [
                'resep_count' => $sidebarMeta['apoteker_resep_count'] ?? 0,
                'terminal' => $sidebarMeta['apoteker_terminal'] ?? 'APT-01',
                'shift' => $sidebarMeta['apoteker_shift'] ?? 'Shift Sore',
            ],
        ])

        <!-- ====================================================================== -->
        <!-- MAIN CONTENT AREA                                                      -->
        <!-- ====================================================================== -->
        <div class="profile-main-area">

            <!-- Mobile Header (Only visible when sidebar collapses <= 960px) -->
            <header class="profile-mobile-header bg-white border-b border-slate-200 sticky top-0 z-30 shadow-xs">
                <div class="max-w-6xl mx-auto px-4 h-15 flex items-center justify-between gap-3">
                    <div class="flex items-center gap-2.5 min-w-0">
                        <a href="{{ $backUrl }}" class="inline-flex items-center gap-1.5 px-2.5 py-1.5 rounded-xl border border-slate-200 hover:bg-slate-100 text-slate-700 text-xs font-semibold transition-colors shrink-0">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                            </svg>
                            <span>Kembali</span>
                        </a>
                        <div class="flex items-center gap-2 min-w-0">
                            <img src="{{ asset('images/maristella-icon.png') }}" alt="Logo" class="h-6 w-auto object-contain shrink-0">
                            <span class="font-extrabold text-[#012D68] tracking-tight text-sm truncate">Klinik Maristella</span>
                        </div>
                    </div>

                    <!-- Role Badge & Mobile Header Logout -->
                    <div class="flex items-center gap-2 shrink-0">
                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider
                            @if($user->isAdmin()) bg-purple-100 text-purple-700 border border-purple-200
                            @elseif($user->isDoctor()) bg-blue-100 text-blue-800 border border-blue-200
                            @elseif($user->isApoteker()) bg-emerald-100 text-emerald-700 border border-emerald-200
                            @else bg-slate-100 text-slate-700 border border-slate-200 @endif">
                            {{ $roleShort }}
                        </span>

                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="p-2 text-rose-600 rounded-lg bg-rose-50 hover:bg-rose-100 transition-colors cursor-pointer" title="Keluar">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                                </svg>
                            </button>
                        </form>
                    </div>
                </div>
            </header>

            <!-- Main Container -->
            <main class="flex-1 w-full px-4 sm:px-6 lg:px-8 py-6 pb-12">
                
                <!-- Flash Messages -->
                @if(session('success'))
                    <div class="mb-6 bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 rounded-2xl flex items-center gap-3 shadow-xs">
                        <svg class="w-5 h-5 text-emerald-600 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <div class="text-sm font-semibold">{{ session('success') }}</div>
                    </div>
                @endif

                @if($errors->any())
                    <div class="mb-6 bg-rose-50 border border-rose-200 text-rose-800 px-4 py-3 rounded-2xl shadow-xs">
                        <div class="flex items-center gap-2 font-bold text-sm mb-1">
                            <svg class="w-5 h-5 text-rose-600 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                            </svg>
                            <span>Terjadi kesalahan saat memproses data:</span>
                        </div>
                        <ul class="list-disc list-inside text-xs space-y-0.5 ml-7">
                            @foreach($errors->all() as $err)
                                <li>{{ $err }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <!-- Profile Page Heading -->
                <div class="mb-8">
                    <h1 class="text-2xl font-extrabold text-[#012D68]">Pengaturan Profil Pengguna</h1>
                    <p class="text-slate-500 text-xs sm:text-sm mt-1">Kelola data informasi akun, foto profil, dan kata sandi keamanan Anda.</p>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
                    
                    <!-- LEFT COLUMN: Profile Overview Card -->
                    <div class="lg:col-span-4 bg-white rounded-2xl border border-slate-200 p-6 shadow-xs flex flex-col items-center text-center">
                        
                        <!-- Avatar with Default Fallback -->
                        <div class="relative group">
                            <div class="w-28 h-28 rounded-full overflow-hidden border-4 border-slate-100 shadow-md flex items-center justify-center {{ $user->avatar_url ? 'bg-blue-50' : 'bg-[#012D68]' }} text-white">
                                @if($user->avatar_url)
                                    <img id="avatar-preview-img" src="{{ $user->avatar_url }}" alt="{{ $user->name }}" class="w-full h-full object-cover object-top">
                                @else
                                    <span id="avatar-preview-initials" class="text-3xl font-extrabold tracking-wider">{{ $user->initials }}</span>
                                    <img id="avatar-preview-img" src="" alt="{{ $user->name }}" class="w-full h-full object-cover object-top hidden">
                                @endif
                            </div>

                            @if($user->avatar)
                                <form action="{{ route('profile.avatar.remove') }}" method="POST" class="mt-2 text-center" onsubmit="return confirm('Apakah Anda yakin ingin menghapus foto profil dan kembali ke avatar default?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-[11.5px] font-semibold text-rose-600 hover:text-rose-700 underline">
                                        Hapus Foto Profil
                                    </button>
                                </form>
                            @endif
                        </div>

                        <h2 class="mt-4 text-lg font-bold text-slate-900">{{ $user->name }}</h2>
                        <p class="text-xs text-slate-500 font-mono mt-0.5">{{ $user->username ? '@'.$user->username : 'Nama pengguna belum diatur' }}</p>

                        <!-- Role Pill -->
                        <div class="mt-3">
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold
                                @if($user->isAdmin()) bg-purple-50 text-purple-700 border border-purple-200
                                @elseif($user->isDoctor()) bg-blue-50 text-blue-800 border border-blue-200
                                @elseif($user->isApoteker()) bg-emerald-50 text-emerald-700 border border-emerald-200
                                @else bg-slate-50 text-slate-700 border border-slate-200 @endif">
                                {{ $user->isAdmin() ? 'Administrator' : ($user->isDoctor() ? 'Dokter Spesialis' : ($user->isApoteker() ? 'Apoteker' : 'Pasien')) }}
                            </span>
                        </div>

                        <!-- Profile Meta details -->
                        <div class="w-full mt-6 pt-6 border-t border-slate-100 text-left text-xs space-y-2.5">
                            <div class="flex items-center justify-between">
                                <span class="text-slate-400 font-medium">Email</span>
                                <span class="text-slate-700 font-semibold truncate max-w-[170px]" title="{{ $user->email }}">{{ $user->email }}</span>
                            </div>
                            <div class="flex items-center justify-between">
                                <span class="text-slate-400 font-medium">Telepon</span>
                                <span class="text-slate-700 font-semibold">{{ ($sidebarMeta['display_phone'] ?? $user->phone) ?: '-' }}</span>
                            </div>
                            <div class="flex items-center justify-between">
                                <span class="text-slate-400 font-medium">ID Akun</span>
                                <span class="text-slate-700 font-mono font-semibold">#USR-{{ str_pad((string)$user->id, 4, '0', STR_PAD_LEFT) }}</span>
                            </div>
                            <div class="flex items-center justify-between">
                                <span class="text-slate-400 font-medium">Terdaftar Sejak</span>
                                <span class="text-slate-700 font-semibold">{{ $user->created_at ? $user->created_at->format('d M Y') : '-' }}</span>
                            </div>

                            @if($user->isDoctor() && $user->doctor)
                                <div class="pt-3 border-t border-slate-100">
                                    <span class="block text-[11px] font-bold text-[#012D68] uppercase tracking-wider mb-2">Informasi Dokter Praktik</span>
                                    <div class="space-y-1.5 text-[11.5px]">
                                        <div class="flex justify-between"><span class="text-slate-400">Poli / Spesialisasi</span><span class="font-semibold text-slate-800">{{ $doctorSpecialtyLabel }}</span></div>
                                        <div class="flex justify-between"><span class="text-slate-400">Biaya Konsultasi</span><span class="font-semibold text-emerald-700">{{ $user->doctor->price }}</span></div>
                                        <div class="flex justify-between"><span class="text-slate-400">Jam Praktik</span><span class="font-semibold text-slate-800">{{ $user->doctor->availability }}</span></div>
                                    </div>
                                </div>
                            @endif

                            @if($user->isUser() && $user->patient)
                                <div class="pt-3 border-t border-slate-100">
                                    <span class="block text-[11px] font-bold text-[#012D68] uppercase tracking-wider mb-2">Rekam Medis Pasien</span>
                                    <div class="space-y-1.5 text-[11.5px]">
                                        <div class="flex justify-between"><span class="text-slate-400">No. Rekam Medis (MRN)</span><span class="font-mono font-bold text-blue-800">{{ $user->patient->mrn }}</span></div>
                                        <div class="flex justify-between"><span class="text-slate-400">Jenis Kelamin</span><span class="font-semibold text-slate-800">{{ $user->patient->gender ?: '-' }}</span></div>
                                    </div>
                                </div>
                            @endif
                        </div>

                    </div>

                    <!-- RIGHT COLUMN: Profile Edit & Password Forms -->
                    <div class="lg:col-span-8 space-y-8">
                        
                        <!-- CARD 1: Edit Profile Information -->
                        <div class="bg-white rounded-2xl border border-slate-200 p-6 sm:p-7 shadow-xs">
                            <div class="flex items-center gap-2.5 pb-5 border-b border-slate-100">
                                <div class="w-8 h-8 rounded-lg bg-blue-50 text-[#012D68] flex items-center justify-center font-bold">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                    </svg>
                                </div>
                                <div>
                                    <h3 class="text-base font-bold text-slate-900">Ubah Informasi Pribadi</h3>
                                    <p class="text-xs text-slate-500">Perbarui biodata akun Anda. Role dan ID akun bersifat permanen.</p>
                                </div>
                            </div>

                            <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data" class="mt-6 space-y-5">
                                @csrf
                                @method('PUT')

                                <!-- Photo Profile Upload -->
                                <div>
                                    <label class="block text-xs font-semibold text-slate-700 mb-1.5">Unggah Foto Profil Baru</label>
                                    <div class="flex items-center gap-4">
                                        <input type="file" id="avatar" name="avatar" accept="image/jpeg,image/png,image/jpg,image/webp"
                                            class="block w-full text-xs text-slate-500 file:mr-4 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-[#012D68] file:text-white hover:file:bg-[#023E8A] file:cursor-pointer transition-colors border border-slate-200 rounded-xl p-1.5 focus:outline-none">
                                    </div>
                                    <p class="text-[11px] text-slate-400 mt-1">Format: JPG, PNG, WEBP. Maksimal 2MB.</p>
                                </div>

                                <!-- Name & Username -->
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                    <div>
                                        <label for="name" class="block text-xs font-semibold text-slate-700 mb-1">
                                            Nama Lengkap <span class="text-rose-500">*</span>
                                        </label>
                                        <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}" required
                                            class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs text-slate-900 focus:border-[#012D68] focus:ring-2 focus:ring-blue-100 outline-none transition-all">
                                    </div>
                                    <div>
                                        <label for="username" class="block text-xs font-semibold text-slate-700 mb-1">
                                            Nama Pengguna
                                        </label>
                                        <input type="text" id="username" name="username" value="{{ old('username', $user->username) }}" placeholder="Contoh: rina_anggraini"
                                            class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs text-slate-900 focus:border-[#012D68] focus:ring-2 focus:ring-blue-100 outline-none transition-all">
                                    </div>
                                </div>

                                <!-- Email & Phone -->
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                    <div>
                                        <label for="email" class="block text-xs font-semibold text-slate-700 mb-1">
                                            Alamat Email <span class="text-rose-500">*</span>
                                        </label>
                                        <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}" required
                                            class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs text-slate-900 focus:border-[#012D68] focus:ring-2 focus:ring-blue-100 outline-none transition-all">
                                    </div>
                                    <div>
                                        <label for="phone" class="block text-xs font-semibold text-slate-700 mb-1">
                                            Nomor Telepon / WhatsApp
                                        </label>
                                        <input type="text" id="phone" name="phone" value="{{ old('phone', $sidebarMeta['display_phone'] ?? $user->phone) }}" placeholder="Contoh: +62 812-3456-7890"
                                            class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs text-slate-900 focus:border-[#012D68] focus:ring-2 focus:ring-blue-100 outline-none transition-all">
                                    </div>
                                </div>

                                <!-- Domisili / Alamat (API Wilayah Indonesia - EMSIFA) -->
                                <div class="p-4 rounded-2xl bg-sky-50/50 border border-sky-100 space-y-3" id="wilayah-picker"
                                    data-provinces-url="{{ route('api.v1.wilayah.provinces') }}"
                                    data-regencies-url="{{ url('/api/v1/wilayah/regencies') }}"
                                    data-districts-url="{{ url('/api/v1/wilayah/districts') }}"
                                    data-villages-url="{{ url('/api/v1/wilayah/villages') }}">
                                    <div class="flex items-center justify-between gap-2">
                                        <span class="text-xs font-bold text-[#012D68]">Domisili &amp; Alamat Lengkap</span>
                                        <span class="text-[10px] font-semibold px-2 py-0.5 rounded-full bg-white text-[#0891B2] border border-cyan-200">API Wilayah Indonesia (EMSIFA)</span>
                                    </div>
                                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                        <div>
                                            <label for="wilayah-province" class="block text-[11px] font-semibold text-slate-600 mb-1">Provinsi</label>
                                            <select id="wilayah-province" class="w-full px-3 py-2 rounded-xl border border-slate-200 bg-white text-xs text-slate-900 focus:border-[#012D68] outline-none">
                                                <option value="">Memuat provinsi...</option>
                                            </select>
                                        </div>
                                        <div>
                                            <label for="wilayah-regency" class="block text-[11px] font-semibold text-slate-600 mb-1">Kabupaten / Kota</label>
                                            <select id="wilayah-regency" disabled class="w-full px-3 py-2 rounded-xl border border-slate-200 bg-white text-xs text-slate-900 focus:border-[#012D68] outline-none disabled:bg-slate-100 disabled:text-slate-400">
                                                <option value="">Pilih provinsi dulu</option>
                                            </select>
                                        </div>
                                        <div>
                                            <label for="wilayah-district" class="block text-[11px] font-semibold text-slate-600 mb-1">Kecamatan</label>
                                            <select id="wilayah-district" disabled class="w-full px-3 py-2 rounded-xl border border-slate-200 bg-white text-xs text-slate-900 focus:border-[#012D68] outline-none disabled:bg-slate-100 disabled:text-slate-400">
                                                <option value="">Pilih kab/kota dulu</option>
                                            </select>
                                        </div>
                                        <div>
                                            <label for="wilayah-village" class="block text-[11px] font-semibold text-slate-600 mb-1">Kelurahan / Desa</label>
                                            <select id="wilayah-village" disabled class="w-full px-3 py-2 rounded-xl border border-slate-200 bg-white text-xs text-slate-900 focus:border-[#012D68] outline-none disabled:bg-slate-100 disabled:text-slate-400">
                                                <option value="">Pilih kecamatan dulu</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div>
                                        <label for="address-detail" class="block text-[11px] font-semibold text-slate-600 mb-1">Detail Jalan / No. Rumah</label>
                                        <input type="text" id="address-detail" placeholder="Contoh: Jl. Sudirman No. 12, RT 01/RW 02"
                                            class="w-full px-3 py-2 rounded-xl border border-slate-200 bg-white text-xs text-slate-900 focus:border-[#012D68] outline-none">
                                    </div>
                                    <div>
                                        <label for="address-full" class="block text-[11px] font-semibold text-slate-600 mb-1">Alamat Tersimpan</label>
                                        <input type="text" id="address-full" name="address" value="{{ old('address', $user->patient?->address ?? '') }}" placeholder="Alamat otomatis terisi dari pilihan wilayah di atas"
                                            class="w-full px-3 py-2 rounded-xl border border-slate-200 bg-white text-xs text-slate-700 focus:border-[#012D68] outline-none">
                                    </div>
                                </div>

                                <!-- Read-only Security Fields (Role & Account ID) -->
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 bg-slate-50 p-4 rounded-xl border border-slate-100">
                                    <div>
                                        <label class="block text-xs font-semibold text-slate-500 mb-1 flex items-center gap-1">
                                            <span>Hak Akses / Peran</span>
                                            <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                                        </label>
                                        <input type="text" value="{{ $roleFull }}" disabled
                                            class="w-full px-3.5 py-2 rounded-xl bg-slate-100 border border-slate-200 text-xs text-slate-500 font-semibold cursor-not-allowed">
                                        <p class="text-[10.5px] text-slate-400 mt-1">Peran akun dikelola otomatis oleh sistem.</p>
                                    </div>
                                    <div>
                                        <label class="block text-xs font-semibold text-slate-500 mb-1 flex items-center gap-1">
                                            <span>ID Akun</span>
                                            <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                                        </label>
                                        <input type="text" value="#USR-{{ str_pad((string)$user->id, 4, '0', STR_PAD_LEFT) }}" disabled
                                            class="w-full px-3.5 py-2 rounded-xl bg-slate-100 border border-slate-200 text-xs text-slate-500 font-mono font-semibold cursor-not-allowed">
                                        <p class="text-[10.5px] text-slate-400 mt-1">ID unik akun tidak dapat diubah.</p>
                                    </div>
                                </div>

                                <div class="flex justify-end pt-2">
                                    <button type="submit" class="px-6 py-2.5 rounded-xl bg-[#012D68] hover:bg-[#023E8A] active:bg-[#001F4D] text-white text-xs font-bold transition-all shadow-sm flex items-center gap-2">
                                        <span>Simpan Perubahan Profil</span>
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                                        </svg>
                                    </button>
                                </div>
                            </form>
                        </div>

                        <!-- CARD 2: Change Password -->
                        <div class="bg-white rounded-2xl border border-slate-200 p-6 sm:p-7 shadow-xs">
                            <div class="flex items-center gap-2.5 pb-5 border-b border-slate-100">
                                <div class="w-8 h-8 rounded-lg bg-amber-50 text-amber-700 flex items-center justify-center font-bold">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                                    </svg>
                                </div>
                                <div>
                                    <h3 class="text-base font-bold text-slate-900">Ubah Kata Sandi</h3>
                                    <p class="text-xs text-slate-500">Gunakan kata sandi kuat minimal 8 karakter demi keamanan akun Anda.</p>
                                </div>
                            </div>

                            <form action="{{ route('profile.password') }}" method="POST" class="mt-6 space-y-4">
                                @csrf
                                @method('PUT')

                                <div>
                                    <label for="current_password" class="block text-xs font-semibold text-slate-700 mb-1">
                                        Kata Sandi Lama <span class="text-rose-500">*</span>
                                    </label>
                                    <input type="password" id="current_password" name="current_password" required placeholder="Masukkan kata sandi saat ini"
                                        class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs text-slate-900 focus:border-[#012D68] focus:ring-2 focus:ring-blue-100 outline-none transition-all">
                                </div>

                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                    <div>
                                        <label for="password" class="block text-xs font-semibold text-slate-700 mb-1">
                                            Kata Sandi Baru <span class="text-rose-500">*</span>
                                        </label>
                                        <input type="password" id="password" name="password" required placeholder="Minimal 8 karakter"
                                            class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs text-slate-900 focus:border-[#012D68] focus:ring-2 focus:ring-blue-100 outline-none transition-all">
                                    </div>
                                    <div>
                                        <label for="password_confirmation" class="block text-xs font-semibold text-slate-700 mb-1">
                                            Konfirmasi Kata Sandi Baru <span class="text-rose-500">*</span>
                                        </label>
                                        <input type="password" id="password_confirmation" name="password_confirmation" required placeholder="Ulangi kata sandi baru"
                                            class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs text-slate-900 focus:border-[#012D68] focus:ring-2 focus:ring-blue-100 outline-none transition-all">
                                    </div>
                                </div>

                                <div class="flex justify-end pt-2">
                                    <button type="submit" class="px-6 py-2.5 rounded-xl bg-amber-600 hover:bg-amber-700 active:bg-amber-800 text-white text-xs font-bold transition-all shadow-sm flex items-center gap-2">
                                        <span>Perbarui Kata Sandi</span>
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                                        </svg>
                                    </button>
                                </div>
                            </form>
                        </div>

                    </div>
                </div>
            </main>

            <!-- Footer -->
            <footer class="bg-white border-t border-slate-200 py-6 mt-12 text-center text-xs text-slate-400">
                <p>&copy; {{ date('Y') }} Klinik Maristella. Sistem Informasi Manajemen Klinik &amp; Rekam Medis Elektronik.</p>
            </footer>

        </div>
    </div>

    <!-- Mobile Floating Bottom Navigation -->
    <nav class="floating-bottom-nav" aria-label="Navigasi Mobile">
        @if($user->isAdmin())
            <a href="{{ route('admin.calendar') }}" title="Jadwal Dokter"><svg><use href="#i-cal"/></svg></a>
            <a href="{{ route('admin.dashboard') }}" title="Riwayat Pembayaran"><svg><use href="#i-bill"/></svg></a>
            <a href="{{ route('admin.doctors.index') }}" title="Manajemen Dokter"><svg><use href="#i-doctor"/></svg></a>
            <a href="{{ route('profile.edit') }}" class="active" title="Profil Saya"><svg><use href="#i-gear"/></svg></a>
        @elseif($user->isApoteker())
            <a href="{{ route('apoteker.dashboard', ['tab' => 'informasi']) }}" title="Informasi Obat"><svg><use href="#i-pill"/></svg></a>
            <a href="{{ route('apoteker.dashboard', ['tab' => 'resep']) }}" title="Resep Pasien"><svg><use href="#i-doc"/></svg></a>
            <a href="{{ route('apoteker.dashboard', ['tab' => 'laporan']) }}" title="Laporan &amp; Riwayat"><svg><use href="#i-stats"/></svg></a>
            <a href="{{ route('profile.edit') }}" class="active" title="Profil Saya"><svg><use href="#i-gear"/></svg></a>
        @elseif($user->isDoctor())
            <a href="{{ route('doctor.dashboard', ['menu' => 'exam']) }}" title="Pemeriksaan"><svg><use href="#i-exam"/></svg></a>
            <a href="{{ route('doctor.dashboard', ['menu' => 'patients']) }}" title="Riwayat Pasien"><svg><use href="#i-users"/></svg></a>
            <a href="{{ route('doctor.dashboard', ['menu' => 'schedule']) }}" title="Jadwal &amp; Kalender"><svg><use href="#i-cal"/></svg></a>
            <a href="{{ route('doctor.dashboard', ['menu' => 'leave']) }}" title="Izin Praktik"><svg><use href="#i-leave"/></svg></a>
            <a href="{{ route('doctor.dashboard', ['menu' => 'stats']) }}" title="Statistik Medis"><svg><use href="#i-stats"/></svg></a>
            <a href="{{ route('profile.edit') }}" class="active" title="Profil Saya"><svg><use href="#i-profile"/></svg></a>
        @else
            <a href="{{ route('patient.dashboard') }}" title="Beranda"><svg><use href="#i-home"/></svg></a>
            <a href="{{ route('calendar') }}" title="Jadwal Dokter"><svg><use href="#i-cal"/></svg></a>
            <a href="{{ route('rekam-medis') }}" title="Rekam Medis"><svg><use href="#i-doc"/></svg></a>
            <a href="{{ route('profile.edit') }}" class="active" title="Profil Saya"><svg><use href="#i-gear"/></svg></a>
        @endif
    </nav>

    <!-- Image Preview Script -->
    <script>
        document.getElementById('avatar')?.addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(evt) {
                    const img = document.getElementById('avatar-preview-img');
                    const initials = document.getElementById('avatar-preview-initials');
                    if (img) {
                        img.src = evt.target.result;
                        img.classList.remove('hidden');
                    }
                    if (initials) {
                        initials.classList.add('hidden');
                    }
                }
                reader.readAsDataURL(file);
            }
        });

        // Cascading Indonesian Regions (EMSIFA API)
        (function () {
            const picker = document.getElementById('wilayah-picker');
            if (!picker) return;

            const selProv = document.getElementById('wilayah-province');
            const selReg = document.getElementById('wilayah-regency');
            const selDist = document.getElementById('wilayah-district');
            const selVill = document.getElementById('wilayah-village');
            const inpDetail = document.getElementById('address-detail');
            const inpFull = document.getElementById('address-full');

            function selectedText(selectEl) {
                const opt = selectEl.options[selectEl.selectedIndex];
                return opt && opt.value ? opt.textContent.trim() : '';
            }

            function syncFullAddress() {
                const parts = [
                    inpDetail.value.trim(),
                    selectedText(selVill) ? 'Kel. ' + selectedText(selVill) : '',
                    selectedText(selDist) ? 'Kec. ' + selectedText(selDist) : '',
                    selectedText(selReg),
                    selectedText(selProv),
                ].filter(Boolean);

                if (parts.length > 0) {
                    inpFull.value = parts.join(', ');
                }
            }

            async function loadOptions(url, selectEl, placeholder) {
                selectEl.disabled = true;
                selectEl.innerHTML = `<option value="">Memuat...</option>`;
                try {
                    const res = await fetch(url, { headers: { 'Accept': 'application/json' } });
                    const json = await res.json();
                    const items = Array.isArray(json.data) ? json.data : [];
                    selectEl.innerHTML = `<option value="">${placeholder}</option>`;
                    items.forEach(item => {
                        const opt = document.createElement('option');
                        opt.value = item.id;
                        opt.textContent = item.name;
                        selectEl.appendChild(opt);
                    });
                    selectEl.disabled = false;
                } catch (_) {
                    selectEl.innerHTML = `<option value="">Gagal memuat data</option>`;
                }
            }

            loadOptions(picker.dataset.provincesUrl, selProv, '-- Pilih Provinsi --');

            selProv.addEventListener('change', () => {
                selReg.innerHTML = '<option value="">Pilih kab/kota</option>';
                selDist.innerHTML = '<option value="">Pilih kab/kota dulu</option>';
                selVill.innerHTML = '<option value="">Pilih kecamatan dulu</option>';
                selReg.disabled = true;
                selDist.disabled = true;
                selVill.disabled = true;
                if (selProv.value) {
                    loadOptions(`${picker.dataset.regenciesUrl}/${selProv.value}`, selReg, '-- Pilih Kab/Kota --');
                }
                syncFullAddress();
            });

            selReg.addEventListener('change', () => {
                selDist.innerHTML = '<option value="">Pilih kecamatan</option>';
                selVill.innerHTML = '<option value="">Pilih kecamatan dulu</option>';
                selDist.disabled = true;
                selVill.disabled = true;
                if (selReg.value) {
                    loadOptions(`${picker.dataset.districtsUrl}/${selReg.value}`, selDist, '-- Pilih Kecamatan --');
                }
                syncFullAddress();
            });

            selDist.addEventListener('change', () => {
                selVill.innerHTML = '<option value="">Pilih kelurahan</option>';
                selVill.disabled = true;
                if (selDist.value) {
                    loadOptions(`${picker.dataset.villagesUrl}/${selDist.value}`, selVill, '-- Pilih Kelurahan/Desa --');
                }
                syncFullAddress();
            });

            selVill.addEventListener('change', syncFullAddress);
            inpDetail.addEventListener('input', syncFullAddress);
        })();
    </script>
</body>
</html>
