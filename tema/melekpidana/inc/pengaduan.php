<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

define( 'MP_PENGADUAN_TABLE', 'mp_pengaduan' );

/**
 * Buat atau perbarui tabel pengaduan di database WordPress.
 */
function mp_pengaduan_ensure_table() {
    global $wpdb;
    $table_name = $wpdb->prefix . MP_PENGADUAN_TABLE;

    if ( $wpdb->get_var( $wpdb->prepare( 'SHOW TABLES LIKE %s', $table_name ) ) === $table_name ) {
        return;
    }

    require_once ABSPATH . 'wp-admin/includes/upgrade.php';
    $charset_collate = $wpdb->get_charset_collate();

    $sql = "CREATE TABLE {$table_name} (
        id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
        created_at datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
        nama varchar(120) NOT NULL DEFAULT '',
        kontak varchar(160) NOT NULL DEFAULT '',
        daerah varchar(120) NOT NULL DEFAULT '',
        kategori varchar(100) NOT NULL DEFAULT 'Umum',
        kronologi longtext NOT NULL,
        ip_hash varchar(64) NOT NULL DEFAULT '',
        status varchar(30) NOT NULL DEFAULT 'Baru',
        PRIMARY KEY  (id),
        KEY status_idx (status),
        KEY created_idx (created_at)
    ) {$charset_collate};";

    dbDelta( $sql );
}
add_action( 'init', 'mp_pengaduan_ensure_table', 5 );

/**
 * Ambil URL target langsung menuju bagian formulir pengaduan.
 */
function mp_pengaduan_form_url() {
    $page = get_page_by_path( 'pengaduan' );
    if ( $page instanceof WP_Post && 'publish' === $page->post_status ) {
        return get_permalink( $page->ID ) . '#form-pengaduan';
    }
    return home_url( '/#form-pengaduan' );
}

/**
 * Ambil alamat IP pengunjung secara aman.
 */
function mp_pengaduan_client_ip() {
    $ip = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '0.0.0.0';
    return filter_var( $ip, FILTER_VALIDATE_IP ) ? $ip : '0.0.0.0';
}

/**
 * Deteksi pola spam pada teks input.
 */
function mp_pengaduan_is_spam( $text ) {
    $t = trim( (string) $text );
    if ( $t === '' ) {
        return true;
    }

    // Terlalu banyak tautan / URL (umum pada spam bot)
    $url_count = preg_match_all( '/https?:\/\/|www\./i', $t );
    if ( $url_count >= 2 ) {
        return true;
    }

    // Karakter yang sama berulang ekstrem (misal: "aaaaaaaaaa" atau "..........")
    if ( preg_match( '/(.)\1{9,}/u', $t ) ) {
        return true;
    }

    // Kata yang sama diulang berlebihan
    $words = preg_split( '/\s+/u', strtolower( $t ), -1, PREG_SPLIT_NO_EMPTY );
    if ( count( $words ) >= 8 ) {
        $counts = array_count_values( $words );
        $max_repeat = max( $counts );
        if ( $max_repeat / count( $words ) > 0.55 ) {
            return true;
        }
    }

    return false;
}

/**
 * Cek & catat rate limit per IP menggunakan WordPress Transients.
 */
function mp_pengaduan_check_rate_limit( $ip ) {
    $key_burst = 'mp_pg_burst_' . md5( $ip );
    $key_win   = 'mp_pg_win_' . md5( $ip );

    // Jeda minimal 30 detik antar pengiriman dari IP yang sama
    if ( get_transient( $key_burst ) ) {
        return new WP_Error( 'rate_burst', 'Terlalu cepat mengirim ulang. Tunggu sekitar 30 detik sebelum mengirim pengaduan berikutnya.' );
    }

    // Maksimal 3 pengiriman dalam 10 menit (600 detik) per IP
    $count = (int) get_transient( $key_win );
    if ( $count >= 3 ) {
        return new WP_Error( 'rate_limit', 'Batas pengiriman tercapai (maksimal 3 pengaduan per 10 menit). Silakan coba lagi beberapa saat.' );
    }

    set_transient( $key_burst, 1, 30 );
    set_transient( $key_win, $count + 1, 10 * MINUTE_IN_SECONDS );
    return true;
}

/**
 * Proses pengiriman formulir pengaduan.
 */
function mp_pengaduan_handle_submit() {
    if ( 'POST' !== strtoupper( $_SERVER['REQUEST_METHOD'] ?? '' ) ) {
        return;
    }
    if ( empty( $_POST['mp_pengaduan_submit'] ) ) {
        return;
    }

    $redirect_base = wp_get_referer();
    if ( ! $redirect_base ) {
        $redirect_base = mp_pengaduan_form_url();
    }
    $redirect_base = remove_query_arg( array( 'pg_status', 'pg_msg' ), $redirect_base );
    $go = function ( $status, $message ) use ( $redirect_base ) {
        $url = add_query_arg(
            array(
                'pg_status' => $status,
                'pg_msg'    => rawurlencode( $message ),
            ),
            $redirect_base
        ) . '#form-pengaduan';
        wp_safe_redirect( $url );
        exit;
    };

    // 1. Verifikasi nonce
    if ( ! isset( $_POST['mp_pengaduan_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['mp_pengaduan_nonce'] ) ), 'mp_pengaduan_action' ) ) {
        $go( 'error', 'Sesi formulir tidak valid atau kedaluwarsa. Muat ulang halaman lalu coba kembali.' );
    }

    // 2. Honeypot anti-bot (field jebakan harus kosong)
    $hp = isset( $_POST['mp_website_url'] ) ? trim( wp_unslash( $_POST['mp_website_url'] ) ) : '';
    if ( $hp !== '' ) {
        $go( 'error', 'Pengiriman terdeteksi sebagai aktivitas otomatis.' );
    }

    // 3. Rate limit per IP
    $ip = mp_pengaduan_client_ip();
    $rl = mp_pengaduan_check_rate_limit( $ip );
    if ( is_wp_error( $rl ) ) {
        $go( 'error', $rl->get_error_message() );
    }

    // 4. Sanitasi & validasi kriteria isian
    $nama     = isset( $_POST['mp_nama'] ) ? sanitize_text_field( wp_unslash( $_POST['mp_nama'] ) ) : '';
    $kontak   = isset( $_POST['mp_kontak'] ) ? sanitize_text_field( wp_unslash( $_POST['mp_kontak'] ) ) : '';
    $daerah   = isset( $_POST['mp_daerah'] ) ? sanitize_text_field( wp_unslash( $_POST['mp_daerah'] ) ) : '';
    $kategori = isset( $_POST['mp_kategori'] ) ? sanitize_text_field( wp_unslash( $_POST['mp_kategori'] ) ) : 'Umum';
    $kronologi = isset( $_POST['mp_kronologi'] ) ? sanitize_textarea_field( wp_unslash( $_POST['mp_kronologi'] ) ) : '';
    $setuju   = ! empty( $_POST['mp_setuju'] );

    $allowed_kategori = array(
        'Perlindungan Korban & Kekerasan',
        'Hak Tersangka / Proses Hukum',
        'Penipuan & Kejahatan Digital',
        'Pencemaran Nama Baik / ITE',
        'Penganiayaan / Pencurian / Pembegalan',
        'Lainnya',
    );
    if ( ! in_array( $kategori, $allowed_kategori, true ) ) {
        $kategori = 'Lainnya';
    }

    if ( mb_strlen( $nama ) < 2 || mb_strlen( $nama ) > 100 ) {
        $go( 'error', 'Nama atau panggilan wajib diisi minimal 2 karakter.' );
    }

    if ( $kontak !== '' ) {
        $is_email = is_email( $kontak );
        $is_phone = (bool) preg_match( '/^[0-9+\-\s()]{7,25}$/', $kontak );
        if ( ! $is_email && ! $is_phone ) {
            $go( 'error', 'Format kontak harus berupa alamat email yang valid atau nomor telepon/WA yang wajar.' );
        }
    }

    if ( mb_strlen( $kronologi ) < 25 ) {
        $go( 'error', 'Uraian kronologi minimal 25 karakter agar maksud pengaduan jelas dan bukan spam.' );
    }
    if ( mb_strlen( $kronologi ) > 3000 ) {
        $go( 'error', 'Uraian kronologi maksimal 3.000 karakter.' );
    }

    if ( ! $setuju ) {
        $go( 'error', 'Centang pernyataan persetujuan informasi edukatif terlebih dahulu.' );
    }

    if ( mp_pengaduan_is_spam( $nama . ' ' . $kronologi ) ) {
        $go( 'error', 'Isi pengaduan terdeteksi menyerupai spam (hindari banyak tautan atau karakter/kata berulang).' );
    }

    mp_pengaduan_ensure_table();
    global $wpdb;
    $table_name = $wpdb->prefix . MP_PENGADUAN_TABLE;

    $inserted = $wpdb->insert(
        $table_name,
        array(
            'created_at' => current_time( 'mysql' ),
            'nama'       => $nama,
            'kontak'     => $kontak,
            'daerah'     => $daerah,
            'kategori'   => $kategori,
            'kronologi'  => $kronologi,
            'ip_hash'    => hash( 'sha256', $ip . wp_salt( 'auth' ) ),
            'status'     => 'Baru',
        ),
        array( '%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s' )
    );

    if ( false === $inserted ) {
        $go( 'error', 'Gagal menyimpan pengaduan ke database. Silakan coba lagi.' );
    }

    $go( 'success', 'Terima kasih. Pengaduan Anda telah kami terima dan tercatat. Admin MelekPidana akan menghubungi Anda pada hari kerja melalui kontak yang Anda cantumkan. Layanan ini bersifat informasi dan literasi hukum, bukan nasihat hukum dari advokat.' );
}
add_action( 'init', 'mp_pengaduan_handle_submit', 20 );

/**
 * Render formulir pengaduan dengan styling selaras tema Navy (#0a1222) & Emas (#ffd557).
 */
function mp_render_pengaduan_form() {
    $status = isset( $_GET['pg_status'] ) ? sanitize_key( wp_unslash( $_GET['pg_status'] ) ) : '';
    $msg    = isset( $_GET['pg_msg'] ) ? sanitize_text_field( rawurldecode( wp_unslash( $_GET['pg_msg'] ) ) ) : '';

    ob_start();
    ?>
    <section id="form-pengaduan" class="mp-pengaduan-section" aria-label="Formulir Pengaduan MelekPidana">
        <style>
            .mp-pengaduan-section {
                background: #0a1222;
                color: #f4f6fb;
                border: 1px solid rgba(255, 213, 87, 0.28);
                border-radius: 16px;
                padding: 28px;
                margin: 36px auto;
                max-width: 920px;
                box-shadow: 0 14px 36px rgba(0, 0, 0, 0.35);
            }
            .mp-pengaduan-header {
                margin-bottom: 20px;
            }
            .mp-pengaduan-badge {
                display: inline-block;
                font-size: 12px;
                font-weight: 700;
                letter-spacing: 0.06em;
                text-transform: uppercase;
                color: #ffd557;
                background: rgba(255, 213, 87, 0.12);
                border: 1px solid rgba(255, 213, 87, 0.35);
                padding: 4px 10px;
                border-radius: 999px;
                margin-bottom: 10px;
            }
            .mp-pengaduan-title {
                margin: 0 0 8px;
                font-size: 26px;
                line-height: 1.25;
                color: #ffffff;
            }
            .mp-pengaduan-desc {
                margin: 0;
                font-size: 14px;
                line-height: 1.6;
                color: #c8d1e3;
            }
            .mp-pengaduan-alert {
                padding: 14px 16px;
                border-radius: 10px;
                margin-bottom: 18px;
                font-size: 14px;
                line-height: 1.5;
            }
            .mp-pengaduan-alert--success {
                background: rgba(34, 197, 94, 0.14);
                border: 1px solid rgba(74, 222, 128, 0.45);
                color: #dcfce7;
            }
            .mp-pengaduan-alert--error {
                background: rgba(239, 68, 68, 0.15);
                border: 1px solid rgba(248, 113, 113, 0.45);
                color: #fee2e2;
            }
            .mp-pengaduan-grid {
                display: grid;
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 16px;
            }
            .mp-pengaduan-field {
                display: flex;
                flex-direction: column;
                gap: 6px;
            }
            .mp-pengaduan-field--full {
                grid-column: 1 / -1;
            }
            .mp-pengaduan-label {
                font-size: 13px;
                font-weight: 600;
                color: #ffd557;
            }
            .mp-pengaduan-input,
            .mp-pengaduan-select,
            .mp-pengaduan-textarea {
                width: 100%;
                box-sizing: border-box;
                background: #111c33;
                color: #f8fafc;
                border: 1px solid rgba(255, 213, 87, 0.25);
                border-radius: 10px;
                padding: 11px 14px;
                font-size: 14px;
                font-family: inherit;
            }
            .mp-pengaduan-input:focus,
            .mp-pengaduan-select:focus,
            .mp-pengaduan-textarea:focus {
                outline: none;
                border-color: #ffd557;
                box-shadow: 0 0 0 2px rgba(255, 213, 87, 0.2);
            }
            .mp-pengaduan-textarea {
                min-height: 130px;
                resize: vertical;
            }
            .mp-pengaduan-hp {
                position: absolute;
                left: -9999px;
                width: 1px;
                height: 1px;
                overflow: hidden;
            }
            .mp-pengaduan-check {
                display: flex;
                align-items: flex-start;
                gap: 10px;
                font-size: 13px;
                line-height: 1.5;
                color: #cbd5e1;
            }
            .mp-pengaduan-check input {
                margin-top: 3px;
                accent-color: #ffd557;
            }
            .mp-pengaduan-actions {
                display: flex;
                flex-wrap: wrap;
                align-items: center;
                justify-content: space-between;
                gap: 12px;
                margin-top: 18px;
            }
            .mp-pengaduan-rules {
                font-size: 12px;
                color: #9fb0cc;
            }
            .mp-pengaduan-btn {
                background: #ffd557;
                color: #0a1222;
                border: none;
                border-radius: 10px;
                padding: 12px 22px;
                font-size: 14px;
                font-weight: 700;
                cursor: pointer;
                transition: transform 0.15s ease, filter 0.15s ease;
            }
            .mp-pengaduan-btn:hover {
                filter: brightness(1.05);
                transform: translateY(-1px);
            }
            @media (max-width: 720px) {
                .mp-pengaduan-grid {
                    grid-template-columns: 1fr;
                }
                .mp-pengaduan-section {
                    padding: 20px;
                    margin: 24px 12px;
                }
            }
        </style>

        <div class="mp-pengaduan-header">
            <span class="mp-pengaduan-badge">Pengaduan &amp; Literasi Kasus</span>
            <h2 class="mp-pengaduan-title">Formulir Pengaduan Kasus</h2>
            <p class="mp-pengaduan-desc">Sampaikan ringkasan situasi atau pertanyaan kasus Anda secara jelas (minimal 25 karakter). Data disaring otomatis dari spam dan dibatasi maksimal 3 kiriman per 10 menit.</p>
        </div>

        <?php if ( $msg !== '' && in_array( $status, array( 'success', 'error' ), true ) ) : ?>
            <div class="mp-pengaduan-alert mp-pengaduan-alert--<?php echo esc_attr( $status ); ?>" role="alert">
                <?php echo esc_html( $msg ); ?>
            </div>
        <?php endif; ?>

        <form method="post" class="mp-pengaduan-form" novalidate>
            <?php wp_nonce_field( 'mp_pengaduan_action', 'mp_pengaduan_nonce' ); ?>

            <div class="mp-pengaduan-hp" aria-hidden="true">
                <label for="mp_website_url">Website</label>
                <input type="text" id="mp_website_url" name="mp_website_url" tabindex="-1" autocomplete="off" />
            </div>

            <div class="mp-pengaduan-grid">
                <div class="mp-pengaduan-field">
                    <label class="mp-pengaduan-label" for="mp_nama">Nama / Panggilan *</label>
                    <input class="mp-pengaduan-input" type="text" id="mp_nama" name="mp_nama" required minlength="2" maxlength="100" placeholder="Contoh: Raka / Inisial R" />
                </div>

                <div class="mp-pengaduan-field">
                    <label class="mp-pengaduan-label" for="mp_kategori">Kategori Permasalahan *</label>
                    <select class="mp-pengaduan-select" id="mp_kategori" name="mp_kategori" required>
                        <option value="Perlindungan Korban & Kekerasan">Perlindungan Korban &amp; Kekerasan</option>
                        <option value="Hak Tersangka / Proses Hukum">Hak Tersangka / Proses Hukum</option>
                        <option value="Penipuan & Kejahatan Digital">Penipuan &amp; Kejahatan Digital</option>
                        <option value="Pencemaran Nama Baik / ITE">Pencemaran Nama Baik / ITE</option>
                        <option value="Penganiayaan / Pencurian / Pembegalan">Penganiayaan / Pencurian / Pembegalan</option>
                        <option value="Lainnya">Lainnya</option>
                    </select>
                </div>

                <div class="mp-pengaduan-field">
                    <label class="mp-pengaduan-label" for="mp_kontak">Kontak (Email atau No. HP/WA, opsional)</label>
                    <input class="mp-pengaduan-input" type="text" id="mp_kontak" name="mp_kontak" maxlength="160" placeholder="nama@email.com atau 08xxxxxxxxxx" />
                </div>

                <div class="mp-pengaduan-field">
                    <label class="mp-pengaduan-label" for="mp_daerah">Kota / Kabupaten (opsional)</label>
                    <input class="mp-pengaduan-input" type="text" id="mp_daerah" name="mp_daerah" maxlength="120" placeholder="Contoh: Semarang / Kota Surabaya" />
                </div>

                <div class="mp-pengaduan-field mp-pengaduan-field--full">
                    <label class="mp-pengaduan-label" for="mp_kronologi">Uraian Singkat Kronologi / Pengaduan * (25–3.000 karakter)</label>
                    <textarea class="mp-pengaduan-textarea" id="mp_kronologi" name="mp_kronologi" required minlength="25" maxlength="3000" placeholder="Tuliskan kronologi singkat kejadian, pihak yang terlibat, atau hal yang ingin dipahami secara jelas..."></textarea>
                </div>

                <div class="mp-pengaduan-field mp-pengaduan-field--full">
                    <label class="mp-pengaduan-check">
                        <input type="checkbox" name="mp_setuju" value="1" required />
                        <span>Saya memahami bahwa pengiriman ini untuk keperluan informasi/literasi hukum dan bukan merupakan nasihat hukum resmi dari advokat/LBH.</span>
                    </label>
                </div>
            </div>

            <div class="mp-pengaduan-actions">
                <span class="mp-pengaduan-rules">Anti-spam aktif • Maks. 3 kirim / 10 menit</span>
                <button type="submit" name="mp_pengaduan_submit" value="1" class="mp-pengaduan-btn">Kirim Pengaduan</button>
            </div>
        </form>
    </section>
    <?php
    return ob_get_clean();
}
add_shortcode( 'mp_form_pengaduan', 'mp_render_pengaduan_form' );

/**
 * Tampilkan form otomatis di halaman slug 'pengaduan' atau setelah konten halaman bantuan hukum jika belum ada shortcode.
 */
function mp_pengaduan_auto_content( $content ) {
    if ( ! is_page() || ! in_the_loop() || ! is_main_query() ) {
        return $content;
    }
    if ( has_shortcode( $content, 'mp_form_pengaduan' ) ) {
        return $content;
    }

    $slug = get_post_field( 'post_name', get_the_ID() );
    if ( in_array( $slug, array( 'pengaduan', 'bantuan-hukum' ), true ) ) {
        return $content . mp_render_pengaduan_form();
    }
    return $content;
}
add_filter( 'the_content', 'mp_pengaduan_auto_content', 20 );

/**
 * Menu Dashboard Admin WordPress khusus mengelola data pengaduan.
 */
function mp_pengaduan_admin_menu() {
    add_menu_page(
        'Pengaduan MelekPidana',
        'Pengaduan',
        'manage_options',
        'mp-pengaduan',
        'mp_pengaduan_admin_page',
        'dashicons-megaphone',
        26
    );
}
add_action( 'admin_menu', 'mp_pengaduan_admin_menu' );

function mp_pengaduan_admin_page() {
    if ( ! current_user_can( 'manage_options' ) ) {
        wp_die( 'Akses ditolak.' );
    }

    mp_pengaduan_ensure_table();
    global $wpdb;
    $table_name = $wpdb->prefix . MP_PENGADUAN_TABLE;
    $notice = '';

    // Aksi update status atau hapus
    if ( 'POST' === strtoupper( $_SERVER['REQUEST_METHOD'] ?? '' ) && isset( $_POST['mp_admin_pg_nonce'] ) ) {
        if ( wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['mp_admin_pg_nonce'] ) ), 'mp_admin_pg_action' ) ) {
            $row_id = isset( $_POST['row_id'] ) ? absint( $_POST['row_id'] ) : 0;
            if ( $row_id > 0 ) {
                if ( isset( $_POST['delete_row'] ) ) {
                    $wpdb->delete( $table_name, array( 'id' => $row_id ), array( '%d' ) );
                    $notice = 'Data pengaduan #' . $row_id . ' berhasil dihapus.';
                } elseif ( isset( $_POST['update_status'] ) ) {
                    $new_status = isset( $_POST['status'] ) ? sanitize_text_field( wp_unslash( $_POST['status'] ) ) : 'Baru';
                    $valid_status = array( 'Baru', 'Ditinjau', 'Selesai', 'Diarsipkan' );
                    if ( in_array( $new_status, $valid_status, true ) ) {
                        $wpdb->update(
                            $table_name,
                            array( 'status' => $new_status ),
                            array( 'id' => $row_id ),
                            array( '%s' ),
                            array( '%d' )
                        );
                        $notice = 'Status pengaduan #' . $row_id . ' diperbarui menjadi "' . $new_status . '".';
                    }
                }
            }
        }
    }

    $rows = $wpdb->get_results( "SELECT * FROM {$table_name} ORDER BY id DESC LIMIT 100" );
    ?>
    <div class="wrap">
        <h1>Daftar Pengaduan Masuk (MelekPidana)</h1>
        <p>Kelola pengaduan pengguna yang telah lolos validasi kriteria dan filter anti-spam.</p>

        <?php if ( $notice !== '' ) : ?>
            <div class="notice notice-success is-dismissible"><p><?php echo esc_html( $notice ); ?></p></div>
        <?php endif; ?>

        <table class="widefat striped">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Waktu</th>
                    <th>Nama</th>
                    <th>Kategori</th>
                    <th>Kontak &amp; Daerah</th>
                    <th>Kronologi</th>
                    <th>Status &amp; Aksi</th>
                </tr>
            </thead>
            <tbody>
            <?php if ( empty( $rows ) ) : ?>
                <tr><td colspan="7">Belum ada pengaduan yang masuk.</td></tr>
            <?php else : ?>
                <?php foreach ( $rows as $r ) : ?>
                    <tr>
                        <td>#<?php echo (int) $r->id; ?></td>
                        <td><?php echo esc_html( $r->created_at ); ?></td>
                        <td><strong><?php echo esc_html( $r->nama ); ?></strong></td>
                        <td><?php echo esc_html( $r->kategori ); ?></td>
                        <td>
                            <?php echo $r->kontak ? esc_html( $r->kontak ) : '<em>Tidak diisi</em>'; ?><br />
                            <small><?php echo $r->daerah ? esc_html( $r->daerah ) : '-'; ?></small>
                        </td>
                        <td style="max-width:360px; white-space:pre-line;"><?php echo esc_html( $r->kronologi ); ?></td>
                        <td>
                            <form method="post" style="display:flex; flex-direction:column; gap:6px;">
                                <?php wp_nonce_field( 'mp_admin_pg_action', 'mp_admin_pg_nonce' ); ?>
                                <input type="hidden" name="row_id" value="<?php echo (int) $r->id; ?>" />
                                <select name="status">
                                    <?php foreach ( array( 'Baru', 'Ditinjau', 'Selesai', 'Diarsipkan' ) as $st ) : ?>
                                        <option value="<?php echo esc_attr( $st ); ?>" <?php selected( $r->status, $st ); ?>><?php echo esc_html( $st ); ?></option>
                                    <?php endforeach; ?>
                                </select>
                                <div style="display:flex; gap:6px;">
                                    <button type="submit" name="update_status" value="1" class="button button-small button-primary">Simpan</button>
                                    <button type="submit" name="delete_row" value="1" class="button button-small" onclick="return confirm('Hapus pengaduan ini?');">Hapus</button>
                                </div>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
    <?php
}