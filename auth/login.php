<?php
require '../config/koneksi.php';
$pesan = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user = query('SELECT * FROM users WHERE username = ?', [trim($_POST['username'] ?? '')])->fetch_assoc();
    if ($user && password_verify($_POST['password'] ?? '', $user['password'])) {
        session_regenerate_id(true);
        $_SESSION['user'] = $user['username'];
        header('Location: ../pages/dashboard.php'); exit;
    }
    $pesan = 'Username atau password salah.';
}
kepala('Login'); ?>
<section class="kotak">
  <h2>Login</h2>
  <p class="pesan"><?= e($pesan) ?></p>
  <form method="post">
    <label>Username <input name="username" required></label>
    <label>Password <input type="password" name="password" required></label>
    <button>Masuk</button>
  </form>
  <p>Belum punya akun? <a href="register.php">Register</a></p>
</section>
<?php kaki();
