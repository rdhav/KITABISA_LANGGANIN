{{-- Grafik batang.
Parameter: $chartId, $labels, $values, $fill (true = isi sisa tinggi kartu), $height (bawaan 280) --}}
@php
    $height = $height ?? 280;
@endphp

@if (!empty($fill))
    <div class="chart-box-fill" style="min-height:{{ $height }}px">
@else
        <div class="chart-box" style="height:{{ $height }}px">
    @endif
        <canvas id="{{ $chartId }}"></canvas>
    </div>

    <script>
        drawBarChart('{{ $chartId }}', {!! json_encode($labels) !!}, {!! json_encode($values) !!});
    </script>
