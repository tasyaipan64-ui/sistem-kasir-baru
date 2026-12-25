<?php
require_once '../../includes/auth.php';
wajib_role('admin');

// Proses tambah kategori
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim($_POST['nama_kategori']);

    if ($nama !== "") {
        $stmt = mysqli_prepare($koneksi, "INSERT INTO kategori (nama_kategori) VALUES (?)");
        mysqli_stmt_bind_param($stmt, "s", $nama);
        mysqli_stmt_execute($stmt);
    }
    header("Location: index.php");
    exit;
}

// Ambil pesan (kalau ada) lalu hapus dari session
$pesan = $_SESSION['pesan'] ?? "";
unset($_SESSION['pesan']);

$data = mysqli_query($koneksi, "SELECT * FROM kategori ORDER BY id DESC");

include '../../includes/header.php';
?>

<div class="card">
  <h2>Tambah Kategori</h2>
  <form method="post">
    <label>Nama Kategori</label>
    <input type="text" name="nama_kategori" required>
    <button class="btn" type="submit">Simpan</button>
  </form>
</div>

<div class="card">
  <h2>Daftar Kategori</h2>

  <?php if ($pesan): ?>
    <p class="alert"><?= htmlspecialchars($pesan) ?></p>
  <?php endif; ?>

  <table>
    <tr>
      <th>No</th>
      <th>Nama Kategori</th>
      <th>Aksi</th>
    </tr>
    <?php $no = 1; while ($row = mysqli_fetch_assoc($data)): ?>
    <tr>
      <td><?= $no++ ?></td>
      <td><?= htmlspecialchars($row['nama_kategori']) ?></td>
      <td>
        <a class="btn btn-sm" href="edit.php?id=<?= $row['id'] ?>">Edit</a>
        <a class="btn btn-sm btn-danger" href="hapus.php?id=<?= $row['id'] ?>"
           onclick="return confirm('Hapus kategori ini?')">Hapus</a>
      </td>
    </tr>
    <?php endwhile; ?>
  </table>
</div>

<?php include '../../includes/footer.php'; ?>