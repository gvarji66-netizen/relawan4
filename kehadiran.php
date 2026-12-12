<?php
require_once 'includes/auth.php';
require_once 'config/koneksi.php';
$pesan = ''; $error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $idp = (int)($_POST['id_pendaftaran'] ?? 0);
    $tgl = $_POST['tanggal'] ?? '';
    $sh  = $_POST['status_hadir'] ?? '';
    $jm  = ($_POST['jam_masuk'] ?? '') ?: null;
    $jk  = ($_POST['jam_keluar'] ?? '') ?: null;
    $d   = DateTime::createFromFormat('Y-m-d', $tgl);
    if ($idp <= 0 || !$d || $d->format('Y-m-d') !== $tgl) {
        $error = 'Pilih relawan dan isi tanggal yang valid.';
    } elseif (!in_array($sh, ['hadir', 'izin', 'alpa'], true)) {
        $error = 'Status kehadiran tidak valid.';
    } else {
        try {
            $st = $pdo->prepare('INSERT INTO kehadiran (id_pendaftaran,tanggal,status_hadir,jam_masuk,jam_keluar) VALUES (?,?,?,?,?) ON DUPLICATE KEY UPDATE status_hadir=VALUES(status_hadir), jam_masuk=VALUES(jam_masuk), jam_keluar=VALUES(jam_keluar)');
            $st->execute([$idp, $tgl, $sh, $jm, $jk]);
            $pesan = 'Kehadiran tersimpan.';
        } catch (PDOException $e) {
            $error = 'Gagal menyimpan kehadiran.';
        }
    }
}
$st = $pdo->prepare('SELECT p.id_pendaftaran, r.nama, k.judul FROM pendaftaran_relawan p JOIN relawan r ON r.id_relawan=p.id_relawan JOIN kegiatan k ON k.id_kegiatan=p.id_kegiatan WHERE p.status = ? ORDER BY k.judul, r.nama');
$st->execute(['diterima']);
$opsi = $st->fetchAll();

$st = $pdo->prepare('SELECT r.nama, k.judul, COALESCE(SUM(h.status_hadir = ?),0) AS hadir, COUNT(h.id_kehadiran) AS total, fn_predikat_kehadiran(p.id_pendaftaran) AS predikat FROM pendaftaran_relawan p JOIN relawan r ON r.id_relawan=p.id_relawan JOIN kegiatan k ON k.id_kegiatan=p.id_kegiatan LEFT JOIN kehadiran h ON h.id_pendaftaran=p.id_pendaftaran WHERE p.status = ? GROUP BY p.id_pendaftaran, r.nama, k.judul ORDER BY k.judul, r.nama');
$st->execute(['hadir', 'diterima']);
$rekap = $st->fetchAll();
include 'includes/header.php';
?>
<h2>Kehadiran Relawan</h2>
<?php if ($pesan): ?><div class='ok'><?= e($pesan) ?></div><?php endif; ?>
<?php if ($error): ?><div class='err'><?= e($error) ?></div><?php endif; ?>
<div class='card'>
<form method='post'>
  Relawan (pendaftaran diterima)
  <select name='id_pendaftaran' required>
    <option value=''>-- pilih --</option>
    <?php foreach ($opsi as $o): ?><option value='<?= (int)$o['id_pendaftaran'] ?>'><?= e($o['nama']) ?> - <?= e($o['judul']) ?></option><?php endforeach; ?>
  </select>
  Tanggal<input type='date' name='tanggal' required>
  Status
  <select name='status_hadir'><option>hadir</option><option>izin</option><option>alpa</option></select>
  Jam masuk<input type='time' name='jam_masuk'>
  Jam keluar<input type='time' name='jam_keluar'>
  <button type='submit'>Simpan</button>
</form>
</div>
<div class='card'>
<h3>Rekap kehadiran</h3>
<table><tr><th>Relawan</th><th>Kegiatan</th><th>Hadir</th><th>Total hari</th><th>Predikat</th></tr>
<?php foreach ($rekap as $r): ?>
<tr><td><?= e($r['nama']) ?></td><td><?= e($r['judul']) ?></td><td><?= e($r['hadir']) ?></td><td><?= e($r['total']) ?></td><td><?= e($r['predikat']) ?></td></tr>
<?php endforeach; ?></table>
</div>
<?php include 'includes/footer.php'; ?>
