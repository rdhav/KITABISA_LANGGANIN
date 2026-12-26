<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Langganin - Semua langganan, Satu layar.</title>

    <link rel="icon" type="image/png" href="{{ asset('assets/img/brand/logo.png') }}">

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://unpkg.com/aos@2.3.4/dist/aos.css" rel="stylesheet">
    <link href="{{ asset('assets/css/welcome.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/css/theme.css') }}" rel="stylesheet">
</head>

<body>

    <nav class="navbar py-4" data-aos="fade-down" data-aos-duration="500">
        <div class="container">
            <a href="/" class="d-flex align-items-center gap-2 text-decoration-none">
                <img src="{{ asset('assets/img/brand/logo.png') }}" alt="Logo Langganin" class="navbar-logo">
                <span class="fw-bold fs-5 text-white lh-1">Langganin</span>
            </a>

            <div class="d-flex align-items-center gap-2">
                <a href="/login" class="btn btn-ghost btn-sm px-3 py-2">
                    Masuk
                </a>
                <a href="/register" class="btn btn-amber btn-sm px-3 py-2">
                    Daftar
                </a>
            </div>
        </div>
    </nav>

    <main class="container flex-grow-1 d-flex flex-column justify-content-center py-5">
        <div class="row align-items-center justify-content-between g-5">

            <div class="col-lg-6">
                <div class="hero-badge mb-4" data-aos="fade-up" data-aos-delay="50">
                    <span class="hero-badge-dot"></span>
                    Pencatat langganan digital
                </div>

                <h1 class="hero-title mb-4" data-aos="fade-up" data-aos-delay="120">
                    Semua langganan,<br>Satu layar.
                </h1>

                <p class="hero-subtitle mb-4" data-aos="fade-up" data-aos-delay="190">
                    Catat Netflix, Spotify, dan layanan lain. Lihat total tiap bulan dan kapan tagihan berikutnya jatuh
                    tempo.
                </p>

                <div class="d-flex flex-wrap gap-3 mb-5" data-aos="fade-up" data-aos-delay="260">
                    <a href="/register" class="btn btn-amber">
                        Daftar sekarang
                    </a>
                    <a href="/login" class="btn btn-ghost">
                        Masuk
                    </a>
                </div>

                @php
                    // Nama layanan dan kode logo di cdn.simpleicons.org (nama/warna)
                    $services = [
                        ['Netflix', 'netflix/E50914'],
                        ['Spotify', 'spotify/1DB954'],
                        ['YouTube', 'youtube/FF0000'],
                        ['Duolingo', 'duolingo/58CC02'],
                        ['Google', 'google/4285F4'],
                    ];
                @endphp

                <div class="d-flex align-items-center gap-2 flex-wrap" data-aos="fade-up" data-aos-delay="300">
                    @foreach ($services as $i => $service)
                        <span class="service-icon" title="{{ $service[0] }}" data-aos="zoom-in"
                            data-aos-delay="{{ 350 + $i * 50 }}">
                            <img src="https://cdn.simpleicons.org/{{ $service[1] }}" alt="{{ $service[0] }}">
                        </span>
                    @endforeach
                </div>
            </div>

            <div class="col-lg-6 text-center text-lg-end" data-aos="fade-left" data-aos-delay="200">
                <img src="{{ asset('assets/img/hero/hero-preview.png') }}" alt="Preview Dashboard Langganin"
                    class="hero-preview-img">
            </div>

        </div>
    </main>

    <script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>
    <script src="{{ asset('assets/js/app.js') }}"></script>
</body>

</html>
