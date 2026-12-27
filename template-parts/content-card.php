<?php
/**
 * Post / product card.
 *
 * @package Titas_Malunggay_Tea
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$thumb_id = get_post_thumbnail_id();
$cat      = '';
if ( 'post' === get_post_type() ) {
	$terms = get_the_category();
	if ( $terms ) {
		$cat = $terms[0]->name;
	}
}
?>

<article id="post-<?php the_ID(); ?>" <?php post_class( 'card' ); ?> data-reveal>
	<a class="card-media" href="<?php the_permalink(); ?>" aria-hidden="true" tabindex="-1">
		<?php if ( $thumb_id ) : ?>
			<?php echo get_the_post_thumbnail( $thumb_id ? get_the_ID() : 0, 'card', array( 'loading' => 'lazy' ) ); ?>
		<?php else : ?>
			<span class="card-media-fallback" aria-hidden="true"></span>
		<?php endif; ?>
	</a>
	<div class="card-body">
		<?php if ( $cat ) : ?>
			<span class="card-meta"><?php echo esc_html( $cat ); ?></span>
		<?php endif; ?>
		<h3 class="card-title">
			<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
		</h3>
		<p class="card-excerpt"><?php echo esc_html( wp_trim_words( get_the_excerpt(), 22 ) ); ?></p>
		<a class="card-link" href="<?php the_permalink(); ?>" aria-label="<?php echo esc_attr( sprintf( __( 'Read More: %s', 'titas-malunggay-tea' ), get_the_title() ) ); ?>">
			<?php esc_html_e( 'Read More', 'titas-malunggay-tea' ); ?>
			<svg width="16" height="16" viewBox="0 0 16 16" fill="none" aria-hidden="true"><path d="M3 8h10M9 4l4 4-4 4" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"/></svg>
		</a>
	</div>
</article>
