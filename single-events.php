<?php
/**
 * Single event template.
 *
 * @package Titas_Malunggay_Tea
 */

get_header();

while ( have_posts() ) :
	the_post();

	get_template_part( 'template-parts/page', 'banner' );

	$date_display = titas_event_date_display( get_the_ID() );
	$time_display = titas_event_time_display( get_the_ID() );
	$location     = get_post_meta( get_the_ID(), 'event_location', true );
	$reg_link     = get_post_meta( get_the_ID(), 'registration_link', true );
	$status       = get_post_meta( get_the_ID(), 'event_status', true );
	$is_upcoming  = titas_is_event_upcoming( get_the_ID() );
	?>

	<main id="main-content" class="site-main" role="main">
		<div class="container container--narrow">
			<article id="post-<?php the_ID(); ?>" <?php post_class( 'single-entry' ); ?>>

				<aside class="event-facts" data-reveal>
					<div class="event-facts-grid">
						<?php if ( $date_display ) : ?>
							<div class="event-fact">
								<span class="event-fact-label"><?php esc_html_e( 'Date', 'titas-malunggay-tea' ); ?></span>
								<span class="event-fact-value"><?php echo esc_html( $date_display ); ?></span>
							</div>
						<?php endif; ?>
						<?php if ( $time_display ) : ?>
							<div class="event-fact">
								<span class="event-fact-label"><?php esc_html_e( 'Time', 'titas-malunggay-tea' ); ?></span>
								<span class="event-fact-value"><?php echo esc_html( $time_display ); ?></span>
							</div>
						<?php endif; ?>
						<?php if ( $location ) : ?>
							<div class="event-fact">
								<span class="event-fact-label"><?php esc_html_e( 'Location', 'titas-malunggay-tea' ); ?></span>
								<span class="event-fact-value"><?php echo esc_html( $location ); ?></span>
							</div>
						<?php endif; ?>
						<div class="event-fact">
							<span class="event-fact-label"><?php esc_html_e( 'Status', 'titas-malunggay-tea' ); ?></span>
							<span class="event-fact-value">
								<span class="badge <?php echo $is_upcoming ? 'badge--upcoming' : 'badge--past'; ?>">
									<?php echo esc_html( titas_event_status_label( get_the_ID() ) ); ?>
								</span>
							</span>
						</div>
					</div>

					<?php if ( $reg_link && $is_upcoming && ( ! $status || 'cancelled' !== $status ) ) : ?>
						<a class="btn btn-primary btn-lg" href="<?php echo esc_url( $reg_link ); ?>" target="_blank" rel="noopener noreferrer">
							<?php esc_html_e( 'Register / Inquire', 'titas-malunggay-tea' ); ?>
						</a>
					<?php endif; ?>
				</aside>

				<?php if ( has_post_thumbnail() ) : ?>
					<figure class="single-media">
						<?php the_post_thumbnail( 'banner', array( 'loading' => 'eager' ) ); ?>
					</figure>
				<?php endif; ?>

				<div class="entry-content" data-reveal>
					<?php the_content(); ?>
				</div>

			</article>

			<nav class="post-navigation" aria-label="<?php esc_attr_e( 'Event navigation', 'titas-malunggay-tea' ); ?>">
				<div class="nav-previous"><?php previous_post_link( '%link', '&laquo; %title' ); ?></div>
				<div class="nav-next"><?php next_post_link( '%link', '%title &raquo;' ); ?></div>
			</nav>
		</div>
	</main>

	<?php
endwhile;

get_footer();
