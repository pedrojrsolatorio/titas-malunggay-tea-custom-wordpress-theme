<?php
/**
 * Homepage: upcoming events.
 *
 * @package Titas_Malunggay_Tea
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$f = function_exists( 'get_field' ) ? 'get_field' : null;

$eyebrow   = $f ? $f( 'events_eyebrow' ) : __( 'Join Us', 'titas-malunggay-tea' );
$heading   = $f ? $f( 'events_heading' ) : __( 'Upcoming Events', 'titas-malunggay-tea' );
$cta_label = $f ? $f( 'events_cta_label' ) : __( 'View All Events', 'titas-malunggay-tea' );
$cta_link  = $f && $f( 'events_cta_link' ) ? $f( 'events_cta_link' ) : home_url( '/events/' );

$events = titas_get_upcoming_events( 3 );

if ( ! $events->have_posts() ) {
	wp_reset_postdata();
	return;
}
?>

<section class="section section-events" id="events">
	<div class="container">
		<div class="section-head section-head--row" data-reveal>
			<div>
				<?php if ( $eyebrow ) : ?>
					<p class="section-eyebrow"><?php echo esc_html( $eyebrow ); ?></p>
				<?php endif; ?>
				<?php if ( $heading ) : ?>
					<h2 class="section-title"><?php echo esc_html( $heading ); ?></h2>
				<?php endif; ?>
			</div>
			<?php if ( $cta_label && $cta_link ) : ?>
				<a class="btn btn-outline" href="<?php echo esc_url( $cta_link ); ?>">
					<?php echo esc_html( $cta_label ); ?>
				</a>
			<?php endif; ?>
		</div>

		<div class="card-grid card-grid--3">
			<?php
			while ( $events->have_posts() ) :
				$events->the_post();
				get_template_part( 'template-parts/content', 'event-card' );
			endwhile;
			wp_reset_postdata();
			?>
		</div>
	</div>
</section>
