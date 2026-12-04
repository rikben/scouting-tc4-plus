<?php
/**
 * Foto's openen in de vergroting (lightbox) van WordPress.
 *
 * WordPress opent alleen afbeeldingen zonder link in de vergroting. Staat een galerij of
 * afbeelding op "Link naar: Mediabestand", dan opent een klik het losse bestand in de
 * browser. Dit bestand zet zulke afbeeldingen om, vlak voordat WordPress ze weergeeft:
 *
 * - afbeeldingen en galerijfoto's met een link naar hun eigen bestand;
 * - galerijen van vóór WordPress 5.9: die hebben nog geen losse afbeeldingsblokken en
 *   kregen daardoor nooit een vergroting.
 *
 * Afbeeldingen met een eigen link of een link naar de bijlagepagina blijven gewone links.
 * De inhoud in de database verandert niet.
 *
 * Uitzetten: add_filter( 'tc4plus_lightbox_media_links', '__return_false' );
 *
 * @package ScoutingTC4Plus
 */

defined( 'ABSPATH' ) || exit;

/**
 * Past de blokgegevens aan vanaf het buitenste blok.
 *
 * Op dat moment heeft WordPress de binnenste blokken nog niet aangemaakt. Zo werkt het in
 * elke WordPress-versie, ook voor galerijen in groepen en kolommen.
 *
 * @param array         $parsed_block Blokgegevens.
 * @param array         $source_block Oorspronkelijke blokgegevens.
 * @param WP_Block|null $parent_block Bovenliggend blok, of null voor een buitenste blok.
 * @return array
 */
function tc4plus_lightbox_block_data( $parsed_block, $source_block = array(), $parent_block = null ) {
	// In de RSS-feed (bijvoorbeeld voor de Scouting App) werkt een vergroting niet; daar blijven de links.
	if ( null !== $parent_block || is_feed() || ! apply_filters( 'tc4plus_lightbox_media_links', true ) ) {
		return $parsed_block;
	}
	return tc4plus_lightbox_convert_block( $parsed_block );
}
// Vóór de eigen aanpassingen van het galerijblok (prioriteit 10).
add_filter( 'render_block_data', 'tc4plus_lightbox_block_data', 5, 3 );

/**
 * Zet een blok en alle blokken erin om.
 *
 * @param array $block Blokgegevens.
 * @return array
 */
function tc4plus_lightbox_convert_block( $block ) {
	$name = $block['blockName'] ?? '';

	if ( 'core/gallery' === $name && empty( $block['innerBlocks'] ) && false !== strpos( (string) ( $block['innerHTML'] ?? '' ), 'blocks-gallery-item' ) ) {
		$block = tc4plus_lightbox_upgrade_old_gallery( $block );
	} elseif ( 'core/image' === $name && 'media' === ( $block['attrs']['linkDestination'] ?? '' ) ) {
		$block = tc4plus_lightbox_unlink_image( $block );
	}

	if ( ! empty( $block['innerBlocks'] ) ) {
		$block['innerBlocks'] = array_map( 'tc4plus_lightbox_convert_block', $block['innerBlocks'] );
	}
	return $block;
}

/**
 * Afbeelding met een link naar het eigen bestand: link weg, vergroting aan.
 *
 * @param array $block Blokgegevens van core/image.
 * @return array
 */
function tc4plus_lightbox_unlink_image( $block ) {
	if ( isset( $block['attrs']['lightbox']['enabled'] ) && false === $block['attrs']['lightbox']['enabled'] ) {
		return $block;
	}

	$strip = static function ( $html ) {
		return is_string( $html ) ? preg_replace( '~<a\b[^>]*>\s*(<img\b[^>]*>)\s*</a>~i', '$1', $html, 1 ) : $html;
	};
	$html = $strip( (string) ( $block['innerHTML'] ?? '' ) );
	if ( $html === ( $block['innerHTML'] ?? '' ) ) {
		return $block; // Geen link rond de afbeelding gevonden.
	}

	$block['innerHTML']                = $html;
	$block['innerContent']             = array_map( $strip, $block['innerContent'] ?? array() );
	$block['attrs']['linkDestination'] = 'none';
	$block['attrs']['lightbox']        = array( 'enabled' => true );
	unset( $block['attrs']['href'], $block['attrs']['linkTarget'], $block['attrs']['rel'], $block['attrs']['linkClass'] );
	return $block;
}

/**
 * Galerij van vóór WordPress 5.9 (één blok met een <ul> erin) omzetten naar de huidige
 * opbouw met een afbeeldingsblok per foto, zoals de editor doet als je de pagina opent.
 *
 * @param array $block Blokgegevens van core/gallery.
 * @return array
 */
function tc4plus_lightbox_upgrade_old_gallery( $block ) {
	$attrs   = $block['attrs'] ?? array();
	$link_to = $attrs['linkTo'] ?? 'none';
	$html    = (string) $block['innerHTML'];

	// Links naar bijlagepagina's laten we zoals ze zijn.
	if ( ! in_array( $link_to, array( 'none', 'media', 'file' ), true )
		|| ! preg_match( '~^\s*<(?:figure|ul)\b[^>]*\bclass="([^"]*)"~i', $html, $outer )
		|| ! preg_match_all( '~<li\b[^>]*\bblocks-gallery-item\b[^>]*>(.*?)</li>~is', $html, $items ) ) {
		return $block;
	}

	$size         = sanitize_html_class( $attrs['sizeSlug'] ?? 'large' );
	$inner_blocks = array();
	foreach ( $items[1] as $item ) {
		if ( ! preg_match( '~<img\b[^>]*>~i', $item, $img ) ) {
			continue;
		}
		$id      = preg_match( '~\bdata-id="(\d+)"~', $img[0], $m ) || preg_match( '~\bwp-image-(\d+)\b~', $img[0], $m ) ? (int) $m[1] : 0;
		$caption = preg_match( '~<figcaption\b[^>]*>(.*?)</figcaption>~is', $item, $c ) ? trim( $c[1] ) : '';
		$figure  = '<figure class="wp-block-image size-' . $size . '">' . $img[0]
			. ( '' !== $caption ? '<figcaption class="wp-element-caption">' . $caption . '</figcaption>' : '' )
			. '</figure>';

		$image_attrs = array(
			'sizeSlug'        => $size,
			'linkDestination' => 'none',
			'lightbox'        => array( 'enabled' => true ),
		);
		if ( $id ) {
			$image_attrs = array( 'id' => $id ) + $image_attrs;
		}
		$inner_blocks[] = array(
			'blockName'    => 'core/image',
			'attrs'        => $image_attrs,
			'innerBlocks'  => array(),
			'innerHTML'    => $figure,
			'innerContent' => array( $figure ),
		);
	}
	if ( ! $inner_blocks ) {
		return $block;
	}

	// Klassen van de oude galerij behouden (kolommen, bijsnijden, uitlijning, eigen klassen).
	$classes = array_diff( preg_split( '~\s+~', trim( $outer[1] ) ), array( 'wp-block-gallery', 'has-nested-images', '' ) );
	if ( ! preg_grep( '~^columns-~', $classes ) ) {
		$classes[] = 'columns-default';
	}
	$caption = preg_match( '~<figcaption\b[^>]*\bblocks-gallery-caption\b[^>]*>(.*?)</figcaption>~is', $html, $c ) ? trim( $c[1] ) : '';

	$open  = '<figure class="' . esc_attr( implode( ' ', array_merge( array( 'wp-block-gallery', 'has-nested-images' ), $classes ) ) ) . '">';
	$close = ( '' !== $caption ? '<figcaption class="blocks-gallery-caption wp-element-caption">' . $caption . '</figcaption>' : '' ) . '</figure>';

	$block['attrs']['linkTo'] = 'none';
	unset( $block['attrs']['ids'], $block['attrs']['images'] );
	$block['innerBlocks']  = $inner_blocks;
	$block['innerHTML']    = $open . $close;
	$block['innerContent'] = array_merge( array( $open ), array_fill( 0, count( $inner_blocks ), null ), array( $close ) );
	return $block;
}
