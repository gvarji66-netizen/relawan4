<?php
require_once 'includes/auth.php';
require_once 'config/koneksi.php';
$pesan = ''; $error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        if (($_POST['aksi'] ?? '') === 'daftar') {
            $idR = (int)($_POST['id_relawan'] ?? 0);
            $idK = (int)($_POST['id_kegiatan'] ?? 0);
            if ($idR <= 0 || $idK <= 0) {
                $error = 'Pilih relawan dan kegiatan.';
            } else {
                // memanggil Stored Procedure
                $st = $pdo->prepare("CALL sp_daftar_relawan(?, ?)");
                $st->execute([$idR, $idK]);
                $hasil = $st->fetch();
                $st->closeCursor();
                $pesan = 'Pendaftaran berhasil dengan status: ' . $hasil['status_pendaftaran'];
            }
        } elseif (($_POST['aksi'] ?? '') === 'status') {
            $baru = $_POST['status'] ?? '';
            if (in_array($baru, ['menunggu','diterima','ditolak'], true)) {
                $st = $pdo->prepare("UPDATE pendaftaran_relawan SET status = ? WHERE id_pendaftaran = ?");
                $st->execute([$baru, (int)$_POST['id']]);   // memicu trigger log
                $pesan = 'Status diperbarui (tercatat di log oleh trigger).';
            }
        }
    } catch (PDOException $e) {
        // pesan dari SIGNAL (trigger/procedure) ada di errorInfo[2]
        if ($e->getCode() == 23000) {
            $error = 'Relawan sudah terdaftar pada kegiatan ini.';
        } else {
            $error = $e->errorInfo[2] ?? 'Terjadi kesalahan database.';
        }
    }
}

$relawan  = $pdo->query("SELECT id_relawan, nama, status FROM relawan ORDER BY nama")->fetchAll();
$kegiatan = $pdo->query("SELECT id_kegiatan, judul FROM kegiatan WHERE status IN ('rencana','berjalan') ORDER BY judul")->fetchAll();
$daftar = $pdo->query("SELECT p.id_pendaftaran, r.nama, k.judul, p.status,
        fn_predikat_kehadiran(p.id_pendaftaran) AS predikat
    FROM pendaftaran_relawan p
    JOIN relawan r ON r.id_relawan = p.id_relawan
    JOIN kegiatan k ON k.id_kegiatan = p.id_kegiatan
    ORDER BY p.id_pendaftaran DESC")->fetchAll();
$log = $pdo->query("SELECT * FROM log_pendaftaran ORDER BY id_log DESC LIMIT 10")->fetchAll();

include 'includes/header.php';
?>
<h2>Pendaftaran Relawan</h2>
<?php if ($pesan): ?><div class="ok"><?= e($pesan) ?></div><?php endif; ?>
<?php if ($error): ?><div class="err"><?= e($error) ?></div><?php endif; ?>

<div class="card">
  <h3>Daftarkan relawan ke kegiatan</h3>
  <form method="post">
    <input type="hidden" name="aksi" value="daftar">
    Relawan
    <select name="id_relawan" required>
      <option value="">-- pilih --</option>
      <?php foreach ($relawan as $r): ?>
        <option value="<?= (int)$r['id_relawan'] ?>"><?= e($r['nama']) ?> (<?= e($r['status']) ?>)</option>
      <?php endforeach; ?>
    </select>
    Kegiatan
    <select name="id_kegiatan" required>
      <option value="">-- pilih --</option>
      <?php foreach ($kegiatan as $k): ?>
        <option value="<?= (int)$k['id_kegiatan'] ?>"><?= e($k['judul']) ?></option>
      <?php endforeach; ?>
    </select>
    <button type="submit">Daftarkan</button>
  </form>
</div>

<div class="card">
  <h3>Data pendaftaran</h3>
  <table>
    <tr><th>Relawan</th><th>Kegiatan</th><th>Status</th><th>Predikat kehadiran</th><th>Ubah status</th></tr>
    <?php foreach ($daftar as $d): ?>
    <tr>
      <td><?= e($d['nama']) ?></td><td><?= e($d['judul']) ?></td>
      <td><?= e($d['status']) ?></td><td><?= e($d['predikat']) ?></td>
      <td>
        <form method="post" class="inline">
          <input type="hidden" name="aksi" value="status">
          <input type="hidden" name="id" value="<?= (int)$d['id_pendaftaran'] ?>">
          <select name="status" style="width:auto">
            <?php foreach (['menunggu','diterima','ditolak'] as $s): ?>
              <option <?= $s === $d['status'] ? 'selected' : '' ?>><?= $s ?></option>
            <?php endforeach; ?>
          </select>
          <button type="submit">Simpan</button>
        </form>
      </td>
    </tr>
    <?php endforeach; ?>
  </table>
</div>

<div class="card">
  <h3>Log perubahan status (diisi trigger)</h3>
  <table>
    <tr><th>ID Pendaftaran</th><th>Lama</th><th>Baru</th><th>Waktu</th></tr>
    <?php foreach ($log as $l): ?>
    <tr><td><?= e($l['id_pendaftaran']) ?></td><td><?= e($l['status_lama']) ?></td>
        <td><?= e($l['status_baru']) ?></td><td><?= e($l['waktu_ubah']) ?></td></tr>
    <?php endforeach; ?>
  </table>
</div>
<?php include 'includes/footer.php'; ?>
