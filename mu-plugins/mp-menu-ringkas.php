<?php
/* Plugin Name: MelekPidana Menu Ringkas */
add_action( "wp_footer", function () {
    $alur = home_url( "/alur-perkara/" );
    $en = function_exists( 'mp_i18n_lang' ) ? 'en' === mp_i18n_lang() : 0 === strpos( get_locale(), "en" ); $nama = $en ? "Case Flow" : "Alur Perkara";
?>
<style id="mp-ringkas-style">
.primary-nav{min-width:0}
@media (min-width:861px){
  .mp-pindah{display:none!important}
  .primary-nav .menu{flex-wrap:wrap!important;justify-content:center;row-gap:2px}
}
@media (min-width:861px) and (max-width:1300px){
  .primary-nav .menu{column-gap:.2rem!important}
  .primary-nav .menu a{font-size:.74rem!important;letter-spacing:0!important;padding-left:.35rem!important;padding-right:.35rem!important;white-space:nowrap!important}
}
</style>
<script id="mp-menu-ringkas">
(function(){
  var nav = document.getElementById('primary-nav');
  if (!nav) return;

  // Menu Alur Perkara, sebelum Bantuan Hukum
  var bantuan = nav.querySelector('li > a[href*="/bantuan-hukum"]');
  if (bantuan && !nav.querySelector('a[href*="/alur-perkara"]')) {
    var li = document.createElement('li');
    li.className = location.pathname.indexOf('/alur-perkara') > -1 ? 'menu-item current-menu-item' : 'menu-item';
    var a = document.createElement('a');
    a.href = <?php echo wp_json_encode( $alur ); ?>;
    a.textContent = <?php echo wp_json_encode( $nama ); ?>;
    li.appendChild(a);
    bantuan.parentElement.before(li);
  }

  // Pendapat Ahli menjadi satu baris di daftar topik
  var mega = document.getElementById('mega');
  var ahli = nav.querySelector('li > a[href*="/pendapat-ahli"]');
  if (!mega || !ahli) return;
  var topik = mega.querySelectorAll('a[href*="/category/"]');
  if (!topik.length) return;
  var contoh = topik[topik.length - 1];
  var item = contoh.closest('li') || contoh;
  var baru = item.cloneNode(true);
  var link = baru.tagName === 'A' ? baru : baru.querySelector('a');
  link.href = ahli.href;
  link.removeAttribute('aria-label');
  var w = document.createTreeWalker(baru, NodeFilter.SHOW_TEXT), t, sudah = false;
  while ((t = w.nextNode())) {
    var isi = t.nodeValue.trim();
    if (!isi) continue;
    if (/^\d+$/.test(isi) || sudah) t.nodeValue = '';
    else { t.nodeValue = <?php echo wp_json_encode( $en ? 'Expert Opinions' : 'Pendapat Ahli' ); ?>; sudah = true; }
  }
  item.after(baru);
  ahli.parentElement.classList.add('mp-pindah');
})();
</script>
<?php
}, 65 );