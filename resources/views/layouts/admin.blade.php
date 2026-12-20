<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin Prodi') — RuangTI</title>

    {{-- Google Fonts: Quicksand & Plus Jakarta Sans --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&family=Quicksand:wght@600;700&display=swap" rel="stylesheet">

    {{-- Bootstrap 5.3 & Bootstrap Icons via CDN --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    {{-- Custom Styling RuangTI --}}
    <link href="{{ asset('css/ruangti.css') }}" rel="stylesheet">
    @stack('styles')
</head>
<body>
    <div class="ruangti-admin-shell">
        {{-- Sidebar Kiri (Offcanvas pada layar HP, tetap pada desktop lg+) --}}
        <aside class="offcanvas-lg offcanvas-start ruangti-sidebar" tabindex="-1" id="adminSidebar"
               aria-labelledby="adminSidebarLabel">
            <div class="offcanvas-header border-bottom d-lg-none">
                <div class="d-flex align-items-center gap-2" id="adminSidebarLabel">
                    <span class="ruangti-brand-icon">
                        <i class="bi bi-building-check"></i>
                    </span>
                    <div class="lh-sm">
                        <div class="fw-bold text-ruangti">RuangTI</div>
                        <small class="text-muted" style="font-size: 0.72rem;">Admin Prodi TI</small>
                    </div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="offcanvas"
                        data-bs-target="#adminSidebar" aria-label="Tutup"></button>
            </div>

            {{-- Header Brand Sidebar (Desktop) --}}
            <div class="d-none d-lg-flex align-items-center gap-2 px-3 py-3 border-bottom" style="min-height: 66px;">
                <span class="ruangti-brand-icon">
                    <i class="bi bi-building-check"></i>
                </span>
                <div class="lh-sm">
                    <div class="fw-bold text-ruangti">RuangTI</div>
                    <small class="text-muted" style="font-size: 0.72rem;">Admin Prodi TI FT ULM</small>
                </div>
            </div>

            {{-- Menu Sidebar Admin Prodi --}}
            <div class="offcanvas-body d-flex flex-column p-3">
                <div class="text-uppercase text-muted fw-semibold px-2 mb-2" style="font-size: 0.7rem; letter-spacing: 0.06em;">
                    Menu Utama
                </div>
                <nav class="nav flex-column ruangti-sidebar-nav">
                    <a class="nav-link @yield('nav_verifikasi')"
                       href="{{ \Illuminate\Support\Facades\Route::has('admin.bookings.index') ? route('admin.bookings.index') : url('/preview-admin/verifikasi') }}">
                        <i class="bi bi-clipboard-check"></i>
                        <span>Antrean Verifikasi</span>
                    </a>
                    <a class="nav-link @yield('nav_kelola_ruangan')"
                       href="{{ \Illuminate\Support\Facades\Route::has('admin.facilities.index') ? route('admin.facilities.index') : url('/preview-admin/facilities') }}">
                        <i class="bi bi-door-open"></i>
                        <span>Kelola Ruangan</span>
                    </a>
                    <a class="nav-link @yield('nav_kelola_pengguna')"
                       href="{{ \Illuminate\Support\Facades\Route::has('admin.users.index') ? route('admin.users.index') : url('/preview-admin/users') }}">
                        <i class="bi bi-people"></i>
                        <span>Kelola Pengguna</span>
                    </a>
                </nav>

                <div class="mt-auto pt-3 border-top">
                    <div class="small text-muted px-2">
                        Program Studi Teknologi Informasi<br>
                        Fakultas Teknik ULM
                    </div>
                </div>
            </div>
        </aside>

        {{-- Area Konten Utama + Topbar --}}
        <div class="ruangti-admin-main">
            <header class="ruangti-topbar d-flex align-items-center justify-content-between gap-3 sticky-top">
                <div class="d-flex align-items-center gap-2">
                    <button class="btn btn-outline-ruangti btn-sm d-lg-none" type="button"
                            data-bs-toggle="offcanvas" data-bs-target="#adminSidebar"
                            aria-controls="adminSidebar" aria-label="Buka menu">
                        <i class="bi bi-list fs-5"></i>
                    </button>
                    <h1 class="h6 fw-bold mb-0">@yield('page_title', 'Panel Admin Prodi')</h1>
                </div>

                <div class="d-flex align-items-center gap-2">
                    <span class="ruangti-user-pill">
                        <i class="bi bi-shield-check text-ruangti"></i>
                        <span class="fw-medium d-none d-sm-inline">{{ auth()->user()->name ?? 'Admin Prodi TI' }}</span>
                    </span>
                    <form method="POST" action="{{ \Illuminate\Support\Facades\Route::has('logout') ? route('logout') : '#' }}" class="d-inline m-0">
                        @csrf
                        <button type="submit" class="btn btn-outline-ruangti btn-sm px-3">
                            <i class="bi bi-box-arrow-right me-1"></i>Keluar
                        </button>
                    </form>
                </div>
            </header>

            <main class="flex-grow-1 p-3 p-md-4">
                @unless (\Illuminate\Support\Facades\View::hasSection('custom_alert'))
                    @include('components.alert')
                @endunless
                @yield('content')
            </main>

            <footer class="ruangti-footer py-3 px-4 mt-auto bg-white">
                <div class="d-flex flex-column flex-sm-row justify-content-between align-items-center gap-2">
                    <span>&copy; {{ date('Y') }} <strong>RuangTI</strong> &mdash; Program Studi Teknologi Informasi, Fakultas Teknik ULM</span>
                    <span class="small">Panel Admin Prodi</span>
                </div>
            </footer>
        </div>
    </div>

    @stack('modals')

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>
