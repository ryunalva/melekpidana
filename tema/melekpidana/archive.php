<?php get_header(); ?>
<main id="main" class="wrap page-wrap">
	<header class="page-head">
		<p class="crumbs"><a href="<?php echo esc_url( home_url( '/' ) ); ?>">Beranda</a> / <span>Topik</span></p>
		<h1 class="page-title"><?php echo esc_html( ( is_category() || is_tag() || is_tax() ) ? single_term_title( '', false ) : wp_strip_all_tags( get_the_archive_title() ) ); ?></h1>
		<?php if ( get_the_archive_description() ) : ?>
			<div class="page-desc"><?php echo wp_kses_post( get_the_archive_description() ); ?></div>
		<?php endif; ?>
	</header>
	<div class="post-list">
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
			<p class="empty">Belum ada tulisan di sini. Lihat <a href="<?php echo esc_url( home_url( '/#topik' ) ); ?>">topik lainnya</a>.</p>
		<?php endif; ?>
	</div>
</main>
<?php get_footer(); ?>
