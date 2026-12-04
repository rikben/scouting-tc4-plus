<?php
/**
 * Theme supports en het uitschakelen of vervangen van parent-functies.
 *
 * Het parent-thema registreert zijn filters tijdens het laden van functions.php. De
 * child laadt eerder, dus we halen ze weg in after_setup_theme of init, als beide
 * functions.php-bestanden geladen zijn.
 *
 * @package ScoutingTC4Plus
 */

defined( 'ABSPATH' ) || exit;

/**
 * Theme supports en het uitzetten van parent-filters.
 */
function tc4plus_setup() {
	// WordPress (en Yoast) beheren de <title>; html-header.twig zet hem niet meer zelf.
	add_theme_support( 'title-tag' );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );
	add_theme_support( 'align-wide' );
	add_editor_style( 'assets/css/editor.css' );

	// Parent zet om ELK blok (ook elke foto in een galerij, elk lijstitem en elk
	// WooCommerce-onderdeel) een .container-div. Wij doen dat alleen op het hoogste niveau.
	remove_filter( 'render_block', 'scoutingnl_wrap_block', 10 );

	// Parent schakelt de klassieke [gallery]-shortcode volledig uit.
	remove_filter( 'the_content', 'scoutingnl_verwijder_gallery_shortcode', 0 );

	// Parent haalt alle ?ver= van CSS/JS weg; daardoor zien bezoekers na een update oude bestanden.
	remove_filter( 'style_loader_src', 'verwijder_css_js_versienummer', 10 );
	remove_filter( 'script_loader_src', 'verwijder_css_js_versienummer', 10 );

	// Beheerbalk weer tonen voor ingelogde gebruikers (de parent verbergt hem voor iedereen).
	// De instelling "Toon werkbalk bij het bekijken van de site" staat al standaard in het profiel.
	remove_filter( 'show_admin_bar', '__return_false' );
}
add_action( 'after_setup_theme', 'tc4plus_setup', 20 );

/**
 * RSS-links terug in de <head> (de parent haalt ze weg in init).
 */
function tc4plus_restore_feed_links() {
	add_action( 'wp_head', 'feed_links', 2 );
}
add_action( 'init', 'tc4plus_restore_feed_links', 20 );

/**
 * Extra body-classes.
 *
 * @param string[] $classes Classes.
 * @return string[]
 */
function tc4plus_body_class( $classes ) {
	$classes[] = 'tc4plus';
	return $classes;
}
add_filter( 'body_class', 'tc4plus_body_class' );

/**
 * Melding in wp-admin als het parent-thema of Timber ontbreekt.
 */
function tc4plus_admin_notice_requirements() {
	if ( tc4plus_has_timber() || ! current_user_can( 'switch_themes' ) ) {
		return;
	}
	echo '<div class="notice notice-error"><p>';
	echo esc_html__( 'Scouting TC4 Plus heeft het parent-thema "scoutingnl 2020" en de plugin Timber nodig. Installeer en activeer Timber.', 'scouting-tc4-plus' );
	echo '</p></div>';
}
add_action( 'admin_notices', 'tc4plus_admin_notice_requirements' );
