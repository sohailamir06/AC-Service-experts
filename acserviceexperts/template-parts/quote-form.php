<?php
/**
 * "Get a Free Quote" form. Submits to admin-post.php (see inc/quote-form.php).
 * With JavaScript it is sent in the background (data-ajax) and the result shown in place;
 * without JavaScript it posts normally and the page shows the result after redirecting back.
 *
 * @package ACSE
 */

defined( 'ABSPATH' ) || exit;

$acse_b      = acse_business();
$acse_status = isset( $_GET['quote'] ) ? sanitize_key( wp_unslash( $_GET['quote'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
?>
<section class="quote-form" id="quote" aria-labelledby="quote-form-title">
	<div class="quote-form__head">
		<p class="eyebrow"><?php esc_html_e( 'Request Service', 'acserviceexperts' ); ?></p>
		<h2 id="quote-form-title"><?php esc_html_e( 'Get a Free Quote', 'acserviceexperts' ); ?></h2>
		<p><?php esc_html_e( 'Tell us what you need and we will call you back. For emergencies, call 24/7:', 'acserviceexperts' ); ?> <a href="<?php echo esc_attr( acse_tel_href() ); ?>"><?php echo esc_html( $acse_b['phone_display'] ); ?></a></p>
	</div>

	<div class="form-status" role="status" aria-live="polite" data-form-status>
		<?php if ( 'sent' === $acse_status ) : ?>
			<p class="form-status__msg form-status__msg--success"><?php esc_html_e( 'Thank you! Your request has been sent. We will contact you shortly.', 'acserviceexperts' ); ?></p>
		<?php elseif ( 'error' === $acse_status ) : ?>
			<p class="form-status__msg form-status__msg--error"><?php echo esc_html( acse_quote_error_message() ); ?></p>
		<?php endif; ?>
	</div>

	<form class="form" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" method="post" novalidate data-quote-form data-ajax>
		<input type="hidden" name="action" value="acse_quote">
		<input type="hidden" name="return" value="<?php echo esc_url( get_permalink() ); ?>">
		<?php get_template_part( 'template-parts/quote-form-fields' ); ?>
	</form>
</section>
