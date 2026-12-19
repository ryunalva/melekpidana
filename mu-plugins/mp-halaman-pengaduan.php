<?php
/* Plugin Name: MelekPidana Halaman Pengaduan */

// Buat halaman "Pengaduan" satu kali.
add_action( 'init', function () {
    if ( ! get_page_by_path( 'pengaduan' ) ) {
        wp_insert_post( array(
            'post_type'    => 'page',
            'post_status'  => 'publish',
            'post_title'   => 'Pengaduan',
            'post_name'    => 'pengaduan',
            'post_content' => '',
        ) );
    }
}, 20 );

// Formulir hanya tampil di halaman Pengaduan.
add_action( 'wp', function () {
    if ( is_page( 'bantuan-hukum' ) ) {
        remove_filter( 'the_content', 'mp_pengaduan_auto_content', 20 );
    }
} );

add_action( 'wp_footer', function () {
    $url = home_url( '/pengaduan/' );
?>
<script id="mp-menu-pengaduan">
(function(){
  var url = <?php echo wp_json_encode( $url ); ?>;
  var diPengaduan = <?php echo is_page( 'pengaduan' ) ? 'true' : 'false'; ?>;

  // Menu "Pengaduan" tepat setelah "Bantuan Hukum"
  document.querySelectorAll('li > a[href*="/bantuan-hukum"]').forEach(function(a){
    var li = a.parentElement;
    if (li.closest('#wpadminbar') || li.parentElement.querySelector('a[href*="/pengaduan"]')) return;
    var baru = li.cloneNode(true);
    baru.removeAttribute('id');
    baru.className = diPengaduan ? 'menu-item current-menu-item' : 'menu-item';
    var link = baru.querySelector('a');
    link.href = url;
    link.textContent = <?php echo wp_json_encode( ( function_exists( 'mp_i18n_lang' ) && 'en' === mp_i18n_lang() ) ? 'Complaints' : 'Pengaduan' ); ?>;
    link.removeAttribute('aria-current');
    li.after(baru);
  });

  // Hapus formulir lama di halaman Bantuan Hukum
  var judul = document.getElementById('mp-form-judul');
  if (judul && location.pathname.indexOf('/bantuan-hukum') > -1) {
    judul.closest('section, div').remove();
  }
})();
</script>
<?php
}, 50 );