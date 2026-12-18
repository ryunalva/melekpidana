<?php
get_header();

$cur_obj   = get_queried_object();
$slug      = isset( $cur_obj->slug ) ? $cur_obj->slug : 'hak-tersangka-dan-korban';
$title_def = ( is_category() || is_tag() || is_tax() ) ? single_term_title( '', false ) : wp_strip_all_tags( get_the_archive_title() );
$desc_def  = get_the_archive_description() ? wp_strip_all_tags( get_the_archive_description() ) : 'Pilih topik untuk melihat penjelasan dan panduan hukum pidana.';

$catalog = array(
        'hak-tersangka-dan-korban' => array(
                'title' => 'Hak Tersangka dan Korban',
                'desc'  => 'Panduan hak prosedural tersangka, terdakwa, saksi, dan korban dalam proses peradilan pidana.',
                'cards' => array(
                        array( 'tag' => 'Fitur 01', 'judul' => 'Hak Didampingi Penasihat Hukum', 'ringkas' => 'Berhak menghubungi dan didampingi advokat sejak pemeriksaan awal serta mendapat penjelasan sangkaan secara jelas.', 'poin' => 'Asas praduga tak bersalah dan berita acara akurat.' ),
                        array( 'tag' => 'Fitur 02', 'judul' => 'Perlindungan Korban dan Saksi', 'ringkas' => 'Berhak atas keamanan fisik dan psikis, informasi perkembangan perkara, serta pemulihan atau restitusi sesuai aturan.', 'poin' => 'Keamanan dari ancaman dan akses informasi perkara.' ),
                        array( 'tag' => 'Fitur 03', 'judul' => 'Langkah Awal dan Bantuan', 'ringkas' => 'Catat jadwal panggilan, kronologi kejadian, dan arsip bukti sejak awal, serta hubungi Posbakum atau LBH.', 'poin' => 'Kronologi tertulis dan pendampingan hukum.' ),
                ),
        ),
        'narkotika' => array(
                'title' => 'Narkotika',
                'desc'  => 'Aturan pidana narkotika, perbedaan penyalahgunaan dengan peredaran gelap, serta asesmen dan rehabilitasi.',
                'cards' => array(
                        array( 'tag' => 'Fitur 01', 'judul' => 'Penyalahguna vs Peredaran Gelap', 'ringkas' => 'Peran penyalahguna atau korban penyalahgunaan dibedakan dari produksi, peredaran, atau jual beli berdasarkan fakta dan bukti.', 'poin' => 'Peran dalam peristiwa dan barang bukti.' ),
                        array( 'tag' => 'Fitur 02', 'judul' => 'Asesmen Terpadu dan Rehabilitasi', 'ringkas' => 'Proses asesmen menilai tingkat ketergantungan dan peluang rehabilitasi medis maupun sosial sesuai ketentuan.', 'poin' => 'Pemulihan kesehatan dan kelengkapan dokumen.' ),
                        array( 'tag' => 'Fitur 03', 'judul' => 'Hak Prosedural Pemeriksaan', 'ringkas' => 'Pastikan pendampingan hukum, ketepatan berita acara pemeriksaan, dan hak prosedural terpenuhi sejak awal.', 'poin' => 'Pendampingan sejak awal dan fakta objektif.' ),
                ),
        ),
        'pencemaran-nama-baik' => array(
                'title' => 'Pencemaran Nama Baik',
                'desc'  => 'Batasan kritik, opini publik, dan pencemaran nama baik dalam aturan pidana dan informasi elektronik.',
                'cards' => array(
                        array( 'tag' => 'Fitur 01', 'judul' => 'Kritik, Opini, dan Kehormatan', 'ringkas' => 'Penilaian pernyataan memperhatikan konteks, kepentingan umum, serta pembedaan antara kritik/opini dan tuduhan fakta.', 'poin' => 'Konteks pernyataan dan kepentingan umum.' ),
                        array( 'tag' => 'Fitur 02', 'judul' => 'Ketentuan Aduan dan Unsur', 'ringkas' => 'Perkara pencemaran nama baik memiliki aturan khusus terkait pihak yang berhak mengadu dan unsur perbuatan.', 'poin' => 'Hak pengadu dan pemenuhan unsur perkara.' ),
                        array( 'tag' => 'Fitur 03', 'judul' => 'Bukti Digital Utuh', 'ringkas' => 'Simpan tangkapan layar penuh, tautan, waktu unggahan, dan riwayat percakapan tanpa memotong konteks.', 'poin' => 'Bukti utuh dan konteks percakapan lengkap.' ),
                ),
        ),
        'pencurian' => array(
                'title' => 'Pencurian',
                'desc'  => 'Unsur dasar pencurian, pencurian dengan pemberatan atau kekerasan, serta nilai kerugian.',
                'cards' => array(
                        array( 'tag' => 'Fitur 01', 'judul' => 'Mengambil Barang Secara Melawan Hak', 'ringkas' => 'Mengambil barang milik orang lain dengan maksud dimiliki secara melawan hukum, berbeda dari sengketa perdata.', 'poin' => 'Kepemilikan barang dan niat melawan hak.' ),
                        array( 'tag' => 'Fitur 02', 'judul' => 'Pemberatan, Kekerasan, dan Kerugian', 'ringkas' => 'Cara perbuatan, waktu atau tempat kejadian, serta kekerasan memengaruhi klasifikasi perkara dan nilai kerugian.', 'poin' => 'Tingkatan perbuatan dan nilai kerugian.' ),
                        array( 'tag' => 'Fitur 03', 'judul' => 'Bukti Hak Milik dan Kronologi', 'ringkas' => 'Siapkan bukti kepemilikan atau pembelian barang, saksi, dan kronologi waktu kejadian yang runtut.', 'poin' => 'Bukti kepemilikan dan urutan waktu jelas.' ),
                ),
        ),
        'penganiayaan' => array(
                'title' => 'Penganiayaan',
                'desc'  => 'Tindak pidana penganiayaan, pemeriksaan medis atau visum, serta hak perlindungan korban.',
                'cards' => array(
                        array( 'tag' => 'Fitur 01', 'judul' => 'Sengaja Menimbulkan Luka atau Sakit', 'ringkas' => 'Perbuatan yang dengan sengaja menimbulkan rasa sakit, luka, atau gangguan kesehatan pada tubuh orang lain.', 'poin' => 'Kesengajaan dan hubungan sebab akibat.' ),
                        array( 'tag' => 'Fitur 02', 'judul' => 'Pemeriksaan Medis dan Visum', 'ringkas' => 'Pemeriksaan medis dan visum menerangkan kondisi serta tingkat luka korban sebagai alat bukti penting.', 'poin' => 'Penanganan medis cepat dan hasil visum.' ),
                        array( 'tag' => 'Fitur 03', 'judul' => 'Perlindungan dan Hak Korban', 'ringkas' => 'Korban berhak atas perlindungan keselamatan dari ancaman lanjutan serta informasi perkembangan perkara.', 'poin' => 'Perlindungan korban dan akses informasi.' ),
                ),
        ),
        'penipuan' => array(
                'title' => 'Penipuan',
                'desc'  => 'Perbedaan penipuan pidana dengan wanprestasi perdata, tipu muslihat, serta penyusunan bukti transaksi.',
                'cards' => array(
                        array( 'tag' => 'Fitur 01', 'judul' => 'Penipuan vs Wanprestasi', 'ringkas' => 'Penipuan memakai tipu muslihat atau nama palsu untuk menggerakkan penyerahan barang/uang, berbeda dari wanprestasi.', 'poin' => 'Tipu muslihat sejak awal vs ingkar janji.' ),
                        array( 'tag' => 'Fitur 02', 'judul' => 'Bukti Transaksi dan Komunikasi', 'ringkas' => 'Simpan bukti transfer, kwitansi atau perjanjian, identitas pihak, dan riwayat percakapan secara lengkap.', 'poin' => 'Bukti bayar dan riwayat komunikasi utuh.' ),
                        array( 'tag' => 'Fitur 03', 'judul' => 'Kronologi Runtut dan Konsultasi', 'ringkas' => 'Susun urutan kejadian dari penawaran awal hingga kendala terjadi sebelum berkonsultasi ke bantuan hukum.', 'poin' => 'Kronologi runtut dan konsultasi hukum.' ),
                ),
        ),
);

if ( ! isset( $catalog[ $slug ] ) ) {
        $catalog[ $slug ] = array(
                'title' => $title_def,
                'desc'  => $desc_def,
                'cards' => $catalog['hak-tersangka-dan-korban']['cards'],
        );
}

$active = $catalog[ $slug ];
$cats   = function_exists( 'mp_topics' ) ? mp_topics() : get_categories( array( 'hide_empty' => false ) );
$posts_by_slug = array();
if ( ! empty( $cats ) && ! is_wp_error( $cats ) ) {
        foreach ( $cats as $c ) {
                $q = get_posts( array( 'post_type' => 'post', 'post_status' => 'publish', 'category__in' => array( (int) $c->term_id ), 'posts_per_page' => 6 ) );
                $items = array();
                foreach ( $q as $p ) {
                        $items[] = array( 'title' => get_the_title( $p ), 'link' => get_permalink( $p ), 'excerpt' => wp_strip_all_tags( get_the_excerpt( $p ) ) );
                }
                $posts_by_slug[ $c->slug ] = $items;
        }
}
?>
<main id="main" class="wrap page-wrap mp-cat-clean">
        <style>
                @keyframes mpGridPopIn {
                        0% {
                                opacity: 0;
                                transform: translateY(18px);
                        }
                        100% {
                                opacity: 1;
                                transform: translateY(0);
                        }
                }
                @keyframes mpCardFlashGold {
                        0% {
                                opacity: 0;
                                transform: translateX(-18px);
                                border-color: #ffd557;
                                box-shadow: 0 0 18px rgba(255, 213, 87, .55);
                        }
                        60% {
                                opacity: 1;
                                border-color: #ffd557;
                        }
                        100% {
                                opacity: 1;
                                transform: translateX(0);
                                border-color: rgba(255, 213, 87, .28);
                                box-shadow: 0 10px 24px rgba(0, 0, 0, .28);
                        }
                }
                .mp-cat-hero { padding: 1.5rem 1.75rem; border-radius: 14px; border: 1px solid rgba(255,213,87,.28); background: rgba(13,22,40,.88); margin-bottom: 1.5rem; }
                .mp-cat-pills { display: flex; flex-wrap: wrap; gap: .5rem; margin-top: 1rem; }
                .mp-cat-pill { display: inline-flex; align-items: center; padding: .4rem .9rem; border-radius: 999px; font-size: .85rem; font-weight: 600; text-decoration: none; border: 1px solid rgba(255,213,87,.35); color: #fffdd0; background: rgba(10,18,34,.75); cursor: pointer; transition: background-color .18s ease, color .18s ease, border-color .18s ease; }
                .mp-cat-pill.is-current, .mp-cat-pill:hover { background: #ffd557; color: #0a1222; border-color: #ffd557; font-weight: 700; }
                .mp-cat-grid { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 1.15rem; margin-bottom: 1.75rem; }
                .mp-cat-grid.is-switching { animation: mpGridPopIn .35s ease-out both; }
                @media (max-width: 860px) { .mp-cat-grid { grid-template-columns: minmax(0, 1fr); } }
                .mp-cat-card { padding: 1.3rem 1.35rem; border-radius: 12px; border: 1px solid rgba(255,213,87,.28); background: rgba(13,22,40,.85); display: flex; flex-direction: column; justify-content: space-between; gap: .8rem; height: 100%; }
                .mp-cat-card.is-card-anim { animation: mpCardFlashGold .42s cubic-bezier(.22, 1, .36, 1) both; }
                .mp-cat-badge { display: inline-block; align-self: flex-start; padding: .25rem .75rem; border-radius: 999px; font-size: .76rem; font-weight: 700; background: #ffd557; color: #0a1222; }
                .mp-cat-card-title { font-size: 1.15rem; font-weight: 700; margin: .5rem 0 .4rem; color: #fffdd0; }
                .mp-cat-explain { padding: .7rem .85rem; border-left: 3px solid #ffd557; background: rgba(255,213,87,.07); font-size: .92rem; line-height: 1.6; min-height: 5.4rem; }
                .mp-cat-focus { padding-top: .65rem; border-top: 1px solid rgba(255,213,87,.2); font-size: .83rem; color: #ffd557; }
                .mp-cat-posts { display: grid; gap: .9rem; }
        </style>

        <header class="page-head mp-cat-hero">
                <p class="crumbs"><a href="<?php echo esc_url( home_url( '/' ) ); ?>">Beranda</a> / <span>Topik</span></p>
                <h1 class="page-title" id="mp-t-title"><?php echo esc_html( $active['title'] ); ?></h1>
                <p class="page-desc" id="mp-t-desc"><?php echo esc_html( $active['desc'] ); ?></p>
                <?php if ( ! empty( $cats ) && ! is_wp_error( $cats ) ) : ?>
                <nav class="mp-cat-pills" id="mp-t-pills" aria-label="Pilih topik">
                        <?php foreach ( $cats as $c ) : ?>
                                <a class="mp-cat-pill<?php echo ( $c->slug === $slug ) ? ' is-current' : ''; ?>" data-slug="<?php echo esc_attr( $c->slug ); ?>" href="<?php echo esc_url( get_category_link( $c->term_id ) ); ?>"><?php echo esc_html( $c->name ); ?></a>
                        <?php endforeach; ?>
                </nav>
                <?php endif; ?>
        </header>

        <h2 class="mp-cat-card-title" id="mp-t-heading" style="font-size:1.3rem;margin-bottom:.9rem;">Penjelasan <?php echo esc_html( $active['title'] ); ?></h2>
        <div class="mp-cat-grid" id="mp-t-grid">
                <?php foreach ( $active['cards'] as $card ) : ?>
                        <article class="mp-cat-card">
                                <div>
                                        <span class="mp-cat-badge"><?php echo esc_html( $card['tag'] ); ?></span>
                                        <h3 class="mp-cat-card-title"><?php echo esc_html( $card['judul'] ); ?></h3>
                                        <div class="mp-cat-explain"><?php echo esc_html( $card['ringkas'] ); ?></div>
                                </div>
                                <div class="mp-cat-focus"><strong>Fokus:</strong> <?php echo esc_html( $card['poin'] ); ?></div>
                        </article>
                <?php endforeach; ?>
        </div>

        <div class="mp-cat-posts" id="mp-t-posts">
                <?php
                if ( have_posts() ) :
                        $n = 0;
                        while ( have_posts() ) :
                                the_post();
                                get_template_part( 'template-parts/post-row', null, array( 'i' => $n++ ) );
                        endwhile;
                endif;
                ?>
        </div>
</main>
<script>(function(){
  var pills = document.getElementById("mp-t-pills");
  var grid = document.getElementById("mp-t-grid");
  var postsEl = document.getElementById("mp-t-posts");
  if (!pills || !grid) return;
  var data = <?php echo wp_json_encode( $catalog, JSON_UNESCAPED_UNICODE ); ?> || {};
  var pmap = <?php echo wp_json_encode( $posts_by_slug, JSON_UNESCAPED_UNICODE ); ?> || {};
  var timer = null;

  function esc(s){ return String(s||"").replace(/[&<>"']/g, function(m){ return {"&":"&amp;","<":"&lt;",">":"&gt;",'"':"&quot;","'":"&#39;"}[m]; }); }

  function runTopicSwitch(s, href) {
    var t = data[s];
    if (!t) return;
    pills.querySelectorAll(".mp-cat-pill").forEach(function(el){
      el.classList.toggle("is-current", el.getAttribute("data-slug") === s);
    });
    var h1 = document.getElementById("mp-t-title");
    var desc = document.getElementById("mp-t-desc");
    var h2 = document.getElementById("mp-t-heading");
    if (h1) h1.textContent = t.title;
    if (desc) desc.textContent = t.desc;
    if (h2) h2.textContent = "Penjelasan " + t.title;

    grid.classList.remove("is-switching");
    grid.innerHTML = (t.cards || []).map(function(c, i){
      var delay = (i * 0.07).toFixed(2);
      return '<article class="mp-cat-card is-card-anim" style="animation-delay:' + delay + 's;">'
        + '<div><span class="mp-cat-badge">' + esc(c.tag) + '</span>'
        + '<h3 class="mp-cat-card-title">' + esc(c.judul) + '</h3>'
        + '<div class="mp-cat-explain">' + esc(c.ringkas) + '</div></div>'
        + '<div class="mp-cat-focus"><strong>Fokus:</strong> ' + esc(c.poin) + '</div>'
        + '</article>';
    }).join("");

    void grid.offsetWidth;
    grid.classList.add("is-switching");

    if (timer) window.clearTimeout(timer);
    timer = window.setTimeout(function(){
      grid.classList.remove("is-switching");
      grid.querySelectorAll(".mp-cat-card").forEach(function(card){
        card.classList.remove("is-card-anim");
        card.style.animationDelay = "";
      });
    }, 650);

    if (postsEl && Array.isArray(pmap[s]) && pmap[s].length) {
      postsEl.innerHTML = pmap[s].map(function(p){
        return '<article class="post-row"><h3 class="post-row-title"><a href="' + esc(p.link) + '">' + esc(p.title) + '</a></h3>' + (p.excerpt ? '<p style="margin:.4rem 0 0;opacity:.9;">' + esc(p.excerpt) + '</p>' : '') + '</article>';
      }).join("");
    }
    if (href) {
      try { history.replaceState(null, "", href); } catch (_) {}
    }
  }

  pills.addEventListener("click", function(e){
    var a = e.target.closest ? e.target.closest(".mp-cat-pill") : null;
    if (!a) return;
    var s = a.getAttribute("data-slug") || "";
    if (!data[s]) return;
    e.preventDefault();
    e.stopImmediatePropagation();
    runTopicSwitch(s, a.getAttribute("href"));
  }, true);
})();</script>
<?php get_footer(); ?>