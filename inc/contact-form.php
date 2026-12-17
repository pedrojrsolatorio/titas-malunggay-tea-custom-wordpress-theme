<?php
/**
 * Contact form handler.
 *
 * @package Titas_Malunggay_Tea
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Process contact form submissions (admin-post.php).
 */
function titas_handle_contact_form() {
	// Nonce check.
	$nonce = isset( $_POST['titas_contact_nonce'] ) ? sanitize_text_field( wp_unslash( $_POST['titas_contact_nonce'] ) ) : '';
	if ( ! wp_verify_nonce( $nonce, 'titas_contact_submit' ) ) {
		wp_safe_redirect( add_query_arg( 'contact', 'invalid', wp_get_referer() ? wp_get_referer() : home_url( '/contact-us/' ) ) );
		exit;
	}

	// Honeypot: hidden field should be empty.
	if ( ! empty( $_POST['titas_website'] ) ) {
		wp_safe_redirect( add_query_arg( 'contact', 'invalid', home_url( '/contact-us/' ) ) );
		exit;
	}

	$name    = isset( $_POST['contact_name'] ) ? sanitize_text_field( wp_unslash( $_POST['contact_name'] ) ) : '';
	$email   = isset( $_POST['contact_email'] ) ? sanitize_email( wp_unslash( $_POST['contact_email'] ) ) : '';
	$subject = isset( $_POST['contact_subject'] ) ? sanitize_text_field( wp_unslash( $_POST['contact_subject'] ) ) : '';
	$message = isset( $_POST['contact_message'] ) ? sanitize_textarea_field( wp_unslash( $_POST['contact_message'] ) ) : '';

	$errors = array();
	if ( empty( $name ) ) {
		$errors[] = __( 'Please enter your name.', 'titas-malunggay-tea' );
	}
	if ( empty( $email ) || ! is_email( $email ) ) {
		$errors[] = __( 'Please enter a valid email address.', 'titas-malunggay-tea' );
	}
	if ( empty( $message ) ) {
		$errors[] = __( 'Please enter your message.', 'titas-malunggay-tea' );
	}

	if ( ! empty( $errors ) ) {
		wp_safe_redirect( add_query_arg( 'contact', 'error', home_url( '/contact-us/' ) ) );
		exit;
	}

	if ( empty( $subject ) ) {
		$subject = sprintf( __( 'Website inquiry from %s', 'titas-malunggay-tea' ), $name );
	}

	$to      = titas_setting( 'contact_email', get_option( 'admin_email' ) );
	$headers = array(
		'Content-Type: text/plain; charset=UTF-8',
		'Reply-To: ' . $name . ' <' . $email . '>',
	);

	$body = sprintf(
		"Name: %s\nEmail: %s\n\n%s",
		$name,
		$email,
		$message
	);

	$sent = wp_mail( $to, $subject, $body, $headers );

	if ( $sent ) {
		wp_safe_redirect( add_query_arg( 'contact', 'success', home_url( '/contact-us/' ) ) );
		exit;
	}

	wp_safe_redirect( add_query_arg( 'contact', 'failed', home_url( '/contact-us/' ) ) );
	exit;
}
add_action( 'admin_post_titas_contact', 'titas_handle_contact_form' );
add_action( 'admin_post_nopriv_titas_contact', 'titas_handle_contact_form' );
