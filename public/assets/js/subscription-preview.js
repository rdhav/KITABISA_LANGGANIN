// Pratinjau langsung di halaman Tambah dan Edit langganan.
// Dipanggil lewat oninput="updatePreview()" pada nama, link logo, harga, dan siklus tagihan.

function updatePreview() {
    var name = document.getElementById("name").value;
    var logo = document.getElementById("logo").value;
    var price = parseInt(document.getElementById("price").value) || 0;
    var cycle = document.getElementById("billing_cycle").value;

    document.getElementById("previewName").textContent = name || "Nama layanan";
    document.getElementById("previewPrice").textContent =
        "Rp " + price.toLocaleString("id-ID");
    document.getElementById("previewCycle").textContent =
        cycle == "tahunan" ? "/ tahun" : "/ bulan";

    var box = document.getElementById("previewLogo");
    if (logo) {
        box.innerHTML =
            '<img src="' +
            logo +
            '" alt="Logo" class="logo-img" style="width:44px;height:44px">';
    } else {
        box.innerHTML =
            '<span class="logo-img logo-empty" style="width:44px;height:44px">' +
            (name.charAt(0).toUpperCase() || "?") +
            "</span>";
    }
}

updatePreview();
