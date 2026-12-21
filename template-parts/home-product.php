<?php
/**
 * Homepage: featured product section.
 *
 * @package Titas_Malunggay_Tea
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$f = function_exists( 'get_field' ) ? 'get_field' : null;

$eyebrow = $f ? $f( 'product_eyebrow' ) : '';
$heading = $f ? $f( 'product_heading' ) : __( "Tita's Malunggay Tea", 'titas-malunggay-tea' );
$desc    = $f ? $f( 'product_desc' ) : '';
$note    = $f ? $f( 'product_ingredient_note' ) : '';
$highlights = $f ? $f( 'product_highlights' ) : array();
$cta_label = $f ? $f( 'product_cta_label' ) : __( 'View Product Details', 'titas-malunggay-tea' );
$cta_link  = $f && $f( 'product_cta_link' ) ? $f( 'product_cta_link' ) : titas_page_url( 'our-product' );

if ( ! $heading && ! $desc ) {
	return;
}
?>

<section class="section section-product" id="product">
	<div class="container product-grid">

		<div class="product-visual" data-reveal>
			<?php
			// Prefer featured product image, else theme packshot.
			$packshot_id = 0;
			$products = get_posts( array(
				'post_type'      => 'products',
				'posts_per_page' => 1,
				'post_status'    => 'publish',
			) );
			if ( $products ) {
				$packshot_id = (int) get_post_thumbnail_id( $products[0]->ID );
			}
			if ( $packshot_id ) {
				echo wp_get_attachment_image( $packshot_id, 'product', false, array( 'class' => 'product-packshot' ) );
			} elseif ( file_exists( TITAS_THEME_DIR . '/assets/img/packshot.png' ) ) {
				echo '<img class="product-packshot" src="' . esc_url( TITAS_THEME_URI . '/assets/img/packshot.png' ) . '" alt="' . esc_attr__( "Tita's Malunggay Tea jar", 'titas-malunggay-tea' ) . '" width="600" height="656">';
			} else {
				echo '<div class="product-packshot product-packshot--placeholder" aria-hidden="true">' . titas_wordmark() . '</div>';
			}
			?>
			<div class="product-badge" aria-hidden="true">
				<span><?php esc_html_e( '100%', 'titas-malunggay-tea' ); ?></span>
				<small><?php esc_html_e( 'Natural', 'titas-malunggay-tea' ); ?></small>
			</div>
		</div>

		<div class="product-copy" data-reveal>
			<?php if ( $eyebrow ) : ?>
				<p class="section-eyebrow"><?php echo esc_html( $eyebrow ); ?></p>
			<?php endif; ?>
			<?php if ( $heading ) : ?>
				<h2 class="section-title"><?php echo esc_html( $heading ); ?></h2>
			<?php endif; ?>
			<?php if ( $desc ) : ?>
				<p class="section-lead"><?php echo esc_html( $desc ); ?></p>
			<?php endif; ?>
			<?php if ( $note ) : ?>
				<p class="product-note"><?php echo esc_html( $note ); ?></p>
			<?php endif; ?>

			<?php if ( ! empty( $highlights ) && is_array( $highlights ) ) : ?>
				<ul class="product-highlights">
					<?php foreach ( $highlights as $h ) : ?>
						<li data-reveal>
							<?php if ( ! empty( $h['highlight_title'] ) ) : ?>
								<strong><?php echo esc_html( $h['highlight_title'] ); ?></strong>
							<?php endif; ?>
							<?php if ( ! empty( $h['highlight_text'] ) ) : ?>
								<span><?php echo esc_html( $h['highlight_text'] ); ?></span>
							<?php endif; ?>
						</li>
					<?php endforeach; ?>
				</ul>
			<?php endif; ?>

			<?php
			$wc_product_id = function_exists( 'titas_wc_featured_product_id' ) ? titas_wc_featured_product_id() : 0;
			$wc_product    = $wc_product_id && function_exists( 'wc_get_product' ) ? wc_get_product( $wc_product_id ) : null;
			?>
			<?php if ( $wc_product ) : ?>
				<div class="product-store">
					<p class="product-store-price"><?php echo wp_kses_post( $wc_product->get_price_html() ); ?></p>
					<a class="btn btn-primary btn-lg" href="<?php echo esc_url( $wc_product->get_permalink() ); ?>">
						<?php esc_html_e( 'Buy Now', 'titas-malunggay-tea' ); ?>
					</a>
					<?php if ( $wc_product->is_in_stock() ) : ?>
						<p class="product-store-note"><?php esc_html_e( 'Available now in our online shop.', 'titas-malunggay-tea' ); ?></p>
					<?php else : ?>
						<p class="product-store-note"><?php esc_html_e( 'Currently out of stock.', 'titas-malunggay-tea' ); ?></p>
					<?php endif; ?>
				</div>
			<?php elseif ( $cta_label && $cta_link ) : ?>
				<a class="btn btn-primary btn-lg" href="<?php echo esc_url( $cta_link ); ?>">
					<?php echo esc_html( $cta_label ); ?>
				</a>
			<?php endif; ?>
		</div>

	</div>
</section>
