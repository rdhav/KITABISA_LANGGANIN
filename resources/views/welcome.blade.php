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
    <link href="{{ asset('assets/css/theme.css') }}" rel="stylesheet">

    <style>
        html,
        body {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            overflow-x: hidden;
        }

        .navbar-logo {
            height: 32px;
            width: auto;
            object-fit: contain;
            display: block;
            margin-top: -10px
        }

        .hero-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background-color: rgba(245, 166, 35, 0.12);
            color: var(--accent-amber);
            border: 1px solid rgba(245, 166, 35, 0.22);
            padding: 6px 14px;
            border-radius: 999px;
            font-size: 0.85rem;
            font-weight: 500;
        }

        .hero-badge-dot {
            width: 7px;
            height: 7px;
            background-color: var(--accent-amber);
            border-radius: 50%;
        }

        .hero-title {
            font-size: clamp(2.5rem, 5vw, 3.75rem);
            font-weight: 800;
            line-height: 1.1;
            letter-spacing: -0.03em;
        }

        .hero-subtitle {
            color: var(--text-muted);
            font-size: 1.05rem;
            line-height: 1.6;
            max-width: 440px;
        }

        .service-icon {
            width: 36px;
            height: 36px;
            border-radius: 9px;
            background-color: var(--bg-card);
            border: 1px solid var(--border-subtle);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 7px;
            transition: border-color 0.2s ease, transform 0.2s ease;
        }

        .service-icon:hover {
            border-color: var(--border-hover);
            transform: translateY(-2px);
        }

        .service-icon img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            display: block;
        }

        .hero-preview-img {
            width: 100%;
            max-width: 560px;
            height: auto;
            display: block;
            margin-left: auto;
            filter: drop-shadow(0 20px 40px rgba(0, 0, 0, 0.45));
        }
    </style>
</head>

<body>

    <nav class="navbar py-4" data-aos="fade-down" data-aos-duration="500">
        <div class="container">
            <a href="{{ url('/') }}" class="d-flex align-items-center gap-2 text-decoration-none">
                <img src="{{ asset('assets/img/brand/logo.png') }}" alt="Logo Langganin" class="navbar-logo">
                <span class="fw-bold fs-5 text-white lh-1">Langganin</span>
            </a>

            <div class="d-flex align-items-center gap-2">
                <a href="{{ Route::has('login') ? route('login') : '#' }}" class="btn btn-ghost btn-sm px-3 py-2">
                    Masuk
                </a>
                <a href="{{ Route::has('register') ? route('register') : '#' }}" class="btn btn-amber btn-sm px-3 py-2">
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
                    <a href="{{ Route::has('register') ? route('register') : '#' }}" class="btn btn-amber">
                        Daftar sekarang
                    </a>
                    <a href="{{ Route::has('login') ? route('login') : '#' }}" class="btn btn-ghost">
                        Masuk
                    </a>
                </div>

                <div class="d-flex align-items-center gap-2 flex-wrap" data-aos="fade-up" data-aos-delay="580">
                    <span data-aos="zoom-in" data-aos-delay="330">
                        <span class="service-icon" title="Netflix">
                            <img src="https://cdn.simpleicons.org/netflix/E50914" alt="Netflix">
                        </span>
                    </span>
                    <span data-aos="zoom-in" data-aos-delay="380">
                        <span class="service-icon" title="Spotify">
                            <img src="https://cdn.simpleicons.org/spotify/1DB954" alt="Spotify">
                        </span>
                    </span>
                    <span data-aos="zoom-in" data-aos-delay="430">
                        <span class="service-icon" title="YouTube">
                            <img src="https://cdn.simpleicons.org/youtube/FF0000" alt="YouTube">
                        </span>
                    </span>
                    <span data-aos="zoom-in" data-aos-delay="480">
                        <span class="service-icon" title="Duolingo">
                            <img src="https://cdn.simpleicons.org/duolingo/58CC02" alt="Duolingo">
                        </span>
                    </span>
                    <span data-aos="zoom-in" data-aos-delay="530">
                        <span class="service-icon" title="Google">
                            <img src="https://cdn.simpleicons.org/google/4285F4" alt="Google">
                        </span>
                    </span>
                </div>
            </div>

            <div class="col-lg-6 text-center text-lg-end" data-aos="fade-left" data-aos-delay="200">
                <img src="{{ asset('assets/img/hero/hero-preview.png') }}" alt="Preview Dashboard Langganin"
                    class="hero-preview-img">
            </div>

        </div>
    </main>

    <script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>
    <script>
        AOS.init({
            duration: 650,
            easing: 'ease-out-cubic',
            once: true,
            offset: 40,
        });
    </script>
</body>

</html>
