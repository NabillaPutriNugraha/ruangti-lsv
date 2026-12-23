@extends('layouts.mahasiswa')

@section('title', 'Pengajuan Saya')
@section('nav_pengajuan', 'active')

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
    $statusLabels = [
        'diajukan' => ['label' => 'Diajukan', 'class' => 'badge-status-diajukan', 'icon' => 'bi-hourglass-split'],
        'disetujui' => ['label' => 'Disetujui', 'class' => 'badge-status-disetujui', 'icon' => 'bi-check-circle-fill'],
        'ditolak' => ['label' => 'Ditolak', 'class' => 'badge-status-ditolak', 'icon' => 'bi-x-circle-fill'],
        'dibatalkan' => ['label' => 'Dibatalkan', 'class' => 'badge-status-dibatalkan', 'icon' => 'bi-slash-circle'],
        'selesai' => ['label' => 'Selesai', 'class' => 'badge-status-selesai', 'icon' => 'bi-flag-fill'],
    ];
@endphp

@section('content')
    {{-- Banner Header Lembut --}}
    <div class="ruangti-soft-banner d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div class="d-flex align-items-center gap-3">
            <span class="ruangti-stat-icon" style="width: 44px; height: 44px;">
                <i class="bi bi-journal-text"></i>
            </span>
            <div>
                <h1 class="h5 fw-bold mb-1 ruangti-heading">Pengajuan Saya</h1>
                <p class="small mb-0">Pantau status verifikasi, ubah, atau batalkan pengajuan peminjaman ruangan Anda.</p>
            </div>
        </div>
        <a href="{{ route('mahasiswa.bookings.create') }}" class="btn btn-ruangti btn-sm px-4 py-2 align-self-start align-self-md-center">
            <i class="bi bi-plus-lg me-1"></i>Ajukan Baru
        </a>
    </div>

    <div class="card ruangti-card">
        <div class="card-body">
            @if ($bookings->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr class="small text-uppercase">
                                <th>Ruangan & Kegiatan</th>
                                <th>Jadwal Peminjaman</th>
                                <th>Jenis & Peserta</th>
                                <th>Status & Catatan</th>
                                <th class="text-end" style="min-width: 220px;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($bookings as $booking)
                                @php
                                    $statusKey = strtolower($booking->status ?? 'diajukan');
                                    $statusMeta = $statusLabels[$statusKey] ?? $statusLabels['diajukan'];
                                    $jenisKey = strtolower($booking->jenis ?? 'kelas');
                                    $mulai = $booking->waktu_mulai ? \Illuminate\Support\Carbon::parse($booking->waktu_mulai) : null;
                                    $selesai = $booking->waktu_selesai ? \Illuminate\Support\Carbon::parse($booking->waktu_selesai) : null;
                                @endphp
                                <tr>
                                    <td>
                                        <div class="fw-semibold">{{ $booking->facility->nama ?? '-' }}</div>
                                        <div class="small text-ruangti">{{ $booking->nama_kegiatan ?? '-' }}</div>
                                        @if (! empty($booking->facility->lokasi))
                                            <small class="text-muted">
                                                <i class="bi bi-geo-alt me-1"></i>{{ $booking->facility->lokasi }}
                                            </small>
                                        @endif
                                    </td>
                                    <td class="text-nowrap small">
                                        @if ($mulai && $selesai)
                                            <div class="fw-semibold">{{ $mulai->translatedFormat('d M Y') }}</div>
                                            <div class="text-muted">
                                                {{ $mulai->format('H:i') }} – {{ $selesai->format('H:i') }} WITA
                                            </div>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if ($jenisKey === 'acara')
                                            <span class="badge-pastel badge-jenis-acara">
                                                <i class="bi bi-stars"></i>Acara
                                            </span>
                                        @else
                                            <span class="badge-pastel badge-jenis-kelas">
                                                <i class="bi bi-book"></i>Kelas
                                            </span>
                                        @endif
                                        @if (! empty($booking->jumlah_peserta))
                                            <div class="small text-muted mt-1">
                                                <i class="bi bi-people me-1"></i>{{ $booking->jumlah_peserta }} orang
                                            </div>
                                        @endif
                                    </td>
                                    <td style="max-width: 260px;">
                                        <span class="badge-pastel {{ $statusMeta['class'] }}">
                                            <i class="bi {{ $statusMeta['icon'] }}"></i>{{ $statusMeta['label'] }}
                                        </span>
                                        @if ($statusKey === 'ditolak' && ! empty($booking->alasan_penolakan))
                                            <div class="small mt-2 p-2 rounded-3"
                                                 style="background-color: #FFF0F4; border: 1px solid #F9C3D3; color: #B4234E;">
                                                <strong>Alasan:</strong> {{ $booking->alasan_penolakan }}
                                            </div>
                                        @endif
                                    </td>
                                    <td class="text-end">
                                        <div class="d-inline-flex flex-wrap justify-content-end gap-1">
                                            @if (! empty($booking->surat_path))
                                                <a href="{{ route('bookings.surat', $booking) }}" target="_blank" rel="noopener"
                                                   class="btn btn-outline-secondary btn-sm">
                                                    <i class="bi bi-file-earmark-pdf me-1"></i>Surat PDF
                                                </a>
                                            @endif

                                            @if ($statusKey === 'diajukan')
                                                <a href="{{ route('mahasiswa.bookings.edit', $booking) }}"
                                                   class="btn btn-outline-ruangti btn-sm">
                                                    <i class="bi bi-pencil-square me-1"></i>Ubah
                                                </a>
                                            @endif

                                            @if (in_array($statusKey, ['diajukan', 'disetujui'], true))
                                                <form method="POST" action="{{ route('mahasiswa.bookings.cancel', $booking) }}"
                                                      class="d-inline"
                                                      onsubmit="return confirm('Batalkan pengajuan peminjaman ini?');">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button type="submit" class="btn btn-outline-warning btn-sm text-dark">
                                                        <i class="bi bi-slash-circle me-1"></i>Batalkan
                                                    </button>
                                                </form>
                                            @endif

                                            @if ($statusKey === 'diajukan')
                                                <form method="POST" action="{{ route('mahasiswa.bookings.destroy', $booking) }}"
                                                      class="d-inline"
                                                      onsubmit="return confirm('Hapus pengajuan ini secara permanen?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-outline-danger btn-sm">
                                                        <i class="bi bi-trash me-1"></i>Hapus
                                                    </button>
                                                </form>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                @if ($bookings instanceof \Illuminate\Pagination\AbstractPaginator && $bookings->hasPages())
                    <div class="mt-3">
                        {{ $bookings->withQueryString()->links() }}
                    </div>
                @endif
            @else
                <div class="text-center py-5 px-3">
                    <i class="bi bi-journal-x fs-1 d-block mb-2 text-ruangti"></i>
                    <p class="fw-semibold mb-1 text-ruangti">Belum ada pengajuan peminjaman.</p>
                    <p class="text-muted small mb-3">Silakan cek ketersediaan ruangan lalu kirim pengajuan baru Anda.</p>
                    <a href="{{ route('mahasiswa.bookings.create') }}" class="btn btn-ruangti btn-sm px-4">
                        <i class="bi bi-plus-lg me-1"></i>Ajukan Peminjaman
                    </a>
                </div>
            @endif
        </div>
    </div>
@endsection
