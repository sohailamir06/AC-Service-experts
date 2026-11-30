<?php
/**
 * "Free Quote" block: brands serviced + call band. Shown on the home page and inner pages.
 *
 * Args: heading_level (int, default 2), with_head (bool, default true), align_left (bool).
 *
 * @package ACSE
 */

defined( 'ABSPATH' ) || exit;

$acse_level = isset( $args['heading_level'] ) ? (int) $args['heading_level'] : 2;
$acse_b     = acse_business();
?>
<div class="free-quote">
	<?php if ( ! isset( $args['with_head'] ) || $args['with_head'] ) : ?>
		<div class="section-head<?php echo ! empty( $args['align_left'] ) ? ' section-head--left' : ''; ?>" data-reveal>
			<p class="eyebrow"><?php esc_html_e( 'Free Quote', 'acserviceexperts' ); ?></p>
			<?php printf( '<h%1$d id="free-quote-title">%2$s</h%1$d>', $acse_level, esc_html__( 'Brands We Service', 'acserviceexperts' ) ); ?>
		</div>
	<?php endif; ?>

	<ul class="brand-grid" data-reveal aria-label="<?php esc_attr_e( 'Brands we service', 'acserviceexperts' ); ?>">
		<?php foreach ( $acse_b['brands'] as $acse_file => $acse_brand ) : ?>
			<li class="brand-grid__item"><img src="<?php echo esc_url( acse_asset( 'images/brands/' . $acse_file ) ); ?>" alt="<?php echo esc_attr( $acse_brand ); ?>" width="140" height="48" loading="lazy" decoding="async"></li>
		<?php endforeach; ?>
	</ul>

	<div class="quote-cta" data-reveal>
		<p>
			<?php esc_html_e( 'For more details and other related information about our services, call us at', 'acserviceexperts' ); ?>
			<a href="<?php echo esc_attr( acse_tel_href() ); ?>"><?php echo esc_html( $acse_b['phone_display'] ); ?></a>.
		</p>
		<?php acse_call_button( __( 'Call Us', 'acserviceexperts' ), 'btn btn--call btn--lg' ); ?>
	</div>
</div>
