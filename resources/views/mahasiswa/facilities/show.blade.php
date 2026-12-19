@extends('layouts.mahasiswa')

@section('title', $facility->nama ?? 'Detail Ruangan')
@section('nav_ruangan', 'active')

@section('content')
    <div class="mb-3">
        <a href="{{ url('/mahasiswa/facilities') }}" class="text-decoration-none small text-muted">
            <i class="bi bi-arrow-left me-1"></i>Kembali ke Daftar Ruangan
        </a>
    </div>

    <div class="card ruangti-card">
        <div class="card-body p-4">
            <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-start gap-2 mb-4 pb-3 border-bottom">
                <div>
                    <h1 class="h4 fw-bold mb-1">{{ $facility->nama }}</h1>
                    <p class="text-muted small mb-0">
                        <i class="bi bi-geo-alt me-1 text-ruangti"></i>{{ $facility->lokasi }}
                    </p>
                </div>
                <div>
                    @if($facility->status === 'aktif')
                        <span class="badge bg-success-subtle text-success border border-success-subtle px-3 py-2">
                            <i class="bi bi-check-circle me-1"></i>Aktif
                        </span>
                    @else
                        <span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle px-3 py-2">
                            <i class="bi bi-slash-circle me-1"></i>Nonaktif
                        </span>
                    @endif
                </div>
            </div>

            <div class="row g-3 mb-4">
                <div class="col-12 col-sm-6 col-md-4">
                    <div class="p-3 bg-light rounded-3 h-100">
                        <span class="d-block small text-muted mb-1">Lokasi</span>
                        <span class="fw-semibold">{{ $facility->lokasi }}</span>
                    </div>
                </div>
                <div class="col-12 col-sm-6 col-md-4">
                    <div class="p-3 bg-light rounded-3 h-100">
                        <span class="d-block small text-muted mb-1">Kapasitas</span>
                        <span class="fw-semibold">{{ $facility->kapasitas }} Orang</span>
                    </div>
                </div>
                <div class="col-12 col-sm-6 col-md-4">
                    <div class="p-3 bg-light rounded-3 h-100">
                        <span class="d-block small text-muted mb-1">Status</span>
                        <span class="fw-semibold text-capitalize">{{ $facility->status }}</span>
                    </div>
                </div>
            </div>

            <div>
                <h2 class="h6 fw-bold mb-2">Deskripsi Ruangan</h2>
                <p class="text-secondary mb-0">
                    {{ $facility->deskripsi ?: 'Tidak ada deskripsi tambahan untuk ruangan ini.' }}
                </p>
            </div>
        </div>
    </div>
@endsection