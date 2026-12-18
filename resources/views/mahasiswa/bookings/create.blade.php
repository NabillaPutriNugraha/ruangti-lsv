@extends('layouts.mahasiswa')

@section('title', 'Ajukan Peminjaman — RuangTI')

@section('content')
<div class="container py-4 mt-4 mt-lg-2">
    <div class="row justify-content-center">
        <div class="col-12 col-lg-8">
            <div class="mb-4">
                <h2 class="h4 fw-bold mb-1" style="color: #6b1d45;">Ajukan Peminjaman Ruangan</h2>
                <p class="text-muted small mb-0">Lengkapi formulir di bawah ini untuk mengajukan peminjaman ruangan Prodi TI.</p>
            </div>

            {{-- Alert Bentrok / Error Umum --}}
            @if(session('conflict') || session('error'))
                <div class="alert alert-danger border-0 shadow-sm rounded-4 mb-4" role="alert">
                    <div class="fw-semibold mb-1">Jadwal Bentrok / Pengajuan Gagal</div>
                    <div class="small">{{ session('conflict') ?? session('error') }}</div>
                </div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger border-0 shadow-sm rounded-4 mb-4" role="alert">
                    <div class="fw-semibold mb-1">Periksa kembali isian formulir:</div>
                    <ul class="mb-0 small ps-3">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4">
                    <form method="POST" action="{{ route('mahasiswa.bookings.store') }}" enctype="multipart/form-data">
                        @csrf

                        <div class="mb-3">
                            <label for="facility_id" class="form-label small fw-semibold">Ruangan <span class="text-danger">*</span></label>
                            <select
                                id="facility_id"
                                name="facility_id"
                                class="form-select rounded-3 @error('facility_id') is-invalid @enderror"
                                required
                            >
                                <option value="">-- Pilih Ruangan --</option>
                                @foreach($facilities ?? [] as $facility)
                                    <option value="{{ $facility->id }}" {{ old('facility_id') == $facility->id ? 'selected' : '' }}>
                                        {{ $facility->nama }} — {{ $facility->lokasi }} (Kapasitas: {{ $facility->kapasitas }} orang)
                                    </option>
                                @endforeach
                            </select>
                            @error('facility_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row g-3 mb-3">
                            <div class="col-12 col-md-4">
                                <label for="tanggal" class="form-label small fw-semibold">Tanggal <span class="text-danger">*</span></label>
                                <input
                                    type="date"
                                    id="tanggal"
                                    name="tanggal"
                                    value="{{ old('tanggal') }}"
                                    class="form-control rounded-3 @error('tanggal') is-invalid @enderror"
                                    required
                                >
                                @error('tanggal')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-6 col-md-4">
                                <label for="jam_mulai" class="form-label small fw-semibold">Jam Mulai <span class="text-danger">*</span></label>
                                <input
                                    type="time"
                                    id="jam_mulai"
                                    name="jam_mulai"
                                    value="{{ old('jam_mulai') }}"
                                    class="form-control rounded-3 @error('jam_mulai') is-invalid @enderror"
                                    required
                                >
                                @error('jam_mulai')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-6 col-md-4">
                                <label for="jam_selesai" class="form-label small fw-semibold">Jam Selesai <span class="text-danger">*</span></label>
                                <input
                                    type="time"
                                    id="jam_selesai"
                                    name="jam_selesai"
                                    value="{{ old('jam_selesai') }}"
                                    class="form-control rounded-3 @error('jam_selesai') is-invalid @enderror"
                                    required
                                >
                                @error('jam_selesai')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-semibold d-block">Jenis Kegiatan <span class="text-danger">*</span></label>
                            <div class="d-flex gap-3">
                                <div class="form-check">
                                    <input
                                        class="form-check-input @error('jenis_kegiatan') is-invalid @enderror"
                                        type="radio"
                                        name="jenis_kegiatan"
                                        id="jenis_kelas"
                                        value="kelas"
                                        {{ old('jenis_kegiatan', 'kelas') === 'kelas' ? 'checked' : '' }}
                                    >
                                    <label class="form-check-label small" for="jenis_kelas">Kelas / Perkuliahan</label>
                                </div>
                                <div class="form-check">
                                    <input
                                        class="form-check-input @error('jenis_kegiatan') is-invalid @enderror"
                                        type="radio"
                                        name="jenis_kegiatan"
                                        id="jenis_acara"
                                        value="acara"
                                        {{ old('jenis_kegiatan') === 'acara' ? 'checked' : '' }}
                                    >
                                    <label class="form-check-label small" for="jenis_acara">Acara / Kegiatan</label>
                                </div>
                            </div>
                            @error('jenis_kegiatan')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="keperluan" class="form-label small fw-semibold">Keperluan / Keterangan <span class="text-danger">*</span></label>
                            <textarea
                                id="keperluan"
                                name="keperluan"
                                rows="3"
                                class="form-control rounded-3 @error('keperluan') is-invalid @enderror"
                                placeholder="Tuliskan nama mata kuliah atau deskripsi singkat kegiatan..."
                                required
                            >{{ old('keperluan') }}</textarea>
                            @error('keperluan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="surat_pdf" class="form-label small fw-semibold">Surat Peminjaman (PDF, maks. 2 MB)</label>
                            <input
                                type="file"
                                id="surat_pdf"
                                name="surat_pdf"
                                accept="application/pdf,.pdf"
                                class="form-control rounded-3 @error('surat_pdf') is-invalid @enderror"
                            >
                            <div class="form-text">Format file wajib .pdf dengan ukuran maksimal 2 MB.</div>
                            @error('surat_pdf')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ route('mahasiswa.bookings.index') }}" class="btn btn-outline-secondary rounded-pill px-4">
                                Batal
                            </a>
                            <button type="submit" class="btn rounded-pill px-4 text-white fw-semibold" style="background-color: #8c2d5c;">
                                Kirim Pengajuan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection