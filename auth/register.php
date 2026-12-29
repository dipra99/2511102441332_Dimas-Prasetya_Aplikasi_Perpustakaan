<?php
require '../config/koneksi.php';
$pesan = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    if ($username === '' || strlen($password) < 6) {
        $pesan = 'Isi username dan password minimal 6 karakter.';
    } elseif (query('SELECT id FROM users WHERE username = ?', [$username])->num_rows) {
        $pesan = 'Username sudah dipakai.';
    } else {
        query('INSERT INTO users (username, password) VALUES (?, ?)', [$username, password_hash($password, PASSWORD_DEFAULT)]);
        header('Location: login.php'); exit;
    }
}
kepala('Register'); ?>
<section class="kotak">
  <h2>Register</h2>
  <p class="pesan"><?= e($pesan) ?></p>
  <form method="post">
    <label>Username <input name="username" maxlength="50" required></label>
    <label>Password <input type="password" name="password" minlength="6" required></label>
    <button>Daftar</button>
  </form>
  <p>Sudah punya akun? <a href="login.php">Login</a></p>
</section>
<?php kaki();
