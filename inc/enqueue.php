<?php
/**
 * Scripts and styles.
 *
 * @package Titas_Malunggay_Tea
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Enqueue styles and scripts.
 */
function titas_theme_enqueue_assets() {
	// Styles.
	wp_enqueue_style(
		'titas-theme',
		TITAS_THEME_URI . '/assets/css/main.css',
		array(),
		TITAS_THEME_VERSION
	);

	// GSAP core + ScrollTrigger (vendored).
	wp_enqueue_script(
		'titas-gsap',
		TITAS_THEME_URI . '/assets/vendor/gsap.min.js',
		array(),
		'3.12.5',
		true
	);
	wp_enqueue_script(
		'titas-scrolltrigger',
		TITAS_THEME_URI . '/assets/vendor/ScrollTrigger.min.js',
		array( 'titas-gsap' ),
		'3.12.5',
		true
	);

	// Theme scripts.
	wp_enqueue_script(
		'titas-main',
		TITAS_THEME_URI . '/assets/js/main.js',
		array(),
		TITAS_THEME_VERSION,
		true
	);

	wp_localize_script( 'titas-main', 'titasData', array(
		'ajaxUrl'   => admin_url( 'admin-ajax.php' ),
		'homeUrl'   => home_url( '/' ),
		'wcActive'  => function_exists( 'titas_wc_active' ) && titas_wc_active(),
		'wcCartUrl' => function_exists( 'titas_wc_active' ) && titas_wc_active() ? esc_url_raw( rest_url( 'wc/store/v1/cart' ) ) : '',
		'wcCartLabelOne'  => __( 'Shopping cart, %s item', 'titas-malunggay-tea' ),
		'wcCartLabelMany' => __( 'Shopping cart, %s items', 'titas-malunggay-tea' ),
	) );

	if ( function_exists( 'titas_wc_active' ) && titas_wc_active() ) {
		wp_enqueue_style(
			'titas-woocommerce',
			TITAS_THEME_URI . '/assets/css/woocommerce.css',
			array( 'titas-theme' ),
			TITAS_THEME_VERSION
		);
		wp_enqueue_script(
			'titas-woocommerce',
			TITAS_THEME_URI . '/assets/js/woocommerce.js',
			array(),
			TITAS_THEME_VERSION,
			true
		);
	}

	if ( is_front_page() ) {
		wp_enqueue_script(
			'titas-hero',
			TITAS_THEME_URI . '/assets/js/hero.js',
			array( 'titas-gsap' ),
			TITAS_THEME_VERSION,
			true
		);
	}

	wp_enqueue_script(
		'titas-animations',
		TITAS_THEME_URI . '/assets/js/animations.js',
		array( 'titas-gsap', 'titas-scrolltrigger' ),
		TITAS_THEME_VERSION,
		true
	);

	// Comment reply script.
	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'titas_theme_enqueue_assets' );

/**
 * Ensure WooCommerce cart fragments are available for the header cart count.
 */
function titas_wc_enqueue_cart_fragments() {
	if ( function_exists( 'titas_wc_active' ) && titas_wc_active() && wp_script_is( 'wc-cart-fragments', 'registered' ) ) {
		wp_enqueue_script( 'wc-cart-fragments' );
	}
}
add_action( 'wp_enqueue_scripts', 'titas_wc_enqueue_cart_fragments', 20 );
