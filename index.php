<?php
/**
 * Main fallback template (also used for the blog index when no
 * page-for-posts front is set).
 *
 * @package Titas_Malunggay_Tea
 */

get_header();
?>

<main id="main-content" class="site-main" role="main">
	<div class="container">
		<?php if ( have_posts() ) : ?>
			<div class="post-list">
				<?php
				while ( have_posts() ) :
					the_post();
					get_template_part( 'template-parts/content', 'card' );
				endwhile;
				?>
			</div>
			<?php
			the_posts_pagination( array(
				'mid_size'  => 2,
				'prev_text' => __( 'Newer', 'titas-malunggay-tea' ),
				'next_text' => __( 'Older', 'titas-malunggay-tea' ),
			) );
			?>
		<?php else : ?>
			<p><?php esc_html_e( 'Nothing found here yet.', 'titas-malunggay-tea' ); ?></p>
		<?php endif; ?>
	</div>
</main>

<?php
get_footer();
