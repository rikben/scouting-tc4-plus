<?php
/**
 * Scouting TC4 Plus
 *
 * Child theme voor het Scouting Nederland TC4-thema ("scoutingnl 2020").
 * Alle aanpassingen staan in de map inc/, per onderwerp één bestand.
 *
 * @package ScoutingTC4Plus
 */

defined( 'ABSPATH' ) || exit;

define( 'TC4PLUS_VERSION', wp_get_theme( get_stylesheet() )->get( 'Version' ) ?: '1.0.0' );
define( 'TC4PLUS_DIR', get_stylesheet_directory() );
define( 'TC4PLUS_URI', get_stylesheet_directory_uri() );

$tc4plus_modules = array(
	'helpers',     // Kleine hulpfuncties en Twig-uitbreidingen.
	'setup',       // Theme supports en parent-functies die we vervangen of uitzetten.
	'assets',      // CSS/JS: volgorde, lokale bibliotheken, jQuery van WordPress, lokale fonts.
	'parent-css',  // Gepatchte kopie van de parent-CSS (lettergroottes, focus, linkkleuren).
	'blocks',      // Gutenberg: container-wrapper, galerijen, eigen ACF-blokken.
	'lightbox',    // Foto's met een link naar het bestand openen in de vergroting.
	'content',     // Geplakte tekst met harde spaties netjes laten afbreken.
	'password',    // Wachtwoordbeveiligde pagina's en berichten.
	'templates',   // 404-pagina, berichtenpagina, banners op categorie- en kalenderpagina's.
	'acf',         // ACF JSON-locaties en aanvullingen op veldgroepen.
	'forms',       // Contact Form 7 en reCAPTCHA.
	'rss',         // Opgeschoonde RSS-feed voor de Scouting App.
	'security',    // Uploads, API-sleutels.
	'woocommerce', // WooCommerce-ondersteuning.
	'updater',     // Updates via GitHub Releases (zie Update URI in style.css).
);

foreach ( $tc4plus_modules as $tc4plus_module ) {
	require_once TC4PLUS_DIR . '/inc/' . $tc4plus_module . '.php';
}
unset( $tc4plus_modules, $tc4plus_module );
