<?php
require_once __DIR__ . '/includes/bootstrap.php';
require_login();
if ((current_user()['role'] ?? '') !== 'admin') redirect('index.php');
$pageTitle = $pageTitle ?? 'Dashboard';
$flashMessage = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($pageTitle) ?> | Stayora Admin</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <style>body{background:#f5f7fb;color:#172b4d}.navbar-brand{font-weight:800;letter-spacing:-.7px}.navbar-brand i{color:#ffbf3f}.card{border:0;box-shadow:0 3px 14px #1e293b0a}.table th{white-space:nowrap}.content{max-width:1200px}</style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark" style="background:#1769aa"><div class="container content"><a class="navbar-brand" href="dashboard.php"><i class="bi bi-sun-fill"></i> Stayora <small class="fw-normal">ADMIN</small></a><button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#nav"><span class="navbar-toggler-icon"></span></button><div class="collapse navbar-collapse" id="nav"><ul class="navbar-nav me-auto"><li class="nav-item"><a class="nav-link" href="dashboard.php">Dashboard</a></li><li class="nav-item"><a class="nav-link" href="rooms.php">Kamar</a></li><li class="nav-item"><a class="nav-link" href="reservations.php">Reservasi & pembayaran</a></li></ul><span class="navbar-text me-3"><?= e(current_user()['name'] ?? '') ?></span><form method="post" action="logout.php"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><button class="btn btn-outline-light btn-sm">Keluar</button></form></div></div></nav>
<main class="container content py-4"><?php if ($flashMessage): ?><div class="alert alert-<?= e($flashMessage['type']) ?> alert-dismissible fade show"><?= e($flashMessage['message']) ?><button class="btn-close" data-bs-dismiss="alert"></button></div><?php endif; ?>
