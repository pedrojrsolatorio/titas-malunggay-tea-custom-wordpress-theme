<?php
/**
 * Theme setup.
 *
 * @package Titas_Malunggay_Tea
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Theme supports.
 */
function titas_theme_setup() {
	load_theme_textdomain( 'titas-malunggay-tea', TITAS_THEME_DIR . '/languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'custom-logo', array(
		'height'      => 60,
		'width'       => 240,
		'flex-height' => true,
		'flex-width'  => true,
	) );
	add_theme_support( 'html5', array(
		'search-form',
		'comment-form',
		'comment-list',
		'gallery',
		'caption',
		'style',
		'script',
		'navigation-widgets',
	) );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'align-wide' );

	// WooCommerce (inert when the plugin is inactive).
	add_theme_support( 'woocommerce', array(
		'thumbnail_image_width' => 600,
		'single_image_width'    => 900,
		'product_grid'          => array(
			'default_columns' => 3,
			'default_rows'    => 1,
			'min_columns'     => 2,
			'max_columns'     => 4,
		),
	) );
	add_theme_support( 'wc-product-gallery-zoom' );
	add_theme_support( 'wc-product-gallery-lightbox' );
	add_theme_support( 'wc-product-gallery-slider' );

	// Image sizes.
	add_image_size( 'titas-hero', 1920, 1080, true );
	add_image_size( 'titas-banner', 1600, 560, true );
	add_image_size( 'titas-card', 800, 600, true );
	add_image_size( 'titas-product', 900, 1100, true );
	add_image_size( 'titas-square', 700, 700, true );

	// Main navigation.
	register_nav_menus( array(
		'primary' => __( 'Primary Menu', 'titas-malunggay-tea' ),
		'footer'  => __( 'Footer Menu', 'titas-malunggay-tea' ),
	) );
}
add_action( 'after_setup_theme', 'titas_theme_setup' );

/**
 * Content width.
 */
function titas_theme_content_width() {
	$GLOBALS['content_width'] = apply_filters( 'titas_theme_content_width', 1200 );
}
add_action( 'after_setup_theme', 'titas_theme_content_width', 0 );

/**
 * Widget areas.
 */
function titas_theme_widgets_init() {
	register_sidebar( array(
		'name'          => __( 'Blog Sidebar', 'titas-malunggay-tea' ),
		'id'            => 'sidebar-1',
		'description'   => __( 'Widgets shown on blog posts and archives.', 'titas-malunggay-tea' ),
		'before_widget' => '<section id="%1$s" class="widget %2$s">',
		'after_widget'  => '</section>',
		'before_title'  => '<h2 class="widget-title">',
		'after_title'   => '</h2>',
	) );
}
add_action( 'widgets_init', 'titas_theme_widgets_init' );

/**
 * Excerpt length and more.
 */
function titas_theme_excerpt_length( $length ) {
	return 24;
}
add_filter( 'excerpt_length', 'titas_theme_excerpt_length' );

function titas_theme_excerpt_more( $more ) {
	return '&hellip;';
}
add_filter( 'excerpt_more', 'titas_theme_excerpt_more' );

/**
 * Body classes.
 */
function titas_theme_body_classes( $classes ) {
	if ( is_front_page() ) {
		$classes[] = 'is-front-page';
	}
	if ( is_singular() ) {
		$classes[] = 'is-singular';
	}
	return $classes;
}
add_filter( 'body_class', 'titas_theme_body_classes' );

/**
 * Fallback for primary menu (hardcoded nav is default; this only runs if menu assigned).
 */
function titas_theme_primary_menu_fallback() {
	echo '<ul class="nav-menu">';
	echo '<li><a href="' . esc_url( home_url( '/' ) ) . '">' . esc_html__( 'Home', 'titas-malunggay-tea' ) . '</a></li>';
	echo '</ul>';
}
