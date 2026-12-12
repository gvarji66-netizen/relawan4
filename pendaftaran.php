<?php require 'includes/db.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $aksi = $_POST['aksi'] ?? '';
    try {
        if ($aksi === 'daftar') {                       // memanggil STORED PROCEDURE
            $idr = (int)($_POST['id_relawan'] ?? 0); $idk = (int)($_POST['id_kegiatan'] ?? 0);
            if ($idr < 1 || $idk < 1) { flash('Pilih relawan dan kegiatan.', 'err'); redirect('pendaftaran.php'); }
            $pdo->prepare('CALL sp_daftar_relawan(?, ?, @pesan)')->execute([$idr, $idk]);
            $pesan = $pdo->query('SELECT @pesan')->fetchColumn();
            flash($pesan, str_starts_with($pesan, 'BERHASIL') ? 'ok' : 'err');
        } elseif ($aksi === 'status') {                 // memicu TRIGGER (kuota + log)
            $st = $_POST['status'] ?? '';
            if (!in_array($st, ['Menunggu','Diterima','Ditolak'], true)) { flash('Status tidak valid.', 'err'); redirect('pendaftaran.php'); }
            $pdo->prepare('UPDATE pendaftaran_relawan SET status=? WHERE id_pendaftaran=?')->execute([$st, (int)$_POST['id']]);
            flash('Status pendaftaran diperbarui.');
        } elseif ($aksi === 'hapus') {
            $pdo->prepare('DELETE FROM pendaftaran_relawan WHERE id_pendaftaran=?')->execute([(int)$_POST['id']]);
            flash('Pendaftaran dihapus.');
        }
    } catch (PDOException $e) { flash(pesan_db($e), 'err'); }
    redirect('pendaftaran.php');
}
$rel = $pdo->query('SELECT id_relawan, nim, nama FROM relawan ORDER BY nama')->fetchAll();
$keg = $pdo->query("SELECT id_kegiatan, nama_kegiatan, status FROM kegiatan ORDER BY tgl_mulai DESC")->fetchAll();
$rows = $pdo->query("SELECT p.id_pendaftaran, r.nama, r.nim, k.nama_kegiatan, p.tgl_pendaftaran, p.status
  FROM pendaftaran_relawan p JOIN relawan r ON r.id_relawan=p.id_relawan JOIN kegiatan k ON k.id_kegiatan=p.id_kegiatan
  ORDER BY p.id_pendaftaran DESC")->fetchAll();
include 'includes/header.php'; ?>
<h1>Pendaftaran Relawan</h1>
<div class="card"><h2>Daftarkan relawan ke kegiatan</h2>
<form method="post"><input type="hidden" name="aksi" value="daftar">
  <label>Relawan <select name="id_relawan" required><option value="">-- pilih --</option>
    <?php foreach ($rel as $r): ?><option value="<?= $r['id_relawan'] ?>"><?= h($r['nim'].' - '.$r['nama']) ?></option><?php endforeach; ?></select></label>
  <label>Kegiatan <select name="id_kegiatan" required><option value="">-- pilih --</option>
    <?php foreach ($keg as $k): ?><option value="<?= $k['id_kegiatan'] ?>"><?= h($k['nama_kegiatan'].' ('.$k['status'].')') ?></option><?php endforeach; ?></select></label>
  <p><button>Daftarkan</button></p></form></div>
<div class="card"><table><tr><th>#</th><th>Relawan</th><th>Kegiatan</th><th>Tgl daftar</th><th>Status</th><th>Aksi</th></tr>
<?php foreach ($rows as $r): ?>
<tr><td><?= $r['id_pendaftaran'] ?></td><td><?= h($r['nama']) ?> (<?= h($r['nim']) ?>)</td><td><?= h($r['nama_kegiatan']) ?></td><td><?= h($r['tgl_pendaftaran']) ?></td>
<td><form class="inline" method="post"><input type="hidden" name="aksi" value="status"><input type="hidden" name="id" value="<?= $r['id_pendaftaran'] ?>">
  <select name="status"><?php foreach (['Menunggu','Diterima','Ditolak'] as $s): ?><option <?= $r['status']===$s?'selected':'' ?>><?= $s ?></option><?php endforeach; ?></select> <button>Ubah</button></form></td>
<td><form class="inline" method="post" onsubmit="return confirm('Hapus pendaftaran?')"><input type="hidden" name="aksi" value="hapus"><input type="hidden" name="id" value="<?= $r['id_pendaftaran'] ?>"><button class="del">Hapus</button></form></td></tr>
<?php endforeach; ?></table></div>
<?php include 'includes/footer.php'; ?>
