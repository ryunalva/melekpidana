<?php
/* Plugin Name: MelekPidana Animasi Pengacara */
add_filter( "the_content", function ( $content ) {
    if ( ! is_page( "alur-perkara" ) || ! in_the_loop() || ! is_main_query() ) return $content;
    $en = 0 === strpos( get_locale(), "en" );
    ob_start(); ?>
<style>
.mp-sidang{max-width:860px;margin:0 0 24px}.mp-sidang svg{width:100%;height:auto;display:block;border:1px solid rgba(201,168,106,.4);border-radius:18px;background:radial-gradient(circle at 50% 30%,#1b2a4a,#0a1120)}
.mp-sidang figcaption{text-align:center;font-size:.9rem;opacity:.8;margin-top:8px}
.mp-sidang .lengan{transform-origin:300px 172px;animation:mp-tunjuk 2.4s ease-in-out infinite}
.mp-sidang .badan{animation:mp-napas 2.4s ease-in-out infinite}
.mp-sidang .klien{transform-origin:145px 215px;animation:mp-angguk 4s ease-in-out infinite}
.mp-sidang .palu{transform-origin:575px 130px;animation:mp-palu 8s ease-in-out infinite}
.mp-sidang .b1{animation:mp-bicara 8s infinite}.mp-sidang .b2{opacity:0;animation:mp-bicara 8s 4s infinite}
@keyframes mp-tunjuk{50%{transform:rotate(-16deg)}}
@keyframes mp-napas{50%{transform:translateY(-3px)}}
@keyframes mp-angguk{50%{transform:rotate(6deg)}}
@keyframes mp-palu{0%,86%,100%{transform:rotate(0)}91%{transform:rotate(-35deg)}95%{transform:rotate(8deg)}}
@keyframes mp-bicara{0%{opacity:0}6%,44%{opacity:1}50%,100%{opacity:0}}
@media (prefers-reduced-motion:reduce){.mp-sidang *{animation:none!important}}
</style>
<figure class="mp-sidang">
<svg viewBox="0 0 700 340" role="img" aria-label="<?php echo $en ? "A lawyer defending a client in court" : "Pengacara membela kliennya di ruang sidang"; ?>">
<path d="M0 290H700" stroke="#c9a86a" stroke-width="2"/>
<g><circle cx="560" cy="92" r="22" fill="#e8b996"/><path d="M530 175q0-60 30-60t30 60z" fill="#7a1f2b"/><rect x="490" y="165" width="170" height="125" rx="8" fill="#5a3d22"/><rect x="505" y="185" width="140" height="6" fill="#c9a86a"/>
<g class="palu"><rect x="525" y="140" width="52" height="7" rx="3" fill="#b98a52"/><rect x="514" y="130" width="18" height="28" rx="4" fill="#d9a866"/></g></g>
<g><rect x="96" y="185" width="14" height="105" fill="#5a3d22"/><rect x="96" y="240" width="90" height="12" fill="#5a3d22"/><path d="M118 242v-35q0-30 27-30t27 30v35h30v48h-18v-30h-50z" fill="#3b5b8c"/>
<g class="klien"><circle cx="145" cy="152" r="25" fill="#e8b996"/><path d="M120 150q2-34 30-29t20 27q-24-14-50 2z" fill="#1b1310"/></g></g>
<g class="badan"><path d="M262 290l14-120q3-20 29-20t29 20l20 120z" fill="#05070d" stroke="#c9a86a" stroke-width="1.5"/><path d="M294 152h22l-5 46h-12z" fill="#fff"/><circle cx="305" cy="122" r="28" fill="#e8b996"/><path d="M277 120q0-36 30-34t27 34q-12-20-30-16t-27 16z" fill="#1b1310"/><circle cx="315" cy="122" r="3" fill="#1b1310"/><path d="M310 137q8 5 14-1" stroke="#1b1310" stroke-width="2" fill="none"/>
<path d="M280 175l-34 40 24 8" stroke="#05070d" stroke-width="18" fill="none" stroke-linecap="round"/><rect x="236" y="205" width="34" height="42" rx="3" fill="#c9a86a" transform="rotate(-12 253 226)"/>
<g class="lengan"><path d="M325 172l45 18 34-30" stroke="#05070d" stroke-width="19" fill="none" stroke-linecap="round" stroke-linejoin="round"/><circle cx="410" cy="154" r="9" fill="#e8b996"/><path d="M414 150l17-12" stroke="#e8b996" stroke-width="6" stroke-linecap="round"/></g></g>
<g font-size="15" font-weight="700" fill="#0a1120" text-anchor="middle">
<g class="b1"><rect x="150" y="22" width="310" height="44" rx="22" fill="#ffe9a3"/><path d="M300 66l8 16 12-16z" fill="#ffe9a3"/><text x="305" y="49"><?php echo $en ? "My client has the right to counsel!" : "Klien saya berhak didampingi!"; ?></text></g>
<g class="b2"><rect x="150" y="22" width="310" height="44" rx="22" fill="#ffe9a3"/><path d="M300 66l8 16 12-16z" fill="#ffe9a3"/><text x="305" y="49"><?php echo $en ? "Please weigh the evidence, Your Honor." : "Mohon timbang buktinya, Yang Mulia."; ?></text></g>
</g>
<g font-size="13" fill="#c9a86a" text-anchor="middle"><text x="145" y="315"><?php echo $en ? "Client" : "Klien"; ?></text><text x="305" y="315"><?php echo $en ? "Lawyer" : "Penasihat Hukum"; ?></text><text x="575" y="315"><?php echo $en ? "Judge" : "Hakim"; ?></text></g>
</svg>
<figcaption><?php echo $en ? "Every suspect and defendant may be accompanied by a lawyer." : "Setiap tersangka dan terdakwa berhak didampingi penasihat hukum."; ?></figcaption>
</figure>
<?php
    return preg_replace( "/\n\s*/", "", ob_get_clean() ) . $content;
}, 35 );

// Hapus tautan "Beranda" di bagian bawah situs saja
add_action( "wp_footer", function () {
?>
<script id="mp-footer-beranda">
document.querySelectorAll('footer a').forEach(function(a){
  if (/^\s*(beranda|home|homepage)\s*$/i.test(a.textContent)) (a.closest('li') || a).style.display = 'none';
});
</script>
<?php
}, 80 );