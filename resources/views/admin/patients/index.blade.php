@extends('admin.master.layout', ['activeNav' => 'patients', 'user' => $user])
@section('title', 'Data Master Pasien')

@section('content')
  <header class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
    <div class="min-w-0">
      <p class="text-[11px] font-bold uppercase tracking-wider text-[#012D68]/75 mb-1">Master Data Klinik</p>
      <div class="flex flex-wrap items-center gap-2.5">
        <h1 class="text-xl sm:text-2xl font-bold text-slate-900 tracking-tight">Data Master Pasien</h1>
        <span class="font-mono-num px-2.5 py-0.5 rounded-full text-xs font-semibold bg-[#EFF6FF] text-[#012D68] border border-[#BFDBFE]">
          {{ $stats['total_patients'] }} Pasien
        </span>
      </div>
      <p class="text-[13px] text-slate-500 mt-1">Cari rekam medis (MRN), NIK, kontak, alergi, dan riwayat kunjungan seluruh pasien.</p>
    </div>
    <button type="button" onclick="openPatientModal()" class="shrink-0 min-h-[42px] px-4 rounded-xl bg-[#012D68] hover:bg-[#083E88] text-white text-[13px] font-bold inline-flex items-center justify-center gap-2 cursor-pointer transition-colors shadow-xs">
      <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path d="M12 5v14M5 12h14"/></svg>
      <span>Tambah Pasien</span>
    </button>
  </header>

  <section class="grid grid-cols-2 lg:grid-cols-4 gap-3">
    <div class="bg-white rounded-2xl border border-[#DCE4EE] p-4">
      <p class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Total Pasien</p>
      <p class="font-mono-num text-2xl font-bold text-[#012D68] mt-1">{{ $stats['total_patients'] }}</p>
    </div>
    <div class="bg-white rounded-2xl border border-[#DCE4EE] p-4">
      <p class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Punya Akun Portal</p>
      <p class="font-mono-num text-2xl font-bold text-[#0E7C90] mt-1">{{ $stats['with_account'] }}</p>
    </div>
    <div class="bg-white rounded-2xl border border-[#DCE4EE] p-4">
      <p class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Pernah Berkunjung</p>
      <p class="font-mono-num text-2xl font-bold text-emerald-700 mt-1">{{ $stats['with_bookings'] }}</p>
    </div>
    <div class="bg-white rounded-2xl border border-[#DCE4EE] p-4">
      <p class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Baru Bulan Ini</p>
      <p class="font-mono-num text-2xl font-bold text-slate-800 mt-1">{{ $stats['new_this_month'] }}</p>
    </div>
  </section>

  <section class="bg-white rounded-2xl border border-[#DCE4EE] overflow-hidden shadow-xs">
    <form method="GET" action="{{ route('admin.patients.index') }}" class="p-4 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center gap-2.5">
      <input type="search" name="q" value="{{ $search }}" placeholder="Cari nama, MRN, NIK, telepon, atau email..."
             class="flex-1 min-w-0 min-h-[40px] px-3.5 rounded-xl border border-slate-200 bg-slate-50 focus:bg-white focus:border-[#012D68] outline-none text-[13px]">
      <select name="gender" class="min-h-[40px] px-3 rounded-xl border border-slate-200 bg-slate-50 focus:bg-white focus:border-[#012D68] outline-none text-[13px] sm:w-44">
        <option value="">Semua Gender</option>
        <option value="Laki-laki" @selected($selectedGender === 'Laki-laki')>Laki-laki</option>
        <option value="Perempuan" @selected($selectedGender === 'Perempuan')>Perempuan</option>
      </select>
      <div class="flex items-center gap-2">
        <button type="submit" class="min-h-[40px] px-4 rounded-xl bg-[#012D68] text-white text-[12.5px] font-semibold cursor-pointer hover:bg-[#083E88]">Cari</button>
        @if ($search !== '' || $selectedGender !== '')
          <a href="{{ route('admin.patients.index') }}" class="min-h-[40px] px-3 rounded-xl border border-slate-200 bg-white text-slate-600 text-[12.5px] font-semibold inline-flex items-center no-underline hover:bg-slate-50">Reset</a>
        @endif
      </div>
    </form>

    <div class="overflow-x-auto">
      <table class="w-full text-left border-collapse min-w-[760px]">
        <thead>
          <tr class="bg-slate-50 border-b border-slate-200 text-[11px] font-bold uppercase tracking-wider text-slate-500">
            <th class="px-4 py-3">MRN</th>
            <th class="px-4 py-3">Pasien</th>
            <th class="px-4 py-3">Kontak / Akun</th>
            <th class="px-4 py-3">Demografi</th>
            <th class="px-4 py-3">Kunjungan</th>
            <th class="px-4 py-3 text-right">Aksi</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-slate-100 text-[13px]">
          @forelse ($patients as $patient)
            @php
              $patientRecord = [
                'id' => $patient->id,
                'full_name' => $patient->full_name,
                'mrn' => $patient->mrn,
                'nik' => $patient->nik,
                'dob' => $patient->dob ? \Carbon\Carbon::parse($patient->dob)->toDateString() : '',
                'gender' => $patient->gender ?? '',
                'blood_type' => $patient->blood_type ?? '',
                'phone' => $patient->phone ?? '',
                'address' => $patient->address ?? '',
                'allergies_text' => is_array($patient->allergies) ? implode(', ', $patient->allergies) : '',
                'past_illnesses_text' => is_array($patient->past_illnesses) ? implode(', ', $patient->past_illnesses) : '',
                'regular_meds_text' => is_array($patient->regular_meds) ? implode(', ', $patient->regular_meds) : '',
              ];
            @endphp
            <tr class="hover:bg-slate-50/70 transition-colors">
              <td class="px-4 py-3.5 font-mono-num whitespace-nowrap">
                <span class="inline-flex px-2.5 py-0.5 rounded-lg bg-[#EFF6FF] text-[#012D68] border border-[#BFDBFE] text-[11.5px] font-bold">{{ $patient->mrn }}</span>
              </td>
              <td class="px-4 py-3.5">
                <a href="{{ route('admin.patients.show', $patient) }}" class="font-bold text-slate-900 hover:text-[#012D68] no-underline">{{ $patient->full_name }}</a>
                @if ($patient->nik)
                  <div class="font-mono-num text-[11px] text-slate-500">NIK: {{ $patient->nik }}</div>
                @endif
              </td>
              <td class="px-4 py-3.5">
                <div class="font-mono-num text-[12px] text-slate-700">{{ $patient->phone ?: '-' }}</div>
                @if ($patient->user)
                  <div class="text-[11px] text-emerald-700 font-medium">{{ $patient->user->email }}</div>
                @else
                  <div class="text-[11px] text-slate-400">Tanpa akun portal</div>
                @endif
              </td>
              <td class="px-4 py-3.5 text-[12px] text-slate-600">
                <div>{{ $patient->gender ?: '-' }} @if ($patient->blood_type) &middot; Gol. {{ $patient->blood_type }} @endif</div>
                <div class="text-[11px] text-slate-500">{{ $patient->dob ? \Carbon\Carbon::parse($patient->dob)->format('d M Y') : 'Tgl lahir belum diisi' }}</div>
              </td>
              <td class="px-4 py-3.5 font-mono-num text-[12px]">
                <span class="inline-flex px-2.5 py-0.5 rounded-full bg-slate-100 text-slate-700 font-bold">{{ $patient->bookings_count }} Booking</span>
              </td>
              <td class="px-4 py-3.5 text-right whitespace-nowrap">
                <div class="inline-flex items-center gap-1.5">
                  <a href="{{ route('admin.patients.show', $patient) }}" class="px-3 py-1.5 rounded-lg border border-blue-200 bg-blue-50 hover:bg-blue-100 text-[#012D68] text-xs font-semibold no-underline">Riwayat</a>
                  <button type="button"
                          data-record="{{ json_encode($patientRecord) }}"
                          onclick="openPatientModal(JSON.parse(this.dataset.record))"
                          class="px-3 py-1.5 rounded-lg border border-slate-200 bg-white hover:border-[#012D68] text-slate-700 hover:text-[#012D68] text-xs font-semibold cursor-pointer">Edit</button>
                  <form action="{{ route('admin.patients.destroy', $patient) }}" method="POST" onsubmit="return confirm('Hapus data pasien {{ addslashes($patient->full_name) }}?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="px-3 py-1.5 rounded-lg border border-rose-200 bg-rose-50 hover:bg-rose-100 text-rose-700 text-xs font-semibold cursor-pointer">Hapus</button>
                  </form>
                </div>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="6" class="px-4 py-12 text-center text-slate-500 text-[13px]">Tidak ada data pasien yang cocok.</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>

    @if ($patients->hasPages())
      <div class="px-4 py-3 border-t border-slate-100">
        {{ $patients->links() }}
      </div>
    @endif
  </section>

  <!-- Modal Create / Edit Patient -->
  <div id="patientModalBackdrop" class="master-modal-backdrop" role="dialog" aria-modal="true" aria-labelledby="patientModalTitle">
    <div class="master-modal">
      <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between">
        <h2 id="patientModalTitle" class="text-[16px] font-bold text-slate-900">Tambah Data Pasien</h2>
        <button type="button" onclick="closePatientModal()" class="w-9 h-9 rounded-full bg-slate-100 text-slate-600 hover:bg-slate-200 grid place-items-center cursor-pointer" aria-label="Tutup">&times;</button>
      </div>
      <form id="patientForm" method="POST" action="{{ route('admin.patients.store') }}" class="p-5 space-y-4">
        @csrf
        <input type="hidden" name="_method" id="patientMethod" value="POST">
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
          <div>
            <label for="patName" class="block text-xs font-semibold text-slate-700 mb-1">Nama Lengkap <span class="text-rose-500">*</span></label>
            <input type="text" id="patName" name="full_name" required maxlength="255" class="w-full min-h-[42px] px-3.5 rounded-xl border border-slate-200 bg-slate-50 focus:bg-white focus:border-[#012D68] outline-none text-[13px]">
          </div>
          <div>
            <label for="patMrn" class="block text-xs font-semibold text-slate-700 mb-1">No. Rekam Medis (MRN)</label>
            <input type="text" id="patMrn" name="mrn" maxlength="32" placeholder="Otomatis (#GM-XXXX)" class="font-mono-num w-full min-h-[42px] px-3.5 rounded-xl border border-slate-200 bg-slate-50 focus:bg-white focus:border-[#012D68] outline-none text-[13px]">
          </div>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
          <div>
            <label for="patNik" class="block text-xs font-semibold text-slate-700 mb-1">NIK (Opsional)</label>
            <input type="text" id="patNik" name="nik" maxlength="20" class="font-mono-num w-full min-h-[42px] px-3.5 rounded-xl border border-slate-200 bg-slate-50 focus:bg-white focus:border-[#012D68] outline-none text-[13px]">
          </div>
          <div>
            <label for="patPhone" class="block text-xs font-semibold text-slate-700 mb-1">No. Telepon / WhatsApp</label>
            <input type="text" id="patPhone" name="phone" maxlength="30" class="font-mono-num w-full min-h-[42px] px-3.5 rounded-xl border border-slate-200 bg-slate-50 focus:bg-white focus:border-[#012D68] outline-none text-[13px]">
          </div>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3.5">
          <div>
            <label for="patDob" class="block text-xs font-semibold text-slate-700 mb-1">Tanggal Lahir</label>
            <input type="date" id="patDob" name="dob" max="{{ now()->toDateString() }}" class="w-full min-h-[42px] px-3 rounded-xl border border-slate-200 bg-slate-50 focus:bg-white focus:border-[#012D68] outline-none text-[13px]">
          </div>
          <div>
            <label for="patGender" class="block text-xs font-semibold text-slate-700 mb-1">Jenis Kelamin</label>
            <select id="patGender" name="gender" class="w-full min-h-[42px] px-3 rounded-xl border border-slate-200 bg-slate-50 focus:bg-white focus:border-[#012D68] outline-none text-[13px]">
              <option value="">- Pilih -</option>
              <option value="Laki-laki">Laki-laki</option>
              <option value="Perempuan">Perempuan</option>
            </select>
          </div>
          <div>
            <label for="patBlood" class="block text-xs font-semibold text-slate-700 mb-1">Gol. Darah</label>
            <select id="patBlood" name="blood_type" class="w-full min-h-[42px] px-3 rounded-xl border border-slate-200 bg-slate-50 focus:bg-white focus:border-[#012D68] outline-none text-[13px]">
              <option value="">- Pilih -</option>
              @foreach (['A', 'B', 'AB', 'O', 'A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-'] as $bt)
                <option value="{{ $bt }}">{{ $bt }}</option>
              @endforeach
            </select>
          </div>
        </div>
        <div>
          <label for="patAddress" class="block text-xs font-semibold text-slate-700 mb-1">Alamat</label>
          <textarea id="patAddress" name="address" rows="2" maxlength="500" class="w-full px-3.5 py-2 rounded-xl border border-slate-200 bg-slate-50 focus:bg-white focus:border-[#012D68] outline-none text-[13px] resize-none"></textarea>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3.5">
          <div>
            <label for="patAllergies" class="block text-xs font-semibold text-slate-700 mb-1">Alergi (pisahkan koma)</label>
            <input type="text" id="patAllergies" name="allergies_text" placeholder="Penisilin, Debu" class="w-full min-h-[40px] px-3 rounded-xl border border-slate-200 bg-slate-50 focus:bg-white focus:border-[#012D68] outline-none text-[12.5px]">
          </div>
          <div>
            <label for="patIllnesses" class="block text-xs font-semibold text-slate-700 mb-1">Riwayat Penyakit</label>
            <input type="text" id="patIllnesses" name="past_illnesses_text" placeholder="Hipertensi, Asma" class="w-full min-h-[40px] px-3 rounded-xl border border-slate-200 bg-slate-50 focus:bg-white focus:border-[#012D68] outline-none text-[12.5px]">
          </div>
          <div>
            <label for="patMeds" class="block text-xs font-semibold text-slate-700 mb-1">Obat Rutin</label>
            <input type="text" id="patMeds" name="regular_meds_text" placeholder="Metformin 500mg" class="w-full min-h-[40px] px-3 rounded-xl border border-slate-200 bg-slate-50 focus:bg-white focus:border-[#012D68] outline-none text-[12.5px]">
          </div>
        </div>
        <div class="flex items-center justify-end gap-2 pt-2 border-t border-slate-100">
          <button type="button" onclick="closePatientModal()" class="min-h-[40px] px-4 rounded-xl border border-slate-200 bg-white text-slate-700 text-[13px] font-semibold cursor-pointer hover:bg-slate-50">Batal</button>
          <button type="submit" class="min-h-[40px] px-5 rounded-xl bg-[#012D68] hover:bg-[#083E88] text-white text-[13px] font-bold cursor-pointer">Simpan Pasien</button>
        </div>
      </form>
    </div>
  </div>
@endsection

@section('scripts')
<script>
  const patientStoreUrl = "{{ route('admin.patients.store') }}";
  const patientBaseUrl = "{{ url('/admin/patients') }}";
  const patientBackdrop = document.getElementById('patientModalBackdrop');

  function openPatientModal(record = null) {
    const form = document.getElementById('patientForm');
    const title = document.getElementById('patientModalTitle');
    const method = document.getElementById('patientMethod');

    if (record) {
      title.textContent = 'Edit Data Pasien';
      form.action = `${patientBaseUrl}/${record.id}`;
      method.value = 'PUT';
      document.getElementById('patName').value = record.full_name || '';
      document.getElementById('patMrn').value = record.mrn || '';
      document.getElementById('patNik').value = record.nik || '';
      document.getElementById('patPhone').value = record.phone || '';
      document.getElementById('patDob').value = record.dob || '';
      document.getElementById('patGender').value = record.gender || '';
      document.getElementById('patBlood').value = record.blood_type || '';
      document.getElementById('patAddress').value = record.address || '';
      document.getElementById('patAllergies').value = record.allergies_text || '';
      document.getElementById('patIllnesses').value = record.past_illnesses_text || '';
      document.getElementById('patMeds').value = record.regular_meds_text || '';
    } else {
      title.textContent = 'Tambah Data Pasien';
      form.action = patientStoreUrl;
      method.value = 'POST';
      form.reset();
    }
    patientBackdrop.classList.add('open');
  }

  function closePatientModal() {
    patientBackdrop.classList.remove('open');
  }

  patientBackdrop.addEventListener('click', (e) => {
    if (e.target === patientBackdrop) closePatientModal();
  });
  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') closePatientModal();
  });
</script>
@endsection
