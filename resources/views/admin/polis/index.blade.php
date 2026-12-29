@extends('admin.master.layout', ['activeNav' => 'polis', 'user' => $user])
@section('title', 'Master Poliklinik')

@section('content')
  <header class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
    <div class="min-w-0">
      <p class="text-[11px] font-bold uppercase tracking-wider text-[#012D68]/75 mb-1">Master Data Klinik</p>
      <div class="flex flex-wrap items-center gap-2.5">
        <h1 class="text-xl sm:text-2xl font-bold text-slate-900 tracking-tight">Poliklinik</h1>
        <span class="font-mono-num px-2.5 py-0.5 rounded-full text-xs font-semibold bg-[#EFF6FF] text-[#012D68] border border-[#BFDBFE]">
          {{ $stats['total_polis'] }} Poli
        </span>
      </div>
      <p class="text-[13px] text-slate-500 mt-1">Kelola unit layanan spesialisasi dan relasi dokter di Klinik Maristella.</p>
    </div>
    <button type="button" onclick="openPoliModal()" class="shrink-0 min-h-[42px] px-4 rounded-xl bg-[#012D68] hover:bg-[#083E88] text-white text-[13px] font-bold inline-flex items-center justify-center gap-2 cursor-pointer transition-colors shadow-xs">
      <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path d="M12 5v14M5 12h14"/></svg>
      <span>Tambah Poliklinik</span>
    </button>
  </header>

  <section class="grid grid-cols-1 sm:grid-cols-3 gap-3">
    <div class="bg-white rounded-2xl border border-[#DCE4EE] p-4">
      <p class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Total Poliklinik</p>
      <p class="font-mono-num text-2xl font-bold text-[#012D68] mt-1">{{ $stats['total_polis'] }}</p>
    </div>
    <div class="bg-white rounded-2xl border border-[#DCE4EE] p-4">
      <p class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Dokter Terhubung</p>
      <p class="font-mono-num text-2xl font-bold text-[#0E7C90] mt-1">{{ $stats['total_doctors'] }}</p>
    </div>
    <div class="bg-white rounded-2xl border border-[#DCE4EE] p-4">
      <p class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Poli Tanpa Dokter</p>
      <p class="font-mono-num text-2xl font-bold {{ $stats['empty_polis'] > 0 ? 'text-amber-700' : 'text-emerald-700' }} mt-1">{{ $stats['empty_polis'] }}</p>
    </div>
  </section>

  <section class="bg-white rounded-2xl border border-[#DCE4EE] overflow-hidden shadow-xs">
    <div class="p-4 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center gap-3">
      <form method="GET" action="{{ route('admin.polis.index') }}" class="flex items-center gap-2 flex-1 min-w-0">
        <input type="search" name="q" value="{{ $search }}" placeholder="Cari nama poli, slug, atau deskripsi..."
               class="flex-1 min-w-0 min-h-[40px] px-3.5 rounded-xl border border-slate-200 bg-slate-50 focus:bg-white focus:border-[#012D68] outline-none text-[13px]">
        <button type="submit" class="shrink-0 min-h-[40px] px-4 rounded-xl bg-[#012D68] text-white text-[12.5px] font-semibold cursor-pointer hover:bg-[#083E88]">Cari</button>
        @if ($search !== '')
          <a href="{{ route('admin.polis.index') }}" class="shrink-0 min-h-[40px] px-3 rounded-xl border border-slate-200 bg-white text-slate-600 text-[12.5px] font-semibold inline-flex items-center no-underline hover:bg-slate-50">Reset</a>
        @endif
      </form>
    </div>

    <div class="overflow-x-auto">
      <table class="w-full text-left border-collapse min-w-[640px]">
        <thead>
          <tr class="bg-slate-50 border-b border-slate-200 text-[11px] font-bold uppercase tracking-wider text-slate-500">
            <th class="px-4 py-3">Poliklinik</th>
            <th class="px-4 py-3">Slug / Kode</th>
            <th class="px-4 py-3">Deskripsi</th>
            <th class="px-4 py-3">Jumlah Dokter</th>
            <th class="px-4 py-3 text-right">Aksi</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-slate-100 text-[13px]">
          @forelse ($polis as $poli)
            <tr class="hover:bg-slate-50/70 transition-colors">
              <td class="px-4 py-3.5">
                <div class="font-bold text-slate-900">{{ $poli->nama_poli }}</div>
                @if ($poli->name_en)
                  <div class="text-[11.5px] text-slate-500">{{ $poli->name_en }}</div>
                @endif
              </td>
              <td class="px-4 py-3.5">
                <span class="font-mono-num inline-flex px-2.5 py-0.5 rounded-lg bg-[#EFF6FF] text-[#012D68] border border-[#BFDBFE] text-[11.5px] font-semibold">{{ $poli->slug }}</span>
              </td>
              <td class="px-4 py-3.5 text-slate-600 max-w-xs">
                <p class="line-clamp-2 leading-snug">{{ $poli->deskripsi ?: '-' }}</p>
              </td>
              <td class="px-4 py-3.5">
                <span class="font-mono-num inline-flex items-center px-2.5 py-0.5 rounded-full text-[11.5px] font-bold {{ $poli->doctors_count > 0 ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-slate-100 text-slate-600 border border-slate-200' }}">
                  {{ $poli->doctors_count }} Dokter
                </span>
              </td>
              <td class="px-4 py-3.5 text-right whitespace-nowrap">
                <div class="inline-flex items-center gap-1.5">
                  <button type="button"
                          data-record="{{ json_encode(['id' => $poli->id, 'nama_poli' => $poli->nama_poli, 'name_en' => $poli->name_en, 'slug' => $poli->slug, 'deskripsi' => $poli->deskripsi]) }}"
                          onclick="openPoliModal(JSON.parse(this.dataset.record))"
                          class="px-3 py-1.5 rounded-lg border border-slate-200 bg-white hover:border-[#012D68] text-slate-700 hover:text-[#012D68] text-xs font-semibold cursor-pointer">
                    Edit
                  </button>
                  <form action="{{ route('admin.polis.destroy', $poli) }}" method="POST" onsubmit="return confirm('Hapus poliklinik {{ addslashes($poli->nama_poli) }}?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="px-3 py-1.5 rounded-lg border border-rose-200 bg-rose-50 hover:bg-rose-100 text-rose-700 text-xs font-semibold cursor-pointer">
                      Hapus
                    </button>
                  </form>
                </div>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="5" class="px-4 py-12 text-center text-slate-500 text-[13px]">Belum ada data poliklinik yang cocok.</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>

    @if ($polis->hasPages())
      <div class="px-4 py-3 border-t border-slate-100">
        {{ $polis->links() }}
      </div>
    @endif
  </section>

  <!-- Modal Create / Edit Poliklinik -->
  <div id="poliModalBackdrop" class="master-modal-backdrop" role="dialog" aria-modal="true" aria-labelledby="poliModalTitle">
    <div class="master-modal">
      <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between">
        <h2 id="poliModalTitle" class="text-[16px] font-bold text-slate-900">Tambah Poliklinik</h2>
        <button type="button" onclick="closePoliModal()" class="w-9 h-9 rounded-full bg-slate-100 text-slate-600 hover:bg-slate-200 grid place-items-center cursor-pointer" aria-label="Tutup">&times;</button>
      </div>
      <form id="poliForm" method="POST" action="{{ route('admin.polis.store') }}" class="p-5 space-y-4">
        @csrf
        <input type="hidden" name="_method" id="poliMethod" value="POST">
        <div>
          <label for="poliNama" class="block text-xs font-semibold text-slate-700 mb-1">Nama Poliklinik <span class="text-rose-500">*</span></label>
          <input type="text" id="poliNama" name="nama_poli" required maxlength="120" placeholder="Contoh: Penyakit Dalam"
                 class="w-full min-h-[42px] px-3.5 rounded-xl border border-slate-200 bg-slate-50 focus:bg-white focus:border-[#012D68] outline-none text-[13px]">
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
          <div>
            <label for="poliNameEn" class="block text-xs font-semibold text-slate-700 mb-1">Label Inggris (Opsional)</label>
            <input type="text" id="poliNameEn" name="name_en" maxlength="120" placeholder="Contoh: Internal Medicine"
                   class="w-full min-h-[42px] px-3.5 rounded-xl border border-slate-200 bg-slate-50 focus:bg-white focus:border-[#012D68] outline-none text-[13px]">
          </div>
          <div>
            <label for="poliSlug" class="block text-xs font-semibold text-slate-700 mb-1">Slug / Kode Unik</label>
            <input type="text" id="poliSlug" name="slug" maxlength="100" placeholder="Otomatis jika kosong"
                   class="font-mono-num w-full min-h-[42px] px-3.5 rounded-xl border border-slate-200 bg-slate-50 focus:bg-white focus:border-[#012D68] outline-none text-[13px]">
          </div>
        </div>
        <div>
          <label for="poliDeskripsi" class="block text-xs font-semibold text-slate-700 mb-1">Deskripsi Layanan</label>
          <textarea id="poliDeskripsi" name="deskripsi" rows="3" maxlength="500" placeholder="Penjelasan singkat layanan poliklinik..."
                    class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 bg-slate-50 focus:bg-white focus:border-[#012D68] outline-none text-[13px] resize-none"></textarea>
        </div>
        <div class="flex items-center justify-end gap-2 pt-2 border-t border-slate-100">
          <button type="button" onclick="closePoliModal()" class="min-h-[40px] px-4 rounded-xl border border-slate-200 bg-white text-slate-700 text-[13px] font-semibold cursor-pointer hover:bg-slate-50">Batal</button>
          <button type="submit" class="min-h-[40px] px-5 rounded-xl bg-[#012D68] hover:bg-[#083E88] text-white text-[13px] font-bold cursor-pointer">Simpan Poliklinik</button>
        </div>
      </form>
    </div>
  </div>
@endsection

@section('scripts')
<script>
  const poliStoreUrl = "{{ route('admin.polis.store') }}";
  const poliBaseUrl = "{{ url('/admin/polis') }}";
  const poliBackdrop = document.getElementById('poliModalBackdrop');

  function openPoliModal(record = null) {
    const form = document.getElementById('poliForm');
    const title = document.getElementById('poliModalTitle');
    const method = document.getElementById('poliMethod');

    if (record) {
      title.textContent = 'Edit Poliklinik';
      form.action = `${poliBaseUrl}/${record.id}`;
      method.value = 'PUT';
      document.getElementById('poliNama').value = record.nama_poli || '';
      document.getElementById('poliNameEn').value = record.name_en || '';
      document.getElementById('poliSlug').value = record.slug || '';
      document.getElementById('poliDeskripsi').value = record.deskripsi || '';
    } else {
      title.textContent = 'Tambah Poliklinik';
      form.action = poliStoreUrl;
      method.value = 'POST';
      form.reset();
    }
    poliBackdrop.classList.add('open');
  }

  function closePoliModal() {
    poliBackdrop.classList.remove('open');
  }

  poliBackdrop.addEventListener('click', (e) => {
    if (e.target === poliBackdrop) closePoliModal();
  });
  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') closePoliModal();
  });
</script>
@endsection
