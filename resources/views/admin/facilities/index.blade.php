@extends('layouts.admin')

@section('title', 'Kelola Ruangan')
@section('page_title', 'Kelola Ruangan')
@section('nav_kelola_ruangan', 'active')
@section('custom_alert', '1')

@php
    $facilityList = $facilities instanceof \Illuminate\Pagination\AbstractPaginator
        ? collect($facilities->items())
        : collect($facilities ?? []);

    $totalRuangan = $facilityList->count();
    $ruanganAktif = $facilityList->where('status', 'aktif')->count();
    $totalKapasitas = $facilityList->sum('kapasitas');
    $ruanganNonaktif = $facilityList->where('status', 'nonaktif')->count();

    $indexRoute = \Illuminate\Support\Facades\Route::has('admin.facilities.index')
        ? route('admin.facilities.index')
        : url('/preview-admin/facilities');

    $createRoute = \Illuminate\Support\Facades\Route::has('admin.facilities.create')
        ? route('admin.facilities.create')
        : url('/preview-admin/facilities/create');
@endphp

@section('content')
    @include('components.alert')

    {{-- Banner Kebijakan Integritas Data --}}
    <div class="ruangti-soft-banner d-flex align-items-start gap-3 mb-4" role="note">
        <span class="ruangti-stat-icon" style="width: 40px; height: 40px; font-size: 1.1rem;">
            <i class="bi bi-info-circle-fill"></i>
        </span>
        <div class="small">
            <strong class="d-block fs-6 ruangti-heading mb-1">Kebijakan Integritas Data Ruangan</strong>
            <span>Ruangan yang telah memiliki riwayat peminjaman tidak dapat dihapus secara permanen, melainkan hanya dapat dinonaktifkan.</span>
        </div>
    </div>

    {{-- 4 Kartu Ringkasan Inventaris --}}
    <div class="row g-3 mb-4">
        <div class="col-6 col-xl-3">
            <div class="card ruangti-card h-100">
                <div class="card-body d-flex align-items-center justify-content-between gap-2">
                    <div>
                        <div class="text-muted small mb-1">Total Ruangan</div>
                        <div class="h4 fw-bold mb-0 text-ruangti">{{ $totalRuangan }}</div>
                    </div>
                    <span class="ruangti-stat-icon">
                        <i class="bi bi-door-open"></i>
                    </span>
                </div>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="card ruangti-card h-100">
                <div class="card-body d-flex align-items-center justify-content-between gap-2">
                    <div>
                        <div class="text-muted small mb-1">Ruangan Aktif</div>
                        <div class="h4 fw-bold mb-0" style="color: #1A754E;">{{ $ruanganAktif }}</div>
                    </div>
                    <span class="ruangti-stat-icon ruangti-stat-icon-mint">
                        <i class="bi bi-check-circle"></i>
                    </span>
                </div>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="card ruangti-card h-100">
                <div class="card-body d-flex align-items-center justify-content-between gap-2">
                    <div>
                        <div class="text-muted small mb-1">Total Daya Tampung</div>
                        <div class="h4 fw-bold mb-0">{{ $totalKapasitas }} <span class="fs-6 fw-normal text-muted">org</span></div>
                    </div>
                    <span class="ruangti-stat-icon">
                        <i class="bi bi-people"></i>
                    </span>
                </div>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="card ruangti-card h-100">
                <div class="card-body d-flex align-items-center justify-content-between gap-2">
                    <div>
                        <div class="text-muted small mb-1">Ruangan Nonaktif</div>
                        <div class="h4 fw-bold mb-0" style="color: #5F5470;">{{ $ruanganNonaktif }}</div>
                    </div>
                    <span class="ruangti-stat-icon ruangti-stat-icon-lavender">
                        <i class="bi bi-slash-circle"></i>
                    </span>
                </div>
            </div>
        </div>
    </div>

    {{-- Kartu Daftar Ruangan --}}
    <div class="card ruangti-card">
        <div class="card-header d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
            <div>
                <h2 class="h5 fw-bold mb-0 text-ruangti">Daftar Inventaris Ruangan</h2>
                <small class="text-muted">Kelola ruangan dan laboratorium {{ auth()->user()?->prodi?->nama ?? 'Program Studi Teknologi Informasi' }}, {{ auth()->user()?->prodi?->fakultas ?? 'Fakultas Teknik ULM' }}</small>
            </div>
            <a href="{{ $createRoute }}" class="btn btn-ruangti btn-sm px-3">
                <i class="bi bi-plus-lg me-1"></i>Tambah Ruangan
            </a>
        </div>

        <div class="card-body">
            {{-- Filter & Pencarian Ringan --}}
            <form method="GET" action="{{ $indexRoute }}" class="row g-2 mb-3">
                <div class="col-12 col-md-6 col-lg-5">
                    <div class="input-group input-group-sm">
                        <span class="input-group-text bg-white border-end-0 text-muted">
                            <i class="bi bi-search"></i>
                        </span>
                        <input type="text" name="search" value="{{ request('search') }}"
                               class="form-control border-start-0"
                               placeholder="Cari nama ruangan atau lokasi...">
                    </div>
                </div>
                <div class="col-8 col-md-4 col-lg-3">
                    <select name="status" class="form-select form-select-sm">
                        <option value="">Semua Status</option>
                        <option value="aktif" @selected(request('status') === 'aktif')>Aktif</option>
                        <option value="nonaktif" @selected(request('status') === 'nonaktif')>Nonaktif</option>
                    </select>
                </div>
                <div class="col-4 col-md-2 col-lg-auto d-flex gap-2">
                    <button type="submit" class="btn btn-outline-ruangti btn-sm px-3">Filter</button>
                    @if (request()->filled('search') || request()->filled('status'))
                        <a href="{{ $indexRoute }}" class="btn btn-light btn-sm border">Reset</a>
                    @endif
                </div>
            </form>

            {{-- Tabel Inventaris --}}
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr class="small text-uppercase">
                            <th style="width: 48px;">#</th>
                            <th>Nama Ruangan</th>
                            <th>Lokasi</th>
                            <th>Kapasitas</th>
                            <th>Deskripsi</th>
                            <th>Status</th>
                            <th class="text-end" style="min-width: 210px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($facilityList as $index => $facility)
                            @php
                                $bookingsCount = $facility->bookings_count ?? 0;
                                $editUrl = \Illuminate\Support\Facades\Route::has('admin.facilities.edit')
                                    ? route('admin.facilities.edit', $facility->id)
                                    : url('/preview-admin/facilities/edit');
                                $destroyUrl = \Illuminate\Support\Facades\Route::has('admin.facilities.destroy')
                                    ? route('admin.facilities.destroy', $facility->id)
                                    : '#';
                                $toggleStatusUrl = \Illuminate\Support\Facades\Route::has('admin.facilities.toggle-status')
                                    ? route('admin.facilities.toggle-status', $facility->id)
                                    : (\Illuminate\Support\Facades\Route::has('admin.facilities.update')
                                        ? route('admin.facilities.update', $facility->id)
                                        : '#');
                            @endphp
                            <tr>
                                <td class="text-muted small">{{ $index + 1 }}</td>
                                <td>
                                    <div class="fw-semibold">{{ $facility->nama }}</div>
                                    @if ($bookingsCount > 0)
                                        <small class="text-muted">
                                            <i class="bi bi-clock-history me-1"></i>{{ $bookingsCount }} riwayat peminjaman
                                        </small>
                                    @endif
                                </td>
                                <td>{{ $facility->lokasi }}</td>
                                <td>
                                    <span class="fw-medium">{{ $facility->kapasitas }}</span>
                                    <span class="text-muted small">orang</span>
                                </td>
                                <td class="text-muted small" style="max-width: 260px;">
                                    {{ \Illuminate\Support\Str::limit($facility->deskripsi ?? '-', 70) }}
                                </td>
                                <td>
                                    @if (($facility->status ?? 'aktif') === 'aktif')
                                        <span class="badge-pastel badge-pastel-aktif">
                                            <i class="bi bi-circle-fill" style="font-size: 0.45rem;"></i>Aktif
                                        </span>
                                    @else
                                        <span class="badge-pastel badge-pastel-nonaktif">
                                            <i class="bi bi-circle-fill" style="font-size: 0.45rem;"></i>Nonaktif
                                        </span>
                                    @endif
                                </td>
                                <td class="text-end">
                                    <div class="d-inline-flex flex-wrap justify-content-end gap-1">
                                        <a href="{{ $editUrl }}" class="btn btn-outline-ruangti btn-sm">
                                            <i class="bi bi-pencil-square me-1"></i>Ubah
                                        </a>

                                        @if ($bookingsCount == 0)
                                            <form method="POST" action="{{ $destroyUrl }}" class="d-inline"
                                                  onsubmit="return confirm('Yakin ingin menghapus ruangan {{ addslashes($facility->nama) }} secara permanen?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-outline-danger btn-sm">
                                                    <i class="bi bi-trash me-1"></i>Hapus
                                                </button>
                                            </form>
                                        @elseif (($facility->status ?? 'aktif') === 'aktif')
                                            <form method="POST" action="{{ $toggleStatusUrl }}" class="d-inline"
                                                  onsubmit="return confirm('Nonaktifkan ruangan {{ addslashes($facility->nama) }}? Ruangan tidak akan dapat dipinjam sementara waktu.');">
                                                @csrf
                                                @method('PATCH')
                                                <input type="hidden" name="status" value="nonaktif">
                                                <button type="submit" class="btn btn-outline-warning btn-sm text-dark">
                                                    <i class="bi bi-pause-circle me-1"></i>Nonaktifkan
                                                </button>
                                            </form>
                                        @else
                                            <form method="POST" action="{{ $toggleStatusUrl }}" class="d-inline"
                                                  onsubmit="return confirm('Aktifkan kembali ruangan {{ addslashes($facility->nama) }}?');">
                                                @csrf
                                                @method('PATCH')
                                                <input type="hidden" name="status" value="aktif">
                                                <button type="submit" class="btn btn-outline-success btn-sm">
                                                    <i class="bi bi-play-circle me-1"></i>Aktifkan Kembali
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-4 text-muted">
                                    <i class="bi bi-inbox fs-3 d-block mb-2"></i>
                                    Belum ada data ruangan yang sesuai.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($facilities instanceof \Illuminate\Pagination\AbstractPaginator && $facilities->hasPages())
                <div class="mt-3">
                    {{ $facilities->withQueryString()->links() }}
                </div>
            @endif
        </div>
    </div>
@endsection
