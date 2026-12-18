@extends('layouts.admin')

@section('title', 'Preview Layout Admin Prodi')
@section('page_title', 'Antrean Verifikasi')
@section('nav_verifikasi', 'active')

@section('content')
    <div class="card ruangti-card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <div>
                <h2 class="h5 fw-bold mb-0 text-ruangti">Preview Layout Admin Prodi</h2>
                <small class="text-muted">Panel Administrasi Peminjaman Ruangan Prodi Teknologi Informasi, Fakultas Teknik ULM</small>
            </div>
            <span class="badge bg-ruangti-soft rounded-pill px-3 py-2">Admin Prodi</span>
        </div>
        <div class="card-body">
            <p class="mb-3">
                Ini adalah halaman contoh sementara untuk menguji tampilan master layout <strong>Admin Prodi</strong>
                (sidebar kiri responsif yang menjadi offcanvas pada layar HP, topbar, dan kartu putih bersih).
            </p>
            <a href="#" class="btn btn-ruangti btn-sm">
                <i class="bi bi-clipboard-check me-1"></i>Contoh Tombol Aksi
            </a>
        </div>
    </div>
@endsection
