<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** Pecah teks multi-baris menjadi array baris yang tidak kosong. */
function mp_lines( $text ) {
	if ( ! is_string( $text ) || '' === trim( $text ) ) {
		return array();
	}
	return array_values( array_filter( array_map( 'trim', preg_split( '/\R/', $text ) ) ) );
}

/** URL halaman berdasarkan slug, dengan cadangan jika halaman belum ada. */
function mp_page_url( $slug ) {
	$page = get_page_by_path( $slug );
	return $page ? get_permalink( $page ) : home_url( '/' . $slug . '/' );
}

function mp_modified( $format = 'j F Y' ) {
	return get_the_modified_date( $format );
}

/** Menu cadangan bila menu utama belum diatur di dasbor. */
function mp_fallback_menu() {
	echo '<ul class="menu">';
	echo '<li><a href="' . esc_url( mp_page_url( 'dasar-hukum' ) ) . '">Dasar Hukum</a></li>';
	echo '<li><a href="' . esc_url( home_url( '/#topik' ) ) . '">Topik</a></li>';
	echo '<li><a href="' . esc_url( home_url( '/pendapat-ahli/' ) ) . '">Pendapat Ahli</a></li>';
	echo '<li><a href="' . esc_url( mp_page_url( 'bantuan-hukum' ) ) . '">Bantuan Hukum</a></li>';
	echo '</ul>';
}

/** Kartu kutipan ahli beserta sumbernya. */
function mp_quote_card( $post_id ) {
	$nama    = get_post_meta( $post_id, 'mp_ahli_nama', true );
	$jabatan = get_post_meta( $post_id, 'mp_ahli_jabatan', true );
	$judul   = get_post_meta( $post_id, 'mp_sumber_judul', true );
	$url     = get_post_meta( $post_id, 'mp_sumber_url', true );
	$tanggal = get_post_meta( $post_id, 'mp_sumber_tanggal', true );
	ob_start();
	?>
<figure class="quote">
	<blockquote><?php echo wp_kses_post( apply_filters( 'the_content', get_post_field( 'post_content', $post_id ) ) ); ?></blockquote>
	<figcaption>
		<?php if ( $nama ) : ?>
			<strong class="quote-name"><?php echo esc_html( $nama ); ?></strong>
		<?php endif; ?>
		<?php if ( $jabatan ) : ?>
			<span class="quote-role"><?php echo esc_html( $jabatan ); ?></span>
		<?php endif; ?>
		<?php if ( $judul ) : ?>
			<span class="quote-source">
				Sumber:
				<?php if ( $url ) : ?>
					<a href="<?php echo esc_url( $url ); ?>" target="_blank" rel="noopener"><?php echo esc_html( $judul ); ?></a>
				<?php else : ?>
					<?php echo esc_html( $judul ); ?>
				<?php endif; ?>
				<?php echo $tanggal ? '(' . esc_html( $tanggal ) . ')' : ''; ?>
			</span>
		<?php endif; ?>
	</figcaption>
</figure>
	<?php
	return ob_get_clean();
}
