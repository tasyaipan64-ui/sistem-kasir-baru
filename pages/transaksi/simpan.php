<?php
require_once '../../includes/auth.php';
wajib_login();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: kasir.php");
    exit;
}

$items = $_POST['items'] ?? [];
$bayar = (int) $_POST['bayar'];

mysqli_begin_transaction($koneksi);

try {
    $total = 0;
    $baris = [];

    foreach ($items as $produk_id => $qty) {
        $produk_id = (int) $produk_id;
        $qty = (int) $qty;
        if ($qty < 1) continue;

        // Ambil harga dan stok dari database, jangan percaya data dari form
        $stmt = mysqli_prepare($koneksi, "SELECT harga, stok FROM produk WHERE id = ? FOR UPDATE");
        mysqli_stmt_bind_param($stmt, "i", $produk_id);
        mysqli_stmt_execute($stmt);
        $p = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

        if (!$p) {
            throw new Exception("Produk tidak ditemukan.");
        }
        if ($p['stok'] < $qty) {
            throw new Exception("Stok tidak cukup untuk salah satu produk.");
        }

        $subtotal = $p['harga'] * $qty;
        $total += $subtotal;
        $baris[] = [$produk_id, $p['harga'], $qty, $subtotal];
    }

    if (count($baris) === 0) {
        throw new Exception("Keranjang kosong. Isi qty minimal satu produk.");
    }
    if ($bayar < $total) {
        throw new Exception("Uang bayar kurang dari total belanja.");
    }

    $kembalian = $bayar - $total;
    $no_nota = "INV" . date("YmdHis");
    $user_id = $_SESSION['user']['id'];

    $stmt = mysqli_prepare($koneksi,
      "INSERT INTO transaksi (no_nota, user_id, total, bayar, kembalian) VALUES (?,?,?,?,?)");
    mysqli_stmt_bind_param($stmt, "siiii", $no_nota, $user_id, $total, $bayar, $kembalian);
    mysqli_stmt_execute($stmt);
    $transaksi_id = mysqli_insert_id($koneksi);

    foreach ($baris as [$pid, $harga, $qty, $subtotal]) {
        $s1 = mysqli_prepare($koneksi,
          "INSERT INTO detail_transaksi (transaksi_id, produk_id, harga, qty, subtotal) VALUES (?,?,?,?,?)");
        mysqli_stmt_bind_param($s1, "iiiii", $transaksi_id, $pid, $harga, $qty, $subtotal);
        mysqli_stmt_execute($s1);

        $s2 = mysqli_prepare($koneksi, "UPDATE produk SET stok = stok - ? WHERE id = ?");
        mysqli_stmt_bind_param($s2, "ii", $qty, $pid);
        mysqli_stmt_execute($s2);
    }

    mysqli_commit($koneksi);
    header("Location: struk.php?id=" . $transaksi_id);
    exit;

} catch (Exception $e) {
    mysqli_rollback($koneksi);
    $_SESSION['pesan'] = $e->getMessage();
    header("Location: kasir.php");
    exit;
}