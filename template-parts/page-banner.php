<?php
/**
 * Page banner partial.
 * Renders breadcrumbs, title, and optional intro on interior pages.
 *
 * @package Titas_Malunggay_Tea
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$title = get_the_title();
if ( is_post_type_archive( 'events' ) ) {
	$title = __( 'Events', 'titas-malunggay-tea' );
} elseif ( is_home() || is_singular( 'post' ) ) {
	$title = get_option( 'page_for_posts' ) ? get_the_title( (int) get_option( 'page_for_posts' ) ) : __( 'News', 'titas-malunggay-tea' );
	if ( is_singular( 'post' ) ) {
		$title = get_the_title();
	}
} elseif ( is_404() ) {
	$title = __( 'Page Not Found', 'titas-malunggay-tea' );
} elseif ( is_search() ) {
	$title = __( 'Search Results', 'titas-malunggay-tea' );
}

$intro = '';
if ( is_singular() && function_exists( 'get_field' ) ) {
	$intro = get_field( 'banner_intro' );
}

$banner_id = 0;
if ( is_singular() && function_exists( 'get_field' ) ) {
	$banner_id = (int) get_field( 'banner_image' );
}
$banner_url = $banner_id ? wp_get_attachment_image_url( $banner_id, 'full' ) : '';
if ( ! $banner_url ) {
	$banner_url = titas_fallback_banner_url();
}
?>

<section class="page-banner<?php echo $banner_url ? ' page-banner--image' : ''; ?>"
	<?php if ( $banner_url ) : ?>
		style="--banner-bg: url('<?php echo esc_url( $banner_url ); ?>')"
	<?php endif; ?>>
	<div class="page-banner-overlay" aria-hidden="true"></div>
	<div class="container page-banner-content">
		<?php titas_breadcrumbs(); ?>
		<h1 class="page-title"><?php echo esc_html( $title ); ?></h1>
		<?php if ( $intro ) : ?>
			<p class="page-intro"><?php echo esc_html( $intro ); ?></p>
		<?php endif; ?>
	</div>
</section>
