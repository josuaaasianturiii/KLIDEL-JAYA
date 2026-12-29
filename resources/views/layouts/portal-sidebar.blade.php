@php
    $authUser = auth()->user();
    $resolvedRole = $portalRole ?? ($authUser?->isAdmin() ? 'admin' : ($authUser?->isDoctor() ? 'doctor' : ($authUser?->isApoteker() ? 'apoteker' : 'patient')));
    $activeKey = $activeNav ?? '';
    $isDualCalendar = !empty($dualCalendarNav);
    $isSpaDoctor = !empty($spaDoctor);
    $isSpaApoteker = !empty($spaApoteker);
    $isCompactLg = !empty($compactOnLg);

    $sidebarUserData = $sidebarUser ?? [
        'name' => $authUser?->name ?? 'Pengguna',
        'initials' => $authUser?->initials ?? 'US',
        'avatar_url' => $authUser?->avatar_url ?? '',
        'is_logged_in' => auth()->check(),
        'is_admin' => $authUser?->isAdmin() ?? false,
        'is_doctor' => $authUser?->isDoctor() ?? false,
        'is_apoteker' => $authUser?->isApoteker() ?? false,
    ];

    $roleBadgeMap = [
        'admin' => 'ADMIN',
        'doctor' => 'DOKTER',
        'apoteker' => 'APOTEKER',
        'patient' => 'PASIEN',
    ];
    $badgeText = $roleBadgeMap[$resolvedRole] ?? 'PASIEN';

    $roleSubtitleMap = [
        'admin' => 'Administrator',
        'doctor' => $doctorMeta['specialty'] ?? 'Dokter Spesialis',
        'apoteker' => 'Apoteker',
        'patient' => 'Pasien',
    ];
    $userSubtitle = $sidebarUserData['subtitle'] ?? ($roleSubtitleMap[$resolvedRole] ?? 'Pasien');

    $homeBrandUrl = match ($resolvedRole) {
        'admin' => route('admin.dashboard'),
        'doctor' => route('doctor.dashboard'),
        'apoteker' => route('apoteker.dashboard'),
        default => route('patient.dashboard'),
    };
@endphp

@once
<svg width="0" height="0" style="position:absolute;width:0;height:0;overflow:hidden;" aria-hidden="true">
    <defs>
        <symbol id="km-i-home" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.85" stroke-linecap="round" stroke-linejoin="round"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></symbol>
        <symbol id="km-i-cal" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.85" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></symbol>
        <symbol id="km-i-doc" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.85" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></symbol>
        <symbol id="km-i-bill" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.85" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="4" width="20" height="16" rx="2"/><line x1="2" y1="10" x2="22" y2="10"/><path d="M7 15h2M12 15h5"/></symbol>
        <symbol id="km-i-doctor" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.85" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M19 8v6M16 11h6"/></symbol>
        <symbol id="km-i-pill" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.85" stroke-linecap="round" stroke-linejoin="round"><path d="m10.5 20.5 10-10a4.95 4.95 0 1 0-7-7l-10 10a4.95 4.95 0 1 0 7 7Z"/><path d="m8.5 8.5 7 7"/></symbol>
        <symbol id="km-i-gear" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.85" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1 0 2.83 2 2 0 0 1-2.83 0l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-4 0v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83 0 2 2 0 0 1 0-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1 0-4h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 0-2.83 2 2 0 0 1 2.83 0l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 0 2 2 0 0 1 0 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1z"/></symbol>
        <symbol id="km-i-exam" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.85" stroke-linecap="round" stroke-linejoin="round"><path d="M9 5H7a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2h-2"/><rect x="9" y="3" width="6" height="4" rx="1"/><path d="m9 14 2 2 4-4"/></symbol>
        <symbol id="km-i-users" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.85" stroke-linecap="round" stroke-linejoin="round"><path d="M17 20h5v-2a3 3 0 0 0-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 0 1 5.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 0 1 9.288 0M15 7a3 3 0 1 1-6 0 3 3 0 0 1 6 0z"/></symbol>
        <symbol id="km-i-leave" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.85" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><line x1="5.636" y1="5.636" x2="18.364" y2="18.364"/></symbol>
        <symbol id="km-i-stats" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.85" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="20" x2="18" y2="10"/><line x1="12" y1="20" x2="12" y2="4"/><line x1="6" y1="20" x2="6" y2="14"/></symbol>
        <symbol id="km-i-profile" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.85" stroke-linecap="round" stroke-linejoin="round"><path d="M16 7a4 4 0 1 1-8 0 4 4 0 0 1 8 0zM12 14a7 7 0 0 0-7 7h14a7 7 0 0 0-7-7z"/></symbol>
        <symbol id="km-i-logout" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.85" stroke-linecap="round" stroke-linejoin="round"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></symbol>
        <symbol id="km-i-login" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.85" stroke-linecap="round" stroke-linejoin="round"><path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"/><polyline points="10 17 15 12 10 7"/><line x1="15" y1="12" x2="3" y2="12"/></symbol>
        <symbol id="km-i-shield" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.85" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></symbol>
    </defs>
</svg>

<style>
    .km-sidebar {
        width: 240px;
        flex-shrink: 0;
        background-color: #ffffff;
        border-right: 1px solid #e2e8f0;
        padding: 20px;
        display: flex;
        flex-direction: column;
        gap: 6px;
        position: sticky;
        top: 0;
        height: 100vh;
        box-sizing: border-box;
        z-index: 30;
        font-family: "Plus Jakarta Sans", "Inter", system-ui, -apple-system, sans-serif;
    }
    html[data-theme="dark"] .km-sidebar {
        background-color: var(--color-surface, #101E35);
        border-right-color: var(--color-border, #1E2D48);
    }
    .km-brand {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
        margin-bottom: 22px;
        padding: 0;
        min-height: 36px;
    }
    .km-brand-link {
        display: flex;
        align-items: center;
        gap: 8px;
        text-decoration: none;
        min-width: 0;
    }
    .km-brand-full {
        height: 36px;
        width: auto;
        max-width: 146px;
        object-fit: contain;
        display: block;
    }
    .km-brand-icon {
        height: 34px;
        width: 34px;
        object-fit: contain;
        display: none;
    }
    .km-role-badge {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 10px;
        font-weight: 800;
        background-color: #EFF6FF;
        color: #012D68;
        border: 1px solid #BFDBFE;
        border-radius: 6px;
        padding: 2px 7px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-left: auto;
        flex-shrink: 0;
        line-height: 1.4;
    }
    .km-nav {
        display: flex;
        flex-direction: column;
        gap: 4px;
        width: 100%;
    }
    .km-nav-item {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 10px 12px;
        border-radius: 12px;
        color: #475569;
        font-size: 13.5px;
        font-weight: 600;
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
        line-height: 1.35;
    }
    html[data-theme="dark"] .km-nav-item {
        color: var(--color-text-secondary, #9DB2B5);
    }
    .km-nav-item svg {
        width: 19px;
        height: 19px;
        stroke: currentColor;
        fill: none;
        flex-shrink: 0;
        color: #64748b;
        transition: color 0.15s ease;
    }
    .km-nav-item:hover {
        background-color: #EFF6FF;
        color: #012D68;
    }
    .km-nav-item:hover svg {
        color: #012D68;
    }
    .km-nav-item.active {
        background-color: #EFF6FF;
        color: #012D68;
        font-weight: 700;
    }
    .km-nav-item.active svg {
        color: #012D68;
    }
    html[data-theme="dark"] .km-nav-item:hover,
    html[data-theme="dark"] .km-nav-item.active {
        background-color: var(--color-primary-tint, #162644);
        color: #60A5FA;
    }
    html[data-theme="dark"] .km-nav-item:hover svg,
    html[data-theme="dark"] .km-nav-item.active svg {
        color: #60A5FA;
    }
    .km-active-indicator {
        display: none;
        position: absolute;
        left: -20px;
        top: 9px;
        bottom: 9px;
        width: 3.5px;
        border-radius: 0 4px 4px 0;
        background-color: #012D68;
    }
    .km-nav-item.active .km-active-indicator {
        display: block;
    }
    .km-nav-label {
        flex: 1;
        min-width: 0;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    .km-nav-badge {
        margin-left: auto;
        font-size: 10px;
        font-weight: 700;
        padding: 2px 7px;
        border-radius: 999px;
        line-height: 1.4;
        flex-shrink: 0;
    }
    .km-nav-badge--navy { background: #012D68; color: #ffffff; }
    .km-nav-badge--slate { background: #f1f5f9; color: #475569; }
    .km-nav-badge--blue { background: #eff6ff; color: #012D68; }
    .km-nav-badge--amber { background: #fef3c7; color: #92400e; }

    .km-nav-shortcut {
        margin-top: 6px;
        background-color: #faf5ff;
        color: #7e22ce;
    }
    .km-nav-shortcut svg { color: #7e22ce; }
    .km-nav-shortcut:hover { background-color: #f3e8ff; color: #6b21a8; }

    .km-nav-shortcut--doc {
        background-color: #eff6ff;
        color: #012D68;
    }
    .km-nav-shortcut--doc svg { color: #012D68; }

    .km-sidebar-spacer { flex: 1; }

    .km-sidebar-footer {
        padding-top: 14px;
        border-top: 1px solid #e2e8f0;
        display: flex;
        flex-direction: column;
        gap: 10px;
    }
    html[data-theme="dark"] .km-sidebar-footer {
        border-top-color: var(--color-border, #1E2D48);
    }

    .km-shift-box {
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 9px 12px;
        background: #f8fafc;
    }
    .km-shift-box b {
        display: block;
        font-family: 'JetBrains Mono', ui-monospace, monospace;
        font-size: 13.5px;
        font-weight: 800;
        color: #012D68;
        line-height: 1.3;
    }
    .km-shift-box span {
        display: block;
        font-size: 11px;
        color: #64748b;
        margin-top: 1px;
    }

    .km-user-card {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 10px;
        border-radius: 12px;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        text-decoration: none;
        transition: border-color 0.15s ease, background-color 0.15s ease;
    }
    .km-user-card:hover {
        border-color: #bfdbfe;
        background: #eff6ff;
    }
    html[data-theme="dark"] .km-user-card {
        background: rgba(15, 23, 42, 0.55);
        border-color: var(--color-border, #1E2D48);
    }
    .km-user-avatar {
        width: 36px;
        height: 36px;
        border-radius: 9999px;
        background: #012D68;
        color: #ffffff;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 12px;
        font-weight: 800;
        position: relative;
        flex-shrink: 0;
    }
    .km-user-avatar-inner {
        width: 100%;
        height: 100%;
        border-radius: 9999px;
        overflow: hidden;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .km-user-avatar img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        object-position: top;
        display: block;
    }
    .km-user-status {
        position: absolute;
        right: -1px;
        bottom: -1px;
        width: 10px;
        height: 10px;
        border-radius: 9999px;
        background: #10b981;
        border: 2px solid #ffffff;
    }
    .km-user-meta {
        min-width: 0;
        flex: 1;
    }
    .km-user-meta strong {
        display: block;
        font-size: 12px;
        font-weight: 700;
        color: #0f172a;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        line-height: 1.35;
    }
    html[data-theme="dark"] .km-user-meta strong {
        color: var(--color-text, #E8F1F1);
    }
    .km-user-meta small {
        display: block;
        font-size: 11px;
        color: #64748b;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        line-height: 1.35;
    }

    .km-logout-btn {
        width: 100%;
        height: 36px;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 0 12px;
        border-radius: 12px;
        border: 1px solid #fecdd3;
        background: #fff1f2;
        color: #be123c;
        font-size: 12.5px;
        font-weight: 600;
        cursor: pointer;
        transition: background-color 0.15s ease, border-color 0.15s ease;
        font-family: inherit;
    }
    .km-logout-btn:hover {
        background: #ffe4e6;
        border-color: #fda4af;
    }
    .km-logout-btn svg {
        width: 15px;
        height: 15px;
        flex-shrink: 0;
    }

    .km-login-btn {
        width: 100%;
        height: 38px;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 0 12px;
        border-radius: 12px;
        background: #012D68;
        color: #ffffff;
        font-size: 13px;
        font-weight: 700;
        text-decoration: none;
        transition: background-color 0.15s ease;
    }
    .km-login-btn:hover {
        background: #083E88;
    }
    .km-login-btn svg {
        width: 16px;
        height: 16px;
        flex-shrink: 0;
    }

    @media (max-width: 960px) {
        .km-sidebar:not(.km-compact-lg) {
            display: none !important;
        }
    }

    @media (min-width: 1024px) and (max-width: 1279px) {
        .km-sidebar.km-compact-lg {
            width: 72px;
            padding: 18px 12px;
            align-items: center;
        }
        .km-sidebar.km-compact-lg .km-brand {
            justify-content: center;
        }
        .km-sidebar.km-compact-lg .km-brand-full,
        .km-sidebar.km-compact-lg .km-role-badge,
        .km-sidebar.km-compact-lg .km-nav-label,
        .km-sidebar.km-compact-lg .km-nav-badge,
        .km-sidebar.km-compact-lg .km-user-meta,
        .km-sidebar.km-compact-lg .km-logout-label,
        .km-sidebar.km-compact-lg .km-shift-box {
            display: none;
        }
        .km-sidebar.km-compact-lg .km-brand-icon {
            display: block;
        }
        .km-sidebar.km-compact-lg .km-nav-item,
        .km-sidebar.km-compact-lg .km-user-card,
        .km-sidebar.km-compact-lg .km-logout-btn,
        .km-sidebar.km-compact-lg .km-login-btn {
            justify-content: center;
            padding: 10px;
        }
        .km-sidebar.km-compact-lg .km-active-indicator {
            display: none;
        }
    }
</style>
@endonce

<aside class="km-sidebar {{ $isCompactLg ? 'km-compact-lg' : '' }} {{ $asideClass ?? '' }}" aria-label="Sidebar navigasi portal">
    <div class="km-brand">
        <a href="{{ $homeBrandUrl }}" class="km-brand-link" title="Klinik Maristella">
            <img src="{{ asset('images/maristella-logo-horizontal.png') }}" alt="Klinik Maristella" class="km-brand-full" />
            @if($isCompactLg)
                <img src="{{ asset('images/maristella-icon.png') }}" alt="Klinik Maristella" class="km-brand-icon" />
            @endif
        </a>
        @if(!empty($sidebarUserData['is_logged_in']))
            <span class="km-role-badge" @if($isDualCalendar) id="sidebarRoleBadge" @endif>{{ $badgeText }}</span>
        @endif
    </div>

    {{-- 1. MENU ADMIN (atau Dual Admin on Calendar) --}}
    @if($resolvedRole === 'admin' || ($isDualCalendar && !empty($sidebarUserData['is_admin'])))
        @if($isDualCalendar)
            <div id="adminSidebarNav" style="{{ $resolvedRole === 'admin' ? 'display: block;' : 'display: none;' }}">
        @endif
        <nav class="km-nav" aria-label="Navigasi Administrator">
            <a href="{{ route('admin.calendar') }}" class="km-nav-item {{ $activeKey === 'calendar' ? 'active' : '' }}" @if($activeKey === 'calendar') aria-current="page" @endif title="Jadwal Dokter">
                <span class="km-active-indicator"></span>
                <svg><use href="#km-i-cal"/></svg>
                <span class="km-nav-label">Jadwal Dokter</span>
            </a>
            <a href="{{ route('admin.dashboard') }}" class="km-nav-item {{ $activeKey === 'dashboard' ? 'active' : '' }}" @if($activeKey === 'dashboard') aria-current="page" @endif title="Riwayat Pembayaran">
                <span class="km-active-indicator"></span>
                <svg><use href="#km-i-bill"/></svg>
                <span class="km-nav-label">Riwayat Pembayaran</span>
            </a>
            <a href="{{ route('admin.doctors.index') }}" class="km-nav-item {{ $activeKey === 'doctors' ? 'active' : '' }}" @if($activeKey === 'doctors') aria-current="page" @endif title="Manajemen Dokter">
                <span class="km-active-indicator"></span>
                <svg><use href="#km-i-doctor"/></svg>
                <span class="km-nav-label">Manajemen Dokter</span>
            </a>
            <a href="{{ route('admin.polis.index') }}" class="km-nav-item {{ $activeKey === 'polis' ? 'active' : '' }}" @if($activeKey === 'polis') aria-current="page" @endif title="Poliklinik">
                <span class="km-active-indicator"></span>
                <svg><use href="#km-i-shield"/></svg>
                <span class="km-nav-label">Poliklinik</span>
            </a>
            <a href="{{ route('admin.schedules.index') }}" class="km-nav-item {{ $activeKey === 'schedules' ? 'active' : '' }}" @if($activeKey === 'schedules') aria-current="page" @endif title="Jadwal Praktik">
                <span class="km-active-indicator"></span>
                <svg><use href="#km-i-exam"/></svg>
                <span class="km-nav-label">Jadwal Praktik</span>
            </a>
            <a href="{{ route('admin.patients.index') }}" class="km-nav-item {{ $activeKey === 'patients' ? 'active' : '' }}" @if($activeKey === 'patients') aria-current="page" @endif title="Data Pasien">
                <span class="km-active-indicator"></span>
                <svg><use href="#km-i-users"/></svg>
                <span class="km-nav-label">Data Pasien</span>
            </a>
            <a href="{{ route('profile.edit') }}" class="km-nav-item {{ $activeKey === 'profile' ? 'active' : '' }}" @if($activeKey === 'profile') aria-current="page" @endif title="Profil Saya">
                <span class="km-active-indicator"></span>
                <svg><use href="#km-i-gear"/></svg>
                <span class="km-nav-label">Profil Saya</span>
            </a>
        </nav>
        @if($isDualCalendar)
            </div>
        @endif
    @endif

    {{-- 2. MENU DOKTER --}}
    @if($resolvedRole === 'doctor')
        <nav class="km-nav" aria-label="Navigasi Dokter">
            @if($isSpaDoctor)
                <button type="button" onclick="switchDoctorMenu('exam')" id="doc-nav-exam" data-doc-menu="exam" class="km-nav-item doc-sidebar-link {{ $activeKey === 'exam' ? 'active' : '' }}" title="Pemeriksaan">
                    <span class="km-active-indicator doc-active-bar"></span>
                    <svg><use href="#km-i-exam"/></svg>
                    <span class="km-nav-label">Pemeriksaan</span>
                    @if(($doctorMeta['waiting'] ?? 0) > 0)
                        <span class="km-nav-badge km-nav-badge--navy">{{ $doctorMeta['waiting'] }}</span>
                    @endif
                </button>
                <button type="button" onclick="switchDoctorMenu('patients')" id="doc-nav-patients" data-doc-menu="patients" class="km-nav-item doc-sidebar-link {{ $activeKey === 'patients' ? 'active' : '' }}" title="Riwayat Pasien">
                    <span class="km-active-indicator doc-active-bar"></span>
                    <svg><use href="#km-i-users"/></svg>
                    <span class="km-nav-label">Riwayat Pasien</span>
                    <span class="km-nav-badge km-nav-badge--slate">{{ $doctorMeta['patients'] ?? 0 }}</span>
                </button>
                <button type="button" onclick="switchDoctorMenu('schedule')" id="doc-nav-schedule" data-doc-menu="schedule" class="km-nav-item doc-sidebar-link {{ $activeKey === 'schedule' ? 'active' : '' }}" title="Jadwal & Kalender">
                    <span class="km-active-indicator doc-active-bar"></span>
                    <svg><use href="#km-i-cal"/></svg>
                    <span class="km-nav-label">Jadwal &amp; Kalender</span>
                    @if(($doctorMeta['upcoming'] ?? 0) > 0)
                        <span class="km-nav-badge km-nav-badge--blue">{{ $doctorMeta['upcoming'] }}</span>
                    @endif
                </button>
                <button type="button" onclick="switchDoctorMenu('leave')" id="doc-nav-leave" data-doc-menu="leave" class="km-nav-item doc-sidebar-link {{ $activeKey === 'leave' ? 'active' : '' }}" title="Izin Praktik">
                    <span class="km-active-indicator doc-active-bar"></span>
                    <svg><use href="#km-i-leave"/></svg>
                    <span class="km-nav-label">Izin Praktik</span>
                    @if(($doctorMeta['leaves'] ?? 0) > 0)
                        <span class="km-nav-badge km-nav-badge--amber">{{ $doctorMeta['leaves'] }}</span>
                    @endif
                </button>
                <button type="button" onclick="switchDoctorMenu('stats')" id="doc-nav-stats" data-doc-menu="stats" class="km-nav-item doc-sidebar-link {{ $activeKey === 'stats' ? 'active' : '' }}" title="Statistik Medis">
                    <span class="km-active-indicator doc-active-bar"></span>
                    <svg><use href="#km-i-stats"/></svg>
                    <span class="km-nav-label">Statistik Medis</span>
                </button>
            @else
                <a href="{{ route('doctor.dashboard', ['menu' => 'exam']) }}" class="km-nav-item {{ $activeKey === 'exam' ? 'active' : '' }}" title="Pemeriksaan">
                    <span class="km-active-indicator"></span>
                    <svg><use href="#km-i-exam"/></svg>
                    <span class="km-nav-label">Pemeriksaan</span>
                    @if(($doctorMeta['waiting'] ?? 0) > 0)
                        <span class="km-nav-badge km-nav-badge--navy">{{ $doctorMeta['waiting'] }}</span>
                    @endif
                </a>
                <a href="{{ route('doctor.dashboard', ['menu' => 'patients']) }}" class="km-nav-item {{ $activeKey === 'patients' ? 'active' : '' }}" title="Riwayat Pasien">
                    <span class="km-active-indicator"></span>
                    <svg><use href="#km-i-users"/></svg>
                    <span class="km-nav-label">Riwayat Pasien</span>
                    <span class="km-nav-badge km-nav-badge--slate">{{ $doctorMeta['patients'] ?? 0 }}</span>
                </a>
                <a href="{{ route('doctor.dashboard', ['menu' => 'schedule']) }}" class="km-nav-item {{ $activeKey === 'schedule' ? 'active' : '' }}" title="Jadwal & Kalender">
                    <span class="km-active-indicator"></span>
                    <svg><use href="#km-i-cal"/></svg>
                    <span class="km-nav-label">Jadwal &amp; Kalender</span>
                    @if(($doctorMeta['upcoming'] ?? 0) > 0)
                        <span class="km-nav-badge km-nav-badge--blue">{{ $doctorMeta['upcoming'] }}</span>
                    @endif
                </a>
                <a href="{{ route('doctor.dashboard', ['menu' => 'leave']) }}" class="km-nav-item {{ $activeKey === 'leave' ? 'active' : '' }}" title="Izin Praktik">
                    <span class="km-active-indicator"></span>
                    <svg><use href="#km-i-leave"/></svg>
                    <span class="km-nav-label">Izin Praktik</span>
                    @if(($doctorMeta['leaves'] ?? 0) > 0)
                        <span class="km-nav-badge km-nav-badge--amber">{{ $doctorMeta['leaves'] }}</span>
                    @endif
                </a>
                <a href="{{ route('doctor.dashboard', ['menu' => 'stats']) }}" class="km-nav-item {{ $activeKey === 'stats' ? 'active' : '' }}" title="Statistik Medis">
                    <span class="km-active-indicator"></span>
                    <svg><use href="#km-i-stats"/></svg>
                    <span class="km-nav-label">Statistik Medis</span>
                </a>
            @endif
            <a href="{{ route('profile.edit') }}" class="km-nav-item doc-sidebar-link {{ $activeKey === 'profile' ? 'active' : '' }}" @if($activeKey === 'profile') aria-current="page" @endif title="Profil Saya">
                <span class="km-active-indicator"></span>
                <svg><use href="#km-i-profile"/></svg>
                <span class="km-nav-label">Profil Saya</span>
            </a>
        </nav>
    @endif

    {{-- 3. MENU APOTEKER --}}
    @if($resolvedRole === 'apoteker')
        <nav class="km-nav" aria-label="Navigasi Apoteker">
            <a href="{{ route('apoteker.dashboard', ['tab' => 'informasi']) }}"
               class="km-nav-item {{ $activeKey === 'informasi' ? 'active' : '' }}"
               @if($isSpaApoteker) id="navItemInformasi" onclick="switchApotekerTab('informasi', event)" @endif
               title="Informasi Obat">
                <span class="km-active-indicator"></span>
                <svg><use href="#km-i-pill"/></svg>
                <span class="km-nav-label">Informasi Obat</span>
            </a>
            <a href="{{ route('apoteker.dashboard', ['tab' => 'resep']) }}"
               class="km-nav-item {{ $activeKey === 'resep' ? 'active' : '' }}"
               @if($isSpaApoteker) id="navItemResep" onclick="switchApotekerTab('resep', event)" @endif
               title="Resep Pasien">
                <span class="km-active-indicator"></span>
                <svg><use href="#km-i-doc"/></svg>
                <span class="km-nav-label">Resep Pasien</span>
                @php $resepBadge = $apotekerMeta['resep_count'] ?? 0; @endphp
                <span class="km-nav-badge km-nav-badge--navy" @if($isSpaApoteker) id="resepCountBadge" @endif style="{{ $resepBadge > 0 ? '' : 'display:none;' }}">{{ $resepBadge }}</span>
            </a>
            <a href="{{ route('apoteker.dashboard', ['tab' => 'laporan']) }}"
               class="km-nav-item {{ $activeKey === 'laporan' ? 'active' : '' }}"
               @if($isSpaApoteker) id="navItemLaporan" onclick="switchApotekerTab('laporan', event)" @endif
               title="Laporan & Riwayat">
                <span class="km-active-indicator"></span>
                <svg><use href="#km-i-stats"/></svg>
                <span class="km-nav-label">Laporan &amp; Riwayat</span>
            </a>
            <a href="{{ route('profile.edit') }}" class="km-nav-item {{ $activeKey === 'profile' ? 'active' : '' }}" @if($activeKey === 'profile') aria-current="page" @endif title="Profil Saya">
                <span class="km-active-indicator"></span>
                <svg><use href="#km-i-gear"/></svg>
                <span class="km-nav-label">Profil Saya</span>
            </a>
        </nav>
    @endif

    {{-- 4. MENU PASIEN (atau Dual Patient on Calendar) --}}
    @if($resolvedRole === 'patient' || $isDualCalendar)
        <nav class="km-nav" aria-label="Navigasi Pasien" @if($isDualCalendar) id="patientSidebarNav" style="{{ $resolvedRole === 'admin' ? 'display: none;' : 'display: flex;' }}" @endif>
            <a href="{{ route('patient.dashboard') }}" class="km-nav-item {{ $activeKey === 'home' ? 'active' : '' }}" @if($activeKey === 'home') aria-current="page" @endif title="Beranda">
                <span class="km-active-indicator"></span>
                <svg><use href="#km-i-home"/></svg>
                <span class="km-nav-label">Beranda</span>
            </a>
            <a href="{{ route('calendar') }}" class="km-nav-item {{ $activeKey === 'calendar' ? 'active' : '' }}" @if($activeKey === 'calendar') aria-current="page" @endif title="Jadwal Dokter">
                <span class="km-active-indicator"></span>
                <svg><use href="#km-i-cal"/></svg>
                <span class="km-nav-label">Jadwal Dokter</span>
            </a>
            <a href="{{ route('rekam-medis') }}" class="km-nav-item {{ $activeKey === 'rekam-medis' ? 'active' : '' }}" @if($activeKey === 'rekam-medis') aria-current="page" @endif title="Rekam Medis">
                <span class="km-active-indicator"></span>
                <svg><use href="#km-i-doc"/></svg>
                <span class="km-nav-label">Rekam Medis</span>
            </a>
            <a href="{{ route('profile.edit') }}" class="km-nav-item {{ $activeKey === 'profile' ? 'active' : '' }}" @if($activeKey === 'profile') aria-current="page" @endif title="Profil Saya">
                <span class="km-active-indicator"></span>
                <svg><use href="#km-i-gear"/></svg>
                <span class="km-nav-label">Profil Saya</span>
            </a>

            @if(!$isDualCalendar && !empty($sidebarUserData['is_logged_in']))
                @if(!empty($sidebarUserData['is_admin']))
                    <a href="{{ route('admin.dashboard') }}" class="km-nav-item km-nav-shortcut" title="Kembali ke Portal Admin">
                        <svg><use href="#km-i-shield"/></svg>
                        <span class="km-nav-label">Portal Admin</span>
                    </a>
                @elseif(!empty($sidebarUserData['is_doctor']))
                    <a href="{{ route('doctor.dashboard') }}" class="km-nav-item km-nav-shortcut km-nav-shortcut--doc" title="Kembali ke Portal Dokter">
                        <svg><use href="#km-i-doctor"/></svg>
                        <span class="km-nav-label">Portal Dokter</span>
                    </a>
                @endif
            @endif
        </nav>
    @endif

    <div class="km-sidebar-spacer"></div>

    {{-- FOOTER SERAGAM: SHIFT APOTIK + USER CARD + KELUAR PORTAL --}}
    <div class="km-sidebar-footer">
        @if($resolvedRole === 'apoteker')
            <div class="km-shift-box">
                <b>{{ $apotekerMeta['terminal'] ?? 'APT-01' }}</b>
                <span>{{ $apotekerMeta['shift'] ?? 'Shift Sore' }} · Terminal Aktif</span>
            </div>
        @endif

        @if(!empty($sidebarUserData['is_logged_in']))
            <a href="{{ route('profile.edit') }}" class="km-user-card" title="Kelola Profil Saya">
                <div class="km-user-avatar">
                    <div class="km-user-avatar-inner">
                        @if(!empty($sidebarUserData['avatar_url']))
                            <img src="{{ $sidebarUserData['avatar_url'] }}" alt="{{ $sidebarUserData['name'] }}" />
                        @else
                            {{ $sidebarUserData['initials'] ?? 'US' }}
                        @endif
                    </div>
                    <span class="km-user-status"></span>
                </div>
                <div class="km-user-meta">
                    <strong>{{ $sidebarUserData['name'] ?? 'Pengguna' }}</strong>
                    <small>{{ $userSubtitle }}</small>
                </div>
            </a>

            <form action="{{ route('logout') }}" method="POST" style="margin:0;">
                @csrf
                <button type="submit" class="km-logout-btn" title="Keluar Portal">
                    <svg><use href="#km-i-logout"/></svg>
                    <span class="km-logout-label">Keluar Portal</span>
                </button>
            </form>
        @else
            <a href="{{ route('login') }}" class="km-login-btn" title="Masuk ke Klinik Maristella">
                <svg><use href="#km-i-login"/></svg>
                <span class="km-logout-label">Masuk Portal</span>
            </a>
        @endif
    </div>
</aside>
