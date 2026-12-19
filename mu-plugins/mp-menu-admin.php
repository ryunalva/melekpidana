<?php
/* Plugin Name: MelekPidana Sembunyikan Menu Lama */
add_action( 'admin_menu', function () {
    remove_menu_page( 'mp-pengajuan-bantuan' );
}, 999 );