@extends('layouts.admin')

@section('title', 'Kelola Pengguna')
@section('page_title', 'Kelola Pengguna')
@section('nav_kelola_pengguna', 'active')
@section('custom_alert', '1')

@php
    $userList = $users instanceof \Illuminate\Pagination\AbstractPaginator
        ? collect($users->items())
        : collect($users ?? []);

    $indexRoute = \Illuminate\Support\Facades\Route::has('admin.users.index')
        ? route('admin.users.index')
        : url('/preview-admin/users');

    $createRoute = \Illuminate\Support\Facades\Route::has('admin.users.create')
        ? route('admin.users.create')
        : url('/preview-admin/users/create');
@endphp

@section('content')
    @include('components.alert')

    {{-- Banner Header Lembut --}}
    <div class="ruangti-soft-banner d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div class="d-flex align-items-center gap-3">
            <span class="ruangti-stat-icon" style="width: 44px; height: 44px;">
                <i class="bi bi-people-fill"></i>
            </span>
            <div>
                <h2 class="h5 fw-bold mb-1 ruangti-heading">Manajemen Pengguna RuangKampus</h2>
                <p class="small mb-0">Kelola akun Mahasiswa dan Admin {{ auth()->user()?->prodi?->nama ?? 'Program Studi Teknologi Informasi' }}, {{ auth()->user()?->prodi?->fakultas ?? 'Fakultas Teknik ULM' }}.</p>
            </div>
        </div>
        <a href="{{ $createRoute }}" class="btn btn-ruangti btn-sm px-4 py-2 align-self-start align-self-md-center">
            <i class="bi bi-person-plus me-1"></i>Tambah Pengguna
        </a>
    </div>

    <div class="card ruangti-card">
        <div class="card-header d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2">
            <div>
                <h3 class="h6 fw-bold mb-0 text-ruangti">Daftar Pengguna Terdaftar</h3>
                <small class="text-muted">Akun yang sedang aktif login atau memiliki riwayat peminjaman terlindungi dari penghapusan</small>
            </div>
        </div>

        <div class="card-body">
            {{-- Filter Peran & Pencarian Ringan --}}
            <form method="GET" action="{{ $indexRoute }}" class="row g-2 mb-3">
                <div class="col-12 col-md-6 col-lg-5">
                    <div class="input-group input-group-sm">
                        <span class="input-group-text bg-white border-end-0 text-muted">
                            <i class="bi bi-search"></i>
                        </span>
                        <input type="text" name="search" value="{{ request('search') }}"
                               class="form-control border-start-0"
                               placeholder="Cari nama, NIM/NIP, atau email...">
                    </div>
                </div>
                <div class="col-8 col-md-4 col-lg-3">
                    <select name="role" class="form-select form-select-sm">
                        <option value="">Semua Peran</option>
                        <option value="mahasiswa" @selected(request('role') === 'mahasiswa')>Mahasiswa</option>
                        <option value="admin_prodi" @selected(request('role') === 'admin_prodi')>Admin Prodi</option>
                    </select>
                </div>
                <div class="col-4 col-md-2 col-lg-auto d-flex gap-2">
                    <button type="submit" class="btn btn-outline-ruangti btn-sm px-3">Filter</button>
                    @if (request()->filled('search') || request()->filled('role'))
                        <a href="{{ $indexRoute }}" class="btn btn-light btn-sm border">Reset</a>
                    @endif
                </div>
            </form>

            {{-- Tabel Pengguna --}}
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr class="small text-uppercase">
                            <th style="width: 48px;">#</th>
                            <th>Nama</th>
                            <th>NIM / NIP</th>
                            <th>Email</th>
                            <th>Peran</th>
                            <th class="text-end" style="min-width: 190px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($userList as $index => $user)
                            @php
                                $bookingsCount = $user->bookings_count ?? 0;
                                $isCurrentUser = (auth()->check() && auth()->id() == $user->id)
                                    || ($user->is_current_user ?? false);
                                $canDelete = ($bookingsCount == 0) && ! $isCurrentUser;

                                $editUrl = \Illuminate\Support\Facades\Route::has('admin.users.edit')
                                    ? route('admin.users.edit', $user->id)
                                    : url('/preview-admin/users/edit');
                                $destroyUrl = \Illuminate\Support\Facades\Route::has('admin.users.destroy')
                                    ? route('admin.users.destroy', $user->id)
                                    : '#';
                            @endphp
                            <tr>
                                <td class="text-muted small">{{ $index + 1 }}</td>
                                <td>
                                    <div class="fw-semibold d-flex align-items-center gap-2">
                                        <span>{{ $user->name }}</span>
                                        @if ($isCurrentUser)
                                            <span class="badge bg-ruangti-soft rounded-pill" style="font-size: 0.7rem;">Anda</span>
                                        @endif
                                    </div>
                                    @if ($bookingsCount > 0)
                                        <small class="text-muted">
                                            <i class="bi bi-clock-history me-1"></i>{{ $bookingsCount }} riwayat peminjaman
                                        </small>
                                    @endif
                                </td>
                                <td class="font-monospace small">{{ $user->nim_nip }}</td>
                                <td class="text-muted small">{{ $user->email }}</td>
                                <td>
                                    @if (($user->role ?? 'mahasiswa') === 'admin_prodi')
                                        <span class="badge-pastel badge-pastel-admin">
                                            <i class="bi bi-shield-check"></i>Admin Prodi
                                        </span>
                                    @else
                                        <span class="badge-pastel badge-pastel-mahasiswa">
                                            <i class="bi bi-mortarboard"></i>Mahasiswa
                                        </span>
                                    @endif
                                </td>
                                <td class="text-end">
                                    <div class="d-inline-flex flex-wrap justify-content-end gap-1">
                                        <a href="{{ $editUrl }}" class="btn btn-outline-ruangti btn-sm">
                                            <i class="bi bi-pencil-square me-1"></i>Ubah
                                        </a>

                                        @if ($canDelete)
                                            <form method="POST" action="{{ $destroyUrl }}" class="d-inline"
                                                  onsubmit="return confirm('Yakin ingin menghapus akun {{ addslashes($user->name) }}?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-outline-danger btn-sm">
                                                    <i class="bi bi-trash me-1"></i>Hapus
                                                </button>
                                            </form>
                                        @else
                                            <button type="button" class="btn btn-outline-secondary btn-sm" disabled
                                                    title="{{ $isCurrentUser ? 'Tidak dapat menghapus akun yang sedang login' : 'Pengguna memiliki riwayat peminjaman' }}">
                                                <i class="bi bi-lock me-1"></i>Hapus
                                            </button>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-4 text-muted">
                                    <i class="bi bi-people fs-3 d-block mb-2"></i>
                                    Belum ada data pengguna yang sesuai.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($users instanceof \Illuminate\Pagination\AbstractPaginator && $users->hasPages())
                <div class="mt-3">
                    {{ $users->withQueryString()->links() }}
                </div>
            @endif
        </div>
    </div>
@endsection
