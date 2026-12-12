<?php require 'includes/db.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        switch ($_POST['aksi'] ?? '') {
            case 'org_tambah':
                $n = trim($_POST['nama'] ?? ''); $em = trim($_POST['email'] ?? '');
                if ($n === '' || ($em !== '' && !filter_var($em, FILTER_VALIDATE_EMAIL))) { flash('Nama wajib & email harus valid.', 'err'); break; }
                $pdo->prepare('INSERT INTO organisasi (nama_organisasi,email,no_telp) VALUES (?,?,?)')->execute([$n, $em ?: null, trim($_POST['telp'] ?? '') ?: null]);
                flash('Organisasi ditambahkan.'); break;
            case 'org_hapus':
                $pdo->prepare('DELETE FROM organisasi WHERE id_organisasi=?')->execute([(int)$_POST['id']]); flash('Organisasi dihapus.'); break;
            case 'lok_tambah':
                $n = trim($_POST['nama'] ?? ''); $kt = trim($_POST['kota'] ?? '');
                if ($n === '' || $kt === '') { flash('Nama lokasi dan kota wajib diisi.', 'err'); break; }
                $pdo->prepare('INSERT INTO lokasi (nama_lokasi,alamat,kota) VALUES (?,?,?)')->execute([$n, trim($_POST['alamat'] ?? '') ?: null, $kt]);
                flash('Lokasi ditambahkan.'); break;
            case 'lok_hapus':
                $pdo->prepare('DELETE FROM lokasi WHERE id_lokasi=?')->execute([(int)$_POST['id']]); flash('Lokasi dihapus.'); break;
        }
    } catch (PDOException $e) {
        flash($e->getCode() === '23000' ? 'Data tidak dapat dihapus/ditambah karena duplikat atau masih dipakai kegiatan.' : 'Operasi gagal.', 'err');
    }
    redirect('master.php');
}
$org = $pdo->query('SELECT * FROM organisasi ORDER BY nama_organisasi')->fetchAll();
$lok = $pdo->query('SELECT * FROM lokasi ORDER BY nama_lokasi')->fetchAll();
include 'includes/header.php'; ?>
<h1>Data Master</h1>
<h2>Organisasi</h2><div class="card">
<form method="post"><input type="hidden" name="aksi" value="org_tambah"><input name="nama" placeholder="Nama organisasi" required> <input name="email" placeholder="Email"> <input name="telp" placeholder="No telp"> <button>Tambah</button></form>
<table><tr><th>Nama</th><th>Email</th><th>Telp</th><th></th></tr>
<?php foreach ($org as $o): ?><tr><td><?= h($o['nama_organisasi']) ?></td><td><?= h($o['email']) ?></td><td><?= h($o['no_telp']) ?></td>
<td><form class="inline" method="post" onsubmit="return confirm('Hapus?')"><input type="hidden" name="aksi" value="org_hapus"><input type="hidden" name="id" value="<?= $o['id_organisasi'] ?>"><button class="del">Hapus</button></form></td></tr><?php endforeach; ?></table></div>
<h2>Lokasi</h2><div class="card">
<form method="post"><input type="hidden" name="aksi" value="lok_tambah"><input name="nama" placeholder="Nama lokasi" required> <input name="alamat" placeholder="Alamat"> <input name="kota" placeholder="Kota" required> <button>Tambah</button></form>
<table><tr><th>Nama</th><th>Alamat</th><th>Kota</th><th></th></tr>
<?php foreach ($lok as $o): ?><tr><td><?= h($o['nama_lokasi']) ?></td><td><?= h($o['alamat']) ?></td><td><?= h($o['kota']) ?></td>
<td><form class="inline" method="post" onsubmit="return confirm('Hapus?')"><input type="hidden" name="aksi" value="lok_hapus"><input type="hidden" name="id" value="<?= $o['id_lokasi'] ?>"><button class="del">Hapus</button></form></td></tr><?php endforeach; ?></table></div>
<?php include 'includes/footer.php'; ?>
