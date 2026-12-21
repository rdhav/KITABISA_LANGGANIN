<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Masuk') - Langganin</title>

    <!-- Favicon -->
    <link rel="icon" type="image/png" href="{{ asset('assets/img/brand/logo.png') }}">

    <!-- Google Font: Inter -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- AOS CSS -->
    <link href="https://unpkg.com/aos@2.3.4/dist/aos.css" rel="stylesheet">
    <!-- Theme CSS -->
    <link href="{{ asset('assets/css/theme.css') }}" rel="stylesheet">

    <style>
        :root {
            --bg-main: #111214;
            --bg-panel: #17191d;
            --bg-card: #1a1c20;
            --border-subtle: #2a2d34;
            --border-hover: #3c414b;
            --accent-amber: #f5a623;
            --text-primary: #f4f5f7;
            --text-muted: #9aa0a8;
        }

        html,
        body {
            min-height: 100vh;
            margin: 0;
            background-color: var(--bg-main);
            color: var(--text-primary);
            font-family: 'Inter', sans-serif;
            overflow-x: hidden;
        }

        .auth-split {
            min-height: 100vh;
            display: grid;
            grid-template-columns: minmax(0, 1.05fr) minmax(0, 0.95fr);
        }

        .auth-left {
            position: relative;
            background-color: var(--bg-panel);
            border-right: 1px solid var(--border-subtle);
            padding: clamp(2rem, 5vw, 4rem);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            overflow: hidden;
        }

        .auth-left::before,
        .auth-left::after {
            content: "";
            position: absolute;
            border-radius: 50%;
            background: rgba(245, 166, 35, 0.06);
            pointer-events: none;
        }

        .auth-left::before {
            width: 360px;
            height: 360px;
            top: -120px;
            right: -110px;
        }

        .auth-left::after {
            width: 260px;
            height: 260px;
            bottom: -110px;
            left: -90px;
        }

        .auth-left-inner {
            position: relative;
            z-index: 1;
            max-width: 480px;
        }

        .brand-logo {
            height: 34px;
            width: auto;
            object-fit: contain;
            display: block;
            margin-top: -10px;
        }

        .expense-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background-color: rgba(245, 166, 35, 0.12);
            color: var(--accent-amber);
            border: 1px solid rgba(245, 166, 35, 0.24);
            padding: 6px 13px;
            border-radius: 999px;
            font-size: 0.82rem;
            font-weight: 600;
        }

        .expense-badge-dot {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background-color: var(--accent-amber);
        }

        .expense-amount {
            font-size: clamp(2.25rem, 4vw, 3.25rem);
            font-weight: 800;
            letter-spacing: -0.03em;
            color: var(--accent-amber);
            line-height: 1.1;
        }

        .sub-preview-list {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .sub-preview-item {
            background-color: rgba(17, 18, 20, 0.78);
            border: 1px solid var(--border-subtle);
            border-radius: 12px;
            padding: 12px 16px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            transition: border-color 0.2s ease, transform 0.2s ease;
        }

        .sub-preview-item:hover {
            border-color: var(--border-hover);
            transform: translateY(-1px);
        }

        .sub-icon {
            width: 36px;
            height: 36px;
            border-radius: 9px;
            background-color: var(--bg-card);
            border: 1px solid var(--border-subtle);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 7px;
            flex-shrink: 0;
        }

        .sub-icon img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            display: block;
        }

        .auth-right {
            background-color: var(--bg-main);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: clamp(2rem, 5vw, 3.5rem) 1.5rem;
        }

        .auth-card {
            width: 100%;
            max-width: 420px;
            background-color: var(--bg-card);
            border: 1px solid var(--border-subtle);
            border-radius: 16px;
            padding: 2rem;
        }

        .auth-label {
            color: var(--text-primary);
            font-size: 0.875rem;
            font-weight: 500;
            margin-bottom: 0.45rem;
        }

        .auth-input {
            background-color: var(--bg-main);
            border: 1px solid var(--border-subtle);
            color: var(--text-primary);
            border-radius: 10px;
            padding: 0.72rem 0.9rem;
            font-size: 0.95rem;
        }

        .auth-input::placeholder {
            color: #6b7078;
        }

        .auth-input:focus {
            background-color: var(--bg-main);
            color: var(--text-primary);
            border-color: var(--accent-amber);
            box-shadow: 0 0 0 3px rgba(245, 166, 35, 0.16);
        }

        .auth-link {
            color: var(--accent-amber);
            font-weight: 600;
            text-decoration: none;
        }

        .auth-link:hover {
            text-decoration: underline;
        }

        .auth-input.is-invalid,
        .form-control.auth-input.is-invalid {
            border-color: #f06a6a;
            background-image: none;
            padding-right: 0.9rem;
        }

        .auth-input.is-invalid:focus,
        .form-control.auth-input.is-invalid:focus {
            border-color: #f06a6a;
            box-shadow: 0 0 0 3px rgba(240, 106, 106, 0.16);
        }

        .auth-error {
            color: #f06a6a;
            font-size: 0.85rem;
            margin-top: 0.4rem;
            line-height: 1.35;
        }

        @media (max-width: 991.98px) {
            .auth-split {
                grid-template-columns: 1fr;
            }

            .auth-left {
                border-right: 0;
                border-bottom: 1px solid var(--border-subtle);
                padding-bottom: 2.5rem;
            }
        }
    </style>

    @stack('styles')
</head>

<body>
    <div class="auth-split">
        <!-- Sisi Kiri -->
        <section class="auth-left">
            <div class="auth-left-inner" data-aos="fade-down" data-aos-duration="500">
                <a href="{{ url('/') }}" class="d-inline-flex align-items-center gap-2 text-decoration-none">
                    <img src="{{ asset('assets/img/brand/logo.png') }}" alt="Logo Langganin" class="brand-logo">
                    <span class="fw-bold fs-5 text-white lh-1">Langganin</span>
                </a>
            </div>

            <div class="auth-left-inner my-auto py-4">
                <div class="mb-3" data-aos="fade-up" data-aos-delay="50">
                    <span class="expense-badge">
                        <span class="expense-badge-dot"></span>
                        Total pengeluaran
                    </span>
                </div>

                <div class="expense-amount mb-2" data-aos="fade-up" data-aos-delay="120">Rp 495.157</div>
                <p class="mb-4" style="color: var(--text-muted); max-width: 390px;" data-aos="fade-up"
                    data-aos-delay="180">
                    keluar tiap bulan untuk lima langganan yang jarang kamu hitung.
                </p>

                <div class="sub-preview-list">
                    <div class="sub-preview-item" data-aos="fade-up" data-aos-delay="240">
                        <div class="d-flex align-items-center gap-3">
                            <span class="sub-icon" title="Netflix">
                                <img src="https://cdn.simpleicons.org/netflix/E50914" alt="Netflix">
                            </span>
                            <div>
                                <div class="fw-semibold small text-white">Netflix Premium</div>
                                <div class="small" style="color: var(--text-muted); font-size: 0.78rem;">Jatuh tempo 22
                                    Des</div>
                            </div>
                        </div>
                        <span class="small fw-semibold text-white">Rp 186.000</span>
                    </div>

                    <div class="sub-preview-item" data-aos="fade-up" data-aos-delay="310">
                        <div class="d-flex align-items-center gap-3">
                            <span class="sub-icon" title="Spotify">
                                <img src="https://cdn.simpleicons.org/spotify/1DB954" alt="Spotify">
                            </span>
                            <div>
                                <div class="fw-semibold small text-white">Spotify Premium</div>
                                <div class="small" style="color: var(--text-muted); font-size: 0.78rem;">Jatuh tempo 25
                                    Des</div>
                            </div>
                        </div>
                        <span class="small fw-semibold text-white">Rp 54.990</span>
                    </div>

                    <div class="sub-preview-item" data-aos="fade-up" data-aos-delay="380">
                        <div class="d-flex align-items-center gap-3">
                            <span class="sub-icon" title="YouTube">
                                <img src="https://cdn.simpleicons.org/youtube/FF0000" alt="YouTube">
                            </span>
                            <div>
                                <div class="fw-semibold small text-white">YouTube Premium</div>
                                <div class="small" style="color: var(--text-muted); font-size: 0.78rem;">Jatuh tempo 2
                                    Jan</div>
                            </div>
                        </div>
                        <span class="small fw-semibold text-white">Rp 71.000</span>
                    </div>
                </div>
            </div>

            <div class="auth-left-inner small" style="color: var(--text-muted);" data-aos="fade-up"
                data-aos-delay="420">
                Catat semuanya di satu tempat.
            </div>
        </section>

        <!-- Sisi Kanan -->
        <main class="auth-right">
            <div class="auth-card" data-aos="fade-left" data-aos-delay="150">
                @yield('content')
            </div>
        </main>
    </div>

    <!-- AOS JS -->
    <script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>
    <script>
        AOS.init({
            duration: 600,
            easing: 'ease-out-cubic',
            once: true,
            offset: 30,
        });
    </script>

    @stack('scripts')
</body>

</html>