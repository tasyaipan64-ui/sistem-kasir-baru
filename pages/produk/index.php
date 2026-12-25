<?php
require_once '../../includes/auth.php';
wajib_role('admin');

$pesan = $_SESSION['pesan'] ?? "";
unset($_SESSION['pesan']);

// Pencarian berdasarkan nama atau kode
$cari = trim($_GET['cari'] ?? "");
$like = "%" . $cari . "%";

$stmt = mysqli_prepare($koneksi,
  "SELECT p.*, k.nama_kategori
   FROM produk p
   LEFT JOIN kategori k ON k.id = p.kategori_id
   WHERE p.nama LIKE ? OR p.kode LIKE ?
   ORDER BY p.id DESC");
mysqli_stmt_bind_param($stmt, "ss", $like, $like);
mysqli_stmt_execute($stmt);
$data = mysqli_stmt_get_result($stmt);

include '../../includes/header.php';
?>

<div class="card">
  <div class="toolbar">
    <h2>Data Produk</h2>
    <a class="btn" href="tambah.php">+ Tambah Produk</a>
  </div>

  <form method="get" class="search-form">
    <input type="text" name="cari" placeholder="Cari nama atau kode produk..."
           value="<?= htmlspecialchars($cari) ?>">
    <button class="btn" type="submit">Cari</button>
  </form>

  <?php if ($pesan): ?>
    <p class="alert"><?= htmlspecialchars($pesan) ?></p>
  <?php endif; ?>

  <table>
    <tr>
      <th>No</th>
      <th>Kode</th>
      <th>Nama</th>
      <th>Kategori</th>
      <th>Harga</th>
      <th>Stok</th>
      <th>Aksi</th>
    </tr>
    <?php $no = 1; while ($row = mysqli_fetch_assoc($data)): ?>
    <tr>
      <td><?= $no++ ?></td>
      <td><?= htmlspecialchars($row['kode']) ?></td>
      <td><?= htmlspecialchars($row['nama']) ?></td>
      <td><?= htmlspecialchars($row['nama_kategori'] ?? '-') ?></td>
      <td>Rp <?= number_format($row['harga'], 0, ',', '.') ?></td>
      <td class="<?= $row['stok'] <= 5 ? 'stok-rendah' : '' ?>"><?= $row['stok'] ?></td>
      <td>
        <a class="btn btn-sm" href="edit.php?id=<?= $row['id'] ?>">Edit</a>
        <a class="btn btn-sm btn-danger" href="hapus.php?id=<?= $row['id'] ?>"
           onclick="return confirm('Hapus produk ini?')">Hapus</a>
      </td>
    </tr>
    <?php endwhile; ?>
  </table>
</div>

<?php include '../../includes/footer.php'; ?>