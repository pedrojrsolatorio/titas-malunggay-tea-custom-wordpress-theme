<?php
/**
 * Single post template.
 *
 * @package Titas_Malunggay_Tea
 */

get_header();

while ( have_posts() ) :
	the_post();

	get_template_part( 'template-parts/page', 'banner' );
	?>

	<main id="main-content" class="site-main" role="main">
		<div class="container container--narrow">
			<article id="post-<?php the_ID(); ?>" <?php post_class( 'single-entry' ); ?>>

				<?php if ( has_post_thumbnail() ) : ?>
					<figure class="single-media">
						<?php the_post_thumbnail( 'banner', array( 'loading' => 'eager' ) ); ?>
					</figure>
				<?php endif; ?>

				<div class="entry-content" data-reveal>
					<?php the_content(); ?>
					<?php
					wp_link_pages( array(
						'before' => '<nav class="page-links">',
						'after'  => '</nav>',
					) );
					?>
				</div>

				<footer class="entry-footer">
					<?php the_tags( '<div class="entry-tags">' . esc_html__( 'Tags:', 'titas-malunggay-tea' ) . ' ', '', '</div>' ); ?>
				</footer>
			</article>

			<nav class="post-navigation" aria-label="<?php esc_attr_e( 'Post navigation', 'titas-malunggay-tea' ); ?>">
				<div class="nav-previous"><?php previous_post_link( '%link', '&laquo; %title' ); ?></div>
				<div class="nav-next"><?php next_post_link( '%link', '%title &raquo;' ); ?></div>
			</nav>

			<?php
			if ( comments_open() || get_comments_number() ) {
				comments_template();
			}
			?>
		</div>
	</main>

	<?php
endwhile;

get_footer();
