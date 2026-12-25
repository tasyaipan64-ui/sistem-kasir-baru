
<?php
require_once 'config/koneksi.php';

if (isset($_SESSION['user'])) {
    header("Location: pages/dashboard.php");
    exit;
}

header("Location: auth/login.php");
exit;
