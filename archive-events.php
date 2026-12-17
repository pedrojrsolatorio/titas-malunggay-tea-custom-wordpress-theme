<?php
/**
 * Events archive template.
 *
 * @package Titas_Malunggay_Tea
 */

get_header();

get_template_part( 'template-parts/page', 'banner' );

$upcoming = titas_get_upcoming_events( 50 );
$past     = titas_get_past_events( 20 );
?>

<main id="main-content" class="site-main" role="main">
	<div class="container">

		<?php if ( $upcoming->have_posts() ) : ?>
			<section class="events-block" data-reveal>
				<h2 class="events-block-title"><?php esc_html_e( 'Upcoming Events', 'titas-malunggay-tea' ); ?></h2>
				<div class="card-grid card-grid--3">
					<?php
					while ( $upcoming->have_posts() ) :
						$upcoming->the_post();
						get_template_part( 'template-parts/content', 'event-card' );
					endwhile;
					wp_reset_postdata();
					?>
				</div>
			</section>
		<?php endif; ?>

		<?php if ( $past->have_posts() ) : ?>
			<section class="events-block" data-reveal>
				<h2 class="events-block-title"><?php esc_html_e( 'Past Events', 'titas-malunggay-tea' ); ?></h2>
				<div class="card-grid card-grid--3">
					<?php
					while ( $past->have_posts() ) :
						$past->the_post();
						get_template_part( 'template-parts/content', 'event-card' );
					endwhile;
					wp_reset_postdata();
					?>
				</div>
			</section>
		<?php endif; ?>

		<?php if ( ! $upcoming->have_posts() && ! $past->have_posts() ) : ?>
			<p><?php esc_html_e( 'No events scheduled right now. Check back soon!', 'titas-malunggay-tea' ); ?></p>
		<?php endif; ?>

	</div>
</main>

<?php
get_footer();
