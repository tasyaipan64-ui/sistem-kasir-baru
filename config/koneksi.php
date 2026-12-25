<?php
date_default_timezone_set('Asia/Jakarta');

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$host = "HOST_DATABASE";
$username = "USERNAME_DATABASE";
$password = "PASSWORD_DATABASE";
$database = "NAMA_DATABASE";

$koneksi = mysqli_connect(
    $host,
    $username,
    $password,
    $database
);

if (!$koneksi) {
    die("Koneksi database gagal.");
}