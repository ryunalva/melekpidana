<?php
/**
 * Dua bahasa (Indonesia / Inggris) tanpa terjemahan otomatis.
 *
 * Semua terjemahan ditulis manual di inc/i18n-en.txt, satu baris per teks:
 *     teks Indonesia | teks Inggris
 * Saat pengunjung memilih EN, halaman dirender seperti biasa lalu teksnya diganti
 * sesuai kamus. Teks yang belum ada di kamus tetap berbahasa Indonesia.
 * Pilihan bahasa disimpan di cookie mp_lang (?lang=en atau ?lang=id).
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** Bahasa aktif: 'id' atau 'en'. */
function mp_i18n_lang() {
	static $lang = null;
	if ( null !== $lang ) {
		return $lang;
	}
	$lang = 'id';
	if ( isset( $_GET['lang'] ) && in_array( $_GET['lang'], array( 'id', 'en' ), true ) ) {
		$lang = $_GET['lang'];
	} elseif ( isset( $_COOKIE['mp_lang'] ) && 'en' === $_COOKIE['mp_lang'] ) {
		$lang = 'en';
	}
	return $lang;
}

/** Simpan pilihan bahasa di cookie. */
add_action( 'init', function () {
	if ( is_admin() || headers_sent() ) {
		return;
	}
	if ( isset( $_GET['lang'] ) && in_array( $_GET['lang'], array( 'id', 'en' ), true ) ) {
		setcookie( 'mp_lang', $_GET['lang'], time() + 365 * 24 * 3600, '/' );
		$_COOKIE['mp_lang'] = $_GET['lang'];
	}
} );

/** Normalisasi teks untuk pencocokan: dekode entitas, rapikan spasi. */
function mp_i18n_key( $s ) {
	$s = html_entity_decode( (string) $s, ENT_QUOTES | ENT_HTML5, 'UTF-8' );
	$s = preg_replace( '/[\s\x{00A0}\x{202F}]+/u', ' ', $s );
	return trim( (string) $s );
}

/** Muat kamus dari inc/i18n-en.txt. */
function mp_i18n_dict() {
	static $dict = null;
	if ( null !== $dict ) {
		return $dict;
	}
	$dict = array();
	$file = get_template_directory() . '/inc/i18n-en.txt';
	if ( ! is_readable( $file ) ) {
		return $dict;
	}
	$lines = file( $file, FILE_IGNORE_NEW_LINES );
	if ( ! $lines ) {
		return $dict;
	}
	foreach ( $lines as $n => $line ) {
		$line = rtrim( $line, "\r" );
		if ( 0 === $n ) {
			$line = preg_replace( '/^\xEF\xBB\xBF/', '', $line );
		}
		if ( '' === trim( $line ) || '#' === $line[0] ) {
			continue;
		}
		$pos = strpos( $line, ' | ' );
		if ( false === $pos ) {
			continue;
		}
		$id = mp_i18n_key( substr( $line, 0, $pos ) );
		$en = trim( substr( $line, $pos + 3 ) );
		if ( '' !== $id && '' !== $en ) {
			$dict[ $id ] = $en;
		}
	}
	return $dict;
}

/** Cari terjemahan satu potong teks. Mengembalikan null kalau tidak ada. */
function mp_i18n_lookup( $raw, $dict ) {
	$key = mp_i18n_key( $raw );
	if ( '' === $key ) {
		return null;
	}
	if ( isset( $dict[ $key ] ) ) {
		return $dict[ $key ];
	}
	// Aturan umum untuk teks yang berubah-ubah.
	if ( preg_match( '/^(\d+) tulisan$/u', $key, $m ) ) {
		return $m[1] . ( 1 === (int) $m[1] ? ' article' : ' articles' );
	}
	$bulan = array(
		'Januari' => 'January', 'Februari' => 'February', 'Maret' => 'March', 'April' => 'April',
		'Mei' => 'May', 'Juni' => 'June', 'Juli' => 'July', 'Agustus' => 'August',
		'September' => 'September', 'Oktober' => 'October', 'November' => 'November', 'Desember' => 'December',
	);
	if ( preg_match( '/^(\d{1,2}) (' . implode( '|', array_keys( $bulan ) ) . ') (\d{4})$/u', $key, $m ) ) {
		return $bulan[ $m[2] ] . ' ' . (int) $m[1] . ', ' . $m[3];
	}
	return null;
}

/** Ganti teks di antara tag. */
function mp_i18n_translate_text( $text, $dict ) {
	if ( '' === trim( $text ) ) {
		return $text;
	}
	if ( ! preg_match( '/^(\s*)(.*?)(\s*)$/su', $text, $m ) ) {
		return $text;
	}
	$en = mp_i18n_lookup( $m[2], $dict );
	if ( null === $en ) {
		return $text;
	}
	return $m[1] . htmlspecialchars( $en, ENT_NOQUOTES, 'UTF-8', false ) . $m[3];
}

/** Ganti atribut yang tampil ke pengunjung (placeholder, title, aria-label, alt, tombol kirim). */
function mp_i18n_translate_tag( $tag, $dict ) {
	return preg_replace_callback(
		'/(?<![\w-])(placeholder|title|aria-label|alt|content|value)=(["\'])(.*?)\2/is',
		function ( $m ) use ( $tag, $dict ) {
			$attr = strtolower( $m[1] );
			if ( 'content' === $attr && ! preg_match( '/<meta\b[^>]*\b(?:name|property)=["\'](?:description|og:description|og:title|twitter:title|twitter:description)["\']/i', $tag ) ) {
				return $m[0];
			}
			if ( 'value' === $attr && ! preg_match( '/<(?:input|button)\b[^>]*\btype=["\'](?:submit|button)["\']/i', $tag ) ) {
				return $m[0];
			}
			$en = mp_i18n_lookup( $m[3], $dict );
			if ( null === $en ) {
				return $m[0];
			}
			return $m[1] . '=' . $m[2] . htmlspecialchars( $en, ENT_QUOTES, 'UTF-8', false ) . $m[2];
		},
		$tag
	);
}

/** Terjemahkan seluruh HTML halaman. */
function mp_i18n_translate_html( $html ) {
	$dict = mp_i18n_dict();
	if ( ! $dict ) {
		return $html;
	}
	$parts = preg_split(
		'#(<script\b.*?</script>|<style\b.*?</style>|<!--.*?-->|<[^>]+>)#is',
		$html,
		-1,
		PREG_SPLIT_DELIM_CAPTURE
	);
	if ( false === $parts ) {
		return $html;
	}
	$out = '';
	foreach ( $parts as $i => $p ) {
		if ( $i % 2 ) {
			if ( '<' === ( $p[0] ?? '' ) && ! preg_match( '/^<(?:script|style|!--)/i', $p ) ) {
				$p = mp_i18n_translate_tag( $p, $dict );
			}
			$out .= $p;
		} else {
			$out .= mp_i18n_translate_text( $p, $dict );
		}
	}
	return $out;
}

/**
 * Pemilih bahasa: memakai markup dan CSS bawaan tema (.lang, .lang-btn, .lang-menu di extras.css),
 * jadi tampilannya sama dengan sebelumnya. Dipanggil dari mp_language_slot() di inc/extras.php.
 * Perilakunya ditangani skrip kecil di bawah (atribut data-mp-lang), bukan extras.js.
 */
function mp_i18n_language_slot() {
	$cur   = mp_i18n_lang();
	$names = array( 'id' => 'Indonesia', 'en' => 'English' );
	$label = ( 'en' === $cur ) ? 'Choose language' : 'Pilih bahasa';
	$list  = ( 'en' === $cur ) ? 'Languages' : 'Bahasa';
	?>
<div class="lang notranslate" translate="no" data-mp-lang>
	<button class="lang-btn" type="button" aria-haspopup="listbox" aria-expanded="false" aria-controls="lang-menu" aria-label="<?php echo esc_attr( $label ); ?>">
		<?php echo function_exists( 'mp_icon' ) ? mp_icon( 'globe', 'icon', 18 ) : ''; // phpcs:ignore ?>
		<span class="lang-cur"><?php echo esc_html( strtoupper( $cur ) ); ?></span>
	</button>
	<ul class="lang-menu" id="lang-menu" role="listbox" aria-label="<?php echo esc_attr( $list ); ?>" hidden>
		<?php foreach ( $names as $code => $name ) : ?>
			<li role="option" tabindex="-1" data-mp-code="<?php echo esc_attr( $code ); ?>" data-href="<?php echo esc_url( add_query_arg( 'lang', $code ) ); ?>" aria-selected="<?php echo $code === $cur ? 'true' : 'false'; ?>"><?php echo esc_html( $name ); ?></li>
		<?php endforeach; ?>
	</ul>
</div>
<script>
(function () {
	var box = document.querySelector('[data-mp-lang]');
	if (!box) { return; }
	var btn = box.querySelector('.lang-btn');
	var menu = box.querySelector('.lang-menu');
	var items = [].slice.call(menu.querySelectorAll('[data-mp-code]'));
	function open(on) {
		menu.hidden = !on;
		btn.setAttribute('aria-expanded', on ? 'true' : 'false');
		if (on) { var s = menu.querySelector('[aria-selected="true"]') || items[0]; if (s) { s.focus(); } }
	}
	btn.addEventListener('click', function (e) { e.stopPropagation(); open(menu.hidden); });
	items.forEach(function (li, i) {
		function go() { window.location.href = li.getAttribute('data-href'); }
		li.addEventListener('click', go);
		li.addEventListener('keydown', function (e) {
			if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); go(); }
			else if (e.key === 'ArrowDown') { e.preventDefault(); items[(i + 1) % items.length].focus(); }
			else if (e.key === 'ArrowUp') { e.preventDefault(); items[(i - 1 + items.length) % items.length].focus(); }
		});
	});
	document.addEventListener('click', function (e) { if (!box.contains(e.target)) { open(false); } });
	document.addEventListener('keydown', function (e) { if (e.key === 'Escape' && !menu.hidden) { open(false); btn.focus(); } });
})();
</script>
	<?php
}

/** Cadangan: kalau slot tema tidak dipakai, sisipkan pemilih sederhana di header. */
function mp_i18n_fallback_switcher_html() {
	$cur = mp_i18n_lang();
	$css = '.mp-lang{display:flex;justify-content:flex-end;gap:6px;padding:6px 16px;font:600 12px/1 system-ui,sans-serif}'
		. '.mp-lang a{padding:6px 10px;border:1px solid currentColor;border-radius:999px;color:inherit;text-decoration:none;opacity:.6}'
		. '.mp-lang a[aria-current="true"]{opacity:1;border-width:2px}';
	return '<style>' . $css . '</style><div class="mp-lang notranslate" translate="no" role="group" aria-label="Language">'
		. '<a href="' . esc_url( add_query_arg( 'lang', 'id' ) ) . '" lang="id"' . ( 'id' === $cur ? ' aria-current="true"' : '' ) . '>ID</a>'
		. '<a href="' . esc_url( add_query_arg( 'lang', 'en' ) ) . '" lang="en"' . ( 'en' === $cur ? ' aria-current="true"' : '' ) . '>EN</a></div>';
}

/** Callback buffer: terjemahkan (bila EN) lalu sisipkan pemilih bahasa. */
function mp_i18n_buffer( $html ) {
	if ( '' === $html || false === stripos( $html, '</body>' ) ) {
		return $html;
	}
	$result = $html;
	if ( 'en' === mp_i18n_lang() ) {
		$result = mp_i18n_translate_html( $result );
		$result = preg_replace( '/(<html\b[^>]*?\blang=")[^"]*(")/i', '${1}en${2}', $result, 1 );
	}
	if ( false !== strpos( $result, 'data-mp-lang' ) ) {
		return $result;
	}
	$switcher = mp_i18n_fallback_switcher_html();
	$pos      = stripos( $result, '</header>' );
	if ( false !== $pos ) {
		return substr_replace( $result, $switcher, $pos, 0 );
	}
	if ( preg_match( '/<body\b[^>]*>/i', $result, $m, PREG_OFFSET_CAPTURE ) ) {
		return substr_replace( $result, $switcher, $m[0][1] + strlen( $m[0][0] ), 0 );
	}
	return $result;
}

add_action( 'template_redirect', function () {
	if ( is_admin() || is_feed() || is_robots() || is_embed() || wp_doing_ajax() || ( defined( 'REST_REQUEST' ) && REST_REQUEST ) ) {
		return;
	}
	ob_start( 'mp_i18n_buffer' );
}, 0 );
