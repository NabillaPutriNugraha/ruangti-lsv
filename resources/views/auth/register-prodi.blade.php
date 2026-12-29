@extends('layouts.guest')

@section('title', 'Daftarkan Prodi Baru — RuangKampus')

@push('styles')
<style>
    .ruangti-guest-card {
        max-width: 560px;
    }

    .ruangti-section-box {
        background-color: #FFF9FB;
        border: 1px solid #F7D6E4;
        border-radius: 16px;
        padding: 1.15rem 1.2rem;
    }
</style>
@endpush

@section('content')
    <div class="text-center mb-4">
        <span class="badge-pastel badge-pastel-admin mb-2">
            <i class="bi bi-stars"></i>Onboarding Program Studi &bull; RuangKampus
        </span>
        <h2 class="h5 fw-bold mb-1">Daftarkan Program Studi Baru</h2>
        <p class="text-muted small mb-0">
            Daftarkan Program Studi Anda secara mandiri sekaligus buat akun Admin Prodi pengelola ruangan.
        </p>
    </div>

    <form method="POST" action="{{ url('/register-prodi') }}" novalidate>
        @csrf

        {{-- Bagian 1: Data Program Studi --}}
        <div class="ruangti-section-box mb-3">
            <div class="d-flex align-items-center gap-2 mb-3">
                <span class="ruangti-stat-icon" style="width: 32px; height: 32px; font-size: 0.9rem; border-radius: 10px;">
                    <i class="bi bi-mortarboard-fill"></i>
                </span>
                <div>
                    <h3 class="h6 fw-bold mb-0">1. Data Program Studi</h3>
                    <small class="text-muted">Identitas program studi yang akan bergabung di RuangKampus</small>
                </div>
            </div>

            <div class="mb-3">
                <label for="nama_prodi" class="form-label small fw-semibold">
                    Nama Program Studi <span class="text-danger">*</span>
                </label>
                <input
                    type="text"
                    class="form-control @error('nama_prodi') is-invalid @enderror"
                    id="nama_prodi"
                    name="nama_prodi"
                    value="{{ old('nama_prodi') }}"
                    placeholder="Contoh: Teknik Sipil"
                    required
                    autofocus
                >
                @error('nama_prodi')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="row g-3">
                <div class="col-12 col-sm-8">
                    <label for="fakultas" class="form-label small fw-semibold">
                        Fakultas <span class="text-danger">*</span>
                    </label>
                    <input
                        type="text"
                        class="form-control @error('fakultas') is-invalid @enderror"
                        id="fakultas"
                        name="fakultas"
                        value="{{ old('fakultas') }}"
                        placeholder="Contoh: Fakultas Teknik"
                        required
                    >
                    @error('fakultas')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-12 col-sm-4">
                    <label for="kode_prodi" class="form-label small fw-semibold">
                        Kode Prodi <span class="text-danger">*</span>
                    </label>
                    <input
                        type="text"
                        class="form-control text-uppercase @error('kode_prodi') is-invalid @enderror"
                        id="kode_prodi"
                        name="kode_prodi"
                        value="{{ old('kode_prodi') }}"
                        placeholder="Contoh: TS / TI"
                        maxlength="20"
                        required
                    >
                    @error('kode_prodi')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
        </div>

        {{-- Bagian 2: Data Akun Admin Prodi --}}
        <div class="ruangti-section-box mb-4">
            <div class="d-flex align-items-center gap-2 mb-3">
                <span class="ruangti-stat-icon" style="width: 32px; height: 32px; font-size: 0.9rem; border-radius: 10px;">
                    <i class="bi bi-shield-check"></i>
                </span>
                <div>
                    <h3 class="h6 fw-bold mb-0">2. Data Akun Admin Prodi</h3>
                    <small class="text-muted">Akun utama untuk mengelola ruangan, pengguna, dan verifikasi peminjaman</small>
                </div>
            </div>

            <div class="mb-3">
                <label for="name" class="form-label small fw-semibold">
                    Nama Lengkap Admin <span class="text-danger">*</span>
                </label>
                <input
                    type="text"
                    class="form-control @error('name') is-invalid @enderror"
                    id="name"
                    name="name"
                    value="{{ old('name') }}"
                    placeholder="Masukkan nama lengkap admin prodi"
                    required
                >
                @error('name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="row g-3 mb-3">
                <div class="col-12 col-sm-6">
                    <label for="nim_nip" class="form-label small fw-semibold">
                        NIP / ID Admin <span class="text-danger">*</span>
                    </label>
                    <input
                        type="text"
                        inputmode="numeric"
                        pattern="[0-9]+"
                        class="form-control @error('nim_nip') is-invalid @enderror"
                        id="nim_nip"
                        name="nim_nip"
                        value="{{ old('nim_nip') }}"
                        placeholder="Hanya angka, contoh: 19880512..."
                        required
                    >
                    @error('nim_nip')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-12 col-sm-6">
                    <label for="email" class="form-label small fw-semibold">
                        Email Admin <span class="text-danger">*</span>
                    </label>
                    <input
                        type="email"
                        class="form-control @error('email') is-invalid @enderror"
                        id="email"
                        name="email"
                        value="{{ old('email') }}"
                        placeholder="admin.prodi@ulm.ac.id"
                        required
                    >
                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="row g-3">
                <div class="col-12 col-sm-6">
                    <label for="password" class="form-label small fw-semibold">
                        Kata Sandi <span class="text-danger">*</span>
                    </label>
                    <input
                        type="password"
                        class="form-control @error('password') is-invalid @enderror"
                        id="password"
                        name="password"
                        placeholder="Minimal 8 karakter"
                        required
                    >
                    @error('password')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-12 col-sm-6">
                    <label for="password_confirmation" class="form-label small fw-semibold">
                        Konfirmasi Kata Sandi <span class="text-danger">*</span>
                    </label>
                    <input
                        type="password"
                        class="form-control @error('password_confirmation') is-invalid @enderror"
                        id="password_confirmation"
                        name="password_confirmation"
                        placeholder="Ulangi kata sandi"
                        required
                    >
                    @error('password_confirmation')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
        </div>

        <button type="submit" class="btn btn-ruangti w-100 py-2 fw-semibold">
            <i class="bi bi-building-add me-1"></i>Daftarkan Prodi &amp; Buat Akun Admin
        </button>
    </form>

    <hr class="my-4">

    <p class="text-center small text-muted mb-1">
        Sudah memiliki akun?
        <a href="{{ url('/login') }}" class="text-ruangti fw-semibold text-decoration-none">Masuk di sini</a>
    </p>
    <p class="text-center small text-muted mb-0">
        Mahasiswa yang ingin mendaftar?
        <a href="{{ url('/register') }}" class="text-ruangti fw-semibold text-decoration-none">Registrasi Mahasiswa</a>
    </p>
@endsection
