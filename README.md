<div align="center">

# LANGGANIN
### Website Pencatat Langganan Digital Berbasis Laravel & MySQL

*Catat langganan rutin, pantau jatuh tempo, hitung pengeluaran bulanan dan tahunan otomatis, dan simpan riwayat pembayaran tanpa integrasi pihak ketiga.*

![Laravel](https://img.shields.io/badge/Laravel-13-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)
![PHP](https://img.shields.io/badge/PHP-8.3%2B-777BB4?style=for-the-badge&logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-db__langganin-4479A1?style=for-the-badge&logo=mysql&logoColor=white)
![Bootstrap](https://img.shields.io/badge/Bootstrap-5.3-7952B3?style=for-the-badge&logo=bootstrap&logoColor=white)
![Chart.js](https://img.shields.io/badge/Chart.js-Analytics-FF6384?style=for-the-badge&logo=chartdotjs&logoColor=white)
![AOS](https://img.shields.io/badge/AOS-Animations-1F6FEB?style=for-the-badge)

[Tentang](#tentang-proyek) • [Fitur](#fitur-utama) • [Aturan Bisnis](#aturan-bisnis-dan-alur-transaksi) • [Tech Stack](#tech-stack) • [Database](#arsitektur-dan-database) • [Rute](#daftar-rute) • [Folder](#struktur-folder-utama) • [Gaya Kode](#panduan-penulisan-kode) • [Desain](#desain-ui) • [Menjalankan](#cara-menjalankan-lokal) • [Alur Git](#alur-kerja-git) • [Commit](#aturan-commit-git) • [Troubleshooting](#troubleshooting)

</div>

---

## Tentang proyek

**Langganin** adalah aplikasi web pencatat langganan digital. Pengguna mencatat layanan yang dibayar rutin, seperti *streaming*, musik, penyimpanan *cloud*, atau aplikasi produktivitas, lalu melihat total pengeluaran, jatuh tempo terdekat, dan riwayat pembayarannya. Setiap akun hanya melihat datanya sendiri.

| Item | Isi |
| :--- | :--- |
| Judul | Langganin: Aplikasi Manajemen Langganan dan Analisis Pengeluaran Rutin |
| Nama database | `db_langganin` |

---

## Fitur utama

- **Autentikasi dan isolasi data per akun:** register, login, dan logout berbasis *session* manual (`session('user_id')`). Login mencari user lewat *raw query* berparameter `User::findByEmail()` di model, lalu mencocokkan password dengan `Hash::check()`. Password disimpan dengan `Hash::make()`. Setiap query data memakai `where('user_id', ...)`, sehingga akun tidak bisa melihat data akun lain.
- **Edit profil, ganti password, dan hapus akun (satu halaman):** lewat `/profile/edit` (`edit-profile.blade.php`) tersedia tiga form terpisah:
  - **Edit profil (`PUT /profile`):** ubah nama dan email. Pengecekan `unique` mengecualikan akun sendiri.
  - **Ganti kata sandi (`PUT /profile/password`):** password lama diverifikasi, password baru dan konfirmasinya dicocokkan, lalu disimpan sebagai *hash*.
  - **Hapus akun (`DELETE /profile`):** ada konfirmasi. Semua langganan dihapus lebih dulu, lalu akun, sehingga seluruh data terkait ikut hilang.
- **Dashboard:** total pengeluaran per bulan (tagihan tahunan dibagi 12), total per tahun, jumlah langganan aktif dan nonaktif, jadwal pembayaran 7 hari ke depan (label `Terlambat`, `Hari ini`, `X hari lagi`), grafik donat per kategori, enam kartu langganan, lima pembayaran terakhir, dan grafik batang pembayaran 6 bulan.
- **Kategori (`categories`):** CRUD dengan nama dan pilihan warna. Halaman menampilkan kartu tiap kategori beserta total biaya per bulan dan logo layanannya.
- **Metode pembayaran (`payment_methods`):** CRUD dengan nama, jenis (`bank` atau `e-wallet`), link gambar logo, dan catatan akun. Ditampilkan sebagai kartu dompet dua kolom.
- **Langganan (`subscriptions`):** tambah, ubah, dan hapus dengan konfirmasi. Ada filter lewat pill kategori (`?category=`), pencarian nama (`?q=`), status `aktif` atau `nonaktif`, pratinjau langsung saat mengisi form, dan tiga pembayaran terakhir di halaman edit. Logo diambil dari link gambar yang diketik pengguna.
- **Pembayaran (`payments`):** pilih langganan aktif, nominal dan metode terisi otomatis, dan ringkasan jatuh tempo berikutnya muncul sebelum disimpan. Penyimpanan berjalan dalam satu transaksi database. Riwayat tampil sebagai tabel.
- **Analitik (`/analytics`):** grafik batang 6 bulan (bulan tertinggi diberi warna amber), grafik donat per kategori dengan total di tengah, dan lima langganan termahal dengan *progress bar*, semuanya memakai **Chart.js**.
- **Aturan hapus:** kategori atau metode pembayaran yang masih dipakai langganan atau riwayat pembayaran tidak bisa dihapus, dan pesan penolakan muncul di layar.

---

## Aturan bisnis dan alur transaksi

### Perhitungan

- Semua uang berupa bilangan bulat rupiah. Format tampil: `number_format($x, 0, ',', '.')` dengan awalan `Rp`.
- Biaya per bulan: langganan bulanan = harga, langganan tahunan = harga dibagi 12.
- Total per tahun: langganan bulanan dikali 12 ditambah langganan tahunan.
- Jadwal pembayaran: langganan **aktif** dengan `next_due_date` paling lambat 7 hari dari hari ini, termasuk yang sudah lewat.
- Grafik 6 bulan: jumlah `amount` di tabel `payments` per bulan `paid_at`.

### Alur catat pembayaran (design rule transaksi)

```mermaid
flowchart TD
    A(["Mulai: buka Catat pembayaran"]) --> B{"Sudah login?"}
    B -- Tidak --> B1["Arahkan ke halaman login"]
    B -- Ya --> C["Pilih langganan aktif"]
    C --> D["Nominal dan metode terisi otomatis"]
    D --> E["Isi tanggal bayar dan catatan"]
    E --> F{"Validasi lolos?"}
    F -- Tidak --> F1["Tampilkan pesan error di form"]
    F1 --> E
    F -- Ya --> G{"Langganan dan metode milik user, langganan aktif?"}
    G -- Tidak --> G1["Tampilkan pesan tidak valid"]
    G1 --> E
    G -- Ya --> H["Mulai transaksi database"]
    H --> I["Simpan baris baru di tabel payments"]
    I --> J{"Siklus tagihan"}
    J -- Bulanan --> K["next_due_date maju 1 bulan"]
    J -- Tahunan --> L["next_due_date maju 1 tahun"]
    K --> M["Simpan tabel subscriptions"]
    L --> M
    M --> N{"Semua langkah berhasil?"}
    N -- Ya --> O["Commit"]
    N -- Tidak --> P["Rollback dan tampilkan pesan error"]
    O --> Q["Arahkan ke Riwayat dengan pesan sukses"]
    Q --> R(["Selesai"])
    P --> R
```

Dua langkah penyimpanan (menambah `payments` dan menggeser `next_due_date`) dibungkus `DB::beginTransaction()`, `DB::commit()`, dan `DB::rollBack()`. Jika salah satunya gagal, keduanya dibatalkan.

---

## Tech stack

| Kategori | Teknologi | Keterangan |
| :--- | :--- | :--- |
| **Backend** | Laravel 13 (PHP 8.3+) | Routing, Controller, Eloquent sederhana (`where`, `first`, `save`), *raw query* di model, Migration, Seeder |
| **Database** | MySQL (`db_langganin`) | Dijalankan lewat XAMPP atau Laragon |
| **Frontend** | Blade, Bootstrap 5.3, Bootstrap Icons (CDN) | Layout sidebar tema gelap, form, alert, tabel, *progress bar*, konfirmasi hapus |
| **Animasi dan font** | AOS 2.3.4, Google Font Inter | Animasi masuk dan tipografi |
| **Visualisasi** | Chart.js 4.4 | Grafik batang dan donat |
| **Desain** | Figma | Dua belas lebih frame, tema gelap |
| **Version control** | Git dan GitHub | Conventional Commits |

---

## Arsitektur dan database

```mermaid
erDiagram
    users ||--o{ categories : memiliki
    users ||--o{ payment_methods : memiliki
    users ||--o{ subscriptions : memiliki
    users ||--o{ payments : mencatat
    categories ||--o{ subscriptions : mengelompokkan
    payment_methods ||--o{ subscriptions : dipakai_langganan
    payment_methods ||--o{ payments : dipakai_pembayaran
    subscriptions ||--o{ payments : memiliki
```

**Tabel master:** `categories`, `payment_methods`, `subscriptions`. **Tabel transaksi:** `payments`. **Tabel pendukung:** `users`.

| Tabel | Kolom | Tipe | Key dan null |
| :--- | :--- | :--- | :--- |
| `users` | `id` | bigint unsigned | PK |
| | `name` | varchar(255) | not null |
| | `email` | varchar(255) | unique, not null |
| | `password` | varchar(255) | not null (hash) |
| `categories` | `id` | bigint unsigned | PK |
| | `user_id` | bigint unsigned | FK `users`, not null |
| | `name` | varchar(50) | not null |
| | `color` | varchar(7) | not null, default `#F5A623` |
| `payment_methods` | `id` | bigint unsigned | PK |
| | `user_id` | bigint unsigned | FK `users`, not null |
| | `name` | varchar(50) | not null |
| | `type` | varchar(20) | not null (`bank` atau `e-wallet`) |
| | `logo` | varchar(500) | null (link gambar) |
| | `account_note` | varchar(100) | null |
| `subscriptions` | `id` | bigint unsigned | PK |
| | `user_id` | bigint unsigned | FK `users`, not null |
| | `category_id` | bigint unsigned | FK `categories`, not null |
| | `payment_method_id` | bigint unsigned | FK `payment_methods`, not null |
| | `name` | varchar(100) | not null |
| | `logo` | varchar(500) | null (link gambar) |
| | `price` | int unsigned | not null (rupiah) |
| | `billing_cycle` | varchar(10) | not null (`bulanan` atau `tahunan`) |
| | `start_date` | date | not null |
| | `next_due_date` | date | not null |
| | `status` | varchar(10) | not null, default `aktif` |
| `payments` | `id` | bigint unsigned | PK |
| | `user_id` | bigint unsigned | FK `users`, not null |
| | `subscription_id` | bigint unsigned | FK `subscriptions`, not null |
| | `payment_method_id` | bigint unsigned | FK `payment_methods`, not null |
| | `amount` | int unsigned | not null (rupiah) |
| | `paid_at` | date | not null |
| | `notes` | varchar(255) | null |

Setiap tabel juga punya `created_at` dan `updated_at`.

> **Aturan relasi:** data milik `user` memakai `cascadeOnDelete()`. Menghapus `subscription` ikut menghapus `payments` terkait. `category` dan `payment_method` memakai `restrictOnDelete()` dan dicek di controller supaya tidak terhapus saat masih dipakai. Karena itu `destroyAccount()` menghapus langganan lebih dulu sebelum akun.

---

## Daftar rute

| Method | URL | Controller | Fungsi |
| :-: | :--- | :--- | :--- |
| GET | `/` | closure | Welcome (user login diarahkan ke dashboard) |
| GET, POST | `/login` | `AuthController` | Form dan proses masuk |
| GET, POST | `/register` | `AuthController` | Form dan proses daftar |
| POST | `/logout` | `AuthController` | Keluar |
| GET | `/dashboard` | `DashboardController` | Dashboard |
| GET | `/profile/edit` | `AuthController` | Halaman profil |
| PUT | `/profile` | `AuthController` | Ubah nama dan email |
| PUT | `/profile/password` | `AuthController` | Ganti password |
| DELETE | `/profile` | `AuthController` | Hapus akun |
| GET, POST | `/categories` | `CategoryController` | Daftar dan tambah |
| GET | `/categories/{id}/edit` | `CategoryController` | Form edit |
| PUT, DELETE | `/categories/{id}` | `CategoryController` | Ubah dan hapus |
| GET, POST | `/payment-methods` | `PaymentMethodController` | Daftar dan tambah |
| GET | `/payment-methods/{id}/edit` | `PaymentMethodController` | Form edit |
| PUT, DELETE | `/payment-methods/{id}` | `PaymentMethodController` | Ubah dan hapus |
| GET, POST | `/subscriptions` | `SubscriptionController` | Daftar (filter, cari) dan tambah |
| GET | `/subscriptions/create` | `SubscriptionController` | Form tambah |
| GET | `/subscriptions/{id}/edit` | `SubscriptionController` | Form edit |
| PUT, DELETE | `/subscriptions/{id}` | `SubscriptionController` | Ubah dan hapus |
| GET, POST | `/payments` | `PaymentController` | Riwayat dan simpan pembayaran |
| GET | `/payments/create` | `PaymentController` | Form catat pembayaran |
| GET | `/analytics` | `AnalyticsController` | Analitik |

---

## Struktur folder utama

```text
langganin/
├── app/
│   ├── Http/Controllers/
│   │   ├── AuthController.php           # Login, register, logout, profil, ganti password, hapus akun
│   │   ├── DashboardController.php      # Ringkasan pengeluaran, jatuh tempo, data grafik
│   │   ├── CategoryController.php       # CRUD kategori
│   │   ├── PaymentMethodController.php  # CRUD metode pembayaran
│   │   ├── SubscriptionController.php   # CRUD langganan, filter kategori, pencarian
│   │   ├── PaymentController.php        # Riwayat dan transaksi catat pembayaran
│   │   └── AnalyticsController.php      # Analitik 6 bulan, kategori, langganan termahal
│   └── Models/                          # User (findByEmail), Category, PaymentMethod, Subscription, Payment
├── database/
│   ├── migrations/                      # Skema tabel db_langganin
│   └── seeders/                         # DatabaseSeeder dan seeder data contoh
├── public/
│   └── assets/
│       ├── css/                         # theme.css, app.css, auth.css, welcome.css
│       ├── js/                          # app.js (AOS), charts.js, subscription-preview.js, payment-form.js
│       └── img/                         # Logo dan gambar hero
├── resources/views/
│   ├── layouts/                         # auth.blade.php dan dashboard.blade.php
│   ├── partials/                        # logo, bar-chart, doughnut-chart
│   ├── auth/                            # login dan register
│   ├── categories/                      # index dan edit
│   ├── payment-methods/                 # index dan edit
│   ├── subscriptions/                   # index, create, edit
│   ├── payments/                        # index dan create
│   ├── analytics/                       # index
│   ├── welcome.blade.php                # Halaman awal
│   ├── dashboard.blade.php              # Halaman utama setelah login
│   └── edit-profile.blade.php           # Profil, ganti password, hapus akun
└── routes/
    └── web.php                          # Seluruh rute aplikasi
```

---

## Panduan penulisan kode

Aturan ini berlaku untuk semua anggota supaya kode seragam dan bisa dijelaskan.

1. **Ikuti gaya materi kuliah.** Pakai Route, Controller, Eloquent dasar (`where()->get()`, `->first()`, `new Model()` lalu `->save()`), Blade, dan JavaScript dasar. Jangan menambah Breeze, Livewire, Vue, atau React.
2. **Pola controller.** Setiap method berurutan: cek login (`session('user_id')`), ambil data milik user (`where('user_id', $userId)`), validasi (`$request->validate`), simpan, lalu redirect dengan `->with('success', ...)` atau `->with('error', ...)`.
3. **Keamanan data.** Setiap query data pengguna wajib memakai `where('user_id', $userId)`. Setiap form wajib `@csrf`, dan form PUT atau DELETE wajib `@method`. Hapus selalu lewat form DELETE dengan `confirm()`.
4. **Penamaan.** File, folder, URL, dan variabel memakai bahasa Inggris. Teks yang dilihat pengguna dan komentar kode memakai bahasa Indonesia.
5. **Tampilan.** Halaman setelah login memakai `@extends('layouts.dashboard')`. Warna memakai variabel dari `theme.css`. Gaya yang berulang dijadikan kelas di `app.css`, bukan `style` inline. Blok kosong memakai `@forelse`.
6. **Satu halaman satu PIC.** Jangan mengubah file halaman milik anggota lain tanpa memberi tahu PIC-nya di Issue.
7. **Jangan diubah tanpa diskusi tim:** nama database, nama dan struktur tabel, palet warna, dan nama route.

Contoh pola controller:

```php
public function index()
{
    // 1. Cek login session
    $userId = session('user_id');
    if (!$userId) {
        return redirect('/login')->with('error', 'Silakan login terlebih dahulu.');
    }

    // 2. Ambil data milik user yang login
    $categories = Category::where('user_id', $userId)->orderBy('name')->get();

    return view('categories.index', compact('categories'));
}
```

---

## Desain UI

- **Layout:** sidebar kiri (264 px) dan konten di kanan, tema gelap, animasi masuk AOS.
- **Palet warna (`public/assets/css/theme.css`):**

| Peran | Warna | Variabel |
| :--- | :--- | :--- |
| Latar utama | `#111214` | `--bg-main` |
| Kartu | `#1A1C20` | `--bg-card` |
| Garis | `#2A2D34` | `--border-subtle` |
| Teks utama | `#EAECEF` | `--text-primary` |
| Teks redup | `#8E95A2` | `--text-muted` |
| Aksen tombol utama | `#F5A623` | `--accent-amber` |
| Aktif dan sukses | `#34D399` | `--status-active` |
| Jatuh tempo dan error | `#F87171` | `--status-danger` |

- **Tombol:** `btn-amber` (aksi utama) dan `btn-ghost` (aksi sekunder).
- **Logo layanan dan metode pembayaran:** berasal dari link gambar yang diketik pengguna dan dipakai langsung sebagai `src`. Jika link kosong, tampil kotak abu-abu berisi huruf pertama.

---

## Cara menjalankan lokal

### Prasyarat

- **PHP** `8.3+` (atau `8.4+` jika `vendor/` terkunci memeriksa `>= 8.4.1`)
- **Composer**
- **MySQL** (XAMPP atau Laragon)
- **Git**

### Langkah instalasi

1. **Clone repository**
   ```bash
   git clone <URL_REPOSITORY_KELOMPOK> langganin
   cd langganin
   ```

2. **Pasang dependensi PHP**
   ```bash
   composer install
   ```

3. **Siapkan file lingkungan**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. **Atur database dan session di `.env`**
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=db_langganin
   DB_USERNAME=root
   DB_PASSWORD=

   SESSION_DRIVER=file
   CACHE_STORE=file
   QUEUE_CONNECTION=sync
   APP_LOCALE=id
   ```
   `APP_LOCALE=id` membuat tanggal tampil sebagai "22 Des 2026".

5. **Jalankan migrasi dan seeder**
   ```bash
   php artisan migrate:fresh --seed
   ```
   Pastikan MySQL sudah menyala. Jika database `db_langganin` belum ada, buat dulu di phpMyAdmin atau jawab *yes* pada pertanyaan Laravel.

6. **Jalankan server**
   ```bash
   php artisan serve
   ```
   Buka `http://127.0.0.1:8000`.

### Akun uji coba (seeder)

- **Email:** `alvin@langganin.test`
- **Password:** `password123`

---

## Alur kerja Git

1. **Atur identitas Git** dengan nama dan email yang sama dengan akun GitHub masing-masing. Kalau emailnya berbeda, commit tidak tercatat sebagai kontribusi di profilmu.
   ```bash
   git config user.name "Nama Kamu"
   git config user.email "email-akun-github@contoh.com"
   ```
2. **Ambil versi terbaru** sebelum mulai bekerja.
   ```bash
   git checkout main
   git pull origin main
   ```
3. **Buat branch per halaman**, dengan nama `feature/nama-halaman`.
   ```bash
   git checkout -b feature/subscriptions
   ```
4. **Commit kecil dan rutin** dengan pesan sesuai [aturan commit](#aturan-commit-git).
   ```bash
   git add .
   git commit -m "feat: tambah filter kategori pada daftar langganan"
   git push origin feature/subscriptions
   ```
5. **Buka Pull Request** ke `main`, hubungkan dengan Issue halaman (tulis `Closes #nomor` di deskripsi), minta ketua atau satu anggota lain meninjau, lalu *merge*.
6. **Jangan commit** file `.env`, folder `vendor/`, atau `node_modules/`. Ketiganya sudah ada di `.gitignore`.

---

## Aturan commit Git

Tim memakai **Conventional Commits** supaya riwayat perubahan rapi dan mudah ditelusuri:

- `feat`: fitur baru untuk pengguna
- `fix`: perbaikan bug
- `docs`: perubahan dokumentasi (`README.md`, PRD, dan sejenisnya)
- `style`: format kode, tanpa mengubah logika
- `refactor`: merapikan kode tanpa mengubah perilaku
- `test`: menambah atau merapikan test
- `chore`: tugas pendukung (config, migrasi awal, seeder)
- `perf`: peningkatan performa
- `build`: perubahan build atau dependensi (`composer.json`, `package.json`)
- `ci`: perubahan CI/CD
- `revert`: membatalkan commit sebelumnya

Pesan commit ditulis dengan huruf kecil dan menjelaskan satu perubahan. Contoh:

```bash
git commit -m "feat: tambah catat pembayaran dengan database transaction"
git commit -m "fix: perbaiki urutan hapus akun agar langganan terhapus lebih dulu"
git commit -m "docs: perbarui README sesuai kode terbaru"
```

---

## Troubleshooting

| Masalah | Penyebab dan solusi |
| :--- | :--- |
| Tampilan tanpa CSS | File CSS tidak ditemukan. Pastikan ada di `public/assets/css/` dan layout memakai `asset('assets/css/...')`. Tekan Ctrl+F5 setelah mengubah CSS. |
| Grafik kosong | `chart.js` atau `assets/js/charts.js` belum termuat. Buka console browser (F12) dan cek error 404. |
| Tanggal tampil dalam bahasa Inggris | Tambahkan `APP_LOCALE=id` di `.env`, lalu `php artisan config:clear`. |
| Error 419 saat menyimpan form | Form belum memakai `@csrf`. |
| Hapus akun gagal | Langganan harus dihapus lebih dulu di `destroyAccount()` karena foreign key `restrict`. |
| Kolom `amount` tampil desimal | Migration `payments` memakai `decimal`. Ubah ke `unsignedInteger('amount')` lalu `php artisan migrate:fresh --seed`. |
| Error `Class not found` setelah `composer install` | Hapus folder `vendor/`, jalankan `composer clear-cache`, lalu `composer install` lagi. |
