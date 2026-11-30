<?php
/**
 * Contact details + referral disclaimer + map.
 *
 * @package ACSE
 */

defined( 'ABSPATH' ) || exit;

$acse_b = acse_business();
?>
<div class="contact" data-reveal>
	<div class="contact__info">
		<div class="contact-item">
			<span class="contact-item__icon"><?php echo acse_icon( 'pin' ); // phpcs:ignore ?></span>
			<div><span class="contact-item__label"><?php esc_html_e( 'Address', 'acserviceexperts' ); ?></span><address class="contact-item__value"><?php echo esc_html( acse_address_line() ); ?></address></div>
		</div>
		<div class="contact-item">
			<span class="contact-item__icon"><?php echo acse_icon( 'phone' ); // phpcs:ignore ?></span>
			<div><span class="contact-item__label"><?php esc_html_e( 'Phone (24/7)', 'acserviceexperts' ); ?></span><a class="contact-item__value" href="<?php echo esc_attr( acse_tel_href() ); ?>"><?php echo esc_html( $acse_b['phone_display'] ); ?></a></div>
		</div>
		<div class="contact-item">
			<span class="contact-item__icon"><?php echo acse_icon( 'mail' ); // phpcs:ignore ?></span>
			<div><span class="contact-item__label"><?php esc_html_e( 'Email', 'acserviceexperts' ); ?></span><a class="contact-item__value" href="mailto:<?php echo antispambot( $acse_b['email'] ); // phpcs:ignore ?>"><?php echo antispambot( $acse_b['email'] ); // phpcs:ignore ?></a></div>
		</div>
		<p class="notice"><?php echo esc_html( $acse_b['disclaimer'] ); ?></p>
	</div>
	<div class="contact__map">
		<iframe title="<?php esc_attr_e( 'Map: AC Repair Miami Gardens', 'acserviceexperts' ); ?>" src="<?php echo esc_url( $acse_b['map_embed'] ); ?>" loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe>
	</div>
</div>
