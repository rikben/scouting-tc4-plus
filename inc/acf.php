<?php
/**
 * ACF: JSON-locaties en aanvullingen op veldgroepen van het parent-thema.
 *
 * @package ScoutingTC4Plus
 */

defined( 'ABSPATH' ) || exit;

/**
 * Veldgroepen die je in wp-admin bewerkt, worden in de child opgeslagen.
 *
 * (De verbeterde versie verwees hier naar een functie die niet bestond, wat op
 * PHP 8 een fatale fout gaf bij het opslaan van een veldgroep.)
 *
 * @return string
 */
function tc4plus_acf_json_save_point() {
	return TC4PLUS_DIR . '/acf-json';
}

/**
 * Veldgroepen laden uit zowel het parent-thema als de child.
 *
 * @param string[] $paths Paden.
 * @return string[]
 */
function tc4plus_acf_json_load_point( $paths ) {
	$paths[] = get_template_directory() . '/acf-json';
	$paths[] = TC4PLUS_DIR . '/acf-json';
	return array_values( array_unique( $paths ) );
}

/**
 * Filters registreren na het parent-thema.
 */
function tc4plus_acf_json_paths() {
	add_filter( 'acf/settings/save_json', 'tc4plus_acf_json_save_point', 20 );
	add_filter( 'acf/settings/load_json', 'tc4plus_acf_json_load_point', 20 );
}
add_action( 'after_setup_theme', 'tc4plus_acf_json_paths' );

/**
 * Bannervelden ook bij kalenderitems tonen (de parent toont ze alleen bij
 * pagina's en berichten, terwijl het kalendersjabloon de banner wel gebruikt).
 *
 * @param array $group Veldgroep.
 * @return array
 */
function tc4plus_extend_banner_location( $group ) {
	if ( isset( $group['key'] ) && 'group_5f3101f9e7a52' === $group['key'] && is_array( $group['location'] ) ) {
		$group['location'][] = array(
			array(
				'param'    => 'post_type',
				'operator' => '==',
				'value'    => 'kalenderitems',
			),
		);
	}
	return $group;
}
add_filter( 'acf/load_field_group', 'tc4plus_extend_banner_location' );
