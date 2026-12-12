<?php
require_once 'includes/auth.php';
require_once 'config/koneksi.php';
$pesan = ''; $error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $idk     = (int)($_POST['id_kegiatan'] ?? 0);
    $jenis   = $_POST['jenis'] ?? '';
    $judul   = trim($_POST['judul'] ?? '');
    $manfaat = (int)($_POST['jumlah_penerima_manfaat'] ?? 0);
    $catatan = trim($_POST['catatan'] ?? '');
    $path    = null;

    if ($idk <= 0 || $judul === '' || !in_array($jenis, ['foto', 'video', 'laporan'], true)) {
        $error = 'Kegiatan, jenis, dan judul wajib diisi.';
    } elseif ($manfaat < 0) {
        $error = 'Jumlah penerima manfaat tidak boleh negatif.';
    } else {
        if (!empty($_FILES['berkas']['name'])) {
            $f = $_FILES['berkas'];
            $boleh = ['jpg' => 'image/jpeg', 'png' => 'image/png', 'pdf' => 'application/pdf'];
            $ext  = strtolower(pathinfo($f['name'], PATHINFO_EXTENSION));
            $mime = $f['error'] === UPLOAD_ERR_OK ? (new finfo(FILEINFO_MIME_TYPE))->file($f['tmp_name']) : '';
            if ($f['error'] !== UPLOAD_ERR_OK) {
                $error = 'Upload gagal.';
            } elseif ($f['size'] > 2 * 1024 * 1024) {
                $error = 'Ukuran file maksimal 2 MB.';
            } elseif (!isset($boleh[$ext]) || $boleh[$ext] !== $mime) {
                $error = 'Hanya file JPG, PNG, atau PDF.';
            } else {
                $nama = uniqid('dok_', true) . '.' . $ext;
                if (move_uploaded_file($f['tmp_name'], __DIR__ . '/uploads/' . $nama)) {
                    $path = 'uploads/' . $nama;
                } else {
                    $error = 'File tidak dapat disimpan.';
                }
            }
        }
        if ($error === '') {
            try {
                $st = $pdo->prepare('INSERT INTO dokumentasi (id_kegiatan,jenis,judul,file_path,jumlah_penerima_manfaat,catatan) VALUES (?,?,?,?,?,?)');
                $st->execute([$idk, $jenis, $judul, $path, $manfaat, $catatan]);
                $pesan = 'Dokumentasi tersimpan.';
            } catch (PDOException $e) {
                $error = 'Gagal menyimpan dokumentasi.';
            }
        }
    }
}
$keg  = $pdo->query('SELECT id_kegiatan, judul FROM kegiatan ORDER BY judul')->fetchAll();
$docs = $pdo->query('SELECT d.*, k.judul AS kegiatan FROM dokumentasi d JOIN kegiatan k ON k.id_kegiatan=d.id_kegiatan ORDER BY d.id_dokumentasi DESC')->fetchAll();
include 'includes/header.php';
?>
<h2>Dokumentasi Kegiatan</h2>
<?php if ($pesan): ?><div class='ok'><?= e($pesan) ?></div><?php endif; ?>
<?php if ($error): ?><div class='err'><?= e($error) ?></div><?php endif; ?>
<div class='card'>
<form method='post' enctype='multipart/form-data'>
  Kegiatan
  <select name='id_kegiatan' required>
    <option value=''>-- pilih --</option>
    <?php foreach ($keg as $k): ?><option value='<?= (int)$k['id_kegiatan'] ?>'><?= e($k['judul']) ?></option><?php endforeach; ?>
  </select>
  Jenis
  <select name='jenis'><option>foto</option><option>video</option><option>laporan</option></select>
  Judul<input name='judul' required>
  Jumlah penerima manfaat<input type='number' name='jumlah_penerima_manfaat' min='0' value='0'>
  Catatan<input name='catatan'>
  File (JPG/PNG/PDF, maks 2 MB; untuk video isi tautan di catatan)<input type='file' name='berkas'>
  <button type='submit'>Simpan</button>
</form>
</div>
<div class='card'>
<table><tr><th>Kegiatan</th><th>Jenis</th><th>Judul</th><th>Manfaat</th><th>File</th></tr>
<?php foreach ($docs as $d): ?>
<tr><td><?= e($d['kegiatan']) ?></td><td><?= e($d['jenis']) ?></td><td><?= e($d['judul']) ?></td><td><?= e($d['jumlah_penerima_manfaat']) ?></td>
<td><?php if ($d['file_path']): ?><a href='<?= e($d['file_path']) ?>' target='_blank'>Buka</a><?php endif; ?></td></tr>
<?php endforeach; ?></table>
</div>
<?php include 'includes/footer.php'; ?>
