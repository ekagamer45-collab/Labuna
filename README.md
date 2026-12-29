# 🌿 PT Labuna Jaring Nusantara (labuna.id)

[![PHP Version](https://img.shields.io/badge/PHP-8.0%2B-777BB4?style=for-the-badge&logo=php&logoColor=white)](https://www.php.net/)
[![MySQL](https://img.shields.io/badge/MySQL-8.0%2B-4479A1?style=for-the-badge&logo=mysql&logoColor=white)](https://www.mysql.com/)
[![Tailwind CSS](https://img.shields.io/badge/Tailwind_CSS-3.x-38B2AC?style=for-the-badge&logo=tailwind-css&logoColor=white)](https://tailwindcss.com/)
[![Leaflet.js](https://img.shields.io/badge/Leaflet-1.9.4-199900?style=for-the-badge&logo=leaflet&logoColor=white)](https://leafletjs.com/)
[![License](https://img.shields.io/badge/License-Proprietary-red.svg?style=for-the-badge)](#)

Website resmi dan sistem manajemen konten (CMS) untuk **PT Labuna Jaring Nusantara**, produsen dan pemasok rempah-rempah asli Indonesia berstandar industri dan siap ekspor yang berbasis di Mojokerto, Jawa Timur.

Platform ini mencakup **portal publik perusahaan** yang modern dan responsif serta **dashboard admin (CMS)** untuk mengelola produk, galeri, pesan kontak, dan pemetaan titik persebaran distribusi ke seluruh nusantara.

---

## 📌 Daftar Isi

- [Sekilas Tentang Perusahaan](#-sekilas-tentang-perusahaan)
- [Fitur Utama](#-fitur-utama)
  - [Portal Publik](#portal-publik-website)
  - [Panel Administrasi (CMS)](#panel-administrasi-cms)
  - [Fitur Spesial & Integrasi](#fitur-spesial--integrasi)
- [Teknologi yang Digunakan (Tech Stack)](#-teknologi-yang-digunakan-tech-stack)
- [Struktur Direktori Proyek](#-struktur-direktori-proyek)
- [Persyaratan Sistem](#-persyaratan-sistem)
- [Panduan Instalasi & Pengaturan Lokal](#-panduan-instalasi--pengaturan-lokal)
- [Konfigurasi Database](#-konfigurasi-database)
- [Akun Default Panel Admin](#-akun-default-panel-admin)
- [Endpoint API Spasial](#-endpoint-api-spasial)
- [Panduan Deployment (Live Hosting)](#-panduan-deployment-live-hosting)

---

## 🏢 Sekilas Tentang Perusahaan

**PT Labuna Jaring Nusantara** berfokus pada pengolahan dan distribusi komoditas rempah premium Indonesia (Lada, Kunyit, Kayu Manis, Jahe, Bawang Putih, Ketumbar, dll.) dengan mengusung konsep *"The Modern Apothecary"*. 

- **Pabrik & Operasional**: Mojokerto, Jawa Timur
- **Kapasitas**: 10+ Ton/bulan dengan quality control internal terstandarisasi
- **Jaringan Mitra**: 150+ kelompok tani binaan dari pulau Sumatra, Jawa, hingga Maluku

---

## ✨ Fitur Utama

### Portal Publik (Website)
1. **Beranda (`index.php`)**:
   - Hero banner interaktif dengan animasi gerak dan penawaran nilai utama.
   - Ringkasan metrik perusahaan (jumlah mitra tani, kapasitas bulanan, QC gate, ketepatan pasokan).
   - Showcase produk pilihan, value proposition, dan ajakan kemitraan.
2. **Profil Perusahaan (`profil.php`)**:
   - Sejarah transformasi dari UMKM menjadi Perseroan Terbatas (PT).
   - Visi, misi, komitmen nilai (integritas organik, rantai pasok adil).
3. **Fasilitas Pabrik (`pabrik.php`)**:
   - Gambaran fasilitas produksi, kapasitas penggilingan, higienitas mesin, dan standardisasi kemasan.
4. **Katalog Produk (`produk.php`)**:
   - Daftar produk rempah bubuk dan kemasan botol/pack.
   - Filter produk berdasarkan kategori dan status stok (*Ready Stock*, *Best Seller*).
   - Modal popup rincian spesifikasi produk dan tombol pemesanan langsung via WhatsApp.
5. **Galeri Dokumentasi (`galery.php`)**:
   - Dokumentasi visual fasilitas pabrik, kegiatan produksi, dan katalog foto produk.
6. **Jaringan Distribusi & Peta Interaktif (`distribusi.php` & `peta_persebaran.html`)**:
   - Pemetaan titik distribusi di Pulau Jawa dan Luar Jawa secara real-time.
   - Peta spasial GIS berbasis **Leaflet.js** dengan marker interaktif, filtering wilayah, dan integrasi data GeoJSON.
7. **Kontak & Inquiry (`kontak.php`)**:
   - Formulir pesan kontak terintegrasi penyimpanan database dan pengiriman email otomatis.
   - Tautan langsung WhatsApp customer care serta informasi kontak dan jam operasional.

### Panel Administrasi (CMS)
Terletak pada direktori `/admin/` untuk pengelolaan data website:
- **Dashboard (`/admin/pages/dashboard.php`)**: Ringkasan statistik jumlah produk, total titik distribusi, item galeri, dan pesan masuk.
- **Kelola Produk (`/admin/pages/produk.php`)**: Tambah, edit, perbarui status ketersediaan, ubah badge promosi, dan upload foto kemasan.
- **Kelola Galeri (`/admin/pages/galeri.php`)**: Tambah, hapus, dan atur urutan tampilan foto dokumentasi perusahaan.
- **Kelola Titik Persebaran (`/admin/pages/persebaran.php`)**: Tambah dan kelola koordinat latitude/longitude, nama cabang, dan wilayah persebaran.
- **Manajemen Pengguna (`/admin/pages/user.php`)**: Kelola hak akses akun (`admin` dan `owner`).
- **Autentikasi & Reset Password (`forgot_password.php`, `reset_password.php`)**: Pengamanan login berbasis hash password bcrypt dan token pemulihan via email.

### Fitur Spesial & Integrasi
- 🌐 **Dukungan Multi-Bahasa (18 Bahasa)**: Terintegrasi dengan translator otomatis dan persistensi preferensi bahasa melalui cookie (`labuna_lang`, `googtrans`).
- 🗺️ **Sistem Spasial GeoJSON**: Penyajian data titik logistik real-time melalui endpoint JSON standar RFC 7946.
- 📱 **Desain Sepenuhnya Responsif**: Optimal untuk smartphone, tablet, laptop, dan layar desktop besar.

---

## 🛠 Teknologi yang Digunakan (Tech Stack)

| Komponen | Teknologi |
| :--- | :--- |
| **Backend** | PHP 8.x Native (OOP, PDO, Prepared Statements) |
| **Database** | MySQL / MariaDB (InnoDB, UTF8mb4) |
| **Styling & UI** | Tailwind CSS 3.x, Custom Typography, CSS Glassmorphism |
| **Ikonografi & Font** | Google Fonts (Plus Jakarta Sans, Manrope), Material Symbols, Font Awesome 6 |
| **Animasi** | AOS (Animate On Scroll), CSS Keyframe Animations |
| **Peta Interaktif** | Leaflet.js 1.9.4, OpenStreetMap Tiles, GeoJSON |
| **Email Service** | PHP `mail()` / PHPMailer |

---

## 📂 Struktur Direktori Proyek

```text
labuna.id/
├── .gitignore                      # Berkas yang diabaikan Git
├── index.php                       # Halaman utama / Beranda
├── profil.php                      # Halaman profil korporat
├── pabrik.php                      # Halaman profil pabrik & fasilitas
├── produk.php                      # Halaman katalog produk rempah
├── galery.php                      # Halaman galeri foto & dokumentasi
├── distribusi.php                  # Halaman cakupan distribusi logistik
├── kontak.php                      # Halaman formulir kontak & lokasi
├── peta_persebaran.html            # Visualisasi Leaflet peta interaktif
│
├── api/                            # Endpoint API internal
│   └── persebaran_geojson.php      # Output data sebaran format GeoJSON
│
├── includes/                       # Komponen & helper modular
│   ├── db.php                      # Loader koneksi database
│   ├── header.php                  # Navbar, meta tags & switcher bahasa
│   ├── footer.php                  # Footer global & script assets
│   ├── mailer.php                  # Helper pengiriman email kontak & notifikasi
│   ├── mail_config.php             # Konfigurasi alamat email pengirim/penerima
│   ├── persebaran_helpers.php      # Helper parsing wilayah & pembuatan GeoJSON
│   └── PHPMailerAutoload.php       # Autoloader library PHPMailer
│
├── admin/                          # Panel Pengelola Konten (CMS)
│   ├── index.php                   # Halaman login admin
│   ├── logout.php                  # Proses sign out sesi admin
│   ├── forgot_password.php         # Request reset password
│   ├── reset_password.php          # Eksekusi reset password baru
│   ├── sidebar.php                 # Komponen navigasi menu admin
│   ├── config/                     # Konfigurasi internal admin
│   │   ├── database.php            # Koneksi PDO (Diabaikan Git demi keamanan)
│   │   ├── database.example.php    # Template konfigurasi database untuk Git
│   │   └── koneksi.php             # Script backward compatibility database
│   └── pages/                      # Modul halaman admin
│       ├── dashboard.php           # Ringkasan analitik dan metrik
│       ├── produk.php              # Daftar data produk
│       ├── add_produk.php          # Form penambahan produk baru
│       ├── edit_produk.php         # Form pengubahan produk
│       ├── galeri.php              # Daftar data galeri
│       ├── add_galeri.php          # Form upload foto galeri
│       ├── edit_galeri.php         # Form edit data galeri
│       ├── persebaran.php          # Manajemen koordinat titik persebaran
│       ├── edit_persebaran.php     # Form edit titik persebaran
│       ├── user.php                # Kelola akun administrator
│       ├── add_user.php            # Tambah admin baru
│       ├── edit_user.php           # Ubah data admin
│       └── settings.php            # Pengaturan profil akun aktif
│
├── assets/                         # Asset gambar banner, latar belakang, dan ikon
├── img/                            # Asset foto kemasan dan produk
├── galeryimg/                      # Asset foto galeri dokumentasi
├── Logo Baru/                      # Berkas aset branding logo
├── arcgis_lokasi_cabang.geojson    # Master data GeoJSON cabang
├── database_schema.example.sql     # Skema database bersih untuk Git
├── db_labunaid.sql                 # Dump database MySQL lokal (Diabaikan Git)
└── README.md                       # Dokumentasi resmi proyek
```

---

## 💻 Persyaratan Sistem

- **PHP**: Versi 8.0, 8.1, 8.2, atau 8.3
- **Ekstensi PHP yang dibutuhkan**:
  - `pdo_mysql`
  - `mbstring`
  - `json`
  - `openssl`
  - `curl`
- **Database Server**: MySQL 5.7+ / 8.0+ atau MariaDB 10.4+
- **Web Server**: Apache (dengan `mod_rewrite`) atau Nginx
- **Aplikasi Rekomendasi (Lokal)**: XAMPP, Laragon, MAMP, atau PHP Built-in Server

---

## 🚀 Panduan Instalasi & Pengaturan Lokal

### 1. Salin / Clone Repositori
Tempatkan folder proyek ke dalam direktori web server lokal:
- **XAMPP (Windows)**: `C:\xampp\htdocs\labuna.id`
- **Laragon (Windows)**: `C:\laragon\www\labuna.id`
- **Linux / macOS**: `/var/www/html/labuna.id`

### 2. Impor Basis Data (Database)
1. Buka antarmuka phpMyAdmin di browser: `http://localhost/phpmyadmin/`.
2. Buat database baru bernama:
   ```sql
   CREATE DATABASE db_labunaid CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   ```
3. Pilih database `db_labunaid`, lalu klik menu **Import**.
4. Pilih berkas `database_schema.example.sql` (atau `db_labunaid.sql` jika tersedia di lokal Anda), kemudian jalankan impor sampai selesai.

### 3. Konfigurasi Koneksi Database
Salin template konfigurasi:
```bash
cp admin/config/database.example.php admin/config/database.php
```
File `admin/config/database.php` sudah otomatis diabaikan oleh `.gitignore` sehingga tidak akan terunggah ke Git. Konfigurasi default untuk lokal (XAMPP / Laragon):

```php
// Konfigurasi otomatis untuk Localhost (XAMPP / Laragon)
$host     = 'localhost';
$dbname   = 'db_labunaid';
$username = 'root';
$password = '';
```
> [!NOTE]
> Jika server lokal Anda menggunakan password root MySQL atau nama database yang berbeda, Anda dapat menyesuaikan variabel di dalam berkas tersebut.

### 4. Menjalankan Website
- **Melalui Apache (XAMPP/Laragon)**:
  Buka browser dan akses:
  ```text
  http://localhost/labuna.id/
  ```
- **Melalui PHP Built-in Server**:
  Buka terminal pada direktori proyek, lalu jalankan:
  ```bash
  php -S localhost:8000
  ```
  Akses di browser: `http://localhost:8000/`

---

## 🔐 Akun Default Panel Admin

Halaman login panel admin dapat diakses melalui:
```text
http://localhost/labuna.id/admin/
```

Untuk menambahkan akun administrator baru ke dalam database:
1. Buka tabel `users` di phpMyAdmin.
2. Tambahkan data admin baru dengan role `owner` atau `admin`.
3. Password di-generate menggunakan algoritma bcrypt (contoh via PHP: `password_hash('password_anda', PASSWORD_BCRYPT)`).

---

## 📡 Endpoint API Spasial

Aplikasi menyediakan endpoint JSON untuk integrasi visualisasi peta sebaran:

- **URL**: `/api/persebaran_geojson.php`
- **Method**: `GET`
- **Format Output**: `GeoJSON` (`FeatureCollection`)
- **Contoh Respons**:
```json
{
  "type": "FeatureCollection",
  "features": [
    {
      "type": "Feature",
      "geometry": {
        "type": "Point",
        "coordinates": [106.8167, -6.595]
      },
      "properties": {
        "id": 5,
        "wilayah": "Bogor",
        "cabang": "Bogor",
        "kota_kabupaten": "Bogor",
        "nama_lokasi": "Bogor",
        "kategori": "Jawa"
      }
    }
  ]
}
```

---

## 🌐 Panduan Deployment (Live Hosting)

Ketika melakukan publikasi ke shared hosting (cPanel / Hostinger):
1. Unggah seluruh berkas ke folder `public_html` (atau direktori root domain).
2. Buat database MySQL di panel hosting dan impor skema tabel dari `database_schema.example.sql`.
3. Salin `admin/config/database.example.php` menjadi `admin/config/database.php` di hosting, lalu sesuaikan kredensialnya:
   ```php
   $host     = 'localhost';
   $dbname   = 'NAMA_DATABASE_HOSTING';
   $username = 'USER_DATABASE_HOSTING';
   $password = 'PASSWORD_DATABASE_HOSTING';
   ```
4. Pastikan izin akses (*file permissions*) folder upload berkas (`galeryimg/uploads/`, `img/uploads/`, dan `admin/assets/uploads/`) adalah `755` atau `775` agar fitur unggah gambar berjalan lancar.
5. Konfigurasikan email pada [includes/mail_config.php](file:///includes/mail_config.php) sesuai domain resmi Anda.

---

## 📄 Hak Cipta & Lisensi

Hak cipta dilindungi undang-undang. Seluruh aset grafis, merek dagang, dan kode sumber adalah milik **PT Labuna Jaring Nusantara**. Dilarang mereproduksi atau mendistribusikan tanpa izin tertulis.
