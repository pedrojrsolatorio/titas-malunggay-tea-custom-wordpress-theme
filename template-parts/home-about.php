<?php
/**
 * Homepage: about teaser.
 *
 * @package Titas_Malunggay_Tea
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$f = function_exists( 'get_field' ) ? 'get_field' : null;

$eyebrow  = $f ? $f( 'about_eyebrow' ) : __( 'Our Story', 'titas-malunggay-tea' );
$heading  = $f ? $f( 'about_heading' ) : '';
$text     = $f ? $f( 'about_text' ) : '';
$image_id = $f ? (int) $f( 'about_image' ) : 0;
$cta_label = $f ? $f( 'about_cta_label' ) : __( 'Read Our Story', 'titas-malunggay-tea' );
$cta_link  = $f && $f( 'about_cta_link' ) ? $f( 'about_cta_link' ) : titas_page_url( 'about-us' );

if ( ! $heading && ! $text ) {
	return;
}

$img_url = $image_id ? wp_get_attachment_image_url( $image_id, 'banner' ) : '';
if ( ! $img_url ) {
	// Fallback reference image in theme.
	if ( file_exists( TITAS_THEME_DIR . '/reference/malunggay.jpg' ) ) {
		$img_url = TITAS_THEME_URI . '/reference/malunggay.jpg';
	}
}
?>

<section class="section section-about" id="about">
	<div class="container about-grid">

		<div class="about-copy" data-reveal>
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
				<a class="btn btn-outline btn-lg" href="<?php echo esc_url( $cta_link ); ?>">
					<?php echo esc_html( $cta_label ); ?>
				</a>
			<?php endif; ?>
		</div>

		<div class="about-visual" data-reveal>
			<?php if ( $img_url ) : ?>
				<img src="<?php echo esc_url( $img_url ); ?>"
					alt="<?php esc_attr_e( 'Fresh malunggay leaves', 'titas-malunggay-tea' ); ?>"
					loading="lazy" width="800" height="600">
			<?php endif; ?>
			<div class="about-leaf-accent" aria-hidden="true"></div>
		</div>

	</div>
</section>
