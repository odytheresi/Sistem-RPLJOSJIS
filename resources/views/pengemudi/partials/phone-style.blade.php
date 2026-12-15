<style>
:root{--green:#3d9e71;--green-dark:#2f7d59;--green-deep:#2a7352;--green-soft:#e0f1e8;--text:#172033;--muted:#8390a5;--line:#e7ecf3;--bg:#f5f7fb;--cream:#FBF6DC}
*{box-sizing:border-box}
html,body{margin:0;height:100%}
body{font-family:'Segoe UI',Arial,sans-serif;background:var(--bg);color:var(--text);font-size:14px;height:100vh;height:100dvh;overflow:hidden;display:flex;justify-content:center}
a{text-decoration:none;color:inherit}

/* ===== Kerangka: phone (tetap) > screen (kolom) > hero (tetap) + body (scroll) + bottom-nav (tetap) ===== */
.phone{position:relative;width:100%;height:100vh;height:100dvh;background:var(--bg);display:flex;flex-direction:column;overflow:hidden}
.screen{flex:1 1 auto;min-height:0;display:flex;flex-direction:column;overflow:hidden}
.screen > .hero{flex:0 0 auto;position:relative;z-index:5}
.screen > .body{
  flex:1 1 auto;min-height:0;
  overflow-y:auto;overflow-x:hidden;
  -webkit-overflow-scrolling:touch;overscroll-behavior:contain;
  margin-top:0!important;padding-top:18px;padding-bottom:24px;
  scrollbar-width:none;
}
.screen > .body::-webkit-scrollbar{width:0;height:0}
/* Cadangan: halaman yang tidak punya .body, seluruh .screen yang scroll */
.screen:not(:has(> .body)){overflow-y:auto;overflow-x:hidden;display:block;scrollbar-width:none}
.screen:not(:has(> .body))::-webkit-scrollbar{width:0;height:0}
.phone .bottom-nav{position:relative;flex:0 0 auto}

/* ===== Laptop: bingkai iPhone (isi 390x844, bezel hitam tebal) =====
   Ukuran total 410x864. Kalau layar kurang tinggi, script di bawah
   mengecilkan seluruh frame secara proporsional (zoom), bentuknya tetap. */
@media(min-width:600px){
  body{align-items:center;padding:16px;background:radial-gradient(circle at 15% 20%,rgba(160,206,217,.45),transparent 45%),radial-gradient(circle at 85% 80%,rgba(240,223,135,.55),transparent 45%),var(--cream)}
  .phone{
    flex:0 0 auto;
    width:410px;height:864px;
    border:10px solid #0f1b2d;
    border-radius:60px;
    box-shadow:0 0 0 2px #c5cad3,0 0 0 3px #eef0f4,0 40px 80px rgba(19,57,104,.28);
  }
  /* Dynamic island */
  .phone::before{content:"";position:absolute;top:11px;left:50%;width:118px;height:32px;border-radius:20px;background:#0f1b2d;transform:translateX(-50%);z-index:60}
  /* Garis home indicator */
  .phone::after{content:"";position:absolute;bottom:8px;left:50%;width:134px;height:5px;border-radius:3px;background:#0f1b2d;transform:translateX(-50%);z-index:60;pointer-events:none}
  .hero{padding-top:58px!important}
  .phone .bottom-nav{padding-bottom:24px!important}
}

/* Cetak: lepaskan semua batas tinggi supaya tidak terpotong */
@media print{
  html,body,.phone,.screen,.screen > .body{height:auto!important;overflow:visible!important;display:block!important}
  .phone{width:auto!important;border:0!important;border-radius:0!important;box-shadow:none!important;zoom:1!important}
  .phone::before,.phone::after{display:none!important}
}

/* Header hijau */
.hero{background:linear-gradient(160deg,var(--green),var(--green-deep));color:#fff;padding:28px 20px 30px;border-radius:0 0 32px 32px}
.hero-top{display:flex;justify-content:space-between;align-items:center;gap:10px}
.hero small{display:block;font-size:11px;opacity:.9;margin-bottom:5px}
.hero h1,.hero h2{margin:0;font-size:20px;font-weight:800;line-height:1.15}
.hero-center{text-align:center}
.hero-center p{margin:6px 0 0;font-size:12px;opacity:.9}
.avatar{width:72px;height:72px;margin:0 auto 10px;border-radius:50%;background:#fff;color:var(--green-dark);display:grid;place-items:center;font-size:30px;font-weight:800}
.actions{display:flex;gap:8px;flex-shrink:0}
.actions form{margin:0}
.act{position:relative;width:40px;height:40px;border:0;border-radius:12px;background:#fff;color:var(--green-dark);display:grid;place-items:center;cursor:pointer}
.act svg{width:20px;height:20px}
.act.out{color:#dc2626}
.badge-n{position:absolute;top:-6px;right:-6px;min-width:18px;height:18px;padding:0 5px;border-radius:9px;background:#dc2626;color:#fff;font-size:10px;font-weight:700;display:grid;place-items:center}

/* Isi */
.body{padding:0 18px;position:relative}
.card{background:#fff;border:1px solid var(--line);border-radius:20px;padding:16px;box-shadow:0 6px 18px rgba(22,39,72,.06)}
.sec{margin:22px 2px 12px;font-size:16px;font-weight:800}
.sec:first-child{margin-top:4px}
.btn{display:block;width:100%;padding:14px;border:0;border-radius:14px;font-weight:700;font-size:14px;font-family:inherit;text-align:center;cursor:pointer;transition:.2s}
.btn-p{background:var(--green);color:#fff;box-shadow:0 8px 18px rgba(61,158,113,.3)}
.btn-p:hover{background:var(--green-dark)}
.btn-g{background:#eef1f6;color:#475569}
.btn-g:hover{background:#e2e8f0}
.badge{display:inline-block;padding:4px 10px;border-radius:20px;font-size:11px;font-weight:700;background:#f1f5f9;color:#64748b;text-transform:capitalize}
.badge.aktif{background:#dcfce7;color:#166534}
.badge.nonaktif,.badge.ditolak{background:#fee2e2;color:#b91c1c}
.alert{padding:12px 14px;border-radius:14px;font-size:13px;font-weight:600;margin-bottom:14px}
.ok{background:#dcfce7;color:#166534}
.err{background:#fee2e2;color:#b91c1c}
.err ul{margin:0;padding-left:18px}
.row{display:flex;justify-content:space-between;gap:12px;padding:11px 0;border-bottom:1px solid #f0f2f6;font-size:13px}
.row:last-child{border:0}
.row>span:first-child{color:var(--muted)}
.row b{text-align:right;word-break:break-word}

/* Form */
.field{margin-bottom:14px}
.field label{display:block;margin-bottom:6px;font-size:12px;font-weight:700;color:#475569}
.field input{width:100%;height:48px;padding:0 16px;border:1.5px solid var(--line);border-radius:14px;font-size:16px;font-family:inherit;color:var(--text);background:#fff;outline:none}
.field input:focus{border-color:var(--green);box-shadow:0 0 0 4px rgba(61,158,113,.15)}
.info{background:var(--green-soft);color:var(--green-dark);padding:12px;border-radius:12px;font-size:12px;margin-bottom:14px}
.btns{display:flex;gap:10px;margin-top:18px}
.btns .btn{flex:1}
</style>

<script>
// Laptop: kecilkan seluruh frame HP secara proporsional kalau layar kurang tinggi.
// Bentuk frame tetap (410x864), hanya skalanya yang berubah.
(function () {
    var TINGGI = 864 + 32; // tinggi frame + jarak atas-bawah
    function sesuaikan() {
        var hp = document.querySelector('.phone');
        if (!hp) return;
        if (window.innerWidth < 600) { hp.style.zoom = ''; return; }
        hp.style.zoom = Math.min(1, window.innerHeight / TINGGI);
    }
    document.addEventListener('DOMContentLoaded', sesuaikan);
    window.addEventListener('resize', sesuaikan);
})();
</script>