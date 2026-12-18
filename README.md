<div align="center">

# Langganin
### Website Pencatat Langganan Digital Berbasis Laravel & MySQL

*Catat langganan rutin, pantau jatuh tempo, hitung pengeluaran bulanan/tahunan secara otomatis, dan kelola riwayat pembayaran tanpa integrasi pihak ketiga.*

![Laravel](https://img.shields.io/badge/Laravel-11%20%2F%2012-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)
![PHP](https://img.shields.io/badge/PHP-8.2%2B-777BB4?style=for-the-badge&logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-langganin__db-4479A1?style=for-the-badge&logo=mysql&logoColor=white)
![Bootstrap](https://img.shields.io/badge/Bootstrap-5.3-7952B3?style=for-the-badge&logo=bootstrap&logoColor=white)
![Chart.js](https://img.shields.io/badge/Chart.js-Analytics-FF6384?style=for-the-badge&logo=chartdotjs&logoColor=white)

[Fitur Utama](#fitur-utama) • [Arsitektur & Database](#arsitektur--database) • [Cara Menjalankan](#cara-menjalankan-lokal) • [Pembagian Tim](#pembagian-tugas-tim) • [Aturan Commit](#aturan-commit-git)

</div>

---

## Tentang Proyek

**Langganin** adalah Aplikasi yang dirancang untuk membantu pengguna individu mengelola tagihan berlangganan digital (seperti *streaming*, musik, penyimpanan *cloud*, atau aplikasi produktivitas) secara terstruktur per akun.

---

## Fitur Utama

- **Autentikasi & Isolasi Data Per Akun:** Register, login, dan logout berbasis session (`session('user_id')`) dengan hashing password; seluruh data terpisah per pengguna.
- **Edit Akun Terpadu (1 Halaman):** Perbarui **Nama Lengkap**, **Email**, dan **Password (opsional)** dengan verifikasi password lama hanya saat mengganti sandi.
- **Dashboard Ringkas:** Total pengeluaran bulanan (konversi langganan tahunan `/ 12`), estimasi tahunan, jumlah langganan aktif, serta indikator jatuh tempo (`H-3` dan `Terlambat`).
- **Manajemen Data Master:** CRUD **Kategori** (`categories`) dan **Metode Pembayaran** (`payment_methods`, seperti bank & e-wallet).
- **Manajemen Langganan (`subscriptions`):** Tambah, edit, hapus, filter status (`active` / `inactive`), dan lihat detail langganan melalui modal.
- **Transaksi Pembayaran (`payments`):** Nominal terisi otomatis dari harga langganan, diproses menggunakan `DB::transaction` untuk menyimpan riwayat sekaligus memajukan `next_due_date` (`+1 bulan` / `+1 tahun`).
- **Analitik & Laporan:** Visualisasi pengeluaran per kategori dan per bulan menggunakan **Chart.js**, lengkap dengan sorotan layanan berbiaya tertinggi.

---

## Tech Stack

| Kategori | Teknologi | Keterangan |
| :--- | :--- | :--- |
| **Backend** | Laravel (PHP 8.2/8.3+) | Routing, Controllers, Eloquent ORM, Migrations, Seeders |
| **Database** | MySQL (`langganin_db`) | Dijalankan via XAMPP / Laragon |
| **Frontend** | Blade + Bootstrap 5 (CDN) | Layout responsif, form, alert, dan modal |
| **Visualisasi** | Chart.js | Grafik pengeluaran bulanan & per kategori |
| **Version Control** | Git & GitHub | Conventional Commits |

---

## Arsitektur & Database

Aplikasi menerapkan 5 tabel utama yang saling berelasi per `user_id`:

```text
users
 ├── categories        (1:N) ──┐
 ├── payment_methods   (1:N) ──┼──► subscriptions (1:N) ──► payments
 └── subscriptions     (1:N) ──┘
```

| Tabel | Peran | Kolom Kunci |
| :--- | :--- | :--- |
| `users` | Akun pengguna | `id`, `name`, `email`, `password` |
| `categories` | Master kategori | `id`, `user_id`, `name` |
| `payment_methods` | Master metode bayar | `id`, `user_id`, `name`, `type`, `account_note` |
| `subscriptions` | Data langganan | `id`, `user_id`, `category_id`, `payment_method_id`, `price`, `billing_cycle`, `next_due_date`, `status` |
| `payments` | Riwayat transaksi | `id`, `user_id`, `subscription_id`, `payment_method_id`, `amount`, `paid_at` |

Dokumentasi kebutuhan lengkap tersedia di [`PRD_Langganin.md`](PRD_Langganin.md).

---

## Struktur Folder Utama

```text
langganin/
├── app/
│   ├── Http/Controllers/     # AuthController, ProfileController, CRUD Controllers
│   └── Models/               # User, Category, PaymentMethod, Subscription, Payment
├── database/
│   ├── migrations/           # Skema tabel langganin_db
│   └── seeders/              # DatabaseSeeder (data uji coba awal)
├── resources/views/
│   ├── layouts/              # app.blade.php (master layout)
│   └── ...                   # Blade views (auth, profile, dashboard, CRUD)
├── routes/
│   └── web.php               # Definisi rute aplikasi
└── PRD_Langganin.md          # Product Requirements Document
```

---

## Cara Menjalankan Lokal

### Prasyarat
- **PHP** `8.2` atau `8.3+`
- **Composer**
- **MySQL** (XAMPP)
- **Git**

### Langkah Instalasi

1. **Clone repository**
   ```bash
   git clone <URL_REPOSITORY_KAMU> langganin
   cd langganin
   ```

2. **Install dependensi PHP**
   ```bash
   composer install
   ```

3. **Siapkan file lingkungan (`.env`)**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. **Konfigurasi database di `.env`**
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=langganin_db
   DB_USERNAME=root
   DB_PASSWORD=
   ```

5. **Jalankan migrasi & seeder**
   ```bash
   php artisan migrate:fresh --seed
   ```
   > Pastikan service **MySQL** di XAMPP sudah menyala. Jika database `langganin_db` belum ada, buat terlebih dahulu di phpMyAdmin atau ikuti prompt konfirmasi Laravel.

6. **Jalankan server pengembangan**
   ```bash
   php artisan serve
   ```
   Buka `http://127.0.0.1:8000` di browser.

### Akun Uji Coba (Seeder)
- **Email:** `alvin@langganin.test`
- **Password:** `password123`

---

## Aturan Commit Git

Tim menggunakan standar **Conventional Commits** agar riwayat perubahan rapi dan mudah ditelusuri:

- `feat`: fitur baru untuk pengguna
- `fix`: perbaikan bug
- `docs`: perubahan dokumentasi (`README.md`, `PRD_Langganin.md`, dll.)
- `style`: format kode, tanpa mengubah logika
- `refactor`: merapikan kode tanpa ubah perilaku
- `test`: menambah atau merapikan test
- `chore`: tugas pendukung (config, migrasi awal, seeder)
- `perf`: peningkatan performa
- `build`: perubahan build atau dependensi (`composer.json`, `package.json`)
- `ci`: perubahan CI/CD
- `revert`: membatalkan commit sebelumnya

Contoh:
```bash
git commit -m "docs: add complete GitHub README for Langganin"
```

---
