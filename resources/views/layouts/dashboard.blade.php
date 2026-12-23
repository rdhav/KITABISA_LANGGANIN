<!DOCTYPE html>
<html lang="id" data-bs-theme="dark">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - Langganin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://unpkg.com/aos@2.3.4/dist/aos.css" rel="stylesheet">
    <link href="{{ asset('assets/css/theme.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/css/app.css') }}" rel="stylesheet">
</head>


<body>
    <div class="d-flex">

        {{-- SIDEBAR --}}
        <aside class="sidebar d-flex flex-column p-3" data-aos="fade-right" data-aos-duration="500">
            <a href="/dashboard" class="d-flex align-items-center gap-3 px-2 pb-4 mt-3 text-decoration-none">
                <img src="{{ asset('assets/img/brand/logo.png') }}" alt="Logo Langganin" class="brand-logo">
                <span class="fs-5 fw-bolder text-white">Langganin</span>
            </a>

            <nav class="d-flex flex-column gap-1">
                <a href="/dashboard" class="menu-link {{ request()->is('dashboard*') ? 'active' : '' }}"><i
                        class="bi bi-house"></i> Dashboard</a>
                <a href="/subscriptions" class="menu-link {{ request()->is('subscriptions*') ? 'active' : '' }}"><i
                        class="bi bi-list-ul"></i> Langganan</a>
                <a href="/payments" class="menu-link {{ request()->is('payments*') ? 'active' : '' }}"><i
                        class="bi bi-credit-card"></i> Pembayaran</a>
                <a href="/categories" class="menu-link {{ request()->is('categories*') ? 'active' : '' }}"><i
                        class="bi bi-tag"></i> Kategori</a>
                <a href="/payment-methods" class="menu-link {{ request()->is('payment-methods*') ? 'active' : '' }}"><i
                        class="bi bi-wallet2"></i> Metode pembayaran</a>
                <a href="/analytics" class="menu-link {{ request()->is('analytics*') ? 'active' : '' }}"><i
                        class="bi bi-bar-chart"></i> Analitik</a>
            </nav>

            <div class="mt-auto d-flex flex-column gap-1">
                <div class="d-flex align-items-center gap-2 p-3 mb-2 rounded-4"
                    style="background:var(--bg-main);border:1px solid var(--border-subtle)">
                    <span class="icon-tile rounded-circle fw-bold"
                        style="background:var(--accent-amber);color:var(--bg-main)">{{ strtoupper(substr(session('user_name'), 0, 1)) }}</span>
                    <span class="fw-bold small">{{ session('user_name') }}</span>
                </div>
                <a href="/profile/edit" class="menu-link {{ request()->is('profile*') ? 'active' : '' }}"><i
                        class="bi bi-person"></i> Edit profil</a>
                <form action="/logout" method="POST">
                    @csrf
                    <button type="submit" class="menu-link w-100 border-0 bg-transparent"
                        style="color:var(--status-danger)"><i class="bi bi-box-arrow-right"></i> Keluar</button>
                </form>
            </div>
        </aside>

        {{-- ISI HALAMAN --}}
        <main class="app-main flex-grow-1 p-4 p-xl-5">
            <div class="d-flex justify-content-between align-items-start mb-4" data-aos="fade-down"
                data-aos-duration="500">
                <div>
                    <h1 class="fw-bolder fs-2 mb-1">@yield('heading')</h1>
                    <p class="text-soft mb-0">@yield('subheading')</p>
                </div>
                <div>@yield('actions')</div>
            </div>

            @if (session('success'))
                <div class="alert alert-success" data-aos="fade-down">{{ session('success') }}</div>
            @endif
            @if (session('error'))
                <div class="alert alert-danger" data-aos="fade-down">{{ session('error') }}</div>
            @endif

            @yield('content')
        </main>

    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>
    <script>
        AOS.init({ duration: 650, easing: 'ease-out-cubic', once: true, offset: 40 });
    </script>
</body>

</html>