<?php
require_once '../../includes/auth.php';
wajib_role('admin');

$id = (int) ($_GET['id'] ?? 0);

if ($id === (int) $_SESSION['user']['id']) {
    $_SESSION['pesan'] = "Kamu tidak bisa menghapus akunmu sendiri.";
} else {
    try {
        $stmt = mysqli_prepare($koneksi, "DELETE FROM users WHERE id = ?");
        mysqli_stmt_bind_param($stmt, "i", $id);
        mysqli_stmt_execute($stmt);
    } catch (mysqli_sql_exception $e) {
        $_SESSION['pesan'] = "Pengguna tidak bisa dihapus karena sudah mencatat transaksi.";
    }
}

header("Location: index.php");
exit;