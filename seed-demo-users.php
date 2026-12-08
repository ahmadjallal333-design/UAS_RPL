<?php
/**
 * Run once from XAMPP after setup.php has created the hotel_reservation database.
 * Creates or refreshes the two local demo accounts using password_hash().
 */
require_once __DIR__ . '/includes/bootstrap.php';
$message = '';
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        // Older project versions may define role as an enum with no 'user' value.
        db()->exec("ALTER TABLE users MODIFY role VARCHAR(20) NOT NULL DEFAULT 'user'");
        $accounts = [
            ['Admin Stayora', 'admin@test.com', 'admin123', 'admin'],
            ['Pengguna Demo', 'user@test.com', 'user123', 'user'],
        ];
        $stmt = db()->prepare('INSERT INTO users (name,email,password,role) VALUES (?,?,?,?) ON DUPLICATE KEY UPDATE name=VALUES(name), password=VALUES(password), role=VALUES(role)');
        foreach ($accounts as [$name,$email,$password,$role]) {
            $stmt->execute([$name,$email,password_hash($password,PASSWORD_DEFAULT),$role]);
        }
        $message = 'Akun demo berhasil disiapkan. Anda dapat masuk sebagai admin atau pengguna.';
    } catch (Throwable $exception) {
        $error = 'Gagal menyiapkan akun. Jalankan setup.php terlebih dahulu dan pastikan MySQL aktif. Detail: ' . $exception->getMessage();
    }
}
?>
<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Siapkan Akun Demo | Stayora</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"></head><body class="bg-light"><main class="container py-5" style="max-width:650px"><div class="card border-0 shadow-sm"><div class="card-body p-4 p-md-5"><h1 class="h3">Akun demo Stayora</h1><p class="text-secondary">Jalankan sekali setelah database dibuat lewat <code>setup.php</code> di XAMPP. Akun disimpan dalam bentuk hash password.</p><?php if($message): ?><div class="alert alert-success"><?= e($message) ?></div><?php endif; ?><?php if($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?><form method="post"><button class="btn btn-primary">Buat / reset akun demo</button></form><hr><p class="mb-1"><strong>Admin:</strong> admin@test.com / admin123</p><p><strong>Pengguna:</strong> user@test.com / user123</p><a href="index.php">Kembali ke beranda</a></div></div></main></body></html>
