<?php
/**
 * 404-pagina.
 *
 * Het parent-thema vroeg het veld "page_not_found" op, maar het veld in Site Settings
 * heet "pagina_niet_gevonden" (en geeft een URL terug). Daardoor toonde de 404-pagina
 * de inhoud van de laatst gepubliceerde pagina. Nu: de ingestelde pagina, of anders
 * een standaardtekst met zoekformulier.
 *
 * @package ScoutingTC4Plus
 */

defined( 'ABSPATH' ) || exit;

$tc4plus_page_id = 0;
if ( function_exists( 'get_field' ) ) {
	$tc4plus_setting = get_field( 'pagina_niet_gevonden', 'option' );
	if ( ! $tc4plus_setting ) {
		$tc4plus_setting = get_field( 'page_not_found', 'option' );
	}
	if ( is_numeric( $tc4plus_setting ) ) {
		$tc4plus_page_id = (int) $tc4plus_setting;
	} elseif ( is_object( $tc4plus_setting ) && isset( $tc4plus_setting->ID ) ) {
		$tc4plus_page_id = (int) $tc4plus_setting->ID;
	} elseif ( is_string( $tc4plus_setting ) && '' !== $tc4plus_setting ) {
		$tc4plus_page_id = url_to_postid( $tc4plus_setting );
	}
}

$context             = Timber::get_context();
$context['post']     = ( $tc4plus_page_id && 'publish' === get_post_status( $tc4plus_page_id ) ) ? Timber::get_post( $tc4plus_page_id ) : null;
$context['zoekterm'] = '';

Timber::render( array( '404.twig', 'index.twig' ), $context );
