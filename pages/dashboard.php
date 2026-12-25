<?php
require_once '../includes/auth.php';
wajib_login();

$hariIni = mysqli_fetch_assoc(mysqli_query($koneksi,
  "SELECT COUNT(*) AS jumlah, COALESCE(SUM(total), 0) AS omzet
   FROM transaksi
   WHERE DATE(tanggal) = CURDATE()"));

$produk = mysqli_fetch_assoc(mysqli_query($koneksi,
  "SELECT COUNT(*) AS jumlah FROM produk"));

$menipis = mysqli_query($koneksi,
  "SELECT kode, nama, stok FROM produk WHERE stok <= 5 ORDER BY stok ASC LIMIT 10");

include '../includes/header.php';
?>

<div class="card">
  <h2>Dashboard</h2>
  <p>Selamat datang, <?= htmlspecialchars($_SESSION['user']['nama']) ?>!</p>
</div>

<div class="stat-grid">
  <div class="card stat">
    <span class="icon">💰</span>
    <p>Penjualan Hari Ini</p>
    <h3 data-count="<?= (int) $hariIni['omzet'] ?>" data-prefix="Rp ">Rp <?= number_format($hariIni['omzet'], 0, ',', '.') ?></h3>
  </div>
  <div class="card stat">
    <span class="icon">🧾</span>
    <p>Transaksi Hari Ini</p>
    <h3 data-count="<?= (int) $hariIni['jumlah'] ?>"><?= $hariIni['jumlah'] ?></h3>
  </div>
  <div class="card stat">
    <span class="icon">📦</span>
    <p>Jumlah Produk</p>
    <h3 data-count="<?= (int) $produk['jumlah'] ?>"><?= $produk['jumlah'] ?></h3>
  </div>
</div>

<div class="card">
  <h2>Stok Menipis (5 atau kurang)</h2>
  <table>
    <tr>
      <th>Kode</th>
      <th>Nama</th>
      <th>Stok</th>
    </tr>
    <?php while ($m = mysqli_fetch_assoc($menipis)): ?>
    <tr>
      <td><?= htmlspecialchars($m['kode']) ?></td>
      <td><?= htmlspecialchars($m['nama']) ?></td>
      <td class="stok-rendah"><?= $m['stok'] ?></td>
    </tr>
    <?php endwhile; ?>
  </table>
</div>

<?php include '../includes/footer.php'; ?>