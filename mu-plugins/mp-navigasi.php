<?php
/* Plugin Name: MelekPidana Navigasi */
add_action( 'wp_footer', function () {
?>
<style id="mp-nav-style">
@media (max-width:1400px){ header li > a{letter-spacing:.06em!important} header ul{column-gap:1rem!important} }
</style>
<script id="mp-navigasi">
(function(){
  var home = <?php echo wp_json_encode( home_url( '/' ) ); ?>;
  var diBeranda = <?php echo is_front_page() ? 'true' : 'false'; ?>;
  var acuan = document.querySelector('header li > a[href*="/bantuan-hukum"]');
  if (!acuan) return;
  var menu = acuan.parentElement.parentElement;

  // 1. Nama MELEKPIDANA tidak terpotong
  document.querySelectorAll('header a, header a *').forEach(function(el){
    if (el.closest('li') || !/melekpidana/i.test(el.textContent)) return;
    el.style.cssText += ';overflow:visible!important;text-overflow:clip!important;max-width:none!important;min-width:max-content!important;white-space:nowrap!important;flex-shrink:0!important';
  });

  // 2. Menu Beranda di sebelah logo
  var ada = Array.prototype.some.call(menu.querySelectorAll(':scope > li > a'), function(a){ return a.href === home; });
  if (!ada) {
    var li = acuan.parentElement.cloneNode(true);
    li.removeAttribute('id');
    li.className = diBeranda ? 'menu-item current-menu-item' : 'menu-item';
    var l = li.querySelector('a');
    l.href = home;
    l.textContent = <?php echo wp_json_encode( ( function_exists( 'mp_i18n_lang' ) && 'en' === mp_i18n_lang() ) ? 'Home' : 'Beranda' ); ?>;
    l.removeAttribute('aria-current');
    menu.prepend(li);
  }

  // 3. Panah keyboard dan geser layar
  function pindah(arah){
    var daftar = Array.prototype.filter.call(menu.querySelectorAll(':scope > li > a[href]'), function(a){
      return a.getAttribute('href').charAt(0) !== '#' && a.origin === location.origin && !a.hash;
    });
    var i = daftar.findIndex(function(a){ return a.pathname === location.pathname; });
    if (i < 0) { if (arah < 0) history.back(); return; }
    var tujuan = daftar[i + arah];
    if (tujuan) tujuan.click();
  }
  var kecuali = 'input,textarea,select,[contenteditable],iframe,table,pre,[class*="chat"]:not(body):not(html),[id*="chat"]';

  document.addEventListener('keydown', function(e){
    if (e.repeat || e.altKey || e.ctrlKey || e.metaKey || e.shiftKey || e.target.closest(kecuali)) return;
    if (e.key === 'ArrowRight') pindah(1);
    if (e.key === 'ArrowLeft') pindah(-1);
  });

  var awal = null;
  document.addEventListener('touchstart', function(e){
    awal = (e.touches.length === 1 && !e.target.closest(kecuali)) ? {x:e.touches[0].clientX, y:e.touches[0].clientY, t:Date.now()} : null;
  }, {passive:true});
  document.addEventListener('touchend', function(e){
    if (!awal) return;
    var dx = e.changedTouches[0].clientX - awal.x, dy = e.changedTouches[0].clientY - awal.y;
    if (Date.now() - awal.t < 600 && Math.abs(dx) > 70 && Math.abs(dx) > 2 * Math.abs(dy)) pindah(dx > 0 ? 1 : -1);
    awal = null;
  }, {passive:true});
})();
</script>
<?php
}, 60 );