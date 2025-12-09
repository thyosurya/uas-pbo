# Sistem Manajemen Prestasi Mahasiswa

Tugas Ujian Akhir Matakuliah Pemrograman Berorientasi Objek

---

## Anggota Tim

| No | Nama | NIM |
|---|---|---|
| 1 | Moh. Radithyo Surya | 531424113 |
| 2 | Firmansyah N Salilama | 531424106 |
| 3 | Tiara Novi Utari | 531424099 |

---

## Deskripsi Proyek

Sistem manajemen prestasi mahasiswa berbasis web yang dirancang untuk memudahkan administrator mengelola data prestasi mahasiswa secara efisien. Aplikasi ini dibangun menggunakan prinsip-prinsip Pemrograman Berorientasi Objek (OOP) dan teknologi modern web development.

### Fitur Utama

- Dashboard admin dengan tampilan ringkas data prestasi dan mahasiswa
- Manajemen prestasi: tambah, edit, dan hapus data prestasi
- Unggah foto bukti prestasi dengan preview dan validasi
- Kategori tingkat: Lokal, Universitas, Nasional, Internasional
- Manajemen mahasiswa dan data terdaftar
- Laporan prestasi dengan filter dan sorting
- Sistem autentikasi untuk admin dan mahasiswa
- Antarmuka responsif untuk berbagai ukuran perangkat

---

## Teknologi yang Digunakan

### Backend
- Laravel 12: Framework PHP modern untuk backend
- SQLite/MySQL: Database management system
- PHP 8.2+: Bahasa pemrograman server-side

### Frontend
- Blade Template: Template engine dari Laravel
- HTML5 dan CSS3: Markup dan styling
- JavaScript ES6+: Interaktivitas dinamis
- Tailwind CSS dan Custom CSS: Styling responsif
- Vite: Build tool untuk aset frontend

### Development Tools
- Composer: Package manager untuk PHP
- npm/Node.js: Package manager untuk JavaScript
- Git: Version control system
- PHPUnit: Framework testing

---

## Struktur Proyek

```
pbo/
├── app/
│   ├── Http/
│   │   └── Controllers/
│   │       ├── AdminPrestasiController.php
│   │       ├── AdminMahasiswaController.php
│   │       └── ...
│   └── Models/
│       ├── Prestasi.php
│       ├── Mahasiswa.php
│       ├── Admin.php
│       └── User.php
├── database/
│   ├── migrations/
│   │   ├── 2025_10_26_115754_mahasiswa.php
│   │   ├── 2025_10_26_115800_prestasi.php
│   │   ├── 2025_11_23_000001_add_foto_and_lokal_to_prestasi.php
│   │   └── ...
│   └── seeders/
│       ├── AdminSeeder.php
│       ├── MahasiswaSeeder.php
│       └── PrestasiSeeder.php
├── resources/
│   └── views/
│       ├── admin/
│       │   ├── dashboard.blade.php
│       │   ├── prestasi.blade.php
│       │   ├── mahasiswa.blade.php
│       │   └── laporan.blade.php
│       ├── auth/
│       └── welcome.blade.php
├── routes/
│   ├── web.php
│   └── console.php
├── public/
│   ├── images/
│   │   ├── prestasi/
│   │   └── logo.png
│   └── index.php
├── composer.json
├── package.json
├── .env.example
└── README.md
```

---

## Cara Menjalankan

### Prasyarat
- PHP 8.2 atau lebih tinggi
- Composer
- Node.js dan npm
- SQLite atau MySQL

### Langkah Instalasi

1. Clone Repository
   ```bash
   git clone <repository-url>
   cd pbo
   ```

2. Install Dependencies
   ```bash
   # Install PHP dependencies
   composer install
   
   # Install Node dependencies
   npm install
   ```

3. Konfigurasi Environment
   ```bash
   # Copy file environment
   cp .env.example .env
   
   # Generate application key
   php artisan key:generate
   ```

4. Setup Database
   ```bash
   # Jalankan migrasi database
   php artisan migrate
   
   # Seed database dengan data dummy (opsional)
   php artisan migrate:fresh --seed
   ```

5. Build Assets Frontend
   ```bash
   # Development mode
   npm run dev
   
   # Production build
   npm run build
   ```

6. Jalankan Aplikasi
   ```bash
   # Start Laravel development server
   php artisan serve
   
   # Aplikasi dapat diakses di http://localhost:8000
   ```

---

## Database Schema

### Tabel mahasiswas
```sql
CREATE TABLE mahasiswas (
    nim VARCHAR(15) PRIMARY KEY,
    nama VARCHAR(255) NOT NULL,
    email VARCHAR(255) UNIQUE,
    alamat TEXT,
    no_hp VARCHAR(15),
    created_at TIMESTAMP,
    updated_at TIMESTAMP
);
```

### Tabel prestasi
```sql
CREATE TABLE prestasi (
    id_prestasi BIGINT PRIMARY KEY AUTO_INCREMENT,
    nim VARCHAR(15) NOT NULL,
    nama_lomba VARCHAR(100) NOT NULL,
    tingkat ENUM('Lokal', 'Universitas', 'Nasional', 'Internasional'),
    tahun YEAR NOT NULL,
    kategori VARCHAR(100),
    juara VARCHAR(50),
    keterangan TEXT,
    file_bukti VARCHAR(255),
    foto VARCHAR(255),
    created_at TIMESTAMP,
    updated_at TIMESTAMP,
    FOREIGN KEY (nim) REFERENCES mahasiswas(nim)
);
```

### Tabel admins
```sql
CREATE TABLE admins (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    nama VARCHAR(255) NOT NULL,
    email VARCHAR(255) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP,
    updated_at TIMESTAMP
);
```

---

## Autentikasi

### Kredensial Admin Default
- Email: admin@example.com
- Password: password (dari seeder default)

### Fitur Keamanan
- Password hashing menggunakan bcrypt
- Proteksi CSRF pada setiap form
- Manajemen session
- Middleware authentication untuk routes yang dilindungi

---

## Fitur Aplikasi

### Dashboard
- Tampilan ringkas jumlah mahasiswa, prestasi, dan laporan
- Statistik prestasi berdasarkan tingkat kompetisi
- Akses cepat ke halaman manajemen

### Manajemen Prestasi
- Tambah prestasi: Form modal dengan input NIM, nama lomba, tingkat, tahun, kategori, deskripsi
- Upload foto: Preview gambar sebelum submit, validasi format dan ukuran (maksimal 2MB)
- Edit prestasi: Ubah data prestasi dan foto
- Hapus prestasi: Delete dengan konfirmasi
- Filter dan pencarian: Cari prestasi berdasarkan nama

### Manajemen Mahasiswa
- Daftar semua mahasiswa yang terdaftar
- Tambah, edit, hapus data mahasiswa
- Lihat detail prestasi per mahasiswa

### Laporan
- Laporan prestasi dengan filter berdasarkan:
  - Tingkat kompetisi (Lokal, Universitas, Nasional, Internasional)
  - Tahun penyelenggaraan
  - Kategori lomba
- Export laporan ke PDF/Excel

---

## Prinsip Pemrograman Berorientasi Objek yang Diterapkan

### Encapsulation
- Properties model dengan visibility modifiers
- Fillable attributes di Eloquent Models

### Inheritance
- Model mewarisi dari Eloquent Model
- Controller mewarisi dari base Controller
- Middleware hierarchy

### Polymorphism
- Relationship polymorphic (HasMany, BelongsTo)
- Request validation rules yang bervariasi

### Abstraction
- Interface-based approach pada Authentication
- Repository pattern dalam data access
- Service layer untuk business logic

### Single Responsibility Principle
- Model: menangani data dan relationship
- Controller: menangani request dan response
- Service: menangani business logic

### Dependency Injection
- Constructor injection di Controller
- Service container di Laravel

---

## Testing

```bash
# Jalankan unit tests
php artisan test

# Jalankan test spesifik
php artisan test tests/Feature/PrestasiTest.php

# Jalankan dengan coverage report
php artisan test --coverage
```

---

## API Endpoints

```
POST   /admin/login              Login admin
GET    /admin/dashboard          Dashboard utama
GET    /admin/prestasi           Daftar prestasi
POST   /admin/prestasi           Tambah prestasi baru
PUT    /admin/prestasi/{id}      Update prestasi
DELETE /admin/prestasi/{id}      Hapus prestasi
GET    /admin/mahasiswa          Daftar mahasiswa
POST   /admin/mahasiswa          Tambah mahasiswa baru
PUT    /admin/mahasiswa/{nim}    Update data mahasiswa
DELETE /admin/mahasiswa/{nim}    Hapus data mahasiswa
GET    /admin/laporan            Tampil laporan prestasi
```

---

## Troubleshooting

### Upload foto tidak berfungsi
Solusi:
- Pastikan folder public/images/prestasi/ memiliki write permission
- Periksa ukuran file (maksimal 2MB)
- Format file harus JPG, PNG, atau GIF

### Database migration error pada SQLite
Solusi:
- Gunakan SQLite 3.8.0 atau lebih tinggi
- Alternatif: gunakan MySQL untuk production environment

### npm run dev error
Solusi:
```bash
# Clear cache dan reinstall dependencies
rm -rf node_modules package-lock.json
npm install
npm run dev
```

---

## Kontak Pengembang

Untuk pertanyaan atau support terkait proyek:
- Moh. Radithyo Surya - radithyo@example.com
- Firmansyah N Salilama - firmansyah@example.com
- Tiara Novi Utari - tiara@example.com

---

## Lisensi

Proyek ini merupakan tugas ujian akhir matakuliah Pemrograman Berorientasi Objek dan tidak memiliki lisensi komersial.

---

## Timeline Pengembangan

| Fase | Periode | Keterangan |
|---|---|---|
| Planning dan Design | Oktober 2025 | Analisis kebutuhan dan desain database |
| Development Fase 1 | Oktober-November 2025 | Setup proyek dan implementasi fitur dasar |
| Development Fase 2 | November-Desember 2025 | Implementasi fitur upload foto dan kategori Lokal |
| Testing dan Refinement | Desember 2025 | Testing dan perbaikan bug |
| Final Submission | Desember 2025 | Submission tugas ujian akhir |

---

Dibuat untuk memenuhi tugas ujian akhir matakuliah Pemrograman Berorientasi Objek

Terakhir diperbarui: Desember 2025
