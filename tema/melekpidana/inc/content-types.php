<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** Jenis konten "Pendapat Ahli": kutipan singkat + identitas ahli + sumber yang bisa dicek. */
add_action( 'init', function () {
	register_post_type(
		'pendapat_ahli',
		array(
			'labels'       => array(
				'name'               => 'Pendapat Ahli',
				'singular_name'      => 'Pendapat Ahli',
				'menu_name'          => 'Pendapat Ahli',
				'all_items'          => 'Semua Pendapat Ahli',
				'add_new'            => 'Tambah Baru',
				'add_new_item'       => 'Tambah Pendapat Ahli',
				'edit_item'          => 'Ubah Pendapat Ahli',
				'view_item'          => 'Lihat Pendapat Ahli',
				'search_items'       => 'Cari Pendapat Ahli',
				'not_found'          => 'Belum ada pendapat ahli',
				'not_found_in_trash' => 'Tidak ada di tong sampah',
			),
			'public'       => true,
			'has_archive'  => 'pendapat-ahli',
			'rewrite'      => array( 'slug' => 'pendapat-ahli' ),
			'menu_icon'    => 'dashicons-format-quote',
			'menu_position' => 6,
			'supports'     => array( 'title', 'editor', 'revisions' ),
			'taxonomies'   => array( 'category' ),
			'show_in_rest' => true,
		)
	);
} );

add_action( 'add_meta_boxes', function () {
	add_meta_box( 'mp_ahli', 'Identitas ahli dan sumber', 'mp_box_ahli', 'pendapat_ahli', 'normal', 'high' );
	add_meta_box( 'mp_artikel', 'Ringkasan, dasar hukum, dan sumber', 'mp_box_artikel', 'post', 'normal', 'high' );
} );

function mp_field( $key, $label, $post_id, $type = 'text', $help = '' ) {
	$value = get_post_meta( $post_id, $key, true );
	echo '<p style="margin:0 0 14px"><label for="' . esc_attr( $key ) . '" style="display:block;font-weight:600;margin-bottom:4px">' . esc_html( $label ) . '</label>';
	if ( 'textarea' === $type ) {
		echo '<textarea id="' . esc_attr( $key ) . '" name="' . esc_attr( $key ) . '" rows="4" style="width:100%">' . esc_textarea( $value ) . '</textarea>';
	} else {
		echo '<input type="' . esc_attr( $type ) . '" id="' . esc_attr( $key ) . '" name="' . esc_attr( $key ) . '" value="' . esc_attr( $value ) . '" style="width:100%">';
	}
	if ( $help ) {
		echo '<span style="display:block;color:#666;margin-top:3px">' . esc_html( $help ) . '</span>';
	}
	echo '</p>';
}

function mp_box_ahli( $post ) {
	wp_nonce_field( 'mp_save_meta', 'mp_meta_nonce' );
	echo '<p style="color:#555;margin-top:0">Isi kolom "Konten" di atas dengan <strong>kutipan singkat</strong> saja, dan selalu cantumkan sumbernya di bawah ini. Pastikan kutipan benar-benar berasal dari sumber tersebut.</p>';
	mp_field( 'mp_ahli_nama', 'Nama ahli', $post->ID );
	mp_field( 'mp_ahli_jabatan', 'Jabatan atau latar belakang', $post->ID, 'text', 'Contoh: Guru Besar Hukum Pidana, Universitas ...' );
	mp_field( 'mp_sumber_judul', 'Judul sumber (artikel, jurnal, wawancara)', $post->ID );
	mp_field( 'mp_sumber_url', 'Tautan sumber', $post->ID, 'url', 'Tautan harus bisa dibuka pembaca untuk memeriksa kutipan.' );
	mp_field( 'mp_sumber_tanggal', 'Tanggal terbit sumber', $post->ID, 'text', 'Contoh: 12 Maret 2026' );
}

function mp_box_artikel( $post ) {
	wp_nonce_field( 'mp_save_meta', 'mp_meta_nonce' );
	mp_field( 'mp_ringkas', 'Intinya (2 sampai 3 kalimat, bahasa sehari-hari)', $post->ID, 'textarea' );
	mp_field( 'mp_dasar_hukum', 'Dasar hukum (satu per baris)', $post->ID, 'textarea', 'Contoh: UU No. 1 Tahun 2023 tentang KUHP, Pasal ... Tulis pasal dari aturan yang berlaku sekarang.' );
	mp_field( 'mp_sumber', 'Sumber dan rujukan (satu per baris)', $post->ID, 'textarea', 'Naskah resmi, putusan, jurnal, atau berita yang kamu pakai.' );
}

function mp_save_meta( $post_id ) {
	if ( ! isset( $_POST['mp_meta_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['mp_meta_nonce'] ) ), 'mp_save_meta' ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}
	foreach ( array( 'mp_ahli_nama', 'mp_ahli_jabatan', 'mp_sumber_judul', 'mp_sumber_tanggal' ) as $key ) {
		if ( isset( $_POST[ $key ] ) ) {
			update_post_meta( $post_id, $key, sanitize_text_field( wp_unslash( $_POST[ $key ] ) ) );
		}
	}
	if ( isset( $_POST['mp_sumber_url'] ) ) {
		update_post_meta( $post_id, 'mp_sumber_url', esc_url_raw( wp_unslash( $_POST['mp_sumber_url'] ) ) );
	}
	foreach ( array( 'mp_ringkas', 'mp_dasar_hukum', 'mp_sumber' ) as $key ) {
		if ( isset( $_POST[ $key ] ) ) {
			update_post_meta( $post_id, $key, sanitize_textarea_field( wp_unslash( $_POST[ $key ] ) ) );
		}
	}
}
add_action( 'save_post_pendapat_ahli', 'mp_save_meta' );
add_action( 'save_post_post', 'mp_save_meta' );

/** Muat ulang aturan permalink sekali, supaya /pendapat-ahli/ tidak 404 di instalasi baru. */
add_action( 'init', function () {
    if ( get_option( 'mp_rewrite_version' ) !== '2' ) {
        flush_rewrite_rules( false );
        update_option( 'mp_rewrite_version', '2' );
    }
}, 99 );