<?php
require_once 'includes/auth.php';
require_once 'config/koneksi.php';
if (!function_exists('e')) {
    function e($s) { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
}
$menu = [
 'index'      => ['Beranda',     '<path d="M3 11l9-8 9 8v10a1 1 0 0 1-1 1h-5v-7H9v7H4a1 1 0 0 1-1-1z"/>'],
 'relawan'    => ['Relawan',     '<circle cx="9" cy="8" r="3.5"/><path d="M2 20c0-3.5 3-6 7-6s7 2.5 7 6"/><path d="M16 4.5a3.5 3.5 0 0 1 0 7M18 14c2.5.6 4 2.6 4 6"/>'],
 'kegiatan'   => ['Kegiatan',    '<rect x="3" y="5" width="18" height="16" rx="2"/><path d="M3 10h18M8 3v4M16 3v4"/>'],
 'daftar'     => ['Pendaftaran', '<path d="M6 3h9l4 4v14H6z"/><path d="M14 3v5h5M9 13h7M9 17h5"/>'],
 'kehadiran'  => ['Kehadiran',   '<circle cx="12" cy="12" r="9"/><path d="M8 12.5l3 3 5-6"/>'],
 'tugas'      => ['Tugas',       '<rect x="5" y="4" width="14" height="17" rx="2"/><path d="M9 4h6v3H9zM9 12h6M9 16h4"/>'],
 'dokumentasi'=> ['Dokumentasi', '<rect x="3" y="5" width="18" height="15" rx="2"/><circle cx="12" cy="12.5" r="3.5"/><path d="M8 5l1.5-2h5L16 5"/>'],
];
$kini  = basename($_SERVER['PHP_SELF'], '.php');
$nama  = $_SESSION['username'] ?? 'Pengguna';
$judul = $menu[$kini][0] ?? 'Relawan';
$bln = ['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
$tanggal = date('j') . ' ' . $bln[(int)date('n') - 1] . ' ' . date('Y');
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($judul) ?> - Relawan Amikom</title>
</head>
<body>
<aside class="samping">
  <div class="merek"><span class="logo"><img src="assets/logo-amikom.png" alt="" onerror="this.style.display='none';this.nextElementSibling.style.display='grid'"><i>A</i></span><div>Relawan<small>Amikom Purwokerto</small></div></div>
  <nav>
    <?php foreach ($menu as $file => [$label, $ikon]): ?>
      <a href="<?= $file ?>.php"<?= $kini === $file ? ' class="aktif"' : '' ?>>
        <svg viewBox="0 0 24 24"><?= $ikon ?></svg><?= $label ?>
      </a>
    <?php endforeach; ?>
  </nav>
  <a class="keluar" href="logout.php"><svg viewBox="0 0 24 24"><path d="M10 4H5a1 1 0 0 0-1 1v14a1 1 0 0 0 1 1h5M16 8l4 4-4 4M20 12H9"/></svg>Keluar</a>
</aside>
<div class="isi">
  <div class="atas">
    <div class="halaman"><?= e($judul) ?></div>
    <div class="akun"><div><strong><?= e($nama) ?></strong><small><?= e(ucfirst($_SESSION['role'] ?? 'pengguna')) ?></small></div><span class="avatar"><?= e(strtoupper(substr($nama, 0, 1))) ?></span></div>
  </div>
  <main>
<?php if ($kini === 'index'): ?>
<section class="banner">
  <small><?= e($tanggal) ?></small>
  <h1>Halo, <?= e($nama) ?></h1>
  <p>Kelola relawan dan kegiatan sosial mahasiswa Amikom Purwokerto.</p>
  <div class="aksi">
    <a href="kegiatan_tambah.php">Tambah kegiatan</a>
    <a href="daftar.php" class="lain">Daftarkan relawan</a>
  </div>
</section>
<?php endif; ?>
