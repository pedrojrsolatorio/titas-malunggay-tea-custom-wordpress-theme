<?php
/**
 * Contact form partial.
 *
 * @package Titas_Malunggay_Tea
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>

<section class="section section-contact-form" id="inquiry">
	<div class="container container--narrow">
		<div class="section-head section-head--center" data-reveal>
			<p class="section-eyebrow"><?php esc_html_e( 'Get in Touch', 'titas-malunggay-tea' ); ?></p>
			<h2 class="section-title"><?php esc_html_e( 'Send Us a Message', 'titas-malunggay-tea' ); ?></h2>
		</div>

		<form class="contact-form" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" data-reveal>
			<input type="hidden" name="action" value="titas_contact">
			<?php wp_nonce_field( 'titas_contact_submit', 'titas_contact_nonce' ); ?>

			<!-- Honeypot -->
			<div class="hp-field" aria-hidden="true">
				<label for="titas_website"><?php esc_html_e( 'Website', 'titas-malunggay-tea' ); ?></label>
				<input type="text" id="titas_website" name="titas_website" tabindex="-1" autocomplete="off">
			</div>

			<div class="form-row">
				<div class="form-field">
					<label for="contact_name"><?php esc_html_e( 'Name *', 'titas-malunggay-tea' ); ?></label>
					<input type="text" id="contact_name" name="contact_name" required autocomplete="name">
				</div>
				<div class="form-field">
					<label for="contact_email"><?php esc_html_e( 'Email *', 'titas-malunggay-tea' ); ?></label>
					<input type="email" id="contact_email" name="contact_email" required autocomplete="email">
				</div>
			</div>

			<div class="form-field">
				<label for="contact_subject"><?php esc_html_e( 'Subject', 'titas-malunggay-tea' ); ?></label>
				<input type="text" id="contact_subject" name="contact_subject">
			</div>

			<div class="form-field">
				<label for="contact_message"><?php esc_html_e( 'Message *', 'titas-malunggay-tea' ); ?></label>
				<textarea id="contact_message" name="contact_message" rows="6" required></textarea>
			</div>

			<button type="submit" class="btn btn-primary btn-lg">
				<?php esc_html_e( 'Send Message', 'titas-malunggay-tea' ); ?>
			</button>
		</form>
	</div>
</section>
