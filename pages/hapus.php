<?php
require '../config/koneksi.php';
wajib_login();
$tabel = $_GET['tabel'] ?? '';
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !in_array($tabel, ['buku', 'anggota', 'peminjaman'], true)) {
    header('Location: dashboard.php'); exit;
}
$id = $_POST['id'] ?? 0;
$gagal = '';
try {
    $lama = query("SELECT * FROM $tabel WHERE id = ?", [$id])->fetch_assoc();
    query("DELETE FROM $tabel WHERE id = ?", [$id]);
    if (!empty($lama['sampul'])) @unlink('../assets/uploads/' . $lama['sampul']);
} catch (mysqli_sql_exception $ex) {
    $gagal = '&gagal=1';
}
header("Location: dashboard.php?tabel=$tabel$gagal");
