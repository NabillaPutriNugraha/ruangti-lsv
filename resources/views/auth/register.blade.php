@extends('layouts.guest')

@section('title', 'Registrasi Akun')

@section('content')
    <h2 class="h5 fw-bold text-center mb-1">Registrasi Mahasiswa</h2>
    <p class="text-muted text-center small mb-4">
        Buat akun untuk mengecek ketersediaan dan mengajukan peminjaman ruangan.
    </p>

    <form method="POST" action="{{ url('/register') }}">
        @csrf

        <div class="mb-3">
            <label for="prodi_id" class="form-label small fw-semibold">Program Studi</label>
            <select
                class="form-select @error('prodi_id') is-invalid @enderror"
                id="prodi_id"
                name="prodi_id"
                required
            >
                <option value="" disabled {{ old('prodi_id') ? '' : 'selected' }}>-- Pilih Program Studi --</option>
                @forelse (($prodis ?? []) as $prodi)
                    <option value="{{ $prodi->id }}" @selected((string) old('prodi_id') === (string) $prodi->id)>
                        {{ $prodi->nama }} — {{ $prodi->fakultas }}
                    </option>
                @empty
                    <option value="" disabled>Belum ada data program studi</option>
                @endforelse
            </select>
            @error('prodi_id')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="name" class="form-label small fw-semibold">Nama Lengkap</label>
            <input
                type="text"
                class="form-control @error('name') is-invalid @enderror"
                id="name"
                name="name"
                value="{{ old('name') }}"
                placeholder="Masukkan nama lengkap"
                required
                autofocus
            >
            @error('name')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="nim_nip" class="form-label small fw-semibold">NIM</label>
            <input
                type="text"
                class="form-control @error('nim_nip') is-invalid @enderror"
                id="nim_nip"
                name="nim_nip"
                value="{{ old('nim_nip') }}"
                placeholder="Contoh: 2410817220018"
                required
            >
            @error('nim_nip')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="email" class="form-label small fw-semibold">Email</label>
            <input
                type="email"
                class="form-control @error('email') is-invalid @enderror"
                id="email"
                name="email"
                value="{{ old('email') }}"
                placeholder="nama@mhs.ulm.ac.id"
                required
            >
            @error('email')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="password" class="form-label small fw-semibold">Kata Sandi</label>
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

        <div class="mb-4">
            <label for="password_confirmation" class="form-label small fw-semibold">Konfirmasi Kata Sandi</label>
            <input
                type="password"
                class="form-control"
                id="password_confirmation"
                name="password_confirmation"
                placeholder="Ulangi kata sandi"
                required
            >
        </div>

        <button type="submit" class="btn btn-ruangti w-100 py-2 fw-semibold">
            <i class="bi bi-person-plus me-1"></i>Daftar Akun
        </button>
    </form>

    <hr class="my-4">

    <p class="text-center small text-muted mb-2">
        Sudah memiliki akun?
        <a href="{{ url('/login') }}" class="text-ruangti fw-semibold text-decoration-none">Masuk di sini</a>
    </p>
    <p class="text-center small text-muted mb-0">
        Admin program studi baru?
        <a href="{{ url('/register-prodi') }}" class="text-ruangti fw-semibold text-decoration-none">Daftarkan Prodi di sini</a>
    </p>
@endsection