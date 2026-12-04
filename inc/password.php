<?php
/**
 * Wachtwoordbeveiligde pagina's en berichten.
 *
 * Het parent-thema toont inhoud via Timber's `post.content`. Timber 1.x toont daarbij
 * standaard GEEN wachtwoordformulier, waardoor beveiligde inhoud voor iedereen zichtbaar
 * was. We lossen dit op twee plekken op:
 *
 * 1. De Timber-filter hieronder: `post.content` geeft het formulier terug.
 * 2. De templates (partials/tc4plus-content.twig) controleren het zelf ook nog,
 *    zodat het ook werkt als Timber zich anders gedraagt.
 *
 * Samenvattingen (nieuwsblokken, archief, zoeken) gaan via tc4plus_excerpt().
 *
 * @package ScoutingTC4Plus
 */

defined( 'ABSPATH' ) || exit;

add_filter( 'timber/post/content/show_password_form_for_protected', '__return_true' );

/**
 * Nettere opmaak van het wachtwoordformulier en een melding na een fout wachtwoord.
 *
 * @param string       $output Formulier-HTML.
 * @param WP_Post|null $post   Bericht.
 * @return string
 */
function tc4plus_password_form( $output, $post = null ) {
	$cookie = 'wp-postpass_' . COOKIEHASH;
	if ( isset( $_COOKIE[ $cookie ] ) ) {
		$notice = '<p class="tc4plus-password-error" role="alert">' .
			esc_html__( 'Het ingevulde wachtwoord is niet juist voor deze pagina. Probeer het opnieuw.', 'scouting-tc4-plus' ) .
			'</p>';
		$output = preg_replace( '~(<form\b[^>]*>)~', '$1' . $notice, $output, 1 );
	}
	// Eigen container: plugins die een pagina zelf weergeven (zoals PostX) zetten de inhoud
	// zonder container in de pagina, waardoor het formulier tegen de linkerrand stond.
	// Binnen een kolom is een extra container onschuldig (breedte 100%, geen opvulling).
	return '<div class="container no-padding tc4plus-protected-wrap"><div class="tc4plus-protected">' . $output . '</div></div>';
}
add_filter( 'the_password_form', 'tc4plus_password_form', 20, 2 );
