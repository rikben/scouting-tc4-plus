<?php
/**
 * Template Name: Homepagina
 *
 * Twee functies, net als in het parent-thema:
 * - als paginasjabloon "Homepagina" (voorpagina met slider): het parent-sjabloon;
 * - als berichtenpagina (Instellingen > Lezen > Berichtenpagina, of "Je laatste
 *   berichten" op de voorpagina): WordPress gebruikt home.php daar automatisch voor.
 *   Het parent-thema toonde dan alleen de inhoud van het nieuwste bericht; nu een
 *   overzicht van berichten met paginanummers.
 *
 * @package ScoutingTC4Plus
 */

defined( 'ABSPATH' ) || exit;

if ( ! is_home() ) {
	require get_template_directory() . '/home.php';
	return;
}

$tc4plus_posts_page    = (int) get_option( 'page_for_posts' );
$context               = Timber::get_context();
$context['posts']      = Timber::get_posts();
$context['pagination'] = Timber::get_pagination();
$context['cat_naam']   = $tc4plus_posts_page ? get_the_title( $tc4plus_posts_page ) : __( 'Nieuws', 'scouting-tc4-plus' );
$context['banner']     = ( $tc4plus_posts_page && function_exists( 'get_field' ) ) ? get_field( 'banner', $tc4plus_posts_page ) : null;

Timber::render( array( 'archive.twig', 'index.twig' ), $context );
