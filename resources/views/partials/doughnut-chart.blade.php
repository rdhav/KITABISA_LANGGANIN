{{-- Grafik donat dengan teks di tengah dan legenda di bawahnya.
Parameter: $chartId, $labels, $totals, $colors, $centerLabel, $centerValue --}}
<div class="doughnut-box">
    <canvas id="{{ $chartId }}"></canvas>

    {{-- Teks di tengah lingkaran --}}
    <div class="position-absolute top-50 start-50 translate-middle text-center">
        <div class="text-soft small">{{ $centerLabel }}</div>
        <div class="fw-bolder fs-5">{{ $centerValue }}</div>
    </div>
</div>

{{-- Legenda --}}
<div class="mt-4">
    @foreach ($labels as $i => $label)
        <div class="d-flex align-items-center gap-2 py-2">
            <span class="dot" style="background:{{ $colors[$i] }}"></span>
            <span class="flex-grow-1 text-soft small">{{ $label }}</span>
            <span class="fw-bold small">Rp {{ number_format($totals[$i], 0, ',', '.') }}</span>
        </div>
    @endforeach
</div>

<script>
    drawDoughnutChart('{{ $chartId }}', {!! json_encode($labels) !!}, {!! json_encode($totals) !!}, {!! json_encode($colors) !!});
</script>
