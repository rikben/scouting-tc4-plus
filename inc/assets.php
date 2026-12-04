<?php
/**
 * CSS en JavaScript.
 *
 * - Volgorde: Bootstrap → parent-CSS → child-CSS, zodat de child geen !important nodig heeft.
 * - jQuery van WordPress zelf in plaats van jQuery 1.11.3 van code.jquery.com.
 * - Bootstrap, Popper, imagesLoaded en Font Awesome lokaal in plaats van via CDN's.
 * - Poppins, Roboto Slab lokaal in plaats van via Google Fonts (de bestanden zitten al in het parent-thema).
 * - Versienummers op alle bestanden, zodat browsers na een update de nieuwe versie laden.
 *
 * @package ScoutingTC4Plus
 */

defined( 'ABSPATH' ) || exit;

/**
 * Vervangt de bron van een al geregistreerde stylesheet.
 *
 * @param string   $handle Handle.
 * @param string   $src    Nieuwe URL.
 * @param string[] $deps   Afhankelijkheden.
 * @param string   $ver    Versie.
 */
function tc4plus_replace_style( $handle, $src, $deps = array(), $ver = null ) {
	$enqueued = wp_style_is( $handle, 'enqueued' );
	wp_deregister_style( $handle );
	wp_register_style( $handle, $src, $deps, $ver );
	if ( $enqueued ) {
		wp_enqueue_style( $handle );
	}
}

/**
 * Vervangt de bron van een al geregistreerd script.
 *
 * @param string   $handle    Handle.
 * @param string   $src       Nieuwe URL.
 * @param string[] $deps      Afhankelijkheden.
 * @param string   $ver       Versie.
 * @param bool     $in_footer In de footer laden.
 */
function tc4plus_replace_script( $handle, $src, $deps = array(), $ver = null, $in_footer = true ) {
	$enqueued = wp_script_is( $handle, 'enqueued' );
	wp_deregister_script( $handle );
	wp_register_script( $handle, $src, $deps, $ver, $in_footer );
	if ( $enqueued ) {
		wp_enqueue_script( $handle );
	}
}

/**
 * @font-face-regels voor de lettertypes die al in het parent-thema zitten.
 *
 * @return string
 */
function tc4plus_font_face_css() {
	$fonts = get_template_directory_uri() . '/assets/fonts/';
	$faces = array(
		array( 'Poppins', 'Poppins-Light.otf', 300, 'normal', 'opentype' ),
		array( 'Poppins', 'Poppins-Regular.otf', 400, 'normal', 'opentype' ),
		array( 'Poppins', 'Poppins-Italic.otf', 400, 'italic', 'opentype' ),
		array( 'Poppins', 'Poppins-Medium.otf', 500, 'normal', 'opentype' ),
		array( 'Poppins', 'Poppins-SemiBold.otf', 600, 'normal', 'opentype' ),
		array( 'Poppins', 'Poppins-Bold.otf', 700, 'normal', 'opentype' ),
		array( 'Poppins', 'Poppins-Black.otf', 900, 'normal', 'opentype' ),
		array( 'Roboto Slab', 'RobotoSlab-Bold.ttf', 700, 'normal', 'truetype' ),
	);
	$css = '';
	foreach ( $faces as $face ) {
		list( $family, $file, $weight, $style, $format ) = $face;
		$css .= sprintf(
			"@font-face{font-family:'%s';src:url('%s') format('%s');font-weight:%d;font-style:%s;font-display:swap}\n",
			$family,
			esc_url( $fonts . $file ),
			$format,
			$weight,
			$style
		);
	}
	return $css;
}

/**
 * Zet alle CSS en JS goed. Draait na het parent-thema (prioriteit 10).
 */
function tc4plus_enqueue_assets() {
	$parent_version = wp_get_theme( get_template() )->get( 'Version' );
	$vendor         = TC4PLUS_URI . '/assets/vendor';
	$scripts        = wp_scripts();

	// 1. jQuery van WordPress in plaats van jQuery 1.11.3 (bekende beveiligingslekken).
	// De parent-scripts gebruiken de globale $, dus die zetten we na jquery-core terug.
	if ( isset( $scripts->registered['jquery-core'] ) ) {
		$jquery_version = $scripts->registered['jquery-core']->ver;
		$enqueued       = wp_script_is( 'jquery', 'enqueued' );
		wp_deregister_script( 'jquery' );
		wp_register_script( 'jquery', false, array( 'jquery-core', 'jquery-migrate' ), $jquery_version );
		wp_add_inline_script( 'jquery-core', 'window.$ = window.jQuery;' );
		if ( $enqueued ) {
			wp_enqueue_script( 'jquery' );
		}
	}

	// 2. Bibliotheken lokaal in plaats van via CDN's.
	tc4plus_replace_style( 'bootstrap-style', $vendor . '/bootstrap/bootstrap.min.css', array(), '4.2.1' );
	tc4plus_replace_style( 'font-awesome-5-style', $vendor . '/fontawesome/css/all.min.css', array(), '5.2.0' );
	tc4plus_replace_script( 'popper-js', $vendor . '/popper/popper.min.js', array(), '1.12.9' );
	tc4plus_replace_script( 'bootstrap-js', $vendor . '/bootstrap/bootstrap.min.js', array( 'jquery', 'popper-js' ), '4.2.1' );
	tc4plus_replace_script( 'imagesloaded-js', $vendor . '/imagesloaded/imagesloaded.pkgd.min.js', array( 'jquery' ), '3.1.8' );

	// 3. Google Fonts vervangen door de lokale bestanden van het parent-thema.
	foreach ( array( 'poppins-google-fonts-style', 'roboto-google-fonts-style' ) as $handle ) {
		tc4plus_replace_style( $handle, false );
	}
	wp_add_inline_style( 'poppins-google-fonts-style', tc4plus_font_face_css() );

	// 4. Versienummers op de eigen scripts van het parent-thema.
	foreach ( array( 'cookie-js', 'bxslider', 'lazysizes-js', 'lazysizes-unveil-js', 'thema-js', 'kaart-js' ) as $handle ) {
		if ( isset( $scripts->registered[ $handle ] ) && empty( $scripts->registered[ $handle ]->ver ) ) {
			$scripts->registered[ $handle ]->ver = $parent_version;
		}
	}
	if ( isset( $scripts->registered['thema-js'] ) ) {
		$scripts->registered['thema-js']->deps[] = 'jquery';
	}

	// 5. Parent-CSS (gepatcht, zie inc/parent-css.php) en daarna de child-CSS.
	$parent_css = tc4plus_parent_stylesheet();
	wp_deregister_style( 'thema-style' );
	wp_register_style(
		'thema-style',
		$parent_css['url'],
		array( 'bootstrap-style', 'font-awesome-5-style', 'poppins-google-fonts-style', 'roboto-google-fonts-style' ),
		$parent_css['ver']
	);
	wp_enqueue_style( 'thema-style' );

	wp_enqueue_style( 'tc4plus-style', get_stylesheet_uri(), array( 'thema-style' ), tc4plus_file_version( 'style.css' ) );
	wp_enqueue_style( 'tc4plus-butterfly', TC4PLUS_URI . '/assets/css/butterfly.css', array( 'tc4plus-style' ), tc4plus_file_version( 'assets/css/butterfly.css' ) );

	wp_enqueue_script(
		'tc4plus',
		TC4PLUS_URI . '/assets/js/tc4plus.js',
		array(),
		tc4plus_file_version( 'assets/js/tc4plus.js' ),
		array(
			'in_footer' => true,
			'strategy'  => 'defer',
		)
	);
}
add_action( 'wp_enqueue_scripts', 'tc4plus_enqueue_assets', 20 );

/**
 * Versienummer op basis van de wijzigingsdatum van een bestand in de child.
 *
 * @param string $relative_path Pad binnen het thema.
 * @return string
 */
function tc4plus_file_version( $relative_path ) {
	$file = TC4PLUS_DIR . '/' . $relative_path;
	return file_exists( $file ) ? TC4PLUS_VERSION . '.' . filemtime( $file ) : TC4PLUS_VERSION;
}

/**
 * Markeert vroeg in de <head> dat JavaScript werkt, zodat de scroll-animaties
 * pas iets verbergen als het script ze ook weer kan tonen. Laadt het script
 * niet binnen 3 seconden, dan wordt alles alsnog getoond.
 */
function tc4plus_js_flag() {
	wp_print_inline_script_tag(
		"document.documentElement.classList.add('tc4plus-js');" .
		"setTimeout(function(){if(!window.tc4plusReady){document.documentElement.classList.add('tc4plus-no-anim');}},3000);"
	);
}
add_action( 'wp_head', 'tc4plus_js_flag', 1 );
