@extends('layouts.dashboard')

@section('title', 'Dashboard')
@section('heading', 'Halo, ' . $tigaNama)
@section('subheading', 'Ringkasan langganan dan pengeluaranmu.')

@section('content')

    {{-- BARIS 1: TOTAL + STATISTIK --}}
    <div class="row g-3 mb-3">
        <div class="col-lg-8" data-aos="fade-up">
            <div class="card hero-card h-100">
                <div class="card-body p-4 d-flex flex-column justify-content-center">
                    <div class="text-soft">Pengeluaran per bulan</div>
                    <div class="display-4 fw-bolder my-2" style="color:var(--accent-amber)">Rp
                        {{ number_format($monthlyTotal, 0, ',', '.') }}
                    </div>
                    <div class="d-flex flex-wrap gap-2">
                        <span class="chip" style="background:rgba(245,166,35,.14);color:var(--accent-amber)">Rp
                            {{ number_format($yearlyTotal, 0, ',', '.') }} per tahun</span>
                        <span class="chip"
                            style="background:rgba(245,166,35,.14);color:var(--accent-amber)">{{ $activeCount }} langganan
                            aktif</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4 d-flex flex-column gap-3" data-aos="fade-up" data-aos-delay="100">
            <div class="card flex-fill">
                <div class="card-body d-flex align-items-center gap-3">
                    <span class="icon-tile" style="background:var(--status-danger-bg);color:var(--status-danger)"><i
                            class="bi bi-bell"></i></span>
                    <div>
                        <div class="text-soft small">Jatuh tempo pekan ini</div>
                        <div class="fs-3 fw-bolder">{{ count($dueSoon) }}</div>
                    </div>
                </div>
            </div>
            <div class="card flex-fill">
                <div class="card-body d-flex align-items-center gap-3">
                    <span class="icon-tile" style="background:var(--border-subtle);color:var(--text-muted)"><i
                            class="bi bi-pause-circle"></i></span>
                    <div>
                        <div class="text-soft small">Langganan nonaktif</div>
                        <div class="fs-3 fw-bolder">{{ $inactiveCount }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- BARIS 2: JATUH TEMPO + DONAT KATEGORI --}}
    <div class="row g-3 mb-3">
        <div class="col-lg-8" data-aos="fade-up">
            <div class="px-1 py-1 card h-100">
                <div class="card-body">
                    <h5 class="fw-bold mb-3">Jadwal Pembayaran</h5>
                    @if (count($dueSoon) == 0)
                        <p class="text-soft mb-0">Tidak ada tagihan yang jatuh tempo dalam 7 hari ke depan.</p>
                    @else
                        @foreach ($dueSoon as $s)
                            <div class="row-item d-flex align-items-center gap-3 py-3">
                                @include('partials.logo', ['src' => $s->logo, 'name' => $s->name, 'size' => 44])
                                <div class="flex-grow-1">
                                    <div class="fw-bold">{{ $s->name }}</div>
                                    <div class="text-soft small">{{ $s->next_due_date->translatedFormat('d M Y') }}</div>
                                </div>
                                <span class="badge-soft" style="background:var(--status-danger-bg);color:var(--status-danger)">
                                    @if ($s->days_left < 0)
                                        Terlambat {{ abs($s->days_left) }} hari
                                    @elseif ($s->days_left == 0)
                                        Hari ini
                                    @else
                                        {{ $s->days_left }} hari lagi
                                    @endif
                                </span>
                                <span class="fw-bold">Rp {{ number_format($s->price, 0, ',', '.') }}</span>
                                <a href="/payments/create?subscription={{ $s->id }}" class="btn btn-amber btn-sm">Catat
                                    pembayaran</a>
                            </div>
                        @endforeach
                    @endif
                </div>
            </div>
        </div>

        <div class="col-lg-4" data-aos="fade-up" data-aos-delay="100">
            <div class="card px-1 py-1 h-100">
                <div class="card-body d-flex flex-column">
                    <h5 class="fw-bold mb-3">Per bulan menurut kategori</h5>
                    @if (count($categoryTotals) == 0)
                        <p class="text-soft mb-0">Belum ada langganan aktif.</p>
                    @else
                        <div class="flex-grow-1 d-flex flex-column justify-content-center">
                            @include('partials.doughnut-chart', [
                                'chartId' => 'categoryChart',
                                'labels' => $categoryLabels,
                                'totals' => $categoryTotals,
                                'colors' => $categoryColors,
                                'centerLabel' => 'Total Pengeluaran',
                                'centerValue' => 'Rp ' . number_format($monthlyTotal, 0, ',', '.'),
                            ])
                            <div class="mt-4">
                                @foreach ($categoryLabels as $i => $label)
                                    <div class="d-flex align-items-center gap-2 py-2">
                                        <span class="dot" style="background:{{ $categoryColors[$i] }}"></span>
                                        <span class="flex-grow-1 text-soft small">{{ $label }}</span>
                                        <span class="fw-bold small">Rp {{ number_format($categoryTotals[$i], 0, ',', '.') }}</span>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    {{-- BARIS 3: LANGGANAN --}}
    <div class="card px-1 py-1 mb-3" data-aos="fade-up">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="fw-bold mb-1">Langganan</h5>
                <a href="/subscriptions" class="link-amber small">Lihat semua</a>
            </div>
            @if (count($latestSubscriptions) == 0)
                <p class="text-soft mb-0">Belum ada langganan. <a href="/subscriptions/create" class="link-amber">Tambah
                        langganan</a></p>
            @else
                <div class="row g-3">
                    @foreach ($latestSubscriptions as $s)
                        <div class="col-md-6 col-xl-4">
                            <div class="d-flex align-items-center gap-3 p-3 rounded-4"
                                style="background:var(--bg-main);border:1px solid var(--border-subtle)">
                                @include('partials.logo', ['src' => $s->logo, 'name' => $s->name, 'size' => 40])
                                <div class="flex-grow-1">
                                    <div class="fw-bold small">{{ $s->name }}</div>
                                    <div class="text-soft" style="font-size:12px">
                                        {{ $s->status == 'aktif' ? 'Jatuh tempo ' . $s->next_due_date->translatedFormat('d M Y') : 'Nonaktif' }}
                                    </div>
                                </div>
                                <span class="fw-bold small">Rp {{ number_format($s->price, 0, ',', '.') }}</span>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>

    {{-- BARIS 4: RIWAYAT + GRAFIK BATANG --}}
    <div class="row g-3">
        <div class="col-lg-7" data-aos="fade-up">
            <div class="card px-1 py-1 h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <h5 class="fw-bold mb-2">Riwayat Pembayaran</h5>
                        <a href="/payments" class="link-amber small">Lihat semua</a>
                    </div>
                    @if (count($payments) == 0)
                        <p class="text-soft mb-0">Belum ada pembayaran. <a href="/payments/create" class="link-amber">Catat
                                pembayaran</a></p>
                    @else
                        @foreach ($payments as $payment)
                            <div class="row-item d-flex align-items-center gap-3 py-3">
                                @include('partials.logo', ['src' => $payment->subscription_logo, 'name' => $payment->subscription_name, 'size' => 36])
                                <div class="flex-grow-1">
                                    <div class="fw-bold small">{{ $payment->subscription_name }}</div>
                                    <div class="text-soft" style="font-size:12px">{{ $payment->paid_at->translatedFormat('d M Y') }}
                                        <span class="text-soft small" style="margin-left: 5px;">{{ $payment->method_name }}</span>
                                    </div>
                                </div>
                                <span class="fw-bold small">Rp {{ number_format($payment->amount, 0, ',', '.') }}</span>
                            </div>
                        @endforeach
                    @endif
                </div>
            </div>
        </div>

        <div class="col-lg-5" data-aos="fade-up" data-aos-delay="100">
            <div class="card px-1 py-1 h-100">
                <div class="card-body d-flex flex-column">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="fw-bold mb-2">Pembayaran 6 bulan</h5>
                        <a href="/analytics" class="link-amber small">Analitik</a>
                    </div>
                    @if (array_sum($chartValues) == 0)
                        <p class="text-soft mb-0">Grafik muncul setelah ada pembayaran yang dicatat.</p>
                    @else
                        @include('partials.bar-chart', ['chartId' => 'barChart', 'labels' => $chartLabels, 'values' => $chartValues, 'fill' => true])
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection
