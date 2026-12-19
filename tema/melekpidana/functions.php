<?php
/**
 * MelekPidana: tema buatan sendiri untuk situs edukasi hukum pidana.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'MP_DIR', get_template_directory() );
define( 'MP_URI', get_template_directory_uri() );

require_once MP_DIR . '/inc/icons.php';
require_once MP_DIR . '/inc/content-types.php';
require_once MP_DIR . '/inc/template-tags.php';
require_once MP_DIR . '/inc/setup-content.php';
require_once MP_DIR . '/inc/extras.php';
require_once MP_DIR . '/inc/chatbot.php';

add_action( 'after_setup_theme', function () {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'automatic-feed-links' );
	register_nav_menus(
		array(
			'primary' => 'Menu utama',
			'footer'  => 'Menu footer',
		)
	);
} );

add_action( 'wp_enqueue_scripts', function () {
	wp_enqueue_style(
		'mp-fonts',
		'https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,500..700;1,500..600&family=Literata:ital,opsz,wght@0,7..72,400..700;1,7..72,400..600&family=Plus+Jakarta+Sans:wght@400..700&display=swap',
		array(),
		null
	);
	wp_enqueue_style( 'mp-main', MP_URI . '/assets/css/main.css', array( 'mp-fonts' ), filemtime( MP_DIR . '/assets/css/main.css' ) );
	wp_enqueue_script( 'mp-motion', MP_URI . '/assets/js/motion.js', array(), filemtime( MP_DIR . '/assets/js/motion.js' ), array( 'in_footer' => true, 'strategy' => 'defer' ) );
	wp_enqueue_style( 'mp-design', MP_URI . '/assets/css/design.css', array( 'mp-main' ), filemtime( MP_DIR . '/assets/css/design.css' ) );
	wp_enqueue_script(
		'mp-main',
		MP_URI . '/assets/js/main.js',
		array(),
		filemtime( MP_DIR . '/assets/js/main.js' ),
		array(
			'in_footer' => true,
			'strategy'  => 'defer',
		)
	);
} );

add_filter( 'wp_resource_hints', function ( $urls, $relation ) {
	if ( 'preconnect' === $relation ) {
		$urls[] = 'https://fonts.googleapis.com';
		$urls[] = array(
			'href'        => 'https://fonts.gstatic.com',
			'crossorigin' => '',
		);
	}
	return $urls;
}, 10, 2 );

// Terapkan tema (terang/gelap) sebelum halaman digambar, supaya tidak berkedip.
add_action( 'wp_head', function () {
	?>
<script>(function(){var d=document.documentElement;d.classList.add('js');try{var t=localStorage.getItem('mp-theme');if(t!=='dark'&&t!=='light'){t=matchMedia('(prefers-color-scheme: dark)').matches?'dark':'light';}d.setAttribute('data-theme',t);}catch(e){d.setAttribute('data-theme','light');}})();</script>
	<?php
}, 1 );

add_filter( 'excerpt_length', function () {
	return 26;
} );
add_filter( 'excerpt_more', function () {
	return '…';
} );

// Item menu "#topik" selalu menuju bagian Topik di beranda, dari halaman mana pun.
add_filter( 'wp_nav_menu_objects', function ( $items ) {
	foreach ( $items as $item ) {
		if ( '#topik' === $item->url ) {
			$item->url = home_url( '/#topik' );
		}
	}
	return $items;
} );

// Gambar latar hero beranda (opsional) di Sesuaikan > Gambar Hero Beranda.
add_action( 'customize_register', function ( $wp ) {
	$wp->add_section( 'mp_hero', array( 'title' => 'Gambar Hero Beranda', 'priority' => 30 ) );
	$wp->add_setting( 'mp_hero_image', array( 'default' => '', 'sanitize_callback' => 'absint' ) );
	$wp->add_control(
		new WP_Customize_Media_Control(
			$wp,
			'mp_hero_image',
			array(
				'label'       => 'Gambar latar hero',
				'description' => 'Opsional. Pakai foto yang kamu punya haknya (misalnya gedung pengadilan). Bagian teks otomatis diberi lapisan gelap.',
				'section'     => 'mp_hero',
				'mime_type'   => 'image',
			)
		)
	);
} );

// Menu "Disclaimer" tidak ditampilkan di menu utama (halamannya tetap ada).
add_filter( 'wp_nav_menu_objects', function ( $items ) {
	foreach ( $items as $k => $item ) {
		if ( false !== strpos( untrailingslashit( (string) $item->url ), '/disclaimer' ) ) {
			unset( $items[ $k ] );
		}
	}
	return $items;
}, 20 );

// Judul tab browser memakai pemisah "|", bukan tanda pisah panjang.
add_filter( 'document_title_separator', function () {
	return '|';
} );

add_filter( 'body_class', function ( $classes ) {
	if ( function_exists( 'mp_is_local' ) && mp_is_local() ) {
		$classes[] = 'has-chat';
	}
	return $classes;
} );

add_action( 'wp_enqueue_scripts', function () {
    $dir = get_template_directory();
    $uri = get_template_directory_uri();

    if ( file_exists( $dir . '/assets/css/melekpidana-gold-rag.css' ) ) {
        wp_enqueue_style(
            'melekpidana-gold-rag',
            $uri . '/assets/css/melekpidana-gold-rag.css',
            array(),
            filemtime( $dir . '/assets/css/melekpidana-gold-rag.css' )
        );
    }

    if ( file_exists( $dir . '/assets/js/melekpidana-rag-ui.js' ) ) {
        wp_enqueue_script(
            'melekpidana-rag-ui',
            $uri . '/assets/js/melekpidana-rag-ui.js',
            array(),
            filemtime( $dir . '/assets/js/melekpidana-rag-ui.js' ),
            true
        );
    }
}, 25 );

// Beranda selalu paling kiri di menu utama (tanpa skrip penyusun ulang).
add_filter( 'wp_nav_menu_items', function ( $items, $args ) {
	if ( isset( $args->theme_location ) && 'primary' === $args->theme_location && false === stripos( $items, '>Beranda<' ) ) {
		$on     = is_front_page();
		$items = '<li class="menu-item' . ( $on ? ' current-menu-item' : '' ) . '"><a href="' . esc_url( home_url( '/' ) ) . '"' . ( $on ? ' aria-current="page"' : '' ) . '>Beranda</a></li>' . $items;
	}
	return $items;
}, 10, 2 );

require_once get_template_directory() . '/inc/pengaduan.php';

// Dua bahasa manual (Indonesia/Inggris), tanpa terjemahan otomatis.
require_once get_template_directory() . '/inc/i18n.php';
