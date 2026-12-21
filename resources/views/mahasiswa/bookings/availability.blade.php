@extends('layouts.mahasiswa')

@section('title', 'Cek Ketersediaan Ruangan')
@section('nav_availability', 'active')

@push('styles')
<style>
    .badge-status-diajukan { background-color: #FFF4DC; color: #9A6300; border: 1px solid #F7DFAA; }
    .badge-status-disetujui { background-color: #E2F7EE; color: #1A754E; border: 1px solid #BFEAD7; }
    .badge-status-ditolak { background-color: #FFE5EC; color: #B4234E; border: 1px solid #F9C3D3; }
    .badge-status-dibatalkan { background-color: #EFEBF5; color: #5F5470; border: 1px solid #DFD7EB; }
    .badge-status-selesai { background-color: #E6F2FF; color: #1F5B99; border: 1px solid #C5DFFB; }
    .badge-jenis-kelas { background-color: #FFF0F6; color: #8C3A60; border: 1px solid #F7D6E4; }
    .badge-jenis-acara { background-color: #F3E8FF; color: #6B2E9E; border: 1px solid #DFC6FA; }
</style>
@endpush

@php
    $selectedTanggal = request('tanggal', isset($tanggal) ? $tanggal->format('Y-m-d') : date('Y-m-d'));
    $createParams = array_filter([
        'facility_id' => request('facility_id'),
        'tanggal' => $selectedTanggal,
    ]);

    $statusLabels = [
        'diajukan' => ['label' => 'Diajukan', 'class' => 'badge-status-diajukan'],
        'disetujui' => ['label' => 'Disetujui', 'class' => 'badge-status-disetujui'],
        'ditolak' => ['label' => 'Ditolak', 'class' => 'badge-status-ditolak'],
        'dibatalkan' => ['label' => 'Dibatalkan', 'class' => 'badge-status-dibatalkan'],
        'selesai' => ['label' => 'Selesai', 'class' => 'badge-status-selesai'],
    ];
@endphp

@section('content')
    {{-- Banner Header Lembut --}}
    <div class="ruangti-soft-banner d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div class="d-flex align-items-center gap-3">
            <span class="ruangti-stat-icon" style="width: 44px; height: 44px;">
                <i class="bi bi-calendar-check"></i>
            </span>
            <div>
                <h1 class="h5 fw-bold mb-1 ruangti-heading">Cek Ketersediaan Ruangan</h1>
                <p class="small mb-0">Pilih ruangan dan tanggal untuk melihat jadwal peminjaman yang sudah disetujui.</p>
            </div>
        </div>
        <a href="{{ route('mahasiswa.bookings.create', $createParams) }}"
           class="btn btn-ruangti btn-sm px-4 py-2 align-self-start align-self-md-center">
            <i class="bi bi-plus-lg me-1"></i>Ajukan Peminjaman
        </a>
    </div>

    {{-- Form Filter Ruangan & Tanggal --}}
    <form method="GET" action="{{ route('mahasiswa.availability') }}" class="card ruangti-card mb-4">
        <div class="card-body">
            <div class="row g-3 align-items-end">
                <div class="col-12 col-md-5">
                    <label for="facility_id" class="form-label small fw-semibold">Pilih Ruangan</label>
                    <select id="facility_id" name="facility_id" class="form-select">
                        <option value="">-- Semua Ruangan --</option>
                        @foreach ($facilities ?? [] as $facility)
                            <option value="{{ $facility->id }}" @selected((string) request('facility_id') === (string) $facility->id)>
                                {{ $facility->nama }} ({{ $facility->lokasi }})
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-12 col-md-4">
                    <label for="tanggal" class="form-label small fw-semibold">Tanggal</label>
                    <input type="date" id="tanggal" name="tanggal"
                           value="{{ $selectedTanggal }}" class="form-control">
                </div>
                <div class="col-12 col-md-3 d-grid">
                    <button type="submit" class="btn btn-ruangti">
                        <i class="bi bi-search me-1"></i>Cek Jadwal
                    </button>
                </div>
            </div>
        </div>
    </form>

    {{-- Daftar Jadwal Terpakai --}}
    <div class="card ruangti-card">
        <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
            <div>
                <h2 class="h6 fw-bold mb-0 text-ruangti">
                    Jadwal Terpakai &mdash; {{ \Illuminate\Support\Carbon::parse($selectedTanggal)->translatedFormat('d F Y') }}
                </h2>
                <small class="text-muted">Menampilkan jadwal berstatus Disetujui pada tanggal terpilih</small>
            </div>
            <a href="{{ route('mahasiswa.bookings.create', $createParams) }}" class="btn btn-outline-ruangti btn-sm px-3">
                <i class="bi bi-calendar-plus me-1"></i>Ajukan pada Tanggal Ini
            </a>
        </div>

        <div class="card-body">
            @if (! empty($schedules) && count($schedules) > 0)
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr class="small text-uppercase">
                                <th>Ruangan</th>
                                <th>Waktu</th>
                                <th>Jenis</th>
                                <th>Kegiatan / Keperluan</th>
                                <th class="text-center">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($schedules as $item)
                                @php
                                    $statusKey = strtolower($item->status ?? 'diajukan');
                                    $statusMeta = $statusLabels[$statusKey] ?? $statusLabels['diajukan'];
                                    $jenisKey = strtolower($item->jenis_kegiatan ?? ($item->jenis ?? 'acara'));
                                @endphp
                                <tr>
                                    <td>
                                        <div class="fw-semibold">{{ $item->facility->nama ?? '-' }}</div>
                                        @if (! empty($item->facility->lokasi))
                                            <small class="text-muted">{{ $item->facility->lokasi }}</small>
                                        @endif
                                    </td>
                                    <td class="text-nowrap fw-medium small">
                                        {{ $item->jam_mulai }} – {{ $item->jam_selesai }} WITA
                                    </td>
                                    <td>
                                        @if ($jenisKey === 'acara')
                                            <span class="badge-pastel badge-jenis-acara">Acara</span>
                                        @else
                                            <span class="badge-pastel badge-jenis-kelas">Kelas</span>
                                        @endif
                                    </td>
                                    <td class="small">{{ $item->keperluan ?? ($item->nama_kegiatan ?? '-') }}</td>
                                    <td class="text-center">
                                        <span class="badge-pastel {{ $statusMeta['class'] }}">
                                            {{ $statusMeta['label'] }}
                                        </span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="text-center py-5 px-3">
                    <i class="bi bi-calendar2-check fs-1 d-block mb-2" style="color: #1A754E;"></i>
                    <p class="fw-semibold mb-1" style="color: #1A754E;">Tidak ada jadwal terpakai pada tanggal ini.</p>
                    <p class="text-muted small mb-0">Ruangan tersedia dan dapat diajukan untuk peminjaman.</p>
                </div>
            @endif
        </div>
    </div>
@endsection
