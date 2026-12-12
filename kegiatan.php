<?php
include 'includes/header.php';
$rows = $pdo->query("SELECT k.id_kegiatan, k.judul, o.nama_organisasi, l.nama_lokasi,
        k.tanggal_mulai, k.kuota, k.status, COUNT(p.id_pendaftaran) AS diterima
    FROM kegiatan k
    JOIN organisasi o ON o.id_organisasi = k.id_organisasi
    JOIN lokasi l     ON l.id_lokasi     = k.id_lokasi
    LEFT JOIN pendaftaran_relawan p ON p.id_kegiatan = k.id_kegiatan AND p.status = 'diterima'
    GROUP BY k.id_kegiatan, k.judul, o.nama_organisasi, l.nama_lokasi, k.tanggal_mulai, k.kuota, k.status
    ORDER BY k.tanggal_mulai")->fetchAll();
?>
<h2>Daftar Kegiatan</h2>
<p><a class="btn" href="kegiatan_tambah.php">+ Tambah kegiatan</a></p>
<div class="card">
  <table>
    <tr><th>Judul</th><th>Organisasi</th><th>Lokasi</th><th>Tanggal</th><th>Terisi / Kuota</th><th>Status</th></tr>
    <?php foreach ($rows as $r): ?>
    <tr>
      <td><?= e($r['judul']) ?></td><td><?= e($r['nama_organisasi']) ?></td>
      <td><?= e($r['nama_lokasi']) ?></td><td><?= e($r['tanggal_mulai']) ?></td>
      <td><?= e($r['diterima']) ?> / <?= e($r['kuota']) ?></td><td><?= e($r['status']) ?></td>
    </tr>
    <?php endforeach; ?>
  </table>
</div>
<?php include 'includes/footer.php'; ?>
