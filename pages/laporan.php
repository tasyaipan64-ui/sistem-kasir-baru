<?php
require_once '../includes/auth.php';
wajib_role('admin');

$dari   = $_GET['dari']   ?? date('Y-m-01');
$sampai = $_GET['sampai'] ?? date('Y-m-d');

$stmt = mysqli_prepare($koneksi,
  "SELECT t.*, u.nama AS kasir
   FROM transaksi t JOIN users u ON u.id = t.user_id
   WHERE DATE(t.tanggal) BETWEEN ? AND ?
   ORDER BY t.tanggal DESC");
mysqli_stmt_bind_param($stmt, "ss", $dari, $sampai);
mysqli_stmt_execute($stmt);
$rows = mysqli_fetch_all(mysqli_stmt_get_result($stmt), MYSQLI_ASSOC);

$jumlah = count($rows);
$pendapatan = 0;
foreach ($rows as $r) {
    $pendapatan += $r['total'];
}

include '../includes/header.php';
?>

<div class="card">
  <h2>Laporan Penjualan</h2>

  <form method="get" class="filter-form no-print">
    <div>
      <label>Dari tanggal</label>
      <input type="date" name="dari" value="<?= htmlspecialchars($dari) ?>">
    </div>
    <div>
      <label>Sampai tanggal</label>
      <input type="date" name="sampai" value="<?= htmlspecialchars($sampai) ?>">
    </div>
    <button class="btn" type="submit">Tampilkan</button>
    <button class="btn" type="button" onclick="window.print()">Cetak Laporan</button>
  </form>

  <p>Periode: <strong><?= htmlspecialchars($dari) ?></strong> s/d <strong><?= htmlspecialchars($sampai) ?></strong></p>
  <p>Jumlah transaksi: <strong><?= $jumlah ?></strong></p>
  <p>Total pendapatan: <strong>Rp <?= number_format($pendapatan, 0, ',', '.') ?></strong></p>

  <table>
    <tr>
      <th>No</th>
      <th>No. Nota</th>
      <th>Tanggal</th>
      <th>Kasir</th>
      <th>Total</th>
    </tr>
    <?php $no = 1; foreach ($rows as $r): ?>
    <tr>
      <td><?= $no++ ?></td>
      <td><?= htmlspecialchars($r['no_nota']) ?></td>
      <td><?= htmlspecialchars($r['tanggal']) ?></td>
      <td><?= htmlspecialchars($r['kasir']) ?></td>
      <td>Rp <?= number_format($r['total'], 0, ',', '.') ?></td>
    </tr>
    <?php endforeach; ?>
  </table>
</div>

<?php include '../includes/footer.php'; ?>