<?php
require_once '../../includes/auth.php';
wajib_role('admin');

$id = (int) ($_GET['id'] ?? 0);

try {
    $stmt = mysqli_prepare($koneksi, "DELETE FROM kategori WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
} catch (mysqli_sql_exception $e) {
    $_SESSION['pesan'] = "Kategori tidak bisa dihapus karena masih dipakai oleh produk.";
}

header("Location: index.php");
exit;