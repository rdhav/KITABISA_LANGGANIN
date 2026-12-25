@extends('layouts.dashboard')

@section('title', 'Analitik')
@section('heading', 'Analitik')
@section('subheading', 'Ke mana uangmu pergi setiap bulan.')

@section('content')

    {{-- BARIS 1: GRAFIK BATANG + DONAT --}}
    <div class="row g-3 mb-3">

        <div class="col-lg-8" data-aos="fade-up">
            <div class="card h-100">
                <div class="card-body d-flex flex-column">
                    <h5 class="fw-bold mb-1 py-1 px-1">Pembayaran 6 bulan terakhir</h5>
                    @if (array_sum($chartValues) == 0)
                        <p class="text-soft mb-0">Grafik muncul setelah ada pembayaran yang dicatat.</p>
                    @else
                        <p class="text-soft small mb-5">
                            Tertinggi di bulan {{ $highestLabel }}: Rp {{ number_format($highestValue, 0, ',', '.') }}.
                        </p>
                        @include('partials.bar-chart', ['chartId' => 'barChart', 'labels' => $chartLabels, 'values' => $chartValues, 'fill' => true])
                    @endif
                </div>
            </div>
        </div>

        <div class="col-lg-4" data-aos="fade-up" data-aos-delay="100">
            <div class="card py-1 px-1 h-100">
                <div class="card-body d-flex flex-column">
                    <h5 class="fw-bold mb-5">Per bulan menurut kategori</h5>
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

    {{-- BARIS 2: LANGGANAN TERMAHAL --}}
    <div class="card py-1 px-1" data-aos="fade-up">
        <div class="card-body">
            <h5 class="fw-bold mb-3">Langganan termahal per bulan</h5>

            @forelse ($topSubscriptions as $s)
                @php
                    // Hitung persentase lebar progress bar dibanding langganan termahal
                    if ($topCost > 0) {
                        $percent = round($s->monthly_cost / $topCost * 100);
                    } else {
                        $percent = 0;
                    }
                @endphp
                <div class="row-item d-flex align-items-center gap-3 py-3">
                    <span class="icon-tile rounded-circle fw-bold"
                        style="width:30px;height:30px;background:rgba(245,166,35,.14);color:var(--accent-amber);font-size:13px">{{ $loop->iteration }}</span>
                    @include('partials.logo', ['src' => $s->logo, 'name' => $s->name, 'size' => 36])
                    <div class="fw-bold" style="min-width:160px">{{ $s->name }}</div>
                    <div class="flex-grow-1">
                        <div class="progress" style="height:10px;background:var(--border-subtle)">
                            <div class="progress-bar" style="width:{{ $percent }}%;background:var(--accent-amber)"></div>
                        </div>
                    </div>
                    <div class="fw-bold text-end" style="min-width:120px">Rp {{ number_format($s->monthly_cost, 0, ',', '.') }}
                    </div>
                </div>
            @empty
                <p class="text-soft mb-0">Belum ada langganan aktif.</p>
            @endforelse
        </div>
    </div>

@endsection
