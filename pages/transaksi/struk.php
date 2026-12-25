<?php
require_once '../../includes/auth.php';
wajib_login();

$id = (int) ($_GET['id'] ?? 0);

$stmt = mysqli_prepare($koneksi,
  "SELECT t.*, u.nama AS kasir
   FROM transaksi t JOIN users u ON u.id = t.user_id
   WHERE t.id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$trx = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

if (!$trx) {
    die("Transaksi tidak ditemukan.");
}

$stmt = mysqli_prepare($koneksi,
  "SELECT d.*, p.nama
   FROM detail_transaksi d JOIN produk p ON p.id = d.produk_id
   WHERE d.transaksi_id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$detail = mysqli_stmt_get_result($stmt);

include '../../includes/header.php';
?>

<div class="card struk" data-confetti>
  <h2>Struk Pembelian</h2>
  <p>No. Nota: <strong><?= htmlspecialchars($trx['no_nota']) ?></strong></p>
  <p>Tanggal: <?= htmlspecialchars($trx['tanggal']) ?></p>
  <p>Kasir: <?= htmlspecialchars($trx['kasir']) ?></p>

  <table>
    <tr>
      <th>Produk</th>
      <th>Harga</th>
      <th>Qty</th>
      <th>Subtotal</th>
    </tr>
    <?php while ($d = mysqli_fetch_assoc($detail)): ?>
    <tr>
      <td><?= htmlspecialchars($d['nama']) ?></td>
      <td>Rp <?= number_format($d['harga'], 0, ',', '.') ?></td>
      <td><?= $d['qty'] ?></td>
      <td>Rp <?= number_format($d['subtotal'], 0, ',', '.') ?></td>
    </tr>
    <?php endwhile; ?>
  </table>

  <p>Total: <strong>Rp <?= number_format($trx['total'], 0, ',', '.') ?></strong></p>
  <p>Bayar: Rp <?= number_format($trx['bayar'], 0, ',', '.') ?></p>
  <p>Kembalian: Rp <?= number_format($trx['kembalian'], 0, ',', '.') ?></p>

  <div class="no-print">
    <button class="btn" onclick="window.print()">Cetak Struk</button>
    <a class="btn" href="kasir.php">Transaksi Baru</a>
  </div>
</div>

<?php include '../../includes/footer.php'; ?>