<?php
function opsi_diterima(PDO $pdo) {
    return $pdo->query("SELECT p.id_pendaftaran, CONCAT(r.nama,' - ',k.nama_kegiatan) AS label
      FROM pendaftaran_relawan p JOIN relawan r ON r.id_relawan=p.id_relawan JOIN kegiatan k ON k.id_kegiatan=p.id_kegiatan
      WHERE p.status='Diterima' ORDER BY k.nama_kegiatan, r.nama")->fetchAll();
}
