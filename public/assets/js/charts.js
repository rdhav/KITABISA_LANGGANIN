// Fungsi grafik Chart.js untuk Dashboard dan Analitik.
// Dipanggil dari partials/bar-chart dan partials/doughnut-chart.

// Singkat angka sumbu: 200000 jadi '200 rb', 1200000 jadi '1,2 jt'
function shortRupiah(value) {
    if (value >= 1000000) {
        return (value / 1000000).toString().replace(".", ",") + " jt";
    }
    if (value >= 1000) {
        return value / 1000 + " rb";
    }
    return value;
}

// Grafik batang: bulan dengan nilai tertinggi berwarna amber, yang lain abu-abu
function drawBarChart(canvasId, labels, values) {
    var highest = Math.max.apply(null, values);
    var colors = values.map(function (value) {
        return value == highest ? "#F5A623" : "#3B4150";
    });

    new Chart(document.getElementById(canvasId), {
        type: "bar",
        data: {
            labels: labels,
            datasets: [
                { data: values, backgroundColor: colors, borderRadius: 8 },
            ],
        },
        options: {
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false },
                tooltip: {
                    callbacks: {
                        label: function (item) {
                            return "Rp " + item.raw.toLocaleString("id-ID");
                        },
                    },
                },
            },
            scales: {
                x: { grid: { display: false }, ticks: { color: "#8E95A2" } },
                y: {
                    grid: { color: "#2A2D34" },
                    ticks: {
                        color: "#8E95A2",
                        callback: function (value) {
                            return shortRupiah(value);
                        },
                    },
                },
            },
        },
    });
}

// Grafik donat
function drawDoughnutChart(canvasId, labels, totals, colors) {
    new Chart(document.getElementById(canvasId), {
        type: "doughnut",
        data: {
            labels: labels,
            datasets: [
                { data: totals, backgroundColor: colors, borderWidth: 0 },
            ],
        },
        options: {
            cutout: "70%",
            plugins: {
                legend: { display: false },
                tooltip: {
                    callbacks: {
                        label: function (item) {
                            return (
                                item.label +
                                ": Rp " +
                                item.raw.toLocaleString("id-ID")
                            );
                        },
                    },
                },
            },
        },
    });
}
