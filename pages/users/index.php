<?php
require_once '../../includes/auth.php';
wajib_role('admin');

$error = "";
$pesan = $_SESSION['pesan'] ?? "";
unset($_SESSION['pesan']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama     = trim($_POST['nama']);
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    $role     = $_POST['role'];

    if ($nama === "" || $username === "" || strlen($password) < 6) {
        $error = "Semua kolom wajib diisi, dan password minimal 6 karakter.";
    } elseif (!in_array($role, ['admin', 'kasir'])) {
        $error = "Peran tidak valid.";
    } else {
        try {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = mysqli_prepare($koneksi,
              "INSERT INTO users (nama, username, password, role) VALUES (?,?,?,?)");
            mysqli_stmt_bind_param($stmt, "ssss", $nama, $username, $hash, $role);
            mysqli_stmt_execute($stmt);
            header("Location: index.php");
            exit;
        } catch (mysqli_sql_exception $e) {
            $error = "Username sudah dipakai. Gunakan username lain.";
        }
    }
}

$data = mysqli_query($koneksi, "SELECT id, nama, username, role FROM users ORDER BY id");

include '../../includes/header.php';
?>

<div class="card">
  <h2>Tambah Pengguna</h2>

  <?php if ($error): ?>
    <p class="alert"><?= htmlspecialchars($error) ?></p>
  <?php endif; ?>

  <form method="post">
    <label>Nama Lengkap</label>
    <input type="text" name="nama" required>

    <label>Username</label>
    <input type="text" name="username" required>

    <label>Password (minimal 6 karakter)</label>
    <input type="password" name="password" required>

    <label>Peran</label>
    <select name="role">
      <option value="kasir">Kasir</option>
      <option value="admin">Admin</option>
    </select>

    <button class="btn" type="submit">Simpan</button>
  </form>
</div>

<div class="card">
  <h2>Daftar Pengguna</h2>

  <?php if ($pesan): ?>
    <p class="alert"><?= htmlspecialchars($pesan) ?></p>
  <?php endif; ?>

  <table>
    <tr>
      <th>No</th>
      <th>Nama</th>
      <th>Username</th>
      <th>Peran</th>
      <th>Aksi</th>
    </tr>
    <?php $no = 1; while ($u = mysqli_fetch_assoc($data)): ?>
    <tr>
      <td><?= $no++ ?></td>
      <td><?= htmlspecialchars($u['nama']) ?></td>
      <td><?= htmlspecialchars($u['username']) ?></td>
      <td><?= htmlspecialchars($u['role']) ?></td>
      <td>
        <a class="btn btn-sm" href="edit.php?id=<?= $u['id'] ?>">Edit</a>
        <a class="btn btn-sm btn-danger" href="hapus.php?id=<?= $u['id'] ?>"
           onclick="return confirm('Hapus pengguna ini?')">Hapus</a>
      </td>
    </tr>
    <?php endwhile; ?>
  </table>
</div>

<?php include '../../includes/footer.php'; ?>