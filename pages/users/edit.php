<?php
require_once '../../includes/auth.php';
wajib_role('admin');

$id = (int) ($_GET['id'] ?? 0);

$stmt = mysqli_prepare($koneksi, "SELECT id, nama, username, role FROM users WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$user = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

if (!$user) {
    die("Pengguna tidak ditemukan.");
}

$akunSendiri = ($id === (int) $_SESSION['user']['id']);
$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama     = trim($_POST['nama']);
    $role     = $_POST['role'];
    $password = $_POST['password'];

    // Admin tidak boleh menurunkan peran akunnya sendiri
    if ($akunSendiri) {
        $role = $user['role'];
    }

    if ($nama === "" || !in_array($role, ['admin', 'kasir'])) {
        $error = "Nama wajib diisi dan peran harus valid.";
    } elseif ($password !== "" && strlen($password) < 6) {
        $error = "Password baru minimal 6 karakter.";
    } else {
        if ($password !== "") {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = mysqli_prepare($koneksi,
              "UPDATE users SET nama = ?, role = ?, password = ? WHERE id = ?");
            mysqli_stmt_bind_param($stmt, "sssi", $nama, $role, $hash, $id);
        } else {
            $stmt = mysqli_prepare($koneksi,
              "UPDATE users SET nama = ?, role = ? WHERE id = ?");
            mysqli_stmt_bind_param($stmt, "ssi", $nama, $role, $id);
        }
        mysqli_stmt_execute($stmt);

        if ($akunSendiri) {
            $_SESSION['user']['nama'] = $nama;
        }
        header("Location: index.php");
        exit;
    }
}

include '../../includes/header.php';
?>

<div class="card">
  <h2>Edit Pengguna</h2>

  <?php if ($error): ?>
    <p class="alert"><?= htmlspecialchars($error) ?></p>
  <?php endif; ?>

  <form method="post">
    <label>Username</label>
    <input type="text" value="<?= htmlspecialchars($user['username']) ?>" disabled>

    <label>Nama Lengkap</label>
    <input type="text" name="nama" value="<?= htmlspecialchars($user['nama']) ?>" required>

    <label>Peran</label>
    <select name="role" <?= $akunSendiri ? 'disabled' : '' ?>>
      <option value="kasir" <?= $user['role'] === 'kasir' ? 'selected' : '' ?>>Kasir</option>
      <option value="admin" <?= $user['role'] === 'admin' ? 'selected' : '' ?>>Admin</option>
    </select>

    <label>Password baru (kosongkan jika tidak diganti)</label>
    <input type="password" name="password">

    <button class="btn" type="submit">Update</button>
    <a class="btn btn-danger" href="index.php">Batal</a>
  </form>
</div>

<?php include '../../includes/footer.php'; ?>