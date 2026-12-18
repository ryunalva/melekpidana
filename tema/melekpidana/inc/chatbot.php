<?php
/**
 * Chatbot RAG: HANYA aktif di lokal (localhost, 127.0.0.1, *.test, *.local).
 * Di hosting/online, widget tidak muncul dan endpoint tidak terdaftar.
 * Paksa lewat wp-config.php: define( 'MELEKPIDANA_CHATBOT', true ); atau false.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function mp_is_local() {
	if ( defined( 'MELEKPIDANA_CHATBOT' ) ) {
		return (bool) MELEKPIDANA_CHATBOT;
	}
	$host = strtolower( (string) wp_parse_url( home_url(), PHP_URL_HOST ) );
	if ( in_array( $host, array( 'localhost', '127.0.0.1', '::1', '[::1]' ), true ) ) {
		return true;
	}
	foreach ( array( '.test', '.local', '.localhost' ) as $suffix ) {
		if ( substr( $host, -strlen( $suffix ) ) === $suffix ) {
			return true;
		}
	}
	return false;
}

add_action( 'rest_api_init', function () {
	if ( ! mp_is_local() ) {
		return;
	}
	register_rest_route(
		'melekpidana/v1',
		'/chat',
		array(
			'methods'             => 'POST',
			'callback'            => 'mp_chat_proxy',
			'permission_callback' => '__return_true',
		)
	);
} );

function mp_chat_proxy( WP_REST_Request $req ) {
	$q = trim( wp_strip_all_tags( (string) $req->get_param( 'question' ) ) );
	$n = function_exists( 'mb_strlen' ) ? mb_strlen( $q ) : strlen( $q );
	if ( $n < 3 || $n > 1000 ) {
		return new WP_REST_Response( array( 'error' => 'Pertanyaan harus 3 sampai 1000 karakter.' ), 400 );
	}
	$lang = strtolower( substr( sanitize_text_field( (string) $req->get_param( 'lang' ) ), 0, 2 ) );
	$url  = apply_filters( 'mp_chatbot_url', 'http://127.0.0.1:8000/chat' );

	@set_time_limit( 230 ); // phpcs:ignore
	$res = wp_remote_post(
		$url,
		array(
			'timeout' => 200,
			'headers' => array( 'Content-Type' => 'application/json' ),
			'body'    => wp_json_encode( array( 'question' => $q, 'lang' => $lang ) ),
		)
	);
	if ( is_wp_error( $res ) ) {
		return new WP_REST_Response( array( 'error' => 'Backend chatbot belum menyala. Jalankan start.bat di folder rag-melekpidana, lalu coba lagi.' ), 503 );
	}
	$code = (int) wp_remote_retrieve_response_code( $res );
	$data = json_decode( wp_remote_retrieve_body( $res ), true );
	if ( 200 !== $code || ! is_array( $data ) ) {
		$msg = ( is_array( $data ) && ! empty( $data['detail'] ) && is_string( $data['detail'] ) ) ? $data['detail'] : 'Chatbot sedang bermasalah. Coba lagi sebentar.';
		return new WP_REST_Response( array( 'error' => $msg ), $code >= 400 ? $code : 502 );
	}
	return new WP_REST_Response(
		array(
			'answer'     => isset( $data['answer'] ) ? (string) $data['answer'] : '',
			'sources'    => isset( $data['sources'] ) && is_array( $data['sources'] ) ? $data['sources'] : array(),
			'disclaimer' => isset( $data['disclaimer'] ) ? (string) $data['disclaimer'] : '',
		),
		200
	);
}

add_action( 'wp_enqueue_scripts', function () {
	if ( ! mp_is_local() ) {
		return;
	}
	wp_enqueue_style( 'mp-chatbot', MP_URI . '/assets/css/chatbot.css', array( 'mp-design' ), filemtime( MP_DIR . '/assets/css/chatbot.css' ) );
	wp_enqueue_script( 'mp-chatbot', MP_URI . '/assets/js/chatbot.js', array(), filemtime( MP_DIR . '/assets/js/chatbot.js' ), array( 'in_footer' => true, 'strategy' => 'defer' ) );
	wp_localize_script( 'mp-chatbot', 'mpChat', array( 'url' => esc_url_raw( rest_url( 'melekpidana/v1/chat' ) ) ) );
} );

add_action( 'wp_footer', function () {
	if ( ! mp_is_local() ) {
		return;
	}
	?>
<div class="mpc">
	<div id="mp-hist" class="mpc-hist">
		<section id="mp-hist-box" class="mpc-hist-box" aria-label="Riwayat percakapan" hidden>
			<header class="mpc-hist-top">
				<strong>Riwayat</strong>
				<button class="mpc-hist-clear" type="button" hidden>Hapus semua</button>
			</header>
			<ul class="mpc-hist-list"></ul>
			<p class="mpc-hist-empty">Belum ada percakapan. Pertanyaan yang kamu kirim ke asisten tersimpan di sini, hanya di browser ini.</p>
		</section>
		<button id="mp-hist-toggle" class="mpc-hist-btn" type="button" aria-expanded="false" aria-controls="mp-hist-box">
			<span>Riwayat</span><span class="mpc-hist-count" hidden></span>
		</button>
	</div>
	<button id="mp-chat-fab" class="mpc-fab" type="button" aria-expanded="false" aria-controls="mp-chat-panel">
		<?php echo mp_icon( 'chat', 'icon', 20 ); // phpcs:ignore ?>
		<span>Tanya kasusmu</span>
	</button>
	<section id="mp-chat-panel" class="mpc-panel" role="dialog" aria-label="Asisten hukum <?php echo esc_attr( get_bloginfo( 'name' ) ); ?>" hidden>
		<header class="mpc-top">
			<span class="mpc-title notranslate" translate="no"><?php bloginfo( 'name' ); ?></span>
			<div class="mpc-actions">
				<button class="mpc-icon mpc-new" type="button" aria-label="Percakapan baru"><?php echo mp_icon( 'plus', 'icon', 20 ); // phpcs:ignore ?></button>
				<button class="mpc-icon mpc-close" type="button" aria-label="Tutup"><?php echo mp_icon( 'close', 'icon', 20 ); // phpcs:ignore ?></button>
			</div>
		</header>
		<div class="mpc-scroll">
			<div class="mpc-empty">
				<?php echo mp_logo_mark(); // phpcs:ignore ?>
				<h2>Apa kasus yang kamu hadapi?</h2>
				<p>Ceritakan singkat. Aku carikan pasal yang relevan dari dokumen hukum yang tersedia.</p>
				<div class="mpc-chips">
					<button type="button">Apa hak tersangka saat diperiksa polisi?</button>
					<button type="button">Apa beda saksi dan tersangka?</button>
					<button type="button">Ke mana mencari bantuan hukum gratis?</button>
				</div>
			</div>
			<div class="mpc-log" role="log" aria-live="polite" aria-relevant="additions"></div>
		</div>
		<form class="mpc-form" autocomplete="off">
			<div class="mpc-composer">
				<label class="screen-reader-text" for="mpc-input">Tulis pertanyaanmu</label>
				<textarea id="mpc-input" rows="1" maxlength="1000" placeholder="Tulis pertanyaanmu"></textarea>
				<button class="mpc-send" type="submit" aria-label="Kirim"><?php echo mp_icon( 'arrow-up', 'icon', 20 ); // phpcs:ignore ?></button>
			</div>
		</form>
	</section>
</div>
	<?php
} );
