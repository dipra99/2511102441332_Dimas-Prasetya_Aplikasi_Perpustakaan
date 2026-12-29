<?php
require '../config/koneksi.php';
wajib_login();
$tabel = $_GET['tabel'] ?? 'buku';
if (!in_array($tabel, ['buku', 'anggota', 'peminjaman'], true)) $tabel = 'buku';

// Pengembalian buku
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['kembali'])) {
    query('UPDATE peminjaman SET tgl_kembali = CURDATE() WHERE id = ?', [$_POST['kembali']]);
    header('Location: dashboard.php?tabel=peminjaman'); exit;
}

$cari = trim($_GET['cari'] ?? '');
$like = "%$cari%";
if ($tabel === 'buku') {
    $data = query('SELECT * FROM buku WHERE judul LIKE ? OR penulis LIKE ? ORDER BY judul', [$like, $like]);
    $kolom = ['Sampul', 'Judul', 'Penulis'];
} elseif ($tabel === 'anggota') {
    $data = query('SELECT * FROM anggota WHERE nama LIKE ? OR alamat LIKE ? ORDER BY nama', [$like, $like]);
    $kolom = ['Nama', 'Alamat'];
} else {
    $data = query('SELECT p.*, b.judul, a.nama FROM peminjaman p
        JOIN buku b ON b.id = p.buku_id JOIN anggota a ON a.id = p.anggota_id
        WHERE b.judul LIKE ? OR a.nama LIKE ? ORDER BY p.id DESC', [$like, $like]);
    $kolom = ['Buku', 'Anggota', 'Tgl Pinjam', 'Tgl Kembali'];
}
kepala(ucfirst($tabel)); ?>
<section>
  <h2>Data <?= e(ucfirst($tabel)) ?></h2>
  <?php if (isset($_GET['gagal'])): ?><p class="pesan">Data tidak bisa dihapus karena masih dipakai di peminjaman.</p><?php endif; ?>
  <div class="alat">
    <a class="tombol" href="tambah.php?tabel=<?= e($tabel) ?>">Tambah</a>
    <form class="cari">
      <input type="hidden" name="tabel" value="<?= e($tabel) ?>">
      <input name="cari" placeholder="Cari..." value="<?= e($cari) ?>">
      <button>Cari</button>
    </form>
  </div>
  <div class="gulir">
  <table>
    <tr><?php foreach ($kolom as $k) echo "<th>$k</th>"; ?><th>Aksi</th></tr>
    <?php foreach ($data as $d): ?>
    <tr>
      <?php if ($tabel === 'buku'): ?>
        <td><?php if ($d['sampul']): ?><img src="../assets/uploads/<?= e($d['sampul']) ?>" alt="Sampul"><?php else: ?>-<?php endif; ?></td>
        <td><?= e($d['judul']) ?></td><td><?= e($d['penulis']) ?></td>
      <?php elseif ($tabel === 'anggota'): ?>
        <td><?= e($d['nama']) ?></td><td><?= e($d['alamat']) ?></td>
      <?php else: ?>
        <td><?= e($d['judul']) ?></td><td><?= e($d['nama']) ?></td>
        <td><?= e($d['tgl_pinjam']) ?></td><td><?= e($d['tgl_kembali'] ?? 'Belum kembali') ?></td>
      <?php endif; ?>
      <td class="aksi">
        <?php if ($tabel === 'peminjaman' && !$d['tgl_kembali']): ?>
          <form method="post"><button name="kembali" value="<?= e($d['id']) ?>">Kembalikan</button></form>
        <?php endif; ?>
        <a href="edit.php?tabel=<?= e($tabel) ?>&id=<?= e($d['id']) ?>">Edit</a>
        <form method="post" action="hapus.php?tabel=<?= e($tabel) ?>" onsubmit="return confirm('Hapus data ini?')">
          <button name="id" value="<?= e($d['id']) ?>">Hapus</button>
        </form>
      </td>
    </tr>
    <?php endforeach; ?>
  </table>
  </div>
</section>
<?php kaki();
