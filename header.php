<?php
/**
 * Site header.
 *
 * @package Titas_Malunggay_Tea
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="profile" href="https://gmpg.org/xfn/11">
	<?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<a class="skip-link screen-reader-text" href="#main-content">
	<?php esc_html_e( 'Skip to content', 'titas-malunggay-tea' ); ?>
</a>

<div id="page" class="site">
	<header id="masthead" class="site-header" role="banner">
		<div class="container site-header-inner">

			<div class="site-branding">
				<?php if ( is_front_page() ) : ?>
					<?php echo titas_wordmark(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- inline SVG helper. ?>
				<?php else : ?>
					<a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home" class="brand-link">
						<?php echo titas_wordmark(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- inline SVG helper. ?>
					</a>
				<?php endif; ?>
			</div>

			<nav id="site-navigation" class="main-navigation" aria-label="<?php esc_attr_e( 'Primary', 'titas-malunggay-tea' ); ?>">
				<ul id="primary-menu" class="nav-menu">
					<?php foreach ( titas_primary_nav_items() as $item ) : ?>
						<?php $is_active = titas_is_nav_active( $item ); ?>
						<li class="menu-item<?php echo $is_active ? ' current-menu-item' : ''; ?>">
							<a href="<?php echo esc_url( $item['url'] ); ?>"
								<?php echo $is_active ? 'aria-current="page"' : ''; ?>>
								<?php echo esc_html( $item['label'] ); ?>
							</a>
						</li>
					<?php endforeach; ?>
				</ul>
				<a class="btn btn-primary nav-cta" href="<?php echo esc_url( titas_page_url( 'our-product' ) ); ?>">
					<?php esc_html_e( 'Discover Our Tea', 'titas-malunggay-tea' ); ?>
				</a>
			</nav>

			<button class="menu-toggle" aria-controls="primary-menu" aria-expanded="false">
				<span class="menu-toggle-bar" aria-hidden="true"></span>
				<span class="menu-toggle-bar" aria-hidden="true"></span>
				<span class="menu-toggle-bar" aria-hidden="true"></span>
				<span class="screen-reader-text"><?php esc_html_e( 'Menu', 'titas-malunggay-tea' ); ?></span>
			</button>

		</div>
	</header>

	<div id="content" class="site-content">
