@extends('layouts.dashboard')

@section('title', 'Analitik')
@section('heading', 'Analitik')
@section('subheading', 'Ke mana uangmu pergi setiap bulan.')

@section('content')

    {{-- Baris 1: grafik batang dan donat --}}
    <div class="row g-3 mb-3">

        <div class="col-lg-8" data-aos="fade-up">
            <div class="card h-100">
                <div class="card-body d-flex flex-column">
                    <h5 class="fw-bold mb-1">Pembayaran 6 bulan terakhir</h5>
                    @if (array_sum($chartValues) == 0)
                        <p class="text-soft mb-0">Grafik muncul setelah ada pembayaran yang dicatat.</p>
                    @else
                        <p class="text-soft small mb-4">Tertinggi di bulan {{ $highestLabel }}: Rp
                            {{ number_format($highestValue, 0, ',', '.') }}.
                        </p>
                        @include('partials.bar-chart', ['chartId' => 'barChart', 'labels' => $chartLabels, 'values' => $chartValues, 'fill' => true])
                    @endif
                </div>
            </div>
        </div>

        <div class="col-lg-4" data-aos="fade-up" data-aos-delay="100">
            <div class="card h-100">
                <div class="card-body d-flex flex-column">
                    <h5 class="fw-bold mb-5 text-center">Per bulan menurut kategori</h5>
                    @if (count($categoryTotals) == 0)
                        <p class="text-soft mb-0">Belum ada langganan aktif.</p>
                    @else
                        <div class="flex-grow-1 d-flex flex-column justify-content-center">
                            @include('partials.doughnut-chart', [
                                'chartId' => 'categoryChart',
                                'labels' => $categoryLabels,
                                'totals' => $categoryTotals,
                                'colors' => $categoryColors,
                                'centerLabel' => 'Total per bulan',
                                'centerValue' => 'Rp ' . number_format($monthlyTotal, 0, ',', '.'),
                            ])
                        </div>
                    @endif
                </div>
            </div>
        </div>

    </div>

    {{-- Baris 2: langganan termahal --}}
    <div class="card" data-aos="fade-up">
        <div class="card-body">
            <h5 class="fw-bold mb-3">Langganan termahal per bulan</h5>

            @forelse ($topSubscriptions as $s)
                <div class="row-item d-flex align-items-center gap-3 py-3">
                    <span class="icon-tile rounded-circle fw-bold rank-badge">{{ $loop->iteration }}</span>
                    @include('partials.logo', ['src' => $s->logo, 'name' => $s->name, 'size' => 36])
                    <div class="fw-bold col-name">{{ $s->name }}</div>
                    <div class="progress flex-grow-1">
                        <div class="progress-bar" style="width:{{ $s->percent }}%"></div>
                    </div>
                    <div class="fw-bold text-end col-amount">Rp {{ number_format($s->monthly_cost, 0, ',', '.') }}</div>
                </div>
            @empty
                <p class="text-soft mb-0">Belum ada langganan aktif.</p>
            @endforelse
        </div>
    </div>

@endsection
