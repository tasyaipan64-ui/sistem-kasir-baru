
<?php
// Menandai menu yang sedang dibuka
function aktif($bagian) {
    return strpos($_SERVER['PHP_SELF'], $bagian) !== false ? 'active' : '';
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Sistem Kasir</title>
  <link rel="icon" type="image/svg+xml" href="/assets/img/logo.svg">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="/assets/css/style.css">
</head>
<body>
  <div class="navbar">
    <div class="brand">
      <img src="/assets/img/logo.svg" alt="Logo">
      <span>Sistem Kasir</span>
    </div>

    <div class="clock" id="jam"></div>

    <div class="nav-links">
      <?php if (isset($_SESSION['user'])): ?>
        <a class="<?= aktif('/dashboard.php') ?>" href="/pages/dashboard.php">🏠 Dashboard</a>
        <a class="<?= aktif('/transaksi/kasir.php') ?>" href="/pages/transaksi/kasir.php">🛒 Kasir</a>

        <?php if ($_SESSION['user']['role'] === 'admin'): ?>
          <a class="<?= aktif('/kategori/') ?>" href="/pages/kategori/index.php">🏷️ Kategori</a>
          <a class="<?= aktif('/produk/') ?>" href="/pages/produk/index.php">📦 Produk</a>
        <?php endif; ?>

        <a class="<?= aktif('/transaksi/riwayat.php') ?>" href="/pages/transaksi/riwayat.php">🧾 Riwayat</a>

        <?php if ($_SESSION['user']['role'] === 'admin'): ?>
          <a class="<?= aktif('/laporan.php') ?>" href="/pages/laporan.php">📊 Laporan</a>
          <a class="<?= aktif('/users/') ?>" href="/pages/users/index.php">👥 Pengguna</a>
        <?php endif; ?>

        <span>👤 <?= htmlspecialchars($_SESSION['user']['nama']) ?></span>
        <a class="logout" href="/auth/logout.php">🚪 Logout</a>
      <?php else: ?>
        <a href="/auth/login.php">Login</a>
      <?php endif; ?>
    </div>
  </div>

  <div class="container">
