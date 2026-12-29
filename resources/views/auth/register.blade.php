<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="theme-color" content="#012D68">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Daftar Akun Pasien — {{ config('app.name', 'Klinik Maristella') }}</title>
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
                radial-gradient(at 15% 12%, rgba(14, 124, 144, 0.12) 0px, transparent 48%),
                radial-gradient(at 88% 18%, rgba(1, 45, 104, 0.11) 0px, transparent 45%);
            background-attachment: fixed;
        }
        .register-card {
            background: rgba(255, 255, 255, 0.94);
            border: 1px solid #DCE4EE;
            box-shadow: 0 20px 44px -16px rgba(1, 45, 104, 0.14);
        }
        a, button {
            touch-action: manipulation;
            -webkit-tap-highlight-color: transparent;
        }
        a:focus-visible, button:focus-visible, input:focus-visible {
            outline: 2px solid #0E7C90;
            outline-offset: 2px;
        }
        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after {
                transition-duration: 0.01ms !important;
                animation-duration: 0.01ms !important;
            }
        }
    </style>
</head>
<body class="min-h-[100dvh] flex items-center justify-center px-4 py-6 text-[#0B1727] antialiased" style="padding-top: max(20px, env(safe-area-inset-top, 0px)); padding-bottom: max(24px, env(safe-area-inset-bottom, 0px));">
    <main class="w-full max-w-md register-card rounded-[28px] p-6 sm:p-8">
        <div class="text-center mb-5 sm:mb-6">
            <a href="{{ route('home') }}" class="inline-flex items-center justify-center mb-3" aria-label="Kembali ke beranda Klinik Maristella">
                <img src="{{ asset('images/maristella-logo-horizontal.png') }}" alt="Klinik Maristella" class="h-9 w-auto object-contain" onerror="this.style.display='none'">
            </a>
            <h1 class="text-[22px] sm:text-2xl font-extrabold text-[#0B1727] tracking-tight">Daftar akun pasien</h1>
            <p class="text-[13px] text-[#4E5E73] mt-1 leading-snug">Buat akun untuk memesan jadwal konsultasi &amp; melihat rekam medis Anda.</p>
        </div>

        @if ($errors->any())
            <div class="mb-4 p-3.5 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 text-[12.5px] space-y-1" role="alert">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form action="{{ route('register.post') }}" method="POST" class="space-y-3.5 sm:space-y-4">
            @csrf
            <div>
                <label for="name" class="block text-[12.5px] font-semibold text-[#0B1727] mb-1.5">Nama lengkap</label>
                <input id="name" name="name" type="text" value="{{ old('name') }}" required autocomplete="name" placeholder="Contoh: Budi Santoso"
                    class="w-full min-h-[48px] px-4 py-2.5 rounded-xl bg-[#F4F7FB] border border-[#DCE4EE] text-base sm:text-sm focus:bg-white focus:border-[#012D68] outline-none transition-colors">
            </div>

            <div>
                <label for="email" class="block text-[12.5px] font-semibold text-[#0B1727] mb-1.5">Email</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" required autocomplete="email" inputmode="email" placeholder="budi@example.com"
                    class="w-full min-h-[48px] px-4 py-2.5 rounded-xl bg-[#F4F7FB] border border-[#DCE4EE] text-base sm:text-sm focus:bg-white focus:border-[#012D68] outline-none transition-colors">
            </div>

            <div>
                <label for="phone" class="block text-[12.5px] font-semibold text-[#0B1727] mb-1.5">No. WhatsApp / HP</label>
                <input id="phone" name="phone" type="tel" value="{{ old('phone') }}" required autocomplete="tel" inputmode="tel" placeholder="081234567890"
                    class="w-full min-h-[48px] px-4 py-2.5 rounded-xl bg-[#F4F7FB] border border-[#DCE4EE] text-base sm:text-sm focus:bg-white focus:border-[#012D68] outline-none transition-colors">
            </div>

            <div>
                <label for="password" class="block text-[12.5px] font-semibold text-[#0B1727] mb-1.5">Kata sandi</label>
                <div class="relative">
                    <input id="password" name="password" type="password" required autocomplete="new-password" placeholder="Minimal 6 karakter"
                        class="w-full min-h-[48px] pl-4 pr-12 py-2.5 rounded-xl bg-[#F4F7FB] border border-[#DCE4EE] text-base sm:text-sm focus:bg-white focus:border-[#012D68] outline-none transition-colors">
                    <button type="button" onclick="toggleRegPass('password', this)" class="absolute right-1 top-1/2 -translate-y-1/2 w-11 h-11 flex items-center justify-center rounded-lg text-slate-500 hover:text-[#012D68]" aria-label="Tampilkan kata sandi" aria-pressed="false">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24" aria-hidden="true"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12Z"/><circle cx="12" cy="12" r="3"/></svg>
                    </button>
                </div>
            </div>

            <div>
                <label for="password_confirmation" class="block text-[12.5px] font-semibold text-[#0B1727] mb-1.5">Konfirmasi kata sandi</label>
                <div class="relative">
                    <input id="password_confirmation" name="password_confirmation" type="password" required autocomplete="new-password" placeholder="Ulangi kata sandi"
                        class="w-full min-h-[48px] pl-4 pr-12 py-2.5 rounded-xl bg-[#F4F7FB] border border-[#DCE4EE] text-base sm:text-sm focus:bg-white focus:border-[#012D68] outline-none transition-colors">
                    <button type="button" onclick="toggleRegPass('password_confirmation', this)" class="absolute right-1 top-1/2 -translate-y-1/2 w-11 h-11 flex items-center justify-center rounded-lg text-slate-500 hover:text-[#012D68]" aria-label="Tampilkan konfirmasi kata sandi" aria-pressed="false">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24" aria-hidden="true"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12Z"/><circle cx="12" cy="12" r="3"/></svg>
                    </button>
                </div>
            </div>

            <button type="submit" class="w-full min-h-[48px] mt-1 rounded-xl bg-[#012D68] hover:bg-[#001C42] active:opacity-90 text-white font-bold text-[15px] shadow-md transition-colors cursor-pointer">
                Daftar &amp; Masuk ke Portal Pasien
            </button>
        </form>

        <div class="mt-5 pt-4 border-t border-[#DCE4EE] text-center text-[13px] text-[#4E5E73] space-y-2">
            <p>Sudah punya akun? <a href="{{ route('login') }}" class="font-bold text-[#012D68] hover:underline">Masuk di sini</a></p>
            <p><a href="{{ route('home') }}" class="hover:text-[#012D68] inline-flex items-center justify-center gap-1 min-h-[40px]"><span>&lsaquo;</span><span>Kembali ke Beranda Klinik</span></a></p>
        </div>
    </main>

    <script>
        function toggleRegPass(id, btn) {
            const input = document.getElementById(id);
            if (!input) return;
            const show = input.type === 'password';
            input.type = show ? 'text' : 'password';
            btn.setAttribute('aria-pressed', String(show));
            btn.setAttribute('aria-label', show ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi');
        }
    </script>
</body>
</html>
