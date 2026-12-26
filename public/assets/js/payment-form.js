// Form catat pembayaran: isi otomatis nominal dan metode, lalu tampilkan jatuh tempo sekarang dan berikutnya.

var months = [
    "Jan",
    "Feb",
    "Mar",
    "Apr",
    "Mei",
    "Jun",
    "Jul",
    "Agu",
    "Sep",
    "Okt",
    "Nov",
    "Des",
];

// Ubah objek tanggal menjadi teks seperti '22 Des 2026'
function formatDate(date) {
    return (
        date.getDate() +
        " " +
        months[date.getMonth()] +
        " " +
        date.getFullYear()
    );
}

// Tambah bulan ke tanggal berformat '2026-12-22'.
// Jika tanggalnya tidak ada di bulan tujuan (31 Jan + 1 bulan), dipakai tanggal terakhir bulan itu.
function addMonths(dateString, count) {
    var parts = dateString.split("-");
    var year = parseInt(parts[0]);
    var month = parseInt(parts[1]) - 1 + count; // bulan di JavaScript mulai dari 0
    var day = parseInt(parts[2]);
    var lastDay = new Date(year, month + 1, 0).getDate();
    if (day > lastDay) {
        day = lastDay;
    }
    return new Date(year, month, day);
}

// Isi nominal dan metode dari langganan yang dipilih
function fillFromSubscription() {
    var select = document.getElementById("subscription_id");
    var option = select.options[select.selectedIndex];
    if (option.value == "") {
        return;
    }
    document.getElementById("amount").value = option.dataset.price;
    document.getElementById("payment_method_id").value = option.dataset.method;
}

// Tampilkan jatuh tempo sekarang dan berikutnya
function updateSummary() {
    var select = document.getElementById("subscription_id");
    var option = select.options[select.selectedIndex];
    if (option.value == "") {
        document.getElementById("dueNow").textContent = "-";
        document.getElementById("dueNext").textContent = "-";
        return;
    }
    var count = option.dataset.cycle == "tahunan" ? 12 : 1;
    document.getElementById("dueNow").textContent = formatDate(
        addMonths(option.dataset.due, 0),
    );
    document.getElementById("dueNext").textContent = formatDate(
        addMonths(option.dataset.due, count),
    );
}

// Saat halaman dibuka: kalau langganan sudah terpilih (dari dashboard) dan nominal masih kosong, isi otomatis
if (document.getElementById("amount").value == "") {
    fillFromSubscription();
}
updateSummary();
