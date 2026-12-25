<?php
require_once __DIR__ . '/../config/koneksi.php';

function wajib_login() {
    if (!isset($_SESSION['user'])) {
        header("Location: /auth/login.php");
        exit;
    }
}

function wajib_role($role) {
    wajib_login();
    if ($_SESSION['user']['role'] !== $role) {
        http_response_code(403);
        die("Akses ditolak. Halaman ini hanya untuk " . htmlspecialchars($role) . ".");
    }
}