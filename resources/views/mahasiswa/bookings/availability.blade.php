@extends('layouts.mahasiswa')

@section('title', 'Cek Ketersediaan Ruangan — RuangTI')

@section('content')
<div class="container py-4 mt-4 mt-lg-2">
    <div class="mb-4">
        <h2 class="h4 fw-bold mb-1" style="color: #6b1d45;">Cek Ketersediaan Ruangan</h2>
        <p class="text-muted small mb-0">Pilih ruangan dan tanggal untuk melihat jadwal yang sudah terpakai.</p>
    </div>

    {{-- Form Filter Ruangan & Tanggal --}}
    <form method="GET" action="{{ url()->current() }}" class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-body p-3 p-md-4">
            <div class="row g-3 align-items-end">
                <div class="col-12 col-md-5">
                    <label for="facility_id" class="form-label small fw-semibold">Pilih Ruangan</label>
                    <select id="facility_id" name="facility_id" class="form-select rounded-pill px-3">
                        <option value="">-- Semua Ruangan --</option>
                        @foreach($facilities ?? [] as $facility)
                            <option value="{{ $facility->id }}" {{ (string) request('facility_id') === (string) $facility->id ? 'selected' : '' }}>
                                {{ $facility->nama }} ({{ $facility->lokasi }})
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-12 col-md-4">
                    <label for="tanggal" class="form-label small fw-semibold">Tanggal</label>
                    <input
                        type="date"
                        id="tanggal"
                        name="tanggal"
                        value="{{ request('tanggal', date('Y-m-d')) }}"
                        class="form-control rounded-pill px-3"
                    >
                </div>
                <div class="col-12 col-md-3 d-grid">
                    <button type="submit" class="btn rounded-pill text-white fw-semibold" style="background-color: #8c2d5c;">
                        Cek Jadwal
                    </button>
                </div>
            </div>
        </div>
    </form>

    {{-- Daftar Jadwal Terpakai --}}
    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-header bg-white border-bottom py-3 px-4 rounded-top-4 d-flex justify-content-between align-items-center flex-wrap gap-2">
            <span class="fw-semibold" style="color: #6b1d45;">
                Jadwal Terpakai — {{ \Carbon\Carbon::parse(request('tanggal', date('Y-m-d')))->translatedFormat('d F Y') }}
            </span>
            <a href="{{ \Illuminate\Support\Facades\Route::has('mahasiswa.bookings.create') ? route('mahasiswa.bookings.create') : '#' }}" class="btn btn-sm btn-outline-secondary rounded-pill px-3">
                + Ajukan Peminjaman
            </a>
        </div>
        <div class="card-body p-0">
            @if(!empty($schedules) && count($schedules) > 0)
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="border-bottom small fw-semibold">
                            <tr>
                                <th class="ps-4" style="background-color: #ffffff !important; color: #6b1d45 !important;">Ruangan</th>
                                <th style="background-color: #ffffff !important; color: #6b1d45 !important;">Waktu</th>
                                <th style="background-color: #ffffff !important; color: #6b1d45 !important;">Jenis</th>
                                <th style="background-color: #ffffff !important; color: #6b1d45 !important;">Keperluan</th>
                                <th class="pe-4 text-center" style="background-color: #ffffff !important; color: #6b1d45 !important;">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($schedules as $item)
                                <tr>
                                    <td class="ps-4 fw-semibold">{{ $item->facility->nama ?? '-' }}</td>
                                    <td class="text-nowrap">{{ $item->jam_mulai }} – {{ $item->jam_selesai }}</td>
                                    <td>
                                        <span class="badge bg-light text-dark border rounded-pill px-2">
                                            {{ ucfirst($item->jenis_kegiatan ?? 'Acara') }}
                                        </span>
                                    </td>
                                    <td class="small">{{ $item->keperluan ?? '-' }}</td>
                                    <td class="pe-4 text-center">
                                        @php
                                            $status = strtolower($item->status ?? 'menunggu');
                                            $badgeClass = match($status) {
                                                'disetujui' => 'bg-success-subtle text-success border border-success-subtle',
                                                'ditolak'   => 'bg-danger-subtle text-danger border border-danger-subtle',
                                                default     => 'bg-warning-subtle text-warning-emphasis border border-warning-subtle',
                                            };
                                        @endphp
                                        <span class="badge rounded-pill px-3 py-1 {{ $badgeClass }}">
                                            {{ ucfirst($status) }}
                                        </span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="text-center py-5 px-3">
                    <p class="fw-semibold text-success mb-1">Tidak ada jadwal terpakai pada tanggal ini.</p>
                    <p class="text-muted small mb-0">Ruangan tersedia dan dapat diajukan untuk peminjaman.</p>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection