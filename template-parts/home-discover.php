<?php
/**
 * Homepage: discover malunggay.
 *
 * @package Titas_Malunggay_Tea
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$f = function_exists( 'get_field' ) ? 'get_field' : null;

$eyebrow  = $f ? $f( 'discover_eyebrow' ) : __( 'Meet Moringa Oleifera', 'titas-malunggay-tea' );
$heading  = $f ? $f( 'discover_heading' ) : '';
$text     = $f ? $f( 'discover_text' ) : '';
$image_id = $f ? (int) $f( 'discover_image' ) : 0;
$cta_label = $f ? $f( 'discover_cta_label' ) : __( 'Learn About Malunggay', 'titas-malunggay-tea' );
$cta_link  = $f && $f( 'discover_cta_link' ) ? $f( 'discover_cta_link' ) : titas_page_url( 'learn-about-malunggay' );

if ( ! $heading && ! $text ) {
	return;
}

$img_url = $image_id ? wp_get_attachment_image_url( $image_id, 'banner' ) : '';
if ( ! $img_url && file_exists( TITAS_THEME_DIR . '/reference/malunggay2.jpg' ) ) {
	$img_url = TITAS_THEME_URI . '/reference/malunggay2.jpg';
}
?>

<section class="section section-discover" id="discover">
	<div class="container discover-grid">

		<div class="discover-visual" data-reveal>
			<?php if ( $img_url ) : ?>
				<img src="<?php echo esc_url( $img_url ); ?>"
					alt="<?php esc_attr_e( 'Moringa oleifera leaves', 'titas-malunggay-tea' ); ?>"
					loading="lazy" width="800" height="600">
			<?php endif; ?>
		</div>

		<div class="discover-copy" data-reveal>
			<?php if ( $eyebrow ) : ?>
				<p class="section-eyebrow"><?php echo esc_html( $eyebrow ); ?></p>
			<?php endif; ?>
			<?php if ( $heading ) : ?>
				<h2 class="section-title"><?php echo esc_html( $heading ); ?></h2>
			<?php endif; ?>
			<?php if ( $text ) : ?>
				<div class="section-text"><?php echo wp_kses_post( wpautop( $text ) ); ?></div>
			<?php endif; ?>
			<?php if ( $cta_label && $cta_link ) : ?>
				<a class="btn btn-primary btn-lg" href="<?php echo esc_url( $cta_link ); ?>">
					<?php echo esc_html( $cta_label ); ?>
				</a>
			<?php endif; ?>
		</div>

	</div>
</section>
