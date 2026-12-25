<?php
require_once '../../includes/auth.php';
wajib_role('admin');

$id = (int) ($_GET['id'] ?? 0);

$stmt = mysqli_prepare($koneksi, "SELECT * FROM kategori WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$kategori = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

if (!$kategori) {
    die("Kategori tidak ditemukan.");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim($_POST['nama_kategori']);

    if ($nama !== "") {
        $stmt = mysqli_prepare($koneksi, "UPDATE kategori SET nama_kategori = ? WHERE id = ?");
        mysqli_stmt_bind_param($stmt, "si", $nama, $id);
        mysqli_stmt_execute($stmt);
    }
    header("Location: index.php");
    exit;
}

include '../../includes/header.php';
?>

<div class="card">
  <h2>Edit Kategori</h2>
  <form method="post">
    <label>Nama Kategori</label>
    <input type="text" name="nama_kategori"
           value="<?= htmlspecialchars($kategori['nama_kategori']) ?>" required>
    <button class="btn" type="submit">Update</button>
    <a class="btn btn-danger" href="index.php">Batal</a>
  </form>
</div>

<?php include '../../includes/footer.php'; ?>