<?php
$mp_bantuan = is_page( 'bantuan-hukum' );
$mp_dasar   = is_page( 'dasar-hukum' );
if ( $mp_bantuan ) {
        require_once get_theme_file_path( 'inc/justice.php' );
        mp_justice_enqueue();
}
get_header();
?>
<main id="main" class="wrap page-wrap<?php echo $mp_bantuan ? ' page-wrap--justice' : ''; ?>">
        <?php while ( have_posts() ) : the_post(); ?>
                <article>
                        <header class="page-head">
                                <p class="crumbs"><a href="<?php echo esc_url( home_url( '/' ) ); ?>">Beranda</a> / <span><?php the_title(); ?></span></p>
                                <h1 class="page-title"><?php the_title(); ?></h1>
                                <?php if ( $mp_dasar ) : ?>
                                        <p class="page-desc">Rujukan regulasi hukum pidana Indonesia yang berlaku sejak 2 Januari 2026, disusun agar mudah dibaca dan diperiksa sumbernya.</p>
                                <?php endif; ?>
                        </header>

                        <?php if ( $mp_dasar ) : ?>
                                <?php
                                $uu_items = array(
                                        array(
                                                'kode'    => 'UU No. 1 Tahun 2023',
                                                'judul'   => 'Kitab Undang-Undang Hukum Pidana (KUHP)',
                                                'status'  => 'Berlaku sejak 2 Januari 2026',
                                                'ringkas' => 'Mengatur perbuatan yang dilarang, pertanggungjawaban pidana, jenis pidana, serta pendekatan keadilan restoratif dan pemidanaan modern.',
                                        ),
                                        array(
                                                'kode'    => 'UU No. 20 Tahun 2025',
                                                'judul'   => 'Kitab Undang-Undang Hukum Acara Pidana (KUHAP)',
                                                'status'  => 'Berlaku sejak 2 Januari 2026',
                                                'ringkas' => 'Mengatur alur dan tata cara proses pidana mulai dari penyelidikan, penyidikan, penuntutan, hak tersangka/terdakwa, hingga persidangan.',
                                        ),
                                        array(
                                                'kode'    => 'UU No. 1 Tahun 2026',
                                                'judul'   => 'Penyesuaian Pidana',
                                                'status'  => 'Berlaku sejak 2 Januari 2026',
                                                'ringkas' => 'Menyelaraskan ancaman pidana, kategori denda, dan ketentuan peralihan agar selaras dengan sistem pemidanaan nasional terbaru.',
                                        ),
                                );
                                ?>
                                <section class="mp-dasar-grid" aria-label="Ringkasan Undang-Undang Utama" style="display:grid;grid-template-columns:repeat(auto-fit,minmax(260px,1fr));gap:1rem;margin:1.5rem 0 2rem;">
                                        <?php foreach ( $uu_items as $uu ) : ?>
                                                <div style="padding:1.25rem;border-radius:12px;border:1px solid rgba(255,213,87,.35);background:rgba(13,22,40,.72);box-shadow:0 0 18px rgba(0,0,0,.22);display:flex;flex-direction:column;gap:.55rem;">
                                                        <span style="display:inline-block;align-self:flex-start;padding:.22rem .6rem;border-radius:999px;font-size:.76rem;font-weight:700;color:#0a1222;background:#ffd557;"><?php echo esc_html( $uu['status'] ); ?></span>
                                                        <div style="font-size:.86rem;font-weight:700;color:#ffd557;letter-spacing:.02em;"><?php echo esc_html( $uu['kode'] ); ?></div>
                                                        <h2 style="margin:0;font-family:var(--font-serif,var(--font-display,inherit));font-size:1.22rem;line-height:1.3;"><?php echo esc_html( $uu['judul'] ); ?></h2>
                                                        <p style="margin:0;font-size:.92rem;line-height:1.6;opacity:.92;"><?php echo esc_html( $uu['ringkas'] ); ?></p>
                                                </div>
                                        <?php endforeach; ?>
                                </section>
                        <?php endif; ?>

                        <div class="<?php echo $mp_dasar ? 'page-main' : 'page-split'; ?>">
                                <?php if ( ! $mp_dasar ) : ?><div class="page-main"><?php endif; ?>
                                        <div class="prose<?php echo $mp_bantuan ? ' prose--cards' : ''; ?>"<?php echo $mp_dasar ? ' style="max-width:none;"' : ''; ?>><?php the_content(); ?></div>
                                <?php if ( ! $mp_dasar ) : ?></div><?php endif; ?>
                                <?php if ( $mp_bantuan ) : ?>
                                        <aside class="justice"><?php echo mp_justice_svg(); // phpcs:ignore ?></aside>
                                <?php endif; ?>
                        </div>

                        <?php if ( $mp_dasar ) : ?>
                                <div style="display:flex;flex-wrap:wrap;gap:.75rem;margin-top:1.75rem;">
                                        <button type="button" class="btn btn--gold" data-open-chat>Tanya Kasusmu (Asisten Hukum)</button>
                                        <a class="btn btn--ghost" href="<?php echo esc_url( mp_page_url( 'bantuan-hukum' ) ); ?>">Cari Bantuan Hukum &amp; Peta</a>
                                </div>
                        <?php endif; ?>

                        <?php if ( $mp_bantuan ) { echo mp_peta_html( apply_filters( 'mp_peta_kota', '' ) ); } // phpcs:ignore ?>
                        <?php if ( $mp_bantuan ) : ?>
                        <section class="mp-form-box" aria-labelledby="mp-form-judul" style="margin-top:2rem;padding:1.25rem;border:1px solid rgba(255,213,87,.35);border-radius:12px;background:rgba(13,22,40,.65);">
                                <h2 id="mp-form-judul" style="margin-top:0;">Formulir Informasi dan Pengaduan Bantuan Hukum</h2>
                                <p style="margin-bottom:1rem;">Kirim ringkasan kebutuhan informasi atau masukan terkait pendampingan hukum. Data dicatat untuk keperluan demo formulir portal.</p>
                                <form id="mp-bantuan-form" action="#" method="post" novalidate>
                                        <div style="display:grid;gap:.85rem;max-width:640px;">
                                                <label style="display:grid;gap:.35rem;">
                                                        <span>Nama Lengkap</span>
                                                        <input type="text" name="mp_nama" required placeholder="Contoh: Budi Santoso" style="padding:.6rem .75rem;border-radius:8px;border:1px solid rgba(255,253,208,.25);background:#0a111f;color:#fffdd0;">
                                                </label>
                                                <label style="display:grid;gap:.35rem;">
                                                        <span>Email atau Kontak</span>
                                                        <input type="email" name="mp_kontak" required placeholder="nama@email.com" style="padding:.6rem .75rem;border-radius:8px;border:1px solid rgba(255,253,208,.25);background:#0a111f;color:#fffdd0;">
                                                </label>
                                                <label style="display:grid;gap:.35rem;">
                                                        <span>Topik / Jenis Kebutuhan</span>
                                                        <select name="mp_topik" style="padding:.6rem .75rem;border-radius:8px;border:1px solid rgba(255,253,208,.25);background:#0a111f;color:#fffdd0;">
                                                                <option value="Informasi Posbakum / LBH">Informasi Posbakum / LBH</option>
                                                                <option value="Hak Pelapor / Terlapor">Hak Pelapor / Terlapor</option>
                                                                <option value="Masukan Konten Portal">Masukan Konten Portal</option>
                                                        </select>
                                                </label>
                                                <label style="display:grid;gap:.35rem;">
                                                        <span>Ringkasan Pertanyaan / Pesan</span>
                                                        <textarea name="mp_pesan" rows="4" required placeholder="Tuliskan pertanyaan umum atau masukan secara singkat..." style="padding:.6rem .75rem;border-radius:8px;border:1px solid rgba(255,253,208,.25);background:#0a111f;color:#fffdd0;"></textarea>
                                                </label>
                                                <div>
                                                        <button type="submit" class="btn btn--gold">Kirim Formulir</button>
                                                </div>
                                        </div>
                                        <div id="mp-bantuan-status" role="status" aria-live="polite" style="margin-top:1rem;font-weight:600;color:#ffd557;"></div>
                                </form>
                        </section>
                        <script>(function(){
                          var f = document.getElementById("mp-bantuan-form");
                          var st = document.getElementById("mp-bantuan-status");
                          if (!f || !st) return;
                          f.addEventListener("submit", function(e){
                            e.preventDefault();
                            var nama = (f.querySelector("[name='mp_nama']") || {}).value || "";
                            var topik = (f.querySelector("[name='mp_topik']") || {}).value || "";
                            if (!nama.trim()) {
                              st.textContent = "Mohon isi nama lengkap terlebih dahulu.";
                              return;
                            }
                            var rec = { nama: nama.trim(), topik: topik, waktu: new Date().toISOString() };
                            try {
                              var list = JSON.parse(localStorage.getItem("mp_form_submissions") || "[]");
                              list.unshift(rec);
                              localStorage.setItem("mp_form_submissions", JSON.stringify(list.slice(0, 20)));
                            } catch (err) {}
                            st.textContent = "Formulir terkirim (" + topik + ") atas nama " + nama.trim() + ".";
                            f.reset();
                          });
                        })();</script>
                        <?php endif; ?>
                        <p class="updated">Terakhir diperbarui <time datetime="<?php echo esc_attr( get_the_modified_date( 'c' ) ); ?>"><?php echo esc_html( mp_modified() ); ?></time></p>
                </article>
        <?php endwhile; ?>
</main>
<?php get_footer(); ?>