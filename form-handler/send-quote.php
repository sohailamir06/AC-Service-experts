<?php
/**
 * "Get a Free Quote" form handler for the static site.
 *
 * Requires PHP (any shared host). Sends the request by email with PHP mail().
 * For reliable delivery, use SMTP: set $config['smtp'] or swap mail() for PHPMailer.
 * No PHP on your host? Point the form's action at a form service (e.g. Formspree) instead — see README.
 */

// ---------------------------------------------------------------------------
// Settings
// ---------------------------------------------------------------------------
$config = array(
	'to'          => 'contact@acserviceexperts.com',          // Who receives quote requests.
	'from'        => 'no-reply@acserviceexperts.com',         // Must be an address on your own domain.
	'subject'     => 'Quote request',
	'return_page' => '/contact/',                             // Where non-JavaScript visitors are sent back to.
	'min_seconds' => 3,                                       // Faster than this = a bot.
);

// ---------------------------------------------------------------------------
header( 'X-Robots-Tag: noindex' );
$wants_json = isset( $_SERVER['HTTP_ACCEPT'] ) && false !== strpos( $_SERVER['HTTP_ACCEPT'], 'application/json' );

function respond( $ok, $message, $wants_json, $config ) {
	if ( $wants_json ) {
		header( 'Content-Type: application/json; charset=utf-8' );
		http_response_code( $ok ? 200 : 422 );
		echo json_encode( array( 'ok' => $ok, 'message' => $message ) );
	} else {
		header( 'Location: ' . $config['return_page'] . '?quote=' . ( $ok ? 'sent' : 'error' ) . '#quote', true, 303 );
	}
	exit;
}

if ( 'POST' !== ( isset( $_SERVER['REQUEST_METHOD'] ) ? $_SERVER['REQUEST_METHOD'] : '' ) ) {
	header( 'Allow: POST', true, 405 );
	exit;
}

/** Trimmed single-line value (strips line breaks to stop header injection). */
function field( $key, $max = 200 ) {
	$v = isset( $_POST[ $key ] ) ? (string) $_POST[ $key ] : '';
	$v = trim( preg_replace( '/[\r\n\t]+/', ' ', $v ) );
	return mb_substr( strip_tags( $v ), 0, $max );
}

// Spam traps: honeypot filled, or submitted too fast. Pretend success so bots learn nothing.
$ts = isset( $_POST['ts'] ) ? (int) $_POST['ts'] : 0;
if ( '' !== field( 'website' ) || ( $ts && ( time() - $ts ) < $config['min_seconds'] ) ) {
	respond( true, 'Thank you!', $wants_json, $config );
}

$data = array(
	'Name'     => field( 'name', 100 ),
	'Phone'    => field( 'phone', 30 ),
	'Email'    => field( 'email', 150 ),
	'ZIP'      => field( 'zip', 10 ),
	'Service'  => field( 'service', 60 ),
	'Property' => field( 'property', 20 ),
);
$message = isset( $_POST['message'] ) ? mb_substr( strip_tags( trim( (string) $_POST['message'] ) ), 0, 2000 ) : '';
$consent = ! empty( $_POST['consent'] );

// Validation (mirrors the browser checks).
$errors = array();
if ( '' === $data['Name'] ) { $errors[] = 'name'; }
if ( strlen( preg_replace( '/\D/', '', $data['Phone'] ) ) < 10 ) { $errors[] = 'phone'; }
if ( '' !== $data['Email'] && ! filter_var( $data['Email'], FILTER_VALIDATE_EMAIL ) ) { $errors[] = 'email'; }
if ( '' !== $data['ZIP'] && ! preg_match( '/^\d{5}$/', $data['ZIP'] ) ) { $errors[] = 'zip'; }
if ( '' === $data['Service'] ) { $errors[] = 'service'; }
if ( ! $consent ) { $errors[] = 'consent'; }
if ( $errors ) {
	respond( false, 'Please check the highlighted fields and try again.', $wants_json, $config );
}

$body = "New quote request from acserviceexperts.com\n\n";
foreach ( $data as $label => $value ) {
	$body .= str_pad( $label . ':', 10 ) . $value . "\n";
}
$body .= "\nMessage:\n" . $message . "\n\nSubmitted: " . gmdate( 'Y-m-d H:i' ) . " UTC\n";

$headers  = 'From: AC Service Experts Website <' . $config['from'] . ">\r\n";
if ( '' !== $data['Email'] ) {
	$headers .= 'Reply-To: ' . $data['Email'] . "\r\n";
}
$headers .= "Content-Type: text/plain; charset=UTF-8\r\n";
$subject  = $config['subject'] . ': ' . $data['Service'] . ' — ' . $data['Name'];

$sent = mail( $config['to'], '=?UTF-8?B?' . base64_encode( $subject ) . '?=', $body, $headers, '-f' . $config['from'] );

respond( $sent, $sent ? 'Thank you! Your request has been sent.' : 'Sorry, your request could not be sent. Please call us at (786) 284-5955.', $wants_json, $config );
