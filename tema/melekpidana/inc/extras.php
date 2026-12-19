<?php
/** Peta Google (tanpa API key) dan slot penerjemah di header. */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** Daftar topik (kategori) untuk menu besar dan footer. */
function mp_topics( $limit = 0 ) {
	$exclude = array();
	foreach ( array( 'umum', 'panduan' ) as $slug ) {
		$t = get_term_by( 'slug', $slug, 'category' );
		if ( $t ) {
			$exclude[] = $t->term_id;
		}
	}
	$args = array( 'hide_empty' => false, 'exclude' => $exclude, 'orderby' => 'name' );
	if ( $limit ) {
		$args['number'] = (int) $limit;
	}
	return get_categories( $args );
}

function mp_peta_html( $kota = '' ) {
        $kota = sanitize_text_field( $kota );
        $default_region = $kota !== '' ? $kota : 'Indonesia';
        $quick_regions  = array( 'Surabaya', 'Jakarta', 'Bandung', 'Yogyakarta', 'Medan', 'Makassar' );

        $locations = array(
                array(
                        'kategori' => 'LBH & Posbakum',
                        'nama'     => 'Lembaga Bantuan Hukum (LBH)',
                        'alamat'   => 'Layanan bantuan hukum dan pendampingan di ' . $default_region,
                        'suffix'   => 'lembaga bantuan hukum LBH',
                ),
                array(
                        'kategori' => 'LBH & Posbakum',
                        'nama'     => 'Posbakum Pengadilan Negeri',
                        'alamat'   => 'Pos bantuan hukum peradilan di ' . $default_region,
                        'suffix'   => 'posbakum pengadilan negeri',
                ),
                array(
                        'kategori' => 'Kantor Hukum',
                        'nama'     => 'Kantor Hukum & Advokat',
                        'alamat'   => 'Kantor advokat dan konsultasi hukum di ' . $default_region,
                        'suffix'   => 'kantor hukum advokat pengacara',
                ),
                array(
                        'kategori' => 'Kantor Hukum',
                        'nama'     => 'Konsultasi Hukum Kampus / LKBH',
                        'alamat'   => 'Layanan konsultasi hukum masyarakat di ' . $default_region,
                        'suffix'   => 'lembaga konsultasi bantuan hukum',
                ),
        );

        $first_query = $locations[0]['suffix'] . ( $kota !== '' ? ' ' . $kota : ' indonesia' );
        $first_embed = 'https://www.google.com/maps?q=' . rawurlencode( $first_query ) . '&hl=id&output=embed';
        $first_link  = 'https://www.google.com/maps/search/' . rawurlencode( $first_query );

        $gavel_svg = '<svg class="mp-gavel-icon" viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">'
                . '<path d="m14.5 12.5-8 8a2.12 2.12 0 1 1-3-3l8-8"/>'
                . '<path d="m16 16 6-6"/>'
                . '<path d="m8 8 6-6"/>'
                . '<path d="m9 7 8 8"/>'
                . '<path d="m21 11-8-8"/>'
                . '<path d="M13 21h8"/>'
                . '</svg>';

        ob_start();
        ?>
<section class="mp-peta mp-peta--enhanced" id="mp-peta-section" aria-labelledby="mp-peta-judul">
        <style>
                @keyframes mpGavelTap {
                        0%, 100% { transform: rotate(0deg); }
                        35% { transform: rotate(-16deg); }
                        55% { transform: rotate(6deg); }
                }
                @keyframes mpGlowPulse {
                        0%, 100% { box-shadow: 0 0 10px rgba(255, 213, 87, .35), 0 0 20px rgba(255, 213, 87, .14); }
                        50% { box-shadow: 0 0 16px rgba(255, 213, 87, .62), 0 0 28px rgba(255, 213, 87, .24); }
                }
                .mp-peta--enhanced {
                        font-family: var(--font-sans, inherit);
                }
                .mp-peta--enhanced .mp-peta-head {
                        display: flex;
                        align-items: center;
                        justify-content: space-between;
                        flex-wrap: wrap;
                        gap: .75rem;
                        margin-bottom: .9rem;
                }
                .mp-peta--enhanced .mp-peta-title-wrap {
                        display: flex;
                        align-items: center;
                        gap: .65rem;
                }
                .mp-peta--enhanced h2#mp-peta-judul {
                        font-family: var(--font-display, var(--font-serif, inherit));
                        margin: 0;
                }
                .mp-peta--enhanced .mp-peta-sub {
                        font-family: var(--font-sans, inherit);
                        margin: .2rem 0 0;
                        font-size: .92rem;
                        opacity: .88;
                }
                .mp-peta--enhanced .mp-gavel-badge {
                        display: inline-flex;
                        align-items: center;
                        justify-content: center;
                        width: 40px;
                        height: 40px;
                        border-radius: 10px;
                        color: #ffd557;
                        background: rgba(255, 213, 87, .12);
                        border: 1px solid rgba(255, 213, 87, .45);
                        animation: mpGlowPulse 3s ease-in-out infinite;
                }
                .mp-peta--enhanced .mp-gavel-icon {
                        transform-origin: 70% 30%;
                        animation: mpGavelTap 3.6s ease-in-out infinite;
                }
                .mp-peta--enhanced .mp-region-bar {
                        display: flex;
                        flex-wrap: wrap;
                        gap: .5rem;
                        align-items: center;
                        margin-bottom: .8rem;
                }
                .mp-peta--enhanced .mp-region-input {
                        flex: 1 1 210px;
                        min-width: 180px;
                        padding: .55rem .8rem;
                        border-radius: 8px;
                        border: 1px solid rgba(255, 253, 208, .28);
                        background: rgba(9, 16, 31, .85);
                        color: #fffdd0;
                        font-family: var(--font-sans, inherit);
                        font-size: .92rem;
                        transition: border-color .2s ease, box-shadow .2s ease;
                }
                .mp-peta--enhanced .mp-region-input:focus {
                        outline: none;
                        border-color: #ffd557;
                        box-shadow: 0 0 12px rgba(255, 213, 87, .35);
                }
                .mp-peta--enhanced .mp-peta__tabs {
                        display: flex;
                        flex-wrap: wrap;
                        gap: .5rem;
                        margin-bottom: .9rem;
                }
                .mp-peta--enhanced .btn {
                        font-family: var(--font-sans, inherit);
                }
                .mp-peta--enhanced .mp-peta-tab.is-active,
                .mp-peta--enhanced .mp-quick-city.is-active,
                .mp-peta--enhanced #mp-peta-user-loc.is-active {
                        font-weight: 700;
                        animation: mpGlowPulse 2.6s ease-in-out infinite;
                }
                .mp-peta--enhanced .mp-peta-item {
                        text-align: left;
                        padding: .82rem .95rem;
                        border-radius: 11px;
                        border: 1px solid rgba(255, 253, 208, .2);
                        background: rgba(13, 22, 40, .72);
                        color: #fffdd0;
                        font-family: var(--font-sans, inherit);
                        cursor: pointer;
                        transition: transform .2s ease, border-color .2s ease, box-shadow .2s ease, background-color .2s ease;
                }
                .mp-peta--enhanced .mp-peta-item:hover {
                        transform: translateY(-2px);
                        border-color: rgba(255, 213, 87, .7);
                        box-shadow: 0 0 14px rgba(255, 213, 87, .24);
                }
                .mp-peta--enhanced .mp-peta-item.is-selected {
                        font-weight: 700;
                        border-color: #ffd557;
                        background: rgba(25, 39, 68, .92);
                        box-shadow: 0 0 16px rgba(255, 213, 87, .42);
                }
                .mp-peta--enhanced .mp-peta-item__top {
                        display: flex;
                        align-items: center;
                        justify-content: space-between;
                        gap: .4rem;
                        font-size: .76rem;
                        color: #ffd557;
                        font-weight: 700;
                        margin-bottom: .2rem;
                }
                .mp-peta--enhanced .mp-peta-item__title {
                        font-family: var(--font-serif, var(--font-display, inherit));
                        font-size: 1rem;
                        font-weight: 700;
                        margin: .1rem 0 .25rem;
                }
                .mp-peta--enhanced .mp-peta-item__desc {
                        font-family: var(--font-sans, inherit);
                        font-size: .84rem;
                        opacity: .88;
                        font-weight: 400;
                }
                .mp-peta--enhanced .mp-frame-wrap {
                        position: relative;
                        border-radius: 12px;
                        overflow: hidden;
                        border: 1px solid rgba(255, 213, 87, .28);
                        box-shadow: 0 0 22px rgba(0, 0, 0, .35);
                }
                .mp-peta--enhanced .mp-frame-wrap.is-loading .mp-peta__frame {
                        opacity: .55;
                        filter: saturate(.8);
                }
        </style>

        <div class="mp-peta-head">
                <div class="mp-peta-title-wrap">
                        <span class="mp-gavel-badge" title="Simbol Peradilan dan Bantuan Hukum"><?php echo $gavel_svg; // phpcs:ignore ?></span>
                        <div>
                                <h2 id="mp-peta-judul">Peta LBH &amp; Kantor Hukum</h2>
                                <p class="mp-peta-sub">Jangkauan berbagai daerah di Indonesia. Pilih wilayah, kategori, atau lokasi sekitar Anda.</p>
                        </div>
                </div>
                <button type="button" class="btn btn--ghost btn--small" id="mp-peta-user-loc">Lokasi Terdekat Saya</button>
        </div>

        <div class="mp-region-bar" role="group" aria-label="Pilih atau cari daerah">
                <input type="text" id="mp-peta-region-input" class="mp-region-input"
                        value="<?php echo esc_attr( $kota ); ?>"
                        placeholder="Ketik nama kota, kabupaten, atau provinsi (contoh: Malang, Bandung, Medan)...">
                <button type="button" class="btn btn--gold btn--small" id="mp-peta-region-apply" style="font-weight:700;">Terapkan Daerah</button>
                <?php foreach ( $quick_regions as $city_opt ) : ?>
                        <button type="button" class="btn btn--ghost btn--small mp-quick-city<?php echo 0 === strcasecmp( $kota, $city_opt ) ? ' is-active' : ''; ?>"
                                data-city="<?php echo esc_attr( $city_opt ); ?>"><?php echo esc_html( $city_opt ); ?></button>
                <?php endforeach; ?>
        </div>

        <div class="mp-peta__tabs" role="group" aria-label="Kategori bantuan hukum">
                <button type="button" class="btn btn--gold btn--small mp-peta-tab is-active" data-filter="all" aria-pressed="true">Semua Lokasi</button>
                <button type="button" class="btn btn--ghost btn--small mp-peta-tab" data-filter="LBH &amp; Posbakum" aria-pressed="false">LBH &amp; Posbakum</button>
                <button type="button" class="btn btn--ghost btn--small mp-peta-tab" data-filter="Kantor Hukum" aria-pressed="false">Kantor Hukum</button>
        </div>

        <div id="mp-peta-loc-list" style="display:grid;grid-template-columns:repeat(auto-fit,minmax(235px,1fr));gap:.7rem;margin-bottom:1rem;">
                <?php foreach ( $locations as $idx => $loc ) : ?>
                        <button type="button"
                                class="mp-peta-item<?php echo 0 === $idx ? ' is-selected' : ''; ?>"
                                data-cat="<?php echo esc_attr( $loc['kategori'] ); ?>"
                                data-base-title="<?php echo esc_attr( $loc['nama'] ); ?>"
                                data-suffix="<?php echo esc_attr( $loc['suffix'] ); ?>">
                                <div class="mp-peta-item__top">
                                        <span><?php echo esc_html( $loc['kategori'] ); ?></span>
                                        <?php echo $gavel_svg; // phpcs:ignore ?>
                                </div>
                                <div class="mp-peta-item__title mp-loc-name"><?php echo esc_html( $loc['nama'] . ( $kota !== '' ? ' - ' . $kota : '' ) ); ?></div>
                                <div class="mp-peta-item__desc mp-loc-desc"><?php echo esc_html( $loc['alamat'] ); ?></div>
                        </button>
                <?php endforeach; ?>
        </div>

        <div class="mp-frame-wrap" id="mp-peta-frame-wrap">
                <iframe id="mp-peta-iframe" class="mp-peta__frame" title="Peta Google Maps LBH dan Kantor Hukum" loading="lazy" referrerpolicy="no-referrer-when-downgrade"
                        src="<?php echo esc_url( $first_embed ); ?>"></iframe>
        </div>

        <p class="mp-peta__note" id="mp-peta-status">Menampilkan: <strong style="color:#ffd557;"><?php echo esc_html( $locations[0]['nama'] . ( $kota !== '' ? ' - ' . $kota : ' Indonesia' ) ); ?></strong>. Verifikasi alamat dan jam layanan langsung sebelum menghubungi.
                <a id="mp-peta-open-link" class="mp-peta__open" href="<?php echo esc_url( $first_link ); ?>" target="_blank" rel="noopener">Buka di Google Maps</a></p>
</section>
<script>(function(){
  var section = document.getElementById("mp-peta-section");
  var frameWrap = document.getElementById("mp-peta-frame-wrap");
  var frame = document.getElementById("mp-peta-iframe");
  var statusEl = document.getElementById("mp-peta-status");
  var regionInput = document.getElementById("mp-peta-region-input");
  var applyBtn = document.getElementById("mp-peta-region-apply");
  var quickCities = document.querySelectorAll(".mp-quick-city");
  var tabs = document.querySelectorAll(".mp-peta-tab");
  var items = document.querySelectorAll(".mp-peta-item");
  var userBtn = document.getElementById("mp-peta-user-loc");
  if (!section || !frame || !items.length) return;

  var activeRegion = regionInput && regionInput.value.trim() ? regionInput.value.trim() : "";
  var activeCoords = null;
  var activeFilter = "all";

  function buildQuery(suffix) {
    if (activeCoords) {
      return suffix + " terdekat di sekitar " + activeCoords;
    }
    return suffix + (activeRegion ? (" " + activeRegion) : " indonesia");
  }

  function refreshCardTexts() {
    var placeLabel = activeRegion ? activeRegion : (activeCoords ? "sekitar lokasi Anda" : "berbagai daerah");
    items.forEach(function(item){
      var baseTitle = item.getAttribute("data-base-title") || "Layanan Hukum";
      var cat = item.getAttribute("data-cat") || "Bantuan Hukum";
      var titleEl = item.querySelector(".mp-loc-name");
      var descEl = item.querySelector(".mp-loc-desc");
      if (titleEl) {
        titleEl.textContent = baseTitle + (activeRegion ? (" (" + activeRegion + ")") : (activeCoords ? " (Sekitar Anda)" : ""));
      }
      if (descEl) {
        descEl.textContent = "Pencarian " + cat + " dan pendampingan hukum di " + placeLabel;
      }
    });
  }

  function loadMap(query, labelText) {
    if (frameWrap) frameWrap.classList.add("is-loading");
    var centerParam = activeCoords ? ("&ll=" + encodeURIComponent(activeCoords) + "&z=13") : "";
    frame.src = "https://www.google.com/maps?q=" + encodeURIComponent(query) + centerParam + "&hl=id&output=embed";
    if (statusEl) {
      var safeLabel = labelText || query;
      statusEl.innerHTML = "Menampilkan: <strong style=\"color:#ffd557;\">" + safeLabel.replace(/</g, "&lt;") + "</strong>. Verifikasi alamat dan jam layanan langsung sebelum menghubungi. <a class=\"mp-peta__open\" href=\"https://www.google.com/maps/search/" + encodeURIComponent(query) + "\" target=\"_blank\" rel=\"noopener\">Buka di Google Maps</a>";
    }
    window.setTimeout(function(){
      if (frameWrap) frameWrap.classList.remove("is-loading");
    }, 550);
  }

  function setRegion(newRegion, clearCoords) {
    activeRegion = (newRegion || "").trim();
    if (clearCoords) {
      activeCoords = null;
      if (userBtn) userBtn.classList.remove("is-active", "btn--gold");
      if (userBtn) userBtn.classList.add("btn--ghost");
    }
    if (regionInput) regionInput.value = activeRegion;
    quickCities.forEach(function(btn){
      var c = btn.getAttribute("data-city") || "";
      var match = activeRegion && c.toLowerCase() === activeRegion.toLowerCase();
      btn.classList.toggle("is-active", match);
      btn.classList.toggle("btn--gold", match);
      btn.classList.toggle("btn--ghost", !match);
    });
    refreshCardTexts();
    var selected = section.querySelector(".mp-peta-item.is-selected");
    if (!selected || selected.style.display === "none") {
      selected = Array.prototype.find.call(items, function(it){ return it.style.display !== "none"; }) || items[0];
      items.forEach(function(it){ it.classList.remove("is-selected"); });
      if (selected) selected.classList.add("is-selected");
    }
    var suffix = selected ? selected.getAttribute("data-suffix") : "LBH dan kantor hukum";
    var baseTitle = selected ? selected.getAttribute("data-base-title") : "LBH & Kantor Hukum";
    loadMap(buildQuery(suffix), baseTitle + (activeRegion ? (" - " + activeRegion) : ""));
  }

  items.forEach(function(item){
    item.addEventListener("click", function(){
      items.forEach(function(el){ el.classList.remove("is-selected"); });
      item.classList.add("is-selected");
      var suffix = item.getAttribute("data-suffix") || "LBH dan kantor hukum";
      var titleEl = item.querySelector(".mp-loc-name");
      loadMap(buildQuery(suffix), titleEl ? titleEl.textContent : suffix);
    });
  });

  tabs.forEach(function(tab){
    tab.addEventListener("click", function(){
      activeFilter = tab.getAttribute("data-filter") || "all";
      tabs.forEach(function(t){
        var isCur = t === tab;
        t.classList.toggle("is-active", isCur);
        t.classList.toggle("btn--gold", isCur);
        t.classList.toggle("btn--ghost", !isCur);
        t.setAttribute("aria-pressed", isCur ? "true" : "false");
      });

      var firstVisible = null;
      items.forEach(function(it){
        var cat = it.getAttribute("data-cat") || "";
        var show = (activeFilter === "all" || cat === activeFilter);
        it.style.display = show ? "" : "none";
        it.classList.remove("is-selected");
        if (show && !firstVisible) firstVisible = it;
      });

      if (firstVisible) {
        firstVisible.classList.add("is-selected");
        var suffix = firstVisible.getAttribute("data-suffix") || "LBH dan kantor hukum";
        var titleEl = firstVisible.querySelector(".mp-loc-name");
        loadMap(buildQuery(suffix), titleEl ? titleEl.textContent : suffix);
      }
    });
  });

  if (applyBtn && regionInput) {
    applyBtn.addEventListener("click", function(){
      setRegion(regionInput.value, true);
    });
    regionInput.addEventListener("keydown", function(e){
      if (e.key === "Enter") {
        e.preventDefault();
        setRegion(regionInput.value, true);
      }
    });
  }

  quickCities.forEach(function(btn){
    btn.addEventListener("click", function(){
      setRegion(btn.getAttribute("data-city") || "", true);
    });
  });

  if (userBtn && navigator.geolocation) {
    userBtn.addEventListener("click", function(){
      userBtn.textContent = "Mendeteksi lokasi...";
      navigator.geolocation.getCurrentPosition(function(pos){
        activeCoords = pos.coords.latitude.toFixed(5) + "," + pos.coords.longitude.toFixed(5);
        activeRegion = "";
        if (regionInput) regionInput.value = "";
        quickCities.forEach(function(b){
          b.classList.remove("is-active", "btn--gold");
          b.classList.add("btn--ghost");
        });
        userBtn.classList.remove("btn--ghost");
        userBtn.classList.add("btn--gold", "is-active");
        userBtn.textContent = "Lokasi Terdekat Saya";
        refreshCardTexts();
        var selected = section.querySelector(".mp-peta-item.is-selected");
        if (!selected || selected.style.display === "none") {
          selected = Array.prototype.find.call(items, function(it){ return it.style.display !== "none"; }) || items[0];
        }
        var suffix = selected ? selected.getAttribute("data-suffix") : "LBH dan kantor hukum";
        loadMap(buildQuery(suffix), "LBH & Kantor Hukum di sekitar lokasi Anda (" + activeCoords + ")");
      }, function(){
        userBtn.textContent = "Lokasi Terdekat Saya";
        if (statusEl) {
          statusEl.innerHTML = "Akses lokasi browser belum diizinkan. Silakan ketik kota atau daerah Anda pada kolom di atas atau pilih kota cepat.";
        }
      }, { enableHighAccuracy: true, timeout: 8000 });
    });
  }
})();</script>
        <?php
        return ob_get_clean();
}
add_shortcode( 'melek_peta', function ( $atts ) {
	$a = shortcode_atts( array( 'kota' => apply_filters( 'mp_peta_kota', 'Surabaya' ) ), $atts );
	return mp_peta_html( $a['kota'] );
} );

/** Daftar bahasa untuk pemilih. Mengambil bahasa yang dipilih di pengaturan GTranslate bila ada. */
function mp_language_list() {
	$names = array(
		'id' => 'Indonesia', 'en' => 'English', 'jw' => 'Jawa', 'su' => 'Sunda', 'ms' => 'Melayu',
		'ar' => 'العربية', 'zh-CN' => '中文 (简体)', 'ja' => '日本語', 'ko' => '한국어', 'de' => 'Deutsch',
		'fr' => 'Français', 'es' => 'Español', 'nl' => 'Nederlands', 'ru' => 'Русский', 'hi' => 'हिन्दी',
		'pt' => 'Português', 'tr' => 'Türkçe', 'th' => 'ไทย', 'vi' => 'Tiếng Việt',
	);
	$wanted = array( 'id', 'en' );
	$opt    = get_option( 'GTranslate' );
	if ( is_array( $opt ) && ! empty( $opt['incl_langs'] ) && is_array( $opt['incl_langs'] ) ) {
		$wanted = array_merge( array( 'id' ), $opt['incl_langs'] );
	}
	$wanted = apply_filters( 'mp_languages', $wanted );
	$out    = array();
	foreach ( array_unique( $wanted ) as $code ) {
		if ( isset( $names[ $code ] ) ) {
			$out[ $code ] = $names[ $code ];
		}
	}
	return count( $out ) < 2 ? array( 'id' => 'Indonesia', 'en' => 'English' ) : $out;
}

/**
 * Penerjemah: tampilan sendiri yang serasi dengan tema; mesinnya tetap plugin GTranslate.
 * Widget bawaan plugin disembunyikan secara visual (tetap dimuat agar mesinnya jalan).
 */
function mp_language_slot() {
	if ( function_exists( 'mp_i18n_language_slot' ) ) {
		mp_i18n_language_slot();
		return;
	}
	if ( shortcode_exists( 'gtranslate' ) ) {
		?>
<div class="lang notranslate" translate="no" data-lang-switch>
	<button class="lang-btn" type="button" aria-haspopup="listbox" aria-expanded="false" aria-controls="lang-menu" aria-label="Pilih bahasa">
		<?php echo mp_icon( 'globe', 'icon', 18 ); // phpcs:ignore ?>
		<span class="lang-cur">ID</span>
	</button>
	<ul class="lang-menu" id="lang-menu" role="listbox" aria-label="Bahasa" hidden>
		<?php foreach ( mp_language_list() as $code => $name ) : ?>
			<li role="option" tabindex="-1" data-lang="<?php echo esc_attr( $code ); ?>" aria-selected="false"><?php echo esc_html( $name ); ?></li>
		<?php endforeach; ?>
	</ul>
	<div class="lang-engine" aria-hidden="true" inert><?php echo do_shortcode( '[gtranslate]' ); // phpcs:ignore ?></div>
</div>
		<?php
		return;
	}
	if ( shortcode_exists( 'language-switcher' ) ) {
		echo '<div class="lang-slot" translate="no">' . do_shortcode( '[language-switcher]' ) . '</div>'; // phpcs:ignore
	}
}

add_action( 'wp_enqueue_scripts', function () {
	wp_enqueue_style( 'mp-extras', MP_URI . '/assets/css/extras.css', array( 'mp-design' ), filemtime( MP_DIR . '/assets/css/extras.css' ) );
	wp_enqueue_script( 'mp-extras', MP_URI . '/assets/js/extras.js', array(), filemtime( MP_DIR . '/assets/js/extras.js' ), array( 'in_footer' => true, 'strategy' => 'defer' ) );
} );

function mp_fallback_experts() {
        return array(
                array(
                        'topik'   => 'KUHP & Pemidanaan',
                        'kutipan' => 'Pemidanaan modern menempatkan keadilan restoratif, perlindungan korban, dan proporsionalitas sebagai rujukan utama agar sanksi pidana tidak sekadar membalas.',
                        'tokoh'   => 'Dr. Harkristuti Harkrisnowo, S.H., M.A., Ph.D.',
                        'peran'   => 'Guru Besar Hukum Pidana & Hak Asasi Manusia',
                        'sumber'  => 'https://peraturan.bpk.go.id/',
                        'label'   => 'JDIH BPK - UU No. 1 Tahun 2023 (KUHP)',
                ),
                array(
                        'topik'   => 'KUHAP & Hak Tersangka',
                        'kutipan' => 'Setiap warga negara yang berhadapan dengan proses peradilan pidana berhak atas informasi yang jelas, pendampingan hukum, serta perlakuan yang menjunjung asas praduga tak bersalah.',
                        'tokoh'   => 'Prof. Dr. Topo Santoso, S.H., M.H.',
                        'peran'   => 'Pakar Hukum Pidana & Hukum Acara Pidana',
                        'sumber'  => 'https://peraturan.bpk.go.id/',
                        'label'   => 'JDIH BPK - Regulasi Hukum Acara Pidana',
                ),
                array(
                        'topik'   => 'ITE & Pidana Khusus',
                        'kutipan' => 'Penafsiran delik informasi dan transaksi elektronik perlu berhati-hati dan berbasis bukti digital yang sah agar ruang berekspresi publik tidak tergerus.',
                        'tokoh'   => 'Dr. Chairul Huda, S.H., M.H.',
                        'peran'   => 'Ahli Hukum Pidana',
                        'sumber'  => 'https://peraturan.bpk.go.id/',
                        'label'   => 'JDIH BPK - UU ITE & Perubahan',
                ),
                array(
                        'topik'   => 'Bantuan Hukum',
                        'kutipan' => 'Akses terhadap bantuan hukum merupakan hak konstitusional pencari keadilan, khususnya bagi kelompok rentan dan masyarakat tidak mampu.',
                        'tokoh'   => 'LBH / Posbakum Peradilan',
                        'peran'   => 'Layanan Bantuan Hukum & Posbakum',
                        'sumber'  => 'https://www.mkri.id/',
                        'label'   => 'Mahkamah Konstitusi RI',
                ),
        );
}

add_action( 'admin_menu', 'mp_register_bantuan_admin_page' );
function mp_register_bantuan_admin_page() {
        add_menu_page(
                'Pengajuan Bantuan Hukum',
                'Pengajuan Bantuan',
                'manage_options',
                'mp-pengajuan-bantuan',
                'mp_render_bantuan_admin_page',
                'dashicons-shield',
                26
        );
}

function mp_render_bantuan_admin_page() {
        if ( ! current_user_can( 'manage_options' ) ) {
                return;
        }

        if ( isset( $_POST['mp_clear_bantuan'] ) && check_admin_referer( 'mp_clear_bantuan_action', 'mp_clear_bantuan_nonce' ) ) {
                delete_option( 'mp_bantuan_submissions' );
                echo '<div class="notice notice-success is-dismissible"><p>Seluruh data pengajuan bantuan telah dibersihkan.</p></div>';
        }

        $entries = get_option( 'mp_bantuan_submissions', array() );
        if ( ! is_array( $entries ) ) {
                $entries = array();
        }
        ?>
        <div class="wrap">
                <h1>Pengajuan Bantuan Hukum (MelekPidana)</h1>
                <p>Daftar kiriman dari formulir pada halaman <strong>Bantuan Hukum</strong> yang tersimpan di database WordPress.</p>

                <?php if ( ! empty( $entries ) ) : ?>
                        <form method="post" style="margin:12px 0;">
                                <?php wp_nonce_field( 'mp_clear_bantuan_action', 'mp_clear_bantuan_nonce' ); ?>
                                <button type="submit" name="mp_clear_bantuan" value="1" class="button button-secondary" onclick="return confirm('Hapus semua data pengajuan bantuan?');">Hapus Semua Data</button>
                        </form>
                <?php endif; ?>

                <table class="widefat striped">
                        <thead>
                                <tr>
                                        <th>Waktu</th>
                                        <th>Nama Lengkap</th>
                                        <th>Kontak / Email</th>
                                        <th>Topik</th>
                                        <th>Ringkasan Pesan</th>
                                </tr>
                        </thead>
                        <tbody>
                                <?php if ( ! empty( $entries ) ) : ?>
                                        <?php foreach ( $entries as $row ) : ?>
                                                <tr>
                                                        <td><?php echo esc_html( isset( $row['waktu'] ) ? $row['waktu'] : '-' ); ?></td>
                                                        <td><strong><?php echo esc_html( isset( $row['nama'] ) ? $row['nama'] : '-' ); ?></strong></td>
                                                        <td><?php echo esc_html( isset( $row['kontak'] ) ? $row['kontak'] : '-' ); ?></td>
                                                        <td><?php echo esc_html( isset( $row['topik'] ) ? $row['topik'] : '-' ); ?></td>
                                                        <td><?php echo esc_html( isset( $row['pesan'] ) ? $row['pesan'] : '-' ); ?></td>
                                                </tr>
                                        <?php endforeach; ?>
                                <?php else : ?>
                                        <tr>
                                                <td colspan="5">Belum ada data formulir yang masuk ke WordPress.</td>
                                        </tr>
                                <?php endif; ?>
                        </tbody>
                </table>
        </div>
        <?php
}
