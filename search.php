<?php
/**
 * Search results template.
 *
 * @package Titas_Malunggay_Tea
 */

get_header();

get_template_part( 'template-parts/page', 'banner' );
?>

<main id="main-content" class="site-main" role="main">
	<div class="container">
		<?php if ( have_posts() ) : ?>
			<p class="search-count">
				<?php
				printf(
					/* translators: %d: number of results */
					esc_html( _n( '%d result found', '%d results found', (int) $GLOBALS['wp_query']->found_posts, 'titas-malunggay-tea' ) ),
					(int) $GLOBALS['wp_query']->found_posts
				);
				?>
			</p>

			<div class="card-grid card-grid--3">
				<?php
				while ( have_posts() ) :
					the_post();
					get_template_part( 'template-parts/content', 'card' );
				endwhile;
				?>
			</div>

			<?php
			the_posts_pagination( array(
				'mid_size' => 2,
			) );
			?>
		<?php else : ?>
			<p><?php esc_html_e( 'No results found. Try a different search term.', 'titas-malunggay-tea' ); ?></p>
		<?php endif; ?>
	</div>
</main>

<?php
get_footer();
