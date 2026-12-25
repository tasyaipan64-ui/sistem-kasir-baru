<?php
require_once '../../includes/auth.php';
wajib_login();

$data = mysqli_query($koneksi,
  "SELECT t.*, u.nama AS kasir
   FROM transaksi t JOIN users u ON u.id = t.user_id
   ORDER BY t.id DESC
   LIMIT 100");

include '../../includes/header.php';
?>

<div class="card">
  <h2>Riwayat Transaksi</h2>
  <p>Menampilkan 100 transaksi terakhir.</p>

  <table>
    <tr>
      <th>No</th>
      <th>No. Nota</th>
      <th>Tanggal</th>
      <th>Kasir</th>
      <th>Total</th>
      <th>Aksi</th>
    </tr>
    <?php $no = 1; while ($row = mysqli_fetch_assoc($data)): ?>
    <tr>
      <td><?= $no++ ?></td>
      <td><?= htmlspecialchars($row['no_nota']) ?></td>
      <td><?= htmlspecialchars($row['tanggal']) ?></td>
      <td><?= htmlspecialchars($row['kasir']) ?></td>
      <td>Rp <?= number_format($row['total'], 0, ',', '.') ?></td>
      <td><a class="btn btn-sm" href="struk.php?id=<?= $row['id'] ?>">Lihat Struk</a></td>
    </tr>
    <?php endwhile; ?>
  </table>
</div>

<?php include '../../includes/footer.php'; ?>