<?php get_header(); ?>
<main id="main" class="wrap page-wrap">
	<header class="page-head">
		<h1 class="page-title">Hasil pencarian</h1>
		<p class="page-desc">
			<?php
			global $wp_query;
			printf(
				'%1$s tulisan ditemukan untuk &ldquo;%2$s&rdquo;.',
				esc_html( number_format_i18n( (int) $wp_query->found_posts ) ),
				esc_html( get_search_query() )
			);
			?>
		</p>
	</header>
	<?php get_search_form(); ?>
	<div class="post-list search-results">
		<?php
		if ( have_posts() ) :
			$n = 0;
			while ( have_posts() ) :
				the_post();
				get_template_part( 'template-parts/post-row', null, array( 'i' => $n++ ) );
			endwhile;
			the_posts_pagination( array( 'prev_text' => 'Sebelumnya', 'next_text' => 'Berikutnya' ) );
		else :
			?>
			<div class="empty-state">
				<p><strong>Belum ada tulisan untuk kata ini.</strong></p>
				<p>Coba kata yang lebih umum, misalnya &ldquo;penipuan&rdquo; atau &ldquo;hak tersangka&rdquo;, atau jelajahi <a href="<?php echo esc_url( home_url( '/#topik' ) ); ?>">semua topik</a>.</p>
				<p>Kalau kamu sedang menghadapi masalah hukum, lihat <a href="<?php echo esc_url( mp_page_url( 'bantuan-hukum' ) ); ?>">daftar bantuan hukum</a>.</p>
			</div>
		<?php endif; ?>
	</div>
</main>
<?php get_footer(); ?>
