<?php
/**
 * Context voor de templates: lay-out en banners op categoriepagina's.
 *
 * Zie ook 404.php en home.php in de hoofdmap van het thema.
 *
 * @package ScoutingTC4Plus
 */

defined( 'ABSPATH' ) || exit;

/**
 * Extra variabelen in de Timber-context.
 *
 * - tc4_layout: 'default', 'contentonly' (zonder menu en kruimelpad) of 'empty' (zonder header en footer).
 * - banner op categoriepagina's: eigen kop en afbeelding per categorie (Berichten > Categorieën).
 *
 * @param array $context Context.
 * @return array
 */
function tc4plus_timber_context( $context ) {
	if ( empty( $context['tc4_layout'] ) ) {
		$context['tc4_layout'] = 'default';
	}

	if ( is_category() && function_exists( 'get_field' ) ) {
		$term              = get_queried_object();
		$context['banner'] = array(
			'banner_tonen'     => 1,
			'type'             => 'laag',
			'kop'              => (string) get_field( 'banner_kop', $term ),
			'achtergrondbeeld' => get_field( 'banner_beeld', $term ) ?: null,
		);
	}

	return $context;
}
add_filter( 'timber_context', 'tc4plus_timber_context', 20 );

/**
 * Rendert een pagina in een van de eigen lay-outs (gebruikt door de paginasjablonen).
 *
 * @param string $layout 'contentonly' of 'empty'.
 */
function tc4plus_render_page_layout( $layout ) {
	$context               = Timber::get_context();
	$context['post']       = Timber::query_post();
	$context['tc4_layout'] = $layout;
	$context['banner']     = ( 'empty' === $layout || ! function_exists( 'get_field' ) ) ? null : get_field( 'banner', $context['post']->ID );
	Timber::render( array( 'page.twig', 'index.twig' ), $context );
}
