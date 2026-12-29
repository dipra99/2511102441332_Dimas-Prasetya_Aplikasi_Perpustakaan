<?php
// Dipakai bersama oleh tambah.php dan edit.php
require '../config/koneksi.php';
wajib_login();
$kolom = [
    'buku' => ['judul', 'penulis'],
    'anggota' => ['nama', 'alamat'],
    'peminjaman' => ['buku_id', 'anggota_id', 'tgl_pinjam'],
];
$tabel = $_GET['tabel'] ?? '';
if (!isset($kolom[$tabel])) { header('Location: dashboard.php'); exit; }

$id = $edit ? ($_GET['id'] ?? 0) : null;
$lama = [];
if ($edit) {
    $lama = query("SELECT * FROM $tabel WHERE id = ?", [$id])->fetch_assoc();
    if (!$lama) { header("Location: dashboard.php?tabel=$tabel"); exit; }
}
$pesan = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $isi = [];
    foreach ($kolom[$tabel] as $k) {
        $isi[$k] = trim($_POST[$k] ?? '');
        if ($isi[$k] === '') $pesan = 'Semua kolom wajib diisi.';
    }
    // Satu buku tidak bisa dipinjam dua kali sebelum kembali
    if (!$pesan && $tabel === 'peminjaman' && empty($lama['tgl_kembali']) &&
        query('SELECT id FROM peminjaman WHERE buku_id = ? AND tgl_kembali IS NULL AND id <> ?', [$isi['buku_id'], $id ?? 0])->num_rows) {
        $pesan = 'Buku ini sedang dipinjam.';
    }
    // Upload sampul: cek ekstensi, ukuran, dan isi file
    $file = $_FILES['sampul'] ?? null;
    if (!$pesan && $tabel === 'buku' && $file && $file['error'] !== UPLOAD_ERR_NO_FILE) {
        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        if ($file['error'] !== UPLOAD_ERR_OK || $file['size'] > 2 * 1024 * 1024) {
            $pesan = 'Upload gagal. Ukuran maksimal 2 MB.';
        } elseif (!in_array($ext, ['jpg', 'jpeg', 'png'], true) || !getimagesize($file['tmp_name'])) {
            $pesan = 'Sampul harus gambar JPG atau PNG.';
        } else {
            $nama = bin2hex(random_bytes(8)) . ".$ext";
            if (!is_dir('../assets/uploads')) mkdir('../assets/uploads');
            if (move_uploaded_file($file['tmp_name'], "../assets/uploads/$nama")) $isi['sampul'] = $nama;
            else $pesan = 'File gagal disimpan.';
        }
    }
    if (!$pesan) {
        $nama_kolom = array_keys($isi);
        if ($edit) {
            $set = implode(', ', array_map(fn($k) => "$k = ?", $nama_kolom));
            query("UPDATE $tabel SET $set WHERE id = ?", [...array_values($isi), $id]);
            if (isset($isi['sampul']) && $lama['sampul']) @unlink('../assets/uploads/' . $lama['sampul']);
        } else {
            $tanda = implode(', ', array_fill(0, count($isi), '?'));
            query("INSERT INTO $tabel (" . implode(', ', $nama_kolom) . ") VALUES ($tanda)", array_values($isi));
        }
        header("Location: dashboard.php?tabel=$tabel"); exit;
    }
}
$nilai = fn($k) => e($_POST[$k] ?? $lama[$k] ?? '');
kepala(($edit ? 'Edit ' : 'Tambah ') . $tabel); ?>
<section class="kotak">
  <h2><?= $edit ? 'Edit' : 'Tambah' ?> <?= e(ucfirst($tabel)) ?></h2>
  <p class="pesan"><?= e($pesan) ?></p>
  <form method="post" enctype="multipart/form-data">
  <?php if ($tabel === 'buku'): ?>
    <label>Judul <input name="judul" maxlength="150" value="<?= $nilai('judul') ?>" required></label>
    <label>Penulis <input name="penulis" maxlength="100" value="<?= $nilai('penulis') ?>" required></label>
    <label>Sampul (JPG/PNG, maks. 2 MB) <input type="file" name="sampul" accept=".jpg,.jpeg,.png"></label>
  <?php elseif ($tabel === 'anggota'): ?>
    <label>Nama <input name="nama" maxlength="100" value="<?= $nilai('nama') ?>" required></label>
    <label>Alamat <input name="alamat" maxlength="200" value="<?= $nilai('alamat') ?>" required></label>
  <?php else: ?>
    <?php foreach (['buku_id' => ['Buku', 'SELECT id, judul AS teks FROM buku ORDER BY judul'],
                    'anggota_id' => ['Anggota', 'SELECT id, nama AS teks FROM anggota ORDER BY nama']] as $k => [$label, $sql]): ?>
    <label><?= $label ?>
      <select name="<?= $k ?>" required>
        <option value="">Pilih</option>
        <?php foreach (query($sql) as $o): ?>
        <option value="<?= e($o['id']) ?>" <?= $nilai($k) == $o['id'] ? 'selected' : '' ?>><?= e($o['teks']) ?></option>
        <?php endforeach; ?>
      </select>
    </label>
    <?php endforeach; ?>
    <label>Tanggal pinjam <input type="date" name="tgl_pinjam" value="<?= $nilai('tgl_pinjam') ?: date('Y-m-d') ?>" required></label>
  <?php endif; ?>
    <button>Simpan</button>
    <a href="dashboard.php?tabel=<?= e($tabel) ?>">Batal</a>
  </form>
</section>
<?php kaki();
