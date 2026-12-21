<?php
/**
 * Sandbox test card payment gateway.
 *
 * Local-only simulation used to test the full WooCommerce checkout flow.
 * It never contacts a payment processor, never stores card details, and only
 * recognizes the documented test card numbers. Real card numbers are rejected.
 *
 * @package Titas_Malunggay_Tea
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! class_exists( 'WC_Payment_Gateway' ) ) {
	return;
}

if ( class_exists( 'Titas_Test_Card_Gateway' ) ) {
	return;
}

/**
 * Sandbox test card gateway.
 */
class Titas_Test_Card_Gateway extends WC_Payment_Gateway {

	/**
	 * Whether the sandbox payment nonce passed for the current checkout request.
	 *
	 * @var bool|null
	 */
	private static $nonce_verified = null;

	/**
	 * Constructor.
	 */
	public function __construct() {
		$this->id                 = 'titas_test_gateway';
		$this->has_fields         = true;
		$this->method_title       = __( "Tita's Sandbox Test Card", 'titas-malunggay-tea' );
		$this->method_description = __( 'Test-mode-only payment gateway for verifying the checkout flow. It accepts documented test card numbers and simulates approved or declined payments. It never contacts a payment processor, cannot charge a real card, and does not store card details. Disable before accepting live orders.', 'titas-malunggay-tea' );
		$this->supports           = array( 'products' );

		$this->init_form_fields();
		$this->init_settings();

		$this->title       = $this->get_option( 'title', __( 'Test Card (Sandbox - no real charge)', 'titas-malunggay-tea' ) );
		$this->description = $this->get_option( 'description', $this->default_description() );

		add_action( 'woocommerce_update_options_payment_gateways_' . $this->id, array( $this, 'process_admin_options' ) );
	}

	/**
	 * Verify the sandbox payment nonce before checkout creates or logs in a customer.
	 *
	 * WordPress nonces change when a guest is logged in; the account created during
	 * checkout would otherwise invalidate a nonce generated while the shopper was
	 * logged out.
	 */
	public static function validate_payment_nonce() {
		// phpcs:ignore WordPress.Security.NonceVerification.Missing -- The nonce is verified below.
		$payment_method = isset( $_POST['payment_method'] ) ? sanitize_text_field( wp_unslash( $_POST['payment_method'] ) ) : '';
		if ( 'titas_test_gateway' !== $payment_method ) {
			return;
		}

		// phpcs:disable WordPress.Security.NonceVerification.Missing -- The nonce is verified below.
		$nonce = isset( $_POST['titas_test_gateway_nonce'] ) ? sanitize_text_field( wp_unslash( $_POST['titas_test_gateway_nonce'] ) ) : '';
		// phpcs:enable WordPress.Security.NonceVerification.Missing

		self::$nonce_verified = (bool) wp_verify_nonce( $nonce, 'titas_test_gateway_payment' );

		if ( ! self::$nonce_verified ) {
			wc_add_notice( __( 'Your session expired. Please reload the checkout page and try again.', 'titas-malunggay-tea' ), 'error' );
		}
	}

	/**
	 * Default gateway description shown on checkout.
	 *
	 * @return string
	 */
	private function default_description() {
		return __( '<strong>Sandbox test mode:</strong> No real payment is taken and no card details are stored. Enter one of the documented test card numbers to simulate a payment.', 'titas-malunggay-tea' );
	}

	/**
	 * Admin settings fields.
	 */
	public function init_form_fields() {
		$this->form_fields = array(
			'enabled'     => array(
				'title'   => __( 'Enable / Disable', 'titas-malunggay-tea' ),
				'type'    => 'checkbox',
				'label'   => __( 'Enable the sandbox test card gateway (test mode only)', 'titas-malunggay-tea' ),
				'default' => 'no',
			),
			'title'       => array(
				'title'       => __( 'Title', 'titas-malunggay-tea' ),
				'type'        => 'text',
				'description' => __( 'Title shown to customers at checkout.', 'titas-malunggay-tea' ),
				'default'     => __( 'Test Card (Sandbox - no real charge)', 'titas-malunggay-tea' ),
				'desc_tip'    => true,
			),
			'description' => array(
				'title'       => __( 'Description', 'titas-malunggay-tea' ),
				'type'        => 'textarea',
				'description' => __( 'Shown below the payment method at checkout.', 'titas-malunggay-tea' ),
				'default'     => $this->default_description(),
			),
		);
	}

	/**
	 * Documented test card numbers (based on Stripe's published test cards).
	 *
	 * @return array
	 */
	public static function test_cards() {
		return array(
			'4242424242424242' => array(
				'brand'   => 'Visa',
				'outcome' => 'approved',
			),
			'4000056655665556' => array(
				'brand'   => 'Visa debit',
				'outcome' => 'approved',
			),
			'5555555555554444' => array(
				'brand'   => 'Mastercard',
				'outcome' => 'approved',
			),
			'378282246310005'  => array(
				'brand'   => 'American Express',
				'outcome' => 'approved',
			),
			'6011111111111117' => array(
				'brand'   => 'Discover',
				'outcome' => 'approved',
			),
			'4000000000000002' => array(
				'brand'   => 'Visa',
				'outcome' => 'declined',
				'reason'  => __( 'The card was declined.', 'titas-malunggay-tea' ),
			),
			'4000000000009995' => array(
				'brand'   => 'Visa',
				'outcome' => 'declined',
				'reason'  => __( 'The card has insufficient funds.', 'titas-malunggay-tea' ),
			),
			'4000000000000127' => array(
				'brand'   => 'Visa',
				'outcome' => 'declined',
				'reason'  => __( 'The card security code is incorrect.', 'titas-malunggay-tea' ),
			),
			'4000000000000069' => array(
				'brand'   => 'Visa',
				'outcome' => 'declined',
				'reason'  => __( 'The card has expired.', 'titas-malunggay-tea' ),
			),
			'4000000000000119' => array(
				'brand'   => 'Visa',
				'outcome' => 'declined',
				'reason'  => __( 'An error occurred while processing the card.', 'titas-malunggay-tea' ),
			),
		);
	}

	/**
	 * Test card fields on the checkout page.
	 */
	public function payment_fields() {
		if ( $this->description ) {
			echo wpautop( wp_kses_post( $this->description ) );
		}
		?>
		<div class="titas-test-gateway" id="titas-test-gateway-fields">
			<p class="titas-test-gateway__notice">
				<strong><?php esc_html_e( 'Sandbox test mode', 'titas-malunggay-tea' ); ?></strong>
				<?php esc_html_e( 'Only documented test card numbers are accepted. Real cards are rejected; nothing is charged or stored.', 'titas-malunggay-tea' ); ?>
			</p>

			<p class="form-row form-row-wide">
				<label for="titas-test-card-number">
					<?php esc_html_e( 'Test card number', 'titas-malunggay-tea' ); ?>
					<span class="required" aria-hidden="true">*</span>
				</label>
				<input type="text" inputmode="numeric" autocomplete="off" class="input-text"
					name="titas_test_card_number" id="titas-test-card-number" maxlength="23"
					placeholder="4242 4242 4242 4242" required aria-required="true" />
			</p>

			<div class="titas-test-gateway__row">
				<p class="form-row form-row-first">
					<label for="titas-test-card-expiry">
						<?php esc_html_e( 'Expiry (MM/YY)', 'titas-malunggay-tea' ); ?>
						<span class="required" aria-hidden="true">*</span>
					</label>
					<input type="text" inputmode="numeric" autocomplete="off" class="input-text"
						name="titas_test_card_expiry" id="titas-test-card-expiry" maxlength="7"
						placeholder="12/34" required aria-required="true" />
				</p>
				<p class="form-row form-row-last">
					<label for="titas-test-card-cvc">
						<?php esc_html_e( 'CVC', 'titas-malunggay-tea' ); ?>
						<span class="required" aria-hidden="true">*</span>
					</label>
					<input type="password" inputmode="numeric" autocomplete="off" class="input-text"
						name="titas_test_card_cvc" id="titas-test-card-cvc" maxlength="4"
						placeholder="123" required aria-required="true" />
				</p>
			</div>

			<details class="titas-test-gateway__help">
				<summary><?php esc_html_e( 'Accepted test card numbers', 'titas-malunggay-tea' ); ?></summary>
				<p><strong><?php esc_html_e( 'Approved:', 'titas-malunggay-tea' ); ?></strong>
					<?php esc_html_e( '4242 4242 4242 4242 (Visa), 4000 0566 5566 5556 (Visa debit), 5555 5555 5555 4444 (Mastercard), 3782 822463 10005 (Amex), 6011 1111 1111 1117 (Discover).', 'titas-malunggay-tea' ); ?>
				</p>
				<p><strong><?php esc_html_e( 'Declined:', 'titas-malunggay-tea' ); ?></strong>
					<?php esc_html_e( '4000 0000 0000 0002 (declined), 4000 0000 0000 9995 (insufficient funds), 4000 0000 0000 0127 (incorrect CVC), 4000 0000 0000 0069 (expired), 4000 0000 0000 0119 (processing error).', 'titas-malunggay-tea' ); ?>
				</p>
				<p><?php esc_html_e( 'Use any future expiry date (for example 12/34) and any 3-digit CVC (4 digits for Amex).', 'titas-malunggay-tea' ); ?></p>
			</details>

			<?php wp_nonce_field( 'titas_test_gateway_payment', 'titas_test_gateway_nonce' ); ?>
		</div>
		<?php
	}

	/**
	 * Parse an MM/YY or MM/YYYY expiry string.
	 *
	 * @param string $raw Raw expiry value.
	 * @return array|false
	 */
	private function parse_expiry( $raw ) {
		$raw = trim( (string) $raw );
		if ( ! preg_match( '#^(0[1-9]|1[0-2])\s*/\s*(\d{2}|\d{4})$#', $raw, $matches ) ) {
			return false;
		}
		$month = (int) $matches[1];
		$year  = (int) $matches[2];
		if ( $year < 100 ) {
			$year += 2000;
		}
		return array(
			'month' => $month,
			'year'  => $year,
		);
	}

	/**
	 * Store safe test markers on the order (never the card number or CVC).
	 *
	 * @param WC_Order $order Order.
	 * @param string   $card  Brand + last four digits of a TEST card.
	 */
	private function mark_test_order( $order, $card ) {
		$order->update_meta_data( '_titas_sandbox_gateway', 'yes' );
		$order->update_meta_data( '_titas_sandbox_card', $card );
	}

	/**
	 * Fail a test payment, record it on the order and add a checkout notice.
	 *
	 * @param WC_Order $order   Order.
	 * @param string   $message Customer-facing reason.
	 * @param string   $card    Optional test card label.
	 * @return array
	 */
	private function fail_payment( $order, $message, $card = '' ) {
		if ( $card ) {
			$this->mark_test_order( $order, $card );
		}
		$order->update_meta_data( '_titas_sandbox_outcome', 'declined' );
		$order->update_status(
			'failed',
			sprintf(
				/* translators: 1: test card label, 2: reason. */
				__( 'Sandbox test payment declined (%1$s): %2$s No real charge was made; this is a test order only.', 'titas-malunggay-tea' ),
				$card ? $card : __( 'test card not processed', 'titas-malunggay-tea' ),
				$message
			)
		);
		wc_add_notice( $message, 'error' );
		return array( 'result' => 'failure' );
	}

	/**
	 * Process a simulated payment.
	 *
	 * @param int $order_id Order ID.
	 * @return array
	 */
	public function process_payment( $order_id ) {
		$order = wc_get_order( $order_id );
		if ( ! $order ) {
			wc_add_notice( __( 'Order not found.', 'titas-malunggay-tea' ), 'error' );
			return array( 'result' => 'failure' );
		}

		if ( null === self::$nonce_verified ) {
			// phpcs:disable WordPress.Security.NonceVerification.Missing -- Verified here when the checkout process hook did not run.
			$nonce = isset( $_POST['titas_test_gateway_nonce'] ) ? sanitize_text_field( wp_unslash( $_POST['titas_test_gateway_nonce'] ) ) : '';
			// phpcs:enable WordPress.Security.NonceVerification.Missing
			self::$nonce_verified = (bool) wp_verify_nonce( $nonce, 'titas_test_gateway_payment' );
		}

		if ( ! self::$nonce_verified ) {
			wc_add_notice( __( 'Your session expired. Please reload the checkout page and try again.', 'titas-malunggay-tea' ), 'error' );
			return array( 'result' => 'failure' );
		}

		// phpcs:disable WordPress.Security.NonceVerification.Missing -- nonce verified above.
		$card_input   = isset( $_POST['titas_test_card_number'] ) ? sanitize_text_field( wp_unslash( $_POST['titas_test_card_number'] ) ) : '';
		$expiry_input = isset( $_POST['titas_test_card_expiry'] ) ? sanitize_text_field( wp_unslash( $_POST['titas_test_card_expiry'] ) ) : '';
		$cvc_input    = isset( $_POST['titas_test_card_cvc'] ) ? sanitize_text_field( wp_unslash( $_POST['titas_test_card_cvc'] ) ) : '';
		// phpcs:enable WordPress.Security.NonceVerification.Missing

		$digits = preg_replace( '/[\s-]+/', '', $card_input );

		if ( ! preg_match( '/^\d{12,19}$/', $digits ) ) {
			return $this->fail_payment( $order, __( 'Enter a valid test card number. No real payment was attempted.', 'titas-malunggay-tea' ) );
		}

		$cards = self::test_cards();
		if ( ! isset( $cards[ $digits ] ) ) {
			return $this->fail_payment(
				$order,
				__( 'Unrecognized card number. This sandbox gateway only accepts documented test card numbers; real cards are rejected and no payment was attempted.', 'titas-malunggay-tea' )
			);
		}

		$card = $cards[ $digits ];

		$expiry = $this->parse_expiry( $expiry_input );
		if ( ! $expiry ) {
			return $this->fail_payment( $order, __( 'Enter the test card expiry as MM/YY (for example 12/34). No real payment was attempted.', 'titas-malunggay-tea' ) );
		}

		if ( ! preg_match( '/^\d{3,4}$/', $cvc_input ) ) {
			return $this->fail_payment( $order, __( 'Enter a 3-digit test CVC (4 digits for Amex, for example 1234). No real payment was attempted.', 'titas-malunggay-tea' ) );
		}

		// Only the brand and last four digits of a TEST card are retained.
		$card_label = sprintf( '%s ending %s', $card['brand'], substr( $digits, -4 ) );

		// Expired expiry date.
		$now_month = (int) current_time( 'n' );
		$now_year  = (int) current_time( 'Y' );
		if ( $expiry['year'] < $now_year || ( $expiry['year'] === $now_year && $expiry['month'] < $now_month ) ) {
			return $this->fail_payment(
				$order,
				__( 'Test payment declined: The card has expired. No real payment was processed.', 'titas-malunggay-tea' ),
				$card_label
			);
		}

		if ( 'declined' === $card['outcome'] ) {
			return $this->fail_payment(
				$order,
				sprintf(
					/* translators: %s: decline reason. */
					__( 'Test payment declined: %s No real payment was processed.', 'titas-malunggay-tea' ),
					$card['reason']
				),
				$card_label
			);
		}

		// Simulated approval.
		$reference = 'TEST-' . $order->get_id() . '-' . strtoupper( wp_generate_password( 8, false, false ) );

		$this->mark_test_order( $order, $card_label );
		$order->update_meta_data( '_titas_sandbox_reference', $reference );
		$order->update_meta_data( '_titas_sandbox_outcome', 'approved' );
		$order->save();

		$order->add_order_note(
			sprintf(
				/* translators: 1: test card label, 2: reference. */
				__( 'Sandbox test payment approved (%1$s). Reference %2$s. No real funds were transferred; this is a test order only.', 'titas-malunggay-tea' ),
				$card_label,
				$reference
			)
		);

		$order->payment_complete( $reference );

		return array(
			'result'   => 'success',
			'redirect' => $this->get_return_url( $order ),
		);
	}
}
