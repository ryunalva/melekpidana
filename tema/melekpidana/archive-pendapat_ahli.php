<?php get_header(); ?>
<main id="main" class="wrap page-wrap">
        <header class="page-head">
                <p class="crumbs"><a href="<?php echo esc_url( home_url( '/' ) ); ?>">Beranda</a> / <span>Pendapat Ahli</span></p>
                <h1 class="page-title">Pendapat Ahli</h1>
                <p class="page-desc">Kutipan singkat dari para ahli hukum pidana, selalu disertai topik dan tautan sumber resmi yang bisa kamu periksa sendiri.</p>
        </header>

        <?php if ( have_posts() ) : ?>
                <div class="quotes">
                        <?php
                        while ( have_posts() ) :
                                the_post();
                                echo mp_quote_card( get_the_ID() ); // phpcs:ignore
                        endwhile;
                        ?>
                </div>
                <?php the_posts_pagination( array( 'prev_text' => 'Sebelumnya', 'next_text' => 'Berikutnya' ) ); ?>
        <?php else : ?>
                <?php $experts = function_exists( 'mp_fallback_experts' ) ? mp_fallback_experts() : array(); ?>
                <div class="mp-expert-filters" role="group" aria-label="Filter topik pendapat ahli" style="display:flex;flex-wrap:wrap;gap:.5rem;margin-bottom:1.5rem;">
                        <button type="button" class="btn btn--gold btn--small mp-exp-filter is-active" data-topic="all">Semua Topik</button>
                        <button type="button" class="btn btn--ghost btn--small mp-exp-filter" data-topic="KUHP &amp; Pemidanaan">KUHP &amp; Pemidanaan</button>
                        <button type="button" class="btn btn--ghost btn--small mp-exp-filter" data-topic="KUHAP &amp; Hak Tersangka">KUHAP &amp; Hak Tersangka</button>
                        <button type="button" class="btn btn--ghost btn--small mp-exp-filter" data-topic="ITE &amp; Pidana Khusus">ITE &amp; Pidana Khusus</button>
                        <button type="button" class="btn btn--ghost btn--small mp-exp-filter" data-topic="Bantuan Hukum">Bantuan Hukum</button>
                </div>

                <div class="quotes" id="mp-expert-list">
                        <?php foreach ( $experts as $item ) : ?>
                                <article class="quote-card mp-exp-card" data-topic="<?php echo esc_attr( $item['topik'] ); ?>" style="padding:1.25rem;border:1px solid rgba(255,213,87,.25);border-radius:12px;background:rgba(13,22,40,.55);">
                                        <p style="font-size:.82rem;color:#ffd557;margin:0 0 .5rem;font-weight:600;"><?php echo esc_html( $item['topik'] ); ?></p>
                                        <blockquote style="margin:0 0 .85rem;">&ldquo;<?php echo esc_html( $item['kutipan'] ); ?>&rdquo;</blockquote>
                                        <p style="margin:0 0 .35rem;"><strong><?php echo esc_html( $item['tokoh'] ); ?></strong>, <span><?php echo esc_html( $item['peran'] ); ?></span></p>
                                        <p style="margin:0;font-size:.88rem;"><a href="<?php echo esc_url( $item['sumber'] ); ?>" target="_blank" rel="noopener noreferrer">Sumber: <?php echo esc_html( $item['label'] ); ?></a></p>
                                </article>
                        <?php endforeach; ?>
                </div>

                <script>(function(){
                  var btns = document.querySelectorAll(".mp-exp-filter");
                  var cards = document.querySelectorAll(".mp-exp-card");
                  if (!btns.length || !cards.length) return;
                  btns.forEach(function(btn){
                    btn.addEventListener("click", function(){
                      var topic = btn.getAttribute("data-topic") || "all";
                      btns.forEach(function(b){
                        b.classList.remove("btn--gold", "is-active");
                        b.classList.add("btn--ghost");
                      });
                      btn.classList.remove("btn--ghost");
                      btn.classList.add("btn--gold", "is-active");
                      cards.forEach(function(card){
                        var cTopic = card.getAttribute("data-topic") || "";
                        card.style.display = (topic === "all" || cTopic === topic) ? "" : "none";
                      });
                    });
                  });
                })();</script>
        <?php endif; ?>
</main>
<?php get_footer(); ?>