{{-- Grafik donat dengan teks di tengah.
Pakai: @include('partials.doughnut-chart', ['chartId' => 'categoryChart', 'labels' => $labels, 'totals' => $totals,
'colors' => $colors, 'centerLabel' => 'Total per bulan', 'centerValue' => 'Rp 1.000.000']) --}}
<div style="position:relative;width:300px;height:300px;margin:0 auto">
    <canvas id="{{ $chartId }}"></canvas>

    {{-- Teks di tengah lingkaran --}}
    <div class="position-absolute top-50 start-50 translate-middle text-center">
        <div class="text-soft small">{{ $centerLabel }}</div>
        <div class="fw-bolder fs-5">{{ $centerValue }}</div>
    </div>
</div>

<script>
    new Chart(document.getElementById('{{ $chartId }}'), {
        type: 'doughnut',
        data: {
            labels: {!! json_encode($labels) !!},
            datasets: [{ data: {!! json_encode($totals) !!}, backgroundColor: {!! json_encode($colors) !!}, borderWidth: 0 }]
        },
        options: {
            cutout: '70%',
            plugins: {
                legend: { display: false },
                tooltip: {
                    callbacks: {
                        label: function (item) { return item.label + ': Rp ' + item.raw.toLocaleString('id-ID'); }
                    }
                }
            }
        }
    });
</script>
