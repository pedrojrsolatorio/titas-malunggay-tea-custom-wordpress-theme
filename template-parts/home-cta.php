<?php
/**
 * Homepage: closing CTA.
 *
 * @package Titas_Malunggay_Tea
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$f = function_exists( 'get_field' ) ? 'get_field' : null;

$heading        = $f ? $f( 'cta_heading' ) : '';
$text           = $f ? $f( 'cta_text' ) : '';
$primary_label  = $f ? $f( 'cta_primary_label' ) : __( 'Discover Our Tea', 'titas-malunggay-tea' );
$primary_link   = $f && $f( 'cta_primary_link' ) ? $f( 'cta_primary_link' ) : titas_page_url( 'our-product' );
$secondary_label = $f ? $f( 'cta_secondary_label' ) : __( 'Inquire Now', 'titas-malunggay-tea' );
$secondary_link  = $f && $f( 'cta_secondary_link' ) ? $f( 'cta_secondary_link' ) : titas_page_url( 'contact-us' );

if ( ! $heading && ! $text ) {
	return;
}
?>

<section class="section section-cta" id="closing-cta">
	<div class="container cta-inner" data-reveal>
		<?php if ( $heading ) : ?>
			<h2 class="cta-heading"><?php echo esc_html( $heading ); ?></h2>
		<?php endif; ?>
		<?php if ( $text ) : ?>
			<p class="cta-text"><?php echo esc_html( $text ); ?></p>
		<?php endif; ?>
		<div class="cta-actions">
			<?php if ( $primary_label && $primary_link ) : ?>
				<a class="btn btn-primary btn-lg" href="<?php echo esc_url( $primary_link ); ?>">
					<?php echo esc_html( $primary_label ); ?>
				</a>
			<?php endif; ?>
			<?php if ( $secondary_label && $secondary_link ) : ?>
				<a class="btn btn-ghost btn-lg" href="<?php echo esc_url( $secondary_link ); ?>">
					<?php echo esc_html( $secondary_label ); ?>
				</a>
			<?php endif; ?>
		</div>
	</div>
</section>
