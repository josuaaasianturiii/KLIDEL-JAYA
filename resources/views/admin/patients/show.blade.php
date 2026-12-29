@extends('admin.master.layout', ['activeNav' => 'patients', 'user' => $user])
@section('title', 'Detail Pasien - '.$patient->full_name)

@section('content')
  <div class="flex flex-wrap items-center justify-between gap-3">
    <div>
      <a href="{{ route('admin.patients.index') }}" class="inline-flex items-center gap-1.5 text-[12.5px] font-semibold text-[#012D68] hover:underline no-underline mb-1">&larr; Kembali ke Data Pasien</a>
      <div class="flex flex-wrap items-center gap-2.5">
        <h1 class="text-xl sm:text-2xl font-bold text-slate-900">{{ $patient->full_name }}</h1>
        <span class="font-mono-num px-2.5 py-0.5 rounded-lg bg-[#EFF6FF] text-[#012D68] border border-[#BFDBFE] text-xs font-bold">{{ $patient->mrn }}</span>
      </div>
    </div>
  </div>

  <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-start">
    <section class="lg:col-span-4 bg-white rounded-2xl border border-[#DCE4EE] p-5 space-y-4 shadow-xs">
      <h2 class="text-[14px] font-bold text-slate-900 border-b border-slate-100 pb-2.5">Profil Demografis</h2>
      <dl class="space-y-2.5 text-[13px]">
        <div class="flex justify-between gap-2"><dt class="text-slate-500">NIK</dt><dd class="font-mono-num font-semibold text-slate-800">{{ $patient->nik ?: '-' }}</dd></div>
        <div class="flex justify-between gap-2"><dt class="text-slate-500">Telepon</dt><dd class="font-mono-num font-semibold text-slate-800">{{ $patient->phone ?: '-' }}</dd></div>
        <div class="flex justify-between gap-2"><dt class="text-slate-500">Email Akun</dt><dd class="font-semibold text-slate-800 truncate">{{ $patient->user?->email ?: 'Tanpa akun' }}</dd></div>
        <div class="flex justify-between gap-2"><dt class="text-slate-500">Tanggal Lahir</dt><dd class="font-semibold text-slate-800">{{ $patient->dob ? \Carbon\Carbon::parse($patient->dob)->format('d M Y') : '-' }}</dd></div>
        <div class="flex justify-between gap-2"><dt class="text-slate-500">Jenis Kelamin</dt><dd class="font-semibold text-slate-800">{{ $patient->gender ?: '-' }}</dd></div>
        <div class="flex justify-between gap-2"><dt class="text-slate-500">Gol. Darah</dt><dd class="font-mono-num font-bold text-[#012D68]">{{ $patient->blood_type ?: '-' }}</dd></div>
        <div><dt class="text-slate-500 mb-0.5">Alamat</dt><dd class="text-slate-800 leading-snug">{{ $patient->address ?: '-' }}</dd></div>
      </dl>
      <div class="pt-3 border-t border-slate-100 space-y-2 text-[12px]">
        <div><span class="font-bold text-rose-700">Alergi:</span> {{ !empty($patient->allergies) ? implode(', ', $patient->allergies) : 'Tidak tercatat' }}</div>
        <div><span class="font-bold text-amber-800">Riwayat Penyakit:</span> {{ !empty($patient->past_illnesses) ? implode(', ', $patient->past_illnesses) : 'Tidak tercatat' }}</div>
        <div><span class="font-bold text-[#0E7C90]">Obat Rutin:</span> {{ !empty($patient->regular_meds) ? implode(', ', $patient->regular_meds) : 'Tidak tercatat' }}</div>
      </div>
    </section>

    <div class="lg:col-span-8 space-y-5">
      <section class="bg-white rounded-2xl border border-[#DCE4EE] overflow-hidden shadow-xs">
        <div class="px-5 py-3.5 border-b border-slate-100 flex items-center justify-between">
          <h2 class="text-[14px] font-bold text-slate-900">Riwayat Booking &amp; Pemeriksaan</h2>
          <span class="font-mono-num text-xs font-bold text-slate-500">{{ $bookings->total() }} Kunjungan</span>
        </div>
        <div class="overflow-x-auto">
          <table class="w-full text-left border-collapse min-w-[600px]">
            <thead>
              <tr class="bg-slate-50 border-b border-slate-200 text-[11px] font-bold uppercase tracking-wider text-slate-500">
                <th class="px-4 py-2.5">Tanggal</th>
                <th class="px-4 py-2.5">Kode / Antrean</th>
                <th class="px-4 py-2.5">Dokter</th>
                <th class="px-4 py-2.5">Status</th>
                <th class="px-4 py-2.5 text-right">Total</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 text-[12.5px]">
              @forelse ($bookings as $booking)
                <tr>
                  <td class="px-4 py-3 whitespace-nowrap">
                    <div class="font-semibold text-slate-900">{{ \Carbon\Carbon::parse($booking->booking_date)->format('d M Y') }}</div>
                    <div class="text-[11px] text-slate-500">{{ $booking->booking_time }}</div>
                  </td>
                  <td class="px-4 py-3 font-mono-num">
                    <div class="font-bold text-[#012D68]">{{ $booking->queue?->queue_number ?? '-' }}</div>
                    <div class="text-[11px] text-slate-500">{{ $booking->booking_code }}</div>
                  </td>
                  <td class="px-4 py-3">
                    <div class="font-semibold text-slate-900">{{ $booking->doctor?->nama_dokter ?? '-' }}</div>
                    <div class="text-[11px] text-slate-500 truncate max-w-[200px]">{{ $booking->symptoms ?: '-' }}</div>
                  </td>
                  <td class="px-4 py-3">
                    <span class="inline-flex px-2 py-0.5 rounded-full text-[11px] font-bold {{ $booking->status === 'completed' ? 'bg-emerald-50 text-emerald-700' : (in_array($booking->status, ['cancelled', 'batal'], true) ? 'bg-slate-100 text-slate-500' : 'bg-amber-50 text-amber-800') }}">
                      {{ ucfirst($booking->status) }}
                    </span>
                  </td>
                  <td class="px-4 py-3 font-mono-num text-right font-bold text-slate-800">
                    Rp {{ number_format((float) $booking->total_amount, 0, ',', '.') }}
                  </td>
                </tr>
              @empty
                <tr>
                  <td colspan="5" class="px-4 py-10 text-center text-slate-500">Belum ada riwayat kunjungan untuk pasien ini.</td>
                </tr>
              @endforelse
            </tbody>
          </table>
        </div>
        @if ($bookings->hasPages())
          <div class="px-4 py-3 border-t border-slate-100">{{ $bookings->links() }}</div>
        @endif
      </section>

      <section class="bg-white rounded-2xl border border-[#DCE4EE] overflow-hidden shadow-xs">
        <div class="px-5 py-3.5 border-b border-slate-100 flex items-center justify-between">
          <h2 class="text-[14px] font-bold text-slate-900">Riwayat Pembayaran Terbaru</h2>
          <span class="font-mono-num text-xs font-bold text-slate-500">{{ $payments->count() }} Transaksi</span>
        </div>
        <div class="overflow-x-auto">
          <table class="w-full text-left border-collapse min-w-[520px]">
            <thead>
              <tr class="bg-slate-50 border-b border-slate-200 text-[11px] font-bold uppercase tracking-wider text-slate-500">
                <th class="px-4 py-2.5">Invoice</th>
                <th class="px-4 py-2.5">Tanggal</th>
                <th class="px-4 py-2.5">Metode</th>
                <th class="px-4 py-2.5 text-right">Nominal</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 text-[12.5px]">
              @forelse ($payments as $pay)
                <tr>
                  <td class="px-4 py-3 font-mono-num font-bold text-[#012D68]">{{ $pay->invoice_number }}</td>
                  <td class="px-4 py-3 text-slate-600">{{ $pay->paid_at ? \Carbon\Carbon::parse($pay->paid_at)->format('d M Y H:i') : '-' }}</td>
                  <td class="px-4 py-3 uppercase text-[11px] font-semibold text-slate-600">{{ $pay->payment_method }}</td>
                  <td class="px-4 py-3 font-mono-num text-right font-bold text-emerald-700">Rp {{ number_format((float) $pay->amount, 0, ',', '.') }}</td>
                </tr>
              @empty
                <tr>
                  <td colspan="4" class="px-4 py-8 text-center text-slate-500">Belum ada pembayaran tercatat.</td>
                </tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </section>
    </div>
  </div>
@endsection
