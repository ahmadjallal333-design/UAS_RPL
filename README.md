# Sistem Informasi Reservasi Hotel (HotelKu)

Aplikasi administrasi reservasi hotel sederhana menggunakan PHP Native, MySQL, PDO, dan Bootstrap 5.

## Fitur

- Login admin dengan password hash.
- Dashboard ringkasan kamar, reservasi aktif, dan pemasukan hari ini.
- CRUD data kamar, tipe, tarif, kapasitas, dan status.
- Membuat reservasi dengan validasi kapasitas, tanggal, dan bentrok kamar.
- Mengelola status reservasi: pending, confirmed, checked-in, checked-out, cancelled.
- Mencatat pembayaran tunai, transfer, atau kartu serta melihat sisa tagihan.
- Perlindungan dasar CSRF dan prepared statements.

## Kebutuhan

- PHP 8.1 atau lebih baru dengan ekstensi `pdo_mysql`.
- MySQL 5.7+ atau MariaDB 10.3+.
- Web server Apache/Nginx, atau PHP built-in server untuk pengembangan.

## Menjalankan secara lokal

1. Salin/clone repository ke folder web server, misalnya `htdocs/UTS_RPL`.
2. Atur kredensial MySQL pada `config/database.php` (default: `localhost`, database `hotel_reservation`, user `root`, password kosong).
3. Pastikan MySQL berjalan. Buka `http://localhost/UTS_RPL/setup.php`.
4. Buat akun admin pada formulir setup. Setup akan membuat database dan tabel.
5. Masuk melalui `login.php`, lalu tambahkan kamar dan mulai membuat reservasi.
6. Setelah setup berhasil, hapus `setup.php` dari server atau batasi aksesnya.

Alternatif dengan PHP built-in server:

```bash
php -S localhost:8000
```

Lalu buka `http://localhost:8000/setup.php`.

## Struktur folder

```text
config/       konfigurasi koneksi database
includes/     bootstrap, helper, layout
index.php     dashboard
login.php     autentikasi
rooms.php     manajemen kamar
reservations.php reservasi dan pembayaran
setup.php     membuat database, tabel, dan admin awal
```

## Catatan pengembangan

Aplikasi ini merupakan fondasi tugas/proyek pembelajaran. Sebelum dipublikasikan, gunakan HTTPS, batasi atau hapus halaman setup, konfigurasi kredensial melalui environment variable, serta tambahkan validasi alur status/check-in sesuai kebijakan hotel.
