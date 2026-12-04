<?php
/**
 * RSS-feed voor de Scouting App: uitgelichte afbeelding vooraan en zo min mogelijk HTML.
 *
 * Overgenomen uit de verbeterde versie, met twee fixes:
 * - rtrim( $content, '<br>' ) haalde losse tekens (<, b, r, >) weg en kon zo tags
 *   als </ul> kapotmaken; nu wordt alleen een echte <br> aan het eind verwijderd.
 * - Werkt ook als er geen globale $post is.
 *
 * Uitzetten kan met: add_filter( 'tc4plus_clean_rss', '__return_false' );
 *
 * @package ScoutingTC4Plus
 */

defined( 'ABSPATH' ) || exit;

/**
 * Schoont de feed-inhoud op en zet de uitgelichte afbeelding ervoor.
 *
 * @param string $content Inhoud.
 * @return string
 */
function tc4plus_rss_content( $content ) {
	if ( ! apply_filters( 'tc4plus_clean_rss', true ) ) {
		return $content;
	}
	$post = get_post();
	if ( ! $post || post_password_required( $post ) ) {
		return $content;
	}

	// <div>'s weg, inhoud behouden.
	$content = preg_replace( '~</?div\b[^>]*>~i', '', $content );
	// Alinea's naar regeleinden.
	$content = preg_replace( '~<p\b[^>]*>(.*?)</p>~is', '$1<br>', $content );
	// Losse regeleinden en een <br> aan het eind weg.
	$content = str_replace( array( "\r\n", "\r", "\n" ), '', $content );
	$content = preg_replace( '~(?:\s*<br\s*/?>)+\s*$~i', '', $content );

	if ( has_post_thumbnail( $post ) ) {
		$image = get_the_post_thumbnail( $post, 'large' );
	} else {
		$image = '<img src="' . esc_url( TC4PLUS_URI . '/assets/img/news-placeholder.png' ) . '" alt="' . esc_attr( get_the_title( $post ) ) . '" />';
	}

	return $image . $content;
}
add_filter( 'the_excerpt_rss', 'tc4plus_rss_content' );
add_filter( 'the_content_feed', 'tc4plus_rss_content' );
