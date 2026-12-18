<?php
/** Ilustrasi Dewi Keadilan (SVG beranimasi) untuk halaman Bantuan Hukum. */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function mp_justice_enqueue() {
	wp_enqueue_style(
		'mp-justice',
		get_theme_file_uri( 'assets/css/justice.css' ),
		array(),
		filemtime( get_theme_file_path( 'assets/css/justice.css' ) )
	);
}

function mp_justice_svg() {
	ob_start();
	?>
<svg class="justice-svg" viewBox="0 0 400 540" role="img" aria-label="Ilustrasi Dewi Keadilan memegang timbangan dan pedang">
	<circle class="j-halo" cx="230" cy="220" r="172"/>
	<circle class="j-halo j-halo2" cx="230" cy="220" r="136"/>
	<g class="j-ped">
		<rect class="j-fill" x="96" y="486" width="268" height="14"/>
		<rect class="j-fill" x="72" y="500" width="316" height="16"/>
		<rect class="j-fill" x="48" y="516" width="364" height="14"/>
	</g>
	<g class="j-figure">
		<g class="j-gown">
			<path class="j-fill" d="M212 142Q230 132 248 142L256 196C264 290 284 400 312 486H148C176 400 196 290 204 196Z"/>
			<path class="j-line" d="M230 204V486M212 236C204 320 188 404 168 486M248 236C256 320 272 404 292 486M221 300C216 360 208 424 198 486M239 300C244 360 252 424 262 486"/>
			<path class="j-line" d="M212 150l40 42"/>
		</g>
		<rect class="j-fill" x="222" y="116" width="16" height="28"/>
		<ellipse class="j-fill" cx="230" cy="98" rx="20" ry="24"/>
		<path class="j-line" d="M210 92c0-20 10-30 20-30s20 10 20 30"/>
		<circle class="j-fill" cx="230" cy="58" r="10"/>
		<g class="j-tail">
			<path class="j-line" d="M250 96c18-2 30 8 44 2M250 99c16 8 32 18 46 14"/>
		</g>
		<rect class="j-band" x="209" y="92" width="42" height="9" rx="2"/>

		<!-- Lengan dan timbangan -->
		<path class="j-arm-o" d="M212 156Q156 198 102 152"/>
		<path class="j-arm-i" d="M212 156Q156 198 102 152"/>
		<line class="j-line" x1="100" y1="150" x2="100" y2="82"/>
		<g class="j-beam">
			<line class="j-beamline" x1="40" y1="80" x2="160" y2="80"/>
			<circle class="j-fill" cx="100" cy="80" r="6"/>
			<g class="j-pan j-pan-l">
				<path class="j-line" d="M40 80L14 128M40 80L66 128"/>
				<path class="j-fill" d="M14 128H66a26 16 0 0 1-52 0Z"/>
			</g>
			<g class="j-pan j-pan-r">
				<path class="j-line" d="M160 80L134 128M160 80L186 128"/>
				<path class="j-fill" d="M134 128H186a26 16 0 0 1-52 0Z"/>
			</g>
		</g>

		<!-- Lengan dan pedang -->
		<path class="j-arm-o" d="M248 156Q312 186 312 236"/>
		<path class="j-arm-i" d="M248 156Q312 186 312 236"/>
		<g class="j-sword">
			<circle class="j-fill" cx="312" cy="214" r="5"/>
			<rect class="j-fill" x="309" y="218" width="6" height="18"/>
			<rect class="j-fill" x="294" y="236" width="36" height="7" rx="2"/>
			<path class="j-blade" d="M306 244h12l-6 242z"/>
			<path class="j-glint" d="M312 252V478" pathLength="100"/>
		</g>
	</g>
</svg>
	<?php
	return ob_get_clean();
}
