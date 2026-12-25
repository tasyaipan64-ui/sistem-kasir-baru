<?php
require_once '../../includes/auth.php';
wajib_role('admin');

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
              "INSERT INTO produk (kategori_id, kode, nama, harga, stok) VALUES (?,?,?,?,?)");
            mysqli_stmt_bind_param($stmt, "issii", $kategori_id, $kode, $nama, $harga, $stok);
            mysqli_stmt_execute($stmt);
            header("Location: index.php");
            exit;
        } catch (mysqli_sql_exception $e) {
            $error = "Gagal menyimpan. Pastikan kode produk belum dipakai.";
        }
    }
}

include '../../includes/header.php';
?>

<div class="card">
  <h2>Tambah Produk</h2>

  <?php if ($error): ?>
    <p class="alert"><?= htmlspecialchars($error) ?></p>
  <?php endif; ?>

  <form method="post">
    <label>Kategori</label>
    <select name="kategori_id" required>
      <option value="">-- Pilih kategori --</option>
      <?php while ($k = mysqli_fetch_assoc($kategori)): ?>
        <option value="<?= $k['id'] ?>"><?= htmlspecialchars($k['nama_kategori']) ?></option>
      <?php endwhile; ?>
    </select>

    <label>Kode Produk</label>
    <input type="text" name="kode" required>

    <label>Nama Produk</label>
    <input type="text" name="nama" required>

    <label>Harga (Rp)</label>
    <input type="number" name="harga" min="0" required>

    <label>Stok</label>
    <input type="number" name="stok" min="0" required>

    <button class="btn" type="submit">Simpan</button>
    <a class="btn btn-danger" href="index.php">Batal</a>
  </form>
</div>

<?php include '../../includes/footer.php'; ?>