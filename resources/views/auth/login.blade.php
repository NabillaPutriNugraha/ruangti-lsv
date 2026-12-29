@extends('layouts.guest')

@section('title', 'Masuk')

@section('content')
    <h2 class="h5 fw-bold text-center mb-1">Masuk ke RuangKampus</h2>
    <p class="text-muted text-center small mb-4">
        Silakan masuk menggunakan email dan kata sandi akun Anda.
    </p>

    <form method="POST" action="{{ url('/login') }}">
        @csrf

        <div class="mb-3">
            <label for="email" class="form-label small fw-semibold">Email</label>
            <div class="input-group">
                <span class="input-group-text bg-white">
                    <i class="bi bi-envelope text-muted"></i>
                </span>
                <input
                    type="email"
                    class="form-control @error('email') is-invalid @enderror"
                    id="email"
                    name="email"
                    value="{{ old('email') }}"
                    placeholder="nama@ulm.ac.id"
                    required
                    autofocus
                >
                @error('email')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <div class="mb-3">
            <label for="password" class="form-label small fw-semibold">Kata Sandi</label>
            <div class="input-group">
                <span class="input-group-text bg-white">
                    <i class="bi bi-lock text-muted"></i>
                </span>
                <input
                    type="password"
                    class="form-control @error('password') is-invalid @enderror"
                    id="password"
                    name="password"
                    placeholder="Masukkan kata sandi"
                    required
                >
                @error('password')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <div class="form-check mb-4">
            <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
            <label class="form-check-label small text-muted" for="remember">
                Ingat sesi saya
            </label>
        </div>

        <button type="submit" class="btn btn-ruangti w-100 py-2 fw-semibold">
            <i class="bi bi-box-arrow-in-right me-1"></i>Masuk
        </button>
    </form>

    <hr class="my-4">

    <p class="text-center small text-muted mb-2">
        Belum memiliki akun?
        <a href="{{ url('/register') }}" class="text-ruangti fw-semibold text-decoration-none">Daftar di sini</a>
    </p>
    <p class="text-center small text-muted mb-0">
        Admin program studi baru?
        <a href="{{ url('/register-prodi') }}" class="text-ruangti fw-semibold text-decoration-none">Daftarkan Prodi di sini</a>
    </p>
@endsection