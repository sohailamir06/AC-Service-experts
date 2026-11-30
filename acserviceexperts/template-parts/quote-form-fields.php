<?php
/**
 * Quote form fields (shared by the WordPress form and the static export).
 *
 * @package ACSE
 */

defined( 'ABSPATH' ) || exit;

$acse_b = acse_business();
?>
<div class="form__grid">
	<div class="form__field">
		<label for="qf-name"><?php esc_html_e( 'Full name', 'acserviceexperts' ); ?> <span class="form__req" aria-hidden="true">*</span></label>
		<input id="qf-name" name="name" type="text" autocomplete="name" required maxlength="100" aria-describedby="qf-name-err">
		<p class="form__error" id="qf-name-err" hidden><?php esc_html_e( 'Please enter your name.', 'acserviceexperts' ); ?></p>
	</div>
	<div class="form__field">
		<label for="qf-phone"><?php esc_html_e( 'Phone', 'acserviceexperts' ); ?> <span class="form__req" aria-hidden="true">*</span></label>
		<input id="qf-phone" name="phone" type="tel" autocomplete="tel" inputmode="tel" required pattern="[0-9()+.\- ]{10,20}" placeholder="(555) 555-5555" aria-describedby="qf-phone-err">
		<p class="form__error" id="qf-phone-err" hidden><?php esc_html_e( 'Please enter a valid phone number.', 'acserviceexperts' ); ?></p>
	</div>
	<div class="form__field">
		<label for="qf-email"><?php esc_html_e( 'Email', 'acserviceexperts' ); ?></label>
		<input id="qf-email" name="email" type="email" autocomplete="email" maxlength="150" aria-describedby="qf-email-err">
		<p class="form__error" id="qf-email-err" hidden><?php esc_html_e( 'Please enter a valid email address.', 'acserviceexperts' ); ?></p>
	</div>
	<div class="form__field">
		<label for="qf-zip"><?php esc_html_e( 'ZIP code', 'acserviceexperts' ); ?></label>
		<input id="qf-zip" name="zip" type="text" autocomplete="postal-code" inputmode="numeric" pattern="[0-9]{5}" maxlength="5" aria-describedby="qf-zip-err">
		<p class="form__error" id="qf-zip-err" hidden><?php esc_html_e( 'Please enter a 5-digit ZIP code.', 'acserviceexperts' ); ?></p>
	</div>
	<div class="form__field">
		<label for="qf-service"><?php esc_html_e( 'Service needed', 'acserviceexperts' ); ?> <span class="form__req" aria-hidden="true">*</span></label>
		<select id="qf-service" name="service" required aria-describedby="qf-service-err">
			<option value=""><?php esc_html_e( 'Select a service', 'acserviceexperts' ); ?></option>
			<?php foreach ( array_reverse( $acse_b['services'], true ) as $acse_service ) : ?>
				<option><?php echo esc_html( $acse_service[0] ); ?></option>
			<?php endforeach; ?>
			<option><?php esc_html_e( 'Other', 'acserviceexperts' ); ?></option>
		</select>
		<p class="form__error" id="qf-service-err" hidden><?php esc_html_e( 'Please choose a service.', 'acserviceexperts' ); ?></p>
	</div>
	<fieldset class="form__field form__choice">
		<legend><?php esc_html_e( 'Property type', 'acserviceexperts' ); ?></legend>
		<label><input type="radio" name="property" value="Residential" checked> <?php esc_html_e( 'Residential', 'acserviceexperts' ); ?></label>
		<label><input type="radio" name="property" value="Commercial"> <?php esc_html_e( 'Commercial', 'acserviceexperts' ); ?></label>
	</fieldset>
	<div class="form__field form__field--full">
		<label for="qf-message"><?php esc_html_e( 'How can we help?', 'acserviceexperts' ); ?></label>
		<textarea id="qf-message" name="message" rows="4" maxlength="2000"></textarea>
	</div>
	<div class="form__field form__field--full form__consent">
		<label><input type="checkbox" name="consent" value="yes" required aria-describedby="qf-consent-err"> <?php esc_html_e( 'I agree to be contacted about my request by phone, text or email. ACserviceexperts.com is a referral website; my request will be referred to a licensed AC and heating company in Florida.', 'acserviceexperts' ); ?></label>
		<p class="form__error" id="qf-consent-err" hidden><?php esc_html_e( 'Please confirm so we can contact you.', 'acserviceexperts' ); ?></p>
	</div>
	<!-- Spam traps: a hidden field people never fill, and the time the form was shown. -->
	<div class="form__hp" aria-hidden="true">
		<label for="qf-website">Website</label>
		<input id="qf-website" name="website" type="text" tabindex="-1" autocomplete="off">
	</div>
	<input type="hidden" name="ts" value="<?php echo esc_attr( time() ); ?>" data-form-ts>
</div>
<div class="form__actions">
	<button class="btn btn--call btn--lg" type="submit" data-submit><?php esc_html_e( 'Get My Free Quote', 'acserviceexperts' ); ?></button>
	<p class="form__note"><?php esc_html_e( 'Fields marked * are required.', 'acserviceexperts' ); ?></p>
</div>
