<?php
/**
 * Homepage hero slideshow.
 *
 * @package Titas_Malunggay_Tea
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$slides = array();
if ( function_exists( 'get_field' ) ) {
	$slides = get_field( 'hero_slides' );
}
if ( empty( $slides ) || ! is_array( $slides ) ) {
	// Fallback single slide.
	$slides = array(
		array(
			'slide_image'       => 0,
			'slide_headline'    => __( "Tita's Malunggay Tea", 'titas-malunggay-tea' ),
			'slide_description' => __( "A warm cup of 100% dried malunggay leaves — naturally nourishing, conveniently packed.", 'titas-malunggay-tea' ),
			'slide_button_label'=> __( 'Discover More', 'titas-malunggay-tea' ),
			'slide_link'        => titas_page_url( 'our-product' ),
		),
	);
}
?>

<section class="hero" id="hero" aria-label="<?php esc_attr_e( 'Highlights', 'titas-malunggay-tea' ); ?>">
	<div class="hero-slides">
		<?php foreach ( $slides as $i => $slide ) : ?>
			<?php
			$slide_id    = isset( $slide['slide_image'] ) ? (int) $slide['slide_image'] : 0;
			$headline    = isset( $slide['slide_headline'] ) ? $slide['slide_headline'] : '';
			$desc        = isset( $slide['slide_description'] ) ? $slide['slide_description'] : '';
			$btn_label   = isset( $slide['slide_button_label'] ) && $slide['slide_button_label'] ? $slide['slide_button_label'] : __( 'Discover More', 'titas-malunggay-tea' );
			$btn_link    = ! empty( $slide['slide_link'] ) ? $slide['slide_link'] : titas_page_url( 'our-product' );
			$bg_url      = $slide_id ? wp_get_attachment_image_url( $slide_id, 'full' ) : '';
			$is_active   = ( 0 === $i );
			?>
			<div class="hero-slide<?php echo $is_active ? ' is-active' : ''; ?>"
				<?php if ( $bg_url ) : ?>
					style="--hero-bg: url('<?php echo esc_url( $bg_url ); ?>')"
				<?php endif; ?>
				data-slide="<?php echo (int) $i; ?>">
				<div class="hero-slide-bg" aria-hidden="true"></div>
				<div class="container hero-slide-content">
					<p class="hero-eyebrow"><?php esc_html_e( 'Naturally Nourishing', 'titas-malunggay-tea' ); ?></p>
					<h1 class="hero-headline"><?php echo esc_html( $headline ); ?></h1>
					<?php if ( $desc ) : ?>
						<p class="hero-description"><?php echo esc_html( $desc ); ?></p>
					<?php endif; ?>
					<a class="btn btn-primary btn-lg" href="<?php echo esc_url( $btn_link ); ?>">
						<?php echo esc_html( $btn_label ); ?>
					</a>
				</div>
			</div>
		<?php endforeach; ?>
	</div>

	<?php if ( count( $slides ) > 1 ) : ?>
		<div class="hero-nav container">
			<div class="hero-dots" role="tablist" aria-label="<?php esc_attr_e( 'Slide navigation', 'titas-malunggay-tea' ); ?>">
				<?php foreach ( $slides as $i => $slide ) : ?>
					<button class="hero-dot<?php echo 0 === $i ? ' is-active' : ''; ?>"
						role="tab"
						aria-selected="<?php echo 0 === $i ? 'true' : 'false'; ?>"
						aria-label="<?php printf( esc_attr__( 'Go to slide %d', 'titas-malunggay-tea' ), (int) $i + 1 ); ?>"
						data-slide-to="<?php echo (int) $i; ?>"></button>
				<?php endforeach; ?>
			</div>
			<div class="hero-arrows">
				<button class="hero-arrow hero-arrow--prev" aria-label="<?php esc_attr_e( 'Previous slide', 'titas-malunggay-tea' ); ?>">
					<svg width="20" height="20" viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="M12.5 4L6.5 10L12.5 16" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
				</button>
				<button class="hero-arrow hero-arrow--next" aria-label="<?php esc_attr_e( 'Next slide', 'titas-malunggay-tea' ); ?>">
					<svg width="20" height="20" viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="M7.5 4L13.5 10L7.5 16" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
				</button>
			</div>
		</div>
	<?php endif; ?>

	<canvas class="hero-leaf-canvas" aria-hidden="true"></canvas>
</section>
