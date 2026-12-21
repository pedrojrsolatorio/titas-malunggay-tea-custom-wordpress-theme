<?php
/**
 * WooCommerce integration.
 *
 * Keeps the store inside the theme's templates, header, footer, and design
 * system while using WooCommerce's native hooks and templates.
 *
 * @package Titas_Malunggay_Tea
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Whether WooCommerce is active.
 *
 * @return bool
 */
function titas_wc_active() {
	return class_exists( 'WooCommerce' );
}

/**
 * Shop archive URL.
 *
 * @return string
 */
function titas_shop_url() {
	if ( titas_wc_active() && function_exists( 'wc_get_page_id' ) ) {
		$shop_id = (int) wc_get_page_id( 'shop' );
		if ( $shop_id > 0 ) {
			$url = get_permalink( $shop_id );
			if ( $url ) {
				return $url;
			}
		}
	}
	return titas_page_url( 'shop' );
}

/**
 * Cart page URL.
 *
 * @return string
 */
function titas_cart_url() {
	if ( titas_wc_active() && function_exists( 'wc_get_cart_url' ) ) {
		return wc_get_cart_url();
	}
	return home_url( '/cart/' );
}

/**
 * My Account URL.
 *
 * @return string
 */
function titas_account_url() {
	if ( titas_wc_active() && function_exists( 'wc_get_page_id' ) ) {
		$page_id = (int) wc_get_page_id( 'myaccount' );
		if ( $page_id > 0 ) {
			$url = get_permalink( $page_id );
			if ( $url ) {
				return $url;
			}
		}
	}
	return home_url( '/my-account/' );
}

/**
 * Terms and conditions URL.
 *
 * @return string
 */
function titas_terms_url() {
	if ( titas_wc_active() && function_exists( 'wc_terms_and_conditions_page_id' ) ) {
		$page_id = (int) wc_terms_and_conditions_page_id();
		if ( $page_id > 0 ) {
			$url = get_permalink( $page_id );
			if ( $url ) {
				return $url;
			}
		}
	}
	return titas_page_url( 'terms-and-conditions' );
}

/**
 * Privacy policy URL.
 *
 * @return string
 */
function titas_privacy_url() {
	if ( function_exists( 'get_privacy_policy_url' ) ) {
		$url = get_privacy_policy_url();
		if ( $url ) {
			return $url;
		}
	}
	return titas_page_url( 'privacy-policy' );
}

/**
 * Order information URL.
 *
 * @return string
 */
function titas_order_info_url() {
	return titas_page_url( 'order-information' );
}

/**
 * Featured store product ID (the seeded Tita's Malunggay Tea product).
 *
 * @return int
 */
function titas_wc_featured_product_id() {
	static $product_id = null;
	if ( null !== $product_id ) {
		return $product_id;
	}

	$product_id = 0;

	if ( titas_wc_active() ) {
		$query = new WP_Query(
			array(
				'post_type'           => 'product',
				'post_status'         => 'publish',
				'name'                => 'titas-malunggay-tea',
				'posts_per_page'      => 1,
				'fields'              => 'ids',
				'no_found_rows'       => true,
				'ignore_sticky_posts' => true,
			)
		);
		if ( ! empty( $query->posts ) ) {
			$product_id = (int) $query->posts[0];
		}

		if ( ! $product_id && function_exists( 'wc_get_products' ) ) {
			$featured = wc_get_products(
				array(
					'featured' => true,
					'limit'    => 1,
					'return'   => 'ids',
					'status'   => 'publish',
				)
			);
			if ( ! empty( $featured ) ) {
				$product_id = (int) $featured[0];
			}
		}

		if ( ! $product_id && function_exists( 'wc_get_products' ) ) {
			$any = wc_get_products(
				array(
					'limit'  => 1,
					'return' => 'ids',
					'status' => 'publish',
				)
			);
			if ( ! empty( $any ) ) {
				$product_id = (int) $any[0];
			}
		}
	}

	$product_id = (int) apply_filters( 'titas_featured_product_id', $product_id );
	return $product_id;
}

/**
 * Featured product permalink, or the shop URL when no product exists.
 *
 * @return string
 */
function titas_wc_featured_product_url() {
	$product_id = titas_wc_featured_product_id();
	if ( $product_id ) {
		$url = get_permalink( $product_id );
		if ( $url ) {
			return $url;
		}
	}
	return titas_shop_url();
}

/**
 * Number of items in the cart.
 *
 * @return int
 */
function titas_wc_cart_count() {
	if ( ! titas_wc_active() || ! function_exists( 'WC' ) ) {
		return 0;
	}
	$wc = WC();
	if ( ! $wc ) {
		return 0;
	}
	if ( ! $wc->cart && function_exists( 'wc_load_cart' ) ) {
		wc_load_cart();
	}
	return $wc->cart ? (int) $wc->cart->get_cart_contents_count() : 0;
}

/**
 * Header cart link markup (also used as a cart fragment).
 *
 * @return string
 */
function titas_wc_cart_link_html() {
	$count = titas_wc_cart_count();
	$label = sprintf(
		/* translators: %s: number of items in the cart. */
		_n( 'Shopping cart, %s item', 'Shopping cart, %s items', $count, 'titas-malunggay-tea' ),
		number_format_i18n( $count )
	);

	ob_start();
	?>
	<a class="header-utility__link titas-header-cart" href="<?php echo esc_url( titas_cart_url() ); ?>" aria-label="<?php echo esc_attr( $label ); ?>">
		<svg class="header-utility__icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
			<path d="M6 7h12l-1.2 11.2a2 2 0 0 1-2 1.8H9.2a2 2 0 0 1-2-1.8L6 7Z"/>
			<path d="M9 7V5.8a3 3 0 0 1 6 0V7"/>
		</svg>
		<span class="header-utility__label"><?php esc_html_e( 'Cart', 'titas-malunggay-tea' ); ?></span>
		<span class="titas-cart-count" aria-hidden="true"><?php echo esc_html( number_format_i18n( $count ) ); ?></span>
	</a>
	<?php
	return trim( (string) ob_get_clean() );
}

/**
 * Echo the header cart link.
 */
function titas_wc_cart_link() {
	echo titas_wc_cart_link_html(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in helper.
}

/**
 * Header utility links: My Account and Cart.
 */
function titas_wc_header_utility() {
	if ( ! titas_wc_active() ) {
		return;
	}
	?>
	<div class="header-utility">
		<a class="header-utility__link" href="<?php echo esc_url( titas_account_url() ); ?>" aria-label="<?php esc_attr_e( 'My Account', 'titas-malunggay-tea' ); ?>">
			<svg class="header-utility__icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
				<circle cx="12" cy="8" r="3.6"/>
				<path d="M5 20a7 7 0 0 1 14 0"/>
			</svg>
			<span class="header-utility__label"><?php esc_html_e( 'My Account', 'titas-malunggay-tea' ); ?></span>
		</a>
		<?php echo titas_wc_cart_link_html(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in helper. ?>
	</div>
	<?php
}

/**
 * Keep the header count in sync with WooCommerce cart fragments.
 *
 * @param array $fragments Cart fragments.
 * @return array
 */
function titas_wc_cart_fragments( $fragments ) {
	$fragments['a.titas-header-cart'] = titas_wc_cart_link_html();
	return $fragments;
}
add_filter( 'woocommerce_add_to_cart_fragments', 'titas_wc_cart_fragments' );

/**
 * Register the sandbox test card gateway.
 *
 * @param array $gateways Gateways.
 * @return array
 */
function titas_wc_register_gateways( $gateways ) {
	if ( ! class_exists( 'WC_Payment_Gateway' ) ) {
		return $gateways;
	}
	$file = TITAS_THEME_DIR . '/inc/class-titas-test-gateway.php';
	if ( file_exists( $file ) ) {
		require_once $file;
	}
	if ( class_exists( 'Titas_Test_Card_Gateway' ) ) {
		$gateways[] = 'Titas_Test_Card_Gateway';
	}
	return $gateways;
}
add_filter( 'woocommerce_payment_gateways', 'titas_wc_register_gateways' );

/**
 * Verify the sandbox gateway nonce early in checkout.
 *
 * WooCommerce logs in a newly created customer before calling the gateway, and
 * WordPress nonces created while logged out are invalid after that login. Run
 * this on woocommerce_checkout_process, before the customer is created.
 */
function titas_wc_validate_test_gateway_nonce_early() {
	if ( ! class_exists( 'Titas_Test_Card_Gateway' ) ) {
		$file = TITAS_THEME_DIR . '/inc/class-titas-test-gateway.php';
		if ( file_exists( $file ) && class_exists( 'WC_Payment_Gateway' ) ) {
			require_once $file;
		}
	}
	if ( class_exists( 'Titas_Test_Card_Gateway' ) ) {
		Titas_Test_Card_Gateway::validate_payment_nonce();
	}
}
add_action( 'woocommerce_checkout_process', 'titas_wc_validate_test_gateway_nonce_early', 5 );

/**
 * Pre-check the "Create an account?" checkbox at checkout.
 *
 * @return bool
 */
function titas_wc_create_account_checked() {
	return true;
}
add_filter( 'woocommerce_create_account_default_checked', 'titas_wc_create_account_checked' );

/**
 * The page banner already prints the archive title as the single H1.
 *
 * @return bool
 */
function titas_wc_hide_archive_title() {
	return false;
}
add_filter( 'woocommerce_show_page_title', 'titas_wc_hide_archive_title' );

/**
 * Keep Event Manager users able to reach wp-admin while WooCommerce is active.
 *
 * WooCommerce redirects users who cannot edit posts away from wp-admin. The
 * custom Event Manager role lacks that capability, so grant it explicitly
 * while leaving customers (no edit_events) subject to the redirect.
 *
 * @param bool $prevent Whether to prevent admin access.
 * @return bool
 */
function titas_wc_allow_event_manager_admin( $prevent ) {
	if ( function_exists( 'current_user_can' ) && current_user_can( 'edit_events' ) ) {
		return false;
	}
	return $prevent;
}
add_filter( 'woocommerce_prevent_admin_access', 'titas_wc_allow_event_manager_admin' );

/**
 * Use the theme's root woocommerce.php for all WooCommerce archive/single views.
 *
 * @param string $template Template path.
 * @return string
 */
function titas_wc_template_include( $template ) {
	if ( titas_wc_active() && function_exists( 'is_woocommerce' ) && is_woocommerce() ) {
		$wc_template = locate_template( 'woocommerce.php' );
		if ( $wc_template ) {
			return $wc_template;
		}
	}
	return $template;
}
add_filter( 'template_include', 'titas_wc_template_include', 99 );

/**
 * Shop toolbar open wrapper.
 */
function titas_wc_shop_toolbar_open() {
	echo '<div class="titas-shop-toolbar">';
}

/**
 * Shop toolbar close wrapper.
 */
function titas_wc_shop_toolbar_close() {
	echo '</div>';
}

/**
 * Short description in the shop loop.
 */
function titas_wc_loop_excerpt() {
	global $product;
	if ( ! $product instanceof WC_Product ) {
		return;
	}
	$text = $product->get_short_description();
	if ( ! $text ) {
		$text = $product->get_description();
	}
	$text = wp_strip_all_tags( strip_shortcodes( (string) $text ) );
	if ( ! $text ) {
		return;
	}
	echo '<div class="titas-loop-excerpt">' . esc_html( wp_trim_words( $text, 22, '…' ) ) . '</div>';
}

/**
 * "View Product" button in the shop loop.
 */
function titas_wc_loop_view_product_button() {
	global $product;
	if ( ! $product instanceof WC_Product ) {
		return;
	}
	$url = $product->get_permalink();
	if ( ! $url ) {
		return;
	}
	printf(
		'<a class="btn btn-primary titas-loop-btn" href="%s">%s</a>',
		esc_url( $url ),
		esc_html__( 'View Product', 'titas-malunggay-tea' )
	);
}

/**
 * Replace default WooCommerce layout hooks with theme-integrated ones.
 */
function titas_wc_setup_hooks() {
	if ( ! titas_wc_active() ) {
		return;
	}

	// Theme renders its own wrappers and banners.
	remove_action( 'woocommerce_before_main_content', 'woocommerce_output_content_wrapper', 10 );
	remove_action( 'woocommerce_after_main_content', 'woocommerce_output_content_wrapper_end', 10 );
	remove_action( 'woocommerce_sidebar', 'woocommerce_get_sidebar', 10 );
	remove_action( 'woocommerce_before_main_content', 'woocommerce_breadcrumb', 20 );

	// Loop presentation.
	remove_action( 'woocommerce_after_shop_loop_item', 'woocommerce_template_loop_add_to_cart', 10 );
	add_action( 'woocommerce_before_shop_loop', 'titas_wc_shop_toolbar_open', 5 );
	add_action( 'woocommerce_before_shop_loop', 'titas_wc_shop_toolbar_close', 50 );
	add_action( 'woocommerce_after_shop_loop_item_title', 'titas_wc_loop_excerpt', 9 );
	add_action( 'woocommerce_after_shop_loop_item', 'titas_wc_loop_view_product_button', 10 );

	// Banner already supplies the product title as the page's single H1.
	remove_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_title', 5 );
}
add_action( 'init', 'titas_wc_setup_hooks', 20 );

/**
 * Banner title for WooCommerce archive/single views.
 *
 * @return string
 */
function titas_wc_banner_title() {
	if ( ! titas_wc_active() ) {
		return get_the_title();
	}
	if ( function_exists( 'is_shop' ) && is_shop() ) {
		$shop_id = (int) wc_get_page_id( 'shop' );
		$title   = $shop_id > 0 ? get_the_title( $shop_id ) : '';
		return $title ? $title : __( 'Shop', 'titas-malunggay-tea' );
	}
	if ( function_exists( 'is_product_taxonomy' ) && is_product_taxonomy() ) {
		return wp_strip_all_tags( woocommerce_page_title( false ) );
	}
	if ( function_exists( 'is_product' ) && is_product() ) {
		return get_the_title();
	}
	return get_the_title();
}

/**
 * Banner image URL for WooCommerce archive/single views.
 *
 * @return string
 */
function titas_wc_banner_image_url() {
	return titas_fallback_banner_url();
}

/**
 * Capture the current front-end WooCommerce page title for the banner.
 *
 * @return string
 */
function titas_wc_breadcrumb_shop_label() {
	$shop_id = (int) wc_get_page_id( 'shop' );
	$title   = $shop_id > 0 ? get_the_title( $shop_id ) : '';
	return $title ? $title : __( 'Shop', 'titas-malunggay-tea' );
}

/**
 * Admin notice: sandbox gateway is enabled.
 */
function titas_wc_sandbox_admin_notice() {
	if ( ! titas_wc_active() || ! function_exists( 'get_current_screen' ) ) {
		return;
	}
	$screen = get_current_screen();
	if ( ! $screen ) {
		return;
	}
	$is_order_screen   = ( false !== strpos( (string) $screen->id, 'wc-orders' ) || false !== strpos( (string) $screen->id, 'shop_order' ) || in_array( (string) $screen->post_type, array( 'shop_order', 'shop_order_placehold' ), true ) );
	$is_product_screen = ( 'product' === $screen->post_type || false !== strpos( (string) $screen->id, 'edit-product' ) );
	if ( ! $is_order_screen && ! $is_product_screen ) {
		return;
	}
	echo '<div class="notice notice-warning"><p><strong>' . esc_html__( 'Sandbox gateway active:', 'titas-malunggay-tea' ) . '</strong> ' . esc_html__( "The Tita's Sandbox Test Card gateway is enabled. Orders paid with it are simulated test orders (marked TEST- and flagged in order data) and no real funds are transferred. Disable it before accepting live orders.", 'titas-malunggay-tea' ) . '</p></div>';
}
add_action( 'admin_notices', 'titas_wc_sandbox_admin_notice' );

/**
 * Admin order screen: flag sandbox orders and show safe test metadata.
 *
 * @param WC_Order $order Order.
 */
function titas_wc_admin_order_sandbox_notice( $order ) {
	if ( ! $order instanceof WC_Order ) {
		return;
	}
	if ( 'yes' !== $order->get_meta( '_titas_sandbox_gateway' ) ) {
		return;
	}
	$card       = $order->get_meta( '_titas_sandbox_card' );
	$reference  = $order->get_meta( '_titas_sandbox_reference' );
	$outcome    = $order->get_meta( '_titas_sandbox_outcome' );
	?>
	<div class="titas-sandbox-admin" style="margin-top:12px;padding:10px 12px;border-left:4px solid #B3402A;background:#FBEAE5;">
		<p style="margin:0 0 4px;"><strong><?php esc_html_e( 'Sandbox test order', 'titas-malunggay-tea' ); ?></strong> — <?php esc_html_e( 'Simulated payment; no real funds were transferred.', 'titas-malunggay-tea' ); ?></p>
		<?php if ( $card ) : ?>
			<p style="margin:0 0 4px;"><?php echo esc_html( sprintf( /* translators: %s: test card brand + last four digits. */ __( 'Test card: %s', 'titas-malunggay-tea' ), $card ) ); ?></p>
		<?php endif; ?>
		<?php if ( $reference ) : ?>
			<p style="margin:0 0 4px;"><?php echo esc_html( sprintf( /* translators: %s: sandbox reference. */ __( 'Sandbox reference: %s', 'titas-malunggay-tea' ), $reference ) ); ?></p>
		<?php endif; ?>
		<?php if ( $outcome ) : ?>
			<p style="margin:0;"><?php echo esc_html( sprintf( /* translators: %s: sandbox outcome. */ __( 'Outcome: %s', 'titas-malunggay-tea' ), $outcome ) ); ?></p>
		<?php endif; ?>
	</div>
	<?php
}
add_action( 'woocommerce_admin_order_data_after_billing_address', 'titas_wc_admin_order_sandbox_notice', 10, 1 );

/**
 * Front-end order details: clearly mark sandbox test orders.
 *
 * @param WC_Order $order Order.
 */
function titas_wc_sandbox_frontend_notice( $order ) {
	if ( ! $order instanceof WC_Order ) {
		return;
	}
	if ( 'yes' !== $order->get_meta( '_titas_sandbox_gateway' ) ) {
		return;
	}
	echo '<div class="titas-sandbox-notice" role="status"><strong>' . esc_html__( 'Sandbox test order.', 'titas-malunggay-tea' ) . '</strong> ' . esc_html__( 'This payment was simulated using a test card. No real funds were transferred.', 'titas-malunggay-tea' ) . '</div>';
}
add_action( 'woocommerce_order_details_after_order_table', 'titas_wc_sandbox_frontend_notice', 10, 1 );

/**
 * Branded WooCommerce email styles.
 *
 * @param string $css   Default inline CSS.
 * @param mixed  $email WC_Email instance.
 * @return string
 */
function titas_wc_email_styles( $css, $email = null ) {
	$brand = '
		body { background-color: #FAF7F0; }
		#wrapper { background-color: #FAF7F0; }
		#template_container { background-color: #ffffff; border-color: #E4D9C5; border-radius: 12px; overflow: hidden; }
		#template_header { background-color: #1B4332; border-bottom: 0; }
		#template_header h1, #template_header h1 a { color: #ffffff; font-family: Georgia, "Times New Roman", serif; }
		#header_wrapper { padding: 24px 48px; }
		#body_content { background-color: #ffffff; }
		#body_content_inner { color: #2A2E2B; font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Helvetica, Arial, sans-serif; font-size: 14px; line-height: 1.65; }
		#body_content_inner h1, #body_content_inner h2, #body_content_inner h3 { color: #1B4332; font-family: Georgia, "Times New Roman", serif; }
		.link, .link a, a { color: #2D6A4F; }
		#template_footer td { padding: 12px 48px; }
		#template_footer #credit { color: #6b6f6c; font-size: 11px; }
	';
	return $css . $brand;
}
add_filter( 'woocommerce_email_styles', 'titas_wc_email_styles', 20, 2 );

/**
 * Fall back to the theme's email logo when no email header image is set.
 *
 * @param string $value Stored option value.
 * @return string
 */
function titas_wc_email_header_image_fallback( $value ) {
	if ( empty( $value ) && file_exists( TITAS_THEME_DIR . '/assets/img/logo-email.png' ) ) {
		return TITAS_THEME_URI . '/assets/img/logo-email.png';
	}
	return $value;
}
add_filter( 'option_woocommerce_email_header_image', 'titas_wc_email_header_image_fallback' );
