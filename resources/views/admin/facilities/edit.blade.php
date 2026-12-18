@extends('layouts.admin')

@section('title', 'Ubah Ruangan')
@section('page_title', 'Ubah Ruangan')
@section('nav_kelola_ruangan', 'active')
@section('custom_alert', '1')

@php
    $indexRoute = \Illuminate\Support\Facades\Route::has('admin.facilities.index')
        ? route('admin.facilities.index')
        : url('/preview-admin/facilities');

    $updateRoute = \Illuminate\Support\Facades\Route::has('admin.facilities.update') && isset($facility->id)
        ? route('admin.facilities.update', $facility->id)
        : '#';
@endphp

@section('content')
    @include('components.alert')

    <div class="row justify-content-center">
        <div class="col-12 col-lg-8">
            <div class="card ruangti-card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <div>
                        <h2 class="h5 fw-bold mb-0 text-ruangti">Formulir Ubah Ruangan</h2>
                        <small class="text-muted">Perbarui informasi ruangan {{ $facility->nama ?? '' }}</small>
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
                            <label for="nama" class="form-label fw-medium">
                                Nama Ruangan <span class="text-danger">*</span>
                            </label>
                            <input type="text" id="nama" name="nama"
                                   value="{{ old('nama', $facility->nama ?? '') }}"
                                   class="form-control @error('nama') is-invalid @enderror"
                                   placeholder="Contoh: Lab Pemrograman 1" required>
                            @error('nama')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row g-3 mb-3">
                            <div class="col-12 col-md-7">
                                <label for="lokasi" class="form-label fw-medium">
                                    Lokasi <span class="text-danger">*</span>
                                </label>
                                <input type="text" id="lokasi" name="lokasi"
                                       value="{{ old('lokasi', $facility->lokasi ?? '') }}"
                                       class="form-control @error('lokasi') is-invalid @enderror"
                                       placeholder="Contoh: Gedung Kuliah 2, Lantai 2" required>
                                @error('lokasi')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12 col-md-5">
                                <label for="kapasitas" class="form-label fw-medium">
                                    Kapasitas (Orang) <span class="text-danger">*</span>
                                </label>
                                <input type="number" id="kapasitas" name="kapasitas" min="1"
                                       value="{{ old('kapasitas', $facility->kapasitas ?? '') }}"
                                       class="form-control @error('kapasitas') is-invalid @enderror"
                                       placeholder="Contoh: 40" required>
                                @error('kapasitas')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="deskripsi" class="form-label fw-medium">
                                Deskripsi <span class="text-muted small fw-normal">(Opsional)</span>
                            </label>
                            <textarea id="deskripsi" name="deskripsi" rows="3"
                                      class="form-control @error('deskripsi') is-invalid @enderror"
                                      placeholder="Ringkasan fasilitas ruangan...">{{ old('deskripsi', $facility->deskripsi ?? '') }}</textarea>
                            @error('deskripsi')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="status" class="form-label fw-medium">
                                Status Ruangan <span class="text-danger">*</span>
                            </label>
                            <select id="status" name="status"
                                    class="form-select @error('status') is-invalid @enderror" required>
                                <option value="aktif" @selected(old('status', $facility->status ?? 'aktif') === 'aktif')>Aktif (Tersedia untuk dipinjam)</option>
                                <option value="nonaktif" @selected(old('status', $facility->status ?? 'aktif') === 'nonaktif')>Nonaktif (Sementara tidak dapat dipinjam)</option>
                            </select>
                            @error('status')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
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
