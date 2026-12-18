<?php get_header(); ?>
<main id="main" class="wrap page-wrap">
	<?php while ( have_posts() ) : the_post(); ?>
		<header class="page-head">
			<p class="crumbs"><a href="<?php echo esc_url( home_url( '/pendapat-ahli/' ) ); ?>">Pendapat Ahli</a></p>
			<h1 class="page-title"><?php the_title(); ?></h1>
		</header>
		<div class="quotes quotes--single"><?php echo mp_quote_card( get_the_ID() ); // phpcs:ignore ?></div>
	<?php endwhile; ?>
</main>
<?php get_footer(); ?>
