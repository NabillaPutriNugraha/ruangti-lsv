@extends('layouts.mahasiswa')

@section('title', 'Pengajuan Saya — RuangTI')

@section('content')
<div class="container py-4 mt-4 mt-lg-2">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
        <div>
            <h2 class="h4 fw-bold mb-1" style="color: #6b1d45;">Pengajuan Saya</h2>
            <p class="text-muted small mb-0">Pantau status pengajuan peminjaman ruangan Anda.</p>
        </div>
        <a href="{{ route('mahasiswa.bookings.create') }}" class="btn rounded-pill px-4 text-white fw-semibold" style="background-color: #8c2d5c;">
            + Ajukan Baru
        </a>
    </div>

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-0">
            @if(!empty($bookings) && count($bookings) > 0)
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light small text-muted">
                            <tr>
                                <th class="ps-4" style="background-color: #ffffff !important; color: #6b1d45 !important;">Ruangan</th>
                                <th style="background-color: #ffffff !important; color: #6b1d45 !important;">Tanggal & Jam</th>
                                <th style="background-color: #ffffff !important; color: #6b1d45 !important;">Jenis</th>
                                <th style="background-color: #ffffff !important; color: #6b1d45 !important;">Status & Catatan</th>
                                <th class="pe-4 text-end" style="background-color: #ffffff !important; color: #6b1d45 !important;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($bookings as $booking)
                                @php
                                    $status = strtolower($booking->status ?? 'menunggu');
                                    $badgeClass = match($status) {
                                        'disetujui'  => 'bg-success-subtle text-success border border-success-subtle',
                                        'ditolak'    => 'bg-danger-subtle text-danger border border-danger-subtle',
                                        'dibatalkan' => 'bg-secondary-subtle text-secondary border border-secondary-subtle',
                                        default      => 'bg-warning-subtle text-warning-emphasis border border-warning-subtle',
                                    };
                                @endphp
                                <tr>
                                    <td class="ps-4">
                                        <div class="fw-semibold">{{ $booking->facility->nama ?? '-' }}</div>
                                        <div class="text-muted small">{{ $booking->keperluan ?? '-' }}</div>
                                    </td>
                                    <td class="text-nowrap small">
                                        <div>{{ \Carbon\Carbon::parse($booking->tanggal)->translatedFormat('d M Y') }}</div>
                                        <div class="text-muted">{{ $booking->jam_mulai }} – {{ $booking->jam_selesai }}</div>
                                    </td>
                                    <td>
                                        <span class="badge bg-light text-dark border rounded-pill px-2">
                                            {{ ucfirst($booking->jenis_kegiatan ?? 'Acara') }}
                                        </span>
                                    </td>
                                    <td>
                                        <span class="badge rounded-pill px-3 py-1 {{ $badgeClass }}">
                                            {{ ucfirst($status) }}
                                        </span>
                                        @if($status === 'ditolak' && !empty($booking->alasan_penolakan))
                                            <div class="small text-danger mt-1">
                                                <strong>Alasan:</strong> {{ $booking->alasan_penolakan }}
                                            </div>
                                        @endif
                                    </td>
                                    <td class="pe-4 text-end text-nowrap">
                                        <div class="d-inline-flex gap-1">
                                            @if($status === 'menunggu')
                                                <a href="{{ route('mahasiswa.bookings.edit', $booking->id) }}" class="btn btn-sm btn-outline-primary rounded-pill px-3">
                                                    Ubah
                                                </a>
                                                <form method="POST" action="{{ route('mahasiswa.bookings.cancel', $booking->id) }}" onsubmit="return confirm('Batalkan pengajuan ini?')">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button type="submit" class="btn btn-sm btn-outline-warning rounded-pill px-3">
                                                        Batal
                                                    </button>
                                                </form>
                                            @endif

                                            @if(in_array($status, ['menunggu', 'ditolak', 'dibatalkan']))
                                                <form method="POST" action="{{ route('mahasiswa.bookings.destroy', $booking->id) }}" onsubmit="return confirm('Hapus riwayat pengajuan ini?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill px-3">
                                                        Hapus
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
            @else
                <div class="text-center py-5 px-3">
                    <p class="fw-semibold mb-1" style="color: #6b1d45;">Belum ada pengajuan peminjaman.</p>
                    <p class="text-muted small mb-3">Silakan ajukan peminjaman ruangan melalui tombol di atas.</p>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection