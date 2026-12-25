<?php
require_once '../../includes/auth.php';
wajib_login();

$pesan = $_SESSION['pesan'] ?? "";
unset($_SESSION['pesan']);

// Hanya produk yang stoknya masih ada
$produk = mysqli_query($koneksi, "SELECT * FROM produk WHERE stok > 0 ORDER BY nama");

include '../../includes/header.php';
?>

<div class="card">
  <h2>Transaksi Penjualan</h2>

  <?php if ($pesan): ?>
    <p class="alert"><?= htmlspecialchars($pesan) ?></p>
  <?php endif; ?>

  <form method="post" action="simpan.php">
    <table>
      <tr>
        <th>Kode</th>
        <th>Nama</th>
        <th>Harga</th>
        <th>Stok</th>
        <th>Qty</th>
      </tr>
      <?php while ($p = mysqli_fetch_assoc($produk)): ?>
      <tr>
        <td><?= htmlspecialchars($p['kode']) ?></td>
        <td><?= htmlspecialchars($p['nama']) ?></td>
        <td>Rp <?= number_format($p['harga'], 0, ',', '.') ?></td>
        <td><?= $p['stok'] ?></td>
        <td>
          <input type="number" class="qty" name="items[<?= $p['id'] ?>]"
                 value="0" min="0" max="<?= $p['stok'] ?>"
                 data-harga="<?= $p['harga'] ?>">
        </td>
      </tr>
      <?php endwhile; ?>
    </table>

    <div class="total-box">
      <p>Total: <strong id="total">Rp 0</strong></p>

      <label>Uang Bayar (Rp)</label>
      <input type="number" name="bayar" id="bayar" min="0" required>

      <p>Kembalian: <strong id="kembalian">-</strong></p>

      <button class="btn" type="submit">Proses Transaksi</button>
    </div>
  </form>
</div>

<script>
  const qtyInputs = document.querySelectorAll('.qty');
  const bayar = document.getElementById('bayar');

  function rupiah(n) {
    return 'Rp ' + n.toLocaleString('id-ID');
  }

  function hitung() {
    let total = 0;
    qtyInputs.forEach(function (i) {
      total += (parseInt(i.value) || 0) * parseInt(i.dataset.harga);
    });
    document.getElementById('total').textContent = rupiah(total);

    const kembali = (parseInt(bayar.value) || 0) - total;
    document.getElementById('kembalian').textContent = kembali >= 0 ? rupiah(kembali) : '-';
  }

  qtyInputs.forEach(function (i) { i.addEventListener('input', hitung); });
  bayar.addEventListener('input', hitung);
</script>

<?php include '../../includes/footer.php'; ?>