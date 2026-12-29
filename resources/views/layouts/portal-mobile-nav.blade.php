@php
    $authUser = auth()->user();
    $resolvedRole = $portalRole ?? ($authUser?->isAdmin() ? 'admin' : ($authUser?->isDoctor() ? 'doctor' : ($authUser?->isApoteker() ? 'apoteker' : 'patient')));
    $activeKey = $activeNav ?? '';
    $isSpaDoctor = !empty($spaDoctor);
    $isSpaApoteker = !empty($spaApoteker);
    $showDoctorWaiting = (int) ($doctorMeta['waiting'] ?? 0);
    $showResepBadge = (int) ($apotekerMeta['resep_count'] ?? 0);
@endphp

@once
<svg width="0" height="0" style="position:absolute;width:0;height:0;overflow:hidden;" aria-hidden="true">
    <defs>
        <symbol id="kmm-home" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M3 10.5 12 3l9 7.5V20a1 1 0 0 1-1 1h-5v-6.5h-6V21H4a1 1 0 0 1-1-1z"/></symbol>
        <symbol id="kmm-cal" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4.5" width="18" height="17" rx="2.5"/><path d="M16 2.5v4M8 2.5v4M3 10h18"/></symbol>
        <symbol id="kmm-doc" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2.5H6a2 2 0 0 0-2 2v15a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8.5z"/><path d="M14 2.5v6h6M8.5 13.5h7M8.5 17.5h4.5"/></symbol>
        <symbol id="kmm-user" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="8" r="3.8"/><path d="M4.5 20.5a7.5 7.5 0 0 1 15 0"/></symbol>
        <symbol id="kmm-bill" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><rect x="2.5" y="5" width="19" height="14" rx="2.5"/><path d="M2.5 10h19M7 15h3"/></symbol>
        <symbol id="kmm-doctor" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M15.5 20.5v-2a3.5 3.5 0 0 0-3.5-3.5H6.5A3.5 3.5 0 0 0 3 18.5v2"/><circle cx="9.25" cy="7.5" r="3.5"/><path d="M19 8v6M16 11h6"/></symbol>
        <symbol id="kmm-pill" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="m10.5 20.5 10-10a4.95 4.95 0 1 0-7-7l-10 10a4.95 4.95 0 1 0 7 7Z"/><path d="m8.5 8.5 7 7"/></symbol>
        <symbol id="kmm-exam" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M9 5H7a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2h-2"/><rect x="9" y="3" width="6" height="4" rx="1"/><path d="m9 14 2 2 4-4"/></symbol>
        <symbol id="kmm-users" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M16 20v-1.5a3.5 3.5 0 0 0-3.5-3.5h-5A3.5 3.5 0 0 0 4 18.5V20"/><circle cx="10" cy="8" r="3.2"/><path d="M20 20v-1.5a3 3 0 0 0-2.2-2.9M16.5 5.2a3.2 3.2 0 0 1 0 5.6"/></symbol>
        <symbol id="kmm-leave" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="8.5"/><path d="M6 6l12 12"/></symbol>
        <symbol id="kmm-stats" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M18 20V10M12 20V4M6 20v-6"/></symbol>
    </defs>
</svg>

<style>
    .km-mobile-nav-wrap {
        display: none;
    }

    @media (max-width: 960px) {
        .km-mobile-nav-wrap {
            display: flex;
            justify-content: center;
            position: fixed;
            left: 0;
            right: 0;
            bottom: 0;
            padding: 8px 12px calc(10px + env(safe-area-inset-bottom, 0px));
            z-index: 45;
            pointer-events: none;
            background: linear-gradient(180deg, rgba(244, 247, 251, 0) 0%, rgba(244, 247, 251, 0.88) 60%, rgba(244, 247, 251, 0.96) 100%);
        }
        html[data-theme="dark"] .km-mobile-nav-wrap {
            background: linear-gradient(180deg, rgba(10, 20, 36, 0) 0%, rgba(10, 20, 36, 0.88) 60%, rgba(10, 20, 36, 0.96) 100%);
        }
        .km-mobile-nav {
            pointer-events: auto;
            width: 100%;
            max-width: 430px;
            display: grid;
            grid-auto-flow: column;
            grid-auto-columns: 1fr;
            align-items: stretch;
            gap: 4px;
            padding: 6px;
            border-radius: 22px;
            background: rgba(255, 255, 255, 0.94);
            backdrop-filter: blur(18px) saturate(180%);
            -webkit-backdrop-filter: blur(18px) saturate(180%);
            border: 1px solid rgba(220, 228, 238, 0.95);
            box-shadow: 0 12px 32px -8px rgba(1, 45, 104, 0.22), 0 2px 6px rgba(15, 23, 42, 0.06);
            font-family: "Plus Jakarta Sans", "Inter", system-ui, -apple-system, sans-serif;
        }
        html[data-theme="dark"] .km-mobile-nav {
            background: rgba(16, 30, 53, 0.94);
            border-color: rgba(51, 65, 85, 0.85);
            box-shadow: 0 16px 36px -8px rgba(0, 0, 0, 0.6);
        }
        .km-mobile-nav-item {
            position: relative;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 3px;
            min-height: 48px;
            padding: 6px 4px;
            border-radius: 16px;
            color: #4E5E73;
            text-decoration: none;
            background: transparent;
            border: 0;
            cursor: pointer;
            font-family: inherit;
            font-size: 10.5px;
            font-weight: 600;
            line-height: 1.1;
            letter-spacing: -0.01em;
            white-space: nowrap;
            -webkit-tap-highlight-color: transparent;
            touch-action: manipulation;
            transition: background-color 0.16s ease, color 0.16s ease;
        }
        html[data-theme="dark"] .km-mobile-nav-item {
            color: #9DB2B5;
        }
        .km-mobile-nav-item:active {
            opacity: 0.78;
        }
        .km-mobile-nav-item svg {
            width: 20px;
            height: 20px;
            flex-shrink: 0;
            stroke: currentColor;
            fill: none;
            display: block;
        }
        .km-mobile-nav-item.active {
            background: #012D68;
            color: #ffffff;
            box-shadow: 0 4px 12px -2px rgba(1, 45, 104, 0.38);
            font-weight: 700;
        }
        html[data-theme="dark"] .km-mobile-nav-item.active {
            background: #1D4ED8;
            color: #ffffff;
        }
        .km-mobile-nav-badge {
            position: absolute;
            top: 4px;
            right: calc(50% - 17px);
            min-width: 16px;
            height: 16px;
            padding: 0 4px;
            border-radius: 999px;
            background: #DC2626;
            color: #ffffff;
            font-size: 9.5px;
            font-weight: 800;
            line-height: 16px;
            text-align: center;
            border: 1.5px solid #ffffff;
            font-variant-numeric: tabular-nums;
        }
        .km-mobile-nav-item.active .km-mobile-nav-badge {
            border-color: #012D68;
        }
        .km-mobile-nav-item:focus-visible {
            outline: 2px solid #0E7C90;
            outline-offset: 2px;
        }
        @media (prefers-reduced-transparency: reduce) {
            .km-mobile-nav {
                backdrop-filter: none;
                -webkit-backdrop-filter: none;
                background: #ffffff;
            }
            html[data-theme="dark"] .km-mobile-nav {
                background: #101E35;
            }
        }
        @media (prefers-reduced-motion: reduce) {
            .km-mobile-nav-item {
                transition: none;
            }
        }
    }

    @media print {
        .km-mobile-nav-wrap {
            display: none !important;
        }
    }
</style>
@endonce

<div class="km-mobile-nav-wrap">
    @if($resolvedRole === 'admin')
        <nav class="km-mobile-nav" aria-label="Navigasi Portal Admin">
            <a href="{{ route('admin.calendar') }}" class="km-mobile-nav-item {{ $activeKey === 'calendar' ? 'active' : '' }}" @if($activeKey === 'calendar') aria-current="page" @endif>
                <svg aria-hidden="true"><use href="#kmm-cal"/></svg>
                <span>Jadwal</span>
            </a>
            <a href="{{ route('admin.dashboard') }}" class="km-mobile-nav-item {{ $activeKey === 'dashboard' ? 'active' : '' }}" @if($activeKey === 'dashboard') aria-current="page" @endif>
                <svg aria-hidden="true"><use href="#kmm-bill"/></svg>
                <span>Kasir</span>
            </a>
            <a href="{{ route('admin.doctors.index') }}" class="km-mobile-nav-item {{ $activeKey === 'doctors' ? 'active' : '' }}" @if($activeKey === 'doctors') aria-current="page" @endif>
                <svg aria-hidden="true"><use href="#kmm-doctor"/></svg>
                <span>Dokter</span>
            </a>
            <a href="{{ route('profile.edit') }}" class="km-mobile-nav-item {{ $activeKey === 'profile' ? 'active' : '' }}" @if($activeKey === 'profile') aria-current="page" @endif>
                <svg aria-hidden="true"><use href="#kmm-user"/></svg>
                <span>Profil</span>
            </a>
        </nav>
    @elseif($resolvedRole === 'doctor')
        <nav class="km-mobile-nav" aria-label="Navigasi Portal Dokter">
            @if($isSpaDoctor)
                <button type="button" id="m-doc-nav-exam" onclick="switchDoctorMenu('exam')" class="km-mobile-nav-item doc-mobile-link {{ $activeKey === 'exam' ? 'active' : '' }}" @if($activeKey === 'exam') aria-current="page" @endif>
                    <svg aria-hidden="true"><use href="#kmm-exam"/></svg>
                    <span>Periksa</span>
                    @if($showDoctorWaiting > 0)
                        <span class="km-mobile-nav-badge">{{ $showDoctorWaiting }}</span>
                    @endif
                </button>
                <button type="button" id="m-doc-nav-patients" onclick="switchDoctorMenu('patients')" class="km-mobile-nav-item doc-mobile-link {{ $activeKey === 'patients' ? 'active' : '' }}" @if($activeKey === 'patients') aria-current="page" @endif>
                    <svg aria-hidden="true"><use href="#kmm-users"/></svg>
                    <span>Pasien</span>
                </button>
                <button type="button" id="m-doc-nav-schedule" onclick="switchDoctorMenu('schedule')" class="km-mobile-nav-item doc-mobile-link {{ $activeKey === 'schedule' ? 'active' : '' }}" @if($activeKey === 'schedule') aria-current="page" @endif>
                    <svg aria-hidden="true"><use href="#kmm-cal"/></svg>
                    <span>Jadwal</span>
                </button>
                <button type="button" id="m-doc-nav-leave" onclick="switchDoctorMenu('leave')" class="km-mobile-nav-item doc-mobile-link {{ $activeKey === 'leave' ? 'active' : '' }}" @if($activeKey === 'leave') aria-current="page" @endif>
                    <svg aria-hidden="true"><use href="#kmm-leave"/></svg>
                    <span>Izin</span>
                </button>
                <button type="button" id="m-doc-nav-stats" onclick="switchDoctorMenu('stats')" class="km-mobile-nav-item doc-mobile-link {{ $activeKey === 'stats' ? 'active' : '' }}" @if($activeKey === 'stats') aria-current="page" @endif>
                    <svg aria-hidden="true"><use href="#kmm-stats"/></svg>
                    <span>Statistik</span>
                </button>
            @else
                <a href="{{ route('doctor.dashboard', ['menu' => 'exam']) }}" class="km-mobile-nav-item {{ $activeKey === 'exam' ? 'active' : '' }}">
                    <svg aria-hidden="true"><use href="#kmm-exam"/></svg>
                    <span>Periksa</span>
                </a>
                <a href="{{ route('doctor.dashboard', ['menu' => 'patients']) }}" class="km-mobile-nav-item {{ $activeKey === 'patients' ? 'active' : '' }}">
                    <svg aria-hidden="true"><use href="#kmm-users"/></svg>
                    <span>Pasien</span>
                </a>
                <a href="{{ route('doctor.dashboard', ['menu' => 'schedule']) }}" class="km-mobile-nav-item {{ $activeKey === 'schedule' ? 'active' : '' }}">
                    <svg aria-hidden="true"><use href="#kmm-cal"/></svg>
                    <span>Jadwal</span>
                </a>
                <a href="{{ route('doctor.dashboard', ['menu' => 'stats']) }}" class="km-mobile-nav-item {{ $activeKey === 'stats' ? 'active' : '' }}">
                    <svg aria-hidden="true"><use href="#kmm-stats"/></svg>
                    <span>Statistik</span>
                </a>
                <a href="{{ route('profile.edit') }}" class="km-mobile-nav-item {{ $activeKey === 'profile' ? 'active' : '' }}" @if($activeKey === 'profile') aria-current="page" @endif>
                    <svg aria-hidden="true"><use href="#kmm-user"/></svg>
                    <span>Profil</span>
                </a>
            @endif
        </nav>
    @elseif($resolvedRole === 'apoteker')
        <nav class="km-mobile-nav" aria-label="Navigasi Portal Apoteker">
            <a href="{{ route('apoteker.dashboard', ['tab' => 'informasi']) }}"
               class="km-mobile-nav-item {{ $activeKey === 'informasi' ? 'active' : '' }}"
               @if($isSpaApoteker) id="mNavInformasi" onclick="switchApotekerTab('informasi', event)" @endif
               @if($activeKey === 'informasi') aria-current="page" @endif>
                <svg aria-hidden="true"><use href="#kmm-pill"/></svg>
                <span>Obat</span>
            </a>
            <a href="{{ route('apoteker.dashboard', ['tab' => 'resep']) }}"
               class="km-mobile-nav-item {{ $activeKey === 'resep' ? 'active' : '' }}"
               @if($isSpaApoteker) id="mNavResep" onclick="switchApotekerTab('resep', event)" @endif
               @if($activeKey === 'resep') aria-current="page" @endif>
                <svg aria-hidden="true"><use href="#kmm-doc"/></svg>
                <span>Resep</span>
                <span class="km-mobile-nav-badge" @if($isSpaApoteker) id="mResepCountBadge" @endif style="{{ $showResepBadge > 0 ? '' : 'display:none;' }}">{{ $showResepBadge }}</span>
            </a>
            <a href="{{ route('apoteker.dashboard', ['tab' => 'laporan']) }}"
               class="km-mobile-nav-item {{ $activeKey === 'laporan' ? 'active' : '' }}"
               @if($isSpaApoteker) id="mNavLaporan" onclick="switchApotekerTab('laporan', event)" @endif
               @if($activeKey === 'laporan') aria-current="page" @endif>
                <svg aria-hidden="true"><use href="#kmm-stats"/></svg>
                <span>Laporan</span>
            </a>
            <a href="{{ route('profile.edit') }}" class="km-mobile-nav-item {{ $activeKey === 'profile' ? 'active' : '' }}" @if($activeKey === 'profile') aria-current="page" @endif>
                <svg aria-hidden="true"><use href="#kmm-user"/></svg>
                <span>Profil</span>
            </a>
        </nav>
    @else
        <nav class="km-mobile-nav" aria-label="Navigasi Portal Pasien">
            <a href="{{ route('patient.dashboard') }}" class="km-mobile-nav-item {{ $activeKey === 'home' ? 'active' : '' }}" @if($activeKey === 'home') aria-current="page" @endif>
                <svg aria-hidden="true"><use href="#kmm-home"/></svg>
                <span>Beranda</span>
            </a>
            <a href="{{ route('calendar') }}" class="km-mobile-nav-item {{ $activeKey === 'calendar' ? 'active' : '' }}" @if($activeKey === 'calendar') aria-current="page" @endif>
                <svg aria-hidden="true"><use href="#kmm-cal"/></svg>
                <span>Jadwal</span>
            </a>
            <a href="{{ route('rekam-medis') }}" class="km-mobile-nav-item {{ $activeKey === 'rekam-medis' ? 'active' : '' }}" @if($activeKey === 'rekam-medis') aria-current="page" @endif>
                <svg aria-hidden="true"><use href="#kmm-doc"/></svg>
                <span>Rekam</span>
            </a>
            <a href="{{ route('profile.edit') }}" class="km-mobile-nav-item {{ $activeKey === 'profile' ? 'active' : '' }}" @if($activeKey === 'profile') aria-current="page" @endif>
                <svg aria-hidden="true"><use href="#kmm-user"/></svg>
                <span>Profil</span>
            </a>
        </nav>
    @endif
</div>
