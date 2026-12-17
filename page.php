<?php
/**
 * Default page template.
 *
 * @package Titas_Malunggay_Tea
 */

get_header();

while ( have_posts() ) :
	the_post();

	get_template_part( 'template-parts/page', 'banner' );

	$sidebar_nav = titas_contextual_sidebar_nav();
	?>

	<main id="main-content" class="site-main" role="main">
		<div class="container page-layout<?php echo $sidebar_nav ? ' page-layout--sidebar' : ''; ?>">

			<?php if ( $sidebar_nav ) : ?>
				<aside class="page-sidebar" aria-label="<?php esc_attr_e( 'Section navigation', 'titas-malunggay-tea' ); ?>">
					<?php echo $sidebar_nav; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- built by helper. ?>
				</aside>
			<?php endif; ?>

			<div class="page-content" data-reveal>
				<?php
				// Contact form notice.
				if ( is_page( 'contact-us' ) && isset( $_GET['contact'] ) ) : // phpcs:ignore WordPress.Security.NonceVerification.Recommended
					$notice = sanitize_key( wp_unslash( $_GET['contact'] ) ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
					$map    = array(
						'success' => array( 'notice--success', __( 'Thank you! Your message has been sent. We will get back to you soon.', 'titas-malunggay-tea' ) ),
						'failed'  => array( 'notice--error', __( 'Sorry, your message could not be sent. Please try again or email us directly.', 'titas-malunggay-tea' ) ),
						'error'   => array( 'notice--error', __( 'Please fill in all required fields correctly.', 'titas-malunggay-tea' ) ),
						'invalid' => array( 'notice--error', __( 'Invalid request. Please try again.', 'titas-malunggay-tea' ) ),
					);
					if ( isset( $map[ $notice ] ) ) :
						?>
						<div class="notice <?php echo esc_attr( $map[ $notice ][0] ); ?>" role="status">
							<?php echo esc_html( $map[ $notice ][1] ); ?>
						</div>
						<?php
					endif;
				endif;
				?>

				<?php the_content(); ?>
				<?php
				wp_link_pages( array(
					'before' => '<nav class="page-links">',
					'after'  => '</nav>',
				) );
				?>
			</div>

		</div>
	</main>

	<?php
	// Contact form partial on contact page.
	if ( is_page( 'contact-us' ) ) {
		get_template_part( 'template-parts/contact', 'form' );
	}

endwhile;

get_footer();
