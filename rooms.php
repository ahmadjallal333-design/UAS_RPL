<?php
require_once __DIR__ . '/includes/bootstrap.php';
require_login();
$pdo = db();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $action = $_POST['action'] ?? '';
    if ($action === 'save') {
        $id = (int) ($_POST['id'] ?? 0);
        $number = trim((string) ($_POST['room_number'] ?? ''));
        $type = trim((string) ($_POST['room_type'] ?? ''));
        $price = filter_var($_POST['price_per_night'] ?? null, FILTER_VALIDATE_INT);
        $capacity = filter_var($_POST['capacity'] ?? null, FILTER_VALIDATE_INT);
        $status = (string) ($_POST['status'] ?? 'available');
        if ($number === '' || $type === '' || $price === false || $price < 0 || $capacity === false || $capacity < 1 || !in_array($status, ['available','occupied','maintenance'], true)) {
            flash('Data kamar tidak valid.', 'danger'); redirect('rooms.php');
        }
        try {
            if ($id) $stmt=$pdo->prepare('UPDATE rooms SET room_number=?,room_type=?,price_per_night=?,capacity=?,status=? WHERE id=?');
            else $stmt=$pdo->prepare('INSERT INTO rooms(room_number,room_type,price_per_night,capacity,status) VALUES(?,?,?,?,?)');
            $id ? $stmt->execute([$number,$type,$price,$capacity,$status,$id]) : $stmt->execute([$number,$type,$price,$capacity,$status]);
            flash('Data kamar berhasil disimpan.');
        } catch (PDOException $e) { flash('Nomor kamar sudah digunakan atau data gagal disimpan.', 'danger'); }
        redirect('rooms.php');
    }
    if ($action === 'delete') {
        $stmt=$pdo->prepare('DELETE FROM rooms WHERE id=?');
        try { $stmt->execute([(int)($_POST['id'] ?? 0)]); flash('Kamar berhasil dihapus.'); }
        catch (PDOException $e) { flash('Kamar tidak dapat dihapus karena sudah memiliki reservasi.', 'danger'); }
        redirect('rooms.php');
    }
}
$edit = null;
if (isset($_GET['edit'])) { $stmt=$pdo->prepare('SELECT * FROM rooms WHERE id=?'); $stmt->execute([(int)$_GET['edit']]); $edit=$stmt->fetch() ?: null; }
$rooms = $pdo->query('SELECT * FROM rooms ORDER BY room_number')->fetchAll();
$pageTitle='Data Kamar'; require __DIR__ . '/includes/header.php';
?>
<div class="mb-4"><h1 class="h3 mb-1">Data Kamar</h1><p class="text-secondary mb-0">Kelola tipe, tarif, kapasitas, dan status kamar.</p></div>
<div class="row g-4"><div class="col-lg-4"><div class="card"><div class="card-header bg-white py-3"><strong><?= $edit ? 'Ubah kamar' : 'Tambah kamar' ?></strong></div><div class="card-body"><form method="post"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><input type="hidden" name="action" value="save"><input type="hidden" name="id" value="<?= e((string)($edit['id']??'')) ?>">
<div class="mb-3"><label class="form-label">Nomor kamar</label><input class="form-control" name="room_number" required maxlength="20" value="<?= e($edit['room_number']??'') ?>"></div><div class="mb-3"><label class="form-label">Tipe kamar</label><input class="form-control" name="room_type" required placeholder="Standard / Deluxe" value="<?= e($edit['room_type']??'') ?>"></div><div class="mb-3"><label class="form-label">Harga per malam (Rp)</label><input class="form-control" type="number" name="price_per_night" min="0" required value="<?= e((string)($edit['price_per_night']??'')) ?>"></div><div class="mb-3"><label class="form-label">Kapasitas tamu</label><input class="form-control" type="number" name="capacity" min="1" required value="<?= e((string)($edit['capacity']??'1')) ?>"></div><div class="mb-3"><label class="form-label">Status</label><select class="form-select" name="status"><?php foreach(['available'=>'Tersedia','occupied'=>'Terisi','maintenance'=>'Perawatan'] as $v=>$label): ?><option value="<?= $v ?>" <?= ($edit['status']??'available')===$v?'selected':'' ?>><?= $label ?></option><?php endforeach; ?></select></div><button class="btn btn-primary">Simpan</button><?php if($edit): ?> <a class="btn btn-light" href="rooms.php">Batal</a><?php endif; ?></form></div></div></div>
<div class="col-lg-8"><div class="card"><div class="table-responsive"><table class="table table-hover align-middle mb-0"><thead><tr><th>Kamar</th><th>Tipe</th><th>Tarif/malam</th><th>Kapasitas</th><th>Status</th><th></th></tr></thead><tbody><?php if(!$rooms): ?><tr><td colspan="6" class="text-center py-4 text-secondary">Belum ada data kamar.</td></tr><?php endif; ?><?php foreach($rooms as $room): ?><tr><td class="fw-semibold"><?= e($room['room_number']) ?></td><td><?= e($room['room_type']) ?></td><td><?= format_rupiah($room['price_per_night']) ?></td><td><?= e((string)$room['capacity']) ?> orang</td><td><?= e(ucfirst($room['status'])) ?></td><td class="text-end text-nowrap"><a class="btn btn-sm btn-outline-primary" href="rooms.php?edit=<?= (int)$room['id'] ?>">Ubah</a> <form class="d-inline" method="post" onsubmit="return confirm('Hapus kamar ini?')"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= (int)$room['id'] ?>"><button class="btn btn-sm btn-outline-danger">Hapus</button></form></td></tr><?php endforeach; ?></tbody></table></div></div></div></div>
<?php require __DIR__ . '/includes/footer.php'; ?>
