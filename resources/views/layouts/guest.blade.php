<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'RuangTI') — Prodi TI FT ULM</title>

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
    <div class="ruangti-guest-wrapper">
        <div class="container">
            <div class="mx-auto ruangti-guest-card">
                {{-- Identitas RuangTI --}}
                <div class="text-center mb-4">
                    <div class="ruangti-brand-icon mx-auto mb-3" style="width: 52px; height: 52px; font-size: 1.5rem;">
                        <i class="bi bi-building-check"></i>
                    </div>
                    <h1 class="h4 fw-bold mb-1 text-ruangti">RuangTI</h1>
                    <p class="text-muted small mb-0">
                        Layanan Peminjaman Ruangan<br>
                        Program Studi Teknologi Informasi, Fakultas Teknik ULM
                    </p>
                </div>

                {{-- Flash Message --}}
                @include('components.alert')

                {{-- Konten Utama (Form Login / Register) --}}
                <div class="card ruangti-card">
                    <div class="card-body p-4">
                        @yield('content')
                    </div>
                </div>

                <p class="text-center text-muted small mt-4 mb-0">
                    &copy; {{ date('Y') }} RuangTI &mdash; Program Studi Teknologi Informasi, Fakultas Teknik ULM
                </p>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>
