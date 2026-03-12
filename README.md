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


# Struktur Database (ERD)

## Table: `yayasans`
| Kolom         | Tipe Data    | Keterangan                  |
|---------------|--------------|-----------------------------|
| id            | BIGINT(20)   | Primary Key, Auto Increment |
| nama_yayasan  | VARCHAR(100) | Nama yayasan (required)     |
| alamat        | TEXT         | Alamat yayasan (required)   |
| no_telp       | VARCHAR(15)  | Nomor telepon (required)    |
| created_at    | TIMESTAMP    | Waktu dibuat                |
| updated_at    | TIMESTAMP    | Waktu diperbarui            |

---

## Table: `sekolahs`
| Kolom        | Tipe Data    | Keterangan                    |
|--------------|--------------|-------------------------------|
| id           | BIGINT(20)   | Primary Key, Auto Increment   |
| yayasan_id   | BIGINT(20)   | Foreign Key ke tabel yayasans |
| nama_sekolah | VARCHAR(100) | Nama sekolah (required)       |
| alamat       | TEXT         | Alamat sekolah (required)     |
| no_telp      | VARCHAR(15)  | Nomor telepon (required)      |
| created_at   | TIMESTAMP    | Waktu dibuat                  |
| updated_at   | TIMESTAMP    | Waktu diperbarui              |

# Instalasi Project

### 1 Clone repository

```
git clone https://github.com/username/project-yayasan.git
cd project-yayasan
```

### 2 Install dependency

```
composer install
```

### 3 Copy file environment

```
cp .env.example .env
```

### 4 Generate key

```
php artisan key:generate
```

### 5 Setup database di file `.env`

```
DB_DATABASE=nama_database
DB_USERNAME=root
DB_PASSWORD=
```

---

# Migrasi Database

```
php artisan migrate
```

---

# Seeder

```
php artisan db:seed
```

---

# Menjalankan Aplikasi

```
php artisan serve
```

Buka di browser:

```
http://localhost:8000
```

---

Default Login
----------------------
email : admin@test.com
password : password

# Struktur Folder Penting

```
app/
 ├── Models
 │    ├── Yayasan.php
 │    └── Sekolah.php
 │
 ├── Http/Controllers
 │    ├── YayasanController.php
 │    └── SekolahController.php

resources/views
 ├── layouts
 │    └── app.blade.php
 │    
 ├── yayasan
 │    ├── index.blade.php
 │    ├── create.blade.php
 │    └── edit.blade.php
 └── sekolah
      ├── index.blade.php
      ├── create.blade.php
      └── edit.blade.php

      
```

---

# Validasi Penghapusan Yayasan

Yayasan tidak dapat dihapus jika masih memiliki sekolah.

Contoh implementasi di controller:

```
public function destroy(Yayasan $yayasan)
{
    if ($yayasan->sekolah()->exists()) {
        return redirect()->route('yayasan.index')
            ->with('error', 'Yayasan tidak bisa dihapus karena masih memiliki sekolah.');
    }

    $yayasan->delete();

    return redirect()->route('yayasan.index')
        ->with('success', 'Yayasan berhasil dihapus');
}
```

---