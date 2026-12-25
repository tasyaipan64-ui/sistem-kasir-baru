<?php
require_once '../../includes/auth.php';
wajib_role('admin');

$id = (int) ($_GET['id'] ?? 0);

$stmt = mysqli_prepare($koneksi, "SELECT * FROM produk WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$produk = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

if (!$produk) {
    die("Produk tidak ditemukan.");
}

$kategori = mysqli_query($koneksi, "SELECT * FROM kategori ORDER BY nama_kategori");
$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $kategori_id = (int) $_POST['kategori_id'];
    $kode  = trim($_POST['kode']);
    $nama  = trim($_POST['nama']);
    $harga = (int) $_POST['harga'];
    $stok  = (int) $_POST['stok'];

    if ($kategori_id < 1 || $kode === "" || $nama === "" || $harga < 0 || $stok < 0) {
        $error = "Semua kolom wajib diisi dengan benar.";
    } else {
        try {
            $stmt = mysqli_prepare($koneksi,
              "UPDATE produk SET kategori_id = ?, kode = ?, nama = ?, harga = ?, stok = ? WHERE id = ?");
            mysqli_stmt_bind_param($stmt, "issiii", $kategori_id, $kode, $nama, $harga, $stok, $id);
            mysqli_stmt_execute($stmt);
            header("Location: index.php");
            exit;
        } catch (mysqli_sql_exception $e) {
            $error = "Gagal menyimpan. Pastikan kode produk belum dipakai produk lain.";
        }
    }
}

include '../../includes/header.php';
?>

<div class="card">
  <h2>Edit Produk</h2>

  <?php if ($error): ?>
    <p class="alert"><?= htmlspecialchars($error) ?></p>
  <?php endif; ?>

  <form method="post">
    <label>Kategori</label>
    <select name="kategori_id" required>
      <?php while ($k = mysqli_fetch_assoc($kategori)): ?>
        <option value="<?= $k['id'] ?>"
          <?= $k['id'] == $produk['kategori_id'] ? 'selected' : '' ?>>
          <?= htmlspecialchars($k['nama_kategori']) ?>
        </option>
      <?php endwhile; ?>
    </select>

    <label>Kode Produk</label>
    <input type="text" name="kode" value="<?= htmlspecialchars($produk['kode']) ?>" required>

    <label>Nama Produk</label>
    <input type="text" name="nama" value="<?= htmlspecialchars($produk['nama']) ?>" required>

    <label>Harga (Rp)</label>
    <input type="number" name="harga" min="0" value="<?= $produk['harga'] ?>" required>

    <label>Stok</label>
    <input type="number" name="stok" min="0" value="<?= $produk['stok'] ?>" required>

    <button class="btn" type="submit">Update</button>
    <a class="btn btn-danger" href="index.php">Batal</a>
  </form>
</div>

<?php include '../../includes/footer.php'; ?>