<?php
/**
 * Updates via GitHub Releases.
 *
 * De repository staat in style.css als "Update URI". WordPress (6.1+) vraagt dan niet
 * bij WordPress.org naar een nieuwe versie, maar via het filter update_themes_github.com.
 * Een update is beschikbaar zodra er op GitHub een release is met een hoger
 * versienummer en een zip-bestand (dat maakt .github/workflows/release.yml).
 *
 * Een andere repository gebruiken (bijvoorbeeld een eigen fork), of updates uitzetten,
 * kan in wp-config.php:
 *
 *     define( 'TC4PLUS_UPDATE_REPO', 'account/repository' );
 *     define( 'TC4PLUS_UPDATE_REPO', false ); // geen updates
 *
 * Let op: wie een release kan maken in die repository, kan code op je website zetten.
 * Gebruik dus alleen een repository die je zelf beheert.
 *
 * @package ScoutingTC4Plus
 */

namespace ScoutingTC4Plus\Updates;

defined( 'ABSPATH' ) || exit;

add_filter( 'update_themes_github.com', __NAMESPACE__ . '\\check_for_update', 10, 3 );
add_action( 'admin_post_tc4plus_release_notes', __NAMESPACE__ . '\\release_notes_page' );

/**
 * De GitHub-repository ("account/naam") waar updates vandaan komen, of '' als updates uit staan.
 *
 * @param string $update_uri De Update URI uit style.css.
 * @return string
 */
function repository( $update_uri ) {
	if ( defined( 'TC4PLUS_UPDATE_REPO' ) ) {
		$repo = (string) TC4PLUS_UPDATE_REPO;
	} elseif ( 'github.com' === wp_parse_url( (string) $update_uri, PHP_URL_HOST ) ) {
		$repo = trim( (string) wp_parse_url( (string) $update_uri, PHP_URL_PATH ), '/' );
	} else {
		$repo = '';
	}
	return preg_match( '~^[\w.-]+/[\w.-]+$~', $repo ) ? $repo : '';
}

/**
 * Geeft WordPress de gegevens van de nieuwste release.
 *
 * @param array|false $update     Updategegevens (standaard false).
 * @param array       $theme_data Headers van het thema.
 * @param string      $stylesheet Map van het thema.
 * @return array|false
 */
function check_for_update( $update, $theme_data, $stylesheet ) {
	if ( get_stylesheet() !== $stylesheet ) {
		return $update;
	}
	$repo    = repository( $theme_data['UpdateURI'] ?? '' );
	$release = $repo ? latest_release( $repo ) : null;
	if ( ! $release || ! $release['package'] ) {
		return $update;
	}
	return array(
		'theme'   => $stylesheet,
		'version' => $release['version'],
		// WordPress opent deze link in een venster binnen het beheer; GitHub staat dat niet toe.
		'url'     => admin_url( 'admin-post.php?action=tc4plus_release_notes' ),
		'package' => $release['package'],
	);
}

/**
 * Pagina "Bekijk details van versie …": de release-opmerkingen van GitHub.
 */
function release_notes_page() {
	if ( ! current_user_can( 'switch_themes' ) && ! current_user_can( 'update_themes' ) ) {
		wp_die( esc_html__( 'Je hebt geen toegang tot deze pagina.', 'scouting-tc4-plus' ), 403 );
	}
	$theme   = wp_get_theme( get_stylesheet() );
	$repo    = repository( $theme->get( 'UpdateURI' ) );
	$release = $repo ? latest_release( $repo ) : null;
	if ( ! $release ) {
		wp_die( esc_html__( 'Er is geen informatie over een nieuwe versie gevonden.', 'scouting-tc4-plus' ) );
	}

	header( 'Content-Type: text/html; charset=utf-8' );
	printf(
		'<!DOCTYPE html><html lang="nl"><head><meta charset="utf-8"><title>%1$s</title><style>body{font:15px/1.6 -apple-system,BlinkMacSystemFont,"Segoe UI",sans-serif;margin:2rem auto;max-width:46rem;padding:0 1.5rem;color:#1d2327}a{color:#2271b1}</style></head><body><h1>%1$s</h1>%2$s<p><a href="%3$s" target="_blank" rel="noopener">%4$s</a></p></body></html>',
		esc_html( sprintf( '%s %s', $theme->get( 'Name' ), $release['version'] ) ),
		wp_kses_post( $release['notes'] ? $release['notes'] : '<p>' . esc_html__( 'Geen release-opmerkingen.', 'scouting-tc4-plus' ) . '</p>' ),
		esc_url( $release['url'] ),
		esc_html__( 'Bekijk deze versie op GitHub', 'scouting-tc4-plus' )
	);
	exit;
}

/**
 * De nieuwste release van GitHub. Wordt 6 uur onthouden (bij een fout 1 uur), behalve
 * als je in Dashboard → Updates op "Opnieuw controleren" klikt.
 *
 * @param string $repo Repository ("account/naam").
 * @return array|null
 */
function latest_release( $repo ) {
	$cache_key = 'tc4plus_release_' . md5( $repo );
	$forced    = isset( $_GET['force-check'] ) && current_user_can( 'update_themes' ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
	$cached    = $forced ? false : get_site_transient( $cache_key );
	if ( is_array( $cached ) ) {
		return $cached ? $cached : null;
	}

	$response = wp_remote_get(
		'https://api.github.com/repos/' . $repo . '/releases/latest',
		array(
			'timeout' => 10,
			'headers' => array(
				// "full" geeft naast Markdown ook de opgemaakte HTML van de release-opmerkingen.
				'Accept'     => 'application/vnd.github.full+json',
				'User-Agent' => 'WordPress-theme-updater',
			),
		)
	);
	$body = json_decode( wp_remote_retrieve_body( $response ), true );
	if ( is_wp_error( $response ) || 200 !== wp_remote_retrieve_response_code( $response ) || ! is_array( $body ) ) {
		set_site_transient( $cache_key, array(), HOUR_IN_SECONDS );
		return null;
	}

	$package = '';
	foreach ( (array) ( $body['assets'] ?? array() ) as $asset ) {
		if ( ! empty( $asset['browser_download_url'] ) && preg_match( '~\.zip$~i', (string) ( $asset['name'] ?? '' ) ) ) {
			$package = (string) $asset['browser_download_url'];
			break;
		}
	}

	$release = array(
		'version' => ltrim( (string) ( $body['tag_name'] ?? '' ), 'vV' ),
		'url'     => (string) ( $body['html_url'] ?? '' ),
		'notes'   => (string) ( $body['body_html'] ?? '' ),
		'package' => $package,
	);
	if ( ! preg_match( '~^\d+(\.\d+)*~', $release['version'] ) ) {
		set_site_transient( $cache_key, array(), HOUR_IN_SECONDS );
		return null;
	}
	set_site_transient( $cache_key, $release, 6 * HOUR_IN_SECONDS );
	return $release;
}
