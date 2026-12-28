<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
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
            background-color: #EEF6FA;
            background-image:
                radial-gradient(at 15% 15%, rgba(8, 145, 178, 0.16) 0px, transparent 48%),
                radial-gradient(at 85% 20%, rgba(1, 45, 104, 0.14) 0px, transparent 45%),
                radial-gradient(at 50% 90%, rgba(16, 185, 129, 0.10) 0px, transparent 50%);
            background-attachment: fixed;
        }
        .liquid-glass-register {
            background: linear-gradient(145deg, rgba(255, 255, 255, 0.88), rgba(255, 255, 255, 0.68));
            backdrop-filter: blur(22px) saturate(180%);
            -webkit-backdrop-filter: blur(22px) saturate(180%);
            border: 1px solid rgba(255, 255, 255, 0.82);
            box-shadow: 0 20px 48px -12px rgba(1, 45, 104, 0.14), inset 0 1px 0 rgba(255, 255, 255, 0.92);
        }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center p-4">
    <div class="w-full max-w-md liquid-glass-register rounded-3xl p-7 sm:p-8">
        <div class="text-center mb-6">
            <a href="{{ route('home') }}" class="inline-flex items-center justify-center mb-3">
                <img src="{{ asset('images/maristella-logo-horizontal.png') }}" alt="Klinik Maristella" class="h-9 w-auto object-contain" onerror="this.style.display='none'">
            </a>
            <h1 class="text-xl font-extrabold text-slate-900">Daftar Akun Pasien</h1>
            <p class="text-xs text-slate-500 mt-1">Buat akun untuk memesan jadwal konsultasi &amp; melihat rekam medis Anda</p>
        </div>

        @if ($errors->any())
            <div class="mb-4 p-3 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 text-xs space-y-1">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form action="{{ route('register.post') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label for="name" class="block text-xs font-bold text-slate-700 mb-1">Nama Lengkap</label>
                <input id="name" name="name" type="text" value="{{ old('name') }}" required placeholder="Contoh: Budi Santoso"
                    class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm focus:border-[#012D68] focus:ring-2 focus:ring-blue-100 outline-none">
            </div>

            <div>
                <label for="email" class="block text-xs font-bold text-slate-700 mb-1">Email</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" required placeholder="budi@example.com"
                    class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm focus:border-[#012D68] focus:ring-2 focus:ring-blue-100 outline-none">
            </div>

            <div>
                <label for="phone" class="block text-xs font-bold text-slate-700 mb-1">No. WhatsApp / HP</label>
                <input id="phone" name="phone" type="tel" value="{{ old('phone') }}" required placeholder="081234567890"
                    class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm focus:border-[#012D68] focus:ring-2 focus:ring-blue-100 outline-none">
            </div>

            <div>
                <label for="password" class="block text-xs font-bold text-slate-700 mb-1">Kata Sandi</label>
                <input id="password" name="password" type="password" required placeholder="Minimal 6 karakter"
                    class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm focus:border-[#012D68] focus:ring-2 focus:ring-blue-100 outline-none">
            </div>

            <div>
                <label for="password_confirmation" class="block text-xs font-bold text-slate-700 mb-1">Konfirmasi Kata Sandi</label>
                <input id="password_confirmation" name="password_confirmation" type="password" required placeholder="Ulangi kata sandi"
                    class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm focus:border-[#012D68] focus:ring-2 focus:ring-blue-100 outline-none">
            </div>

            <button type="submit" class="w-full py-3 rounded-xl bg-[#012D68] hover:bg-[#023E8A] text-white font-bold text-sm shadow-md transition-all">
                Daftar &amp; Masuk ke Portal Pasien
            </button>
        </form>

        <div class="mt-5 pt-4 border-t border-slate-100 text-center text-xs text-slate-500 space-y-2">
            <p>Sudah punya akun? <a href="{{ route('login') }}" class="font-bold text-[#012D68] hover:underline">Masuk di sini</a></p>
            <p><a href="{{ route('home') }}" class="hover:underline inline-flex items-center gap-1">&lsaquo; Kembali ke Beranda Klinik</a></p>
        </div>
    </div>
</body>
</html>
