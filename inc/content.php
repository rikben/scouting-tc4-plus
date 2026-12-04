<?php
/**
 * Tekstcorrecties in de inhoud.
 *
 * Geplakte tekst bevat soms harde spaties (&nbsp;) tussen álle woorden. Voor de browser is
 * zo'n alinea één lang woord. Het parent-thema laat te lange woorden afbreken
 * (overflow-wrap: break-word), dus valt de regelovergang midden in een woord:
 * "bi" aan het eind van de regel en "jeenkomsten" op de volgende.
 *
 * Bij het weergeven zetten we per alinea, kop, lijstitem of tabelcel een reeks van vier of
 * meer met harde spaties verbonden woorden om naar gewone spaties. Losse harde spaties,
 * zoals in "€ 300", blijven staan. De inhoud in de database verandert niet.
 *
 * Uitzetten: add_filter( 'tc4plus_fix_pasted_nbsp', '__return_false' );
 *
 * @package ScoutingTC4Plus
 */

defined( 'ABSPATH' ) || exit;

/** Een harde spatie, als teken of als HTML-entiteit. */
const TC4PLUS_NBSP = '~&nbsp;|&#160;|&#x0*a0;|\x{00A0}~iu';

/** Vier of meer woorden die met harde spaties aan elkaar vastzitten. */
const TC4PLUS_NBSP_RUN = '~[^\s\x{00A0}]+(?:\x{00A0}[^\s\x{00A0}]+){3,}~u';

/**
 * Zet geplakte reeksen harde spaties om naar gewone spaties.
 *
 * @param string $html HTML van de inhoud.
 * @return string
 */
function tc4plus_fix_pasted_nbsp( $html ) {
	// Geen harde spaties (of geen geldige UTF-8): niets te doen.
	if ( ! is_string( $html ) || 1 !== preg_match( TC4PLUS_NBSP, $html ) || ! apply_filters( 'tc4plus_fix_pasted_nbsp', true ) ) {
		return $html;
	}

	$tokens = preg_split( '~(<[^>]*>)~', $html, -1, PREG_SPLIT_DELIM_CAPTURE );
	$group  = array(); // Teksttokens van het huidige tekstblok (een alinea, lijstitem, ...).
	$skip   = 0;       // Binnen <pre>, <code>, <script> enz. blijft alles zoals het is.

	$flush = static function () use ( &$tokens, &$group ) {
		if ( $group ) {
			$text = '';
			foreach ( $group as $i ) {
				$text .= preg_replace( TC4PLUS_NBSP, "\u{00A0}", $tokens[ $i ] );
			}
			if ( preg_match( TC4PLUS_NBSP_RUN, $text ) ) {
				foreach ( $group as $i ) {
					$tokens[ $i ] = preg_replace( TC4PLUS_NBSP, ' ', $tokens[ $i ] );
				}
			}
		}
		$group = array();
	};

	foreach ( $tokens as $i => $token ) {
		if ( '' === $token ) {
			continue;
		}
		if ( '<' === $token[0] ) {
			if ( preg_match( '~^<(/?)(pre|code|kbd|samp|script|style|textarea)\b~i', $token, $m ) ) {
				$flush();
				$skip = max( 0, $skip + ( '/' === $m[1] ? -1 : 1 ) );
			} elseif ( preg_match( '~^</?(p|li|dt|dd|h[1-6]|td|th|caption|figcaption|blockquote|div|section|article|aside|header|footer|figure|summary|details|ul|ol|dl|table|tr|br|hr|button)\b~i', $token ) ) {
				// Begin of einde van een tekstblok; vet, cursief en links horen bij de tekst eromheen.
				$flush();
			}
			continue;
		}
		if ( ! $skip ) {
			$group[] = $i;
		}
	}
	$flush();

	return implode( '', $tokens );
}
// Na do_blocks, wpautop en shortcodes, zodat ook blokken en klassieke inhoud meedoen.
add_filter( 'the_content', 'tc4plus_fix_pasted_nbsp', 20 );
add_filter( 'widget_block_content', 'tc4plus_fix_pasted_nbsp', 20 );
add_filter( 'widget_text_content', 'tc4plus_fix_pasted_nbsp', 20 );
