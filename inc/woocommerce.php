<?php
/**
 * WooCommerce.
 *
 * Het parent-thema meldt geen WooCommerce-ondersteuning aan en heeft er geen opmaak
 * voor. De winkelpagina's lopen via header.php/footer.php van het parent-thema
 * (page-plugin.twig), zodat menu, banner en footer gewoon zichtbaar blijven.
 *
 * @package ScoutingTC4Plus
 */

defined( 'ABSPATH' ) || exit;

/**
 * Theme supports voor WooCommerce.
 */
function tc4plus_woocommerce_setup() {
	add_theme_support(
		'woocommerce',
		array(
			'thumbnail_image_width' => 450,
			'single_image_width'    => 800,
			'product_grid'          => array(
				'default_columns' => 3,
				'default_rows'    => 4,
				'min_columns'     => 1,
				'max_columns'     => 4,
			),
		)
	);
	add_theme_support( 'wc-product-gallery-zoom' );
	add_theme_support( 'wc-product-gallery-lightbox' );
	add_theme_support( 'wc-product-gallery-slider' );
}
add_action( 'after_setup_theme', 'tc4plus_woocommerce_setup' );

/**
 * Eigen wrapper rond de WooCommerce-templates (WooCommerce zet anders een tweede
 * #main in de pagina) en geen zijbalk (het thema heeft geen sidebar.php).
 */
function tc4plus_woocommerce_wrappers() {
	if ( ! class_exists( 'WooCommerce' ) ) {
		return;
	}
	remove_action( 'woocommerce_before_main_content', 'woocommerce_output_content_wrapper', 10 );
	remove_action( 'woocommerce_after_main_content', 'woocommerce_output_content_wrapper_end', 10 );
	remove_action( 'woocommerce_sidebar', 'woocommerce_get_sidebar', 10 );

	add_action( 'woocommerce_before_main_content', 'tc4plus_woocommerce_wrapper_start', 10 );
	add_action( 'woocommerce_after_main_content', 'tc4plus_woocommerce_wrapper_end', 10 );

	// Het thema toont al een kruimelpad via Yoast of Breadcrumb NavXT.
	if ( function_exists( 'yoast_breadcrumb' ) || function_exists( 'bcn_display' ) ) {
		remove_action( 'woocommerce_before_main_content', 'woocommerce_breadcrumb', 20 );
	}
}
add_action( 'init', 'tc4plus_woocommerce_wrappers' );

/**
 * Begin wrapper.
 */
function tc4plus_woocommerce_wrapper_start() {
	echo '<div id="container-page" class="container no-padding tc4plus-woocommerce">';
}

/**
 * Einde wrapper.
 */
function tc4plus_woocommerce_wrapper_end() {
	echo '</div>';
}

/**
 * Opmaak voor WooCommerce, alleen als WooCommerce actief is.
 */
function tc4plus_woocommerce_styles() {
	if ( class_exists( 'WooCommerce' ) ) {
		wp_enqueue_style( 'tc4plus-woocommerce', TC4PLUS_URI . '/assets/css/woocommerce.css', array( 'tc4plus-style' ), tc4plus_file_version( 'assets/css/woocommerce.css' ) );
	}
}
add_action( 'wp_enqueue_scripts', 'tc4plus_woocommerce_styles', 30 );
