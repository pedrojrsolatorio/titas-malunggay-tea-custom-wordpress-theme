<?php
/**
 * Site footer.
 *
 * @package Titas_Malunggay_Tea
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
	</div><!-- #content -->

	<footer id="colophon" class="site-footer" role="contentinfo">
		<div class="container">
			<?php $wc_active = function_exists( 'titas_wc_active' ) && titas_wc_active(); ?>
			<div class="footer-grid<?php echo $wc_active ? ' footer-grid--wc' : ''; ?>">

				<div class="footer-brand">
					<?php echo titas_wordmark( 'wordmark-light' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- inline SVG helper. ?>
					<p class="footer-blurb">
						<?php echo esc_html( titas_setting( 'footer_blurb', __( "Tita's Malunggay Tea brings the goodness of malunggay leaves to your daily cup — naturally sourced, carefully dried, and conveniently packed.", 'titas-malunggay-tea' ) ) ); ?>
					</p>
				</div>

				<div class="footer-col">
					<h3 class="footer-heading"><?php esc_html_e( 'Explore', 'titas-malunggay-tea' ); ?></h3>
					<ul class="footer-links">
						<?php foreach ( titas_primary_nav_items() as $item ) : ?>
							<li><a href="<?php echo esc_url( $item['url'] ); ?>"><?php echo esc_html( $item['label'] ); ?></a></li>
						<?php endforeach; ?>
					</ul>
				</div>

				<?php if ( $wc_active ) : ?>
					<div class="footer-col">
						<h3 class="footer-heading"><?php esc_html_e( 'Shop & Orders', 'titas-malunggay-tea' ); ?></h3>
						<ul class="footer-links">
							<li>
								<a href="<?php echo esc_url( titas_wc_featured_product_url() ); ?>">
									<?php esc_html_e( "Shop Tita's Malunggay Tea", 'titas-malunggay-tea' ); ?>
								</a>
							</li>
							<li><a href="<?php echo esc_url( titas_account_url() ); ?>"><?php esc_html_e( 'My Account', 'titas-malunggay-tea' ); ?></a></li>
							<li><a href="<?php echo esc_url( titas_cart_url() ); ?>"><?php esc_html_e( 'Cart', 'titas-malunggay-tea' ); ?></a></li>
							<li><a href="<?php echo esc_url( titas_order_info_url() ); ?>"><?php esc_html_e( 'Order Information', 'titas-malunggay-tea' ); ?></a></li>
							<li><a href="<?php echo esc_url( titas_page_url( 'contact-us' ) ); ?>"><?php esc_html_e( 'Contact Us', 'titas-malunggay-tea' ); ?></a></li>
							<li><a href="<?php echo esc_url( titas_privacy_url() ); ?>"><?php esc_html_e( 'Privacy Policy', 'titas-malunggay-tea' ); ?></a></li>
							<li><a href="<?php echo esc_url( titas_terms_url() ); ?>"><?php esc_html_e( 'Terms and Conditions', 'titas-malunggay-tea' ); ?></a></li>
						</ul>
					</div>
				<?php endif; ?>

				<div class="footer-col">
					<h3 class="footer-heading"><?php esc_html_e( 'Contact', 'titas-malunggay-tea' ); ?></h3>
					<ul class="footer-contact">
						<li>
							<span class="footer-label"><?php esc_html_e( 'Email', 'titas-malunggay-tea' ); ?></span>
							<a href="mailto:<?php echo esc_attr( titas_setting( 'contact_email', 'hello@titasmalunggaytea.ph' ) ); ?>">
								<?php echo esc_html( titas_setting( 'contact_email', 'hello@titasmalunggaytea.ph' ) ); ?>
							</a>
						</li>
						<li>
							<span class="footer-label"><?php esc_html_e( 'Phone', 'titas-malunggay-tea' ); ?></span>
							<a href="tel:<?php echo esc_attr( preg_replace( '/[^0-9+]/', '', titas_setting( 'contact_phone', '+630281234567' ) ) ); ?>">
								<?php echo esc_html( titas_setting( 'contact_phone', '+63 (02) 8123 4567' ) ); ?>
							</a>
						</li>
						<li>
							<span class="footer-label"><?php esc_html_e( 'Hours', 'titas-malunggay-tea' ); ?></span>
							<?php echo esc_html( titas_setting( 'contact_hours', __( 'Monday – Saturday, 9:00 AM – 6:00 PM', 'titas-malunggay-tea' ) ) ); ?>
						</li>
					</ul>
				</div>

				<div class="footer-col">
					<h3 class="footer-heading"><?php esc_html_e( 'Follow Us', 'titas-malunggay-tea' ); ?></h3>
					<?php
					$facebook  = titas_setting( 'social_facebook', '' );
					$instagram = titas_setting( 'social_instagram', '' );
					$tiktok    = titas_setting( 'social_tiktok', '' );
					?>
					<ul class="footer-social">
						<?php if ( $facebook ) : ?>
							<li><a href="<?php echo esc_url( $facebook ); ?>" target="_blank" rel="noopener noreferrer" aria-label="Facebook">Facebook</a></li>
						<?php endif; ?>
						<?php if ( $instagram ) : ?>
							<li><a href="<?php echo esc_url( $instagram ); ?>" target="_blank" rel="noopener noreferrer" aria-label="Instagram">Instagram</a></li>
						<?php endif; ?>
						<?php if ( $tiktok ) : ?>
							<li><a href="<?php echo esc_url( $tiktok ); ?>" target="_blank" rel="noopener noreferrer" aria-label="TikTok">TikTok</a></li>
						<?php endif; ?>
					</ul>
				</div>

			</div>

			<div class="footer-bottom">
				<p class="copyright">
					&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?>
					<?php esc_html_e( "Tita's Malunggay Tea. All rights reserved.", 'titas-malunggay-tea' ); ?>
				</p>
			</div>
		</div>
	</footer>
</div><!-- #page -->

<?php wp_footer(); ?>
</body>
</html>
