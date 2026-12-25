<?php
require_once '../../includes/auth.php';
wajib_role('admin');

$id = (int) ($_GET['id'] ?? 0);

try {
    $stmt = mysqli_prepare($koneksi, "DELETE FROM produk WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
} catch (mysqli_sql_exception $e) {
    $_SESSION['pesan'] = "Produk tidak bisa dihapus karena sudah pernah masuk transaksi.";
}

header("Location: index.php");
exit;