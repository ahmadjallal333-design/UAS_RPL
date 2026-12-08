<?php
require_once __DIR__ . '/includes/bootstrap.php';
require_login();
if ((current_user()['role'] ?? '') !== 'admin') redirect('index.php');
$pdo = db();
$stats = [
    'rooms' => (int) $pdo->query("SELECT COUNT(*) FROM rooms WHERE status <> 'maintenance'")->fetchColumn(),
    'available' => (int) $pdo->query("SELECT COUNT(*) FROM rooms WHERE status = 'available'")->fetchColumn(),
    'active' => (int) $pdo->query("SELECT COUNT(*) FROM reservations WHERE status IN ('pending','confirmed','checked_in')")->fetchColumn(),
    'income' => (float) $pdo->query("SELECT COALESCE(SUM(amount),0) FROM payments WHERE DATE(paid_at) = CURDATE()")->fetchColumn(),
];
$recent = $pdo->query('SELECT r.id,r.guest_name,r.check_in,r.check_out,r.status,rm.room_number FROM reservations r JOIN rooms rm ON rm.id=r.room_id ORDER BY r.created_at DESC LIMIT 8')->fetchAll();
$pageTitle='Dashboard';
require __DIR__ . '/includes/header.php';
?>
<div class="d-flex justify-content-between align-items-center mb-4"><div><h1 class="h3 mb-1">Dashboard</h1><p class="text-secondary mb-0">Ringkasan operasional hotel</p></div><a class="btn btn-primary" href="reservations.php?action=create">Buat reservasi</a></div>
<div class="row g-3 mb-4"><?php foreach ([['Total kamar',$stats['rooms'],'bi-building'],['Kamar tersedia',$stats['available'],'bi-door-open'],['Reservasi aktif',$stats['active'],'bi-calendar-check'],['Pembayaran hari ini',format_rupiah($stats['income']),'bi-cash-stack']] as [$label,$value,$icon]): ?><div class="col-6 col-lg-3"><div class="card h-100"><div class="card-body"><div class="text-secondary small"><?= e($label) ?></div><div class="fs-4 fw-bold mt-2"><?= e((string)$value) ?></div><i class="bi <?= e($icon) ?> text-primary"></i></div></div></div><?php endforeach; ?></div>
<div class="card"><div class="card-header bg-white py-3 d-flex justify-content-between"><strong>Reservasi terbaru</strong><a href="reservations.php">Lihat semua</a></div><div class="table-responsive"><table class="table table-hover align-middle mb-0"><thead><tr><th>Tamu</th><th>Kamar</th><th>Check-in</th><th>Check-out</th><th>Status</th></tr></thead><tbody><?php if (!$recent): ?><tr><td colspan="5" class="text-center py-4 text-secondary">Belum ada reservasi.</td></tr><?php endif; ?><?php foreach ($recent as $r): ?><tr><td><?= e($r['guest_name']) ?></td><td><?= e($r['room_number']) ?></td><td><?= e($r['check_in']) ?></td><td><?= e($r['check_out']) ?></td><td><span class="badge text-bg-light"><?= e($r['status']) ?></span></td></tr><?php endforeach; ?></tbody></table></div></div>
<?php require __DIR__ . '/includes/footer.php'; ?>
