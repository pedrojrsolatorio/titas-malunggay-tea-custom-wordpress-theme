<?php
/**
 * Single product template.
 *
 * @package Titas_Malunggay_Tea
 */

get_header();

while ( have_posts() ) :
	the_post();

	// Banner: prefer Our Product page banner fields.
	$banner_page = get_page_by_path( 'our-product' );
	$banner_id   = 0;
	$banner_url  = '';
	if ( $banner_page && function_exists( 'get_field' ) ) {
		$banner_id  = (int) get_field( 'banner_image', $banner_page->ID );
		$banner_url = $banner_id ? wp_get_attachment_image_url( $banner_id, 'full' ) : '';
	}
	if ( ! $banner_url ) {
		$banner_url = titas_fallback_banner_url();
	}
	?>

	<section class="page-banner<?php echo $banner_url ? ' page-banner--image' : ''; ?>"
		<?php if ( $banner_url ) : ?>
			style="--banner-bg: url('<?php echo esc_url( $banner_url ); ?>')"
		<?php endif; ?>>
		<div class="page-banner-overlay" aria-hidden="true"></div>
		<div class="container page-banner-content">
			<nav class="breadcrumbs" aria-label="<?php esc_attr_e( 'Breadcrumb', 'titas-malunggay-tea' ); ?>">
				<ol>
					<li><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'titas-malunggay-tea' ); ?></a></li>
					<li><a href="<?php echo esc_url( titas_page_url( 'our-product' ) ); ?>"><?php esc_html_e( 'Our Product', 'titas-malunggay-tea' ); ?></a></li>
					<li><span aria-current="page"><?php the_title(); ?></span></li>
				</ol>
			</nav>
			<h1 class="page-title"><?php the_title(); ?></h1>
		</div>
	</section>

	<?php
	$short_desc = function_exists( 'get_field' ) ? get_field( 'product_short_desc' ) : '';
	$gallery    = function_exists( 'get_field' ) ? get_field( 'product_gallery' ) : array();
	$packaging  = get_post_meta( get_the_ID(), 'packaging', true );
	$net_weight = get_post_meta( get_the_ID(), 'net_weight', true );
	$ingredients = get_post_meta( get_the_ID(), 'ingredients', true );
	$preparation = get_post_meta( get_the_ID(), 'preparation', true );
	$storage     = get_post_meta( get_the_ID(), 'storage', true );
	$price       = get_post_meta( get_the_ID(), 'price', true );
	$inquiry     = get_post_meta( get_the_ID(), 'inquiry_link', true );
	$thumb_id    = get_post_thumbnail_id();
	?>

	<main id="main-content" class="site-main" role="main">
		<div class="container product-detail">

			<div class="product-detail-gallery" data-reveal>
				<?php if ( $thumb_id ) : ?>
					<figure class="product-detail-main">
						<?php echo get_the_post_thumbnail( get_the_ID(), 'product', array( 'class' => 'product-packshot' ) ); ?>
					</figure>
				<?php elseif ( file_exists( TITAS_THEME_DIR . '/assets/img/packshot.png' ) ) : ?>
					<figure class="product-detail-main">
						<img class="product-packshot" src="<?php echo esc_url( TITAS_THEME_URI . '/assets/img/packshot.png' ); ?>"
							alt="<?php the_title_attribute(); ?>" width="600" height="656">
					</figure>
				<?php endif; ?>

				<?php if ( ! empty( $gallery ) && is_array( $gallery ) ) : ?>
					<div class="product-detail-thumbs">
						<?php foreach ( $gallery as $img_id ) : ?>
							<figure class="product-detail-thumb">
								<?php echo wp_get_attachment_image( $img_id, 'card' ); ?>
							</figure>
						<?php endforeach; ?>
					</div>
				<?php endif; ?>
			</div>

			<div class="product-detail-info" data-reveal>
				<p class="section-eyebrow"><?php esc_html_e( 'Product', 'titas-malunggay-tea' ); ?></p>
				<h2 class="section-title"><?php the_title(); ?></h2>

				<?php if ( $short_desc ) : ?>
					<p class="section-lead"><?php echo esc_html( $short_desc ); ?></p>
				<?php endif; ?>

				<div class="product-price">
					<?php if ( $price ) : ?>
						<span class="price"><?php echo esc_html( $price ); ?></span>
					<?php else : ?>
						<span class="price price--inquire"><?php esc_html_e( 'Inquire for pricing', 'titas-malunggay-tea' ); ?></span>
					<?php endif; ?>
				</div>

				<?php if ( $inquiry ) : ?>
					<a class="btn btn-primary btn-lg" href="<?php echo esc_url( $inquiry ); ?>" target="_blank" rel="noopener noreferrer">
						<?php esc_html_e( 'Inquire to Purchase', 'titas-malunggay-tea' ); ?>
					</a>
				<?php else : ?>
					<a class="btn btn-primary btn-lg" href="<?php echo esc_url( titas_page_url( 'contact-us' ) ); ?>#inquiry">
						<?php esc_html_e( 'Inquire to Purchase', 'titas-malunggay-tea' ); ?>
					</a>
				<?php endif; ?>

				<dl class="product-specs">
					<?php if ( $net_weight ) : ?>
						<div><dt><?php esc_html_e( 'Net Weight', 'titas-malunggay-tea' ); ?></dt><dd><?php echo esc_html( $net_weight ); ?></dd></div>
					<?php endif; ?>
					<?php if ( $packaging ) : ?>
						<div><dt><?php esc_html_e( 'Packaging', 'titas-malunggay-tea' ); ?></dt><dd><?php echo esc_html( $packaging ); ?></dd></div>
					<?php endif; ?>
					<?php if ( $ingredients ) : ?>
						<div><dt><?php esc_html_e( 'Ingredients', 'titas-malunggay-tea' ); ?></dt><dd><?php echo esc_html( $ingredients ); ?></dd></div>
					<?php endif; ?>
				</dl>
			</div>

		</div>

		<div class="container container--narrow product-detail-body">
			<div class="entry-content" data-reveal>
				<?php
				// Full description from editor.
				the_content();
				?>
			</div>

			<?php if ( $preparation ) : ?>
				<section class="product-block" data-reveal>
					<h3><?php esc_html_e( 'How to Prepare', 'titas-malunggay-tea' ); ?></h3>
					<div class="section-text"><?php echo wp_kses_post( wpautop( $preparation ) ); ?></div>
				</section>
			<?php endif; ?>

			<?php if ( $storage ) : ?>
				<section class="product-block" data-reveal>
					<h3><?php esc_html_e( 'Storage', 'titas-malunggay-tea' ); ?></h3>
					<div class="section-text"><?php echo wp_kses_post( wpautop( $storage ) ); ?></div>
				</section>
			<?php endif; ?>
		</div>
	</main>

	<?php
endwhile;

get_footer();
