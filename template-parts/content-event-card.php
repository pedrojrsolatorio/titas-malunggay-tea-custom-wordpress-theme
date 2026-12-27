<?php
/**
 * Event card.
 *
 * @package Titas_Malunggay_Tea
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$date_display = titas_event_date_display( get_the_ID() );
$time_display = titas_event_time_display( get_the_ID() );
$location     = get_post_meta( get_the_ID(), 'event_location', true );
$status       = get_post_meta( get_the_ID(), 'event_status', true );
$thumb_id     = get_post_thumbnail_id();
$is_upcoming  = titas_is_event_upcoming( get_the_ID() );
?>

<article id="post-<?php the_ID(); ?>" <?php post_class( 'card card--event' ); ?> data-reveal>
	<a class="card-media" href="<?php the_permalink(); ?>" aria-hidden="true" tabindex="-1">
		<?php if ( $thumb_id ) : ?>
			<?php echo get_the_post_thumbnail( get_the_ID(), 'card', array( 'loading' => 'lazy' ) ); ?>
		<?php else : ?>
			<span class="card-media-fallback card-media-fallback--event" aria-hidden="true"></span>
		<?php endif; ?>
		<?php if ( $date_display ) : ?>
			<span class="event-date-badge" aria-hidden="true">
				<strong><?php echo esc_html( date_i18n( 'd', strtotime( get_post_meta( get_the_ID(), 'event_date', true ) ) ) ); ?></strong>
				<small><?php echo esc_html( date_i18n( 'M', strtotime( get_post_meta( get_the_ID(), 'event_date', true ) ) ) ); ?></small>
			</span>
		<?php endif; ?>
	</a>
	<div class="card-body">
		<div class="event-badges">
			<span class="badge <?php echo $is_upcoming ? 'badge--upcoming' : 'badge--past'; ?>">
				<?php echo $is_upcoming ? esc_html__( 'Upcoming', 'titas-malunggay-tea' ) : esc_html__( 'Past', 'titas-malunggay-tea' ); ?>
			</span>
			<?php if ( $status && 'scheduled' !== $status ) : ?>
				<span class="badge badge--status"><?php echo esc_html( titas_event_status_label( get_the_ID() ) ); ?></span>
			<?php endif; ?>
		</div>
		<h3 class="card-title">
			<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
		</h3>
		<ul class="event-meta">
			<?php if ( $date_display ) : ?>
				<li>
					<svg width="14" height="14" viewBox="0 0 16 16" fill="none" aria-hidden="true"><rect x="2" y="3" width="12" height="11" rx="1.5" stroke="currentColor" stroke-width="1.5"/><path d="M2 6.5h12M5.5 1.5v3M10.5 1.5v3" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg>
					<?php echo esc_html( $date_display ); ?>
				</li>
			<?php endif; ?>
			<?php if ( $time_display ) : ?>
				<li>
					<svg width="14" height="14" viewBox="0 0 16 16" fill="none" aria-hidden="true"><circle cx="8" cy="8" r="6" stroke="currentColor" stroke-width="1.5"/><path d="M8 4.5V8l2.5 1.5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg>
					<?php echo esc_html( $time_display ); ?>
				</li>
			<?php endif; ?>
			<?php if ( $location ) : ?>
				<li>
					<svg width="14" height="14" viewBox="0 0 16 16" fill="none" aria-hidden="true"><path d="M8 14s5-4.2 5-8A5 5 0 003 6c0 3.8 5 8 5 8z" stroke="currentColor" stroke-width="1.5"/><circle cx="8" cy="6" r="1.75" stroke="currentColor" stroke-width="1.5"/></svg>
					<?php echo esc_html( $location ); ?>
				</li>
			<?php endif; ?>
		</ul>
		<a class="card-link" href="<?php the_permalink(); ?>" aria-label="<?php echo esc_attr( sprintf( __( 'View Event: %s', 'titas-malunggay-tea' ), get_the_title() ) ); ?>">
			<?php esc_html_e( 'View Event', 'titas-malunggay-tea' ); ?>
			<svg width="16" height="16" viewBox="0 0 16 16" fill="none" aria-hidden="true"><path d="M3 8h10M9 4l4 4-4 4" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"/></svg>
		</a>
	</div>
</article>
