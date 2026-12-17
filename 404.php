<?php
/**
 * 404 template.
 *
 * @package Titas_Malunggay_Tea
 */

get_header();

get_template_part( 'template-parts/page', 'banner' );
?>

<main id="main-content" class="site-main" role="main">
	<div class="container container--narrow error-404" data-reveal>
		<p class="error-code" aria-hidden="true">404</p>
		<h2 class="error-heading"><?php esc_html_e( 'This page steeped away.', 'titas-malunggay-tea' ); ?></h2>
		<p class="error-text">
			<?php esc_html_e( 'The page you are looking for does not exist. Try one of the links below instead.', 'titas-malunggay-tea' ); ?>
		</p>

		<?php get_search_form(); ?>

		<ul class="error-links">
			<?php foreach ( titas_primary_nav_items() as $item ) : ?>
				<li><a class="btn btn-outline" href="<?php echo esc_url( $item['url'] ); ?>"><?php echo esc_html( $item['label'] ); ?></a></li>
			<?php endforeach; ?>
		</ul>
	</div>
</main>

<?php
get_footer();
