<?php
/**
 * Contact Form 7 en reCAPTCHA.
 *
 * @package ScoutingTC4Plus
 */

defined( 'ABSPATH' ) || exit;

/**
 * Of de reCAPTCHA-koppeling van Contact Form 7 actief is.
 *
 * @return bool
 */
function tc4plus_cf7_recaptcha_active() {
	if ( ! class_exists( 'WPCF7_RECAPTCHA' ) || ! method_exists( 'WPCF7_RECAPTCHA', 'get_instance' ) ) {
		return false;
	}
	$service = WPCF7_RECAPTCHA::get_instance();
	return is_object( $service ) && method_exists( $service, 'is_active' ) && $service->is_active();
}

/**
 * De reCAPTCHA-badge mag alleen weg als het formulier zelf de vermelding van Google
 * toont. Dat doen we hieronder, dus de badge verbergen we alleen in dat geval.
 *
 * @param string[] $classes Body-classes.
 * @return string[]
 */
function tc4plus_recaptcha_body_class( $classes ) {
	if ( tc4plus_cf7_recaptcha_active() ) {
		$classes[] = 'tc4plus-recaptcha-verborgen';
	}
	return $classes;
}
add_filter( 'body_class', 'tc4plus_recaptcha_body_class' );

/**
 * Verplichte reCAPTCHA-vermelding onder elk Contact Form 7-formulier.
 *
 * @param string $html Formulier-HTML.
 * @return string
 */
function tc4plus_recaptcha_notice( $html ) {
	if ( ! tc4plus_cf7_recaptcha_active() ) {
		return $html;
	}
	$notice = sprintf(
		/* translators: 1: privacy URL, 2: terms URL */
		__( 'Deze site is beschermd met reCAPTCHA. Het <a href="%1$s">privacybeleid</a> en de <a href="%2$s">servicevoorwaarden</a> van Google zijn van toepassing.', 'scouting-tc4-plus' ),
		'https://policies.google.com/privacy',
		'https://policies.google.com/terms'
	);
	return $html . '<p class="tc4plus-recaptcha-notice">' . wp_kses( $notice, array( 'a' => array( 'href' => array() ) ) ) . '</p>';
}
add_filter( 'wpcf7_form_elements', 'tc4plus_recaptcha_notice' );
