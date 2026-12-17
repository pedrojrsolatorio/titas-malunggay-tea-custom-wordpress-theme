<?php
/**
 * Homepage: why choose us.
 *
 * @package Titas_Malunggay_Tea
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$f = function_exists( 'get_field' ) ? 'get_field' : null;

$eyebrow = $f ? $f( 'why_eyebrow' ) : __( 'Why Choose Us', 'titas-malunggay-tea' );
$heading = $f ? $f( 'why_heading' ) : '';
$intro   = $f ? $f( 'why_intro' ) : '';
$items   = $f ? $f( 'why_items' ) : array();

if ( empty( $items ) || ! is_array( $items ) ) {
	// Fallback defaults.
	$items = array(
		array(
			'why_title' => __( '100% Natural', 'titas-malunggay-tea' ),
			'why_text'  => __( 'No additives, no caffeine — just pure dried malunggay leaves.', 'titas-malunggay-tea' ),
		),
		array(
			'why_title' => __( 'Carefully Dried', 'titas-malunggay-tea' ),
			'why_text'  => __( 'Leaves are gently dried to preserve their natural goodness and flavor.', 'titas-malunggay-tea' ),
		),
		array(
			'why_title' => __( 'Conveniently Packed', 'titas-malunggay-tea' ),
			'why_text'  => __( 'Sealed in a resealable bottle so every cup stays fresh.', 'titas-malunggay-tea' ),
		),
	);
}
?>

<section class="section section-why" id="why">
	<div class="container">
		<div class="section-head section-head--center" data-reveal>
			<?php if ( $eyebrow ) : ?>
				<p class="section-eyebrow"><?php echo esc_html( $eyebrow ); ?></p>
			<?php endif; ?>
			<?php if ( $heading ) : ?>
				<h2 class="section-title"><?php echo esc_html( $heading ); ?></h2>
			<?php endif; ?>
			<?php if ( $intro ) : ?>
				<p class="section-lead"><?php echo esc_html( $intro ); ?></p>
			<?php endif; ?>
		</div>

		<ul class="why-grid">
			<?php foreach ( $items as $i => $item ) : ?>
				<li class="why-card" data-reveal data-reveal-delay="<?php echo (int) $i; ?>">
					<span class="why-icon" aria-hidden="true">
						<svg width="28" height="28" viewBox="0 0 34 34" fill="none">
							<path d="M17 2C9 6 4 13 4 21c0 5 3 9 8 11 1-6 4-11 9-15-4 5-7 10-8 16 8-1 14-7 16-15C28 10 23 5 17 2z" fill="currentColor"/>
						</svg>
					</span>
					<?php if ( ! empty( $item['why_title'] ) ) : ?>
						<h3 class="why-title"><?php echo esc_html( $item['why_title'] ); ?></h3>
					<?php endif; ?>
					<?php if ( ! empty( $item['why_text'] ) ) : ?>
						<p class="why-text"><?php echo esc_html( $item['why_text'] ); ?></p>
					<?php endif; ?>
				</li>
			<?php endforeach; ?>
		</ul>
	</div>
</section>
