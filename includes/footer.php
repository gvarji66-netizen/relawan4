  </main>
</div>
<style>
@import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap');
:root{--u:#5b2a91;--u2:#3f1c6b;--soft:#f4effb;--line:#ece6f4;--ink:#231a33;--mut:#7a6f8c}
*{box-sizing:border-box}
body{margin:0;font:14px/1.6 'Plus Jakarta Sans','Segoe UI',system-ui,sans-serif;background:#f6f3fa;color:var(--ink)}
.samping{position:fixed;inset:0 auto 0 0;width:250px;background:#fff;border-right:1px solid var(--line);padding:22px 16px;display:flex;flex-direction:column;overflow-y:auto}
.merek{display:flex;align-items:center;gap:12px;padding:0 8px 24px;font-weight:700;font-size:17px;color:var(--u2);line-height:1.2}
.merek small{display:block;font-weight:400;font-size:12px;color:var(--mut)}
.logo{position:relative;width:58px;height:44px;flex:none;display:grid;place-items:center}
.logo img{width:100%;height:100%;object-fit:contain}
.logo i{display:none;width:44px;height:44px;border-radius:12px;background:var(--soft);font:800 20px 'Plus Jakarta Sans',sans-serif;color:var(--u);place-items:center}
.samping nav{display:flex;flex-direction:column;gap:4px;flex:1}
.samping a{display:flex;align-items:center;gap:12px;color:#4d4260;text-decoration:none;padding:11px 14px;border-radius:12px;font-weight:500;transition:background .2s,color .2s}
.samping a svg{width:20px;height:20px;fill:none;stroke:currentColor;stroke-width:1.8;stroke-linecap:round;stroke-linejoin:round}
.samping a:hover{background:var(--soft);color:var(--u)}
.samping a.aktif{background:var(--u);color:#fff;box-shadow:0 8px 18px #5b2a9140}
.samping .keluar{color:#b3261e;margin-top:10px}
.samping .keluar:hover{background:#fdeceb;color:#b3261e}
.isi{margin-left:250px;min-height:100vh}
.atas{display:flex;justify-content:space-between;align-items:center;padding:18px 36px}
.halaman{font-size:15px;font-weight:600;color:var(--mut)}
.akun{display:flex;align-items:center;gap:12px;text-align:right}
.akun strong{display:block;font-size:14px;line-height:1.2}
.akun small{color:var(--mut);font-size:12px}
.avatar{width:42px;height:42px;border-radius:50%;display:grid;place-items:center;background:var(--u);color:#fff;font-weight:700}
main{padding:4px 36px 44px;max-width:1250px;animation:masuk .45s ease}
h2{font-size:26px;margin:0 0 20px;letter-spacing:-.01em}
h3{font-size:16px;margin:0 0 14px}
.card{background:#fff;border-radius:20px;padding:22px;margin-bottom:20px;overflow-x:auto;box-shadow:0 4px 20px #5b2a910f}
.grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:16px;margin-bottom:20px}
.grid>.card{margin:0;position:relative;padding:20px 16px 20px 80px;font-size:28px;font-weight:700;line-height:1.2;color:var(--u2);transition:transform .2s,box-shadow .2s}
.grid>.card:hover{transform:translateY(-4px);box-shadow:0 14px 28px #5b2a9122}
.grid>.card b{display:block;font-size:13px;font-weight:500;color:var(--mut);margin-bottom:4px}
.grid>.card br{display:none}
.grid>.card::before{content:'';position:absolute;left:20px;top:50%;width:48px;height:48px;margin-top:-24px;border-radius:14px;background:var(--soft) center/24px no-repeat}
.grid>.card:nth-child(1)::before{background-image:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%235b2a91' stroke-width='1.8' stroke-linecap='round'%3E%3Ccircle cx='9' cy='8' r='3.5'/%3E%3Cpath d='M2 20c0-3.5 3-6 7-6s7 2.5 7 6M16 4.5a3.5 3.5 0 0 1 0 7M18 14c2.5.6 4 2.6 4 6'/%3E%3C/svg%3E")}
.grid>.card:nth-child(2)::before{background-image:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%235b2a91' stroke-width='1.8' stroke-linecap='round'%3E%3Crect x='3' y='5' width='18' height='16' rx='2'/%3E%3Cpath d='M3 10h18M8 3v4M16 3v4'/%3E%3C/svg%3E")}
.grid>.card:nth-child(3)::before{background-image:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%235b2a91' stroke-width='1.8' stroke-linecap='round'%3E%3Ccircle cx='12' cy='12' r='9'/%3E%3Cpath d='M8 12.5l3 3 5-6'/%3E%3C/svg%3E")}
.grid>.card:nth-child(4)::before{background-image:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%235b2a91' stroke-width='1.8' stroke-linecap='round'%3E%3Cpath d='M12 20s-8-5-8-11a4.5 4.5 0 0 1 8-2.5A4.5 4.5 0 0 1 20 9c0 6-8 11-8 11z'/%3E%3C/svg%3E")}
table{width:100%;border-collapse:separate;border-spacing:0}
th{background:var(--soft);color:var(--u2);font-weight:600;font-size:13px;text-align:left;padding:12px 14px}
th:first-child{border-radius:12px 0 0 12px}th:last-child{border-radius:0 12px 12px 0}
td{padding:13px 14px;border-bottom:1px solid var(--line)}
tr:last-child td{border-bottom:0}
tr:hover td{background:#fbf9fe}
input,select{font:inherit;padding:11px 13px;border:1.5px solid #e1d9ec;border-radius:12px;background:#fff;transition:border-color .2s,box-shadow .2s}
input:focus,select:focus{outline:0;border-color:var(--u);box-shadow:0 0 0 4px #5b2a9120}
.card form:not(.inline) input,.card form:not(.inline) select{display:block;width:100%;margin:5px 0 16px}
button,.btn{display:inline-block;font:600 14px 'Plus Jakarta Sans','Segoe UI',sans-serif;background:var(--u);color:#fff;border:0;padding:10px 20px;border-radius:12px;cursor:pointer;text-decoration:none;transition:transform .15s,background .2s,box-shadow .2s}
button:hover,.btn:hover{background:var(--u2);transform:translateY(-2px);box-shadow:0 8px 16px #5b2a9133}
button.danger{background:#fdeceb;color:#b3261e}
button.danger:hover{background:#f9d6d3;box-shadow:none}
.inline{display:inline}
.badge{display:inline-block;padding:3px 12px;border-radius:20px;font-size:12px;font-weight:600}
.b-ok{background:#e0f4e8;color:#17653a}.b-wait{background:#fff0d1;color:#8a5a00}.b-no{background:#fbe4e2;color:#a3261e}
.ok,.err{padding:13px 18px;border-radius:14px;margin-bottom:18px;font-weight:500;animation:masuk .4s ease}
.ok{background:#e0f4e8;color:#17653a}.err{background:#fbe4e2;color:#a3261e}
@keyframes masuk{from{opacity:0;transform:translateY(12px)}}
@media(prefers-reduced-motion:reduce){*{animation:none!important;transition:none!important}}
@media(max-width:850px){
.samping{position:static;width:auto;flex-direction:row;align-items:center;padding:10px;gap:6px;overflow-x:auto;border:0;border-bottom:1px solid var(--line)}
.merek{padding:0 10px 0 4px}.merek small{display:none}
.samping nav{flex-direction:row;flex:none}
.samping a{white-space:nowrap;padding:9px 12px}
.samping .keluar{margin:0}
.isi{margin:0}.atas{padding:14px 18px}main{padding:4px 16px 30px}}
/* banner & aksen */
.banner{position:relative;overflow:hidden;color:#fff;border-radius:24px;padding:30px 34px;margin:0 0 24px;background:linear-gradient(120deg,#5b2a91,#3f1c6b)}
.banner::after{content:'';position:absolute;right:-50px;top:-60px;width:280px;height:280px;border-radius:50%;border:40px solid #ffffff12}
.banner::before{content:'';position:absolute;right:110px;bottom:-70px;width:150px;height:150px;border-radius:50%;background:#f5a62330}
.banner>*{position:relative}
.banner small{color:#d9c9ee;font-size:13px}
.banner h1{margin:4px 0 6px;font-size:28px;letter-spacing:-.01em}
.banner p{margin:0 0 18px;color:#e6dbf4;max-width:520px}
.aksi a{display:inline-block;background:#f5a623;color:#3a2200;font-weight:700;text-decoration:none;padding:10px 20px;border-radius:12px;margin-right:10px;transition:transform .15s}
.aksi a.lain{background:#ffffff22;color:#fff}
.aksi a:hover{transform:translateY(-2px)}
.banner+h2{display:none}
main h2{position:relative;padding-bottom:12px}
main h2::after{content:'';position:absolute;left:0;bottom:0;width:44px;height:4px;border-radius:4px;background:#f5a623}
.grid>.card:nth-child(2)::before{background-color:#fff1d6}
.grid>.card:nth-child(3)::before{background-color:#dff3e8}
.grid>.card:nth-child(4)::before{background-color:#e1ecfb}
.card form:not(.inline){max-width:640px}
.card>h3{padding-bottom:12px;border-bottom:1px solid var(--line)}
@media(max-width:850px){.banner{padding:24px}.atas{padding:14px 18px}}
</style>
<script>
const warna={diterima:'ok',hadir:'ok',selesai:'ok',aktif:'ok',berjalan:'ok',menunggu:'wait',rencana:'wait',izin:'wait',proses:'wait',belum:'wait',ditolak:'no',alpa:'no',batal:'no',nonaktif:'no'};
document.querySelectorAll('td').forEach(td=>{
  const t=td.textContent.trim().toLowerCase();
  if(!td.children.length && warna[t]){
    const s=document.createElement('span');
    s.className='badge b-'+warna[t];
    s.textContent=td.textContent.trim();
    td.replaceChildren(s);
  }
});
document.querySelectorAll('.ok').forEach(p=>setTimeout(()=>{p.style.transition='opacity .5s';p.style.opacity=0;setTimeout(()=>p.remove(),500)},3500));
</script>
</body>
</html>
