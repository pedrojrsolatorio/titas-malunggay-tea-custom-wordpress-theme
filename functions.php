<?php
/**
 * Tita's Malunggay Tea theme functions.
 *
 * @package Titas_Malunggay_Tea
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'TITAS_THEME_VERSION', '1.0.4' );
define( 'TITAS_THEME_DIR', get_template_directory() );
define( 'TITAS_THEME_URI', get_template_directory_uri() );

require_once TITAS_THEME_DIR . '/inc/setup.php';
require_once TITAS_THEME_DIR . '/inc/enqueue.php';
require_once TITAS_THEME_DIR . '/inc/cpt.php';
require_once TITAS_THEME_DIR . '/inc/scf.php';
require_once TITAS_THEME_DIR . '/inc/template-tags.php';
require_once TITAS_THEME_DIR . '/inc/contact-form.php';
require_once TITAS_THEME_DIR . '/inc/roles.php';
require_once TITAS_THEME_DIR . '/inc/woocommerce.php';
