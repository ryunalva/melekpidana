<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Saat tema diaktifkan pertama kali: siapkan kategori topik, halaman utama, menu, dan tautan permanen.
 * Tidak membuat isi hukum apa pun. Artikel dan kutipan ahli ditulis sendiri lewat dasbor.
 */

function mp_blk_p( $html ) {
	return "<!-- wp:paragraph -->\n<p>" . $html . "</p>\n<!-- /wp:paragraph -->\n\n";
}
function mp_blk_h2( $text ) {
	return "<!-- wp:heading -->\n<h2 class=\"wp-block-heading\">" . $text . "</h2>\n<!-- /wp:heading -->\n\n";
}
function mp_blk_ul( $items ) {
	$out = "<!-- wp:list -->\n<ul class=\"wp-block-list\">";
	foreach ( $items as $item ) {
		$out .= "<!-- wp:list-item -->\n<li>" . $item . "</li>\n<!-- /wp:list-item -->";
	}
	return $out . "</ul>\n<!-- /wp:list -->\n\n";
}

function mp_seed_pages_content() {
	$dasar  = mp_blk_p( 'Sejak <strong>2 Januari 2026</strong>, hukum pidana Indonesia berjalan dengan tiga aturan utama berikut.' );
	$dasar .= mp_blk_ul(
		array(
			'<strong>UU No. 1 Tahun 2023</strong> tentang Kitab Undang-Undang Hukum Pidana (KUHP): mengatur perbuatan apa yang dilarang dan ancaman pidananya.',
			'<strong>UU No. 20 Tahun 2025</strong> tentang Kitab Undang-Undang Hukum Acara Pidana (KUHAP): mengatur cara perkara pidana diproses, dari penyelidikan sampai pengadilan.',
			'<strong>UU No. 1 Tahun 2026</strong> tentang Penyesuaian Pidana: menyesuaikan ancaman pidana di berbagai undang-undang dengan KUHP baru.',
		)
	);
	$dasar .= mp_blk_h2( 'Bagaimana dengan perbuatan sebelum 2 Januari 2026?' );
	$dasar .= mp_blk_p( 'Perbuatan yang terjadi sebelum tanggal itu perlu dilihat waktu kejadiannya. Karena itu, setiap tulisan di situs ini menyebut aturan yang dipakai dan tanggal terakhir diperbarui.' );
	$dasar .= mp_blk_h2( 'Landasan dari UUD 1945' );
	$dasar .= mp_blk_p( 'UUD 1945 bukan tempat aturan pidana, tetapi menjadi landasannya. Pasal 1 ayat (3) menyatakan Indonesia adalah negara hukum, dan Pasal 28D ayat (1) menjamin kepastian hukum yang adil serta perlakuan yang sama di hadapan hukum.' );

	$bantuan  = mp_blk_p( 'Kalau kamu sedang menghadapi masalah hukum, jangan hanya mengandalkan situs ini. Beberapa tempat untuk mulai mencari pendampingan:' );
	$bantuan .= mp_blk_ul(
		array(
			'<strong>Pos Bantuan Hukum (Posbakum)</strong> di pengadilan: layanan konsultasi dasar tanpa biaya.',
			'<strong>Organisasi Bantuan Hukum (OBH)</strong> yang terakreditasi: Badan Pembinaan Hukum Nasional (BPHN) menyediakan daftarnya, sesuai UU No. 16 Tahun 2011 tentang Bantuan Hukum.',
			'<strong>Lembaga Bantuan Hukum (LBH)</strong> di kotamu, termasuk LBH kampus dan klinik hukum fakultas hukum.',
			'<strong>Lembaga Perlindungan Saksi dan Korban (LPSK)</strong> untuk saksi dan korban yang butuh perlindungan.',
		)
	);
	$bantuan .= mp_blk_p( 'Cari situs resmi masing-masing lembaga untuk kontak terbaru, dan pastikan alamat dan nomor yang kamu hubungi benar.' );

	$tentang  = mp_blk_p( 'MelekPidana adalah situs edukasi hukum pidana Indonesia. "Melek" berarti mata terbuka: tujuannya membantu siapa saja memahami pasal, hak, dan prosesnya dalam bahasa sehari-hari.' );
	$tentang .= mp_blk_p( 'Setiap tulisan mencantumkan dasar hukum, sumber, dan tanggal terakhir diperbarui. Kutipan pendapat ahli selalu disertai nama, latar belakang, dan tautan sumber agar bisa diperiksa sendiri.' );

	$disclaimer  = mp_blk_p( 'Isi situs ini bersifat <strong>informasi umum untuk edukasi</strong>, bukan nasihat hukum, dan tidak menciptakan hubungan antara advokat dan klien.' );
	$disclaimer .= mp_blk_ul(
		array(
			'Aturan bisa berubah dan setiap kasus punya fakta yang berbeda. Periksa selalu naskah resmi peraturan yang berlaku.',
			'Untuk masalah hukum yang nyata, konsultasikan dengan advokat atau lembaga bantuan hukum.',
			'Kutipan pendapat ahli adalah milik penulis aslinya dan dicantumkan lengkap dengan sumbernya.',
			'Kalau kamu menemukan kekeliruan, kabari kami agar segera diperbaiki.',
		)
	);

	return array(
		'beranda'       => array( 'Beranda', '' ),
		'dasar-hukum'   => array( 'Dasar Hukum', $dasar ),
		'bantuan-hukum' => array( 'Bantuan Hukum', $bantuan ),
		'tentang'       => array( 'Tentang', $tentang ),
		'disclaimer'    => array( 'Disclaimer', $disclaimer ),
	);
}

function mp_seed_site() {
	if ( get_option( 'mp_seeded' ) ) {
		return;
	}

	// Kategori: ubah "Tak Berkategori" menjadi "Umum", lalu tambah topik.
	$default = get_term( 1, 'category' );
	if ( $default && ! is_wp_error( $default ) && in_array( $default->slug, array( 'uncategorized', 'tak-berkategori' ), true ) ) {
		wp_update_term( 1, 'category', array( 'name' => 'Umum', 'slug' => 'umum' ) );
	}
	$topics = array( 'Penipuan', 'Pencurian', 'Penganiayaan', 'Pencemaran Nama Baik', 'Narkotika', 'Hak Tersangka dan Korban', 'Panduan' );
	foreach ( $topics as $name ) {
		if ( ! term_exists( $name, 'category' ) ) {
			wp_insert_term( $name, 'category' );
		}
	}

	// Halaman.
	$ids = array();
	foreach ( mp_seed_pages_content() as $slug => $data ) {
		$existing = get_page_by_path( $slug );
		if ( $existing ) {
			$ids[ $slug ] = $existing->ID;
			continue;
		}
		$id = wp_insert_post(
			array(
				'post_type'    => 'page',
				'post_status'  => 'publish',
				'post_title'   => $data[0],
				'post_name'    => $slug,
				'post_content' => $data[1],
			)
		);
		if ( $id && ! is_wp_error( $id ) ) {
			$ids[ $slug ] = $id;
		}
	}
	if ( ! empty( $ids['beranda'] ) ) {
		update_option( 'show_on_front', 'page' );
		update_option( 'page_on_front', $ids['beranda'] );
	}

	// Hapus konten contoh bawaan WordPress.
	foreach ( array( 'sample-page', 'laman-contoh' ) as $slug ) {
		$sample = get_page_by_path( $slug );
		if ( $sample ) {
			wp_delete_post( $sample->ID, true );
		}
	}
	foreach ( array( 'hello-world', 'halo-dunia' ) as $slug ) {
		$found = get_posts( array( 'name' => $slug, 'post_type' => 'post', 'post_status' => 'any', 'numberposts' => 1 ) );
		if ( $found ) {
			wp_delete_post( $found[0]->ID, true );
		}
	}

	// Slogan.
	$desc = (string) get_option( 'blogdescription' );
	if ( '' === $desc || false !== stripos( $desc, 'weblog' ) || false !== stripos( $desc, 'wordpress' ) ) {
		update_option( 'blogdescription', 'Paham pasal, tahu hakmu.' );
	}

	// Menu. Memakai tipe item bawaan WordPress (halaman, kategori, arsip) supaya tautan
	// ikut menyesuaikan saat situs dipindah dari localhost ke domain hosting.
	$locations = get_theme_mod( 'nav_menu_locations', array() );
	$panduan   = get_term_by( 'slug', 'panduan', 'category' );

	$page_item = function ( $slug, $label ) use ( $ids ) {
		if ( empty( $ids[ $slug ] ) ) {
			return null;
		}
		return array(
			'menu-item-title'     => $label,
			'menu-item-type'      => 'post_type',
			'menu-item-object'    => 'page',
			'menu-item-object-id' => $ids[ $slug ],
			'menu-item-status'    => 'publish',
		);
	};

	if ( empty( $locations['primary'] ) ) {
		$menu_id = wp_create_nav_menu( 'Menu utama' );
		if ( ! is_wp_error( $menu_id ) ) {
			$items = array(
				$page_item( 'dasar-hukum', 'Dasar Hukum' ),
				array(
					'menu-item-title'  => 'Topik',
					'menu-item-type'   => 'custom',
					'menu-item-url'    => '#topik',
					'menu-item-status' => 'publish',
				),
				array(
					'menu-item-title'  => 'Pendapat Ahli',
					'menu-item-type'   => 'post_type_archive',
					'menu-item-object' => 'pendapat_ahli',
					'menu-item-status' => 'publish',
				),
				$panduan ? array(
					'menu-item-title'     => 'Panduan',
					'menu-item-type'      => 'taxonomy',
					'menu-item-object'    => 'category',
					'menu-item-object-id' => $panduan->term_id,
					'menu-item-status'    => 'publish',
				) : null,
				$page_item( 'bantuan-hukum', 'Bantuan Hukum' ),
			);
			foreach ( array_filter( $items ) as $item ) {
				wp_update_nav_menu_item( $menu_id, 0, $item );
			}
			$locations['primary'] = $menu_id;
		}
	}
	if ( empty( $locations['footer'] ) ) {
		$footer_id = wp_create_nav_menu( 'Menu footer' );
		if ( ! is_wp_error( $footer_id ) ) {
			foreach ( array_filter( array( $page_item( 'tentang', 'Tentang' ), $page_item( 'disclaimer', 'Disclaimer' ), $page_item( 'bantuan-hukum', 'Bantuan Hukum' ) ) ) as $item ) {
				wp_update_nav_menu_item( $footer_id, 0, $item );
			}
			$locations['footer'] = $footer_id;
		}
	}
	set_theme_mod( 'nav_menu_locations', $locations );

	// Tautan permanen: nama pos.
	if ( ! get_option( 'permalink_structure' ) ) {
		global $wp_rewrite;
		$wp_rewrite->set_permalink_structure( '/%postname%/' );
		flush_rewrite_rules( true );
	}

	update_option( 'mp_seeded', 1 );
}
add_action( 'after_switch_theme', 'mp_seed_site' );
