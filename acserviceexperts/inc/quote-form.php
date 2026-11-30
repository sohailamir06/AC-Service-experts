<?php
/**
 * Handles the "Get a Free Quote" form (admin-post.php?action=acse_quote).
 *
 * - Background (fetch) submits send "Accept: application/json" and get {"ok": bool, "message": string}.
 * - Normal submits are redirected back to the form with ?quote=sent|error.
 * - Spam protection: a hidden honeypot field and a minimum fill time. There is deliberately no nonce:
 *   the form is public, changes nothing on the site, and a nonce would break it on cached pages.
 *
 * Emails go to the business address with wp_mail(). Install an SMTP plugin (e.g. WP Mail SMTP) for reliable delivery.
 * Change the recipient with the `acse_quote_recipient` filter.
 *
 * @package ACSE
 */

defined( 'ABSPATH' ) || exit;

/** Error text shown to visitors. */
function acse_quote_error_message() {
	/* translators: %s: phone number. */
	return sprintf( __( 'Sorry, your request could not be sent. Please call us at %s.', 'acserviceexperts' ), acse_business( 'phone_display' ) );
}

/** Sends the response in the format the browser asked for, then exits. */
function acse_quote_respond( $ok, $message, $back ) {
	$wants_json = isset( $_SERVER['HTTP_ACCEPT'] ) && false !== strpos( sanitize_text_field( wp_unslash( $_SERVER['HTTP_ACCEPT'] ) ), 'application/json' );
	if ( $wants_json ) {
		wp_send_json( array( 'ok' => (bool) $ok, 'message' => $message ), $ok ? 200 : 422 );
	}
	wp_safe_redirect( add_query_arg( 'quote', $ok ? 'sent' : 'error', $back ) . '#quote', 303 );
	exit;
}

function acse_handle_quote() {
	// phpcs:disable WordPress.Security.NonceVerification.Missing -- public form, see file header.
	$back = isset( $_POST['return'] ) ? esc_url_raw( wp_unslash( $_POST['return'] ) ) : '';
	if ( ! $back || ! wp_validate_redirect( $back ) ) {
		$back = acse_page_url( 'contact' );
	}
	$back = remove_query_arg( 'quote', strtok( $back, '#' ) );

	// Spam traps: honeypot filled, or submitted faster than a person could type. Pretend success so bots learn nothing.
	$ts = isset( $_POST['ts'] ) ? (int) $_POST['ts'] : 0;
	if ( ! empty( $_POST['website'] ) || ( $ts && ( time() - $ts ) < 3 ) ) {
		acse_quote_respond( true, __( 'Thank you!', 'acserviceexperts' ), $back );
	}

	$f = array(
		'name'     => isset( $_POST['name'] ) ? sanitize_text_field( wp_unslash( $_POST['name'] ) ) : '',
		'phone'    => isset( $_POST['phone'] ) ? sanitize_text_field( wp_unslash( $_POST['phone'] ) ) : '',
		'email'    => isset( $_POST['email'] ) ? sanitize_email( wp_unslash( $_POST['email'] ) ) : '',
		'zip'      => isset( $_POST['zip'] ) ? sanitize_text_field( wp_unslash( $_POST['zip'] ) ) : '',
		'service'  => isset( $_POST['service'] ) ? sanitize_text_field( wp_unslash( $_POST['service'] ) ) : '',
		'property' => isset( $_POST['property'] ) ? sanitize_text_field( wp_unslash( $_POST['property'] ) ) : '',
		'message'  => isset( $_POST['message'] ) ? sanitize_textarea_field( wp_unslash( $_POST['message'] ) ) : '',
		'consent'  => ! empty( $_POST['consent'] ),
	);
	// phpcs:enable

	$valid = '' !== $f['name']
		&& strlen( preg_replace( '/\D/', '', $f['phone'] ) ) >= 10
		&& ( '' === $f['email'] || is_email( $f['email'] ) )
		&& ( '' === $f['zip'] || preg_match( '/^\d{5}$/', $f['zip'] ) )
		&& '' !== $f['service']
		&& $f['consent'];
	if ( ! $valid ) {
		acse_quote_respond( false, __( 'Please check the highlighted fields and try again.', 'acserviceexperts' ), $back );
	}

	$to      = apply_filters( 'acse_quote_recipient', acse_business( 'email' ) );
	$subject = sprintf( 'Quote request: %s — %s', $f['service'], $f['name'] );
	$body    = "New quote request from the website\n\n"
		. "Name:     {$f['name']}\nPhone:    {$f['phone']}\nEmail:    {$f['email']}\nZIP:      {$f['zip']}\n"
		. "Service:  {$f['service']}\nProperty: {$f['property']}\n\nMessage:\n{$f['message']}\n\n"
		. 'Sent from: ' . $back . "\n";
	$headers = array( 'Content-Type: text/plain; charset=UTF-8' );
	if ( is_email( $f['email'] ) ) {
		$headers[] = 'Reply-To: ' . $f['name'] . ' <' . $f['email'] . '>';
	}

	$sent = wp_mail( $to, $subject, $body, $headers );
	acse_quote_respond(
		$sent,
		$sent ? __( 'Thank you! Your request has been sent. We will contact you shortly.', 'acserviceexperts' ) : acse_quote_error_message(),
		$back
	);
}
add_action( 'admin_post_acse_quote', 'acse_handle_quote' );
add_action( 'admin_post_nopriv_acse_quote', 'acse_handle_quote' );

/** Result pages of the form shouldn't be indexed. */
add_filter(
	'wp_robots',
	function ( $robots ) {
		if ( isset( $_GET['quote'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
			$robots['noindex'] = true;
		}
		return $robots;
	}
);
