<?php
require_once 'includes/auth.php';
require_once 'config/koneksi.php';
$pesan = ''; $error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        if (($_POST['aksi'] ?? '') === 'tambah') {
            $idp  = (int)($_POST['id_pendaftaran'] ?? 0);
            $nama = trim($_POST['nama_tugas'] ?? '');
            $desk = trim($_POST['deskripsi'] ?? '');
            if ($idp <= 0 || $nama === '') {
                $error = 'Pilih relawan dan isi nama tugas.';
            } else {
                $st = $pdo->prepare('INSERT INTO tugas_relawan (id_pendaftaran,nama_tugas,deskripsi) VALUES (?,?,?)');
                $st->execute([$idp, $nama, $desk]);
                $pesan = 'Tugas ditambahkan.';
            }
        } elseif (($_POST['aksi'] ?? '') === 'status') {
            $s = $_POST['status_tugas'] ?? '';
            if (in_array($s, ['belum', 'proses', 'selesai'], true)) {
                $st = $pdo->prepare('UPDATE tugas_relawan SET status_tugas = ? WHERE id_tugas = ?');
                $st->execute([$s, (int)($_POST['id'] ?? 0)]);
                $pesan = 'Status tugas diperbarui.';
            }
        }
    } catch (PDOException $e) {
        $error = 'Gagal menyimpan data tugas.';
    }
}
$st = $pdo->prepare('SELECT p.id_pendaftaran, r.nama, k.judul FROM pendaftaran_relawan p JOIN relawan r ON r.id_relawan=p.id_relawan JOIN kegiatan k ON k.id_kegiatan=p.id_kegiatan WHERE p.status = ? ORDER BY k.judul, r.nama');
$st->execute(['diterima']);
$opsi = $st->fetchAll();
$tugas = $pdo->query('SELECT t.id_tugas, t.nama_tugas, t.status_tugas, r.nama, k.judul FROM tugas_relawan t JOIN pendaftaran_relawan p ON p.id_pendaftaran=t.id_pendaftaran JOIN relawan r ON r.id_relawan=p.id_relawan JOIN kegiatan k ON k.id_kegiatan=p.id_kegiatan ORDER BY k.judul, r.nama')->fetchAll();
include 'includes/header.php';
?>
<h2>Tugas Relawan</h2>
<?php if ($pesan): ?><div class='ok'><?= e($pesan) ?></div><?php endif; ?>
<?php if ($error): ?><div class='err'><?= e($error) ?></div><?php endif; ?>
<div class='card'>
<form method='post'>
  <input type='hidden' name='aksi' value='tambah'>
  Relawan
  <select name='id_pendaftaran' required>
    <option value=''>-- pilih --</option>
    <?php foreach ($opsi as $o): ?><option value='<?= (int)$o['id_pendaftaran'] ?>'><?= e($o['nama']) ?> - <?= e($o['judul']) ?></option><?php endforeach; ?>
  </select>
  Nama tugas<input name='nama_tugas' required>
  Deskripsi<input name='deskripsi'>
  <button type='submit'>Tambah tugas</button>
</form>
</div>
<div class='card'>
<table><tr><th>Relawan</th><th>Kegiatan</th><th>Tugas</th><th>Status</th></tr>
<?php foreach ($tugas as $t): ?>
<tr><td><?= e($t['nama']) ?></td><td><?= e($t['judul']) ?></td><td><?= e($t['nama_tugas']) ?></td>
<td><form method='post' class='inline'>
  <input type='hidden' name='aksi' value='status'>
  <input type='hidden' name='id' value='<?= (int)$t['id_tugas'] ?>'>
  <select name='status_tugas' style='width:auto'>
  <?php foreach (['belum', 'proses', 'selesai'] as $s): ?><option <?= $s === $t['status_tugas'] ? 'selected' : '' ?>><?= $s ?></option><?php endforeach; ?>
  </select> <button type='submit'>Simpan</button>
</form></td></tr>
<?php endforeach; ?></table>
</div>
<?php include 'includes/footer.php'; ?>
