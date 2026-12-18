@extends('layouts.admin')

@section('title', 'Antrean Verifikasi Peminjaman')
@section('page_title', 'Antrean Verifikasi Peminjaman')
@section('nav_verifikasi', 'active')
@section('custom_alert', '1')

@push('styles')
<style>
    /* Badge pastel khusus 5 status peminjaman & jenis kegiatan */
    .badge-status-diajukan {
        background-color: #FFF4DC;
        color: #9A6300;
        border: 1px solid #F7DFAA;
    }

    .badge-status-disetujui {
        background-color: #E2F7EE;
        color: #1A754E;
        border: 1px solid #BFEAD7;
    }

    .badge-status-ditolak {
        background-color: #FFE5EC;
        color: #B4234E;
        border: 1px solid #F9C3D3;
    }

    .badge-status-dibatalkan {
        background-color: #EFEBF5;
        color: #5F5470;
        border: 1px solid #DFD7EB;
    }

    .badge-status-selesai {
        background-color: #E6F2FF;
        color: #1F5B99;
        border: 1px solid #C5DFFB;
    }

    .badge-jenis-kelas {
        background-color: #FFF0F6;
        color: #8C3A60;
        border: 1px solid #F7D6E4;
    }

    .badge-jenis-acara {
        background-color: #F3E8FF;
        color: #6B2E9E;
        border: 1px solid #DFC6FA;
    }

    /* Ringkasan mini pill di dalam banner */
    .ruangti-mini-stat {
        background: rgba(255, 255, 255, 0.84);
        border: 1px solid rgba(255, 182, 210, 0.55);
        border-radius: 16px;
        padding: 0.75rem 1rem;
        height: 100%;
        min-width: 0;
        box-shadow: inset 0 2px 3px rgba(255, 255, 255, 0.78), 0 6px 16px rgba(232, 93, 150, 0.08);
    }

    /* Chip alasan cepat di modal penolakan */
    .ruangti-reason-chip {
        border-radius: 999px;
        background-color: #FFF5F9;
        border: 1px solid #F7D6E4;
        color: #6B2145;
        font-size: 0.78rem;
        font-weight: 600;
        padding: 0.35rem 0.8rem;
        transition: all 0.2s ease;
    }

    .ruangti-reason-chip:hover {
        background-color: #FFE4EF;
        border-color: #FF8FB8;
        transform: translateY(-1px);
    }

    /* Modal pastel super membulat */
    .ruangti-modal .modal-content {
        border-radius: 22px;
        border: 1px solid rgba(255, 182, 210, 0.45);
        box-shadow: 0 20px 50px rgba(232, 93, 150, 0.16);
        overflow: hidden;
    }

    .ruangti-modal .modal-header {
        background: linear-gradient(135deg, #FFF5F9 0%, #FFE8F1 100%);
        border-bottom: 1px solid rgba(255, 182, 210, 0.45);
        padding: 1.15rem 1.4rem;
    }

    .ruangti-modal .modal-footer {
        border-top: 1px solid rgba(255, 182, 210, 0.35);
        padding: 1rem 1.4rem;
    }

    .ruangti-detail-box {
        background-color: #FFF9FB;
        border: 1px solid #F7D6E4;
        border-radius: 16px;
        padding: 1rem 1.15rem;
    }
</style>
@endpush

@php
    $bookingList = $bookings instanceof \Illuminate\Pagination\AbstractPaginator
        ? collect($bookings->items())
        : collect($bookings ?? []);

    $facilityOptions = collect($facilities ?? []);

    $countDiajukan = $counts['diajukan'] ?? $bookingList->where('status', 'diajukan')->count();
    $countDisetujui = $counts['disetujui'] ?? $bookingList->where('status', 'disetujui')->count();
    $countDitolak = $counts['ditolak'] ?? $bookingList->where('status', 'ditolak')->count();
    $countSelesai = $counts['selesai'] ?? $bookingList->where('status', 'selesai')->count();

    $indexRoute = \Illuminate\Support\Facades\Route::has('admin.bookings.index')
        ? route('admin.bookings.index')
        : url('/preview-admin/verifikasi');

    $statusLabels = [
        'diajukan' => ['label' => 'Diajukan', 'class' => 'badge-status-diajukan', 'icon' => 'bi-hourglass-split'],
        'disetujui' => ['label' => 'Disetujui', 'class' => 'badge-status-disetujui', 'icon' => 'bi-check-circle-fill'],
        'ditolak' => ['label' => 'Ditolak', 'class' => 'badge-status-ditolak', 'icon' => 'bi-x-circle-fill'],
        'dibatalkan' => ['label' => 'Dibatalkan', 'class' => 'badge-status-dibatalkan', 'icon' => 'bi-slash-circle'],
        'selesai' => ['label' => 'Selesai', 'class' => 'badge-status-selesai', 'icon' => 'bi-flag-fill'],
    ];
@endphp

@section('content')
    @include('components.alert')

    {{-- Banner Header Lembut + Ringkasan Angka Cepat --}}
    <div class="ruangti-soft-banner mb-4 p-3 p-md-4">
        <div class="d-flex align-items-center gap-3">
            <span class="ruangti-stat-icon" style="width: 48px; height: 48px; font-size: 1.35rem;">
                <i class="bi bi-clipboard-check"></i>
            </span>
            <div>
                <h2 class="h4 fw-bold mb-1 ruangti-heading">Antrean Verifikasi Peminjaman</h2>
                <p class="small mb-0">
                    Tinjau pengajuan peminjaman ruangan Program Studi Teknologi Informasi, Fakultas Teknik ULM.
                </p>
            </div>
        </div>

        <div class="row g-2 g-md-3 mt-3">
            <div class="col-6 col-sm-3">
                <div class="ruangti-mini-stat">
                    <div class="small text-muted text-truncate">Menunggu Verifikasi</div>
                    <div class="h4 fw-bold mb-0 mt-1" style="color: #9A6300;">{{ $countDiajukan }}</div>
                </div>
            </div>
            <div class="col-6 col-sm-3">
                <div class="ruangti-mini-stat">
                    <div class="small text-muted text-truncate">Disetujui</div>
                    <div class="h4 fw-bold mb-0 mt-1" style="color: #1A754E;">{{ $countDisetujui }}</div>
                </div>
            </div>
            <div class="col-6 col-sm-3">
                <div class="ruangti-mini-stat">
                    <div class="small text-muted text-truncate">Ditolak</div>
                    <div class="h4 fw-bold mb-0 mt-1" style="color: #B4234E;">{{ $countDitolak }}</div>
                </div>
            </div>
            <div class="col-6 col-sm-3">
                <div class="ruangti-mini-stat">
                    <div class="small text-muted text-truncate">Selesai</div>
                    <div class="h4 fw-bold mb-0 mt-1" style="color: #1F5B99;">{{ $countSelesai }}</div>
                </div>
            </div>
        </div>
    </div>

    {{-- Kartu Filter & Tabel Antrean Verifikasi --}}
    <div class="card ruangti-card">
        <div class="card-header d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2">
            <div>
                <h3 class="h5 fw-bold mb-0 text-ruangti">Daftar Pengajuan Peminjaman</h3>
                <small class="text-muted">Periksa jadwal ruangan dan kelengkapan surat acara sebelum menyetujui atau menolak pengajuan</small>
            </div>
        </div>

        <div class="card-body">
            {{-- Filter & Pencarian --}}
            <form method="GET" action="{{ $indexRoute }}" class="row g-2 mb-4">
                <div class="col-12 col-md-6 col-xl-4">
                    <div class="input-group input-group-sm">
                        <span class="input-group-text border-end-0">
                            <i class="bi bi-search"></i>
                        </span>
                        <input type="text" name="search" value="{{ request('search') }}"
                               class="form-control border-start-0"
                               placeholder="Cari nama pemohon, NIM/NIP, atau kegiatan...">
                    </div>
                </div>

                <div class="col-6 col-md-3 col-xl-2">
                    <select name="status" class="form-select form-select-sm">
                        <option value="">Semua Status</option>
                        <option value="diajukan" @selected(request('status') === 'diajukan')>Diajukan</option>
                        <option value="disetujui" @selected(request('status') === 'disetujui')>Disetujui</option>
                        <option value="ditolak" @selected(request('status') === 'ditolak')>Ditolak</option>
                        <option value="dibatalkan" @selected(request('status') === 'dibatalkan')>Dibatalkan</option>
                        <option value="selesai" @selected(request('status') === 'selesai')>Selesai</option>
                    </select>
                </div>

                <div class="col-6 col-md-3 col-xl-2">
                    <select name="facility_id" class="form-select form-select-sm">
                        <option value="">Semua Ruangan</option>
                        @foreach ($facilityOptions as $facilityOption)
                            <option value="{{ $facilityOption->id }}"
                                @selected((string) request('facility_id') === (string) $facilityOption->id)>
                                {{ $facilityOption->nama }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-7 col-md-4 col-xl-2">
                    <input type="date" name="tanggal" value="{{ request('tanggal') }}"
                           class="form-control form-control-sm" aria-label="Filter tanggal">
                </div>

                <div class="col-5 col-md-8 col-xl-2 d-flex gap-2 justify-content-end justify-content-xl-start">
                    <button type="submit" class="btn btn-ruangti btn-sm px-3">Filter</button>
                    @if (request()->filled('search') || request()->filled('status') || request()->filled('facility_id') || request()->filled('tanggal'))
                        <a href="{{ $indexRoute }}" class="btn btn-outline-ruangti btn-sm px-3">Reset</a>
                    @endif
                </div>
            </form>

            {{-- Tabel Antrean Verifikasi --}}
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr class="small text-uppercase">
                            <th style="width: 44px;">#</th>
                            <th>Pemohon</th>
                            <th>Ruangan</th>
                            <th>Waktu Peminjaman</th>
                            <th>Jenis</th>
                            <th>Status</th>
                            <th class="text-end" style="min-width: 245px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($bookingList as $index => $booking)
                            @php
                                $statusKey = $booking->status ?? 'diajukan';
                                $statusMeta = $statusLabels[$statusKey] ?? $statusLabels['diajukan'];
                                $jenisKey = $booking->jenis ?? 'kelas';

                                $pemohonNama = $booking->user->name ?? '-';
                                $pemohonNim = $booking->user->nim_nip ?? '-';
                                $ruanganNama = $booking->facility->nama ?? '-';
                                $ruanganLokasi = $booking->facility->lokasi ?? '-';

                                $mulaiCarbon = !empty($booking->waktu_mulai) ? \Illuminate\Support\Carbon::parse($booking->waktu_mulai) : null;
                                $selesaiCarbon = !empty($booking->waktu_selesai) ? \Illuminate\Support\Carbon::parse($booking->waktu_selesai) : null;
                                $tanggalTampil = $mulaiCarbon ? $mulaiCarbon->translatedFormat('d M Y') : '-';
                                $jamTampil = ($mulaiCarbon && $selesaiCarbon)
                                    ? $mulaiCarbon->format('H:i') . ' – ' . $selesaiCarbon->format('H:i') . ' WITA'
                                    : '-';
                                $jadwalLengkap = $tanggalTampil . ', ' . $jamTampil;

                                $hasSuratPdf = ($jenisKey === 'acara') && !empty($booking->surat_path);
                                $suratUrl = '#';
                                if ($hasSuratPdf) {
                                    if (\Illuminate\Support\Facades\Route::has('admin.bookings.surat')) {
                                        $suratUrl = route('admin.bookings.surat', $booking->id);
                                    } elseif (\Illuminate\Support\Str::startsWith($booking->surat_path, ['http://', 'https://', '/'])) {
                                        $suratUrl = $booking->surat_path;
                                    } else {
                                        $suratUrl = asset('storage/' . ltrim($booking->surat_path, '/'));
                                    }
                                }

                                $approveUrl = \Illuminate\Support\Facades\Route::has('admin.bookings.approve')
                                    ? route('admin.bookings.approve', $booking->id)
                                    : '#';
                                $rejectUrl = \Illuminate\Support\Facades\Route::has('admin.bookings.reject')
                                    ? route('admin.bookings.reject', $booking->id)
                                    : '#';
                                $completeUrl = \Illuminate\Support\Facades\Route::has('admin.bookings.complete')
                                    ? route('admin.bookings.complete', $booking->id)
                                    : '#';

                                $verifierName = $booking->verifier->name ?? ($booking->verified_by_name ?? '');
                                $verifiedAtTampil = !empty($booking->verified_at)
                                    ? \Illuminate\Support\Carbon::parse($booking->verified_at)->translatedFormat('d M Y, H:i') . ' WITA'
                                    : '';
                            @endphp
                            <tr>
                                <td class="text-muted small">{{ $index + 1 }}</td>
                                <td>
                                    <div class="fw-semibold">{{ $pemohonNama }}</div>
                                    <div class="font-monospace small text-muted">{{ $pemohonNim }}</div>
                                </td>
                                <td>
                                    <div class="fw-semibold">{{ $ruanganNama }}</div>
                                    <small class="text-muted">
                                        <i class="bi bi-geo-alt me-1"></i>{{ $ruanganLokasi }}
                                    </small>
                                </td>
                                <td>
                                    <div class="fw-semibold small">{{ $tanggalTampil }}</div>
                                    <div class="small text-muted">{{ $jamTampil }}</div>
                                    @if (!empty($booking->nama_kegiatan))
                                        <div class="small text-ruangti mt-1">
                                            {{ \Illuminate\Support\Str::limit($booking->nama_kegiatan, 42) }}
                                        </div>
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
                                </td>
                                <td>
                                    <span class="badge-pastel {{ $statusMeta['class'] }}">
                                        <i class="bi {{ $statusMeta['icon'] }}"></i>{{ $statusMeta['label'] }}
                                    </span>
                                </td>
                                <td class="text-end">
                                    <div class="d-inline-flex flex-wrap justify-content-end gap-1">
                                        {{-- Tombol Detail (selalu tersedia di semua status) --}}
                                        <button type="button"
                                                class="btn btn-outline-ruangti btn-sm btn-detail-booking"
                                                data-bs-toggle="modal"
                                                data-bs-target="#detailBookingModal"
                                                data-pemohon="{{ $pemohonNama }}"
                                                data-nim="{{ $pemohonNim }}"
                                                data-ruangan="{{ $ruanganNama }}"
                                                data-lokasi="{{ $ruanganLokasi }}"
                                                data-jenis="{{ $jenisKey === 'acara' ? 'Acara' : 'Kelas' }}"
                                                data-kegiatan="{{ $booking->nama_kegiatan ?? '-' }}"
                                                data-jadwal="{{ $jadwalLengkap }}"
                                                data-peserta="{{ ($booking->jumlah_peserta ?? 0) . ' orang' }}"
                                                data-status-label="{{ $statusMeta['label'] }}"
                                                data-status-class="{{ $statusMeta['class'] }}"
                                                data-verifier="{{ $verifierName }}"
                                                data-verified-at="{{ $verifiedAtTampil }}"
                                                data-alasan="{{ $booking->alasan_penolakan ?? '' }}"
                                                data-surat-url="{{ $hasSuratPdf ? $suratUrl : '' }}"
                                                data-focus-alasan="0">
                                            <i class="bi bi-eye me-1"></i>Detail
                                        </button>

                                        {{-- Tombol Surat PDF (status diajukan / disetujui jika jenis acara & ada surat_path) --}}
                                        @if (in_array($statusKey, ['diajukan', 'disetujui'], true) && $hasSuratPdf)
                                            <a href="{{ $suratUrl }}" target="_blank" rel="noopener"
                                               class="btn btn-outline-secondary btn-sm">
                                                <i class="bi bi-file-earmark-pdf me-1"></i>Surat PDF
                                            </a>
                                        @endif

                                        {{-- Aksi khusus status diajukan --}}
                                        @if ($statusKey === 'diajukan')
                                            <form method="POST" action="{{ $approveUrl }}" class="d-inline"
                                                  onsubmit="return confirm('Setujui peminjaman {{ addslashes($ruanganNama) }} oleh {{ addslashes($pemohonNama) }}?');">
                                                @csrf
                                                <button type="submit" class="btn btn-success btn-sm">
                                                    <i class="bi bi-check-lg me-1"></i>Setujui
                                                </button>
                                            </form>

                                            <button type="button"
                                                    class="btn btn-outline-danger btn-sm btn-reject-booking"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#rejectBookingModal"
                                                    data-action="{{ $rejectUrl }}"
                                                    data-pemohon="{{ $pemohonNama }}"
                                                    data-ruangan="{{ $ruanganNama }}"
                                                    data-jadwal="{{ $jadwalLengkap }}">
                                                <i class="bi bi-x-lg me-1"></i>Tolak
                                            </button>
                                        @endif

                                        {{-- Aksi khusus status disetujui --}}
                                        @if ($statusKey === 'disetujui')
                                            <form method="POST" action="{{ $completeUrl }}" class="d-inline"
                                                  onsubmit="return confirm('Tandai peminjaman {{ addslashes($ruanganNama) }} oleh {{ addslashes($pemohonNama) }} sebagai selesai?');">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="btn btn-ruangti btn-sm">
                                                    <i class="bi bi-flag me-1"></i>Tandai Selesai
                                                </button>
                                            </form>
                                        @endif

                                        {{-- Aksi khusus status ditolak --}}
                                        @if ($statusKey === 'ditolak')
                                            <button type="button"
                                                    class="btn btn-outline-danger btn-sm btn-detail-booking"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#detailBookingModal"
                                                    data-pemohon="{{ $pemohonNama }}"
                                                    data-nim="{{ $pemohonNim }}"
                                                    data-ruangan="{{ $ruanganNama }}"
                                                    data-lokasi="{{ $ruanganLokasi }}"
                                                    data-jenis="{{ $jenisKey === 'acara' ? 'Acara' : 'Kelas' }}"
                                                    data-kegiatan="{{ $booking->nama_kegiatan ?? '-' }}"
                                                    data-jadwal="{{ $jadwalLengkap }}"
                                                    data-peserta="{{ ($booking->jumlah_peserta ?? 0) . ' orang' }}"
                                                    data-status-label="{{ $statusMeta['label'] }}"
                                                    data-status-class="{{ $statusMeta['class'] }}"
                                                    data-verifier="{{ $verifierName }}"
                                                    data-verified-at="{{ $verifiedAtTampil }}"
                                                    data-alasan="{{ $booking->alasan_penolakan ?? 'Tidak ada catatan alasan.' }}"
                                                    data-surat-url="{{ $hasSuratPdf ? $suratUrl : '' }}"
                                                    data-focus-alasan="1">
                                                <i class="bi bi-chat-left-text me-1"></i>Lihat Alasan
                                            </button>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-5 text-muted">
                                    <i class="bi bi-clipboard-x fs-2 d-block mb-2 text-ruangti"></i>
                                    Belum ada data pengajuan peminjaman yang sesuai filter.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($bookings instanceof \Illuminate\Pagination\AbstractPaginator && $bookings->hasPages())
                <div class="mt-3">
                    {{ $bookings->withQueryString()->links() }}
                </div>
            @endif
        </div>
    </div>
@endsection

@push('modals')
    {{-- Modal Konfirmasi Penolakan --}}
    <div class="modal fade ruangti-modal" id="rejectBookingModal" tabindex="-1"
         aria-labelledby="rejectBookingModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <form id="rejectBookingForm" method="POST" action="#">
                    @csrf
                    <div class="modal-header">
                        <div class="d-flex align-items-center gap-2">
                            <span class="ruangti-stat-icon" style="width: 36px; height: 36px; font-size: 1rem;">
                                <i class="bi bi-x-circle"></i>
                            </span>
                            <h5 class="modal-title fw-bold mb-0" id="rejectBookingModalLabel">
                                Konfirmasi Penolakan Peminjaman
                            </h5>
                        </div>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                    </div>

                    <div class="modal-body p-4">
                        <div class="ruangti-detail-box mb-3 small">
                            <div class="fw-semibold text-ruangti mb-2">Ringkasan Pengajuan</div>
                            <div class="d-flex justify-content-between mb-1">
                                <span class="text-muted">Pemohon</span>
                                <span class="fw-semibold text-end" id="rejectPemohon">-</span>
                            </div>
                            <div class="d-flex justify-content-between mb-1">
                                <span class="text-muted">Ruangan</span>
                                <span class="fw-semibold text-end" id="rejectRuangan">-</span>
                            </div>
                            <div class="d-flex justify-content-between">
                                <span class="text-muted">Jadwal</span>
                                <span class="fw-semibold text-end" id="rejectJadwal">-</span>
                            </div>
                        </div>

                        <div class="mb-2">
                            <label class="form-label small fw-semibold text-muted mb-2">
                                Pilih catatan penolakan cepat:
                            </label>
                            <div class="d-flex flex-wrap gap-2">
                                <button type="button" class="btn ruangti-reason-chip"
                                        data-reason="Bentrok dengan jadwal kegiatan prodi">
                                    Bentrok dengan jadwal kegiatan prodi
                                </button>
                                <button type="button" class="btn ruangti-reason-chip"
                                        data-reason="Berkas surat permohonan belum lengkap">
                                    Berkas surat permohonan belum lengkap
                                </button>
                                <button type="button" class="btn ruangti-reason-chip"
                                        data-reason="Ruangan sedang dalam pemeliharaan">
                                    Ruangan sedang dalam pemeliharaan
                                </button>
                            </div>
                        </div>

                        <div class="mt-3">
                            <label for="alasan_penolakan" class="form-label fw-semibold">
                                Alasan Penolakan <span class="text-danger">*</span>
                            </label>
                            <textarea id="alasan_penolakan" name="alasan_penolakan" rows="3" required
                                      class="form-control @error('alasan_penolakan') is-invalid @enderror"
                                      placeholder="Tuliskan alasan penolakan yang jelas untuk pemohon...">{{ old('alasan_penolakan') }}</textarea>
                            @error('alasan_penolakan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <div class="form-text small">
                                Alasan ini akan ditampilkan pada halaman riwayat pengajuan pemohon di dalam sistem RuangTI.
                            </div>
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline-ruangti btn-sm px-3" data-bs-dismiss="modal">
                            Batal
                        </button>
                        <button type="submit" class="btn btn-danger btn-sm px-4">
                            <i class="bi bi-x-circle me-1"></i>Tolak Pengajuan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- Modal Detail Pengajuan --}}
    <div class="modal fade ruangti-modal" id="detailBookingModal" tabindex="-1"
         aria-labelledby="detailBookingModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <div class="d-flex align-items-center gap-2">
                        <span class="ruangti-stat-icon" style="width: 36px; height: 36px; font-size: 1rem;">
                            <i class="bi bi-file-text"></i>
                        </span>
                        <div>
                            <h5 class="modal-title fw-bold mb-0" id="detailBookingModalLabel">
                                Detail Pengajuan Peminjaman
                            </h5>
                        </div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>

                <div class="modal-body p-4">
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                        <div>
                            <div class="small text-muted">Nama Kegiatan</div>
                            <h6 class="h5 fw-bold mb-0 text-ruangti" id="detailKegiatan">-</h6>
                        </div>
                        <span class="badge-pastel" id="detailStatusBadge">-</span>
                    </div>

                    <div class="ruangti-detail-box mb-3">
                        <div class="row g-3 small">
                            <div class="col-12 col-md-6">
                                <div class="text-muted">Pemohon</div>
                                <div class="fw-semibold" id="detailPemohon">-</div>
                                <div class="font-monospace text-muted" id="detailNim">-</div>
                            </div>
                            <div class="col-12 col-md-6">
                                <div class="text-muted">Ruangan</div>
                                <div class="fw-semibold" id="detailRuangan">-</div>
                                <div class="text-muted" id="detailLokasi">-</div>
                            </div>
                            <div class="col-12 col-md-6">
                                <div class="text-muted">Waktu Peminjaman</div>
                                <div class="fw-semibold" id="detailJadwal">-</div>
                            </div>
                            <div class="col-6 col-md-3">
                                <div class="text-muted">Jenis Kegiatan</div>
                                <div class="fw-semibold" id="detailJenis">-</div>
                            </div>
                            <div class="col-6 col-md-3">
                                <div class="text-muted">Jumlah Peserta</div>
                                <div class="fw-semibold" id="detailPeserta">-</div>
                            </div>
                        </div>
                    </div>

                    {{-- Info Verifikator (muncul jika sudah diverifikasi) --}}
                    <div class="ruangti-detail-box mb-3 d-none" id="detailVerifierBox">
                        <div class="row g-2 small">
                            <div class="col-12 col-md-6">
                                <div class="text-muted">Diverifikasi Oleh</div>
                                <div class="fw-semibold" id="detailVerifier">-</div>
                            </div>
                            <div class="col-12 col-md-6">
                                <div class="text-muted">Waktu Verifikasi</div>
                                <div class="fw-semibold" id="detailVerifiedAt">-</div>
                            </div>
                        </div>
                    </div>

                    {{-- Alasan Penolakan (muncul jika status ditolak) --}}
                    <div class="p-3 rounded-4 d-none" id="detailAlasanBox"
                         style="background-color: #FFF0F4; border: 1px solid #F9C3D3;">
                        <div class="small fw-bold mb-1" style="color: #B4234E;">
                            <i class="bi bi-exclamation-circle-fill me-1"></i>Alasan Penolakan
                        </div>
                        <div class="small mb-0" id="detailAlasan">-</div>
                    </div>
                </div>

                <div class="modal-footer justify-content-between">
                    <div>
                        <a href="#" target="_blank" rel="noopener" id="detailSuratBtn"
                           class="btn btn-outline-secondary btn-sm d-none">
                            <i class="bi bi-file-earmark-pdf me-1"></i>Unduh Surat PDF
                        </a>
                    </div>
                    <button type="button" class="btn btn-ruangti btn-sm px-4" data-bs-dismiss="modal">
                        Tutup
                    </button>
                </div>
            </div>
        </div>
    </div>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    // Pengisian Modal Konfirmasi Penolakan
    const rejectModal = document.getElementById('rejectBookingModal');
    const rejectForm = document.getElementById('rejectBookingForm');
    const alasanTextarea = document.getElementById('alasan_penolakan');

    if (rejectModal) {
        rejectModal.addEventListener('show.bs.modal', function (event) {
            const button = event.relatedTarget;
            if (!button) return;

            rejectForm.setAttribute('action', button.getAttribute('data-action') || '#');
            document.getElementById('rejectPemohon').textContent = button.getAttribute('data-pemohon') || '-';
            document.getElementById('rejectRuangan').textContent = button.getAttribute('data-ruangan') || '-';
            document.getElementById('rejectJadwal').textContent = button.getAttribute('data-jadwal') || '-';
            alasanTextarea.value = '';
        });
    }

    // Chip catatan penolakan cepat
    document.querySelectorAll('.ruangti-reason-chip').forEach(function (chip) {
        chip.addEventListener('click', function () {
            alasanTextarea.value = this.getAttribute('data-reason') || '';
            alasanTextarea.focus();
        });
    });

    // Pengisian Modal Detail Pengajuan
    const detailModal = document.getElementById('detailBookingModal');
    if (detailModal) {
        detailModal.addEventListener('show.bs.modal', function (event) {
            const button = event.relatedTarget;
            if (!button) return;

            document.getElementById('detailPemohon').textContent = button.getAttribute('data-pemohon') || '-';
            document.getElementById('detailNim').textContent = button.getAttribute('data-nim') || '-';
            document.getElementById('detailRuangan').textContent = button.getAttribute('data-ruangan') || '-';
            document.getElementById('detailLokasi').textContent = button.getAttribute('data-lokasi') || '-';
            document.getElementById('detailJenis').textContent = button.getAttribute('data-jenis') || '-';
            document.getElementById('detailKegiatan').textContent = button.getAttribute('data-kegiatan') || '-';
            document.getElementById('detailJadwal').textContent = button.getAttribute('data-jadwal') || '-';
            document.getElementById('detailPeserta').textContent = button.getAttribute('data-peserta') || '-';

            const statusBadge = document.getElementById('detailStatusBadge');
            statusBadge.textContent = button.getAttribute('data-status-label') || '-';
            statusBadge.className = 'badge-pastel ' + (button.getAttribute('data-status-class') || '');

            const verifier = button.getAttribute('data-verifier') || '';
            const verifiedAt = button.getAttribute('data-verified-at') || '';
            const verifierBox = document.getElementById('detailVerifierBox');
            if (verifier || verifiedAt) {
                document.getElementById('detailVerifier').textContent = verifier || '-';
                document.getElementById('detailVerifiedAt').textContent = verifiedAt || '-';
                verifierBox.classList.remove('d-none');
            } else {
                verifierBox.classList.add('d-none');
            }

            const alasan = button.getAttribute('data-alasan') || '';
            const alasanBox = document.getElementById('detailAlasanBox');
            if (alasan) {
                document.getElementById('detailAlasan').textContent = alasan;
                alasanBox.classList.remove('d-none');
            } else {
                alasanBox.classList.add('d-none');
            }

            const suratUrl = button.getAttribute('data-surat-url') || '';
            const suratBtn = document.getElementById('detailSuratBtn');
            if (suratUrl) {
                suratBtn.setAttribute('href', suratUrl);
                suratBtn.classList.remove('d-none');
            } else {
                suratBtn.setAttribute('href', '#');
                suratBtn.classList.add('d-none');
            }
        });
    }
});
</script>
@endpush
