<?php
session_start();
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
$conn = new mysqli('localhost', 'root', '', 'perpustakaan');
$conn->set_charset('utf8mb4');

// Menjalankan query dengan prepared statement
function query($sql, $params = []) {
    global $conn;
    $stmt = $conn->prepare($sql);
    if ($params) $stmt->bind_param(str_repeat('s', count($params)), ...$params);
    $stmt->execute();
    return $stmt->get_result();
}
// Mencegah XSS
function e($teks) {
    return htmlspecialchars((string)$teks, ENT_QUOTES, 'UTF-8');
}
// Proteksi halaman
function wajib_login() {
    if (empty($_SESSION['user'])) {
        header('Location: ../auth/login.php');
        exit;
    }
}
function kepala($judul) { ?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($judul) ?> - Perpustakaan</title>
<link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<header>
  <h1>Perpustakaan</h1>
  <?php if (!empty($_SESSION['user'])): ?>
  <nav>
    <a href="../pages/dashboard.php?tabel=buku">Buku</a>
    <a href="../pages/dashboard.php?tabel=anggota">Anggota</a>
    <a href="../pages/dashboard.php?tabel=peminjaman">Peminjaman</a>
    <a href="../auth/logout.php">Logout</a>
  </nav>
  <?php endif; ?>
</header>
<main>
<?php }
function kaki() {
    echo '</main><footer>Aplikasi Perpustakaan Sederhana</footer></body></html>';
}
