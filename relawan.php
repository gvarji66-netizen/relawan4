<?php
require_once 'includes/auth.php';
require_once 'config/koneksi.php';
$pesan = $_GET['ok'] ?? '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $aksi = $_POST['aksi'] ?? '';
    try {
        if ($aksi === 'hapus') {
            $st = $pdo->prepare("DELETE FROM relawan WHERE id_relawan = ?");
            $st->execute([(int)$_POST['id']]);
            header('Location: relawan.php?ok=Relawan+dihapus'); exit;
        }

        // validasi input untuk tambah / ubah
        $nim   = trim($_POST['nim'] ?? '');
        $nama  = trim($_POST['nama'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $hp    = trim($_POST['no_hp'] ?? '');
        $prodi = trim($_POST['prodi'] ?? '');
        $status = ($_POST['status'] ?? 'aktif') === 'nonaktif' ? 'nonaktif' : 'aktif';

        if ($nim === '' || $nama === '' || $email === '') {
            $error = 'NIM, nama, dan email wajib diisi.';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error = 'Format email tidak valid.';
        } elseif ($hp !== '' && !preg_match('/^[0-9]{8,15}$/', $hp)) {
            $error = 'No. HP harus angka 8-15 digit.';
        } elseif ($aksi === 'tambah') {
            $st = $pdo->prepare("INSERT INTO relawan (nim,nama,email,no_hp,prodi,angkatan,status) VALUES (?,?,?,?,?,?,?)");
            $st->execute([$nim,$nama,$email,$hp,$prodi,(int)date('Y'),$status]);
            header('Location: relawan.php?ok=Relawan+ditambahkan'); exit;
        } elseif ($aksi === 'ubah') {
            $st = $pdo->prepare("UPDATE relawan SET nim=?,nama=?,email=?,no_hp=?,prodi=?,status=? WHERE id_relawan=?");
            $st->execute([$nim,$nama,$email,$hp,$prodi,$status,(int)$_POST['id']]);
            header('Location: relawan.php?ok=Relawan+diperbarui'); exit;
        }
    } catch (PDOException $e) {
        $error = ($e->getCode() == 23000) ? 'NIM atau email sudah terdaftar.' : 'Terjadi kesalahan database.';
    }
}

$edit = null;
if (isset($_GET['edit'])) {
    $st = $pdo->prepare("SELECT * FROM relawan WHERE id_relawan = ?");
    $st->execute([(int)$_GET['edit']]);
    $edit = $st->fetch();
}
$daftar = $pdo->query("SELECT * FROM relawan ORDER BY nama")->fetchAll();

include 'includes/header.php';
?>
<h2>Data Relawan</h2>
<?php if ($pesan): ?><div class="ok"><?= e($pesan) ?></div><?php endif; ?>
<?php if ($error): ?><div class="err"><?= e($error) ?></div><?php endif; ?>

<div class="card">
  <h3><?= $edit ? 'Ubah relawan' : 'Tambah relawan' ?></h3>
  <form method="post">
    <input type="hidden" name="aksi" value="<?= $edit ? 'ubah' : 'tambah' ?>">
    <?php if ($edit): ?><input type="hidden" name="id" value="<?= e($edit['id_relawan']) ?>"><?php endif; ?>
    <div class="grid">
      <div>NIM<input name="nim" value="<?= e($edit['nim'] ?? '') ?>" required></div>
      <div>Nama<input name="nama" value="<?= e($edit['nama'] ?? '') ?>" required></div>
      <div>Email<input type="email" name="email" value="<?= e($edit['email'] ?? '') ?>" required></div>
      <div>No. HP<input name="no_hp" value="<?= e($edit['no_hp'] ?? '') ?>"></div>
      <div>Prodi<input name="prodi" value="<?= e($edit['prodi'] ?? 'Informatika') ?>"></div>
      <div>Status
        <select name="status">
          <option value="aktif" <?= ($edit['status'] ?? '')==='aktif' ? 'selected':'' ?>>aktif</option>
          <option value="nonaktif" <?= ($edit['status'] ?? '')==='nonaktif' ? 'selected':'' ?>>nonaktif</option>
        </select>
      </div>
    </div>
    <button type="submit"><?= $edit ? 'Simpan perubahan' : 'Tambah' ?></button>
    <?php if ($edit): ?><a class="btn" href="relawan.php">Batal</a><?php endif; ?>
  </form>
</div>

<div class="card">
  <table>
    <tr><th>NIM</th><th>Nama</th><th>Email</th><th>Prodi</th><th>Status</th><th>Aksi</th></tr>
    <?php foreach ($daftar as $r): ?>
    <tr>
      <td><?= e($r['nim']) ?></td><td><?= e($r['nama']) ?></td><td><?= e($r['email']) ?></td>
      <td><?= e($r['prodi']) ?></td><td><?= e($r['status']) ?></td>
      <td>
        <a class="btn" href="relawan.php?edit=<?= (int)$r['id_relawan'] ?>">Ubah</a>
        <form method="post" class="inline" onsubmit="return confirm('Hapus relawan ini?')">
          <input type="hidden" name="aksi" value="hapus">
          <input type="hidden" name="id" value="<?= (int)$r['id_relawan'] ?>">
          <button class="danger" type="submit">Hapus</button>
        </form>
      </td>
    </tr>
    <?php endforeach; ?>
  </table>
</div>
<?php include 'includes/footer.php'; ?>
