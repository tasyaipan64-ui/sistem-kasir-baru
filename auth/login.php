<?php
require_once '../config/koneksi.php';

if (isset($_SESSION['user'])) {
    header("Location: ../pages/dashboard.php");
    exit;
}

$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $stmt = mysqli_prepare($koneksi, "SELECT * FROM users WHERE username = ?");
    mysqli_stmt_bind_param($stmt, "s", $username);
    mysqli_stmt_execute($stmt);
    $user = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user'] = [
            'id'   => $user['id'],
            'nama' => $user['nama'],
            'role' => $user['role']
        ];
        header("Location: ../pages/dashboard.php");
        exit;
    }
    $error = "Username atau password salah.";
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Login - Sistem Kasir</title>
  <link rel="icon" type="image/svg+xml" href="/assets/img/logo.svg">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="/assets/css/style.css">
</head>
<body class="login-page">
  <div class="bubble"></div>
  <div class="bubble"></div>
  <div class="bubble"></div>
  <div class="bubble"></div>
  <div class="bubble"></div>
  <div class="bubble"></div>

  <div class="login-box">
    <img class="login-logo" src="/assets/img/logo.svg" alt="Logo">
    <h2>Sistem Kasir</h2>
    <p class="subtitle">Silakan masuk untuk melanjutkan</p>

    <?php if ($error): ?>
      <p class="alert"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>

    <form method="post">
      <label>Username</label>
      <input type="text" name="username" required autofocus>

      <label>Password</label>
      <input type="password" name="password" required>

      <button class="btn" type="submit">Masuk</button>
    </form>
  </div>
    <script src="/assets/js/app.js"></script>
</body>
</html>