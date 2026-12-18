<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function mp_icon_paths() {
	return array(
		'search'  => '<circle cx="11" cy="11" r="7"/><path d="M21 21l-4.3-4.3"/>',
		'sun'     => '<circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M4.9 4.9l1.4 1.4M17.7 17.7l1.4 1.4M2 12h2M20 12h2M6.3 17.7l-1.4 1.4M19.1 4.9l-1.4 1.4"/>',
		'moon'    => '<path d="M21 12.8A9 9 0 1 1 11.2 3a7 7 0 0 0 9.8 9.8z"/>',
		'menu'    => '<path d="M4 7h16M4 12h16M4 17h16"/>',
		'close'   => '<path d="M6 6l12 12M18 6L6 18"/>',
		'copy'    => '<rect x="9" y="9" width="11" height="11" rx="2"/><path d="M5 15V6a2 2 0 0 1 2-2h9"/>',
		'arrow-up' => '<path d="M12 19V5M5 12l7-7 7 7"/>',
		'plus'    => '<path d="M12 5v14M5 12h14"/>',
		'pause'   => '<path d="M9 5v14M15 5v14"/>',
		'play'    => '<path d="M8 5l11 7-11 7z"/>',
		'swords'  => '<path d="M4 4l12 12M13 19l6-6M16 16l3.5 3.5"/><path d="M20 4L8 16M11 19l-6-6M8 16l-3.5 3.5"/><circle cx="20.5" cy="20.5" r="1"/><circle cx="3.5" cy="20.5" r="1"/>',
		'globe'   => '<circle cx="12" cy="12" r="9"/><path d="M3 12h18M12 3c3 3.2 3 14.8 0 18M12 3c-3 3.2-3 14.8 0 18"/>',
		'check'   => '<path d="M5 12.5l4.5 4.5L19 7"/>',
		'chevron' => '<path d="M9 6l6 6-6 6"/>',
		'scale'   => '<path d="M12 3v18M7 21h10M5 7h14M5 7l-3 7a3 3 0 0 0 6 0zM19 7l-3 7a3 3 0 0 0 6 0z"/>',
		'shield'  => '<path d="M12 3l8 3v6c0 5-3.5 8-8 9-4.5-1-8-4-8-9V6z"/><path d="M9 12l2 2 4-4"/>',
		'lock'    => '<rect x="5" y="11" width="14" height="9" rx="2"/><path d="M8 11V8a4 4 0 0 1 8 0v3"/>',
		'chat'    => '<path d="M4 5h16v11H9l-5 4z"/>',
		'pill'    => '<path d="M10.5 20.5a5 5 0 0 1-7-7l10-10a5 5 0 0 1 7 7z"/><path d="M8.5 8.5l7 7"/>',
		'user'    => '<circle cx="12" cy="8" r="4"/><path d="M4 21a8 8 0 0 1 16 0"/>',
		'file'    => '<path d="M7 3h7l5 5v13H7z"/><path d="M14 3v5h5M10 13h6M10 17h6"/>',
		'help'    => '<circle cx="12" cy="12" r="9"/><path d="M9.5 9.5a2.5 2.5 0 1 1 3.5 2.3c-.6.3-1 .9-1 1.6M12 17h.01"/>',
	);
}

/** Ikon garis (stroke) yang bisa "digambar ulang" saat di-hover. */
function mp_icon( $name, $class = 'icon', $size = 24 ) {
	$paths = mp_icon_paths();
	if ( ! isset( $paths[ $name ] ) ) {
		$name = 'scale';
	}
	$inner = preg_replace( '/<(path|circle|rect) /', '<$1 pathLength="1" ', $paths[ $name ] );
	return '<svg class="' . esc_attr( $class ) . '" width="' . (int) $size . '" height="' . (int) $size . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">' . $inner . '</svg>';
}

/** Pilih ikon topik dari slug kategori. */
function mp_topic_icon( $slug ) {
	$map = array(
		'penipu'    => 'shield',
		'curi'      => 'lock',
		'copet'     => 'lock',
		'begal'     => 'lock',
		'aniaya'    => 'user',
		'kekerasan' => 'user',
		'nama-baik' => 'chat',
		'ite'       => 'chat',
		'narkotika' => 'pill',
		'narkoba'   => 'pill',
		'hak'       => 'scale',
		'tersangka' => 'scale',
		'korban'    => 'scale',
	);
	foreach ( $map as $needle => $icon ) {
		if ( false !== strpos( $slug, $needle ) ) {
			return $icon;
		}
	}
	return 'file';
}

function mp_logo_mark() {
	return '<svg class="logo-mark" width="38" height="38" viewBox="0 0 32 32" aria-hidden="true" focusable="false"><path d="M4.5 28.5V14.5a11.5 11.5 0 0 1 23 0v14M2.5 28.5h27" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/><path class="lm-eye" d="M9 17.5c2.4-3.4 11.6-3.4 14 0-2.4 3.4-11.6 3.4-14 0Z" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round"/><circle class="lm-iris" cx="16" cy="17.5" r="2.3" fill="var(--gold, var(--accent))"/></svg>';
}

/** Ilustrasi mata hero: membuka saat dimuat, pupil mengikuti kursor, berkedip saat diklik. */
function mp_eye() {
	ob_start();
	?>
<svg class="eye" viewBox="-70 -50 500 320" role="img" aria-label="Ilustrasi mata yang terbuka di depan dua pedang bersilang, melambangkan hukum yang ditegakkan dengan terang">
	<defs>
		<clipPath id="eye-clip"><path d="M12 110C70 28 290 28 348 110C290 192 70 192 12 110Z"/></clipPath>
	</defs>
	<g class="eye-swords" aria-hidden="true">
		<g transform="rotate(-48 180 110)"><g class="sw"><path d="M180 -48L187 -12V196H173V-12Z"/><path class="sw-fuller" d="M180 -28V188"/><path d="M146 204Q180 190 214 204V212Q180 198 146 212Z"/><rect x="177" y="212" width="6" height="26" rx="2"/><circle cx="180" cy="246" r="7"/></g></g>
		<g transform="rotate(48 180 110)"><g class="sw"><path d="M180 -48L187 -12V196H173V-12Z"/><path class="sw-fuller" d="M180 -28V188"/><path d="M146 204Q180 190 214 204V212Q180 198 146 212Z"/><rect x="177" y="212" width="6" height="26" rx="2"/><circle cx="180" cy="246" r="7"/></g></g>
	</g>
	<g class="eye-lids">
		<path class="eye-shape" d="M12 110C70 28 290 28 348 110C290 192 70 192 12 110Z"/>
		<g clip-path="url(#eye-clip)">
			<g class="eye-iris">
				<circle class="iris" cx="180" cy="110" r="54"/>
				<circle class="iris-ring" cx="180" cy="110" r="38"/>
				<circle class="pupil" cx="180" cy="110" r="22"/>
				<circle class="glint" cx="194" cy="96" r="7"/>
			</g>
		</g>
	</g>
</svg>
	<?php
	return ob_get_clean();
}
