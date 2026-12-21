@extends('layouts.mahasiswa')

@section('title', 'Ubah Pengajuan Peminjaman')
@section('nav_pengajuan', 'active')

@php
    $selectedJenis = old('jenis', $booking->jenis ?? 'kelas');
    $hasExistingSurat = ! empty($booking->surat_path);
    $waktuMulaiValue = old('waktu_mulai', $booking->waktu_mulai ? $booking->waktu_mulai->format('Y-m-d\TH:i') : '');
    $waktuSelesaiValue = old('waktu_selesai', $booking->waktu_selesai ? $booking->waktu_selesai->format('Y-m-d\TH:i') : '');
@endphp

@section('content')
    <div class="row justify-content-center">
        <div class="col-12 col-lg-8">
            {{-- Banner Header Lembut --}}
            <div class="ruangti-soft-banner d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3 mb-4">
                <div class="d-flex align-items-center gap-3">
                    <span class="ruangti-stat-icon" style="width: 44px; height: 44px;">
                        <i class="bi bi-pencil-square"></i>
                    </span>
                    <div>
                        <h1 class="h5 fw-bold mb-1 ruangti-heading">Ubah Pengajuan Peminjaman</h1>
                        <p class="small mb-0">Perbarui detail pengajuan yang masih berstatus <strong>Diajukan</strong>.</p>
                    </div>
                </div>
                <a href="{{ route('mahasiswa.bookings.index') }}" class="btn btn-outline-ruangti btn-sm px-3 align-self-start align-self-sm-center">
                    <i class="bi bi-arrow-left me-1"></i>Kembali
                </a>
            </div>

            <div class="card ruangti-card">
                <div class="card-body p-4">
                    <form method="POST" action="{{ route('mahasiswa.bookings.update', $booking) }}" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label for="facility_id" class="form-label small fw-semibold">
                                Ruangan <span class="text-danger">*</span>
                            </label>
                            <select id="facility_id" name="facility_id"
                                    class="form-select @error('facility_id') is-invalid @enderror" required>
                                <option value="">-- Pilih Ruangan --</option>
                                @foreach ($facilities as $facility)
                                    <option value="{{ $facility->id }}"
                                        @selected((string) old('facility_id', $booking->facility_id) === (string) $facility->id)>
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
                                       value="{{ old('jumlah_peserta', $booking->jumlah_peserta) }}"
                                       class="form-control @error('jumlah_peserta') is-invalid @enderror" required>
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
                                   value="{{ old('nama_kegiatan', $booking->nama_kegiatan) }}"
                                   class="form-control @error('nama_kegiatan') is-invalid @enderror" required>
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
                                       value="{{ $waktuMulaiValue }}"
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
                                       value="{{ $waktuSelesaiValue }}"
                                       class="form-control @error('waktu_selesai') is-invalid @enderror" required>
                                @error('waktu_selesai')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-4 p-3 rounded-4"
                             style="background-color: #FFF9FB; border: 1px solid #F7D6E4;">
                            <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-2 mb-2">
                                <label for="surat" class="form-label small fw-semibold mb-0">
                                    Surat Permohonan Peminjaman (PDF, maks. 2 MB)
                                    <span id="suratRequiredBadge" class="text-danger {{ ($selectedJenis === 'acara' && ! $hasExistingSurat) ? '' : 'd-none' }}">*</span>
                                </label>
                                @if ($hasExistingSurat)
                                    <a href="{{ route('bookings.surat', $booking) }}" target="_blank" rel="noopener"
                                       class="btn btn-outline-ruangti btn-sm px-3">
                                        <i class="bi bi-file-earmark-pdf me-1"></i>Unduh Surat Saat Ini
                                    </a>
                                @endif
                            </div>

                            @if ($hasExistingSurat)
                                <div class="small text-muted mb-2">
                                    <i class="bi bi-paperclip me-1 text-ruangti"></i>
                                    Berkas surat lama sudah tersimpan. Unggah file baru hanya jika ingin mengganti berkas lama (opsional).
                                </div>
                            @endif

                            <input type="file" id="surat" name="surat"
                                   accept="application/pdf,.pdf"
                                   class="form-control @error('surat') is-invalid @enderror"
                                   {{ ($selectedJenis === 'acara' && ! $hasExistingSurat) ? 'required' : '' }}>
                            <div class="form-text small" id="suratHelpText">
                                {{ $hasExistingSurat
                                    ? 'Kosongkan jika tidak ingin mengganti surat PDF yang sudah diunggah.'
                                    : ($selectedJenis === 'acara'
                                        ? 'Wajib mengunggah surat permohonan (.pdf, maksimal 2 MB) untuk jenis kegiatan Acara.'
                                        : 'Opsional untuk Kelas / Perkuliahan, wajib (.pdf, maksimal 2 MB) jika memilih Acara.') }}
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
                                <i class="bi bi-check-lg me-1"></i>Simpan Perubahan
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
    const hasExistingSurat = {{ $hasExistingSurat ? 'true' : 'false' }};
    const jenisInputs = document.querySelectorAll('input[name="jenis"]');
    const suratInput = document.getElementById('surat');
    const suratRequiredBadge = document.getElementById('suratRequiredBadge');
    const suratHelpText = document.getElementById('suratHelpText');

    function syncSuratRequirement() {
        const selected = document.querySelector('input[name="jenis"]:checked');
        const isAcara = selected && selected.value === 'acara';
        const isRequired = isAcara && !hasExistingSurat;

        suratInput.required = isRequired;
        suratRequiredBadge.classList.toggle('d-none', !isRequired);

        if (hasExistingSurat) {
            suratHelpText.textContent = 'Kosongkan jika tidak ingin mengganti surat PDF yang sudah diunggah.';
        } else {
            suratHelpText.textContent = isAcara
                ? 'Wajib mengunggah surat permohonan (.pdf, maksimal 2 MB) untuk jenis kegiatan Acara.'
                : 'Opsional untuk Kelas / Perkuliahan, wajib (.pdf, maksimal 2 MB) jika memilih Acara.';
        }
    }

    jenisInputs.forEach(function (input) {
        input.addEventListener('change', syncSuratRequirement);
    });
    syncSuratRequirement();
});
</script>
@endpush
