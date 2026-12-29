@php
  $tabKey = $activeTab ?? 'doctors';
  $tabs = [
      ['key' => 'doctors', 'label' => 'Dokter', 'route' => route('admin.doctors.index')],
      ['key' => 'polis', 'label' => 'Poliklinik', 'route' => route('admin.polis.index')],
      ['key' => 'schedules', 'label' => 'Jadwal Praktik', 'route' => route('admin.schedules.index')],
      ['key' => 'patients', 'label' => 'Data Pasien', 'route' => route('admin.patients.index')],
      ['key' => 'obat', 'label' => 'Obat & Stok', 'route' => route('obat.index')],
  ];
@endphp
<nav class="flex items-center gap-2 overflow-x-auto pb-1 no-scrollbar" aria-label="Navigasi Master Data Admin">
  @foreach ($tabs as $tab)
    @php $isActive = $tabKey === $tab['key']; @endphp
    <a href="{{ $tab['route'] }}"
       class="shrink-0 inline-flex items-center min-h-[38px] px-3.5 py-2 rounded-xl text-[12.5px] font-semibold border transition-colors no-underline whitespace-nowrap {{ $isActive ? 'bg-[#012D68] text-white border-[#012D68] shadow-xs' : 'bg-white text-slate-600 border-[#DCE4EE] hover:border-[#012D68]/40 hover:text-[#012D68]' }}"
       @if ($isActive) aria-current="page" @endif>
      {{ $tab['label'] }}
    </a>
  @endforeach
</nav>
