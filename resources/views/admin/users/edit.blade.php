@extends('layouts.admin')

@section('title', 'Ubah Pengguna')
@section('page_title', 'Ubah Pengguna')
@section('nav_kelola_pengguna', 'active')
@section('custom_alert', '1')

@php
    $indexRoute = \Illuminate\Support\Facades\Route::has('admin.users.index')
        ? route('admin.users.index')
        : url('/preview-admin/users');

    $updateRoute = \Illuminate\Support\Facades\Route::has('admin.users.update') && isset($user->id)
        ? route('admin.users.update', $user->id)
        : '#';
@endphp

@section('content')
    @include('components.alert')

    <div class="row justify-content-center">
        <div class="col-12 col-lg-8">
            <div class="card ruangti-card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <div>
                        <h2 class="h5 fw-bold mb-0 text-ruangti">Formulir Ubah Pengguna</h2>
                        <small class="text-muted">Perbarui data akun {{ $user->name ?? '' }}</small>
                    </div>
                    <a href="{{ $indexRoute }}" class="btn btn-outline-ruangti btn-sm">
                        <i class="bi bi-arrow-left me-1"></i>Kembali
                    </a>
                </div>

                <div class="card-body">
                    <form method="POST" action="{{ $updateRoute }}" novalidate>
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label for="name" class="form-label fw-medium">
                                Nama Lengkap <span class="text-danger">*</span>
                            </label>
                            <input type="text" id="name" name="name"
                                   value="{{ old('name', $user->name ?? '') }}"
                                   class="form-control @error('name') is-invalid @enderror" required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row g-3 mb-3">
                            <div class="col-12 col-md-6">
                                <label for="nim_nip" class="form-label fw-medium">
                                    NIM / NIP <span class="text-danger">*</span>
                                </label>
                                <input type="text" id="nim_nip" name="nim_nip"
                                       value="{{ old('nim_nip', $user->nim_nip ?? '') }}"
                                       class="form-control @error('nim_nip') is-invalid @enderror" required>
                                @error('nim_nip')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12 col-md-6">
                                <label for="role" class="form-label fw-medium">
                                    Peran <span class="text-danger">*</span>
                                </label>
                                <select id="role" name="role"
                                        class="form-select @error('role') is-invalid @enderror" required>
                                    <option value="mahasiswa" @selected(old('role', $user->role ?? 'mahasiswa') === 'mahasiswa')>Mahasiswa</option>
                                    <option value="admin_prodi" @selected(old('role', $user->role ?? 'mahasiswa') === 'admin_prodi')>Admin Prodi</option>
                                </select>
                                @error('role')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="email" class="form-label fw-medium">
                                Email <span class="text-danger">*</span>
                            </label>
                            <input type="email" id="email" name="email"
                                   value="{{ old('email', $user->email ?? '') }}"
                                   class="form-control @error('email') is-invalid @enderror" required>
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="p-3 rounded-3 mb-4" style="background-color: var(--ruangti-bg); border: 1px solid var(--ruangti-border);">
                            <div class="small text-muted mb-2">
                                <i class="bi bi-shield-lock me-1 text-ruangti"></i>
                                <strong>Ubah Kata Sandi:</strong> Kosongkan jika tidak ingin mengubah kata sandi.
                            </div>
                            <div class="row g-3">
                                <div class="col-12 col-md-6">
                                    <label for="password" class="form-label fw-medium">Kata Sandi Baru</label>
                                    <input type="password" id="password" name="password"
                                           class="form-control @error('password') is-invalid @enderror"
                                           placeholder="Kosongkan jika tidak diubah">
                                    @error('password')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-12 col-md-6">
                                    <label for="password_confirmation" class="form-label fw-medium">Konfirmasi Kata Sandi Baru</label>
                                    <input type="password" id="password_confirmation" name="password_confirmation"
                                           class="form-control @error('password_confirmation') is-invalid @enderror"
                                           placeholder="Ulangi kata sandi baru">
                                    @error('password_confirmation')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="d-flex justify-content-end gap-2 pt-2 border-top">
                            <a href="{{ $indexRoute }}" class="btn btn-outline-ruangti px-3">Batal</a>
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
