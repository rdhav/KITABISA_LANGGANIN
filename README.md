<div align="center">

# LANGGANIN
### Website Pencatat Langganan Digital Berbasis Laravel & MySQL

*Catat langganan rutin, pantau jatuh tempo, hitung pengeluaran bulanan/tahunan secara otomatis, dan kelola riwayat pembayaran tanpa integrasi pihak ketiga.*

![Laravel](https://img.shields.io/badge/Laravel-13-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)
![PHP](https://img.shields.io/badge/PHP-8.3%2B-777BB4?style=for-the-badge&logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-db__langganin-4479A1?style=for-the-badge&logo=mysql&logoColor=white)
![Bootstrap](https://img.shields.io/badge/Bootstrap-5.3-7952B3?style=for-the-badge&logo=bootstrap&logoColor=white)
![Chart.js](https://img.shields.io/badge/Chart.js-Analytics-FF6384?style=for-the-badge&logo=chartdotjs&logoColor=white)
![AOS](https://img.shields.io/badge/AOS-Animations-1F6FEB?style=for-the-badge)

[Fitur Utama](#fitur-utama) • [Tech Stack](#tech-stack) • [Arsitektur & Database](#arsitektur--database) • [Struktur Folder](#struktur-folder-utama) • [Cara Menjalankan](#cara-menjalankan-lokal) • [Aturan Commit](#aturan-commit-git)

</div>

---

## Tentang Proyek

**Langganin** adalah aplikasi web pencatat langganan digital yang dirancang untuk membantu pengguna individu mengelola tagihan berlangganan rutin (seperti *streaming*, musik, penyimpanan *cloud*, atau aplikasi produktivitas) secara terstruktur per akun.

Kode **Models**, **Controllers**, dan **Views** disusun secara sederhana dan eksplisit agar alur MVC, autentikasi *session* manual, validasi, operasi CRUD, serta transaksi database mudah dipahami saat presentasi dan *live coding*.

---

## Fitur Utama

- **Autentikasi & Isolasi Data Per Akun:** Register, login (menggunakan method *raw query* berparameter `User::findByEmail()` di Model), dan logout berbasis *session* manual (`session('user_id')`). Password baru di-hash dengan `Hash::make()`, sedangkan login tetap mendukung pengecekan password *hash* maupun akun lama teks biasa. Seluruh data terpisah per pengguna.
- **Edit Profil, Ganti Password & Hapus Akun (1 Halaman):** Melalui `/profile/edit` (`edit-profile.blade.php`), pengguna memiliki 3 form terpisah:
  - **Edit Profil (`PUT /profile`):** Ubah nama lengkap dan email (dengan pengecekan `unique` yang mengecualikan akun sendiri).
  - **Ganti Kata Sandi (`PUT /profile/password`):** Verifikasi password lama dan konfirmasi password baru sebelum disimpan dalam bentuk *hash*.
  - **Hapus Akun (`DELETE /profile`):** Konfirmasi sebelum menghapus akun beserta seluruh data terkait (`cascadeOnDelete`).
- **Dashboard Ringkas:** Menampilkan total pengeluaran bulanan (tagihan tahunan dibagi 12), estimasi tahunan, jumlah langganan aktif & nonaktif, **Jadwal Pembayaran** 7 hari ke depan (indikator `Terlambat`, `Hari ini`, dan `X hari lagi`), grafik donat per kategori, 6 kartu langganan terbaru, 5 riwayat pembayaran terakhir, serta grafik batang pembayaran 6 bulan terakhir.
- **Manajemen Data Master:** CRUD **Kategori** (`categories`: nama & pilihan warna badge) dan **Metode Pembayaran** (`payment_methods`: nama, jenis `bank`/`e-wallet`, link gambar logo, dan catatan akun). Data yang masih dipakai langganan atau riwayat pembayaran tidak dapat dihapus.
- **Manajemen Langganan (`subscriptions`):** Tambah, edit, hapus dengan konfirmasi, **filter berdasarkan kategori (`pill`)**, **pencarian nama layanan (`q`)**, status (`aktif` / `nonaktif`), pratinjau langsung saat mengisi form, serta 3 pembayaran terakhir di halaman edit.
- **Transaksi Pembayaran (`payments`):** Nominal dan metode pembayaran terisi otomatis dari langganan aktif yang dipilih lengkap dengan pratinjau tanggal jatuh tempo berikutnya. Penyimpanan diproses dalam transaksi database (`DB::beginTransaction()` / `DB::commit()` / `DB::rollBack()`) agar penyimpanan riwayat dan pembaruan `next_due_date` (`+1 bulan` / `+1 tahun`) berjalan aman bersamaan.
- **Analitik & Laporan (`/analytics`):** Visualisasi pembayaran 6 bulan terakhir (dengan sorotan bulan tertinggi), grafik donat pengeluaran bulanan per kategori menggunakan **Chart.js**, serta daftar 5 langganan termahal per bulan lengkap dengan *progress bar*.

---

## Tech Stack

| Kategori | Teknologi | Keterangan |
| :--- | :--- | :--- |
| **Backend** | Laravel 13 (PHP 8.3+) | Routing, Controllers, Eloquent ORM sederhana (`$table`), *Raw Query* di Model, Migrations, Seeders |
| **Database** | MySQL (`db_langganin`) | Dijalankan via XAMPP / Laragon |
| **Frontend** | Blade + Bootstrap 5.3 & Bootstrap Icons (CDN) | Layout responsif tema gelap, form, alert, tabel, *progress bar*, dan konfirmasi hapus |
| **Animasi & Font** | AOS 2.3.4 & Google Font (Inter) | Animasi masuk (*scroll/load animation*) dan tipografi |
| **Visualisasi** | Chart.js 4.4 | Grafik batang 6 bulan & grafik donat per kategori |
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
| `categories` | Master kategori | `id`, `user_id`, `name`, `color` |
| `payment_methods` | Master metode bayar | `id`, `user_id`, `name`, `type`, `logo`, `account_note` |
| `subscriptions` | Data langganan | `id`, `user_id`, `category_id`, `payment_method_id`, `name`, `logo`, `price`, `billing_cycle`, `start_date`, `next_due_date`, `status` |
| `payments` | Riwayat transaksi | `id`, `user_id`, `subscription_id`, `payment_method_id`, `amount`, `paid_at`, `notes` |

> **Aturan Relasi:** Data milik `user` menggunakan `cascadeOnDelete()` (menghapus akun ikut menghapus seluruh datanya). Menghapus `subscription` juga ikut menghapus `payments` terkait (`cascadeOnDelete()`). Sementara `category` dan `payment_method` dilindungi dengan `restrictOnDelete()` dan pengecekan di Controller agar tidak bisa dihapus saat masih digunakan.

---

## Struktur Folder Utama

```text
langganin/
├── app/
│   ├── Http/Controllers/
│   │   ├── AuthController.php           # Login, register, logout, edit profil, ganti password, hapus akun
│   │   ├── DashboardController.php      # Ringkasan pengeluaran, jatuh tempo, & data grafik dashboard
│   │   ├── CategoryController.php       # CRUD kategori
│   │   ├── PaymentMethodController.php  # CRUD metode pembayaran
│   │   ├── SubscriptionController.php   # CRUD langganan + filter kategori & pencarian
│   │   ├── PaymentController.php        # Riwayat & transaksi catat pembayaran (beginTransaction/commit/rollBack)
│   │   └── AnalyticsController.php      # Analitik 6 bulan, kategori, & 5 langganan termahal
│   └── Models/                          # User (dengan findByEmail), Category, PaymentMethod, Subscription, Payment
├── database/
│   ├── migrations/                      # Skema tabel db_langganin
│   └── seeders/                         # DatabaseSeeder, CategorySeeder, PaymentMethodSeeder, SubscriptionSeeder, PaymentSeeder
├── public/
│   └── assets/                          # Custom CSS (theme.css, app.css) & gambar logo/hero
├── resources/views/
│   ├── layouts/                         # auth.blade.php & dashboard.blade.php
│   ├── partials/                        # logo, bar-chart, doughnut-chart
│   ├── auth/                            # login.blade.php & register.blade.php
│   ├── categories/                      # index.blade.php & edit.blade.php
│   ├── payment-methods/                 # index.blade.php & edit.blade.php
│   ├── subscriptions/                   # index.blade.php, create.blade.php, edit.blade.php
│   ├── payments/                        # index.blade.php & create.blade.php
│   ├── analytics/                       # index.blade.php
│   ├── welcome.blade.php                # Landing page
│   ├── dashboard.blade.php              # Halaman utama setelah login
│   └── edit-profile.blade.php           # Edit profil, ganti password, & hapus akun
└── routes/
    └── web.php                          # Definisi seluruh rute aplikasi
```

---

## Cara Menjalankan Lokal

### Prasyarat
- **PHP** `8.3+` (atau `8.4+` jika memakai `vendor/` terkunci yang memeriksa `>= 8.4.1`)
- **Composer**
- **MySQL** (XAMPP / Laragon)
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

4. **Konfigurasi database & session di `.env`**
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=db_langganin
   DB_USERNAME=root
   DB_PASSWORD=

   SESSION_DRIVER=file
   ```

5. **Jalankan migrasi & seeder**
   ```bash
   php artisan migrate:fresh --seed
   ```
   > Pastikan service **MySQL** di XAMPP sudah menyala. Jika database `db_langganin` belum ada, buat terlebih dahulu di phpMyAdmin atau ikuti prompt konfirmasi Laravel.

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
git commit -m "docs: update README to match simplified MVC code"
```

---
