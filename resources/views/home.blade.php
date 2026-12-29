@extends('layouts.app')

@section('content')
@php
    $selectedDoctor = $doctors[2] ?? $doctors[0] ?? [
        'id' => 0,
        'name' => 'Dokter Belum Dipilih',
        'specialty' => '-',
        'category' => 'all',
        'rating' => 5.0,
        'price' => 'Rp 0',
        'initials' => 'DR',
        'image' => 'images/doctors/doctor-1.png',
        'availability' => '09:00 - 17:00 WIB',
        'experience' => '10 tahun',
        'patients' => '1k Pasien',
    ];
@endphp
<script>
    window.currentBookingCode = "{{ $nextAppointment['booking_code'] ?? '#BILL00124' }}";
    window.currentBookingId = {{ $latestBooking?->id ?? 'null' }};
    window.clinicRoutes = {
        bookingStore: "{{ route('booking.store') }}",
        appointmentStatus: "{{ route('appointment.status') }}",
        paymentProcess: "{{ route('payment.process') }}",
        calendarData: "{{ route('calendar.data') }}",
    };
</script>
<div class="relative w-full min-h-screen">

    <!-- ========================================== -->
    <!-- 1. DESKTOP LAYOUT (Screen width >= 1024px) -->
    <!-- ========================================== -->
    <div class="desktop-layout hidden lg:grid lg:grid-cols-[72px_1fr_340px] xl:grid-cols-[240px_1fr_360px] max-w-[1440px] w-full mx-auto min-h-screen">
        
        <!-- SIDEBAR (Seragam lintas portal) -->
        @include('layouts.portal-sidebar', [
            'portalRole' => 'patient',
            'activeNav' => 'home',
            'compactOnLg' => true,
            'sidebarUser' => $user,
        ])

        <!-- MAIN CONTENT AREA -->
        <main class="main-content px-8 py-6 min-w-0 flex flex-col gap-6">
            
            <!-- Top Bar -->
            <header class="top-bar flex items-center gap-4">
                <!-- Search Input Pill -->
                <div class="search-box flex-1 max-w-[480px] flex items-center gap-2.5 bg-[var(--color-surface)] border border-[var(--color-border)] rounded-full px-4 h-11 text-[var(--color-text-muted)] focus-within:border-[var(--color-primary)] focus-within:shadow-[var(--focus-ring)] transition-all">
                    <svg class="app-svg-icon w-4 h-4 text-[var(--color-text-muted)]"><use href="#icon-search"/></svg>
                    <input id="search-input" type="search" placeholder="Masukkan keluhan Anda (mis. nyeri dada, pusing, nyeri sendi)..." class="flex-1 bg-transparent border-none text-[var(--color-text)] placeholder-[var(--color-text-muted)] text-[13.5px] outline-none h-full" aria-label="Masukkan keluhan Anda">
                </div>

                <div class="flex-1"></div>

                <!-- Theme Toggle Button -->
                <button id="theme-toggle" class="glass-btn !bg-[var(--color-surface)] !text-[var(--color-text)] !border-[var(--color-border)] hover:!border-[var(--color-primary)]" aria-label="Ubah tema gelap / terang" title="Ubah tema">
                    <svg class="app-svg-icon w-4 h-4"><use href="#icon-sun"/></svg>
                </button>

                <!-- Notification Bell with Interactive Dropdown -->
                <div class="relative" id="desktop-notif-container">
                    <button id="desktop-notif-btn" type="button" class="glass-btn !bg-[var(--color-surface)] !text-[var(--color-text)] !border-[var(--color-border)] relative hover:!border-[var(--color-primary)] transition-all" aria-label="Notifikasi" aria-expanded="false">
                        <svg class="app-svg-icon w-4 h-4"><use href="#icon-bell"/></svg>
                        <span id="desktop-notif-badge" class="absolute top-2 right-2 w-2 h-2 rounded-full bg-rose-500 ring-2 ring-white dark:ring-slate-900 {{ ($unreadCount ?? 0) > 0 ? '' : 'hidden' }}"></span>
                    </button>

                    <!-- Dropdown Panel -->
                    <div id="desktop-notif-dropdown" class="hidden absolute right-0 mt-2 w-80 sm:w-96 bg-white dark:bg-[#101E35] rounded-2xl shadow-xl border border-slate-100 dark:border-slate-800 z-50 overflow-hidden transition-all duration-200">
                        <div class="px-4 py-3 border-b border-slate-100 dark:border-slate-800 flex items-center justify-between bg-slate-50/70 dark:bg-slate-900/50">
                            <div class="flex items-center gap-2">
                                <span class="font-bold text-xs text-slate-800 dark:text-white uppercase tracking-wider">Notifikasi</span>
                                <span id="desktop-notif-counter" class="px-2 py-0.5 rounded-full text-[10px] font-bold {{ ($unreadCount ?? 0) > 0 ? 'bg-[#012D68] text-white' : 'bg-slate-200 text-slate-600 dark:bg-slate-700 dark:text-slate-300' }}">
                                    {{ $unreadCount ?? 0 }} Baru
                                </span>
                            </div>
                            @if(($unreadCount ?? 0) > 0)
                                <button type="button" onclick="window.markAllNotificationsRead?.()" class="text-[11px] text-[#012D68] dark:text-blue-400 font-semibold hover:underline">Tandai Dibaca</button>
                            @endif
                        </div>
                        <div id="desktop-notif-list" class="max-h-80 overflow-y-auto divide-y divide-slate-100 dark:divide-slate-800/60 p-1">
                            @forelse(($notifications ?? []) as $notif)
                                <div class="p-3 hover:bg-slate-50 dark:hover:bg-slate-800/50 rounded-xl transition-colors flex items-start gap-3">
                                    <div class="w-8 h-8 rounded-lg flex items-center justify-center flex-shrink-0 mt-0.5 
                                        @if($notif['type'] === 'bill') bg-rose-50 text-rose-600 dark:bg-rose-950/50 dark:text-rose-400
                                        @elseif($notif['type'] === 'appointment') bg-blue-50 text-[#012D68] dark:bg-blue-950/50 dark:text-blue-400
                                        @elseif($notif['type'] === 'pharmacy') bg-emerald-50 text-emerald-600 dark:bg-emerald-950/50 dark:text-emerald-400
                                        @else bg-slate-100 text-slate-600 dark:bg-slate-800 dark:text-slate-300 @endif">
                                        @if($notif['type'] === 'bill')
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                        @elseif($notif['type'] === 'appointment')
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                        @elseif($notif['type'] === 'pharmacy')
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"/></svg>
                                        @else
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                                        @endif
                                    </div>
                                    <div class="flex-1 min-w-0">
                                        <div class="flex items-center justify-between gap-1">
                                            <b class="text-xs font-bold text-slate-900 dark:text-white truncate block">{{ $notif['title'] }}</b>
                                            <small class="text-[10px] text-slate-400 whitespace-nowrap">{{ $notif['time'] }}</small>
                                        </div>
                                        <p class="text-[11.5px] text-slate-500 dark:text-slate-400 mt-0.5 leading-snug">{{ $notif['message'] }}</p>
                                        @if(!empty($notif['action_label']))
                                            <div class="mt-2">
                                                @if(!empty($notif['onclick']))
                                                    <button type="button" onclick="{{ $notif['onclick'] }}" class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg bg-[#012D68] text-white text-[11px] font-bold hover:bg-[#023E8A] transition-colors shadow-2xs">
                                                        <span>{{ $notif['action_label'] }}</span>
                                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                                                    </button>
                                                @elseif(!empty($notif['action_url']))
                                                    <a href="{{ $notif['action_url'] }}" class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg bg-[#012D68] text-white text-[11px] font-bold hover:bg-[#023E8A] transition-colors shadow-2xs">
                                                        <span>{{ $notif['action_label'] }}</span>
                                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                                                    </a>
                                                @endif
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            @empty
                                <div id="desktop-notif-empty" class="py-8 text-center">
                                    <div class="w-10 h-10 rounded-full bg-slate-100 dark:bg-slate-800 text-slate-400 flex items-center justify-center mx-auto mb-2">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
                                    </div>
                                    <p class="text-xs font-semibold text-slate-600 dark:text-slate-300">Belum ada notifikasi baru</p>
                                    <small class="text-[11px] text-slate-400 mt-0.5 block">Notifikasi jadwal, resep, dan tagihan akan tampil di sini.</small>
                                </div>
                            @endforelse
                        </div>
                    </div>
                </div>

                <!-- User Profile / Auth Action -->
                @auth
                    <a href="{{ route('profile.edit') }}" class="user-pill flex items-center gap-2.5 pl-2 hover:opacity-90 transition-opacity" title="Kelola Profil Saya">
                        <div class="avatar-initials w-11 h-11 text-[14px] overflow-hidden flex items-center justify-center">
                            @if(!empty($user['avatar_url']))
                                <img src="{{ $user['avatar_url'] }}" alt="{{ $user['name'] }}" class="w-full h-full object-cover object-top">
                            @else
                                {{ $user['initials'] }}
                            @endif
                        </div>
                        <div class="hidden xl:block leading-tight text-left">
                            <b class="block text-[13.5px] text-[var(--color-text)]">{{ $user['name'] }}</b>
                            <small class="block text-[11.5px] text-[var(--color-text-muted)]">{{ $user['role'] }}</small>
                        </div>
                    </a>
                @else
                    <a href="{{ route('login') }}" class="btn-primary !h-11 !px-5 !py-0 flex items-center gap-2 text-[13.5px] rounded-full font-semibold shadow-sm hover:opacity-95 transition-all">
                        <svg class="app-svg-icon w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"/><polyline points="10 17 15 12 10 7"/><line x1="15" y1="12" x2="3" y2="12"/></svg>
                        <span>Masuk</span>
                    </a>
                @endauth
            </header>

            <!-- Greeting Banner with Integrated Next Appointment Card (Solid Klinik Maristella Navy) -->
            <section class="banner rounded-[24px] p-7 flex justify-between items-center gap-6 flex-wrap text-white shadow-sm">
                <div class="max-w-[340px]">
                    <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-[#001F4D] text-blue-100 border border-blue-700/60 text-xs font-semibold mb-2.5 shadow-xs">
                        <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                        Layanan Prioritas Klinik Maristella
                    </div>
                    <small class="text-white/80 text-[13px] block">Selamat siang,</small>
                    <h1 class="text-[30px] font-bold leading-[1.2] mt-1 text-white">Bagaimana kondisi kesehatan Anda hari ini?</h1>
                </div>

                <!-- Next Appointment Card (Hanya muncul jika ada janji temu aktif: sebelum periksa atau siap bayar) -->
                <div class="next-appt-card liquid-glass-card text-slate-900 dark:text-white rounded-[22px] p-4 w-[385px] max-w-full transition-all duration-300 {{ $appointmentMode === 'welcome' ? 'hidden' : '' }}" data-appointment-mode="{{ $appointmentMode }}">

                    <!-- State 1: SEBELUM PERIKSA (Default / Upcoming) -->
                    <div id="desktop-state-before" class="appointment-state-panel flex flex-col justify-between min-h-[148px] {{ $appointmentMode === 'before' ? '' : 'hidden' }}" data-status="Sebelum Periksa" aria-label="Status Janji Temu: Sebelum Periksa">
                        <span class="sr-only">Sebelum Periksa</span>
                        <div class="flex items-center justify-between mb-1">
                            <small class="text-slate-400 dark:text-slate-400 text-[11px] font-bold uppercase tracking-wider">Janji Temu Berikutnya</small>
                            <div class="flex items-center gap-1.5">
                                <span id="desktop-before-queue-badge" class="px-2 py-0.5 rounded-full text-[10.5px] font-bold bg-blue-50 dark:bg-blue-950/60 text-[#012D68] dark:text-blue-300 border border-blue-200 dark:border-blue-800 {{ empty($nextAppointment['queue_number']) ? 'hidden' : '' }}">
                                    Antrean {{ $nextAppointment['queue_number'] ?? '' }}
                                </span>
                                <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10.5px] font-bold bg-amber-50 dark:bg-amber-950/60 text-amber-700 dark:text-amber-400 border border-amber-200 dark:border-amber-800">
                                    <span class="w-1.5 h-1.5 rounded-full bg-amber-500 animate-pulse"></span>
                                    Mendatang
                                </span>
                            </div>
                        </div>
                        <div class="flex items-center gap-3 py-1">
                            <div class="w-[50px] h-[50px] rounded-[14px] bg-blue-50 dark:bg-blue-950/50 overflow-hidden flex items-end justify-center flex-shrink-0 border border-blue-100 dark:border-blue-900">
                                <img src="{{ asset($nextAppointment['image']) }}" alt="{{ $nextAppointment['doctor_name'] }}" class="h-full w-auto object-contain object-bottom">
                            </div>
                            <div class="min-w-0 flex-1">
                                <b class="block text-[14.5px] text-slate-900 dark:text-white truncate font-bold">{{ $nextAppointment['doctor_name'] }}</b>
                                <small class="block text-slate-500 dark:text-slate-400 text-[11.5px] mt-0.5 truncate">{{ $nextAppointment['specialty'] }}</small>
                                <small class="block text-[#012D68] dark:text-blue-300 font-semibold text-[11px] mt-0.5">{{ $nextAppointment['date_time'] }}</small>
                            </div>
                        </div>
                        <div class="grid grid-cols-2 gap-2 mt-2">
                            <button type="button" class="btn-reschedule h-9 rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800/80 text-slate-700 dark:text-slate-200 font-semibold text-[12px] hover:bg-slate-100 dark:hover:bg-slate-800 transition-colors" onclick="window.showToast('Jadwal konsultasi dapat diatur melalui menu Jadwal.')">Ubah Jadwal</button>
                            <button type="button" class="btn-join-call h-9 rounded-xl bg-[#012D68] hover:bg-[#023E8A] text-white font-bold text-[12px] flex items-center justify-center gap-1.5 transition-all shadow-xs" onclick="window.showToast('Menghubungkan ke ruang panggilan video Dr. Saran Mitchell...')">
                                <svg class="app-svg-icon w-3.5 h-3.5"><use href="#icon-vid"/></svg>
                                Masuk Panggilan
                            </button>
                        </div>
                    </div>

                    <!-- State 2: SESUDAH PERIKSA (Meminta Pembayaran / Unpaid) -->
                    <div id="desktop-state-after" class="appointment-state-panel flex flex-col justify-between min-h-[148px] {{ $appointmentMode === 'after' ? '' : 'hidden' }}" data-status="Sesudah Periksa" aria-label="Status Janji Temu: Sesudah Periksa">
                        <span class="sr-only">Sesudah Periksa</span>
                        <div class="flex items-center justify-between mb-1">
                            <div class="flex items-center gap-1.5">
                                <span class="w-1.5 h-1.5 rounded-full bg-rose-500 animate-pulse"></span>
                                <small class="text-slate-400 dark:text-slate-400 text-[11px] font-bold uppercase tracking-wider">Tagihan Pemeriksaan</small>
                            </div>
                            <span id="desktop-unpaid-badge" class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10.5px] font-bold bg-rose-50 dark:bg-rose-950/60 text-rose-700 dark:text-rose-300 border border-rose-200 dark:border-rose-800">
                                BELUM LUNAS
                            </span>
                        </div>

                        <div class="flex items-center gap-3">
                            <div class="relative w-[48px] h-[48px] rounded-[14px] bg-blue-50 dark:bg-blue-950/50 overflow-hidden flex items-end justify-center flex-shrink-0 border border-blue-100 dark:border-blue-900">
                                <img id="desktop-after-doc-img" src="{{ asset($nextAppointment['image']) }}" alt="{{ $nextAppointment['doctor_name'] }}" class="h-full w-auto object-contain object-bottom">
                                <span class="absolute bottom-0 right-0 bg-emerald-500 text-white rounded-tl-lg p-0.5 shadow-xs" title="Pemeriksaan Selesai">
                                    <svg class="w-2.5 h-2.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg>
                                </span>
                            </div>
                            <div class="min-w-0 flex-1">
                                <b id="desktop-after-doc-name" class="block text-[14px] text-slate-900 dark:text-white truncate font-bold">{{ $nextAppointment['doctor_name'] }}</b>
                                <div class="flex items-center gap-1.5 text-[11px] mt-0.5 truncate">
                                    <span class="text-slate-500 dark:text-slate-400">Selesai · 14:55 WIB</span>
                                    <span class="text-slate-300 dark:text-slate-600">•</span>
                                    <span id="desktop-status-pill" class="text-rose-600 dark:text-rose-400 font-semibold">Menunggu Kasir Admin</span>
                                </div>
                                <div class="flex items-baseline justify-between text-[11px] mt-0.5">
                                    <div class="flex items-baseline gap-1">
                                        <span class="text-slate-400 text-[10.5px]">Total:</span>
                                        <b id="desktop-total-display" class="text-[14px] font-extrabold text-[#012D68] dark:text-blue-400">Rp {{ number_format((float) ($nextAppointment['total_amount'] ?? 435000), 0, ',', '.') }}</b>
                                    </div>
                                    <span id="desktop-after-ref-code" class="text-[10px] text-slate-400 dark:text-slate-500 font-mono">Ref: {{ $nextAppointment['booking_code'] }}</span>
                                </div>
                                <span id="desktop-service-desc" class="hidden">Layanan Poliklinik Maristella</span>
                            </div>
                        </div>

                        <!-- Penetapan Tindakan & Resep oleh Dokter (Readonly) -->
                        <div class="px-2.5 py-1.5 bg-slate-100 dark:bg-slate-800/80 rounded-xl border border-slate-200/80 dark:border-slate-700/80 text-[11px] my-1 flex items-center justify-between" id="desktop-tariff-badge-container">
                            <span class="text-slate-500 dark:text-slate-400 font-medium text-[10.5px]">Keputusan Dokter:</span>
                            <span id="desktop-tariff-badge" class="font-bold text-[#012D68] dark:text-blue-300 inline-flex items-center gap-1">
                                <svg class="w-3.5 h-3.5 text-emerald-600 dark:text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                <span id="desktop-tariff-label">{{ ($nextAppointment['tariff_plan'] ?? 'with_medicine') === 'with_medicine' ? 'Konsultasi + Resep Obat' : 'Hanya Konsultasi Dokter' }}</span>
                            </span>
                        </div>
                        <p id="desktop-medicine-summary" class="text-[10.5px] text-slate-500 dark:text-slate-400 truncate -mt-0.5 mb-1 {{ empty($bill['medications']) ? 'hidden' : '' }}" title="{{ collect($bill['medications'])->pluck('name')->implode(', ') }}">
                            Obat: <span class="font-semibold text-slate-700 dark:text-slate-200">{{ collect($bill['medications'])->pluck('name')->implode(', ') }}</span>
                            · Rp {{ number_format((float) $bill['medicine_cost'], 0, ',', '.') }}
                        </p>

                        <!-- Action Button: Hanya Rincian Harga (Pembayaran dilakukan di Loket Admin) -->
                        <div id="desktop-action-buttons-unpaid" class="grid grid-cols-1 gap-2 mt-0.5">
                            <button type="button" class="btn-open-bill-drawer h-9 rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800/80 hover:bg-slate-100 dark:hover:bg-slate-800 text-slate-700 dark:text-slate-200 font-semibold text-[12px] flex items-center justify-center gap-1.5 transition-colors">
                                <svg class="w-3.5 h-3.5 text-slate-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
                                <span>Rincian Harga</span>
                            </button>
                        </div>

                        <!-- Action Buttons when PAID -->
                        <div id="desktop-action-buttons-paid" class="hidden grid grid-cols-2 gap-2 mt-0.5">
                            <button type="button" class="btn-open-success-modal h-9 rounded-xl border border-emerald-200 dark:border-emerald-800 bg-emerald-50 dark:bg-emerald-950/50 hover:bg-emerald-100 text-emerald-800 dark:text-emerald-300 font-semibold text-[12px] flex items-center justify-center gap-1.5 transition-colors">
                                <svg class="w-3.5 h-3.5 text-emerald-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
                                <span>Lihat Kuitansi</span>
                            </button>
                            <button type="button" class="btn-print-receipt h-9 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-[12px] flex items-center justify-center gap-1.5 transition-all shadow-xs">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><polyline points="6 9 6 2 18 2 18 9"/><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><rect x="6" y="14" width="12" height="8"/></svg>
                                <span>Cetak Bukti</span>
                            </button>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Doctors Section Header (Automatic Symptom-Based Assignment) -->
            <div class="section-header flex flex-wrap justify-between items-center gap-2 mt-1">
                <div>
                    <h2 class="text-[20px] font-semibold text-[var(--color-text)]">Dokter Spesialis Klinik Maristella</h2>
                    <p class="text-[12.5px] text-slate-500 mt-0.5">Cukup masukkan keluhan Anda — sistem otomatis menyesuaikan dokter yang paling tepat.</p>
                </div>
            </div>

            <!-- Symptom-to-Doctor Recommendation Banner -->
            <div id="symptom-recommendation-banner" class="hidden mt-2 px-4 py-3 rounded-2xl bg-[#EFF6FF] dark:bg-blue-950/40 border border-[#BFDBFE] dark:border-blue-800 flex items-center justify-between gap-3">
                <div class="flex items-center gap-2.5 min-w-0">
                    <span class="w-8 h-8 rounded-xl bg-[#012D68] text-white flex items-center justify-center flex-shrink-0">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </span>
                    <div class="min-w-0">
                        <b id="symptom-rec-title" class="text-[12.5px] text-[#012D68] dark:text-blue-300 block truncate">Dokter Disesuaikan Sesuai Keluhan</b>
                        <small id="symptom-rec-desc" class="text-[11px] text-slate-600 dark:text-slate-300 block truncate"></small>
                    </div>
                </div>
                <div class="flex items-center gap-2 shrink-0">
                    <button type="button" id="symptom-rec-book" class="px-3 py-1.5 rounded-xl bg-[#012D68] hover:bg-[#023E8A] text-white text-[11px] font-bold whitespace-nowrap transition-colors shadow-xs">Buat Janji</button>
                    <button type="button" id="symptom-rec-clear" class="text-[11px] font-bold text-[#012D68] dark:text-blue-300 hover:underline whitespace-nowrap">Reset</button>
                </div>
            </div>

            <!-- Doctor Grid with Dynamic Specialty Pastel Colors (Informational Showcase, Auto-Assigned by Complaint) -->
            <div id="doctors-grid" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 pt-10 pb-8">
                @foreach ($doctors as $index => $doc)
                    @php
                        $cardBg = match($doc['category']) {
                            'Cardiologist' => 'bg-rose-50/90 border-b border-rose-100',
                            'Neurologist' => 'bg-indigo-50/90 border-b border-indigo-100',
                            default => 'bg-blue-50/90 border-b border-blue-100'
                        };
                    @endphp
                    <div class="doctor-card cursor-pointer group {{ $index === 2 ? 'selected' : '' }}"
                            role="button"
                            tabindex="0"
                            data-id="{{ $doc['id'] }}"
                            data-name="{{ $doc['name'] }}"
                            data-specialty="{{ $doc['specialty'] }}"
                            data-category="{{ $doc['category'] }}"
                            data-price="{{ $doc['price'] }}"
                            data-initials="{{ $doc['initials'] }}"
                            data-image="{{ asset($doc['image']) }}"
                            data-availability="{{ $doc['availability'] }}"
                            data-experience="{{ $doc['experience'] }}"
                            data-patients="{{ $doc['patients'] }}">
                        
                        <!-- 3D Microscope Accent -->
                        <div class="absolute top-2.5 right-2.5 w-9 h-9 sm:w-11 sm:h-11 z-10 pointer-events-none opacity-80 transition-transform duration-300 ease-out group-hover:scale-110">
                            <img src="{{ asset('images/3d/microscope.png') }}" alt="" aria-hidden="true" class="w-full h-full object-contain">
                        </div>

                        <!-- 3D Stethoscope Background Accent -->
                        <div class="absolute top-12 left-3 w-12 h-12 sm:w-14 sm:h-14 z-0 pointer-events-none opacity-15 -rotate-12">
                            <img src="{{ asset('images/3d/stethoscope.png') }}" alt="" aria-hidden="true" class="w-full h-full object-contain">
                        </div>

                        <!-- Top pastel block with dynamic specialty tone -->
                        <div class="relative w-full h-[180px] {{ $cardBg }} rounded-t-[22px] flex items-end justify-center overflow-hidden pt-2">
                            <img src="{{ asset($doc['image']) }}" 
                                 alt="{{ $doc['name'] }}" 
                                 onerror="this.src='{{ asset('images/doctors/doctor-1.png') }}'"
                                 class="relative z-20 h-[96%] w-auto max-w-full object-contain object-bottom pointer-events-none transition-transform duration-300 ease-out group-hover:scale-105">
                        </div>

                        <!-- Bottom content area (frosted glass bottom) -->
                        <div class="relative z-20 p-4 sm:p-5 flex flex-col flex-1 justify-between bg-white/85 dark:bg-slate-900/80 backdrop-blur-md rounded-b-[22px] text-left border-t border-white/60 dark:border-slate-700/50">
                            <div>
                                <h3 class="text-lg font-bold text-slate-900 truncate leading-snug">{{ $doc['name'] }}</h3>
                                <p class="text-sm font-normal text-slate-500 truncate mt-0.5">{{ $doc['specialty'] }}</p>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div id="doctors-empty" class="hidden text-center py-12 text-[var(--color-text-muted)]">
                Tidak ada dokter yang cocok dengan kriteria pencarian.
            </div>
        </main>

        <!-- RIGHT PANEL (Auto-Matched Doctor & Booking) -->
        <aside class="panel liquid-glass border-l border-white/60 dark:border-slate-700/60 p-5 sticky top-0 h-screen overflow-y-auto z-20">
            <!-- Doctor Header -->
            <div class="flex items-center gap-3">
                <div class="w-[68px] h-[68px] rounded-[16px] bg-blue-50 overflow-hidden flex items-end justify-center flex-shrink-0 shadow-sm border border-blue-100">
                    <img id="pav-img" src="{{ asset($selectedDoctor['image']) }}" alt="{{ $selectedDoctor['name'] }}" class="h-full w-auto object-contain object-bottom">
                </div>
                <div class="min-w-0">
                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200 mb-0.5">
                        Disesuaikan Sistem
                    </span>
                    <h3 id="pn" class="text-[17px] font-bold text-[var(--color-text)] leading-tight truncate">{{ $selectedDoctor['name'] }}</h3>
                    <small id="ps" class="text-[var(--color-text-secondary)] text-[12px] block mt-0.5">{{ $selectedDoctor['specialty'] }}</small>
                </div>
            </div>

            <!-- Stats Card (Solid Clean Surface, No Gradient) -->
            <div class="pricing-card mt-3 border border-slate-200/90 rounded-[18px] p-3 bg-slate-50 shadow-xs">
                <!-- 3 Stat Tiles with Vibrant Solid Icons -->
                <div class="grid grid-cols-3 gap-2">
                    <div class="stat-tile bg-white border border-slate-200/80 rounded-[12px] p-2 text-center shadow-xs">
                        <i class="w-6 h-6 rounded-full bg-emerald-100 text-emerald-700 grid place-items-center mx-auto mb-1">
                            <svg class="app-svg-icon w-3 h-3"><use href="#icon-clock"/></svg>
                        </i>
                        <small class="text-[9px] text-slate-400 font-medium block">Sistem</small>
                        <b class="text-[10.5px] text-slate-900 font-bold block mt-0.5">Antrean Harian</b>
                    </div>
                    <div class="stat-tile bg-white border border-slate-200/80 rounded-[12px] p-2 text-center shadow-xs">
                        <i class="w-6 h-6 rounded-full bg-sky-100 text-sky-700 grid place-items-center mx-auto mb-1">
                            <svg class="app-svg-icon w-3 h-3"><use href="#icon-cal"/></svg>
                        </i>
                        <small class="text-[9px] text-slate-400 font-medium block">Pengalaman</small>
                        <b id="pav-exp" class="text-[10.5px] text-slate-900 font-bold block mt-0.5">{{ $selectedDoctor['experience'] }}</b>
                    </div>
                    <div class="stat-tile bg-white border border-slate-200/80 rounded-[12px] p-2 text-center shadow-xs">
                        <i class="w-6 h-6 rounded-full bg-amber-100 text-amber-700 grid place-items-center mx-auto mb-1">
                            <svg class="app-svg-icon w-3 h-3"><use href="#icon-user"/></svg>
                        </i>
                        <small class="text-[9px] text-slate-400 font-medium block">Pasien</small>
                        <b id="pav-patients" class="text-[10.5px] text-slate-900 font-bold block mt-0.5">{{ $selectedDoctor['patients'] }}</b>
                    </div>
                </div>
            </div>

            <!-- Date Picker -->
            <div class="flex items-center justify-between mt-3.5 mb-2">
                <div class="font-bold text-[14px] text-slate-900 dark:text-white">Pilih Tanggal &amp; Waktu</div>
                <div class="flex items-center gap-1.5 text-xs text-slate-500 font-medium">
                    <span class="week-month-label text-[11.5px] font-semibold text-slate-700 dark:text-slate-300">{{ $currentMonthYear ?? date('M Y') }}</span>
                    <div class="flex items-center gap-0.5">
                        <button type="button" class="btn-prev-week w-6 h-6 rounded-md hover:bg-slate-100 dark:hover:bg-slate-800 disabled:opacity-30 disabled:cursor-not-allowed flex items-center justify-center text-slate-600 dark:text-slate-400 transition-colors" title="Minggu Sebelumnya">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
                        </button>
                        <button type="button" class="btn-next-week w-6 h-6 rounded-md hover:bg-slate-100 dark:hover:bg-slate-800 flex items-center justify-center text-slate-600 dark:text-slate-400 transition-colors" title="Minggu Berikutnya">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                        </button>
                    </div>
                </div>
            </div>

            <div class="days-container grid grid-cols-7 gap-1.5" id="desktop-days-container">
                @php
                    $isFirstDayToday = ($bookingDays[$activeDayIndex ?? 0]['is_today'] ?? false);
                @endphp
                @foreach ($bookingDays ?? [] as $index => $day)
                    @php
                        $isDayDisabled = ! empty($day['is_disabled']) || ! empty($day['is_past']);
                        $dayTitle = ! empty($day['is_past'])
                            ? 'Tanggal sudah terlewati'
                            : (! empty($day['is_within_lead_gap'])
                                ? 'Booking per jam minimal 3 hari sebelum kedatangan (H-3)'
                                : (! empty($day['is_too_far'])
                                    ? 'Tanggal booking maksimal 14 hari ke depan'
                                    : ($day['is_today'] ? 'Hari ini (Antrean Klinik)' : $day['full_date'].' (Booking Per Jam)')));
                    @endphp
                    <button type="button"
                        class="day-pill {{ $isDayDisabled ? 'disabled opacity-40 cursor-not-allowed pointer-events-none' : ($index === ($activeDayIndex ?? 0) ? 'active' : '') }}"
                        data-day="{{ $day['name'] }}"
                        data-date="{{ $day['date'] }}"
                        data-full-date="{{ $day['full_date'] }}"
                        data-is-past="{{ $day['is_past'] ? '1' : '0' }}"
                        data-is-within-lead-gap="{{ ! empty($day['is_within_lead_gap']) ? '1' : '0' }}"
                        data-is-too-far="{{ ! empty($day['is_too_far']) ? '1' : '0' }}"
                        data-is-today="{{ $day['is_today'] ? '1' : '0' }}"
                        {{ $isDayDisabled ? 'disabled aria-disabled=true' : '' }}
                        title="{{ $dayTitle }}">
                        <small>{{ $day['name'] }}</small>
                        <b>{{ $day['date'] }}</b>
                    </button>
                @endforeach
            </div>

            <!-- Compact Daily Queue Banner & Booking Mode Panel -->
            <div class="mt-3 mb-2 px-3 py-2 rounded-xl bg-[#EFF6FF] dark:bg-blue-950/40 border border-[#BFDBFE] dark:border-blue-800/80">
                <p id="desktop-daily-queue-info" class="text-[11.5px] text-slate-700 dark:text-slate-200 leading-snug">
                    Memuat antrean harian dokter...
                </p>
            </div>

            <div id="desktop-queue-mode-panel" class="mb-3 p-3.5 rounded-2xl bg-white/75 dark:bg-slate-800/70 backdrop-blur-md border border-white/80 dark:border-slate-700/70 shadow-sm {{ $isFirstDayToday ? '' : 'hidden' }}">
                <div class="flex items-start gap-2.5">
                    <span class="w-7 h-7 rounded-lg bg-[#012D68] text-white flex items-center justify-center flex-shrink-0 text-xs font-bold">Q</span>
                    <div>
                        <b class="text-[12px] font-bold text-slate-900 dark:text-white block">Booking Hari Ini: Mengikuti Antrean Klinik</b>
                        <p class="text-[11px] text-slate-600 dark:text-slate-300 mt-0.5 leading-relaxed">
                            Pendaftaran hari ini tidak menggunakan pilihan per jam. Anda langsung masuk ke antrean klinik yang sedang berjalan.
                        </p>
                        <p class="text-[10.5px] text-[#012D68] dark:text-blue-300 font-semibold mt-1.5">
                            Ingin booking per jam? Pilih tanggal minimal 3 hari sebelum kedatangan (H-3).
                        </p>
                    </div>
                </div>
            </div>

            <div id="desktop-hourly-mode-panel" class="{{ $isFirstDayToday ? 'hidden' : '' }}">
            <div class="mb-2 flex items-center justify-between">
                <span class="text-[12px] font-bold text-slate-700 dark:text-slate-300">Pilih Jam Kedatangan (Booking Per Jam · H-3)</span>
                <span class="text-[11px] text-slate-400 font-medium">08:00 - 17:00 WIB</span>
            </div>
            <div class="slot-filter-chips flex flex-wrap items-center gap-1.5 mb-2.5" id="desktop-slot-filters">
                <button type="button" class="slot-filter-chip active text-[11px] px-2.5 py-1 rounded-lg border border-[#012D68] bg-[#012D68] text-white font-semibold transition-all whitespace-nowrap" data-period="all">Semua</button>
                <button type="button" class="slot-filter-chip text-[11px] px-2.5 py-1 rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-600 dark:text-slate-300 font-semibold hover:border-slate-300 transition-all whitespace-nowrap" data-period="morning">Pagi (08:00 - 11:00)</button>
                <button type="button" class="slot-filter-chip text-[11px] px-2.5 py-1 rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-600 dark:text-slate-300 font-semibold hover:border-slate-300 transition-all whitespace-nowrap" data-period="afternoon">Siang (12:00 - 15:00)</button>
                <button type="button" class="slot-filter-chip text-[11px] px-2.5 py-1 rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-600 dark:text-slate-300 font-semibold hover:border-slate-300 transition-all whitespace-nowrap" data-period="evening">Sore (16:00 - 17:00)</button>
            </div>

            <!-- Time Slots -->
            <div class="slots-container grid grid-cols-3 gap-2 pr-0.5" id="desktop-slots-container">
                @php
                    $firstActiveSlotFound = false;
                @endphp
                @foreach ($timeSlots ?? [] as $slot)
                    @php
                        $slotIsPast = $isFirstDayToday && (($currentHour ?? 0) >= $slot['hour']);
                        $isSlotActive = false;
                        if (! $slotIsPast && ! $firstActiveSlotFound) {
                            $isSlotActive = true;
                            $firstActiveSlotFound = true;
                        }
                    @endphp
                    <button type="button"
                        class="slot-pill {{ $slotIsPast ? 'disabled opacity-40 cursor-not-allowed pointer-events-none' : ($isSlotActive ? 'active' : '') }}"
                        data-time="{{ $slot['time'] }}"
                        data-hour="{{ $slot['hour'] }}"
                        data-period="{{ $slot['period'] }}"
                        data-start="{{ $slot['start'] }}"
                        data-end="{{ $slot['end'] }}"
                        data-is-past="{{ $slotIsPast ? '1' : '0' }}"
                        {{ $slotIsPast ? 'disabled aria-disabled=true' : '' }}
                        title="{{ $slotIsPast ? 'Jam ini sudah terlewati' : $slot['time'] }}">
                        {{ $slot['time'] }}
                    </button>
                @endforeach
            </div>
            </div>

            <!-- CTA Button -->
            <div class="mt-4 pt-3 border-t border-slate-100">
                <button class="btn-book-session w-full h-11 rounded-[14px] bg-[#012D68] hover:bg-[#023E8A] active:bg-[#001F4D] text-white font-bold text-[14px] transition-all shadow-md">
                    Buat Janji Temu
                </button>
            </div>
        </aside>
    </div>


    <!-- ========================================== -->
    <!-- 2. MOBILE LAYOUT (Screen width < 1024px)   -->
    <!-- ========================================== -->
    <div class="mobile-layout block lg:hidden min-h-[100dvh] bg-[#F4F7FB] relative pb-[calc(92px+env(safe-area-inset-bottom,0px))]">

        <!-- Compact Clinic Navy Header with Inline Symptom Matcher -->
        <header class="bg-gradient-to-br from-[#012D68] via-[#013982] to-[#0E7C90] px-4 pb-9 text-white" style="padding-top: max(14px, env(safe-area-inset-top, 0px));">
            <div class="flex justify-between items-center gap-2">
                <!-- User Avatar -->
                @auth
                    <a href="{{ route('profile.edit') }}" class="avatar-initials w-11 h-11 border-2 border-white/80 text-[13.5px] overflow-hidden flex items-center justify-center no-underline shrink-0 shadow-xs" title="Kelola Profil Saya" aria-label="Profil Saya">
                        @if(!empty($user['avatar_url']))
                            <img src="{{ $user['avatar_url'] }}" alt="{{ $user['name'] }}" class="w-full h-full object-cover object-top">
                        @else
                            {{ $user['initials'] }}
                        @endif
                    </a>
                @else
                    <a href="{{ route('login') }}" class="avatar-initials w-11 h-11 border-2 border-white/80 text-[13.5px] no-underline shrink-0" title="Masuk" aria-label="Masuk">
                        {{ $user['initials'] }}
                    </a>
                @endauth

                <!-- Klinik Maristella Brand Logo -->
                <a href="{{ route('home') }}" class="flex items-center justify-center bg-white/15 backdrop-blur-md px-3.5 py-2 rounded-full border border-white/25 no-underline min-h-[40px]" title="Klinik Maristella">
                    <img src="{{ asset('images/maristella-logo-white.png') }}" alt="Klinik Maristella" class="h-5 w-auto object-contain" style="max-height: 20px; max-width: 124px;" />
                </a>

                <!-- Mobile Notification Bell -->
                <div class="relative shrink-0" id="mobile-notif-container">
                    <button id="mobile-notif-btn" type="button" class="glass-btn !w-11 !h-11 relative" aria-label="Notifikasi" aria-expanded="false">
                        <svg class="app-svg-icon w-[18px] h-[18px]"><use href="#icon-bell"/></svg>
                        <span id="mobile-notif-badge" class="absolute top-2.5 right-2.5 w-2 h-2 rounded-full bg-rose-500 ring-2 ring-[#012D68] {{ ($unreadCount ?? 0) > 0 ? '' : 'hidden' }}"></span>
                    </button>

                    <!-- Mobile Notification Dropdown Panel -->
                    <div id="mobile-notif-dropdown" class="hidden absolute right-0 mt-2 w-[min(320px,calc(100vw-32px))] bg-white dark:bg-[#101E35] text-slate-900 dark:text-white rounded-2xl shadow-2xl border border-slate-200 dark:border-slate-800 z-50 overflow-hidden">
                        <div class="px-4 py-3 border-b border-slate-100 dark:border-slate-800 flex items-center justify-between bg-slate-50/80 dark:bg-slate-900/50">
                            <span class="font-bold text-xs text-slate-800 dark:text-white">Notifikasi</span>
                            <span class="px-2 py-0.5 rounded-full text-[10.5px] font-bold bg-[#012D68] text-white">
                                {{ $unreadCount ?? 0 }} baru
                            </span>
                        </div>
                        <div class="max-h-64 overflow-y-auto divide-y divide-slate-100 dark:divide-slate-800/60 p-1.5">
                            @forelse(($notifications ?? []) as $notif)
                                <div class="p-2.5 hover:bg-slate-50 dark:hover:bg-slate-800/50 rounded-xl transition-colors flex items-start gap-2.5">
                                    <div class="w-8 h-8 rounded-lg flex items-center justify-center flex-shrink-0 mt-0.5
                                        @if($notif['type'] === 'bill') bg-rose-50 text-rose-600 dark:bg-rose-950/50 dark:text-rose-400
                                        @elseif($notif['type'] === 'appointment') bg-blue-50 text-[#012D68] dark:bg-blue-950/50 dark:text-blue-400
                                        @elseif($notif['type'] === 'pharmacy') bg-emerald-50 text-emerald-600 dark:bg-emerald-950/50 dark:text-emerald-400
                                        @else bg-slate-100 text-slate-600 dark:bg-slate-800 dark:text-slate-300 @endif">
                                        @if($notif['type'] === 'bill')
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                        @elseif($notif['type'] === 'appointment')
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                        @else
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                                        @endif
                                    </div>
                                    <div class="flex-1 min-w-0">
                                        <b class="text-xs font-bold text-slate-900 dark:text-white truncate block">{{ $notif['title'] }}</b>
                                        <p class="text-[11.5px] text-slate-500 dark:text-slate-400 leading-snug mt-0.5">{{ $notif['message'] }}</p>
                                    </div>
                                </div>
                            @empty
                                <div class="py-6 text-center text-xs text-slate-500">
                                    Belum ada notifikasi baru
                                </div>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>

            <!-- Personal Greeting -->
            <div class="mt-4">
                <span class="text-blue-100/90 text-[13px] font-medium block">Selamat siang, {{ explode(' ', $user['name'] ?? 'Pasien')[0] }}</span>
                <h1 class="text-[21px] leading-[1.24] font-extrabold text-white mt-0.5 tracking-tight">Bagaimana kondisi kesehatan Anda hari ini?</h1>
            </div>

            <!-- Always-visible Symptom Search Bar -->
            <div id="mobile-search-bar" class="mt-3.5">
                <div class="flex items-center gap-2.5 bg-white text-slate-900 rounded-2xl px-3.5 min-h-[48px] shadow-md border border-white/80 focus-within:ring-2 focus-within:ring-cyan-300">
                    <svg class="app-svg-icon w-[18px] h-[18px] text-[#0E7C90] shrink-0"><use href="#icon-search"/></svg>
                    <input id="mobile-search-input" type="search" placeholder="Cari keluhan (nyeri dada, pusing)..." class="flex-1 bg-transparent border-none text-slate-900 placeholder-slate-400 text-[16px] leading-normal outline-none py-2.5" aria-label="Tulis keluhan Anda">
                </div>
            </div>

            <!-- 1-Thumb Quick Symptom Chips -->
            <div class="flex items-center gap-2 mt-2.5 overflow-x-auto no-scrollbar pb-0.5">
                <button type="button" class="quick-keluhan-chip shrink-0 min-h-[34px] px-3 rounded-full bg-white/15 hover:bg-white/25 border border-white/25 text-white text-[12px] font-semibold transition-colors whitespace-nowrap" data-keluhan="Nyeri dada">Nyeri dada</button>
                <button type="button" class="quick-keluhan-chip shrink-0 min-h-[34px] px-3 rounded-full bg-white/15 hover:bg-white/25 border border-white/25 text-white text-[12px] font-semibold transition-colors whitespace-nowrap" data-keluhan="Pusing berputar">Pusing / vertigo</button>
                <button type="button" class="quick-keluhan-chip shrink-0 min-h-[34px] px-3 rounded-full bg-white/15 hover:bg-white/25 border border-white/25 text-white text-[12px] font-semibold transition-colors whitespace-nowrap" data-keluhan="Nyeri sendi">Nyeri sendi</button>
                <button type="button" class="quick-keluhan-chip shrink-0 min-h-[34px] px-3 rounded-full bg-white/15 hover:bg-white/25 border border-white/25 text-white text-[12px] font-semibold transition-colors whitespace-nowrap" data-keluhan="Sesak napas">Sesak napas</button>
            </div>

            <!-- Mobile Auto-Matched Symptom Feedback -->
            <div id="mobile-symptom-status" class="hidden mt-3 px-3.5 py-2.5 rounded-xl bg-white/95 text-[#0B1727] text-xs font-semibold flex items-center justify-between gap-2 shadow-sm">
                <span id="mobile-symptom-status-text" class="truncate"></span>
                <button type="button" id="mobile-symptom-clear" class="text-[#012D68] font-bold shrink-0 px-2 py-1 rounded-lg hover:bg-blue-50">Reset</button>
            </div>

            <!-- Next Appointment Label (Hanya tampil jika ada appointment aktif) -->
            <div id="mobile-next-appt-label" class="text-blue-100 text-[11.5px] font-bold mt-4 mb-2 {{ $appointmentMode === 'welcome' ? 'hidden' : '' }}">
                Janji temu berikutnya
            </div>

            <!-- Stacked Appointment Card (Hanya muncul jika ada appointment aktif) -->
            <div class="stacked-card bg-white dark:bg-[#101E35] text-slate-900 dark:text-white rounded-[20px] p-4 shadow-lg border border-white/60 dark:border-slate-800 transition-all duration-300 {{ $appointmentMode === 'welcome' ? 'hidden' : '' }}" data-appointment-mode="{{ $appointmentMode }}">

                <!-- State 1: SEBELUM PERIKSA (Default / Upcoming) -->
                <div id="mobile-state-before" class="appointment-state-panel flex flex-col justify-between gap-2.5 {{ $appointmentMode === 'before' ? '' : 'hidden' }}" data-status="Sebelum Periksa" aria-label="Status Janji Temu: Sebelum Periksa">
                    <span class="sr-only">Sebelum Periksa</span>
                    <div class="flex items-center justify-between gap-2">
                        <small class="text-slate-500 dark:text-slate-400 text-[11px] font-semibold">Status jadwal</small>
                        <div class="flex items-center gap-1.5">
                            <span id="mobile-before-queue-badge" class="px-2 py-0.5 rounded-full text-[10.5px] font-bold bg-blue-50 dark:bg-blue-950/60 text-[#012D68] dark:text-blue-300 border border-blue-200 dark:border-blue-800 {{ empty($nextAppointment['queue_number']) ? 'hidden' : '' }}">
                                Antrean {{ $nextAppointment['queue_number'] ?? '' }}
                            </span>
                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10.5px] font-bold bg-amber-50 dark:bg-amber-950/60 text-amber-800 dark:text-amber-400 border border-amber-200 dark:border-amber-800">
                                <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                                Mendatang
                            </span>
                        </div>
                    </div>
                    <div class="flex items-center gap-3">
                        <div class="w-12 h-12 rounded-2xl bg-blue-50 dark:bg-blue-950/50 overflow-hidden flex items-end justify-center flex-shrink-0 border border-blue-100 dark:border-blue-900">
                            <img src="{{ asset($nextAppointment['image']) }}" alt="{{ $nextAppointment['doctor_name'] }}" class="h-full w-auto object-contain object-bottom">
                        </div>
                        <div class="min-w-0 flex-1">
                            <b class="text-[14.5px] text-slate-900 dark:text-white truncate block font-bold">{{ $nextAppointment['doctor_name'] }}</b>
                            <small class="text-slate-500 dark:text-slate-400 text-[12px] block">{{ $nextAppointment['specialty'] }}</small>
                            <small class="text-[#012D68] dark:text-blue-300 text-[12px] font-semibold block mt-0.5">{{ $nextAppointment['date_time'] }}</small>
                        </div>
                    </div>
                    <div class="grid grid-cols-2 gap-2">
                        <button type="button" class="btn-reschedule min-h-[44px] rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 text-slate-700 dark:text-slate-200 font-semibold text-[12.5px] hover:bg-slate-100 dark:hover:bg-slate-700 transition-colors" onclick="window.showToast('Jadwal konsultasi dapat diatur melalui menu Jadwal.')">Ubah Jadwal</button>
                        <button type="button" class="btn-join-call min-h-[44px] rounded-xl bg-[#012D68] hover:bg-[#023E8A] text-white font-bold text-[12.5px] flex items-center justify-center gap-1.5 shadow-xs" onclick="window.showToast('Menghubungkan ke ruang panggilan video Dr. Saran Mitchell...')">
                            <svg class="app-svg-icon w-4 h-4"><use href="#icon-vid"/></svg>
                            <span>Masuk</span>
                        </button>
                    </div>
                </div>

                <!-- State 2: SESUDAH PERIKSA (Meminta Pembayaran / Unpaid) -->
                <div id="mobile-state-after" class="appointment-state-panel flex flex-col justify-between gap-2.5 {{ $appointmentMode === 'after' ? '' : 'hidden' }}" data-status="Sesudah Periksa" aria-label="Status Janji Temu: Sesudah Periksa">
                    <span class="sr-only">Sesudah Periksa</span>
                    <div class="flex items-center justify-between gap-2">
                        <div class="flex items-center gap-1.5">
                            <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span>
                            <small class="text-slate-500 dark:text-slate-400 text-[11px] font-bold">Tagihan Pemeriksaan</small>
                        </div>
                        <span id="mobile-unpaid-badge" class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10.5px] font-bold bg-rose-50 dark:bg-rose-950/60 text-rose-700 dark:text-rose-300 border border-rose-200 dark:border-rose-800">
                            BELUM LUNAS
                        </span>
                    </div>
                    <div class="flex items-center gap-3">
                        <div class="relative w-12 h-12 rounded-2xl bg-blue-50 dark:bg-blue-950/50 overflow-hidden flex items-end justify-center flex-shrink-0 border border-blue-100 dark:border-blue-900">
                            <img id="mobile-after-doc-img" src="{{ asset($nextAppointment['image']) }}" alt="{{ $nextAppointment['doctor_name'] }}" class="h-full w-auto object-contain object-bottom">
                            <span class="absolute bottom-0 right-0 bg-emerald-500 text-white rounded-tl-lg p-0.5" title="Selesai">
                                <svg class="w-2.5 h-2.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg>
                            </span>
                        </div>
                        <div class="min-w-0 flex-1">
                            <b id="mobile-after-doc-name" class="text-[14px] text-slate-900 dark:text-white truncate block font-bold">{{ $nextAppointment['doctor_name'] }}</b>
                            <div class="flex items-center gap-1.5 text-[11px] mt-0.5 truncate">
                                <span class="text-slate-500 dark:text-slate-400">Selesai</span>
                                <span class="text-slate-300 dark:text-slate-600">&bull;</span>
                                <span id="mobile-status-pill" class="text-rose-600 dark:text-rose-400 font-semibold truncate">Menunggu Kasir</span>
                            </div>
                            <div class="flex items-baseline justify-between text-[11px] mt-0.5">
                                <div class="flex items-baseline gap-1">
                                    <span class="text-slate-500 text-[10.5px]">Total:</span>
                                    <b id="mobile-total-display" class="text-[14px] font-extrabold text-[#012D68] dark:text-blue-400 tabular-nums">Rp {{ number_format((float) ($nextAppointment['total_amount'] ?? 435000), 0, ',', '.') }}</b>
                                </div>
                                <span id="mobile-after-ref-code" class="text-[10px] text-slate-500 dark:text-slate-400 font-mono">{{ $nextAppointment['booking_code'] }}</span>
                            </div>
                        </div>
                    </div>
                    <!-- Penetapan Tindakan & Resep oleh Dokter Mobile (Readonly) -->
                    <div class="px-3 py-2 bg-slate-100 dark:bg-slate-800/80 rounded-xl border border-slate-200/80 dark:border-slate-700/80 text-[11px] flex items-center justify-between gap-2" id="mobile-tariff-badge-container">
                        <span class="text-slate-500 dark:text-slate-400 font-medium">Keputusan dokter</span>
                        <span id="mobile-tariff-badge" class="font-bold text-[#012D68] dark:text-blue-300 inline-flex items-center gap-1 truncate">
                            <svg class="w-3.5 h-3.5 text-emerald-600 dark:text-emerald-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            <span id="mobile-tariff-label" class="truncate">{{ ($nextAppointment['tariff_plan'] ?? 'with_medicine') === 'with_medicine' ? 'Konsultasi + Resep Obat' : 'Hanya Konsultasi Dokter' }}</span>
                        </span>
                    </div>
                    <p id="mobile-medicine-summary" class="text-[11px] text-slate-500 dark:text-slate-400 truncate {{ empty($bill['medications']) ? 'hidden' : '' }}" title="{{ collect($bill['medications'])->pluck('name')->implode(', ') }}">
                        Obat: <span class="font-semibold text-slate-700 dark:text-slate-200">{{ collect($bill['medications'])->pluck('name')->implode(', ') }}</span>
                        &middot; Rp {{ number_format((float) $bill['medicine_cost'], 0, ',', '.') }}
                    </p>
                    <div id="mobile-action-buttons-unpaid" class="grid grid-cols-1 gap-2">
                        <button type="button" class="btn-open-bill-drawer min-h-[44px] rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 text-slate-800 dark:text-slate-200 font-semibold text-[12.5px] flex items-center justify-center gap-1.5 transition-colors">
                            <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
                            <span>Lihat Rincian Harga</span>
                        </button>
                    </div>
                    <div id="mobile-action-buttons-paid" class="hidden grid grid-cols-2 gap-2">
                        <button type="button" class="btn-open-success-modal min-h-[44px] rounded-xl border border-emerald-200 dark:border-emerald-800 bg-emerald-50 dark:bg-emerald-950/50 text-emerald-800 dark:text-emerald-300 font-semibold text-[12px] flex items-center justify-center gap-1.5">
                            <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
                            <span>Lihat Kuitansi</span>
                        </button>
                        <button type="button" class="btn-print-receipt min-h-[44px] rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-[12px] flex items-center justify-center gap-1.5">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><polyline points="6 9 6 2 18 2 18 9"/><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><rect x="6" y="14" width="12" height="8"/></svg>
                            <span>Cetak Bukti</span>
                        </button>
                    </div>
                </div>
            </div>
        </header>

        <!-- Clean Curved Sheet Body -->
        <section class="sheet bg-[#F4F7FB] rounded-t-[26px] -mt-5 px-4 pt-5 pb-4 space-y-5">

            <!-- Direct Primary Booking CTA -->
            <div class="p-4 rounded-2xl bg-white border border-[#DCE4EE] shadow-[0_6px_20px_-10px_rgba(1,45,104,0.12)] flex flex-col gap-3">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <b class="text-[15px] text-[#0B1727] block leading-snug">Daftar konsultasi dokter</b>
                        <p class="text-[12.5px] text-[#4E5E73] mt-0.5 leading-snug">Antrean hari ini atau booking per jam minimal H-3.</p>
                    </div>
                    <span class="shrink-0 inline-flex items-center px-2.5 py-1 rounded-full bg-[#ECFDF5] text-[#047857] border border-[#A7F3D0] text-[11px] font-bold">Buka</span>
                </div>
                <button type="button" class="btn-book-session w-full min-h-[48px] rounded-xl bg-[#012D68] hover:bg-[#001C42] active:opacity-90 text-white font-bold text-[14.5px] shadow-sm transition-colors">
                    Buat Janji Temu Sekarang
                </button>
            </div>

            <!-- Scannable Full-Width Doctor List (Zero Clipping, Zero Clutter) -->
            <div>
                <div class="flex justify-between items-baseline mb-2.5 px-0.5">
                    <h2 class="text-[16px] text-[#0B1727] font-bold tracking-tight">Dokter spesialis kami</h2>
                    <span class="text-[12px] text-[#4E5E73] font-medium">Ketuk untuk pilih</span>
                </div>

                <div class="flex flex-col gap-2.5" id="mobile-doctors-list">
                    @foreach ($doctors as $index => $doc)
                        @php
                            $mCardBg = match($doc['category']) {
                                'Cardiologist' => 'bg-rose-50 border-rose-100',
                                'Neurologist' => 'bg-indigo-50 border-indigo-100',
                                default => 'bg-sky-50 border-sky-100'
                            };
                            $mBadgeTone = match($doc['category']) {
                                'Cardiologist' => 'bg-rose-50 text-rose-700 border-rose-200/80',
                                'Neurologist' => 'bg-indigo-50 text-indigo-700 border-indigo-200/80',
                                default => 'bg-[#EFF6FF] text-[#012D68] border-blue-200/80'
                            };
                        @endphp
                        <div class="doctor-card !flex-row !items-center !p-3 !gap-3 !rounded-2xl !bg-white !border !border-[#DCE4EE] !shadow-[0_2px_10px_-4px_rgba(1,45,104,0.08)] hover:!translate-y-0 active:scale-[0.99] cursor-pointer {{ $index === 2 ? 'selected' : '' }}"
                             role="button"
                             tabindex="0"
                             data-id="{{ $doc['id'] }}"
                             data-name="{{ $doc['name'] }}"
                             data-specialty="{{ $doc['specialty'] }}"
                             data-category="{{ $doc['category'] }}"
                             data-price="{{ $doc['price'] }}"
                             data-initials="{{ $doc['initials'] }}"
                             data-image="{{ asset($doc['image']) }}"
                             data-availability="{{ $doc['availability'] }}"
                             data-experience="{{ $doc['experience'] }}"
                             data-patients="{{ $doc['patients'] }}">
                            <div class="w-16 h-16 rounded-2xl {{ $mCardBg }} border overflow-hidden flex items-end justify-center shrink-0">
                                <img src="{{ asset($doc['image']) }}" alt="{{ $doc['name'] }}" onerror="this.src='{{ asset('images/doctors/doctor-1.png') }}'" class="h-[96%] w-auto max-w-full object-contain object-bottom pointer-events-none">
                            </div>
                            <div class="min-w-0 flex-1 text-left">
                                <b class="text-[15px] font-bold text-[#0B1727] block truncate leading-snug">{{ $doc['name'] }}</b>
                                <span class="inline-flex items-center mt-1 px-2 py-0.5 rounded-full text-[11px] font-semibold border {{ $mBadgeTone }}">{{ $doc['specialty'] }}</span>
                                <div class="mt-1.5 flex items-center gap-2 text-[11.5px] text-[#4E5E73] tabular-nums">
                                    <span>{{ $doc['experience'] }}</span>
                                    <span class="text-slate-300">&bull;</span>
                                    <span>{{ $doc['patients'] }}</span>
                                </div>
                            </div>
                            <svg class="w-5 h-5 text-slate-400 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Quick Services Grid -->
            <div>
                <h2 class="text-[16px] text-[#0B1727] font-bold tracking-tight mb-2.5 px-0.5">Akses cepat</h2>
                <div class="grid grid-cols-3 gap-2.5">
                    <a href="{{ route('calendar') }}" class="flex flex-col items-center justify-center gap-2 min-h-[82px] px-2 py-3 rounded-2xl bg-white border border-[#DCE4EE] text-[#0B1727] no-underline active:bg-slate-50 transition-colors">
                        <span class="w-10 h-10 rounded-xl bg-[#EFF6FF] text-[#012D68] grid place-items-center">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="4.5" width="18" height="17" rx="2.5"/><path d="M16 2.5v4M8 2.5v4M3 10h18"/></svg>
                        </span>
                        <span class="text-[12px] font-semibold text-center leading-tight">Jadwal</span>
                    </a>
                    <a href="{{ route('rekam-medis') }}" class="flex flex-col items-center justify-center gap-2 min-h-[82px] px-2 py-3 rounded-2xl bg-white border border-[#DCE4EE] text-[#0B1727] no-underline active:bg-slate-50 transition-colors">
                        <span class="w-10 h-10 rounded-xl bg-teal-50 text-[#0E7C90] grid place-items-center">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24" aria-hidden="true"><path d="M14 2.5H6a2 2 0 0 0-2 2v15a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8.5z"/><path d="M14 2.5v6h6M8.5 13.5h7M8.5 17.5h4.5"/></svg>
                        </span>
                        <span class="text-[12px] font-semibold text-center leading-tight">Rekam Medis</span>
                    </a>
                    <a href="{{ route('profile.edit') }}" class="flex flex-col items-center justify-center gap-2 min-h-[82px] px-2 py-3 rounded-2xl bg-white border border-[#DCE4EE] text-[#0B1727] no-underline active:bg-slate-50 transition-colors">
                        <span class="w-10 h-10 rounded-xl bg-slate-100 text-slate-700 grid place-items-center">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="8" r="3.8"/><path d="M4.5 20.5a7.5 7.5 0 0 1 15 0"/></svg>
                        </span>
                        <span class="text-[12px] font-semibold text-center leading-tight">Profil Saya</span>
                    </a>
                </div>
            </div>

            <!-- Clinic Service Hours Card -->
            <div class="p-4 rounded-2xl bg-white border border-[#DCE4EE] flex items-center gap-3.5">
                <span class="w-11 h-11 rounded-xl bg-[#ECFDF5] text-[#059669] grid place-items-center shrink-0" aria-hidden="true">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>
                </span>
                <div class="min-w-0">
                    <b class="text-[13.5px] font-bold text-[#0B1727] block">Jam layanan Klinik Maristella</b>
                    <p class="text-[12px] text-[#4E5E73] mt-0.5 tabular-nums">Senin - Sabtu &middot; 08:00 - 21:00 WIB</p>
                </div>
            </div>
        </section>

        <!-- Unified Labeled Mobile Bottom Navigation -->
        @include('layouts.portal-mobile-nav', [
            'portalRole' => 'patient',
            'activeNav' => 'home',
        ])

        <!-- Mobile Doctor Detail & Booking Bottom Sheet Modal -->
        <div id="mobile-sheet-backdrop" class="mobile-sheet-backdrop"></div>
        <div id="mobile-detail-sheet" class="mobile-sheet" style="padding-bottom: max(20px, env(safe-area-inset-bottom, 0px));">
            <!-- Drag Handle & Close -->
            <div class="relative flex items-center justify-center mb-3 min-h-[36px]">
                <div class="w-11 h-1.5 bg-slate-300 rounded-full"></div>
                <button id="mobile-sheet-close" type="button" class="absolute right-0 w-11 h-11 rounded-full bg-slate-100 text-slate-600 hover:text-slate-900 flex items-center justify-center" aria-label="Tutup Detail">
                    <svg class="app-svg-icon w-5 h-5"><use href="#icon-close"/></svg>
                </button>
            </div>

            <!-- Doctor Profile -->
            <div class="flex items-center gap-3">
                <div class="w-16 h-16 rounded-[14px] bg-blue-50 overflow-hidden flex items-end justify-center flex-shrink-0 shadow-sm border border-blue-100">
                    <img id="m-pav-img" src="{{ asset($selectedDoctor['image']) }}" alt="{{ $selectedDoctor['name'] }}" class="h-full w-auto object-contain object-bottom">
                </div>
                <div class="min-w-0">
                    <h3 id="m-pn" class="text-[17px] font-bold text-slate-900 leading-tight truncate">{{ $selectedDoctor['name'] }}</h3>
                    <small id="m-ps" class="text-slate-500 text-[12px] block">{{ $selectedDoctor['specialty'] }}</small>
                </div>
            </div>

            <!-- Stat Tiles (Solid Clean Surface, No Gradient) -->
            <div class="pricing-card mt-4 border border-slate-200/90 rounded-[20px] p-3.5 bg-slate-50 shadow-xs">
                <div class="grid grid-cols-3 gap-1.5">
                    <div class="stat-tile bg-white border border-slate-200/80 rounded-[12px] p-2 text-center shadow-xs">
                        <i class="w-6 h-6 rounded-full bg-emerald-100 text-emerald-700 grid place-items-center mx-auto mb-1">
                            <svg class="app-svg-icon w-3 h-3"><use href="#icon-clock"/></svg>
                        </i>
                        <small class="text-[8.5px] text-slate-400 font-medium block">Sistem</small>
                        <b class="text-[10.5px] text-slate-900 font-bold block mt-0.5">Antrean Harian</b>
                    </div>
                    <div class="stat-tile bg-white border border-slate-200/80 rounded-[12px] p-2 text-center shadow-xs">
                        <i class="w-6 h-6 rounded-full bg-sky-100 text-sky-700 grid place-items-center mx-auto mb-1">
                            <svg class="app-svg-icon w-3 h-3"><use href="#icon-cal"/></svg>
                        </i>
                        <small class="text-[8.5px] text-slate-400 font-medium block">Pengalaman</small>
                        <b id="m-pav-exp" class="text-[10.5px] text-slate-900 font-bold block mt-0.5">{{ $selectedDoctor['experience'] }}</b>
                    </div>
                    <div class="stat-tile bg-white border border-slate-200/80 rounded-[12px] p-2 text-center shadow-xs">
                        <i class="w-6 h-6 rounded-full bg-amber-100 text-amber-700 grid place-items-center mx-auto mb-1">
                            <svg class="app-svg-icon w-3 h-3"><use href="#icon-user"/></svg>
                        </i>
                        <small class="text-[8.5px] text-slate-400 font-medium block">Pasien</small>
                        <b id="m-pav-patients" class="text-[10.5px] text-slate-900 font-bold block mt-0.5">{{ $selectedDoctor['patients'] }}</b>
                    </div>
                </div>
            </div>

            <!-- Date Selection -->
            <div class="flex items-center justify-between mt-4 mb-2">
                <div class="font-semibold text-[13.5px] text-[var(--color-text)]">Pilih Tanggal &amp; Waktu</div>
                <div class="flex items-center gap-1.5 text-xs text-slate-500 font-medium">
                    <span class="week-month-label text-[11px] font-semibold text-slate-700 dark:text-slate-300">{{ $currentMonthYear ?? date('M Y') }}</span>
                    <div class="flex items-center gap-0.5">
                        <button type="button" class="btn-prev-week w-5 h-5 rounded hover:bg-slate-100 dark:hover:bg-slate-800 disabled:opacity-30 disabled:cursor-not-allowed flex items-center justify-center text-slate-600 dark:text-slate-400 transition-colors" title="Minggu Sebelumnya">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
                        </button>
                        <button type="button" class="btn-next-week w-5 h-5 rounded hover:bg-slate-100 dark:hover:bg-slate-800 flex items-center justify-center text-slate-600 dark:text-slate-400 transition-colors" title="Minggu Berikutnya">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                        </button>
                    </div>
                </div>
            </div>

            <div class="days-container grid grid-cols-7 gap-1" id="mobile-days-container">
                @php
                    $isFirstDayTodayMobile = ($bookingDays[$activeDayIndex ?? 0]['is_today'] ?? false);
                @endphp
                @foreach ($bookingDays ?? [] as $index => $day)
                    @php
                        $isDayDisabled = ! empty($day['is_disabled']) || ! empty($day['is_past']);
                        $dayTitle = ! empty($day['is_past'])
                            ? 'Tanggal sudah terlewati'
                            : (! empty($day['is_within_lead_gap'])
                                ? 'Booking per jam minimal 3 hari sebelum kedatangan (H-3)'
                                : (! empty($day['is_too_far'])
                                    ? 'Tanggal booking maksimal 14 hari ke depan'
                                    : ($day['is_today'] ? 'Hari ini (Antrean Klinik)' : $day['full_date'].' (Booking Per Jam)')));
                    @endphp
                    <button type="button"
                        class="day-pill text-[10px] py-1 {{ $isDayDisabled ? 'disabled opacity-40 cursor-not-allowed pointer-events-none' : ($index === ($activeDayIndex ?? 0) ? 'active' : '') }}"
                        data-day="{{ $day['name'] }}"
                        data-date="{{ $day['date'] }}"
                        data-full-date="{{ $day['full_date'] }}"
                        data-is-past="{{ $day['is_past'] ? '1' : '0' }}"
                        data-is-within-lead-gap="{{ ! empty($day['is_within_lead_gap']) ? '1' : '0' }}"
                        data-is-too-far="{{ ! empty($day['is_too_far']) ? '1' : '0' }}"
                        data-is-today="{{ $day['is_today'] ? '1' : '0' }}"
                        {{ $isDayDisabled ? 'disabled aria-disabled=true' : '' }}
                        title="{{ $dayTitle }}">
                        <small class="text-[8.5px]">{{ $day['name'] }}</small>
                        <b class="text-[13px]">{{ $day['date'] }}</b>
                    </button>
                @endforeach
            </div>

            <!-- Compact Daily Queue Info & Time Slots Selection -->
            <div class="mt-3 mb-2 px-3 py-2 rounded-xl bg-[#EFF6FF] dark:bg-blue-950/40 border border-[#BFDBFE] dark:border-blue-800/80">
                <p id="mobile-daily-queue-info" class="text-[11px] text-slate-700 dark:text-slate-200 leading-snug">
                    Memuat antrean harian...
                </p>
            </div>

            <div id="mobile-queue-mode-panel" class="mb-3 p-3 rounded-2xl bg-white/75 dark:bg-slate-800/70 backdrop-blur-md border border-white/80 dark:border-slate-700/70 shadow-sm {{ $isFirstDayTodayMobile ? '' : 'hidden' }}">
                <b class="text-[11.5px] font-bold text-slate-900 dark:text-white block">Booking Hari Ini: Mengikuti Antrean Klinik</b>
                <p class="text-[10.5px] text-slate-600 dark:text-slate-300 mt-0.5 leading-relaxed">
                    Tidak memilih jam. Anda langsung masuk antrean klinik hari ini. Booking per jam minimal H-3 (3 hari sebelum datang).
                </p>
            </div>

            <div id="mobile-hourly-mode-panel" class="{{ $isFirstDayTodayMobile ? 'hidden' : '' }}">
            <div class="mb-1.5 flex items-center justify-between">
                <span class="text-[11.5px] font-bold text-slate-700 dark:text-slate-300">Pilih Jam Kedatangan (Per Jam · H-3)</span>
                <span class="text-[10.5px] text-slate-400 font-medium">08:00 - 17:00 WIB</span>
            </div>
            <div class="slot-filter-chips flex items-center gap-1.5 mb-2 overflow-x-auto pb-0.5 no-scrollbar" id="mobile-slot-filters">
                <button type="button" class="slot-filter-chip active text-[10px] px-2 py-0.5 rounded-lg border border-[#012D68] bg-[#012D68] text-white font-semibold transition-all whitespace-nowrap" data-period="all">Semua</button>
                <button type="button" class="slot-filter-chip text-[10px] px-2 py-0.5 rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-600 dark:text-slate-300 font-semibold hover:border-slate-300 transition-all whitespace-nowrap" data-period="morning">Pagi (08:00 - 11:00)</button>
                <button type="button" class="slot-filter-chip text-[10px] px-2 py-0.5 rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-600 dark:text-slate-300 font-semibold hover:border-slate-300 transition-all whitespace-nowrap" data-period="afternoon">Siang (12:00 - 15:00)</button>
                <button type="button" class="slot-filter-chip text-[10px] px-2 py-0.5 rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-600 dark:text-slate-300 font-semibold hover:border-slate-300 transition-all whitespace-nowrap" data-period="evening">Sore (16:00 - 17:00)</button>
            </div>

            <div class="slots-container grid grid-cols-3 gap-1.5 max-h-[190px] overflow-y-auto pr-0.5" id="mobile-slots-container">
                @php
                    $firstActiveSlotFoundMobile = false;
                @endphp
                @foreach ($timeSlots ?? [] as $slot)
                    @php
                        $slotIsPast = $isFirstDayToday && (($currentHour ?? 0) >= $slot['hour']);
                        $isSlotActive = false;
                        if (! $slotIsPast && ! $firstActiveSlotFoundMobile) {
                            $isSlotActive = true;
                            $firstActiveSlotFoundMobile = true;
                        }
                    @endphp
                    <button type="button"
                        class="slot-pill min-h-[38px] py-1 text-[11px] {{ $slotIsPast ? 'disabled opacity-40 cursor-not-allowed pointer-events-none' : ($isSlotActive ? 'active' : '') }}"
                        data-time="{{ $slot['time'] }}"
                        data-hour="{{ $slot['hour'] }}"
                        data-period="{{ $slot['period'] }}"
                        data-start="{{ $slot['start'] }}"
                        data-end="{{ $slot['end'] }}"
                        data-is-past="{{ $slotIsPast ? '1' : '0' }}"
                        {{ $slotIsPast ? 'disabled aria-disabled=true' : '' }}
                        title="{{ $slotIsPast ? 'Jam ini sudah terlewati' : $slot['time'] }}">
                        {{ $slot['time'] }}
                    </button>
                @endforeach
            </div>
            </div>

            <!-- CTA Button -->
            <button class="btn-book-session w-full min-h-[48px] rounded-[14px] bg-[#012D68] hover:bg-[#001C42] text-white font-bold text-[15px] mt-5 shadow-md">
                Buat Janji Temu
            </button>
        </div>
    </div>

    <!-- ========================================== -->
    <!-- 3. BOOKING REGISTRATION MODAL              -->
    <!-- ========================================== -->
    <div id="booking-modal-backdrop" class="modal-backdrop fixed inset-0 bg-slate-900/45 backdrop-blur-sm z-50 hidden opacity-0 transition-opacity duration-200 flex items-end sm:items-center justify-center p-0 sm:p-4">
        <div id="booking-modal" class="modal-dialog liquid-glass-modal w-full max-w-2xl rounded-t-[26px] sm:rounded-[28px] flex flex-col max-h-[92dvh] overflow-hidden transform scale-95 transition-all duration-200" role="dialog" aria-modal="true" aria-labelledby="modal-title">
            
            <!-- Modal Header -->
            <div class="px-6 py-4 border-b border-white/60 dark:border-slate-700/60 flex items-center justify-between bg-white/55 dark:bg-slate-900/55 backdrop-blur-md sticky top-0 z-10">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-white/85 dark:bg-blue-950/60 text-[#012D68] dark:text-blue-300 border border-white/90 dark:border-blue-800/60 shadow-xs flex items-center justify-center flex-shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    </div>
                    <div>
                        <h3 id="modal-title" class="text-[17px] font-bold text-slate-900 dark:text-white leading-tight">Pendaftaran Sesi Konsultasi</h3>
                        <p class="text-[12px] text-slate-600 dark:text-slate-300 mt-0.5">Lengkapi keluhan dan detail kesehatan Anda sebelum sesi dimulai</p>
                    </div>
                </div>
                <button type="button" id="btn-close-modal" class="w-10 h-10 rounded-full bg-white/70 dark:bg-slate-800/70 border border-white/80 dark:border-slate-700 text-slate-500 hover:text-slate-800 hover:bg-white dark:hover:bg-slate-800 dark:hover:text-white flex items-center justify-center transition-colors cursor-pointer" aria-label="Tutup formulir">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <!-- Modal Body (Scrollable) -->
            <div class="p-6 overflow-y-auto space-y-5 text-slate-800 dark:text-slate-200">
                
                <!-- Auto-Matched Doctor & Schedule Summary Pill -->
                <div class="p-4 rounded-2xl bg-sky-50/75 dark:bg-slate-800/65 backdrop-blur-md border border-white/85 dark:border-slate-700/80 shadow-xs space-y-3">
                    <div class="flex items-center justify-between gap-3">
                        <div class="flex items-center gap-3 min-w-0">
                            <div class="w-12 h-12 rounded-xl bg-white/90 overflow-hidden flex items-center justify-center flex-shrink-0 border border-white shadow-xs">
                                <img id="modal-doc-img" src="{{ asset('images/doctors/doctor-2.png') }}" alt="Dokter" class="w-full h-full object-cover object-top">
                                <span id="modal-doc-initials" class="hidden font-bold text-blue-900 text-sm">AK</span>
                            </div>
                            <div class="min-w-0">
                                <div class="flex items-center gap-1.5 flex-wrap">
                                    <b id="modal-doc-name" class="text-[14px] text-slate-900 dark:text-white font-bold truncate">Dr. Anaya Kapoor</b>
                                    <span id="modal-auto-match-badge" class="px-2 py-0.5 rounded-full text-[9.5px] font-bold bg-emerald-100/90 text-emerald-800 border border-emerald-200/80 whitespace-nowrap">Disesuaikan Keluhan</span>
                                </div>
                                <span id="modal-doc-specialty" class="text-[12px] text-slate-600 dark:text-slate-300 block truncate">Neurologist</span>
                                <div class="flex items-center gap-2 mt-1 text-[11.5px] font-semibold text-[#012D68] dark:text-blue-300">
                                    <span class="inline-flex items-center gap-1">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                                        <span id="modal-doc-schedule">{{ ($bookingDays[$activeDayIndex ?? 0]['name'] ?? 'Hari Ini').' '.($bookingDays[$activeDayIndex ?? 0]['date'] ?? '') }} · {{ ($bookingDays[$activeDayIndex ?? 0]['is_today'] ?? true) ? 'Antrean Klinik' : '13:00 WIB' }}</span>
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div class="text-right flex-shrink-0">
                            <small class="text-[11px] text-slate-500 dark:text-slate-400 block">Biaya Pemeriksaan</small>
                            <span class="text-[12px] font-bold text-slate-800 dark:text-slate-200">Ditentukan Dokter</span>
                        </div>
                    </div>
                    <div class="px-3.5 py-2 rounded-xl bg-white/80 dark:bg-blue-950/50 border border-white/90 dark:border-blue-800/70 text-[11.5px] text-slate-700 dark:text-slate-200 flex items-center justify-between gap-2">
                        <span id="modal-daily-queue-info" class="leading-snug">Antrean Harian</span>
                    </div>
                </div>

                <!-- Form Inputs -->
                <form id="booking-intake-form" onsubmit="return false;" class="space-y-4">
                    
                    <!-- Patient Name & Phone -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                        <div>
                            <label for="reg-patient-name" class="block text-[12.5px] font-semibold text-slate-700 dark:text-slate-300 mb-1.5">
                                Nama Pasien <span class="text-rose-500">*</span>
                            </label>
                            <input type="text" id="reg-patient-name" value="{{ $user['name'] }}" required placeholder="Nama lengkap pasien" class="w-full min-h-[44px] px-3.5 py-2.5 rounded-xl border border-slate-200/90 dark:border-slate-700 bg-white/80 dark:bg-slate-900/75 text-slate-900 dark:text-white text-[13px] focus:bg-white focus:border-[#0891B2] focus:ring-2 focus:ring-cyan-500/20 outline-none transition-all">
                        </div>
                        <div>
                            <label for="reg-patient-phone" class="block text-[12.5px] font-semibold text-slate-700 dark:text-slate-300 mb-1.5">
                                No. WhatsApp / HP <span class="text-rose-500">*</span>
                            </label>
                            <input type="tel" id="reg-patient-phone" value="0812-9988-7766" required placeholder="Contoh: 081234567890" class="w-full min-h-[44px] px-3.5 py-2.5 rounded-xl border border-slate-200/90 dark:border-slate-700 bg-white/80 dark:bg-slate-900/75 text-slate-900 dark:text-white text-[13px] focus:bg-white focus:border-[#0891B2] focus:ring-2 focus:ring-cyan-500/20 outline-none transition-all">
                        </div>
                    </div>

                    <!-- Symptoms / Gejala (Wajib) -->
                    <div>
                        <div class="flex items-center justify-between mb-1.5">
                            <label for="reg-symptoms" class="text-[12.5px] font-semibold text-slate-700 dark:text-slate-300">
                                Gejala / Keluhan Utama <span class="text-rose-500">*</span>
                            </label>
                            <span class="text-[11px] text-slate-500 dark:text-slate-400">Pilih cepat atau ketik manual</span>
                        </div>

                        <!-- Quick Symptom Tags -->
                        <div class="flex flex-wrap gap-1.5 mb-2.5" id="quick-symptoms-chips">
                            <button type="button" class="symptom-chip text-[11.5px] font-medium px-3 py-1.5 rounded-full bg-white/80 dark:bg-slate-800/80 border border-slate-200/90 dark:border-slate-700 hover:border-[#012D68] hover:bg-blue-50/80 dark:hover:bg-blue-950/40 text-slate-700 dark:text-slate-200 transition-all cursor-pointer" data-symptom="Sakit kepala berdenyut">+ Sakit Kepala</button>
                            <button type="button" class="symptom-chip text-[11.5px] font-medium px-3 py-1.5 rounded-full bg-white/80 dark:bg-slate-800/80 border border-slate-200/90 dark:border-slate-700 hover:border-[#012D68] hover:bg-blue-50/80 dark:hover:bg-blue-950/40 text-slate-700 dark:text-slate-200 transition-all cursor-pointer" data-symptom="Demam tinggi">+ Demam</button>
                            <button type="button" class="symptom-chip text-[11.5px] font-medium px-3 py-1.5 rounded-full bg-white/80 dark:bg-slate-800/80 border border-slate-200/90 dark:border-slate-700 hover:border-[#012D68] hover:bg-blue-50/80 dark:hover:bg-blue-950/40 text-slate-700 dark:text-slate-200 transition-all cursor-pointer" data-symptom="Pusing & mual">+ Pusing / Vertigo</button>
                            <button type="button" class="symptom-chip text-[11.5px] font-medium px-3 py-1.5 rounded-full bg-white/80 dark:bg-slate-800/80 border border-slate-200/90 dark:border-slate-700 hover:border-[#012D68] hover:bg-blue-50/80 dark:hover:bg-blue-950/40 text-slate-700 dark:text-slate-200 transition-all cursor-pointer" data-symptom="Nyeri persendian & kaku">+ Nyeri Sendi</button>
                            <button type="button" class="symptom-chip text-[11.5px] font-medium px-3 py-1.5 rounded-full bg-white/80 dark:bg-slate-800/80 border border-slate-200/90 dark:border-slate-700 hover:border-[#012D68] hover:bg-blue-50/80 dark:hover:bg-blue-950/40 text-slate-700 dark:text-slate-200 transition-all cursor-pointer" data-symptom="Sesak napas ringan">+ Sesak Napas</button>
                            <button type="button" class="symptom-chip text-[11.5px] font-medium px-3 py-1.5 rounded-full bg-white/80 dark:bg-slate-800/80 border border-slate-200/90 dark:border-slate-700 hover:border-[#012D68] hover:bg-blue-50/80 dark:hover:bg-blue-950/40 text-slate-700 dark:text-slate-200 transition-all cursor-pointer" data-symptom="Nyeri dada sebelah kiri">+ Nyeri Dada</button>
                        </div>

                        <textarea id="reg-symptoms" rows="3" required placeholder="Jelaskan keluhan Anda — dokter akan disesuaikan otomatis..." class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200/90 dark:border-slate-700 bg-white/80 dark:bg-slate-900/75 text-slate-900 dark:text-white text-[13px] focus:bg-white focus:border-[#0891B2] focus:ring-2 focus:ring-cyan-500/20 outline-none transition-all resize-none"></textarea>
                        <p id="symptoms-error" class="hidden text-rose-600 text-[11.5px] mt-1 font-medium">Mohon tuliskan gejala atau keluhan yang dirasakan.</p>
                    </div>

                    <!-- Duration (Sudah Berapa Lama) (Wajib) -->
                    <div>
                        <label class="block text-[12.5px] font-semibold text-slate-700 dark:text-slate-300 mb-1.5">
                            Sudah Berapa Lama Dirasakan? <span class="text-rose-500">*</span>
                        </label>
                        <div class="grid grid-cols-2 sm:grid-cols-4 gap-2.5" id="duration-selector">
                            <button type="button" class="duration-pill min-h-[48px] py-2 px-3 rounded-xl bg-white/80 dark:bg-slate-800/75 border border-slate-200/90 dark:border-slate-700 text-center text-[12px] font-semibold text-slate-700 dark:text-slate-200 hover:border-[#012D68] transition-all cursor-pointer" data-duration="< 24 Jam">
                                &lt; 24 Jam
                                <small class="block text-[10px] text-slate-500 dark:text-slate-400 font-normal mt-0.5">Baru muncul</small>
                            </button>
                            <button type="button" class="duration-pill active min-h-[48px] py-2 px-3 rounded-xl bg-white/80 dark:bg-slate-800/75 border border-slate-200/90 dark:border-slate-700 text-center text-[12px] font-semibold text-slate-700 dark:text-slate-200 hover:border-[#012D68] transition-all cursor-pointer" data-duration="1 - 3 Hari">
                                1 - 3 Hari
                                <small class="block text-[10px] text-slate-500 dark:text-slate-400 font-normal mt-0.5">Beberapa hari</small>
                            </button>
                            <button type="button" class="duration-pill min-h-[48px] py-2 px-3 rounded-xl bg-white/80 dark:bg-slate-800/75 border border-slate-200/90 dark:border-slate-700 text-center text-[12px] font-semibold text-slate-700 dark:text-slate-200 hover:border-[#012D68] transition-all cursor-pointer" data-duration="1 - 2 Minggu">
                                1 - 2 Minggu
                                <small class="block text-[10px] text-slate-500 dark:text-slate-400 font-normal mt-0.5">Subakut</small>
                            </button>
                            <button type="button" class="duration-pill min-h-[48px] py-2 px-3 rounded-xl bg-white/80 dark:bg-slate-800/75 border border-slate-200/90 dark:border-slate-700 text-center text-[12px] font-semibold text-slate-700 dark:text-slate-200 hover:border-[#012D68] transition-all cursor-pointer" data-duration="> 1 Bulan">
                                &gt; 1 Bulan
                                <small class="block text-[10px] text-slate-500 dark:text-slate-400 font-normal mt-0.5">Kronis / Menahun</small>
                            </button>
                        </div>
                        <input type="hidden" id="reg-duration" value="1 - 3 Hari">
                    </div>

                    <!-- Severity Level -->
                    <div>
                        <label class="block text-[12.5px] font-semibold text-slate-700 dark:text-slate-300 mb-1.5">
                            Tingkat Keparahan / Skala Gangguan
                        </label>
                        <div class="grid grid-cols-3 gap-2.5" id="severity-selector">
                            <button type="button" class="severity-pill min-h-[48px] py-2 px-3 rounded-xl bg-white/80 dark:bg-slate-800/75 border border-slate-200/90 dark:border-slate-700 text-center text-[12px] font-semibold text-slate-700 dark:text-slate-200 hover:border-emerald-500 transition-all cursor-pointer" data-severity="Ringan">
                                <span class="inline-block w-2 h-2 rounded-full bg-emerald-500 mr-1"></span> Ringan
                                <small class="block text-[10px] text-slate-500 dark:text-slate-400 font-normal mt-0.5">Bisa beraktivitas</small>
                            </button>
                            <button type="button" class="severity-pill active min-h-[48px] py-2 px-3 rounded-xl bg-white/80 dark:bg-slate-800/75 border border-slate-200/90 dark:border-slate-700 text-center text-[12px] font-semibold text-slate-700 dark:text-slate-200 hover:border-amber-500 transition-all cursor-pointer" data-severity="Sedang">
                                <span class="inline-block w-2 h-2 rounded-full bg-amber-500 mr-1"></span> Sedang
                                <small class="block text-[10px] text-slate-500 dark:text-slate-400 font-normal mt-0.5">Terganggu</small>
                            </button>
                            <button type="button" class="severity-pill min-h-[48px] py-2 px-3 rounded-xl bg-white/80 dark:bg-slate-800/75 border border-slate-200/90 dark:border-slate-700 text-center text-[12px] font-semibold text-slate-700 dark:text-slate-200 hover:border-rose-500 transition-all cursor-pointer" data-severity="Berat">
                                <span class="inline-block w-2 h-2 rounded-full bg-rose-500 mr-1"></span> Berat
                                <small class="block text-[10px] text-slate-500 dark:text-slate-400 font-normal mt-0.5">Butuh segera</small>
                            </button>
                        </div>
                        <input type="hidden" id="reg-severity" value="Sedang">
                    </div>

                    <!-- Additional Notes / Allergies (Optional) -->
                    <div>
                        <label for="reg-notes" class="block text-[12.5px] font-semibold text-slate-700 dark:text-slate-300 mb-1.5">
                            Riwayat Alergi / Catatan Tambahan <span class="text-slate-500 dark:text-slate-400 text-[11px] font-normal">(Opsional)</span>
                        </label>
                        <input type="text" id="reg-notes" placeholder="Contoh: Alergi obat penisilin, riwayat asam lambung..." class="w-full min-h-[44px] px-3.5 py-2.5 rounded-xl border border-slate-200/90 dark:border-slate-700 bg-white/80 dark:bg-slate-900/75 text-slate-900 dark:text-white text-[13px] focus:bg-white focus:border-[#0891B2] focus:ring-2 focus:ring-cyan-500/20 outline-none transition-all">
                    </div>
                </form>

            </div>

            <!-- Modal Footer -->
            <div class="px-4 sm:px-6 pt-3.5 sm:py-4 bg-white/85 dark:bg-slate-900/80 backdrop-blur-md border-t border-slate-200/70 dark:border-slate-700/60 flex items-center justify-end gap-2.5 sticky bottom-0" style="padding-bottom: max(14px, env(safe-area-inset-bottom, 0px));">
                <button type="button" id="btn-cancel-booking" class="min-h-[46px] px-4 sm:px-5 rounded-xl bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-slate-700 dark:text-slate-200 hover:bg-slate-50 font-semibold text-[13.5px] transition-all cursor-pointer">
                    Batal
                </button>
                <button type="button" id="btn-confirm-booking" class="flex-1 sm:flex-initial min-h-[46px] px-5 sm:px-6 rounded-xl bg-[#012D68] hover:bg-[#023E8A] active:bg-[#001F4D] text-white font-bold text-[14px] transition-all shadow-md flex items-center justify-center gap-2 cursor-pointer">
                    <span>Konfirmasi Pemesanan</span>
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                </button>
            </div>
        </div>
    </div>

    <!-- ======================================================= -->
    <!-- 4. BILLING DRAWER & CASH PAYMENT POP-UP (ADAPTED SPEC)  -->
    <!-- ======================================================= -->
    
    <!-- Background Overlay for Drawer & Payment Modal -->
    <div class="overlay bill-overlay" id="overlay"></div>

    <!-- DRAWER: Detail Bill (#BILL00124) -->
    <aside class="drawer bill-drawer" id="drawer" aria-label="Detail tagihan konsultasi">
        <!-- Drawer Header -->
        <div class="d-head">
            <div class="id">
                <span>ID Tagihan</span>
                <b>#BILL00124</b>
                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold bg-blue-50 text-blue-700 border border-blue-200">
                    Ortopedi
                </span>
            </div>
            <div class="sp"></div>
            <button type="button" class="drawer-btn" onclick="window.showToast('Membuka riwayat konsultasi & catatan dokter...')">
                <svg style="width:16px;height:16px"><use href="#i-chat"/></svg>
                <span>Catatan</span>
            </button>
            <button type="button" class="drawer-btn icon-only" aria-label="Lainnya" onclick="window.showToast('Menu opsi tagihan')">
                <svg style="width:16px;height:16px"><use href="#i-more"/></svg>
            </button>
            <div class="vline"></div>
            <button type="button" class="drawer-btn icon-only hover:!bg-rose-50 hover:!text-rose-600" id="closeDrawer" aria-label="Tutup tagihan">
                <svg style="width:16px;height:16px"><use href="#i-x"/></svg>
            </button>
        </div>

        <!-- Drawer Body -->
        <div class="d-body">
            <span class="lbl">Pilih Sumber Biaya</span>
            <div class="select">
                <span class="dot"><svg><use href="#i-pulse"/></svg></span>
                <div class="leading-tight">
                    <span class="block text-[13px] font-bold">Dana Perawatan</span>
                    <small class="text-[11px] text-slate-500">Klinik Maristella · Rawat Jalan</small>
                </div>
                <svg class="chev"><use href="#i-down"/></svg>
            </div>

            <!-- Bill To Section -->
            <div class="billto">
                <div>
                    <div class="ov">Tagihan Untuk</div>
                    <div class="nm">{{ $user['name'] }}</div>
                    <div class="ad">Jl. Boulevard Maristella No. 45, Kebayoran Baru,<br>Jakarta Selatan 12170</div>
                </div>
                <div class="r">
                    <div class="ov">Tanggal Tagihan</div>
                    <b style="font-weight:600">14/08/2026</b>
                    <span id="drawer-bill-badge" class="badge unpaid">BELUM LUNAS</span>
                </div>
            </div>

            <!-- Keputusan Dokter Pemeriksa (Readonly) -->
            <div class="mb-3 p-3 bg-slate-50 dark:bg-slate-800 rounded-xl border border-slate-200 dark:border-slate-700 text-[12px]">
                <span class="lbl" style="margin-bottom:4px">Keputusan Dokter Pemeriksa</span>
                <div class="flex items-center justify-between mt-1">
                    <span id="drawer-tariff-name" class="font-bold text-[#012D68] dark:text-blue-300">
                        {{ ($nextAppointment['tariff_plan'] ?? 'with_medicine') === 'with_medicine' ? 'Konsultasi + Resep Obat' : 'Hanya Konsultasi Dokter' }}
                    </span>
                    <b id="drawer-tariff-badge-price" class="text-[#012D68] dark:text-blue-400 text-[13px]">
                        Rp {{ number_format((float) ($nextAppointment['total_amount'] ?? 435000), 0, ',', '.') }}
                    </b>
                </div>
                <small class="text-slate-500 dark:text-slate-400 text-[11px] block mt-1">
                    *Jenis tindakan dan kebutuhan obat ditentukan oleh dokter saat pemeriksaan medis.
                </small>
            </div>

            <!-- Itemized Services & Medicine List (from doctor's examination) -->
            @php
                $billMedications = $bill['medications'] ?? [];
                $formatRupiah = fn ($value) => 'Rp '.number_format((float) $value, 0, ',', '.');
            @endphp
            <script type="application/json" id="bill-data">@json($bill)</script>
            <div class="items">
                <div class="h">
                    <span>Rincian Tagihan</span>
                    <span>Nominal</span>
                </div>
                <div class="row">
                    <svg><use href="#i-tooth"/></svg>
                    <div>
                        <span id="drawer-item-treatment-title">Jasa Konsultasi (1)</span>
                        <small id="drawer-item-treatment-desc" class="block text-[11px] text-slate-400 font-normal">{{ $bill['doctor_name'] }}{{ $bill['specialty'] ? ' · '.$bill['specialty'] : '' }}</small>
                    </div>
                    <span class="tt" id="drawer-item-treatment-amount">{{ $formatRupiah($bill['consultation_fee']) }}</span>
                </div>
                <div class="row" id="drawer-row-medicine">
                    <svg><use href="#i-pill"/></svg>
                    <div>
                        <span id="drawer-item-medicine-title">Obat ({{ count($billMedications) }})</span>
                        <small id="drawer-item-medicine-desc" class="block text-[11px] text-slate-400 font-normal">
                            {{ count($billMedications) ? collect($billMedications)->pluck('name')->implode(', ') : 'Tidak ada resep obat dari dokter' }}
                        </small>
                    </div>
                    <span class="tt" id="drawer-item-medicine-amount">{{ $formatRupiah($bill['medicine_cost']) }}</span>
                </div>
                <button type="button" class="btn view" id="btn-toggle-item-breakdown" aria-expanded="true" aria-controls="items-breakdown-panel">
                    <span id="view-details-text">Sembunyikan Rincian</span>
                </button>
            </div>

            <!-- Detailed Breakdown: consultation + every prescribed medicine with qty x price -->
            <div id="items-breakdown-panel" class="-mt-2 mb-4 p-3 bg-slate-50 dark:bg-slate-800/80 rounded-xl border border-slate-200 dark:border-slate-700 text-[11.5px] space-y-2">
                <div class="flex justify-between gap-3 text-slate-600 dark:text-slate-300">
                    <span>Jasa Konsultasi <span data-bill-doctor>{{ $bill['doctor_name'] }}</span></span>
                    <b class="font-semibold whitespace-nowrap" data-bill-consultation>{{ $formatRupiah($bill['consultation_fee']) }}</b>
                </div>
                <div class="pt-2 border-t border-dashed border-slate-200 dark:border-slate-700">
                    <span class="block text-[10.5px] font-bold uppercase tracking-wider text-slate-400 mb-1.5">Resep Obat dari Dokter</span>
                    <ul id="drawer-medicine-list" class="space-y-2">
                        @forelse ($billMedications as $medication)
                            <li class="flex justify-between gap-3">
                                <div class="min-w-0">
                                    <b class="block font-semibold text-slate-800 dark:text-slate-100">{{ $medication['name'] }}</b>
                                    <small class="block text-[10.5px] text-slate-500 dark:text-slate-400">
                                        {{ $medication['quantity'] }} {{ $medication['satuan'] }} × {{ $formatRupiah($medication['harga']) }}
                                    </small>
                                    @if ($medication['frequency'] || $medication['dose'])
                                        <small class="block text-[10.5px] text-slate-400">Aturan pakai: {{ trim($medication['dose'].' · '.$medication['frequency'], ' ·') }}</small>
                                    @endif
                                </div>
                                <b class="font-semibold whitespace-nowrap text-slate-700 dark:text-slate-200">{{ $formatRupiah($medication['subtotal']) }}</b>
                            </li>
                        @empty
                            <li class="italic text-slate-400">Dokter tidak meresepkan obat (hanya konsultasi).</li>
                        @endforelse
                    </ul>
                </div>
            </div>

            <!-- Note Section -->
            <div class="note-box">
                <div class="note-h">
                    <span class="lbl" style="margin-bottom:0">Catatan Tambahan <small>(Opsional)</small></span>
                    <small id="cnt">0/200</small>
                </div>
                <textarea id="note" maxlength="200" placeholder="Tulis catatan atau pesan resep farmasi..."></textarea>
            </div>

            <!-- Total Price Summary -->
            <div class="sum">
                <span>Subtotal</span>
                <span id="drawer-subtotal-display">{{ $formatRupiah($bill['total_amount']) }}</span>
            </div>
            <div class="sum">
                <span style="display:flex;gap:6px;align-items:center">
                    Tax (0%) <svg style="width:14px;height:14px"><use href="#i-info"/></svg>
                </span>
                <span>Rp 0</span>
            </div>
            <div class="sum total">
                <span>Total</span>
                <span id="drawer-total-display">{{ $formatRupiah($bill['total_amount']) }}</span>
            </div>

            <!-- Security Assurance -->
            <div class="secure">
                <svg><use href="#i-shield"/></svg>
                <span>Seluruh transaksi Anda aman dan terenkripsi bersama Klinik Maristella.</span>
            </div>

            <!-- Drawer Paid Notice and Action -->
            <div id="drawer-paid-actions" class="hidden mb-4 p-3.5 rounded-2xl bg-emerald-50 dark:bg-emerald-950/40 border border-emerald-200 dark:border-emerald-800 text-center">
                <div class="flex items-center justify-center gap-1.5 text-emerald-700 dark:text-emerald-300 font-bold text-[13px] mb-1">
                    <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg>
                    <span>Tagihan <span data-bill-code>{{ $bill['booking_code'] }}</span> Lunas</span>
                </div>
                <p class="text-[11.5px] text-emerald-600 dark:text-emerald-400 mb-2.5">Pembayaran resmi telah tercatat dan kuitansi telah terbit.</p>
                <button type="button" class="btn-open-success-modal w-full h-9 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-[12px] flex items-center justify-center gap-1.5 transition-all shadow-xs">
                    <svg class="w-4 h-4"><use href="#i-receipt"/></svg>
                    <span>Buka Kuitansi Resmi</span>
                </button>
            </div>

            <!-- Arahan Pembayaran ke Admin / Kasir (Pasien hanya melihat harga) -->
            <div class="pay" id="drawer-unpaid-actions">
                <div class="ov">Alur Pembayaran Klinik</div>
                <div class="p-4 rounded-2xl bg-amber-50 dark:bg-amber-950/40 border border-amber-200 dark:border-amber-800 space-y-2">
                    <div class="flex items-center gap-2 text-amber-800 dark:text-amber-300 font-bold text-[13px]">
                        <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><path d="M12 16v-4M12 8h.01"/></svg>
                        <span>Konfirmasi Pembayaran di Loket Admin</span>
                    </div>
                    <p class="text-[11.5px] text-amber-700 dark:text-amber-300/90 leading-relaxed">
                        Silakan menuju <strong>Loket Admin / Kasir</strong> untuk melakukan pembayaran dan validasi tagihan. Setelah Admin menerima pembayaran secara valid, Anda akan diarahkan ke <strong>Loket Apoteker</strong> untuk pengambilan obat.
                    </p>
                </div>
            </div>
        </div>
    </aside>

    <!-- MODAL: Cash Payment Pop-up Dialog -->
    <div class="modal-wrap">
        <div class="modal" id="modal" role="dialog" aria-modal="true" aria-label="Pembayaran Cash">
            <div class="m-head">
                <span class="flex items-center gap-2">
                    <svg style="width:18px;height:18px;color:#012D68"><use href="#i-cash"/></svg>
                    <span>Pembayaran Cash</span>
                </span>
                <button type="button" class="circ" id="closeModal" aria-label="Kembali ke tagihan">
                    <svg style="width:16px;height:16px"><use href="#i-chev"/></svg>
                </button>
            </div>
            <div class="m-body">
                <div class="m-total">
                    <span>Total Pembayaran</span>
                    <span id="modal-total-display">Rp {{ number_format((float) ($nextAppointment['total_amount'] ?? 435000), 0, ',', '.') }}</span>
                </div>
                <div class="box">
                    <div class="bh flex items-center justify-between">
                        <div class="flex items-center gap-1.5">
                            <svg><use href="#i-money"/></svg>
                            <span class="font-bold">Tarif Resmi Sistem Klinik</span>
                        </div>
                        <span class="text-[10.5px] px-2 py-0.5 rounded-full bg-blue-100 dark:bg-blue-900/60 text-[#012D68] dark:text-blue-300 font-bold">Otomatis</span>
                    </div>
                    <div class="bb space-y-2.5">
                        <span class="lbl" style="color:var(--color-text, #0E2A2D);font-weight:700;font-size:11.5px;margin-bottom:6px">PENETAPAN HASIL PEMERIKSAAN DOKTER:</span>

                        <!-- Doctor Decision Card (Readonly) -->
                        <div class="p-3.5 rounded-xl border-2 border-[#012D68] bg-blue-50/70 dark:bg-blue-950/40" id="modal-doctor-decision-card">
                            <div class="flex items-start gap-2.5">
                                <div class="w-8 h-8 rounded-lg bg-[#012D68] text-white flex items-center justify-center flex-shrink-0 mt-0.5">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                </div>
                                <div class="flex-1 min-w-0">
                                    <div class="flex items-center justify-between">
                                        <b id="modal-plan-name" class="text-[13.5px] text-slate-900 dark:text-white font-bold">
                                            {{ ($nextAppointment['tariff_plan'] ?? 'with_medicine') === 'with_medicine' ? 'Konsultasi + Resep Obat Klinik' : 'Hanya Konsultasi Dokter' }}
                                        </b>
                                        <b id="modal-plan-price" class="text-[15px] font-extrabold text-[#012D68] dark:text-blue-400">
                                            Rp {{ number_format((float) ($nextAppointment['total_amount'] ?? 435000), 0, ',', '.') }}
                                        </b>
                                    </div>
                                    <p id="modal-plan-desc" class="text-[11px] text-slate-600 dark:text-slate-300 mt-1 leading-snug">
                                        {{ ($nextAppointment['tariff_plan'] ?? 'with_medicine') === 'with_medicine' ? 'Dokter meresepkan tindakan medis beserta obat farmasi klinik.' : 'Dokter menetapkan sesi konsultasi/edukasi tanpa resep obat farmasi klinik.' }}
                                    </p>
                                    <span class="inline-flex items-center gap-1 mt-2 text-[10.5px] font-semibold text-emerald-700 dark:text-emerald-400 bg-emerald-50 dark:bg-emerald-950/50 px-2 py-0.5 rounded-md">
                                        ✓ Ditetapkan oleh Dokter Pemeriksa
                                    </span>
                                </div>
                            </div>
                        </div>

                        <!-- Info Pasien Notice -->
                        <div class="p-2.5 rounded-xl bg-slate-50 dark:bg-slate-800/80 border border-slate-200 dark:border-slate-700 text-[11px] text-slate-600 dark:text-slate-300 flex items-center gap-2">
                            <svg class="w-4 h-4 text-blue-600 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><path d="M12 16v-4M12 8h.01"/></svg>
                            <span>Nominal tagihan dihitung otomatis berdasarkan tarif dokter dan obat yang diresepkan.</span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="m-foot">
                <button type="button" class="btn-primary" id="payBtn">
                    <span id="modal-pay-button-label">Bayar Rp {{ number_format((float) ($nextAppointment['total_amount'] ?? 435000), 0, ',', '.') }}</span>
                </button>
            </div>
        </div>
    </div>

    <!-- ======================================================= -->
    <!-- 5. PAYMENT SUCCESS RECEIPT MODAL (ADAPTED FROM SPEC)    -->
    <!-- ======================================================= -->
    <section class="success-modal" id="payment-success-modal" role="dialog" aria-modal="true" aria-labelledby="success-modal-title">
        <button type="button" class="x" id="successCloseBtn" aria-label="Tutup kuitansi">
            <svg style="width:20px;height:20px"><use href="#i-x"/></svg>
        </button>

        <!-- Receipt Illustration with Green Verified Circle -->
        <svg class="illu" viewBox="0 0 110 130" style="stroke:none">
            <path d="M22 28h66a6 6 0 016 6v84l-9-7-9 7-9-7-9 7-9-7-9 7-9-7-9 7V34a6 6 0 016-6z" fill="#E8EEFB"/>
            <path d="M82 28h6a6 6 0 016 6v90l-6-5V34a6 6 0 00-6-6z" fill="#012D68"/>
            <path d="M22 118l0 0 9-7 9 7 9-7 9 7 9-7 9 7 9-7v7l-9 7-9-7-9 7-9-7-9 7-9-7-9 7z" fill="#012D68" opacity="0"/>
            <rect x="40" y="42" width="40" height="7" rx="1" fill="#1F2937"/>
            <rect x="22" y="58" width="30" height="3" rx="1.5" fill="#BFD0F5"/><rect x="58" y="58" width="22" height="3" rx="1.5" fill="#BFD0F5"/>
            <rect x="22" y="68" width="22" height="3" rx="1.5" fill="#BFD0F5"/><rect x="50" y="68" width="14" height="3" rx="1.5" fill="#BFD0F5"/>
            <rect x="22" y="80" width="22" height="3" rx="1.5" fill="#7C9AF0"/><rect x="50" y="80" width="14" height="3" rx="1.5" fill="#7C9AF0"/>
            <path d="M20 108l7 6 7-6 7 6 7-6 7 6 7-6 7 6 7-6 7 6V110l-7 6-7-6-7 6-7-6-7 6-7-6-7 6-7-6z" fill="none"/>
            <path d="M22 112l7 7 7-7 7 7 7-7 7 7 7-7 7 7 7-7V106H22z" fill="#012D68" opacity="0"/>
            <path d="M20 104h72l0 14-9-8-9 8-9-8-9 8-9-8-9 8-9-8-9 8z" fill="#012D68"/>
            <circle cx="20" cy="20" r="18" fill="#22C08B"/>
            <path d="M12 20.5l6 6 11-12" stroke="#fff" stroke-width="4" fill="none" stroke-linecap="round" stroke-linejoin="round"/>
        </svg>

        <h2 id="success-modal-title">Pembayaran Berhasil</h2>
        <div class="amt-l">Total Pembayaran Lunas</div>
        <div class="amt" id="success-amount">{{ $formatRupiah($bill['total_amount']) }}</div>
        <div class="meta" id="success-meta">{{ now()->translatedFormat('d M Y') }}<i>•</i>ID Tagihan: <span data-bill-code>{{ $bill['booking_code'] }}</span><i>•</i><span data-bill-specialty>{{ $bill['specialty'] ?: 'Poliklinik' }}</span></div>

        <div class="details">
            <h3>Rincian Pembayaran</h3>
            <div class="acc">
                <!-- Accordion Item 1: Consultation -->
                <div class="acc-item open" id="success-acc-treatment">
                    <button type="button" class="acc-head" aria-expanded="true">
                        <svg class="ico"><use href="#i-tooth"/></svg>
                        <span id="success-item-treatment-title">Jasa Konsultasi (1)</span>
                        <span class="tt" id="success-item-treatment-amount">{{ $formatRupiah($bill['consultation_fee']) }}</span>
                        <svg class="chev"><use href="#i-down"/></svg>
                    </button>
                    <div class="acc-body" id="success-body-treatment">
                        <div><span>Jasa Konsultasi {{ $bill['doctor_name'] }}</span><span>{{ $formatRupiah($bill['consultation_fee']) }}</span></div>
                    </div>
                </div>

                <!-- Accordion Item 2: Prescribed Medicine -->
                <div class="acc-item open" id="success-acc-medicine">
                    <button type="button" class="acc-head" aria-expanded="true">
                        <svg class="ico"><use href="#i-pill"/></svg>
                        <span id="success-item-medicine-title">Obat ({{ count($billMedications) }})</span>
                        <span class="tt" id="success-item-medicine-amount">{{ $formatRupiah($bill['medicine_cost']) }}</span>
                        <svg class="chev"><use href="#i-down"/></svg>
                    </button>
                    <div class="acc-body" id="success-body-medicine">
                        @forelse ($billMedications as $medication)
                            <div><span>{{ $medication['name'] }} ({{ $medication['quantity'] }} {{ $medication['satuan'] }} × {{ $formatRupiah($medication['harga']) }})</span><span>{{ $formatRupiah($medication['subtotal']) }}</span></div>
                        @empty
                            <div><span class="italic text-slate-400">Pemeriksaan konsultasi saja tanpa resep obat</span><span>Rp 0</span></div>
                        @endforelse
                    </div>
                </div>
            </div>

            <!-- Transaction Metadata -->
            <div class="dt">
                <div class="ov">Rincian Transaksi</div>
                <div class="r">
                    <span>Pasien</span>
                    <b>{{ $user['name'] }}</b>
                </div>
                <div class="r">
                    <span>Jumlah Dibayar</span>
                    <b id="success-amount-paid">{{ $formatRupiah($bill['total_amount']) }}</b>
                </div>
                <div class="r">
                    <span>Uang Kembalian</span>
                    <b>Rp 0</b>
                </div>
                <div class="r">
                    <span>Metode Pembayaran</span>
                    <b class="m"><svg><use href="#i-cash"/></svg>Cash (Kasir Poliklinik)</b>
                </div>
            </div>
        </div>

        <!-- Modal Actions -->
        <div class="actions">
            <button type="button" class="btn-o" id="successBackBtn">
                <svg style="width:18px;height:18px"><use href="#i-cal"/></svg>
                <span>Kembali ke Kalender Jadwal</span>
            </button>
            <button type="button" class="btn-o primary" id="successPrintBtn">
                <svg style="width:18px;height:18px"><use href="#i-receipt"/></svg>
                <span>Cetak Kuitansi</span>
            </button>
        </div>
    </section>
</div>
@endsection
