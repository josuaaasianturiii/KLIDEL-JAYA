
@extends('layouts.app')

@section('content')
@php
    $isApoteker = auth()->check() && auth()->user()->role === 'apoteker';
@endphp

<div class="min-h-[100dvh] bg-[#F4F7FB] px-4 py-5 sm:px-8 sm:py-8" style="padding-top: max(16px, env(safe-area-inset-top, 0px)); padding-bottom: max(32px, env(safe-area-inset-bottom, 0px));">
    <div class="mx-auto max-w-7xl">

        {{-- Compact Back Bar --}}
        @if($isApoteker)
            <div class="mb-4">
                <a href="{{ route('apoteker.dashboard') }}" class="inline-flex items-center gap-1.5 min-h-[40px] px-3 rounded-xl bg-white border border-slate-200 text-xs font-semibold text-slate-700 hover:bg-slate-50">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
                    <span>Kembali ke Portal Apoteker</span>
                </a>
            </div>
        @endif

        {{-- Header --}}
        <div class="mb-5 sm:mb-8 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="text-[22px] sm:text-2xl font-extrabold text-[#012D68] tracking-tight">
                    Data Obat
                </h1>
                <p class="mt-1 text-[13px] sm:text-sm text-slate-500">
                    Informasi obat, kategori, harga, dan ketersediaan stok klinik.
                </p>
            </div>

            @if($isApoteker)
                <a href="{{ route('obat.create') }}"
                   class="inline-flex items-center justify-center min-h-[46px] rounded-xl bg-[#012D68] px-5 text-center text-sm font-bold text-white hover:bg-[#083E88] shadow-xs">
                    + Tambah Obat
                </a>
            @endif
        </div>

        {{-- Notifikasi --}}
        @if(session('success'))
            <div class="mb-5 rounded-xl border border-green-200 bg-green-50 p-4 text-sm text-green-700">
                {{ session('success') }}
            </div>
        @endif

        @if(session('warning'))
            <div class="mb-5 rounded-xl border border-yellow-200 bg-yellow-50 p-4 text-sm text-yellow-700">
                {{ session('warning') }}
            </div>
        @endif

        {{-- Statistik --}}
        <div class="mb-5 sm:mb-7 grid grid-cols-3 gap-2.5 sm:gap-4">

            <div class="rounded-2xl border border-slate-200 bg-white p-3 sm:p-5 shadow-xs">
                <p class="text-[11px] sm:text-sm font-medium text-slate-500">Total Obat</p>
                <h2 class="mt-1 sm:mt-2 text-2xl sm:text-3xl font-extrabold text-[#012D68] tabular-nums">
                    {{ $totalObat }}
                </h2>
                <p class="mt-0.5 sm:mt-1 text-[10.5px] sm:text-xs text-slate-400 hidden sm:block">Seluruh data obat</p>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-white p-3 sm:p-5 shadow-xs">
                <p class="text-[11px] sm:text-sm font-medium text-slate-500">Obat Aktif</p>
                <h2 class="mt-1 sm:mt-2 text-2xl sm:text-3xl font-extrabold text-green-600 tabular-nums">
                    {{ $obatAktif }}
                </h2>
                <p class="mt-0.5 sm:mt-1 text-[10.5px] sm:text-xs text-slate-400 hidden sm:block">Obat tersedia dalam sistem</p>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-white p-3 sm:p-5 shadow-xs">
                <p class="text-[11px] sm:text-sm font-medium text-slate-500">Nonaktif</p>
                <h2 class="mt-1 sm:mt-2 text-2xl sm:text-3xl font-extrabold text-slate-500 tabular-nums">
                    {{ $obatNonaktif }}
                </h2>
                <p class="mt-0.5 sm:mt-1 text-[10.5px] sm:text-xs text-slate-400 hidden sm:block">Obat yang dinonaktifkan</p>
            </div>

        </div>

        {{-- Pencarian dan Filter --}}
        <div class="mb-5 sm:mb-6 rounded-2xl border border-slate-200 bg-white p-4 sm:p-5 shadow-xs">

            <form action="{{ route('obat.index') }}" method="GET"
                  class="grid gap-3.5 sm:gap-4 sm:grid-cols-3">

                <div class="sm:col-span-2">
                    <label class="mb-1.5 sm:mb-2 block text-xs sm:text-sm font-semibold text-slate-700">
                        Cari Obat
                    </label>

                    <input type="text"
                           name="search"
                           value="{{ request('search') }}"
                           placeholder="Cari kode, nama, atau kategori obat..."
                           class="w-full min-h-[46px] rounded-xl border border-slate-200 px-4 py-2.5 text-base sm:text-sm focus:border-[#012D68] focus:outline-none">
                </div>

                <div>
                    <label class="mb-1.5 sm:mb-2 block text-xs sm:text-sm font-semibold text-slate-700">
                        Filter Status
                    </label>

                    <select name="status"
                            class="w-full min-h-[46px] rounded-xl border border-slate-200 px-4 py-2.5 text-base sm:text-sm focus:border-[#012D68] focus:outline-none bg-white">

                        <option value="">Semua Status</option>
                        <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>
                            Aktif
                        </option>
                        <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>
                            Nonaktif
                        </option>

                    </select>
                </div>

                <div class="flex flex-wrap gap-2 sm:col-span-3">
                    <button type="submit"
                            class="rounded-xl bg-[#012D68] px-5 py-3 text-sm font-bold text-white hover:bg-[#083E88]">
                        Cari Data
                    </button>

                    <a href="{{ route('obat.index') }}"
                       class="rounded-xl border border-slate-200 px-5 py-3 text-sm font-semibold text-slate-600 hover:bg-slate-50">
                        Reset
                    </a>
                </div>

            </form>
        </div>

        {{-- Tabel Data Obat --}}
        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

            <div class="border-b border-slate-200 px-5 py-5">
                <h2 class="font-bold text-[#012D68]">
                    Daftar Obat Klinik
                </h2>

                <p class="mt-1 text-xs text-slate-500">
                    Informasi obat yang tersimpan dalam sistem.
                </p>
            </div>

            {{-- Mobile Card List (< md) --}}
            <div class="divide-y divide-slate-100 md:hidden">
                @forelse($obats as $obat)
                    <div class="p-4 space-y-2.5">
                        <div class="flex items-start justify-between gap-2.5">
                            <div class="min-w-0">
                                <p class="font-bold text-[15px] text-[#012D68] leading-snug">{{ $obat->nama_obat }}</p>
                                <p class="text-xs text-slate-500 mt-0.5">{{ $obat->kode_obat }} &middot; {{ $obat->kategori }}</p>
                            </div>
                            @if($obat->is_active)
                                <span class="shrink-0 rounded-full bg-green-100 px-2.5 py-0.5 text-[11px] font-semibold text-green-700">Aktif</span>
                            @else
                                <span class="shrink-0 rounded-full bg-slate-100 px-2.5 py-0.5 text-[11px] font-semibold text-slate-600">Nonaktif</span>
                            @endif
                        </div>
                        <div class="flex items-center justify-between text-sm tabular-nums">
                            <span class="font-bold text-slate-900">Rp {{ number_format($obat->harga, 0, ',', '.') }}</span>
                            <span class="text-xs font-medium text-slate-600">Stok: <b class="text-slate-900">{{ $obat->stok }} {{ $obat->satuan }}</b></span>
                        </div>
                        @if($isApoteker)
                            <div class="grid grid-cols-2 gap-2 pt-1">
                                <a href="{{ route('obat.edit', $obat->id) }}" class="min-h-[42px] inline-flex items-center justify-center rounded-xl bg-blue-50 text-xs font-bold text-[#012D68] hover:bg-blue-100">Ubah</a>
                                @if($obat->is_active)
                                    <form action="{{ route('obat.destroy', $obat->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menonaktifkan obat ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="w-full min-h-[42px] inline-flex items-center justify-center rounded-xl bg-rose-50 text-xs font-bold text-rose-700 hover:bg-rose-100">Nonaktifkan</button>
                                    </form>
                                @endif
                            </div>
                        @endif
                    </div>
                @empty
                    <div class="px-5 py-10 text-center">
                        <p class="font-semibold text-slate-600">Data obat tidak ditemukan.</p>
                        <p class="mt-1 text-xs text-slate-400">Coba ubah kata kunci pencarian atau filter status.</p>
                    </div>
                @endforelse
            </div>

            <div class="hidden md:block overflow-x-auto">
                <table class="w-full min-w-[850px] text-left text-sm">

                    <thead class="bg-slate-50 text-xs uppercase text-slate-500">
                        <tr>
                            <th class="px-5 py-4">No.</th>
                            <th class="px-5 py-4">Kode Obat</th>
                            <th class="px-5 py-4">Nama Obat</th>
                            <th class="px-5 py-4">Kategori</th>
                            <th class="px-5 py-4">Harga</th>
                            <th class="px-5 py-4">Stok</th>
                            <th class="px-5 py-4">Status</th>

                            @if($isApoteker)
                                <th class="px-5 py-4 text-center">Aksi</th>
                            @endif
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-slate-100">

                        @forelse($obats as $index => $obat)

                            <tr class="hover:bg-slate-50">

                                <td class="px-5 py-4 text-slate-500">
                                    {{ $obats->firstItem() + $index }}
                                </td>

                                <td class="px-5 py-4 font-semibold text-slate-700">
                                    {{ $obat->kode_obat }}
                                </td>

                                <td class="px-5 py-4 font-semibold text-[#012D68]">
                                    {{ $obat->nama_obat }}
                                </td>

                                <td class="px-5 py-4 text-slate-600">
                                    {{ $obat->kategori }}
                                </td>

                                <td class="px-5 py-4 font-semibold text-slate-700">
                                    Rp {{ number_format($obat->harga, 0, ',', '.') }}
                                </td>

                                <td class="px-5 py-4 text-slate-600">
                                    {{ $obat->stok }} {{ $obat->satuan }}
                                </td>

                                <td class="px-5 py-4">
                                    @if($obat->is_active)
                                        <span class="rounded-full bg-green-100 px-3 py-1 text-xs font-semibold text-green-700">
                                            Aktif
                                        </span>
                                    @else
                                        <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-600">
                                            Nonaktif
                                        </span>
                                    @endif
                                </td>

                                @if($isApoteker)
                                    <td class="px-5 py-4">
                                        <div class="flex items-center justify-center gap-2">

                                            <a href="{{ route('obat.edit', $obat->id) }}"
                                               class="rounded-lg bg-blue-50 px-3 py-2 text-xs font-semibold text-blue-700 hover:bg-blue-100">
                                                Ubah
                                            </a>

                                            @if($obat->is_active)
                                                <form action="{{ route('obat.destroy', $obat->id) }}"
                                                      method="POST"
                                                      onsubmit="return confirm('Yakin ingin menonaktifkan obat ini?')">

                                                    @csrf
                                                    @method('DELETE')

                                                    <button type="submit"
                                                            class="rounded-lg bg-red-50 px-3 py-2 text-xs font-semibold text-red-700 hover:bg-red-100">
                                                        Nonaktifkan
                                                    </button>

                                                </form>
                                            @endif

                                        </div>
                                    </td>
                                @endif

                            </tr>

                        @empty

                            <tr>
                                <td colspan="{{ $isApoteker ? 8 : 7 }}"
                                    class="px-5 py-12 text-center">

                                    <p class="font-semibold text-slate-600">
                                        Data obat tidak ditemukan.
                                    </p>

                                    <p class="mt-1 text-xs text-slate-400">
                                        Coba ubah kata kunci pencarian atau filter status.
                                    </p>

                                </td>
                            </tr>

                        @endforelse

                    </tbody>
                </table>
            </div>

            {{-- Pagination --}}
            @if($obats->hasPages())
                <div class="border-t border-slate-200 px-5 py-4">
                    {{ $obats->links() }}
                </div>
            @endif

        </div>

        <div class="mt-5 text-xs text-slate-400">
            Menampilkan {{ $obats->count() }} dari {{ $obats->total() }} data obat.
        </div>

    </div>
</div>
@endsection
