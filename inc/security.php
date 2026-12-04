<?php
/**
 * Beveiliging.
 *
 * @package ScoutingTC4Plus
 */

defined( 'ABSPATH' ) || exit;

/**
 * Uploads: geen Flash (SWF) meer, en SVG alleen voor beheerders.
 *
 * Het parent-thema staat SVG en SWF voor iedereen met uploadrechten toe, zonder de
 * inhoud te controleren. Een SVG kan JavaScript bevatten; een auteur zou daarmee
 * code kunnen laten draaien bij bezoekers of beheerders. Wil je SVG's voor meer
 * gebruikers toestaan, gebruik dan een plugin die ze opschoont (bijv. "Safe SVG").
 *
 * @param array $mimes Toegestane bestandstypes.
 * @return array
 */
function tc4plus_upload_mimes( $mimes ) {
	unset( $mimes['swf'] );
	if ( ! current_user_can( 'manage_options' ) ) {
		unset( $mimes['svg'], $mimes['svgz'] );
	}
	return $mimes;
}
add_filter( 'upload_mimes', 'tc4plus_upload_mimes', 20 );

/**
 * Eigen Google Maps API-sleutel.
 *
 * Het parent-thema gebruikt een sleutel die in de code staat en die alle groepen delen.
 * Zet in wp-config.php een eigen sleutel om die te vervangen:
 *
 *     define( 'TC4PLUS_GOOGLE_MAPS_KEY', 'jouw-sleutel' );
 */
if ( defined( 'TC4PLUS_GOOGLE_MAPS_KEY' ) && TC4PLUS_GOOGLE_MAPS_KEY ) {
	add_filter(
		'acf/settings/google_api_key',
		function () {
			return TC4PLUS_GOOGLE_MAPS_KEY;
		},
		20
	);

	add_action(
		'wp_enqueue_scripts',
		function () {
			tc4plus_replace_script( 'kaart-js', TC4PLUS_URI . '/assets/js/kaart.js', array( 'jquery' ), tc4plus_file_version( 'assets/js/kaart.js' ) );
			wp_localize_script( 'kaart-js', 'tc4plusMaps', array( 'key' => TC4PLUS_GOOGLE_MAPS_KEY ) );
		},
		30
	);
}
