<!DOCTYPE html>
<html lang="id" data-bs-theme="dark">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Masuk') - Langganin</title>
    <link rel="icon" type="image/png" href="{{ asset('assets/img/brand/logo.png') }}">

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://unpkg.com/aos@2.3.4/dist/aos.css" rel="stylesheet">
    <link href="{{ asset('assets/css/theme.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/css/app.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/css/auth.css') }}" rel="stylesheet">
</head>

<body>
    @php
        // Contoh tagihan di sisi kiri: [nama, kode logo di simpleicons, jatuh tempo, harga]
        $previews = [
            ['Netflix Premium', 'netflix/E50914', '22 Des', 'Rp 186.000'],
            ['Spotify Premium', 'spotify/1DB954', '25 Des', 'Rp 54.990'],
            ['YouTube Premium', 'youtube/FF0000', '2 Jan', 'Rp 71.000'],
        ];
    @endphp

    <div class="auth-split">

        {{-- Sisi kiri --}}
        <section class="auth-left">
            <div class="auth-left-inner" data-aos="fade-down" data-aos-duration="500">
                <a href="/" class="d-inline-flex align-items-center gap-2 text-decoration-none">
                    <img src="{{ asset('assets/img/brand/logo.png') }}" alt="Logo Langganin" class="brand-logo">
                    <span class="fw-bold fs-5 text-white lh-1">Langganin</span>
                </a>
            </div>

            <div class="auth-left-inner my-auto py-4">
                <div class="mb-3" data-aos="fade-up" data-aos-delay="50">
                    <span class="expense-badge"><span class="expense-badge-dot"></span> Total pengeluaran</span>
                </div>

                <div class="expense-amount mb-2" data-aos="fade-up" data-aos-delay="100">Rp 495.157</div>
                <p class="text-soft auth-lead mb-4" data-aos="fade-up" data-aos-delay="150">
                    keluar tiap bulan untuk lima langganan yang jarang kamu hitung.
                </p>

                <div class="d-flex flex-column gap-2">
                    @foreach ($previews as $i => $preview)
                        <div class="sub-preview-item" data-aos="fade-up" data-aos-delay="{{ 200 + $i * 50 }}">
                            <div class="d-flex align-items-center gap-3">
                                <span class="sub-icon" title="{{ $preview[0] }}">
                                    <img src="https://cdn.simpleicons.org/{{ $preview[1] }}" alt="{{ $preview[0] }}">
                                </span>
                                <div>
                                    <div class="fw-semibold small text-white">{{ $preview[0] }}</div>
                                    <div class="text-soft text-xs">Jatuh tempo {{ $preview[2] }}</div>
                                </div>
                            </div>
                            <span class="small fw-semibold text-white">{{ $preview[3] }}</span>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="auth-left-inner small text-soft" data-aos="fade-up" data-aos-delay="400">
                Catat semuanya di satu tempat.
            </div>
        </section>

        {{-- Sisi kanan --}}
        <main class="auth-right">
            <div class="auth-card" data-aos="fade-left" data-aos-delay="150">
                @yield('content')
            </div>
        </main>

    </div>

    <script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>
    <script src="{{ asset('assets/js/app.js') }}"></script>
</body>

</html>
