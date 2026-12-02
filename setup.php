<?php
require_once __DIR__ . '/config/database.php';
$message = '';
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim((string) ($_POST['name'] ?? ''));
    $email = trim((string) ($_POST['email'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');
    if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) < 10) {
        $error = 'Isi nama, email valid, dan password minimal 10 karakter.';
    } else {
        try {
            $server = new PDO('mysql:host=' . DB_HOST . ';charset=utf8mb4', DB_USER, DB_PASS, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
            $server->exec('CREATE DATABASE IF NOT EXISTS `' . DB_NAME . '` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci');
            $pdo = db();
            $pdo->exec("CREATE TABLE IF NOT EXISTS users (id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,name VARCHAR(120) NOT NULL,email VARCHAR(190) NOT NULL UNIQUE,password VARCHAR(255) NOT NULL,role ENUM('admin','receptionist') NOT NULL DEFAULT 'admin',created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP) ENGINE=InnoDB");
            $pdo->exec("CREATE TABLE IF NOT EXISTS rooms (id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,room_number VARCHAR(20) NOT NULL UNIQUE,room_type VARCHAR(80) NOT NULL,price_per_night INT UNSIGNED NOT NULL,capacity TINYINT UNSIGNED NOT NULL DEFAULT 1,status ENUM('available','occupied','maintenance') NOT NULL DEFAULT 'available',created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP) ENGINE=InnoDB");
            $pdo->exec("CREATE TABLE IF NOT EXISTS reservations (id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,room_id INT UNSIGNED NOT NULL,guest_name VARCHAR(120) NOT NULL,guest_email VARCHAR(190) NOT NULL,guest_phone VARCHAR(30) NOT NULL,check_in DATE NOT NULL,check_out DATE NOT NULL,guests TINYINT UNSIGNED NOT NULL,total_price INT UNSIGNED NOT NULL,status ENUM('pending','confirmed','checked_in','checked_out','cancelled') NOT NULL DEFAULT 'pending',created_by INT UNSIGNED NULL,created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,INDEX idx_reservation_dates(room_id,check_in,check_out,status),CONSTRAINT fk_reservation_room FOREIGN KEY(room_id) REFERENCES rooms(id) ON UPDATE CASCADE,CONSTRAINT fk_reservation_user FOREIGN KEY(created_by) REFERENCES users(id) ON DELETE SET NULL) ENGINE=InnoDB");
            $pdo->exec("CREATE TABLE IF NOT EXISTS payments (id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,reservation_id INT UNSIGNED NOT NULL,amount INT UNSIGNED NOT NULL,method ENUM('cash','transfer','card') NOT NULL DEFAULT 'cash',received_by INT UNSIGNED NULL,paid_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,CONSTRAINT fk_payment_reservation FOREIGN KEY(reservation_id) REFERENCES reservations(id) ON DELETE CASCADE,CONSTRAINT fk_payment_user FOREIGN KEY(received_by) REFERENCES users(id) ON DELETE SET NULL) ENGINE=InnoDB");
            $stmt = $pdo->prepare('SELECT COUNT(*) FROM users WHERE email=?');
            $stmt->execute([$email]);
            if ((int) $stmt->fetchColumn() > 0) throw new RuntimeException('Email tersebut sudah terdaftar.');
            $stmt = $pdo->prepare("INSERT INTO users(name,email,password,role) VALUES(?,?,?,'admin')");
            $stmt->execute([$name, $email, password_hash($password, PASSWORD_DEFAULT)]);
            $message = 'Setup berhasil! Akun admin telah dibuat. Hapus atau ganti nama file setup.php sebelum menggunakan aplikasi.';
        } catch (Throwable $e) { $error = 'Setup gagal: ' . $e->getMessage(); }
    }
}
?>
<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Setup HotelKu</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"></head><body class="bg-light"><div class="container py-5" style="max-width:650px"><div class="card border-0 shadow-sm"><div class="card-body p-4"><h1 class="h3">Setup HotelKu</h1><p class="text-secondary">Buat database dan akun admin pertama. Pastikan MySQL aktif dan konfigurasi pada <code>config/database.php</code> benar.</p><?php if($message): ?><div class="alert alert-success"><?= htmlspecialchars($message,ENT_QUOTES,'UTF-8') ?><div class="mt-3"><a class="btn btn-success" href="login.php">Ke halaman login</a></div></div><?php elseif($error): ?><div class="alert alert-danger"><?= htmlspecialchars($error,ENT_QUOTES,'UTF-8') ?></div><?php endif; ?><form method="post"><div class="mb-3"><label class="form-label">Nama admin</label><input class="form-control" name="name" required></div><div class="mb-3"><label class="form-label">Email admin</label><input class="form-control" type="email" name="email" required></div><div class="mb-3"><label class="form-label">Password (minimal 10 karakter)</label><input class="form-control" type="password" name="password" minlength="10" required></div><button class="btn btn-primary">Buat database dan akun</button></form></div></div></div></body></html>
