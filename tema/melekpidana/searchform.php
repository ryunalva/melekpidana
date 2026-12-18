<?php $uid = wp_unique_id( 'cari-' ); ?>
<form role="search" method="get" class="searchform" action="<?php echo esc_url( home_url( '/' ) ); ?>">
	<?php echo mp_icon( 'search', 'icon searchform-icon', 20 ); // phpcs:ignore ?>
	<label class="screen-reader-text" for="<?php echo esc_attr( $uid ); ?>">Cari tulisan</label>
	<input type="search" id="<?php echo esc_attr( $uid ); ?>" name="s" value="<?php echo esc_attr( get_search_query() ); ?>" placeholder="Cari pasal, istilah, atau situasimu" autocomplete="off">
	<button class="btn" type="submit">Cari</button>
</form>
