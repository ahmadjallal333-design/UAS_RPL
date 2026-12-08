# Stayora — Sistem Reservasi Hotel

Aplikasi proyek UAS reservasi hotel menggunakan PHP Native, MySQL, PDO, dan Bootstrap. Tampilan publik terinspirasi dari pola situs pencarian hotel: pencarian destinasi, rekomendasi hotel, foto hotel, dan login admin/pengguna terpisah. Foto merupakan gambar contoh dari Unsplash dan memerlukan koneksi internet.

## Fitur

- Beranda pencarian hotel responsif dengan kartu hotel dan foto contoh.
- Login admin dan pengguna melalui form terpisah berdasarkan peran.
- Dashboard operasional admin.
- Manajemen kamar, reservasi, dan pembayaran.
- Penyimpanan akun dengan password hash serta perlindungan CSRF dan prepared statements.

## Menjalankan manual di XAMPP

1. Salin folder proyek ke `C:\xampp\htdocs\UAS_RPL`.
2. Buka XAMPP Control Panel, jalankan **Apache** dan **MySQL**.
3. Buka `http://localhost/UAS_RPL/setup.php` dan siapkan database/tabel.
4. Buka `http://localhost/UAS_RPL/seed-demo-users.php`, lalu klik **Buat / reset akun demo** sekali. Script ini menyiapkan dua akun dengan password yang di-hash.
5. Kunjungi `http://localhost/UAS_RPL/`.
6. Pilih login Pengguna atau Portal Admin. Akun demo:
   - Admin: `admin@test.com` / `admin123`
   - Pengguna: `user@test.com` / `user123`
7. Setelah setup lokal selesai, hapus atau batasi akses `setup.php` dan `seed-demo-users.php` jika aplikasi dipasang di server yang dapat diakses publik.

Konfigurasi MySQL default ada di `config/database.php`: host `localhost`, database `hotel_reservation`, user `root`, password kosong (bawaan XAMPP). Sesuaikan bila konfigurasi XAMPP Anda berbeda.

## Struktur fitur

- `index.php` — halaman beranda dan katalog contoh.
- `login.php?role=admin` / `login.php?role=user` — login terpisah.
- `dashboard.php` — ringkasan operasional admin.
- `rooms.php` — data kamar.
- `reservations.php` — reservasi dan pembayaran.
- `config/database.php` — koneksi database.
- `setup.php` — inisialisasi database dan tabel.
- `seed-demo-users.php` — menyiapkan kredensial demo untuk XAMPP.

Ini proyek pembelajaran; pembayaran hanya pencatatan administrasi, bukan pemrosesan transaksi online sungguhan. Kredensial contoh hanya untuk penggunaan lokal/demo.
