<?php
/**
 * Hulpfuncties en Twig-uitbreidingen.
 *
 * @package ScoutingTC4Plus
 */

defined( 'ABSPATH' ) || exit;

/**
 * Geeft het post-ID terug van een WP_Post, Timber\Post of een getal.
 *
 * @param mixed $post Post-object of ID.
 * @return int
 */
function tc4plus_post_id( $post ) {
	if ( is_object( $post ) && isset( $post->ID ) ) {
		return (int) $post->ID;
	}
	return (int) $post;
}

/**
 * Korte samenvatting van een bericht, zonder ooit beveiligde inhoud te tonen.
 *
 * Vervangt `wp_trim_words( post.content )` en `scoutingnl_news_excerpt()` uit het
 * parent-thema. Die gebruikten de ruwe inhoud, waardoor tekst van berichten met een
 * wachtwoord in nieuwsblokken en archieven zichtbaar was. Deze versie rendert ook geen
 * blokken, wat archiefpagina's flink sneller maakt.
 *
 * @param mixed  $post  Post-object of ID.
 * @param int    $words Aantal woorden.
 * @param string $more  Tekst achter een afgekapte samenvatting.
 * @return string
 */
function tc4plus_excerpt( $post, $words = 25, $more = ' …' ) {
	$post = get_post( tc4plus_post_id( $post ) );
	if ( ! $post ) {
		return '';
	}
	if ( post_password_required( $post ) ) {
		return __( 'Dit bericht is beveiligd met een wachtwoord.', 'scouting-tc4-plus' );
	}

	$text = has_excerpt( $post ) ? $post->post_excerpt : $post->post_content;
	$text = excerpt_remove_blocks( $text );
	$text = strip_shortcodes( $text );
	$text = wp_strip_all_tags( $text );
	// Harde spaties uit geplakte tekst: anders telt wp_trim_words de hele tekst als één woord.
	$text = preg_replace( '~&nbsp;|&#160;|&#x0*a0;|\x{00A0}~iu', ' ', $text ) ?? $text;

	return wp_trim_words( $text, (int) $words, $more );
}

/**
 * Twig-functies die de templates van dit thema gebruiken.
 *
 * @param \Twig\Environment|\Twig_Environment $twig Twig.
 * @return mixed
 */
function tc4plus_twig_functions( $twig ) {
	$functions = array(
		'tc4plus_excerpt'        => 'tc4plus_excerpt',
		'post_password_required' => function ( $post ) {
			return post_password_required( tc4plus_post_id( $post ) );
		},
		'file_exists'            => 'file_exists',
	);
	foreach ( $functions as $name => $callable ) {
		if ( class_exists( '\Twig\TwigFunction' ) ) {
			$twig->addFunction( new \Twig\TwigFunction( $name, $callable ) );
		} elseif ( class_exists( 'Twig_SimpleFunction' ) ) {
			$twig->addFunction( new Twig_SimpleFunction( $name, $callable ) );
		}
	}
	return $twig;
}
add_filter( 'timber/twig', 'tc4plus_twig_functions' );

/**
 * Of het parent-thema (en daarmee Timber) beschikbaar is.
 *
 * @return bool
 */
function tc4plus_has_timber() {
	return class_exists( 'Timber' ) || class_exists( '\Timber\Timber' );
}
