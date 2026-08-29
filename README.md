# 📍 E-Presensi Karyawan - Sistem Absensi Online Berbasis GPS & Foto

[![Laravel](https://img.shields.io/badge/Laravel-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)](https://laravel.com)
[![Bootstrap 5](https://img.shields.io/badge/Bootstrap-7952B3?style=for-the-badge&logo=bootstrap&logoColor=white)](https://getbootstrap.com)
[![PHP](https://img.shields.io/badge/PHP-777BB4?style=for-the-badge&logo=php&logoColor=white)](https://php.net)
[![License](https://img.shields.io/badge/License-MIT-blue.style=for-the-badge)](#license)

**E-Presensi Karyawan** adalah sistem manajemen kehadiran dan presensi karyawan berbasis web secara *real-time*. Aplikasi ini mengintegrasikan teknologi **Geolocation (GPS Radius Validation)** dan **Kamera Swafoto (Selfie Verification)** untuk memastikan kejujuran dan akurasi data absensi karyawan.

Developed with **Laravel Framework** and stylized using the authentic **Dasher UI Bootstrap 5 Admin Dashboard Template**.

---

## 🌟 Fitur Utama

### 📱 Presensi Karyawan (Mobile & Desktop Friendly)
- ⏱️ **Absen Masuk & Absen Pulang:** Alur absensi dinamis yang mendeteksi status presensi hari ini.
- 📍 **Validasi Radius GPS:** Memeriksa jarak lokasi karyawan dari titik kantor utama secara presisi (*Haversine Formula*).
- 📸 **Selfie Verification:** Mengambil foto swafoto karyawan secara *real-time* saat melakukan Absen Masuk dan Absen Pulang.
- 🕒 **Deteksi Keterlambatan:** Menghitung otomatis status Tepat Waktu atau Terlambat berdasarkan batas jam kerja.

### 📊 Dashboard Admin & Rekapitulasi
- 📈 **Grafik Interaktif ApexCharts:** Visualisasi statistik **Tren Kehadiran (Area Chart)** dan **Komposisi Status (Donut Chart)**.
- 📋 **Tabel Rekap Absensi DataTables:** Menampilkan Jam Masuk, Jam Keluar, Foto Masuk, Foto Keluar, Koordinat GPS, serta Status Presensi.
- 🌓 **Dark / Light Mode:** Beralih tema gelap/terang secara seamless.

### ⚙️ Master Data Management
- 👥 **Kelola Karyawan:** Manajemen akun, nama, email, jabatan, dan departemen karyawan.
- 🏢 **Kelola Departemen:** Pengelompokan divisi dan struktur kerja.
- 📍 **Kelola Lokasi Kantor:** Pengaturan titik GPS (Latitude & Longitude), Alamat, serta batas Radius Maksimal Absensi (Meter) dengan tombol **Deteksi GPS Otomatis**.

---

## 🛠️ Teknologi & Dependensi

- **Backend:** Laravel 10, PHP 8.x
- **Frontend Template:** Dasher UI (Bootstrap 5 Admin Template)
- **Icons:** Tabler Webfont & Inline Tabler SVGs
- **Database:** MySQL / MariaDB
- **Charts & Tables:** ApexCharts JS & DataTables Bootstrap 5
- **Web API:** HTML5 Geolocation API, HTML5 Canvas / MediaDevices Camera API

---

## 🚀 Panduan Instalasi (Getting Started)

Prasyarat sebelum menjalankan project:
- PHP >= 8.1
- Composer
- MySQL Database

### Langkah 1: Clone Repository
```bash
git clone https://github.com/Rexshin1/E-Presensi.git
cd E-Presensi
```

### Langkah 2: Install Dependensi Composer
```bash
composer install
```

### Langkah 3: Konfigurasi Environment (`.env`)
Salin file `.env.example` menjadi `.env`:
```bash
cp .env.example .env
```
Buka file `.env` dan sesuaikan kredensial database MySQL Anda:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=absensi_karyawan
DB_USERNAME=root
DB_PASSWORD=
```

### Langkah 4: Generate Application Key & Link Storage
```bash
php artisan key:generate
php artisan storage:link
```

### Langkah 5: Jalankan Migration & Seeder Database
```bash
php artisan migrate --seed
```

### Langkah 6: Jalankan Server Lokal
```bash
php artisan serve
```
Akses aplikasi melalui browser:
- **Form Absensi Karyawan:** `http://127.0.0.1:8000/absen`
- **Dashboard Admin:** `http://127.0.0.1:8000/admin/dashboard`

---

## 🔒 Hak Cipta & Lisensi

- Kode Aplikasi & Pengembang: **Rexshin1**
- Template UI: [Dasher UI Admin Dashboard](https://themewagon.com/themes/dasher/) by CodesCandy & ThemeWagon (MIT License)
