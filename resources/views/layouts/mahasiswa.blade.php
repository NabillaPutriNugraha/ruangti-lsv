<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Mahasiswa') — RuangKampus</title>

    {{-- Google Fonts: Quicksand & Plus Jakarta Sans --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&family=Quicksand:wght@600;700&display=swap" rel="stylesheet">

    {{-- Bootstrap 5.3 & Bootstrap Icons via CDN --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    {{-- Custom Styling RuangKampus --}}
    <link href="{{ asset('css/ruangti.css') }}" rel="stylesheet">
    @stack('styles')
</head>
<body class="d-flex flex-column min-vh-100">
    @php
        $activeProdiNama = auth()->user()?->prodi?->nama ?? 'Program Studi Teknologi Informasi';
        $activeProdiFakultas = auth()->user()?->prodi?->fakultas ?? 'Fakultas Teknik ULM';
    @endphp

    {{-- Top Navbar Responsif Mahasiswa --}}
    <header class="sticky-top">
        <nav class="navbar navbar-expand-lg ruangti-navbar">
            <div class="container-xl">
                <a class="navbar-brand d-flex align-items-center gap-2 fw-bold text-ruangti flex-shrink-0 me-3"
                   href="{{ route('mahasiswa.facilities.index') }}">
                    <span class="ruangti-brand-icon">
                        <i class="bi bi-building-check"></i>
                    </span>
                    <span class="d-flex flex-column lh-sm">
                        <span>RuangKampus</span>
                        <small class="fw-normal text-muted" style="font-size: 0.68rem;">Peminjaman Ruangan</small>
                    </span>
                </a>

                <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse"
                        data-bs-target="#mahasiswaNavbar" aria-controls="mahasiswaNavbar"
                        aria-expanded="false" aria-label="Toggle navigasi">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="mahasiswaNavbar">
                    <ul class="navbar-nav me-auto my-2 my-lg-0 gap-1 align-items-lg-center">
                        <li class="nav-item">
                            <a class="nav-link @yield('nav_ruangan') {{ request()->routeIs('mahasiswa.facilities.*') ? 'active' : '' }}"
                               href="{{ route('mahasiswa.facilities.index') }}">
                                <i class="bi bi-door-open me-1"></i>Daftar Ruangan
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link @yield('nav_availability') {{ request()->routeIs('mahasiswa.availability') ? 'active' : '' }}"
                               href="{{ route('mahasiswa.availability') }}">
                                <i class="bi bi-calendar-check me-1"></i>Cek Ketersediaan
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link @yield('nav_ajukan') {{ request()->routeIs('mahasiswa.bookings.create') ? 'active' : '' }}"
                               href="{{ route('mahasiswa.bookings.create') }}">
                                <i class="bi bi-calendar-plus me-1"></i>Ajukan Peminjaman
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link @yield('nav_pengajuan') {{ request()->routeIs('mahasiswa.bookings.index', 'mahasiswa.bookings.edit') ? 'active' : '' }}"
                               href="{{ route('mahasiswa.bookings.index') }}">
                                <i class="bi bi-journal-text me-1"></i>Pengajuan Saya
                            </a>
                        </li>
                    </ul>

                    <div class="d-flex flex-column flex-lg-row align-items-lg-center gap-2 pt-2 pt-lg-0 border-top border-lg-0 flex-shrink-0 ms-lg-2">
                        <span class="ruangti-user-pill">
                            <i class="bi bi-person-circle text-ruangti flex-shrink-0"></i>
                            <span class="fw-medium ruangti-user-name">{{ auth()->user()->name ?? 'Mahasiswa' }}</span>
                        </span>
                        <form method="POST" action="{{ route('logout') }}" class="d-inline m-0 flex-shrink-0">
                            @csrf
                            <button type="submit" class="btn btn-outline-ruangti btn-sm px-3 text-nowrap">
                                <i class="bi bi-box-arrow-right me-1"></i>Keluar
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </nav>

        {{-- Badge Identitas Prodi Aktif --}}
        <div class="py-1 border-bottom"
             style="background: linear-gradient(90deg, #FFF5F9 0%, #FFEBF3 100%); border-color: rgba(255, 182, 210, 0.45) !important;">
            <div class="container-xl d-flex flex-wrap align-items-center justify-content-between gap-2 small">
                <div class="d-flex flex-wrap align-items-center gap-2">
                    <span class="badge-pastel badge-pastel-mahasiswa py-1 px-2" style="font-size: 0.72rem;">
                        <i class="bi bi-mortarboard-fill"></i>Prodi Aktif
                    </span>
                    <span class="fw-semibold text-ruangti">{{ $activeProdiNama }}</span>
                    <span class="text-muted d-none d-sm-inline">&bull; {{ $activeProdiFakultas }}</span>
                </div>
                <span class="text-muted d-sm-none" style="font-size: 0.74rem;">{{ $activeProdiFakultas }}</span>
            </div>
        </div>
    </header>

    {{-- Konten Utama --}}
    <main class="flex-grow-1 py-4">
        <div class="container">
            @include('components.alert')
            @yield('content')
        </div>
    </main>

    {{-- Footer --}}
    <footer class="ruangti-footer py-3 mt-auto bg-white">
        <div class="container d-flex flex-column flex-sm-row justify-content-between align-items-center gap-2">
            <span>&copy; {{ date('Y') }} <strong>RuangKampus</strong> &mdash; {{ $activeProdiNama }}, {{ $activeProdiFakultas }}</span>
            <span class="small">Layanan Peminjaman Ruangan</span>
        </div>
    </footer>

    @stack('modals')

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>
