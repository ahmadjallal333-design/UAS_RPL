<?php
require_once __DIR__ . '/bootstrap.php';
require_login();
$pageTitle = $pageTitle ?? 'Dashboard';
$flashMessage = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);
$currentPath = basename($_SERVER['PHP_SELF']);
$user = current_user();
$initial = strtoupper(substr($user['name'] ?? 'A', 0, 1));
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($pageTitle) ?> | HotelKu</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@600;700;800&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <style>
    :root{--ink:#17233c;--muted:#758096;--navy:#17233c;--gold:#c79a5b;--cream:#faf8f4;--line:#e9edf3;--success:#198754}
    *{box-sizing:border-box}body{margin:0;background:var(--cream);color:var(--ink);font-family:'DM Sans',sans-serif;font-size:14px}.app-shell{min-height:100vh}.sidebar{width:248px;position:fixed;inset:0 auto 0 0;background:var(--navy);color:#fff;z-index:1040;padding:26px 18px;transition:.25s}.brand{display:flex;align-items:center;gap:12px;padding:0 10px 28px;color:#fff;text-decoration:none}.brand-mark{display:grid;place-items:center;width:42px;height:42px;border-radius:12px;background:linear-gradient(135deg,#dec18a,#b88749);box-shadow:0 8px 22px rgba(199,154,91,.25)}.brand-name{font-family:'Manrope',sans-serif;font-size:19px;font-weight:800}.brand-sub{display:block;font-size:10px;text-transform:uppercase;letter-spacing:1.8px;color:#adb6c7}.nav-label{padding:12px 14px 8px;color:#7f8ba1;font-size:10px;font-weight:700;text-transform:uppercase;letter-spacing:1.4px}.side-nav{display:flex;flex-direction:column;gap:5px}.side-link{display:flex;align-items:center;gap:12px;padding:11px 14px;border-radius:10px;color:#bfc6d3;text-decoration:none;font-weight:600;transition:.2s}.side-link i{font-size:18px}.side-link:hover,.side-link.active{background:rgba(255,255,255,.09);color:#fff}.side-link.active{box-shadow:inset 3px 0 var(--gold)}.sidebar-footer{position:absolute;bottom:22px;left:18px;right:18px}.main-area{margin-left:248px;min-height:100vh}.topbar{height:76px;background:rgba(255,255,255,.92);border-bottom:1px solid var(--line);display:flex;align-items:center;justify-content:space-between;padding:0 34px;position:sticky;top:0;z-index:1030;backdrop-filter:blur(12px)}.page-kicker{color:#9aa3b2;font-size:12px;font-weight:600}.top-actions{display:flex;align-items:center;gap:12px}.icon-btn{border:1px solid var(--line);background:#fff;width:40px;height:40px;border-radius:11px;color:var(--ink);display:grid;place-items:center}.profile{display:flex;align-items:center;gap:9px;padding-left:4px}.avatar{width:40px;height:40px;border-radius:12px;background:#edf1f7;color:var(--navy);display:grid;place-items:center;font-weight:800}.profile-name{font-weight:700;line-height:1.1}.profile-role{color:var(--muted);font-size:11px;margin-top:4px}.content{max-width:1440px;padding:30px 34px 50px}.card{border:1px solid var(--line)!important;border-radius:16px!important;box-shadow:0 8px 30px rgba(28,39,60,.045)!important}.card-header{border-bottom:1px solid var(--line)!important}.table{--bs-table-bg:transparent}.table>:not(caption)>*>*{padding:.95rem 1rem;border-bottom-color:#edf0f4}.table th{color:#8a93a3;font-size:11px;text-transform:uppercase;letter-spacing:.5px;font-weight:700}.table td{font-size:13px}.btn-primary{background:var(--navy);border-color:var(--navy)}.btn-primary:hover{background:#263653;border-color:#263653}.btn-outline-primary{color:var(--navy);border-color:#ccd3df}.btn-outline-primary:hover{background:var(--navy);border-color:var(--navy)}.form-control,.form-select{border-color:#dde3ea;border-radius:9px;padding:.65rem .75rem}.form-control:focus,.form-select:focus{border-color:#aeb7c6;box-shadow:0 0 0 .2rem rgba(23,35,60,.08)}.badge{font-weight:700;padding:.45em .65em}.alert{border:0;border-radius:12px}.mobile-toggle{display:none}@media(max-width:991px){.sidebar{transform:translateX(-100%)}.sidebar.show{transform:none}.main-area{margin-left:0}.mobile-toggle{display:grid}.topbar{padding:0 18px}.content{padding:24px 18px}.profile-copy{display:none}}.sidebar-overlay{display:none}.sidebar-overlay.show{display:block;position:fixed;inset:0;background:rgba(14,22,38,.45);z-index:1035}
  </style>
</head>
<body>
<div class="app-shell">
  <aside class="sidebar" id="sidebar">
    <a class="brand" href="index.php"><span class="brand-mark"><i class="bi bi-building-fill"></i></span><span><span class="brand-name">HotelKu</span><span class="brand-sub">Management</span></span></a>
    <div class="nav-label">Menu Utama</div>
    <nav class="side-nav">
      <a class="side-link <?= $currentPath==='index.php'?'active':'' ?>" href="index.php"><i class="bi bi-grid-1x2-fill"></i><span>Dashboard</span></a>
      <a class="side-link <?= $currentPath==='rooms.php'?'active':'' ?>" href="rooms.php"><i class="bi bi-door-open-fill"></i><span>Data Kamar</span></a>
      <a class="side-link <?= $currentPath==='reservations.php'?'active':'' ?>" href="reservations.php"><i class="bi bi-calendar2-check-fill"></i><span>Reservasi</span></a>
    </nav>
    <div class="sidebar-footer">
      <form method="post" action="logout.php"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><button class="side-link w-100 border-0 bg-transparent text-start"><i class="bi bi-box-arrow-left"></i><span>Keluar</span></button></form>
    </div>
  </aside>
  <div class="sidebar-overlay" id="sidebarOverlay"></div>
  <div class="main-area">
    <header class="topbar">
      <div class="d-flex align-items-center gap-3"><button class="icon-btn mobile-toggle" id="mobileToggle"><i class="bi bi-list"></i></button><div><div class="page-kicker">HotelKu / <?= e($pageTitle) ?></div></div></div>
      <div class="top-actions"><button class="icon-btn" title="Notifikasi"><i class="bi bi-bell"></i></button><div class="profile"><div class="avatar"><?= e($initial) ?></div><div class="profile-copy"><div class="profile-name"><?= e($user['name'] ?? 'Administrator') ?></div><div class="profile-role"><?= e(ucfirst($user['role'] ?? 'admin')) ?></div></div></div></div>
    </header>
    <main class="content">
      <?php if ($flashMessage): ?><div class="alert alert-<?= e($flashMessage['type']) ?> alert-dismissible fade show mb-4"><i class="bi bi-info-circle me-2"></i><?= e($flashMessage['message']) ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div><?php endif; ?>
