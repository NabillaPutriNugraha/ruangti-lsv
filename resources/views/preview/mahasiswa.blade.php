@extends('layouts.mahasiswa')

@section('title', 'Preview Layout Mahasiswa')
@section('nav_ruangan', 'active')

@section('content')
    <div class="card ruangti-card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <div>
                <h2 class="h5 fw-bold mb-0 text-ruangti">Preview Layout Mahasiswa</h2>
                <small class="text-muted">Layanan Peminjaman Ruangan Prodi Teknologi Informasi, Fakultas Teknik ULM</small>
            </div>
            <span class="badge bg-ruangti-soft rounded-pill px-3 py-2">Mahasiswa</span>
        </div>
        <div class="card-body">
            <p class="mb-3">
                Ini adalah halaman contoh sementara untuk menguji tampilan master layout <strong>Mahasiswa</strong>
                (top navbar responsif, palet warna soft pink / burgundy, dan kartu putih bersih).
            </p>
            <a href="#" class="btn btn-ruangti btn-sm">
                <i class="bi bi-calendar-plus me-1"></i>Contoh Tombol Utama
            </a>
        </div>
    </div>
@endsection
