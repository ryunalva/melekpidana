<?php get_header(); ?>
<main id="main" class="wrap page-wrap">
	<header class="page-head">
		<h1 class="page-title">Tulisan</h1>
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
			echo '<p class="empty">Belum ada tulisan.</p>';
		endif;
		?>
	</div>
</main>
<?php get_footer(); ?>
