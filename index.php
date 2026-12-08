<?php
require_once __DIR__ . '/includes/bootstrap.php';
require_login();
$pdo = db();
$stats = [
    'rooms' => (int) $pdo->query("SELECT COUNT(*) FROM rooms WHERE status <> 'maintenance'")->fetchColumn(),
    'available' => (int) $pdo->query("SELECT COUNT(*) FROM rooms WHERE status = 'available'")->fetchColumn(),
    'active' => (int) $pdo->query("SELECT COUNT(*) FROM reservations WHERE status IN ('pending','confirmed','checked_in')")->fetchColumn(),
    'income' => (float) $pdo->query("SELECT COALESCE(SUM(amount),0) FROM payments WHERE DATE(paid_at) = CURDATE()")->fetchColumn(),
];
$recent = $pdo->query('SELECT r.id,r.guest_name,r.check_in,r.check_out,r.status,rm.room_number FROM reservations r JOIN rooms rm ON rm.id=r.room_id ORDER BY r.created_at DESC LIMIT 8')->fetchAll();
$pageTitle = 'Dashboard'; require __DIR__ . '/includes/header.php';
$cards = [
 ['Total Kamar',$stats['rooms'],'bi-door-open','bg-primary-subtle','text-primary'],
 ['Kamar Tersedia',$stats['available'],'bi-check2-circle','bg-success-subtle','text-success'],
 ['Reservasi Aktif',$stats['active'],'bi-calendar2-check','bg-warning-subtle','text-warning'],
 ['Pendapatan Hari Ini',format_rupiah($stats['income']),'bi-cash-stack','bg-danger-subtle','text-danger'],
];
$statusLabel=['pending'=>'Menunggu','confirmed'=>'Terkonfirmasi','checked_in'=>'Menginap','checked_out'=>'Selesai','cancelled'=>'Dibatalkan'];
$statusClass=['pending'=>'text-bg-warning','confirmed'=>'text-bg-primary','checked_in'=>'text-bg-success','checked_out'=>'text-bg-secondary','cancelled'=>'text-bg-danger'];
?>
<div class="d-flex justify-content-between align-items-end mb-4">
  <div><h1 class="h3 fw-bold mb-1" style="font-family:Manrope,sans-serif">Selamat datang kembali</h1><p class="text-secondary mb-0">Berikut ringkasan operasional hotel Anda hari ini.</p></div>
  <a class="btn btn-primary px-3 py-2" href="reservations.php?action=create"><i class="bi bi-plus-lg me-2"></i>Reservasi Baru</a>
</div>
<div class="row g-3 mb-4">
<?php foreach($cards as [$title,$value,$icon,$soft,$color]): ?>
  <div class="col-sm-6 col-xl-3"><div class="card h-100"><div class="card-body p-4"><div class="d-flex justify-content-between align-items-start"><div><div class="text-secondary small mb-2"><?= e($title) ?></div><div class="fs-4 fw-bold" style="font-family:Manrope,sans-serif"><?= e((string)$value) ?></div></div><div class="rounded-3 d-grid place-items-center <?= $soft ?> <?= $color ?>" style="width:48px;height:48px;place-items:center"><i class="bi <?= $icon ?> fs-5"></i></div></div></div></div></div>
<?php endforeach; ?>
</div>
<div class="row g-4">
  <div class="col-12"><div class="card"><div class="card-header bg-white px-4 py-3 d-flex justify-content-between align-items-center"><div><strong class="d-block">Reservasi Terbaru</strong><small class="text-secondary">Aktivitas pemesanan terkini</small></div><a class="btn btn-sm btn-outline-primary" href="reservations.php">Lihat Semua <i class="bi bi-arrow-right ms-1"></i></a></div><div class="table-responsive"><table class="table table-hover align-middle mb-0"><thead><tr><th>Tamu</th><th>Kamar</th><th>Check-in</th><th>Check-out</th><th>Status</th></tr></thead><tbody>
  <?php if (!$recent): ?><tr><td colspan="5" class="text-center py-5 text-secondary">Belum ada reservasi.</td></tr><?php endif; ?>
  <?php foreach ($recent as $r): ?><tr><td><div class="d-flex align-items-center gap-2"><div class="rounded-circle bg-light d-grid place-items-center" style="width:34px;height:34px;place-items:center"><i class="bi bi-person text-secondary"></i></div><strong><?= e($r['guest_name']) ?></strong></div></td><td><span class="fw-semibold">Kamar <?= e($r['room_number']) ?></span></td><td><?= e(date('d M Y',strtotime($r['check_in']))) ?></td><td><?= e(date('d M Y',strtotime($r['check_out']))) ?></td><td><span class="badge <?= $statusClass[$r['status']] ?? 'text-bg-secondary' ?>"><?= e($statusLabel[$r['status']] ?? $r['status']) ?></span></td></tr><?php endforeach; ?>
  </tbody></table></div></div></div>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
