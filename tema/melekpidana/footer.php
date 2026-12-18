<?php
$mp_topics = function_exists( 'mp_topics' ) ? mp_topics( 8 ) : array();
$mp_local  = function_exists( 'mp_is_local' ) && mp_is_local();
?>
<footer class="site-footer">
        <div class="wrap footer-top">
                <div class="footer-brand">
                        <a class="brand" href="<?php echo esc_url( home_url( '/' ) ); ?>">
                                <?php echo mp_logo_mark(); // phpcs:ignore ?>
                                <span class="brand-name notranslate" translate="no"><?php bloginfo( 'name' ); ?></span>
                        </a>
                        <p>Edukasi hukum pidana Indonesia dalam bahasa sehari-hari, lengkap dengan pasal dan sumbernya.</p>
                        <?php if ( $mp_local ) : ?>
                                <button class="btn btn--gold btn--small" type="button" data-open-chat>Tanya kasusmu</button>
                        <?php else : ?>
                                <a class="btn btn--gold btn--small" href="<?php echo esc_url( mp_page_url( 'bantuan-hukum' ) ); ?>">Cari bantuan hukum</a>
                        <?php endif; ?>
                </div>

                <nav class="footer-col" aria-labelledby="fh-jelajah">
                        <h2 id="fh-jelajah">Jelajahi</h2>
                        <?php
                        if ( has_nav_menu( 'footer' ) ) {
                                wp_nav_menu( array( 'theme_location' => 'footer', 'container' => false, 'menu_class' => '', 'depth' => 1 ) );
                        } else {
                                ?>
                                <ul>
                                        <li><a href="<?php echo esc_url( home_url( '/' ) ); ?>">Beranda</a></li>
                                        <li><a href="<?php echo esc_url( mp_page_url( 'dasar-hukum' ) ); ?>">Dasar hukum</a></li>
                                        <li><a href="<?php echo esc_url( home_url( '/pendapat-ahli/' ) ); ?>">Pendapat ahli</a></li>
                                        <li><a href="<?php echo esc_url( mp_page_url( 'tentang' ) ); ?>">Tentang</a></li>
                                </ul>
                        <?php } ?>
                </nav>

                <?php if ( $mp_topics ) : ?>
                <nav class="footer-col" aria-labelledby="fh-topik">
                        <h2 id="fh-topik">Topik</h2>
                        <ul>
                                <?php foreach ( $mp_topics as $cat ) : ?>
                                        <li><a href="<?php echo esc_url( get_category_link( $cat->term_id ) ); ?>"><?php echo esc_html( $cat->name ); ?></a></li>
                                <?php endforeach; ?>
                        </ul>
                </nav>
                <?php endif; ?>

                <nav class="footer-col" aria-labelledby="fh-bantuan">
                        <h2 id="fh-bantuan">Bantuan</h2>
                        <ul>
                                <li><a href="<?php echo esc_url( mp_page_url( 'bantuan-hukum' ) ); ?>">Bantuan hukum</a></li>
                                <li><a href="<?php echo esc_url( home_url( '/#jalur' ) ); ?>">Pidana atau perdata</a></li>
                                <li><a href="<?php echo esc_url( home_url( '/#topik' ) ); ?>">Semua topik</a></li>
                        </ul>
                </nav>
        </div>
        <div class="wrap footer-orn" aria-hidden="true"><i></i><?php echo mp_icon( 'swords', 'icon', 24 ); // phpcs:ignore ?><i></i></div>
        <div class="wrap footer-base">
                <small>&copy; <?php echo esc_html( wp_date( 'Y' ) ); ?> <?php bloginfo( 'name' ); ?></small>
                <a href="<?php echo esc_url( home_url( '/' ) ); ?>">Beranda</a>
                <button class="footer-top-btn" type="button" data-to-top>Kembali ke atas <?php echo mp_icon( 'arrow-up', 'icon', 16 ); // phpcs:ignore ?></button>
        </div>
</footer>

<button class="to-top" type="button" aria-label="Kembali ke atas" data-to-top><?php echo mp_icon( 'arrow-up', 'icon', 20 ); // phpcs:ignore ?></button>
<div class="toast" id="toast" role="status" aria-live="polite"></div>
<?php wp_footer(); ?>
</body>
</html>