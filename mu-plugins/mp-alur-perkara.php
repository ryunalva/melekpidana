<?php
/* Plugin Name: MelekPidana Alur Perkara */
function mp_alur_en() { return 0 === strpos( get_locale(), "en" ); }

add_action( "init", function () {
    if ( ! get_page_by_path( "alur-perkara" ) ) {
        wp_insert_post( array( "post_type" => "page", "post_status" => "publish", "post_title" => "Alur Perkara", "post_name" => "alur-perkara" ) );
    }
}, 20 );

add_filter( "wp_nav_menu_items", function ( $items, $args ) {
    if ( "primary" !== $args->theme_location || false !== strpos( $items, "/alur-perkara" ) ) return $items;
    $li = "<li class=\"menu-item" . ( is_page( "alur-perkara" ) ? " current-menu-item" : "" ) . "\"><a href=\"" . esc_url( home_url( "/alur-perkara/" ) ) . "\">" . ( mp_alur_en() ? "Case Flow" : "Alur Perkara" ) . "</a></li>";
    $new = preg_replace( "~<li(?:(?!</li>).)*?href=\"[^\"]*/bantuan-hukum~s", $li . "$0", $items, 1, $n );
    return $n ? $new : $items . $li;
}, 20, 2 );

add_filter( "the_content", function ( $content ) {
    if ( ! is_page( "alur-perkara" ) || ! in_the_loop() || ! is_main_query() ) return $content;
    $i = mp_alur_en() ? 1 : 0;
    $label = array(
        array( "Yang terjadi", "What happens" ),
        array( "Hak tersangka / terdakwa", "Suspect / defendant rights" ),
        array( "Hak korban", "Victim rights" ),
        array( "Yang bisa kamu lakukan", "What you can do" ),
        array( "Siapkan", "Prepare" ),
        array( "Contoh: motor dicuri", "Example: a stolen motorbike" ),
    );
    $tahap = array(
        array( array("Laporan atau Pengaduan","Report or Complaint"),
            array("Peristiwa disampaikan ke polisi. Delik aduan hanya diproses jika korban yang berhak mengadu.","The incident is reported to the police. Complaint-based offences proceed only if the entitled victim complains."),
            array("Belum ada status tersangka. Tetap dianggap tidak bersalah.","No suspect yet. The presumption of innocence applies."),
            array("Melapor, menerima tanda bukti laporan, dan meminta perlindungan.","To report, receive proof of the report, and ask for protection."),
            array("Catat waktu, tempat, saksi, dan simpan bukti asli.","Note the time, place and witnesses, and keep original evidence.") ),
        array( array("Penyelidikan","Preliminary Inquiry"),
            array("Penyelidik mencari tahu apakah peristiwa itu diduga tindak pidana.","Investigators find out whether the event may be a crime."),
            array("Diperlakukan tanpa tekanan atau kekerasan.","To be treated without pressure or violence."),
            array("Menanyakan perkembangan laporan.","To ask about the progress of the report."),
            array("Simpan nomor laporan dan penuhi undangan klarifikasi.","Keep the report number and attend clarification invitations.") ),
        array( array("Penyidikan","Investigation"),
            array("Penyidik mengumpulkan alat bukti dan menetapkan tersangka. Dapat terjadi penangkapan atau penahanan.","Investigators gather evidence and name a suspect. Arrest or detention may occur."),
            array("Tahu sangkaannya, didampingi advokat, memberi keterangan secara bebas, dan mendapat penerjemah bila perlu.","To know the allegation, have a lawyer, speak freely and get an interpreter if needed."),
            array("Didampingi saat diperiksa dan mendapat informasi perkembangan perkara.","To be accompanied during examination and kept informed."),
            array("Minta pendampingan bantuan hukum sebelum diperiksa.","Seek legal aid before being examined.") ),
        array( array("Penuntutan","Prosecution"),
            array("Penuntut umum meneliti berkas, menyusun surat dakwaan, lalu melimpahkannya ke pengadilan.","The prosecutor reviews the file, drafts the indictment and sends the case to court."),
            array("Menerima salinan surat dakwaan.","To receive a copy of the indictment."),
            array("Mengetahui perkembangan dan mengajukan restitusi (ganti rugi).","To be informed and to request restitution."),
            array("Siapkan rincian kerugian beserta buktinya.","Prepare a list of losses with proof.") ),
        array( array("Sidang Pengadilan","Trial"),
            array("Dakwaan dibacakan, saksi dan bukti diperiksa, lalu tuntutan dan pembelaan disampaikan.","The indictment is read, witnesses and evidence examined, then sentencing request and defence."),
            array("Membela diri, didampingi advokat, dan menghadirkan saksi yang meringankan.","To defend, have a lawyer and present favourable witnesses."),
            array("Memberi kesaksian dengan aman.","To testify safely."),
            array("Jawab sesuai yang kamu lihat dan alami sendiri.","Answer only what you saw and experienced.") ),
        array( array("Putusan","Verdict"),
            array("Hakim memutus, antara lain pemidanaan, bebas, atau lepas dari tuntutan.","The judge decides, for example conviction, acquittal or release from charges."),
            array("Menerima, pikir-pikir, atau mengajukan upaya hukum.","To accept, consider or appeal."),
            array("Mengetahui isi putusan.","To know the verdict."),
            array("Catat tanggal putusan karena batas waktu mulai dihitung.","Note the verdict date because deadlines start.") ),
        array( array("Upaya Hukum","Appeals"),
            array("Banding paling lama 7 hari setelah putusan dijatuhkan. Kasasi paling lama 14 hari sejak putusan dibacakan. Tidak semua putusan bisa dikasasi.","Appeal within 7 days of the verdict. Cassation within 14 days of its reading. Not every verdict can go to cassation."),
            array("Mengajukan banding atau kasasi sesuai syarat.","To appeal or seek cassation if eligible."),
            array("Menyampaikan keberatan kepada penuntut umum.","To raise objections with the prosecutor."),
            array("Segera konsultasi, jangan menunggu hari terakhir.","Consult early, do not wait for the last day.") ),
        array( array("Pelaksanaan Putusan","Execution"),
            array("Putusan berkekuatan hukum tetap dilaksanakan oleh jaksa.","A final verdict is carried out by the prosecutor."),
            array("Diperlakukan manusiawi selama menjalani pidana.","To be treated humanely while serving the sentence."),
            array("Menerima restitusi bila dikabulkan.","To receive restitution if granted."),
            array("Simpan salinan putusan.","Keep a copy of the verdict.") ),
    );
    $extra = array(
        array( array("KTP, kronologi tertulis, bukti, dan data saksi.","ID card, written timeline, evidence and witness details."), array("Pemilik melapor ke polisi membawa STNK dan BPKB.","The owner reports to police with the vehicle documents.") ),
        array( array("Nomor laporan dan bukti tambahan.","Report number and additional evidence."), array("Polisi mengecek lokasi dan rekaman CCTV.","Police check the scene and CCTV footage.") ),
        array( array("Surat panggilan, identitas, dan nama pendamping.","Summons, ID and your lawyer or companion."), array("Terduga pelaku diidentifikasi, saksi diperiksa.","A suspect is identified and witnesses examined.") ),
        array( array("Salinan dakwaan dan bukti kerugian.","Copy of the indictment and proof of losses."), array("Jaksa mendakwa pelaku dengan pasal pencurian.","The prosecutor charges theft.") ),
        array( array("Jadwal sidang dan catatan kejadian.","Court schedule and your notes of events."), array("Pemilik bersaksi bahwa motor itu miliknya.","The owner testifies that the motorbike is theirs.") ),
        array( array("Catatan tanggal putusan dan salinannya.","The verdict date and a copy."), array("Hakim memutus setelah menilai alat bukti.","The judge decides after weighing the evidence.") ),
        array( array("Salinan putusan dan alasan keberatan.","The verdict copy and grounds of objection."), array("Terdakwa keberatan lalu mengajukan banding.","The defendant objects and appeals.") ),
        array( array("Putusan berkekuatan hukum tetap.","The final verdict."), array("Pidana dijalankan; barang bukti dikembalikan sesuai putusan.","The sentence is carried out; evidence is returned as ordered.") ),
    );
    foreach ( $tahap as $n => $t ) $tahap[$n] = array_merge( $t, $extra[$n] );
    ob_start(); ?>
<style>
.mp-alur{max-width:860px}.mp-alur details{border:1px solid rgba(201,168,106,.35);border-radius:14px;margin:0 0 12px}
.mp-alur details[open]{border-color:#c9a86a;box-shadow:0 0 22px rgba(201,168,106,.18)}
.mp-alur summary{display:flex;align-items:center;gap:14px;padding:14px 18px;cursor:pointer;font-weight:700;font-size:1.05rem;list-style:none}
.mp-alur summary::-webkit-details-marker{display:none}.mp-alur summary:after{content:"+";margin-left:auto;color:#c9a86a;font-size:1.4rem}
.mp-alur details[open] summary:after{content:"\2212"}
.mp-alur summary b{flex:0 0 34px;height:34px;border-radius:50%;background:#c9a86a;color:#0b1222;display:flex;align-items:center;justify-content:center;font-size:.9rem}
.mp-alur dl{margin:0;padding:0 18px 16px 66px;font-size:.95rem}.mp-alur dt{color:#c9a86a;font-weight:700;margin-top:10px}.mp-alur dd{margin:2px 0 0}
.mp-alur .aksi{display:flex;flex-wrap:wrap;gap:10px;margin:20px 0}.mp-alur .note{font-size:.85rem;opacity:.75}
@media(max-width:600px){.mp-alur dl{padding-left:18px}}
</style>
<div class="mp-alur">
<p><?php echo $i ? "Where is your case now? Tap a stage to see what happens and what your rights are." : "Kasusmu sedang di tahap mana? Ketuk salah satu tahap untuk melihat apa yang terjadi dan apa hakmu."; ?></p>
<?php foreach ( $tahap as $n => $t ) : ?>
<details<?php echo 0 === $n ? " open" : ""; ?>>
<summary><b><?php echo $n + 1; ?></b><span><?php echo esc_html( $t[0][ $i ] ); ?></span></summary>
<dl><?php foreach ( $label as $k => $l ) echo "<dt>" . esc_html( $l[ $i ] ) . "</dt><dd>" . esc_html( $t[ $k + 1 ][ $i ] ) . "</dd>"; ?></dl>
</details>
<?php endforeach; ?>
<div class="aksi">
<a class="btn btn--gold" href="<?php echo esc_url( home_url( "/pengaduan/" ) ); ?>"><?php echo $i ? "Send a complaint" : "Kirim pengaduan"; ?></a>
<a class="btn btn--ghost" href="<?php echo esc_url( home_url( "/bantuan-hukum/" ) ); ?>"><?php echo $i ? "Find legal aid" : "Cari bantuan hukum"; ?></a>
</div>
<p class="note"><?php echo $i ? "General overview based on Law No. 20 of 2025 (Criminal Procedure Code). Older cases may follow the previous code. This is not legal advice." : "Gambaran umum berdasarkan UU No. 20 Tahun 2025 (KUHAP). Perkara lama bisa masih memakai aturan sebelumnya. Ini bukan nasihat hukum."; ?></p>
</div>
<?php
    return $content . preg_replace( "/\n\s*/", "", ob_get_clean() );
}, 30 );