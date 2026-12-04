<?php
/**
 * Gutenberg-blokken.
 *
 * @package ScoutingTC4Plus
 */

defined( 'ABSPATH' ) || exit;

/**
 * Markeert blokken op het hoogste niveau van de inhoud.
 *
 * WordPress geeft $parent_block alleen mee voor blokken die ín een ander blok staan.
 *
 * @param array         $parsed_block Blok.
 * @param array         $source_block Origineel blok.
 * @param WP_Block|null $parent_block Bovenliggend blok.
 * @return array
 */
function tc4plus_mark_top_level_block( $parsed_block, $source_block = array(), $parent_block = null ) {
	if ( null === $parent_block ) {
		$parsed_block['tc4plusTopLevel'] = true;
	}
	return $parsed_block;
}
add_filter( 'render_block_data', 'tc4plus_mark_top_level_block', 10, 3 );

/**
 * Zet standaardblokken op het hoogste niveau in een container, net als het
 * parent-thema, maar niet meer om elk binnenblok heen. Dat brak galerijen,
 * knoppenrijen, lijsten, kolommen en WooCommerce-blokken.
 *
 * - Volle breedte (alignfull): geen container, het blok loopt van rand tot rand.
 * - Brede uitlijning (alignwide): een bredere container.
 * - ACF-blokken van het thema hebben al een eigen container.
 *
 * @param string $content Blok-HTML.
 * @param array  $block   Blok.
 * @return string
 */
function tc4plus_wrap_block( $content, $block ) {
	if ( empty( $block['tc4plusTopLevel'] ) || '' === trim( (string) $content ) ) {
		return $content;
	}
	if ( defined( 'REST_REQUEST' ) && REST_REQUEST ) {
		return $content;
	}

	$name = isset( $block['blockName'] ) ? (string) $block['blockName'] : '';
	if ( 0 === strpos( $name, 'acf/' ) ) {
		return $content;
	}

	$align = isset( $block['attrs']['align'] ) ? $block['attrs']['align'] : '';
	if ( 'full' === $align ) {
		return $content;
	}

	$class = ( 'wide' === $align ) ? 'gb-standard container-wide' : 'gb-standard container no-padding';
	return '<div class="' . esc_attr( $class ) . '">' . $content . '</div>';
}
add_filter( 'render_block', 'tc4plus_wrap_block', 10, 2 );

/**
 * Geen inline <style> bij de klassieke galerij; de opmaak staat in style.css.
 */
add_filter( 'use_default_gallery_style', '__return_false' );

/**
 * Eigen ACF-blokken: "Laatste nieuws" en "Knop".
 */
function tc4plus_register_acf_blocks() {
	if ( ! function_exists( 'acf_register_block_type' ) ) {
		return;
	}

	acf_register_block_type(
		array(
			'name'            => 'latest_news_block',
			'title'           => __( 'Laatste nieuws items', 'scouting-tc4-plus' ),
			'description'     => __( 'Toont automatisch de nieuwste berichten.', 'scouting-tc4-plus' ),
			'render_callback' => 'tc4plus_render_latest_news_block',
			'category'        => 'scouting-blocks',
			'icon'            => 'screenoptions',
			'keywords'        => array( 'nieuws', 'berichten', 'laatste' ),
		)
	);

	acf_register_block_type(
		array(
			'name'            => 'button_block',
			'title'           => __( 'Knop', 'scouting-tc4-plus' ),
			'description'     => __( 'Knop in de Scouting-stijl.', 'scouting-tc4-plus' ),
			'render_callback' => 'tc4plus_render_button_block',
			'category'        => 'scouting-blocks',
			'icon'            => 'button',
			'keywords'        => array( 'knop', 'button' ),
		)
	);
}
add_action( 'acf/init', 'tc4plus_register_acf_blocks' );

/**
 * Basiscontext voor ACF-blokken.
 *
 * @param array $block      Blok.
 * @param bool  $is_preview Voorbeeld in de editor.
 * @return array
 */
function tc4plus_block_context( $block, $is_preview ) {
	$context               = Timber::get_context();
	$context['block']      = $block;
	$context['fields']     = get_fields();
	$context['is_preview'] = $is_preview;
	return $context;
}

/**
 * Blok "Laatste nieuws items".
 *
 * @param array  $block      Blok.
 * @param string $content    Inhoud.
 * @param bool   $is_preview Voorbeeld.
 */
function tc4plus_render_latest_news_block( $block, $content = '', $is_preview = false ) {
	if ( ! tc4plus_has_timber() ) {
		return;
	}
	$context    = tc4plus_block_context( $block, $is_preview );
	$post_count = ! empty( $context['fields']['post_count'] ) ? (int) $context['fields']['post_count'] : 3;
	$query      = array(
		'post_type'           => 'post',
		'posts_per_page'      => $post_count,
		'ignore_sticky_posts' => true,
		'has_password'        => false, // Beveiligde berichten niet in het overzicht.
	);

	// Als er een categorie is gekozen, alleen berichten uit die categorie.
	if ( ! empty( $context['fields']['titel'][0] ) ) {
		$term           = $context['fields']['titel'][0];
		$query['cat']   = is_object( $term ) ? (int) $term->term_id : (int) $term;
	}

	$context['featured'] = Timber::get_posts( $query );
	Timber::render( 'gutenberg-blocks/gb-latest-news-items.twig', $context );
}

/**
 * Blok "Knop".
 *
 * @param array  $block      Blok.
 * @param string $content    Inhoud.
 * @param bool   $is_preview Voorbeeld.
 */
function tc4plus_render_button_block( $block, $content = '', $is_preview = false ) {
	if ( ! tc4plus_has_timber() ) {
		return;
	}
	Timber::render( 'gutenberg-blocks/gb-button.twig', tc4plus_block_context( $block, $is_preview ) );
}
