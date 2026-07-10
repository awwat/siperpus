# 📚 SIPERPUS – Sistem Informasi Perpustakaan Sekolah

![Laravel](https://img.shields.io/badge/Laravel-11-red?logo=laravel)
![Bootstrap](https://img.shields.io/badge/Bootstrap-5-blue?logo=bootstrap)
![PHP](https://img.shields.io/badge/PHP-8.x-purple?logo=php)

**SIPERPUS** adalah aplikasi web manajemen perpustakaan sekolah berbasis **Single User (Admin)** yang dikembangkan menggunakan **Laravel** dan **Bootstrap 5**. Aplikasi ini mencakup manajemen data buku, anggota, transaksi peminjaman & pengembalian, serta laporan yang dapat diekspor ke PDF dan Excel.

---

## ✨ Fitur Utama

| Fitur | Deskripsi |
|-------|-----------|
| 📊 **Dashboard** | Statistik total buku, anggota, buku dipinjam, buku tersedia, grafik peminjaman, dan notifikasi stok habis |
| 📖 **Manajemen Buku** | CRUD buku + upload cover, validasi kode unik, QR Code per buku |
| 👥 **Manajemen Anggota** | CRUD anggota + validasi email unik |
| 🔄 **Peminjaman** | Form peminjaman, pengurangan stok otomatis |
| ✅ **Pengembalian** | Update status & tanggal kembali, stok otomatis bertambah |
| 📄 **Laporan** | Tabel peminjaman, export PDF & Excel |
| 🔍 **Pencarian & Pagination** | Tersedia di semua modul data (10 data/halaman) |
| 📱 **Responsif** | Sidebar modern Bootstrap 5, tampilan optimal di desktop & mobile |

---

## 🗂️ Struktur Database

Database: **`perpus_db`**

| Tabel | File SQL |
|-------|----------|
| `anggota` | ![Anggotas](screenshots/db_anggota.png) |
| `buku` | ![Bukus](screenshots/db_buku.png) |
| `peminjaman` | ![Peminjamans](screenshots/db_peminjaman.png) |

> 📥 File SQL lengkap tersedia di [`database/sql/perpus_db.sql`](database/sql/perpus_db.sql).

---

## 📂 Struktur Folder & File

```
perpus/
├── app/
│ ├── Exports/
│ │ └── PeminjamanExport.php
│ ├── Http/Controllers/
│ │ ├── AnggotaController.php
│ │ ├── BukuController.php
│ │ ├── DashboardController.php
│ │ ├── LaporanController.php
│ │ └── PeminjamanController.php
│ └── Models/
│ ├── Anggota.php
│ ├── Buku.php
│ └── Peminjaman.php
├── database/
│ ├── migrations/
│ │ ├── create_anggotas_table.php
│ │ ├── create_bukus_table.php
│ │ └── create_peminjamans_table.php
│ ├── seeders/
│ │ ├── DatabaseSeeder.php
│ │ └── DataDummySeeder.php
│ └── sql/
│ └── perpus_db.sql
├── resources/views/
│ ├── layouts/
│ │ └── app.blade.php
│ ├── dashboard.blade.php
│ ├── anggota/
│ │ ├── index.blade.php
│ │ ├── create.blade.php
│ │ └── edit.blade.php
│ ├── buku/
│ │ ├── index.blade.php
│ │ ├── create.blade.php
│ │ ├── edit.blade.php
│ │ └── qrcode.blade.php
│ ├── peminjaman/
│ │ ├── index.blade.php
│ │ ├── create.blade.php
│ │ └── kembalikan.blade.php
│ └── laporan/
│ ├── index.blade.php
│ └── pdf.blade.php
├── routes/
│ └── web.php
├── public/
│ └── storage (symlink ke storage/app/public)
├── storage/app/public/covers/
├── screenshots/ # Gambar dokumentasi
└── README.md
```

---

## 🔑 Informasi Akses (Untuk Penguji)

| Keterangan | Detail |
|------------|--------|
| **URL** | `http://localhost:8000` |
| **Akses** | Single Admin (tanpa login) |
| **Catatan** | Jalankan `php artisan serve` terlebih dahulu |

---

## 📸 Tampilan Aplikasi

### 🖥️ Dashboard
> ![Dashboard](screenshots/dashboard.png)

### 👥 Modul Anggota
> ![Data Anggota](screenshots/anggota_index.png)
> ![Tambah Anggota](screenshots/anggota_create.png)
> ![Edit Anggota](screenshots/anggota_edit.png)
> ![Validasi Error](screenshots/anggota_validasi.png)

### 📖 Modul Buku
> ![Data Buku](screenshots/buku_index.png)
> ![Tambah Buku](screenshots/buku_create.png)
> ![Edit Buku](screenshots/buku_edit.png)
> ![QR Code Buku](screenshots/buku_qrcode.png)

### 🔄 Modul Peminjaman
> ![Data Peminjaman](screenshots/peminjaman_index.png)
> ![Tambah Peminjaman](screenshots/peminjaman_create.png)
> ![Pengembalian](screenshots/peminjaman_kembalikan.png)

### 📄 Laporan & Export
> ![Laporan](screenshots/laporan_index.png)

---

## 📎 LAMPIRAN

- Source code lengkap (GitHub)

---