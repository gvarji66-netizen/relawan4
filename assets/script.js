const warna = {Diterima:'ok',Hadir:'ok',Selesai:'ok',Berlangsung:'ok',Menunggu:'wait',Direncanakan:'wait',Izin:'wait',Ditolak:'no',Alpa:'no',Dibatalkan:'no'};
document.querySelectorAll('td').forEach(td => {
  const t = td.textContent.trim();
  if (!td.children.length && warna[t]) {
    const s = document.createElement('span');
    s.className = 'badge b-' + warna[t];
    s.textContent = t;
    td.replaceChildren(s);
  }
});

// Angka dashboard menghitung naik
if (!matchMedia('(prefers-reduced-motion: reduce)').matches) {
  document.querySelectorAll('.stat b').forEach(el => {
    const akhir = Number(el.textContent);
    let mulai;
    const langkah = waktu => {
      mulai ??= waktu;
      const p = Math.min((waktu - mulai) / 900, 1);
      el.textContent = Math.round(akhir * p);
      if (p < 1) requestAnimationFrame(langkah);
    };
    requestAnimationFrame(langkah);
  });
}

// Notifikasi berhasil hilang sendiri
document.querySelectorAll('.flash.ok').forEach(el => setTimeout(() => {
  el.classList.add('hilang');
  setTimeout(() => el.remove(), 500);
}, 3500));
