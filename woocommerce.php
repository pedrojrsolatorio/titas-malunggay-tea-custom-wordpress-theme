<?php
/**
 * WooCommerce template.
 *
 * Used for shop archives, product categories/tags, and single products via
 * titas_wc_template_include(). Cart, checkout, and account pages use page.php.
 *
 * @package Titas_Malunggay_Tea
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$title      = function_exists( 'titas_wc_banner_title' ) ? titas_wc_banner_title() : get_the_title();
$banner_url = function_exists( 'titas_wc_banner_image_url' ) ? titas_wc_banner_image_url() : '';
?>

<section class="page-banner<?php echo $banner_url ? ' page-banner--image' : ''; ?>"
	<?php if ( $banner_url ) : ?>
		style="--banner-bg: url('<?php echo esc_url( $banner_url ); ?>')"
	<?php endif; ?>>
	<div class="page-banner-overlay" aria-hidden="true"></div>
	<div class="container page-banner-content">
		<?php titas_breadcrumbs(); ?>
		<h1 class="page-title"><?php echo esc_html( $title ); ?></h1>
	</div>
</section>

<main id="main-content" class="site-main site-main--shop" role="main">
	<div class="container">
		<?php
		do_action( 'woocommerce_before_main_content' );
		woocommerce_content();
		do_action( 'woocommerce_after_main_content' );
		?>
	</div>
</main>

<?php
get_footer();
