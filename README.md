# 🐱 CatStay-Salu Rahmawati
# Project Akhir - Sistem Penitipan Kucing

Aplikasi berbasis web untuk membantu proses penitipan kucing secara digital. Sistem ini memudahkan pelanggan dalam melakukan pemesanan penitipan, pengelolaan data kucing, pembayaran, serta monitoring laporan kondisi kucing. Admin dapat mengelola seluruh proses operasional melalui dashboard Filament.

---

# 👨‍🎓 Informasi Mahasiswa

| Keterangan | Informasi |
|------------|-----------|
| Nama | **Salu Rahmawati** |
| NIM | **20240801001** |
| Program Studi | **Teknik Informatika** |
| Project | **Project Akhir** |
| Judul | **Sistem Penitipan Kucing (CatStay)** |

---

# 🎯 Tujuan Project

Project ini dikembangkan sebagai **Project Akhir Mata Kuliah** pada Program Studi Teknik Informatika. Sistem bertujuan untuk membantu proses pengelolaan penitipan kucing secara digital sehingga pelanggan dapat melakukan pemesanan dengan mudah, sedangkan administrator dapat mengelola layanan, pesanan, pembayaran, dan laporan dalam satu aplikasi.

---

# ✨ Fitur

## Customer

- Registrasi & Login
- Dashboard Customer
- Kelola Data Kucing
- Membuat Pesanan Penitipan
- Riwayat Pesanan
- Detail Pesanan
- Upload Bukti Pembayaran
- Melihat Laporan Kucing
- Edit Profil
- Ganti Password

## Administrator

- Dashboard Admin
- Statistik Dashboard
- Kelola Website
- Kelola Kategori Layanan
- Kelola Layanan
- Kelola Customer
- Kelola Data Kucing
- Kelola Pesanan
- Kelola Pembayaran
- Kelola Laporan Kucing
- Manajemen Role & Permission

---

# 🛠️ Teknologi

- Laravel 12
- Filament v3
- Livewire
- Blade
- PHP 8.3
- MariaDB
- Docker
- Spatie Laravel Permission
- Filament Shield

---

# ⚙️ Instalasi

Clone repository

```bash
git clone <repository-url>
```

Masuk ke folder project

```bash
cd catstay
```

Menjalankan Docker

```bash
docker compose up -d
```

Install dependency

```bash
composer install
```

Copy file environment

```bash
cp .env.example .env
```

Generate key

```bash
php artisan key:generate
```

Migrasi database

```bash
php artisan migrate
```

Seeder database

```bash
php artisan db:seed
```

Storage Link

```bash
php artisan storage:link
```

---


# 📋 Alur Sistem

## Customer

1. Registrasi / Login
2. Menambahkan Data Kucing
3. Memilih Layanan Penitipan
4. Membuat Pesanan
5. Upload Bukti Pembayaran
6. Menunggu Konfirmasi Admin
7. Melihat Laporan Kucing

## Administrator

1. Login Admin
2. Mengelola Website
3. Mengelola Layanan
4. Mengelola Customer
5. Mengelola Pesanan
6. Memverifikasi Pembayaran
7. Mengelola Laporan Kucing

---

# 📊 Dashboard

Dashboard administrator menampilkan informasi berupa:

- Total Customer
- Total Kucing
- Total Pesanan
- Total Pendapatan
- Status Pesanan

---

# 📄 Lisensi

Project ini dibuat sebagai **Project Akhir Mata Kuliah** Program Studi Teknik Informatika dan digunakan untuk tujuan akademik.

---

# ❤️ Penutup

Terima kasih telah menggunakan **CatStay**.

Semoga aplikasi ini dapat membantu proses pengelolaan penitipan kucing secara lebih efektif, efisien, dan terdokumentasi dengan baik.