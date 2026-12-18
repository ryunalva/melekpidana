<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<meta name="color-scheme" content="light dark">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link" href="#main">Lewati ke konten</a>

<?php $mp_local = function_exists( 'mp_is_local' ) && mp_is_local(); ?>
<header class="site-header" id="site-header">
	<div class="wrap bar">
		<a class="brand" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>, ke beranda">
			<?php echo mp_logo_mark(); // phpcs:ignore ?>
			<span class="brand-name notranslate" translate="no"><?php bloginfo( 'name' ); ?></span>
		</a>

		<nav class="primary-nav" id="primary-nav" aria-label="Menu utama">
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'primary',
					'container'      => false,
					'menu_class'     => 'menu',
					'depth'          => 1,
					'fallback_cb'    => 'mp_fallback_menu',
				)
			);
			?>
			<span class="nav-ind" aria-hidden="true"></span>
		</nav>

		<div class="tools">
			<?php mp_language_slot(); ?>
			<button class="tool" id="search-toggle" type="button" aria-expanded="false" aria-controls="search-panel" aria-label="Buka pencarian"><?php echo mp_icon( 'search' ); // phpcs:ignore ?></button>
			<button class="tool theme-toggle" id="theme-toggle" type="button" aria-pressed="false" aria-label="Ganti ke mode gelap"><?php echo mp_icon( 'moon', 'i-moon' ) . mp_icon( 'sun', 'i-sun' ); // phpcs:ignore ?></button>
			<?php if ( $mp_local ) : ?>
				<button class="btn btn--gold btn--small hd-cta" type="button" data-open-chat>Tanya kasusmu</button>
			<?php else : ?>
				<a class="btn btn--gold btn--small hd-cta" href="<?php echo esc_url( mp_page_url( 'bantuan-hukum' ) ); ?>">Cari bantuan</a>
			<?php endif; ?>
			<button class="tool nav-toggle" id="nav-toggle" type="button" aria-expanded="false" aria-controls="primary-nav" aria-label="Buka menu"><?php echo mp_icon( 'menu', 'i-menu' ) . mp_icon( 'close', 'i-close' ); // phpcs:ignore ?></button>
		</div>
	</div>

	<div class="mega" id="mega" aria-label="Topik pidana">
		<div class="wrap mega-inner">
			<div class="mega-intro">
				<p class="eyebrow"><span>Jelajahi</span></p>
				<h2>Topik pidana</h2>
				<p>Pilih satu topik untuk membaca aturan, hak, dan langkah yang bisa diambil.</p>
				<a class="hero-link" href="<?php echo esc_url( home_url( '/#jalur' ) ); ?>">Pidana atau perdata?</a>
			</div>
			<div class="mega-grid">
				<?php foreach ( mp_topics( 8 ) as $cat ) : ?>
					<a class="mega-link" href="<?php echo esc_url( get_category_link( $cat->term_id ) ); ?>">
						<?php echo mp_icon( mp_topic_icon( $cat->slug ), 'icon', 22 ); // phpcs:ignore ?>
						<span><?php echo esc_html( $cat->name ); ?></span>
						<em><?php echo (int) $cat->count; ?></em>
					</a>
				<?php endforeach; ?>
			</div>
		</div>
	</div>

	<div class="search-panel" id="search-panel">
		<div><div class="wrap"><?php get_search_form(); ?></div></div>
	</div>
	<div class="hd-progress" aria-hidden="true"><i></i></div>
</header>
