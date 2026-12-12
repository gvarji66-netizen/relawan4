<?php
require_once 'includes/auth.php';
require_once 'config/koneksi.php';
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $judul   = trim($_POST['judul'] ?? '');
    $desk    = trim($_POST['deskripsi'] ?? '');
    $org     = (int)($_POST['id_organisasi'] ?? 0);
    $lok     = (int)($_POST['id_lokasi'] ?? 0);
    $mulai   = $_POST['tanggal_mulai'] ?? '';
    $selesai = $_POST['tanggal_selesai'] ?? '';
    $kuota   = (int)($_POST['kuota'] ?? 0);
    if ($judul === '' || $org <= 0 || $lok <= 0 || $mulai === '' || $selesai === '') {
        $error = 'Semua kolom wajib diisi.';
    } elseif ($kuota <= 0) {
        $error = 'Kuota harus lebih dari 0.';
    } elseif ($selesai < $mulai) {
        $error = 'Tanggal selesai tidak boleh sebelum tanggal mulai.';
    } else {
        try {
            $st = $pdo->prepare('INSERT INTO kegiatan (id_organisasi,id_lokasi,judul,deskripsi,tanggal_mulai,tanggal_selesai,kuota) VALUES (?,?,?,?,?,?,?)');
            $st->execute([$org, $lok, $judul, $desk, $mulai, $selesai, $kuota]);
            header('Location: kegiatan.php');
            exit;
        } catch (PDOException $e) {
            $error = 'Gagal menyimpan kegiatan.';
        }
    }
}
$orgs = $pdo->query('SELECT id_organisasi, nama_organisasi FROM organisasi ORDER BY 2')->fetchAll();
$loks = $pdo->query('SELECT id_lokasi, nama_lokasi FROM lokasi ORDER BY 2')->fetchAll();
include 'includes/header.php';
?>
<h2>Tambah Kegiatan</h2>
<?php if ($error): ?><div class='err'><?= e($error) ?></div><?php endif; ?>
<div class='card'>
<form method='post'>
  Judul<input name='judul' required>
  Deskripsi<input name='deskripsi'>
  Organisasi
  <select name='id_organisasi' required>
    <option value=''>-- pilih --</option>
    <?php foreach ($orgs as $o): ?><option value='<?= (int)$o['id_organisasi'] ?>'><?= e($o['nama_organisasi']) ?></option><?php endforeach; ?>
  </select>
  Lokasi
  <select name='id_lokasi' required>
    <option value=''>-- pilih --</option>
    <?php foreach ($loks as $l): ?><option value='<?= (int)$l['id_lokasi'] ?>'><?= e($l['nama_lokasi']) ?></option><?php endforeach; ?>
  </select>
  Tanggal mulai<input type='date' name='tanggal_mulai' required>
  Tanggal selesai<input type='date' name='tanggal_selesai' required>
  Kuota<input type='number' name='kuota' min='1' required>
  <button type='submit'>Simpan</button>
</form>
</div>
<?php include 'includes/footer.php'; ?>
