<?php
get_header();

$exclude = array();
foreach ( array( 'umum', 'panduan' ) as $slug ) {
	$t = get_term_by( 'slug', $slug, 'category' );
	if ( $t ) {
		$exclude[] = $t->term_id;
	}
}
$topics = get_categories( array( 'hide_empty' => false, 'exclude' => $exclude, 'orderby' => 'name' ) );

$situations = array(
	array( 'Saya dipanggil polisi', 'dipanggil polisi', 'file' ),
	array( 'Saya korban penipuan online', 'penipuan', 'shield' ),
	array( 'Saya dituduh mencemarkan nama baik', 'pencemaran nama baik', 'chat' ),
	array( 'Saya ingin tahu hak tersangka', 'hak tersangka', 'scale' ),
);
?>
<main id="main">

	<?php
	$hero_id  = (int) get_theme_mod( 'mp_hero_image' );
	$hero_url = $hero_id ? wp_get_attachment_image_url( $hero_id, 'full' ) : '';
	$local    = function_exists( 'mp_is_local' ) && mp_is_local();
	?>
	<section class="hero<?php echo $hero_url ? ' hero--image' : ''; ?>"<?php echo $hero_url ? ' style="--hero-img:url(' . esc_url( $hero_url ) . ')"' : ''; // phpcs:ignore ?>>
		<div class="wrap hero-grid">
			<div class="hero-copy" data-hero role="region" aria-roledescription="carousel" aria-label="Sorotan">
				<div class="hero-slides">
					<div class="hero-slide is-active" data-slide aria-roledescription="slide" aria-label="1 dari 3">
						<p class="eyebrow"><span>Literasi hukum pidana</span></p>
						<h1 class="hero-title">Paham pasal,<br>tahu hakmu.</h1>
						<p class="hero-lead">Penjelasan hukum pidana Indonesia dalam bahasa sehari-hari, lengkap dengan pasal dan sumbernya.</p>
					</div>
					<div class="hero-slide" data-slide aria-roledescription="slide" aria-label="2 dari 3" aria-hidden="true">
						<p class="eyebrow"><span>Pidana dan perdata</span></p>
						<div class="hero-title" role="heading" aria-level="2">Kenali jalurnya<br>sebelum melangkah.</div>
						<p class="hero-lead">Setiap perkara punya aturan dan prosedur sendiri. Mulai dari gambaran umumnya.</p>
						<a class="hero-link" href="#jalur" tabindex="-1">Lihat perbedaannya</a>
					</div>
					<div class="hero-slide" data-slide aria-roledescription="slide" aria-label="3 dari 3" aria-hidden="true">
						<p class="eyebrow"><span>Bantuan hukum</span></p>
						<div class="hero-title" role="heading" aria-level="2">Kamu tidak harus<br>menghadapinya sendiri.</div>
						<p class="hero-lead">Lembaga bantuan hukum dan kantor hukum bisa mendampingi. Temukan lewat peta.</p>
						<a class="hero-link" href="<?php echo esc_url( mp_page_url( 'bantuan-hukum' ) ); ?>" tabindex="-1">Buka peta</a>
					</div>
				</div>
				<form class="ask" role="search" action="<?php echo esc_url( home_url( '/' ) ); ?>" method="get">
					<label class="screen-reader-text" for="ask-q">Ceritakan kasus yang kamu hadapi</label>
					<textarea id="ask-q" name="s" rows="1" maxlength="1000" placeholder="Ceritakan singkat kasus yang kamu hadapi"></textarea>
					<button class="ask-go" type="submit" aria-label="<?php echo $local ? 'Tanya asisten' : 'Cari'; ?>"><?php echo mp_icon( 'arrow-up', 'icon', 20 ); // phpcs:ignore ?></button>
				</form>
				<p class="ask-hint"><?php echo $local ? 'Dijawab asisten dari pasal di dokumen hukum yang tersedia.' : 'Mencari di tulisan dan pasal yang sudah dimuat.'; ?></p>
				<div class="ask-chips">
					<?php foreach ( $situations as $s ) : ?>
						<a class="ask-chip" data-ask="<?php echo esc_attr( $s[0] ); ?>" href="<?php echo esc_url( add_query_arg( 's', rawurlencode( $s[1] ), home_url( '/' ) ) ); ?>"><?php echo esc_html( $s[0] ); ?></a>
					<?php endforeach; ?>
				</div>
				<div class="hero-ctrl">
					<span class="hero-count" aria-hidden="true"><b data-cur>01</b><i></i>03</span>
					<button class="hero-btn hero-prev" type="button" data-prev aria-label="Sorotan sebelumnya"><?php echo mp_icon( 'chevron', 'icon', 18 ); // phpcs:ignore ?></button>
					<button class="hero-btn" type="button" data-next aria-label="Sorotan berikutnya"><?php echo mp_icon( 'chevron', 'icon', 18 ); // phpcs:ignore ?></button>
					<button class="hero-btn hero-pause" type="button" data-pause aria-pressed="false" aria-label="Jeda pergantian sorotan"><?php echo mp_icon( 'pause', 'icon i-pause', 18 ) . mp_icon( 'play', 'icon i-play', 18 ); // phpcs:ignore ?></button>
					<span class="hero-bar" aria-hidden="true"><i></i></span>
				</div>
			</div>
			<div class="hero-art" aria-hidden="false">
				<?php echo mp_eye(); // phpcs:ignore ?>
			</div>
		</div>
	</section>

	<section class="section" id="jalur">
		<div class="wrap">
			<p class="eyebrow eyebrow--ink"><span>Memahami jalurnya</span></p>
			<h2 class="section-title">Pidana atau perdata?</h2>
			<p class="section-lead">Satu peristiwa bisa masuk salah satunya, atau keduanya sekaligus. Mengenali jalurnya membantu kamu tahu ke mana melangkah.</p>
			<div class="paths">
				<article class="path" data-reveal>
					<span class="path-no" aria-hidden="true">01</span>
					<h3>Pidana</h3>
					<p>Perbuatan yang dilarang undang-undang dan diancam sanksi pidana. Perkaranya ditangani aparat penegak hukum, yaitu kepolisian, kejaksaan, dan pengadilan, atas nama kepentingan umum. Hasilnya dapat berupa pidana penjara, denda, atau pidana lain.</p>
					<p class="path-eg"><strong>Contoh</strong> Penipuan · Pencurian · Penganiayaan · Pencemaran nama baik</p>
					<p class="path-ref"><strong>Rujukan</strong> KUHP dan KUHAP</p>
				</article>
				<article class="path" data-reveal style="--i:1">
					<span class="path-no" aria-hidden="true">02</span>
					<h3>Perdata</h3>
					<p>Sengketa antara orang atau badan hukum tentang hak dan kewajiban. Pihak yang dirugikan mengajukan gugatan ke pengadilan, lalu hakim memutus siapa yang benar. Hasilnya biasanya ganti rugi atau perintah memenuhi kewajiban.</p>
					<p class="path-eg"><strong>Contoh</strong> Ingkar janji · Utang piutang · Sengketa tanah · Warisan</p>
					<p class="path-ref"><strong>Rujukan</strong> KUH Perdata dan hukum acara perdata</p>
				</article>
			</div>
			<p class="paths-note">Penipuan, misalnya, dapat dilaporkan sebagai perkara pidana dan sekaligus digugat ganti rugi secara perdata. Situs ini berfokus pada pidana; untuk perdata kami memberi gambaran umum.</p>
			<p class="paths-cta">
				<?php if ( $local ) : ?>
					<button class="btn" type="button" data-open-chat>Ceritakan kasusmu</button>
				<?php endif; ?>
				<a class="btn btn--ghost" href="<?php echo esc_url( mp_page_url( 'bantuan-hukum' ) ); ?>">Cari bantuan hukum</a>
			</p>
		</div>
	</section>

	<section class="section section--alt">
		<div class="wrap">
			<p class="eyebrow eyebrow--ink"><span>Situasi umum</span></p>
			<h2 class="section-title">Mulai dari situasimu</h2>
			<p class="section-lead">Pilih yang paling mirip dengan keadaanmu. Kami carikan tulisan yang relevan.</p>
			<div class="situations">
				<?php foreach ( $situations as $n => $s ) : ?>
					<a class="situation" data-reveal style="--i:<?php echo (int) $n; ?>" href="<?php echo esc_url( add_query_arg( 's', rawurlencode( $s[1] ), home_url( '/' ) ) ); ?>">
						<span class="icon-wrap"><?php echo mp_icon( $s[2], 'icon', 22 ); // phpcs:ignore ?></span>
						<span class="situation-text"><?php echo esc_html( $s[0] ); ?></span>
						<?php echo mp_icon( 'chevron', 'icon situation-arrow', 20 ); // phpcs:ignore ?>
					</a>
				<?php endforeach; ?>
			</div>
		</div>
	</section>

	<section class="section" id="topik">
		<div class="wrap">
			<p class="eyebrow eyebrow--ink"><span>Topik</span></p>
			<h2 class="section-title">Topik pidana</h2>
			<p class="section-lead">Tiap topik menjelaskan aturan, hak, dan langkah yang bisa kamu ambil.</p>
			<div class="topics">
				<?php foreach ( $topics as $n => $cat ) : ?>
					<a class="topic" data-reveal style="--i:<?php echo (int) $n; ?>" href="<?php echo esc_url( get_category_link( $cat->term_id ) ); ?>">
						<span class="icon-wrap"><?php echo mp_icon( mp_topic_icon( $cat->slug ), 'icon', 26 ); // phpcs:ignore ?></span>
						<span class="topic-name"><?php echo esc_html( $cat->name ); ?></span>
						<span class="topic-count"><?php echo $cat->count ? esc_html( $cat->count . ' tulisan' ) : 'Belum ada tulisan'; ?></span>
					</a>
				<?php endforeach; ?>
				<?php if ( ! $topics ) : ?>
					<p class="empty">Belum ada topik. Tambahkan kategori di dasbor, di menu Pos &rsaquo; Kategori.</p>
				<?php endif; ?>
			</div>
		</div>
	</section>

	<section class="section section--alt">
		<div class="wrap split">
			<div>
				<h2 class="section-title">Tulisan terbaru</h2>
				<p class="section-lead">Setiap tulisan mencantumkan tanggal pembaruan, karena aturan bisa berubah.</p>
			</div>
			<div class="post-list">
				<?php
				$latest = new WP_Query( array( 'posts_per_page' => 4, 'ignore_sticky_posts' => true ) );
				if ( $latest->have_posts() ) :
					$n = 0;
					while ( $latest->have_posts() ) :
						$latest->the_post();
						get_template_part( 'template-parts/post-row', null, array( 'i' => $n++ ) );
					endwhile;
					wp_reset_postdata();
				else :
					?>
					<p class="empty">Belum ada tulisan.
						<?php if ( current_user_can( 'edit_posts' ) ) : ?>
							<a href="<?php echo esc_url( admin_url( 'post-new.php' ) ); ?>">Tulis yang pertama</a>.
						<?php endif; ?>
					</p>
				<?php endif; ?>
			</div>
		</div>
	</section>

	<section class="section" id="pendapat-ahli">
                <div class="wrap">
                        <h2 class="section-title">Kata para ahli</h2>
                        <p class="section-lead">Kutipan singkat, selalu dengan nama, latar belakang, dan tautan sumber yang bisa kamu periksa.</p>
                        <?php
                        $experts = new WP_Query( array( 'post_type' => 'pendapat_ahli', 'posts_per_page' => 3 ) );
                        if ( $experts->have_posts() ) :
                                echo '<div class="quotes">';
                                while ( $experts->have_posts() ) :
                                        $experts->the_post();
                                        echo mp_quote_card( get_the_ID() ); // phpcs:ignore
                                endwhile;
                                echo '</div>';
                                wp_reset_postdata();
                        else :
                                $fallback = function_exists( 'mp_fallback_experts' ) ? array_slice( mp_fallback_experts(), 0, 3 ) : array();
                                if ( ! empty( $fallback ) ) :
                                        echo '<div class="quotes">';
                                        foreach ( $fallback as $item ) :
                                                echo '<article class="quote-card" style="padding:1.15rem;border:1px solid rgba(255,213,87,.25);border-radius:12px;">';
                                                echo '<p style="font-size:.8rem;color:#ffd557;margin:0 0 .45rem;font-weight:600;">' . esc_html( $item['topik'] ) . '</p>';
                                                echo '<blockquote style="margin:0 0 .75rem;">&ldquo;' . esc_html( $item['kutipan'] ) . '&rdquo;</blockquote>';
                                                echo '<p style="margin:0 0 .25rem;"><strong>' . esc_html( $item['tokoh'] ) . '</strong>, <span>' . esc_html( $item['peran'] ) . '</span></p>';
                                                echo '<p style="margin:0;font-size:.85rem;"><a href="' . esc_url( $item['sumber'] ) . '" target="_blank" rel="noopener noreferrer">' . esc_html( $item['label'] ) . '</a></p>';
                                                echo '</article>';
                                        endforeach;
                                        echo '</div>';
                                endif;
                        endif;
                        ?>
                        <p class="more" style="margin-top:1.25rem;"><a class="btn btn--ghost" href="<?php echo esc_url( home_url( '/pendapat-ahli/' ) ); ?>">Lihat semua pendapat ahli</a></p>
                </div>
        </section>

	<section class="section section--alt">
		<div class="wrap faq-wrap">
			<h2 class="section-title">Tentang situs ini</h2>
			<div class="faq">
				<details>
					<summary>Apakah ini nasihat hukum?</summary>
					<div class="answer"><p>Bukan. Isinya informasi umum untuk edukasi. Untuk masalah yang sedang kamu hadapi, temui advokat atau lembaga bantuan hukum.</p></div>
				</details>
				<details>
					<summary>Aturan mana yang dipakai?</summary>
					<div class="answer"><p>KUHP baru (UU 1/2023), KUHAP baru (UU 20/2025), dan UU 1/2026, yang berlaku sejak 2 Januari 2026. Perbuatan sebelum tanggal itu perlu dilihat waktu kejadiannya.</p></div>
				</details>
				<details>
					<summary>Bagaimana saya tahu kutipan ahli itu benar?</summary>
					<div class="answer"><p>Setiap kutipan menyertakan nama, latar belakang, dan tautan sumbernya. Klik tautan itu untuk membaca konteks lengkapnya.</p></div>
				</details>
			</div>
		</div>
	</section>

	<section class="band">
		<div class="wrap band-inner">
			<div>
				<p class="eyebrow"><span>Langkah berikutnya</span></p>
				<h2>Butuh pendamping hukum?</h2>
				<p>Lihat lembaga bantuan hukum dan kantor hukum di peta, lalu periksa rating dan ulasannya sebelum menghubungi.</p>
			</div>
			<a class="btn btn--gold" href="<?php echo esc_url( mp_page_url( 'bantuan-hukum' ) ); ?>">Buka peta bantuan hukum</a>
		</div>
	</section>

</main>
<?php get_footer(); ?>
