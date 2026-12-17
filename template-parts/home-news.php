<?php
/**
 * Homepage: latest news.
 *
 * @package Titas_Malunggay_Tea
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$f = function_exists( 'get_field' ) ? 'get_field' : null;

$eyebrow   = $f ? $f( 'news_eyebrow' ) : __( 'From the Blog', 'titas-malunggay-tea' );
$heading   = $f ? $f( 'news_heading' ) : __( 'Latest News & Articles', 'titas-malunggay-tea' );
$cta_label = $f ? $f( 'news_cta_label' ) : __( 'View All Articles', 'titas-malunggay-tea' );
$cta_link  = $f && $f( 'news_cta_link' ) ? $f( 'news_cta_link' ) : ( get_option( 'page_for_posts' ) ? get_permalink( (int) get_option( 'page_for_posts' ) ) : home_url( '/news/' ) );

$news = new WP_Query( array(
	'post_type'           => 'post',
	'posts_per_page'      => 3,
	'post_status'         => 'publish',
	'ignore_sticky_posts' => true,
) );

if ( ! $news->have_posts() ) {
	wp_reset_postdata();
	return;
}
?>

<section class="section section-news" id="news">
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
			while ( $news->have_posts() ) :
				$news->the_post();
				get_template_part( 'template-parts/content', 'card' );
			endwhile;
			wp_reset_postdata();
			?>
		</div>
	</div>
</section>
