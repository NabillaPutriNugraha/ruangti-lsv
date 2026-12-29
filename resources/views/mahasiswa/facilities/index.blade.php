@extends('layouts.mahasiswa')

@section('title', 'Daftar Ruangan')
@section('nav_ruangan', 'active')

@section('content')
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <h1 class="h4 fw-bold mb-1">Daftar Ruangan</h1>
            <p class="text-muted small mb-0">
                Eksplorasi ruangan {{ auth()->user()?->prodi?->nama ?? 'Program Studi Teknologi Informasi' }}, {{ auth()->user()?->prodi?->fakultas ?? 'Fakultas Teknik ULM' }}.
            </p>
        </div>
    </div>

    {{-- Search & Filter --}}
    <form method="GET" action="{{ url()->current() }}" class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-body p-3">
            <div class="row g-2 align-items-center">
                <div class="col-12 col-md-6">
                    <input
                        type="text"
                        name="search"
                        value="{{ request('search') }}"
                        class="form-control rounded-pill px-3"
                        placeholder="Cari nama atau lokasi ruangan..."
                    >
                </div>
                <div class="col-8 col-md-4">
                    <select name="status" class="form-select rounded-pill px-3">
                        <option value="">Semua Status</option>
                        <option value="aktif" {{ request('status') === 'aktif' ? 'selected' : '' }}>Aktif</option>
                        <option value="nonaktif" {{ request('status') === 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                    </select>
                </div>
                <div class="col-4 col-md-2 d-grid">
                    <button type="submit" class="btn btn-outline-secondary rounded-pill">
                        Filter
                    </button>
                </div>
            </div>
        </div>
    </form>

    @if(isset($facilities) && $facilities->count())
        <div class="row g-3">
            @foreach($facilities as $facility)
                <div class="col-12 col-md-6 col-lg-4">
                    <div class="card ruangti-card h-100">
                        <div class="card-body d-flex flex-column">
                            <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                                <h2 class="h5 fw-bold mb-0">{{ $facility->nama }}</h2>
                                @if($facility->status === 'aktif')
                                    <span class="badge bg-success-subtle text-success border border-success-subtle">Aktif</span>
                                @else
                                    <span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle">Nonaktif</span>
                                @endif
                            </div>

                            <ul class="list-unstyled small text-muted mb-3">
                                <li class="mb-1">
                                    <i class="bi bi-geo-alt me-1 text-ruangti"></i>{{ $facility->lokasi }}
                                </li>
                                <li>
                                    <i class="bi bi-people me-1 text-ruangti"></i>Kapasitas: {{ $facility->kapasitas }} orang
                                </li>
                            </ul>

                            @if($facility->deskripsi)
                                <p class="small text-secondary mb-3">
                                    {{ \Illuminate\Support\Str::limit($facility->deskripsi, 100) }}
                                </p>
                            @endif

                            <div class="mt-auto pt-2 border-top">
                                <a href="{{ url('/mahasiswa/facilities/' . $facility->id) }}" class="btn btn-outline-ruangti btn-sm w-100">
                                    <i class="bi bi-info-circle me-1"></i>Lihat Detail
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="card ruangti-card">
            <div class="card-body text-center py-5">
                <i class="bi bi-door-closed text-muted" style="font-size: 2.5rem;"></i>
                <p class="fw-semibold mt-3 mb-1">Belum ada data ruangan</p>
                <p class="text-muted small mb-0">
                    Data ruangan akan ditampilkan di sini setelah ditambahkan oleh Admin Program Studi.
                </p>
            </div>
        </div>
    @endif
@endsection