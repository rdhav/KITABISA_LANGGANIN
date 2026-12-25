{{-- Grafik batang.
$fill = true : grafik mengisi sisa tinggi kartu (kartu harus 'd-flex flex-column')
$fill kosong : tinggi tetap sesuai $height (bawaan 280)
Pakai: @include('partials.bar-chart', ['chartId' => 'barChart', 'labels' => $labels, 'values' => $values, 'fill' =>
true]) --}}
@php
    // Bulan dengan nilai tertinggi diberi warna amber, yang lain abu-abu
    $highest = max($values);
    $barColors = [];
    foreach ($values as $value) {
        $barColors[] = ($value == $highest) ? '#F5A623' : '#3B4150';
    }
    $height = $height ?? 280;
@endphp

@if (!empty($fill))
    <div style="position:relative;flex:1 1 auto;min-height:{{ $height }}px">
        <canvas id="{{ $chartId }}" style="position:absolute;top:0;left:0"></canvas>
    </div>
@else
    <div style="position:relative;height:{{ $height }}px">
        <canvas id="{{ $chartId }}" style="position:absolute;top:0;left:0"></canvas>
    </div>
@endif

    <script>
        // Singkat angka sumbu: 200000 jadi '200 rb', 1200000 jadi '1,2 jt'
        function shortRupiah(value) {
            if (value >= 1000000) {
                return (value / 1000000).toString().replace('.', ',') + ' jt';
            }
            if (value >= 1000) {
                return (value / 1000) + ' rb';
            }
            return value;
        }

        new Chart(document.getElementById('{{ $chartId }}'), {
            type: 'bar',
            data: {
                labels: {!! json_encode($labels) !!},
                datasets: [{ data: {!! json_encode($values) !!}, backgroundColor: {!! json_encode($barColors) !!}, borderRadius: 8 }]
            },
            options: {
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        callbacks: {
                            label: function (item) { return 'Rp ' + item.raw.toLocaleString('id-ID'); }
                        }
                    }
                },
                scales: {
                    x: { grid: { display: false }, ticks: { color: '#8E95A2' } },
                    y: {
                        grid: { color: '#2A2D34' },
                        ticks: { color: '#8E95A2', callback: function (value) { return shortRupiah(value); } }
                    }
                }
            }
        });
    </script>
