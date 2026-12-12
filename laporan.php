<?php include 'includes/header.php';
$join = $pdo->query("SELECT r.nama, k.nama_kegiatan, l.nama_lokasi, p.status
  FROM pendaftaran_relawan p JOIN relawan r ON r.id_relawan=p.id_relawan JOIN kegiatan k ON k.id_kegiatan=p.id_kegiatan JOIN lokasi l ON l.id_lokasi=k.id_lokasi
  WHERE p.status='Diterima' ORDER BY k.nama_kegiatan, r.nama")->fetchAll();
$grp = $pdo->query("SELECT k.nama_kegiatan, k.kuota, COUNT(*) AS jml_diterima
  FROM kegiatan k JOIN pendaftaran_relawan p ON p.id_kegiatan=k.id_kegiatan WHERE p.status='Diterima'
  GROUP BY k.id_kegiatan, k.nama_kegiatan, k.kuota HAVING COUNT(*) >= 2 ORDER BY jml_diterima DESC")->fetchAll();
$dampak = $pdo->query("SELECT o.nama_organisasi, COUNT(DISTINCT k.id_kegiatan) AS jml_kegiatan, SUM(d.penerima_manfaat) AS total_penerima
  FROM organisasi o JOIN kegiatan k ON k.id_organisasi=o.id_organisasi JOIN dokumentasi d ON d.id_kegiatan=k.id_kegiatan
  GROUP BY o.id_organisasi, o.nama_organisasi")->fetchAll();
$log = $pdo->query("SELECT * FROM log_pendaftaran ORDER BY id_log DESC LIMIT 20")->fetchAll();
?>
<h1>Laporan</h1>
<h2>1. Relawan diterima per kegiatan (JOIN 4 tabel)</h2>
<div class="card"><table><tr><th>Relawan</th><th>Kegiatan</th><th>Lokasi</th><th>Status</th></tr>
<?php foreach ($join as $r): ?><tr><td><?= h($r['nama']) ?></td><td><?= h($r['nama_kegiatan']) ?></td><td><?= h($r['nama_lokasi']) ?></td><td><?= h($r['status']) ?></td></tr><?php endforeach; ?></table></div>
<h2>2. Kegiatan dengan minimal 2 relawan diterima (GROUP BY + HAVING)</h2>
<div class="card"><table><tr><th>Kegiatan</th><th>Kuota</th><th>Diterima</th></tr>
<?php foreach ($grp as $r): ?><tr><td><?= h($r['nama_kegiatan']) ?></td><td><?= $r['kuota'] ?></td><td><?= $r['jml_diterima'] ?></td></tr><?php endforeach; ?></table></div>
<h2>3. Dampak per organisasi (GROUP BY + SUM)</h2>
<div class="card"><table><tr><th>Organisasi</th><th>Jumlah kegiatan terdokumentasi</th><th>Total penerima manfaat</th></tr>
<?php foreach ($dampak as $r): ?><tr><td><?= h($r['nama_organisasi']) ?></td><td><?= $r['jml_kegiatan'] ?></td><td><?= $r['total_penerima'] ?></td></tr><?php endforeach; ?></table></div>
<h2>4. Jejak perubahan status (diisi otomatis oleh Trigger)</h2>
<div class="card"><table><tr><th>Waktu</th><th>ID Pendaftaran</th><th>Status lama</th><th>Status baru</th></tr>
<?php foreach ($log as $r): ?><tr><td><?= h($r['waktu_ubah']) ?></td><td><?= $r['id_pendaftaran'] ?></td><td><?= h($r['status_lama']) ?></td><td><?= h($r['status_baru']) ?></td></tr><?php endforeach; ?></table></div>
<?php include 'includes/footer.php'; ?>
