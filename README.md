# Aplikasi Manajemen Yayasan dan Sekolah

Aplikasi berbasis Laravel untuk mengelola data yayasan dan sekolah dengan fitur CRUD dan relasi one-to-many.

## Fitur Aplikasi

- ✅ Autentikasi (Login & Logout)
- ✅ CRUD Data Yayasan
- ✅ CRUD Data Sekolah
- ✅ Relasi One-to-Many (Satu Yayasan memiliki banyak Sekolah)
- ✅ Validasi Form
- ✅ Database Migration & Seeder
- ✅ Responsive Design dengan Tailwind CSS

## Tech Stack

- Laravel 11
- PHP 8.1+
- MySQL/MariaDB
- Tailwind CSS
- Laragon (Local Development Environment)

## Entity Relationship Diagram (ERD)

Berikut adalah struktur database aplikasi ini:
+----------------+           +----------------+
|    yayasans    |           |    sekolahs    |
+----------------+           +----------------+
| id (PK)        |---------- | id (PK)        |
| nama_yayasan   |    1    * | yayasan_id (FK)|
| alamat         |<--------->| nama_sekolah   |
| no_telp        |   has     | alamat         |
| created_at     |   many    | no_telp        |
| updated_at     |           | created_at     |
+----------------+           | updated_at     |
                             +----------------+

### Relasi:
- **One-to-Many**: Satu yayasan dapat memiliki banyak sekolah
- **Foreign Key**: `yayasan_id` di tabel `sekolahs` merujuk ke `id` di tabel `yayasans`
- **Cascade Delete**: Jika yayasan dihapus, semua sekolah di bawahnya ikut terhapus

## Struktur Tabel

### Tabel `yayasans`
| Kolom         | Tipe Data    | Keterangan                  |
|---------------|--------------|-----------------------------|
| id            | BIGINT(20)   | Primary Key, Auto Increment |
| nama_yayasan  | VARCHAR(100) | Nama yayasan (required)     |
| alamat        | TEXT         | Alamat yayasan (required)   |
| no_telp       | VARCHAR(15)  | Nomor telepon (required)    |
| created_at    | TIMESTAMP    | Waktu dibuat                |
| updated_at    | TIMESTAMP    | Waktu diperbarui            |

### Tabel `sekolahs`
| Kolom        | Tipe Data    | Keterangan                    |
|--------------|--------------|-------------------------------|
| id           | BIGINT(20)   | Primary Key, Auto Increment   |
| yayasan_id   | BIGINT(20)   | Foreign Key ke tabel yayasans |
| nama_sekolah | VARCHAR(100) | Nama sekolah (required)       |
| alamat       | TEXT         | Alamat sekolah (required)     |
| no_telp      | VARCHAR(15)  | Nomor telepon (required)      |
| created_at   | TIMESTAMP    | Waktu dibuat                  |
| updated_at   | TIMESTAMP    | Waktu diperbarui              |

## Langkah-langkah Setup

### 1. Persiapan Environment

#### A. Install Laragon (Windows)
1. Download Laragon dari https://laragon.org/download/
2. Install dan jalankan Laragon
3. Pastikan icon Laragon di taskbar berwarna **hijau**
4. Klik **Start All** untuk menjalankan Apache & MySQL

#### B. Install PHP dan Composer
- Laragon sudah termasuk PHP dan Composer
- Pastikan PHP versi 8.1 atau lebih tinggi

# Struktur Folder Penting

aplikasi-yayasan-sekolah/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── AuthController.php
│   │   │   ├── YayasanController.php
│   │   │   └── SekolahController.php
│   │   └── Middleware/
│   │       └── AuthMiddleware.php
│   └── Models/
│       ├── Yayasan.php
│       └── Sekolah.php
├── bootstrap/
│   └── app.php
├── config/
├── database/
│   ├── migrations/
│   │   ├── xxxx_create_yayasans_table.php
│   │   └── xxxx_create_sekolahs_table.php
│   └── seeders/
│       ├── DatabaseSeeder.php
│       ├── UserSeeder.php
│       ├── YayasanSeeder.php
│       └── SekolahSeeder.php
├── resources/
│   └── views/
│       ├── layouts/
│       │   └── app.blade.php
│       ├── auth/
│       │   └── login.blade.php
│       ├── yayasan/
│       │   ├── index.blade.php
│       │   ├── create.blade.php
│       │   └── edit.blade.php
│       └── sekolah/
│           ├── index.blade.php
│           ├── create.blade.php
│           └── edit.blade.php
├── routes/
│   └── web.php
└── .env