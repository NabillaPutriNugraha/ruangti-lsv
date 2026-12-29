@extends('layouts.mahasiswa')

@section('title', 'Ajukan Peminjaman')
@section('nav_ajukan', 'active')

@php
    $prefillFacilityId = old('facility_id', $selectedFacilityId ?? request('facility_id'));
    $prefillDate = $selectedDate ?? request('tanggal');
    $defaultMulai = old('waktu_mulai', $prefillDate ? ($prefillDate . 'T08:00') : '');
    $defaultSelesai = old('waktu_selesai', $prefillDate ? ($prefillDate . 'T10:00') : '');
    $selectedJenis = old('jenis', 'kelas');
@endphp

@section('content')
    <div class="row justify-content-center">
        <div class="col-12 col-lg-8">
            {{-- Banner Header Lembut --}}
            <div class="ruangti-soft-banner d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3 mb-4">
                <div class="d-flex align-items-center gap-3">
                    <span class="ruangti-stat-icon" style="width: 44px; height: 44px;">
                        <i class="bi bi-calendar-plus"></i>
                    </span>
                    <div>
                        <h1 class="h5 fw-bold mb-1 ruangti-heading">Ajukan Peminjaman Ruangan</h1>
                        <p class="small mb-0">Lengkapi formulir di bawah ini untuk mengajukan peminjaman ruangan {{ auth()->user()?->prodi?->nama ?? 'Program Studi Teknologi Informasi' }}.</p>
                    </div>
                </div>
                <a href="{{ route('mahasiswa.bookings.index') }}" class="btn btn-outline-ruangti btn-sm px-3 align-self-start align-self-sm-center">
                    <i class="bi bi-arrow-left me-1"></i>Pengajuan Saya
                </a>
            </div>

            <div class="card ruangti-card">
                <div class="card-body p-4">
                    <form method="POST" action="{{ route('mahasiswa.bookings.store') }}" enctype="multipart/form-data">
                        @csrf

                        <div class="mb-3">
                            <label for="facility_id" class="form-label small fw-semibold">
                                Ruangan <span class="text-danger">*</span>
                            </label>
                            <select id="facility_id" name="facility_id"
                                    class="form-select @error('facility_id') is-invalid @enderror" required>
                                <option value="">-- Pilih Ruangan --</option>
                                @foreach ($facilities as $facility)
                                    <option value="{{ $facility->id }}" @selected((string) $prefillFacilityId === (string) $facility->id)>
                                        {{ $facility->nama }} — {{ $facility->lokasi }} (Kapasitas: {{ $facility->kapasitas }} orang)
                                    </option>
                                @endforeach
                            </select>
                            @error('facility_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row g-3 mb-3">
                            <div class="col-12 col-md-7">
                                <label class="form-label small fw-semibold d-block">
                                    Jenis Kegiatan <span class="text-danger">*</span>
                                </label>
                                <div class="d-flex flex-wrap gap-3 pt-1">
                                    <div class="form-check">
                                        <input class="form-check-input @error('jenis') is-invalid @enderror"
                                               type="radio" name="jenis" id="jenis_kelas" value="kelas"
                                               @checked($selectedJenis === 'kelas') required>
                                        <label class="form-check-label small fw-medium" for="jenis_kelas">
                                            Kelas / Perkuliahan
                                        </label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input @error('jenis') is-invalid @enderror"
                                               type="radio" name="jenis" id="jenis_acara" value="acara"
                                               @checked($selectedJenis === 'acara') required>
                                        <label class="form-check-label small fw-medium" for="jenis_acara">
                                            Acara / Kegiatan (Wajib Surat PDF)
                                        </label>
                                    </div>
                                </div>
                                @error('jenis')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12 col-md-5">
                                <label for="jumlah_peserta" class="form-label small fw-semibold">
                                    Jumlah Peserta <span class="text-danger">*</span>
                                </label>
                                <input type="number" id="jumlah_peserta" name="jumlah_peserta" min="1"
                                       value="{{ old('jumlah_peserta') }}"
                                       class="form-control @error('jumlah_peserta') is-invalid @enderror"
                                       placeholder="Contoh: 35" required>
                                @error('jumlah_peserta')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="nama_kegiatan" class="form-label small fw-semibold">
                                Nama Kegiatan / Mata Kuliah <span class="text-danger">*</span>
                            </label>
                            <input type="text" id="nama_kegiatan" name="nama_kegiatan" maxlength="150"
                                   value="{{ old('nama_kegiatan') }}"
                                   class="form-control @error('nama_kegiatan') is-invalid @enderror"
                                   placeholder="Contoh: Kelas Pengganti LSV atau Seminar HMTI" required>
                            @error('nama_kegiatan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row g-3 mb-3">
                            <div class="col-12 col-md-6">
                                <label for="waktu_mulai" class="form-label small fw-semibold">
                                    Waktu Mulai <span class="text-danger">*</span>
                                </label>
                                <input type="datetime-local" id="waktu_mulai" name="waktu_mulai"
                                       value="{{ $defaultMulai }}"
                                       class="form-control @error('waktu_mulai') is-invalid @enderror" required>
                                @error('waktu_mulai')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12 col-md-6">
                                <label for="waktu_selesai" class="form-label small fw-semibold">
                                    Waktu Selesai <span class="text-danger">*</span>
                                </label>
                                <input type="datetime-local" id="waktu_selesai" name="waktu_selesai"
                                       value="{{ $defaultSelesai }}"
                                       class="form-control @error('waktu_selesai') is-invalid @enderror" required>
                                @error('waktu_selesai')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-4 p-3 rounded-4" id="suratWrapper"
                             style="background-color: #FFF9FB; border: 1px solid #F7D6E4;">
                            <label for="surat" class="form-label small fw-semibold">
                                Surat Permohonan Peminjaman (PDF, maks. 2 MB)
                                <span id="suratRequiredBadge" class="text-danger {{ $selectedJenis === 'acara' ? '' : 'd-none' }}">*</span>
                            </label>
                            <input type="file" id="surat" name="surat"
                                   accept="application/pdf,.pdf"
                                   class="form-control @error('surat') is-invalid @enderror"
                                   {{ $selectedJenis === 'acara' ? 'required' : '' }}>
                            <div class="form-text small" id="suratHelpText">
                                {{ $selectedJenis === 'acara'
                                    ? 'Wajib mengunggah surat permohonan (.pdf, maksimal 2 MB) untuk jenis kegiatan Acara.'
                                    : 'Opsional untuk Kelas / Perkuliahan, wajib (.pdf, maksimal 2 MB) jika memilih Acara.' }}
                            </div>
                            @error('surat')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-flex justify-content-end gap-2 pt-2 border-top">
                            <a href="{{ route('mahasiswa.bookings.index') }}" class="btn btn-outline-ruangti px-4">
                                Batal
                            </a>
                            <button type="submit" class="btn btn-ruangti px-4">
                                <i class="bi bi-send me-1"></i>Kirim Pengajuan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const jenisInputs = document.querySelectorAll('input[name="jenis"]');
    const suratInput = document.getElementById('surat');
    const suratRequiredBadge = document.getElementById('suratRequiredBadge');
    const suratHelpText = document.getElementById('suratHelpText');

    function syncSuratRequirement() {
        const selected = document.querySelector('input[name="jenis"]:checked');
        const isAcara = selected && selected.value === 'acara';
        suratInput.required = isAcara;
        suratRequiredBadge.classList.toggle('d-none', !isAcara);
        suratHelpText.textContent = isAcara
            ? 'Wajib mengunggah surat permohonan (.pdf, maksimal 2 MB) untuk jenis kegiatan Acara.'
            : 'Opsional untuk Kelas / Perkuliahan, wajib (.pdf, maksimal 2 MB) jika memilih Acara.';
    }

    jenisInputs.forEach(function (input) {
        input.addEventListener('change', syncSuratRequirement);
    });
    syncSuratRequirement();
});
</script>
@endpush
