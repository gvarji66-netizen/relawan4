<?php include 'includes/header.php';
$total = $pdo->query("SELECT
  (SELECT COUNT(*) FROM relawan WHERE status='aktif') AS relawan_aktif,
  (SELECT COUNT(*) FROM kegiatan) AS kegiatan,
  (SELECT COUNT(*) FROM pendaftaran_relawan WHERE status='diterima') AS diterima,
  (SELECT COALESCE(SUM(jumlah_penerima_manfaat),0) FROM dokumentasi) AS manfaat")->fetch();

$perOrg = $pdo->query("SELECT o.nama_organisasi, COALESCE(SUM(d.jumlah_penerima_manfaat),0) AS total
  FROM organisasi o
  LEFT JOIN kegiatan k ON k.id_organisasi=o.id_organisasi
  LEFT JOIN dokumentasi d ON d.id_kegiatan=k.id_kegiatan
  GROUP BY o.id_organisasi, o.nama_organisasi")->fetchAll();
?>
<h2>Sistem Manajemen Relawan dan Kegiatan Sosial Mahasiswa</h2>
<div class="grid">
  <div class="card"><b>Relawan aktif</b><br><?= e($total['relawan_aktif']) ?></div>
  <div class="card"><b>Kegiatan</b><br><?= e($total['kegiatan']) ?></div>
  <div class="card"><b>Pendaftaran diterima</b><br><?= e($total['diterima']) ?></div>
  <div class="card"><b>Penerima manfaat</b><br><?= e($total['manfaat']) ?></div>
</div>
<div class="card">
  <h3>Penerima manfaat per organisasi</h3>
  <table><tr><th>Organisasi</th><th>Total</th></tr>
  <?php foreach ($perOrg as $r): ?>
    <tr><td><?= e($r['nama_organisasi']) ?></td><td><?= e($r['total']) ?></td></tr>
  <?php endforeach; ?></table>
</div>
<?php include 'includes/footer.php'; ?>
