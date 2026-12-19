<?php
/* Plugin Name: MelekPidana Animasi dan Tipografi */

add_action( 'wp_head', function () {
?>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,600;9..144,700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap">
<style id="mp-tipografi">
:root{--font-display:'Fraunces',Georgia,serif!important;--font-serif:'Fraunces',Georgia,serif!important;--font-sans:'Plus Jakarta Sans',system-ui,sans-serif!important}
body,button,input,select,textarea{font-family:var(--font-sans)!important}
body{-webkit-font-smoothing:antialiased;text-rendering:optimizeLegibility}
h1,h2,h3,h4,.page-title,.section-title,.post-row-title,.mp-cat-card-title{font-family:var(--font-display)!important;letter-spacing:-.015em;line-height:1.2;text-wrap:balance}
h1,.page-title{font-size:clamp(2rem,4.5vw,3.25rem);font-weight:700}
p,li{line-height:1.75;text-wrap:pretty}
.page-desc{font-size:1.08rem;max-width:66ch}
.mp-cat-explain{font-size:.95rem;line-height:1.75}
.mp-cat-badge{letter-spacing:.06em;text-transform:uppercase;font-size:.7rem}
/* Ganti topik: TANPA animasi */
#mp-t-grid,#mp-t-grid *,#mp-t-posts,#mp-t-posts *,.mp-cat-pill,#mp-t-title,#mp-t-desc,#mp-t-heading{animation:none!important;transition:none!important}
/* Timbangan glowing saat pindah halaman */
#mp-overlay{position:fixed;inset:0;z-index:999999;display:flex;flex-direction:column;align-items:center;justify-content:center;background:radial-gradient(circle,#16294d 0%,#070d1a 70%);opacity:0;visibility:hidden;transition:opacity .25s ease,visibility .25s}
#mp-overlay.on{opacity:1;visibility:visible}
#mp-overlay .orb{position:relative;width:210px;height:210px;display:flex;align-items:center;justify-content:center}
#mp-overlay .orb:before{content:"";position:absolute;inset:0;border-radius:50%;background:conic-gradient(transparent,#ffd557,transparent 45%,#ffe9a3,transparent 85%);-webkit-mask:radial-gradient(transparent 66%,#000 68%);mask:radial-gradient(transparent 66%,#000 68%);animation:mp-putar 1s linear infinite}
#mp-overlay span{font-size:6rem;line-height:1;color:#ffd557;animation:mp-timbang .7s ease-in-out infinite alternate}
#mp-overlay small{margin-top:1.2rem;color:#ffe9a3;letter-spacing:.45em;text-transform:uppercase;text-shadow:0 0 14px #ffd557}
@keyframes mp-putar{to{transform:rotate(360deg)}}
@keyframes mp-timbang{from{transform:rotate(-16deg);text-shadow:0 0 10px #ffd557}to{transform:rotate(16deg);text-shadow:0 0 22px #ffd557,0 0 55px #ffb800}}
/* Sentuhan eksklusif */
#mp-sorot{position:fixed;left:0;top:0;width:420px;height:420px;margin:-210px 0 0 -210px;border-radius:50%;pointer-events:none;z-index:9990;background:radial-gradient(circle,rgba(255,213,87,.13),transparent 65%);opacity:0;transition:opacity .3s}
#mp-garis{position:fixed;left:0;top:0;height:3px;width:100%;transform-origin:left;transform:scaleX(0);z-index:999998;background:linear-gradient(90deg,#b8860b,#ffe9a3,#ffd557);box-shadow:0 0 12px #ffd557;pointer-events:none}
.post-row:hover,.mp-cat-card:hover,.quote:hover,.faq details:hover{border-color:#ffd557!important;box-shadow:0 0 0 1px rgba(255,213,87,.4),0 0 28px rgba(255,213,87,.3)!important;background-image:radial-gradient(240px circle at var(--mx,50%) var(--my,50%),rgba(255,213,87,.18),transparent 70%)!important}
.btn:hover{box-shadow:0 0 22px rgba(255,213,87,.65)!important}
.justice-svg{filter:drop-shadow(0 0 14px rgba(255,213,87,.55))}
.mp-riak{position:fixed;width:14px;height:14px;margin:-7px 0 0 -7px;border:2px solid #ffd557;border-radius:50%;box-shadow:0 0 14px #ffd557;pointer-events:none;z-index:999997}
</style>
<?php
}, 999 );

add_action( 'wp_footer', function () {
?>
<script id="mp-animasi">
(function(){
  if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

  function buat(id, isi){
    var el = document.createElement('div');
    el.id = id;
    el.setAttribute('aria-hidden', 'true');
    el.innerHTML = isi || '';
    document.body.appendChild(el);
    return el;
  }
  var o = buat('mp-overlay', '<div class="orb"><span>\u2696\uFE0E</span></div><small>MelekPidana</small>');
  var sorot = buat('mp-sorot');
  var garis = buat('mp-garis');

  /* Timbangan hanya saat pindah HALAMAN, bukan saat ganti topik */
  document.addEventListener('click', function(e){
    if (e.defaultPrevented || e.button || e.ctrlKey || e.metaKey || e.shiftKey || e.altKey) return;
    var a = e.target.closest('a[href]');
    if (!a || a.target === '_blank' || a.hasAttribute('download') || a.classList.contains('mp-cat-pill')) return;
    var u = new URL(a.href, location.href);
    if (u.origin !== location.origin || u.pathname.indexOf('/wp-admin') > -1) return;
    if (u.pathname === location.pathname && u.search === location.search) return;
    e.preventDefault();
    o.classList.add('on');
    setTimeout(function(){ location.href = u.href; }, 800);
  });
  window.addEventListener('pageshow', function(){ o.classList.remove('on'); });

  /* Sorot emas mengikuti kursor */
  document.addEventListener('pointermove', function(e){
    if (e.pointerType !== 'mouse') return;
    sorot.style.opacity = 1;
    sorot.style.transform = 'translate(' + e.clientX + 'px,' + e.clientY + 'px)';
    var k = e.target.closest && e.target.closest('.post-row,.mp-cat-card,.quote,.faq details');
    if (k) {
      var r = k.getBoundingClientRect();
      k.style.setProperty('--mx', (e.clientX - r.left) + 'px');
      k.style.setProperty('--my', (e.clientY - r.top) + 'px');
    }
  }, {passive:true});

  /* Riak emas saat klik (kecuali opsi topik) */
  document.addEventListener('pointerdown', function(e){
    if (e.target.closest('.mp-cat-pill') || !document.body.animate) return;
    var d = document.createElement('i');
    d.className = 'mp-riak';
    d.style.left = e.clientX + 'px';
    d.style.top = e.clientY + 'px';
    document.body.appendChild(d);
    d.animate([{transform:'scale(1)', opacity:1}, {transform:'scale(6)', opacity:0}], {duration:550, easing:'ease-out'}).onfinish = function(){ d.remove(); };
  });

  /* Garis progres baca */
  function progres(){
    var m = document.documentElement.scrollHeight - innerHeight;
    garis.style.transform = 'scaleX(' + (m > 0 ? Math.min(1, scrollY / m) : 0) + ')';
  }
  window.addEventListener('scroll', progres, {passive:true});
  progres();

  /* Mata glowing */
  var mata = document.querySelector('.hero .eye');
  if (mata && mata.animate) {
    var redup = 'drop-shadow(0 0 6px rgba(255,213,87,.45))';
    var terang = 'drop-shadow(0 0 16px #ffd557) drop-shadow(0 0 38px #ffb800)';
    mata.animate([{filter:redup}, {filter:terang}], {duration:1400, iterations:Infinity, direction:'alternate', easing:'ease-in-out'});
    mata.addEventListener('click', function(){
      mata.animate([{filter:'drop-shadow(0 0 30px #fff3c4) drop-shadow(0 0 70px #ffd557) brightness(1.5)'}, {filter:redup}], {duration:900});
    });
  }
})();
</script>
<?php
}, 999 );