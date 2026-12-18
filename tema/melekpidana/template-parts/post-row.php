<?php
$cats = get_the_category();
$i    = isset( $args['i'] ) ? (int) $args['i'] : 0;
?>
<article class="post-row" data-reveal style="--i:<?php echo (int) $i; ?>">
	<div class="post-row-main">
		<h3 class="post-row-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
		<p class="post-row-excerpt"><?php echo esc_html( wp_strip_all_tags( get_the_excerpt() ) ); ?></p>
		<p class="post-row-meta">
			<?php if ( $cats ) : ?>
				<span class="chip chip--static"><?php echo esc_html( $cats[0]->name ); ?></span>
			<?php endif; ?>
			<span>Diperbarui <time datetime="<?php echo esc_attr( get_the_modified_date( 'c' ) ); ?>"><?php echo esc_html( mp_modified() ); ?></time></span>
		</p>
	</div>
	<?php echo mp_icon( 'chevron', 'icon post-row-arrow', 22 ); // phpcs:ignore ?>
</article>
