<?php
/**
 * Gepatchte kopie van de parent-CSS.
 *
 * Sommige regels in de parent-CSS kun je vanuit een child-stylesheet niet netjes
 * terugdraaien. `html *{font-size:16px}` geeft elk element een vaste lettergrootte.
 * Een override met dezelfde specificiteit zou ook alle kop- en alinea-groottes van
 * het thema overschrijven. Daarom maken we bij de eerste paginaweergave een
 * aangepaste kopie van de parent-CSS in wp-content/uploads/scouting-tc4-plus/.
 *
 * Wijzigt de parent-CSS (update), dan wordt automatisch een nieuwe kopie gemaakt.
 * Lukt het schrijven niet, dan valt het thema terug op de originele parent-CSS; de
 * child-CSS bevat voor de belangrijkste problemen ook een minder volledige fallback.
 *
 * Uitzetten kan met: add_filter( 'tc4plus_patch_parent_css', '__return_false' );
 *
 * @package ScoutingTC4Plus
 */

defined( 'ABSPATH' ) || exit;

// Ophogen als de patches hieronder veranderen, dan wordt de kopie opnieuw gemaakt.
define( 'TC4PLUS_PARENT_CSS_PATCH', '3' );

/**
 * URL en versie van de parent-CSS die geladen moet worden.
 *
 * @return array{url:string,ver:string}
 */
function tc4plus_parent_stylesheet() {
	$source   = get_template_directory() . '/style.css';
	$original = array(
		'url' => get_template_directory_uri() . '/style.css',
		'ver' => wp_get_theme( get_template() )->get( 'Version' ),
	);

	if ( ! apply_filters( 'tc4plus_patch_parent_css', true ) || ! is_readable( $source ) ) {
		return $original;
	}

	$uploads = wp_get_upload_dir();
	if ( ! empty( $uploads['error'] ) ) {
		return $original;
	}

	$hash = substr( md5( filemtime( $source ) . '|' . filesize( $source ) . '|' . TC4PLUS_PARENT_CSS_PATCH . '|' . get_template_directory_uri() ), 0, 12 );
	$dir  = trailingslashit( $uploads['basedir'] ) . 'scouting-tc4-plus';
	$file = $dir . '/parent-' . $hash . '.css';
	$url  = trailingslashit( $uploads['baseurl'] ) . 'scouting-tc4-plus/parent-' . $hash . '.css';

	if ( ! file_exists( $file ) ) {
		$css = file_get_contents( $source ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents
		if ( false === $css || ! wp_mkdir_p( $dir ) ) {
			return $original;
		}
		$tmp = $file . '.' . wp_generate_password( 8, false ) . '.tmp';
		// phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_file_put_contents
		if ( false === file_put_contents( $tmp, tc4plus_patch_parent_css( $css ) ) || ! rename( $tmp, $file ) ) {
			wp_delete_file( $tmp );
			return $original;
		}
		foreach ( (array) glob( $dir . '/parent-*.css' ) as $old ) {
			if ( $old && $old !== $file ) {
				wp_delete_file( $old );
			}
		}
	}

	return array(
		'url' => $url,
		'ver' => $hash,
	);
}

/**
 * Past de parent-CSS aan.
 *
 * @param string $css Originele CSS.
 * @return string
 */
function tc4plus_patch_parent_css( $css ) {
	// Relatieve url()'s (fonts, achtergronden) laten wijzen naar de map van het parent-thema.
	$base = trailingslashit( wp_make_link_relative( get_template_directory_uri() ) );
	$css  = preg_replace_callback(
		'~url\(\s*([\'"]?)(?!data:|https?:|//|/|#)([^\'")]+)\1\s*\)~i',
		function ( $m ) use ( $base ) {
			return 'url(' . $m[1] . $base . $m[2] . $m[1] . ')';
		},
		$css
	);

	$replacements = array(
		// 1. Vaste 16px op elk element weg: tekst erft weer de grootte van zijn blok.
		//    (vet, cursief en links in grote tekst, lettergrootte op groepen en kolommen).
		'html *{box-sizing:border-box;font-size:16px;position:relative}' => 'html *{box-sizing:border-box;position:relative}body{font-size:16px}',
		// 2. Focusrand niet meer verbergen (toetsenbordgebruikers zien anders niet waar ze zijn).
		'*:focus{outline:none}'                                          => '',
		// 3. Centreren werkte niet: "margin:inherit auto" is ongeldige CSS.
		'.aligncenter{float:none;margin:inherit auto}'                   => '.aligncenter{float:none;margin-left:auto;margin-right:auto}',
	);
	$css = str_replace( array_keys( $replacements ), array_values( $replacements ), $css );

	// 4. Linkkleur van de hoofdkleur niet toepassen op knoppen (gaf groene tekst op knoppen).
	//    :where() houdt de specificiteit gelijk aan het origineel.
	$css = preg_replace(
		'~body\.([a-z]+)-main a,body\.\1-main code\{~',
		'body.$1-main a:where(:not(.wp-element-button,.wp-block-button__link,.button,.wc-block-components-button,.gb-btn)),body.$1-main code{',
		$css
	);

	return "/* Gepatchte kopie van de CSS van het parent-thema, gemaakt door Scouting TC4 Plus. Niet bewerken. */\n" . $css;
}
