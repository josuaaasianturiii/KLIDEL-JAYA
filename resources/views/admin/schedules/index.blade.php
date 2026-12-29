@extends('admin.master.layout', ['activeNav' => 'schedules', 'user' => $user])
@section('title', 'Jadwal Praktik Dokter')

@section('content')
  <header class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
    <div class="min-w-0">
      <p class="text-[11px] font-bold uppercase tracking-wider text-[#012D68]/75 mb-1">Master Data Klinik</p>
      <div class="flex flex-wrap items-center gap-2.5">
        <h1 class="text-xl sm:text-2xl font-bold text-slate-900 tracking-tight">Jadwal Praktik Dokter</h1>
        <span class="font-mono-num px-2.5 py-0.5 rounded-full text-xs font-semibold bg-[#ECFEFF] text-[#155E75] border border-[#A5F3FC]">
          {{ $stats['total_schedules'] }} Slot Hari
        </span>
      </div>
      <p class="text-[13px] text-slate-500 mt-1">Atur hari praktik, jam operasional, dan kuota pasien harian untuk setiap dokter.</p>
    </div>
    <button type="button" onclick="openScheduleModal()" class="shrink-0 min-h-[42px] px-4 rounded-xl bg-[#012D68] hover:bg-[#083E88] text-white text-[13px] font-bold inline-flex items-center justify-center gap-2 cursor-pointer transition-colors shadow-xs">
      <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path d="M12 5v14M5 12h14"/></svg>
      <span>Tambah Jadwal</span>
    </button>
  </header>

  <section class="grid grid-cols-1 sm:grid-cols-3 gap-3">
    <div class="bg-white rounded-2xl border border-[#DCE4EE] p-4">
      <p class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Total Slot Jadwal</p>
      <p class="font-mono-num text-2xl font-bold text-[#012D68] mt-1">{{ $stats['total_schedules'] }}</p>
    </div>
    <div class="bg-white rounded-2xl border border-[#DCE4EE] p-4">
      <p class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Dokter Terjadwal</p>
      <p class="font-mono-num text-2xl font-bold text-[#0E7C90] mt-1">{{ $stats['doctors_scheduled'] }}</p>
    </div>
    <div class="bg-white rounded-2xl border border-[#DCE4EE] p-4">
      <p class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Total Kuota Harian</p>
      <p class="font-mono-num text-2xl font-bold text-emerald-700 mt-1">{{ $stats['total_quota'] }}</p>
    </div>
  </section>

  <section class="bg-white rounded-2xl border border-[#DCE4EE] overflow-hidden shadow-xs">
    <form method="GET" action="{{ route('admin.schedules.index') }}" class="p-4 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center gap-2.5">
      <select name="doctor_id" class="min-h-[40px] px-3 rounded-xl border border-slate-200 bg-slate-50 focus:bg-white focus:border-[#012D68] outline-none text-[13px] flex-1 min-w-0">
        <option value="">Semua Dokter</option>
        @foreach ($doctors as $doc)
          <option value="{{ $doc->id }}" @selected((string) $selectedDoctorId === (string) $doc->id)>
            {{ $doc->nama_dokter }} ({{ $doc->poli?->nama_poli ?? $doc->spesialisasi }})
          </option>
        @endforeach
      </select>
      <select name="hari" class="min-h-[40px] px-3 rounded-xl border border-slate-200 bg-slate-50 focus:bg-white focus:border-[#012D68] outline-none text-[13px] sm:w-48">
        <option value="">Semua Hari</option>
        @foreach ($allowedDays as $day)
          <option value="{{ $day }}" @selected($selectedHari === $day)>{{ $day }}</option>
        @endforeach
      </select>
      <div class="flex items-center gap-2">
        <button type="submit" class="min-h-[40px] px-4 rounded-xl bg-[#012D68] text-white text-[12.5px] font-semibold cursor-pointer hover:bg-[#083E88]">Filter</button>
        @if ($selectedDoctorId || $selectedHari !== '')
          <a href="{{ route('admin.schedules.index') }}" class="min-h-[40px] px-3 rounded-xl border border-slate-200 bg-white text-slate-600 text-[12.5px] font-semibold inline-flex items-center no-underline hover:bg-slate-50">Reset</a>
        @endif
      </div>
    </form>

    <div class="overflow-x-auto">
      <table class="w-full text-left border-collapse min-w-[680px]">
        <thead>
          <tr class="bg-slate-50 border-b border-slate-200 text-[11px] font-bold uppercase tracking-wider text-slate-500">
            <th class="px-4 py-3">Dokter</th>
            <th class="px-4 py-3">Hari Praktik</th>
            <th class="px-4 py-3">Jam Operasional</th>
            <th class="px-4 py-3">Kuota</th>
            <th class="px-4 py-3">Riwayat Booking</th>
            <th class="px-4 py-3 text-right">Aksi</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-slate-100 text-[13px]">
          @forelse ($schedules as $sch)
            <tr class="hover:bg-slate-50/70 transition-colors">
              <td class="px-4 py-3.5">
                <div class="font-bold text-slate-900">{{ $sch->doctor?->nama_dokter ?? 'Dokter' }}</div>
                <div class="text-[11.5px] text-slate-500">{{ $sch->doctor?->poli?->nama_poli ?? $sch->doctor?->spesialisasi ?? '-' }}</div>
              </td>
              <td class="px-4 py-3.5">
                <span class="inline-flex px-2.5 py-0.5 rounded-lg bg-[#EFF6FF] text-[#012D68] border border-[#BFDBFE] text-[12px] font-semibold">{{ $sch->hari }}</span>
              </td>
              <td class="px-4 py-3.5 font-mono-num font-semibold text-slate-800">
                {{ substr((string) $sch->jam_mulai, 0, 5) }} - {{ substr((string) $sch->jam_selesai, 0, 5) }} WIB
              </td>
              <td class="px-4 py-3.5 font-mono-num">
                <span class="inline-flex px-2.5 py-0.5 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200 text-[11.5px] font-bold">{{ $sch->kuota }} Pasien</span>
              </td>
              <td class="px-4 py-3.5 font-mono-num text-slate-600">{{ $sch->bookings_count }} Booking</td>
              <td class="px-4 py-3.5 text-right whitespace-nowrap">
                <div class="inline-flex items-center gap-1.5">
                  <button type="button"
                          data-record="{{ json_encode(['id' => $sch->id, 'doctor_id' => $sch->doctor_id, 'hari' => $sch->hari, 'jam_mulai' => substr((string) $sch->jam_mulai, 0, 5), 'jam_selesai' => substr((string) $sch->jam_selesai, 0, 5), 'kuota' => $sch->kuota]) }}"
                          onclick="openScheduleModal(JSON.parse(this.dataset.record))"
                          class="px-3 py-1.5 rounded-lg border border-slate-200 bg-white hover:border-[#012D68] text-slate-700 hover:text-[#012D68] text-xs font-semibold cursor-pointer">
                    Edit
                  </button>
                  <form action="{{ route('admin.schedules.destroy', $sch) }}" method="POST" onsubmit="return confirm('Hapus jadwal {{ addslashes($sch->doctor?->nama_dokter ?? '') }} ({{ addslashes($sch->hari) }})?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="px-3 py-1.5 rounded-lg border border-rose-200 bg-rose-50 hover:bg-rose-100 text-rose-700 text-xs font-semibold cursor-pointer">Hapus</button>
                  </form>
                </div>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="6" class="px-4 py-12 text-center text-slate-500 text-[13px]">Belum ada jadwal praktik yang sesuai filter.</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>

    @if ($schedules->hasPages())
      <div class="px-4 py-3 border-t border-slate-100">
        {{ $schedules->links() }}
      </div>
    @endif
  </section>

  <!-- Modal Create / Edit Schedule -->
  <div id="scheduleModalBackdrop" class="master-modal-backdrop" role="dialog" aria-modal="true" aria-labelledby="scheduleModalTitle">
    <div class="master-modal">
      <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between">
        <h2 id="scheduleModalTitle" class="text-[16px] font-bold text-slate-900">Tambah Jadwal Praktik</h2>
        <button type="button" onclick="closeScheduleModal()" class="w-9 h-9 rounded-full bg-slate-100 text-slate-600 hover:bg-slate-200 grid place-items-center cursor-pointer" aria-label="Tutup">&times;</button>
      </div>
      <form id="scheduleForm" method="POST" action="{{ route('admin.schedules.store') }}" class="p-5 space-y-4">
        @csrf
        <input type="hidden" name="_method" id="scheduleMethod" value="POST">
        <div>
          <label for="schDoctor" class="block text-xs font-semibold text-slate-700 mb-1">Dokter <span class="text-rose-500">*</span></label>
          <select id="schDoctor" name="doctor_id" required class="w-full min-h-[42px] px-3 rounded-xl border border-slate-200 bg-slate-50 focus:bg-white focus:border-[#012D68] outline-none text-[13px]">
            @foreach ($doctors as $doc)
              <option value="{{ $doc->id }}">{{ $doc->nama_dokter }} — {{ $doc->poli?->nama_poli ?? $doc->spesialisasi }}</option>
            @endforeach
          </select>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
          <div>
            <label for="schHari" class="block text-xs font-semibold text-slate-700 mb-1">Hari Praktik <span class="text-rose-500">*</span></label>
            <select id="schHari" name="hari" required class="w-full min-h-[42px] px-3 rounded-xl border border-slate-200 bg-slate-50 focus:bg-white focus:border-[#012D68] outline-none text-[13px]">
              @foreach ($allowedDays as $day)
                <option value="{{ $day }}">{{ $day }}</option>
              @endforeach
            </select>
          </div>
          <div>
            <label for="schKuota" class="block text-xs font-semibold text-slate-700 mb-1">Kuota Pasien / Hari <span class="text-rose-500">*</span></label>
            <input type="number" id="schKuota" name="kuota" required min="1" max="200" value="20"
                   class="font-mono-num w-full min-h-[42px] px-3.5 rounded-xl border border-slate-200 bg-slate-50 focus:bg-white focus:border-[#012D68] outline-none text-[13px]">
          </div>
        </div>
        <div class="grid grid-cols-2 gap-3.5">
          <div>
            <label for="schMulai" class="block text-xs font-semibold text-slate-700 mb-1">Jam Mulai <span class="text-rose-500">*</span></label>
            <input type="time" id="schMulai" name="jam_mulai" required value="08:00"
                   class="font-mono-num w-full min-h-[42px] px-3 rounded-xl border border-slate-200 bg-slate-50 focus:bg-white focus:border-[#012D68] outline-none text-[13px]">
          </div>
          <div>
            <label for="schSelesai" class="block text-xs font-semibold text-slate-700 mb-1">Jam Selesai <span class="text-rose-500">*</span></label>
            <input type="time" id="schSelesai" name="jam_selesai" required value="17:00"
                   class="font-mono-num w-full min-h-[42px] px-3 rounded-xl border border-slate-200 bg-slate-50 focus:bg-white focus:border-[#012D68] outline-none text-[13px]">
          </div>
        </div>
        <div class="flex items-center justify-end gap-2 pt-2 border-t border-slate-100">
          <button type="button" onclick="closeScheduleModal()" class="min-h-[40px] px-4 rounded-xl border border-slate-200 bg-white text-slate-700 text-[13px] font-semibold cursor-pointer hover:bg-slate-50">Batal</button>
          <button type="submit" class="min-h-[40px] px-5 rounded-xl bg-[#012D68] hover:bg-[#083E88] text-white text-[13px] font-bold cursor-pointer">Simpan Jadwal</button>
        </div>
      </form>
    </div>
  </div>
@endsection

@section('scripts')
<script>
  const scheduleStoreUrl = "{{ route('admin.schedules.store') }}";
  const scheduleBaseUrl = "{{ url('/admin/schedules') }}";
  const scheduleBackdrop = document.getElementById('scheduleModalBackdrop');

  function openScheduleModal(record = null) {
    const form = document.getElementById('scheduleForm');
    const title = document.getElementById('scheduleModalTitle');
    const method = document.getElementById('scheduleMethod');

    if (record) {
      title.textContent = 'Edit Jadwal Praktik';
      form.action = `${scheduleBaseUrl}/${record.id}`;
      method.value = 'PUT';
      document.getElementById('schDoctor').value = record.doctor_id;
      document.getElementById('schHari').value = record.hari;
      document.getElementById('schMulai').value = record.jam_mulai;
      document.getElementById('schSelesai').value = record.jam_selesai;
      document.getElementById('schKuota').value = record.kuota;
    } else {
      title.textContent = 'Tambah Jadwal Praktik';
      form.action = scheduleStoreUrl;
      method.value = 'POST';
      form.reset();
      document.getElementById('schMulai').value = '08:00';
      document.getElementById('schSelesai').value = '17:00';
      document.getElementById('schKuota').value = '20';
    }
    scheduleBackdrop.classList.add('open');
  }

  function closeScheduleModal() {
    scheduleBackdrop.classList.remove('open');
  }

  scheduleBackdrop.addEventListener('click', (e) => {
    if (e.target === scheduleBackdrop) closeScheduleModal();
  });
  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') closeScheduleModal();
  });
</script>
@endsection
