<?php
session_start();
require_once 'config/koneksi.php';
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $u = trim($_POST['username'] ?? '');
    $p = $_POST['password'] ?? '';
    $st = $pdo->prepare('SELECT id_pengguna, username, password_hash, role FROM pengguna WHERE username = ?');
    $st->execute([$u]);
    $row = $st->fetch();
    if ($row && password_verify($p, $row['password_hash'])) {
        session_regenerate_id(true);
        $_SESSION['id_pengguna'] = $row['id_pengguna'];
        $_SESSION['username']    = $row['username'];
        $_SESSION['role']        = $row['role'];
        header('Location: index.php');
        exit;
    }
    $error = 'Username atau password salah.';
}
?>
<!DOCTYPE html>
<html lang="id"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Masuk - Relawan Amikom Purwokerto</title>
<style>
@import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap');
*{box-sizing:border-box}
body{margin:0;min-height:100vh;display:grid;place-items:center;padding:24px;font-family:'Plus Jakarta Sans','Segoe UI',system-ui,sans-serif;color:#231a33;background:radial-gradient(circle at 12% 18%,#e6dbf6,transparent 42%),radial-gradient(circle at 88% 85%,#f8e6c4,transparent 38%),#f3eef9}
.wadah{display:grid;grid-template-columns:1.1fr 1fr;width:100%;max-width:960px;min-height:580px;background:#fff;border-radius:30px;overflow:hidden;box-shadow:0 30px 80px #3f1c6b2e;animation:masuk .6s ease}
/* sisi kiri */
.kiri{position:relative;overflow:hidden;padding:40px;color:#fff;display:flex;flex-direction:column;background:linear-gradient(155deg,#6a35a8 0%,#4a2183 55%,#34165c 100%)}
.kiri::before{content:'';position:absolute;inset:0;opacity:.5;background:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='260' height='260' fill='none' stroke='%23ffffff' stroke-opacity='.10' stroke-width='1.5'%3E%3Cpath d='M0 60h70l20 20h60M0 130h40l30-30h90l25 25M60 260v-50l25-25h70M260 40h-60l-25 25v45M200 260v-40l30-30h30'/%3E%3Ccircle cx='70' cy='60' r='4'/%3E%3Ccircle cx='160' cy='80' r='4'/%3E%3Ccircle cx='160' cy='185' r='4'/%3E%3Ccircle cx='175' cy='110' r='4'/%3E%3C/svg%3E")}
.kiri::after{content:'';position:absolute;right:-90px;bottom:-90px;width:260px;height:260px;border-radius:50%;background:#f5a62333}
.kiri>*{position:relative;z-index:1}
.lencana{align-self:stretch;display:flex;align-items:center;margin:-40px -40px 0;padding:22px 40px;background:linear-gradient(90deg,#fdfbff,#f1e9fb);border-bottom:4px solid #f5a623}
.lencana{gap:14px}
.lencana img{display:block;height:54px;width:auto}
.lencana b{color:#5b2a91;font-size:14px;line-height:1.25;font-weight:800;letter-spacing:.6px;padding-left:14px;border-left:2px solid #d9c9ee}
.tengah{margin:auto 0;padding:28px 0 12px}
.tengah h1{margin:0 0 12px;font-size:31px;line-height:1.22;letter-spacing:-.01em}
.tengah h1 em{font-style:normal;color:#ffbf47}
.tengah p{margin:0 0 24px;color:#e6dbf4;line-height:1.65;max-width:360px}
.fitur{list-style:none;margin:0;padding:0;display:grid;gap:12px}
.fitur li{display:flex;align-items:center;gap:12px;font-weight:500;color:#f4ecfc}
.fitur span{width:34px;height:34px;border-radius:10px;flex:none;display:grid;place-items:center;background:#ffffff1f}
.fitur svg{width:18px;height:18px;fill:none;stroke:#ffbf47;stroke-width:1.9;stroke-linecap:round;stroke-linejoin:round}
.kaki{font-size:12px;color:#cdbbe6}
/* sisi kanan */
.kanan{padding:52px 48px;display:flex;flex-direction:column;justify-content:center}
.kanan h2{margin:0 0 6px;font-size:28px;letter-spacing:-.01em}
.sub{margin:0 0 28px;color:#7a6f8c}
label{display:block;font-size:13px;font-weight:600;margin-bottom:18px;color:#33264a}
.isi{position:relative;margin-top:7px}
.isi>svg{position:absolute;left:15px;top:50%;transform:translateY(-50%);width:18px;height:18px;stroke:#8a7da0;fill:none;stroke-width:2;stroke-linecap:round;stroke-linejoin:round;pointer-events:none}
.isi input{width:100%;padding:14px 46px 14px 44px;font:inherit;font-weight:400;color:#231a33;border:1.5px solid #e4dcef;border-radius:14px;background:#faf8fd;transition:border-color .2s,box-shadow .2s,background .2s}
.isi input:focus{outline:0;border-color:#5b2a91;background:#fff;box-shadow:0 0 0 4px #5b2a9120}
.mata{position:absolute;right:6px;top:50%;transform:translateY(-50%);width:38px;height:38px;border:0;border-radius:10px;background:transparent;cursor:pointer;display:grid;place-items:center;padding:0}
.mata:hover{background:#f0eaf8}
.mata svg{width:19px;height:19px;stroke:#8a7da0;fill:none;stroke-width:2;stroke-linecap:round;stroke-linejoin:round}
.caps{display:none;margin:-8px 0 14px;font-size:12px;color:#9a5b00}
.err{background:#fbe4e2;color:#a3261e;padding:12px 15px;border-radius:12px;margin-bottom:20px;font-size:13px;font-weight:500;animation:goyang .4s}
.masuk{width:100%;margin-top:6px;padding:15px;font:700 15px 'Plus Jakarta Sans','Segoe UI',sans-serif;color:#fff;background:#5b2a91;border:0;border-radius:14px;cursor:pointer;display:flex;justify-content:center;align-items:center;gap:10px;transition:transform .15s,background .2s,box-shadow .2s}
.masuk:hover{background:#3f1c6b;transform:translateY(-2px);box-shadow:0 14px 26px #5b2a9142}
.masuk svg{width:18px;height:18px;stroke:#fff;fill:none;stroke-width:2.2;stroke-linecap:round;stroke-linejoin:round}
.masuk.proses{pointer-events:none;opacity:.85}
.masuk.proses svg{display:none}
.masuk.proses::before{content:'';width:16px;height:16px;border-radius:50%;border:2.5px solid #ffffff55;border-top-color:#fff;animation:putar .7s linear infinite}
.bantu{margin-top:22px;text-align:center;font-size:12.5px;color:#8a7da0}
@keyframes masuk{from{opacity:0;transform:translateY(26px)}}
@keyframes goyang{25%{transform:translateX(-7px)}75%{transform:translateX(7px)}}
@keyframes putar{to{transform:rotate(360deg)}}
@media(prefers-reduced-motion:reduce){*{animation:none!important;transition:none!important}}
@media(max-width:780px){
.wadah{grid-template-columns:1fr;max-width:440px;min-height:0}
.kiri{padding:26px}.lencana{margin:-26px -26px 0;padding:18px 26px}.tengah{padding:20px 0 0}.tengah h1{font-size:24px}.tengah p{margin-bottom:0}.fitur,.kaki{display:none}
.kanan{padding:32px 26px}}
</style></head>
<body>
<div class="wadah">
  <div class="kiri">
    <div class="lencana">
      <img src="assets/logo-amikom.png" alt="" onerror="this.style.display='none'">
      <b>UNIVERSITAS<br>AMIKOM PURWOKERTO</b>
    </div>
    <div class="tengah">
      <h1>Bersama membangun <em>kebermanfaatan</em></h1>
      <p>Sistem manajemen relawan dan kegiatan sosial mahasiswa dalam satu tempat.</p>
      <ul class="fitur">
        <li><span><svg viewBox="0 0 24 24"><circle cx="9" cy="8" r="3.5"/><path d="M2 20c0-3.5 3-6 7-6s7 2.5 7 6M16 4.5a3.5 3.5 0 0 1 0 7M18 14c2.5.6 4 2.6 4 6"/></svg></span>Data relawan terpusat</li>
        <li><span><svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path d="M8 12.5l3 3 5-6"/></svg></span>Pendaftaran dan kehadiran tercatat</li>
        <li><span><svg viewBox="0 0 24 24"><rect x="3" y="5" width="18" height="15" rx="2"/><circle cx="12" cy="12.5" r="3.5"/><path d="M8 5l1.5-2h5L16 5"/></svg></span>Dokumentasi dan laporan kegiatan</li>
      </ul>
    </div>
    <div class="kaki">&copy; <?= date('Y') ?> Universitas Amikom Purwokerto</div>
  </div>
  <div class="kanan">
    <h2>Selamat datang</h2>
    <p class="sub">Masuk untuk mengelola kegiatan relawan.</p>
    <?php if ($error): ?><div class="err"><?= e($error) ?></div><?php endif; ?>
    <form method="post" id="formMasuk">
      <label>Username
        <div class="isi"><svg viewBox="0 0 24 24"><circle cx="12" cy="8" r="4"/><path d="M4 21c0-4 4-6 8-6s8 2 8 6"/></svg>
        <input type="text" name="username" placeholder="Masukkan username" required autofocus autocomplete="username"></div></label>
      <label>Kata Sandi
        <div class="isi"><svg viewBox="0 0 24 24"><rect x="4" y="11" width="16" height="10" rx="2"/><path d="M8 11V7a4 4 0 0 1 8 0v4"/></svg>
        <input type="password" name="password" id="sandi" placeholder="Masukkan kata sandi" required autocomplete="current-password">
        <button type="button" class="mata" id="mata" aria-label="Tampilkan kata sandi"><svg viewBox="0 0 24 24"><path d="M2 12s4-7 10-7 10 7 10 7-4 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/></svg></button></div></label>
      <div class="caps" id="caps">Caps Lock sedang aktif</div>
      <button type="submit" class="masuk" id="tombol">Masuk <svg viewBox="0 0 24 24"><path d="M5 12h14M13 6l6 6-6 6"/></svg></button>
    </form>
    <div class="bantu">Belum punya akun? Hubungi admin.</div>
  </div>
</div>
<script>
const sandi = document.getElementById('sandi');
document.getElementById('mata').onclick = () => { sandi.type = sandi.type === 'password' ? 'text' : 'password'; };
sandi.addEventListener('keyup', e => { document.getElementById('caps').style.display = e.getModifierState('CapsLock') ? 'block' : 'none'; });
document.getElementById('formMasuk').addEventListener('submit', () => document.getElementById('tombol').classList.add('proses'));
</script>
</body></html>
