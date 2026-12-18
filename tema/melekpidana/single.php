<?php
get_header();
while ( have_posts() ) :
	the_post();
	$ringkas = get_post_meta( get_the_ID(), 'mp_ringkas', true );
	$dasar   = mp_lines( get_post_meta( get_the_ID(), 'mp_dasar_hukum', true ) );
	$sumber  = mp_lines( get_post_meta( get_the_ID(), 'mp_sumber', true ) );
	$cats    = get_the_category();
	?>
<div id="read-progress" aria-hidden="true"></div>
<main id="main" class="wrap page-wrap">
	<article class="article-grid">

		<header class="article-head">
			<p class="crumbs">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>">Beranda</a> /
				<?php if ( $cats ) : ?>
					<a href="<?php echo esc_url( get_category_link( $cats[0]->term_id ) ); ?>"><?php echo esc_html( $cats[0]->name ); ?></a>
				<?php endif; ?>
			</p>
			<h1 class="page-title"><?php the_title(); ?></h1>
			<p class="article-meta">
				<span>Diperbarui <time datetime="<?php echo esc_attr( get_the_modified_date( 'c' ) ); ?>"><?php echo esc_html( mp_modified() ); ?></time></span>
				<button class="btn btn--ghost btn--small copy-btn" type="button" data-copy="<?php echo esc_url( get_permalink() ); ?>">
					<?php echo mp_icon( 'copy', 'icon i-copy', 18 ) . mp_icon( 'check', 'icon i-done', 18 ); // phpcs:ignore ?>
					<span>Salin tautan</span>
				</button>
			</p>
		</header>

		<nav class="toc" id="toc" aria-label="Daftar isi"><p class="toc-title">Di halaman ini</p></nav>

		<div class="article-body">
			<?php if ( $ringkas || $dasar ) : ?>
				<aside class="legal-box">
					<?php if ( $ringkas ) : ?>
						<h2 class="box-title">Intinya</h2>
						<p><?php echo esc_html( $ringkas ); ?></p>
					<?php endif; ?>
					<?php if ( $dasar ) : ?>
						<h2 class="box-title">Dasar hukum</h2>
						<ul>
							<?php foreach ( $dasar as $line ) : ?>
								<li><?php echo esc_html( $line ); ?></li>
							<?php endforeach; ?>
						</ul>
					<?php endif; ?>
				</aside>
			<?php endif; ?>

			<div class="prose" data-toc><?php the_content(); ?></div>

			<?php if ( $sumber ) : ?>
				<section class="sources">
					<h2 class="box-title">Sumber dan rujukan</h2>
					<ul>
						<?php foreach ( $sumber as $line ) : ?>
							<li>
								<?php
								if ( preg_match( '#^https?://\S+$#i', $line ) ) {
									echo '<a href="' . esc_url( $line ) . '" target="_blank" rel="noopener">' . esc_html( $line ) . '</a>';
								} else {
									echo esc_html( $line );
								}
								?>
							</li>
						<?php endforeach; ?>
					</ul>
				</section>
			<?php endif; ?>

			<?php
			if ( $cats ) {
				$experts = new WP_Query(
					array(
						'post_type'      => 'pendapat_ahli',
						'posts_per_page' => 3,
						'tax_query'      => array(
							array(
								'taxonomy' => 'category',
								'field'    => 'term_id',
								'terms'    => wp_list_pluck( $cats, 'term_id' ),
							),
						),
					)
				);
				if ( $experts->have_posts() ) :
					?>
					<section class="experts">
						<h2 class="box-title">Kata para ahli</h2>
						<div class="quotes">
							<?php
							while ( $experts->have_posts() ) :
								$experts->the_post();
								echo mp_quote_card( get_the_ID() ); // phpcs:ignore
							endwhile;
							?>
						</div>
					</section>
					<?php
					wp_reset_postdata();
				endif;
			}
			?>

		</div>

	</article>
</main>
<?php endwhile; ?>
<?php get_footer(); ?>
