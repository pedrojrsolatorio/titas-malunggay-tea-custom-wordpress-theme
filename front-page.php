<?php
/**
 * Static front page template.
 *
 * @package Titas_Malunggay_Tea
 */

get_header();
?>

<main id="main-content" class="site-main site-main--home" role="main">

	<?php
	// Hero slideshow.
	get_template_part( 'template-parts/home', 'hero' );

	// Featured product.
	get_template_part( 'template-parts/home', 'product' );

	// About teaser.
	get_template_part( 'template-parts/home', 'about' );

	// Why choose us.
	get_template_part( 'template-parts/home', 'why' );

	// Discover malunggay.
	get_template_part( 'template-parts/home', 'discover' );

	// Latest news.
	get_template_part( 'template-parts/home', 'news' );

	// Upcoming events.
	get_template_part( 'template-parts/home', 'events' );

	// Closing CTA.
	get_template_part( 'template-parts/home', 'cta' );
	?>

</main>

<?php
get_footer();
