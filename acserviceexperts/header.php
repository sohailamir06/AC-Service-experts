<?php
/**
 * Site header: top bar, sticky header with logo, navigation and call actions.
 *
 * @package ACSE
 */

defined( 'ABSPATH' ) || exit;
$acse = acse_business();
?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<meta name="theme-color" content="#0c2135">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<a class="skip-link" href="#main"><?php esc_html_e( 'Skip to content', 'acserviceexperts' ); ?></a>

<div class="topbar">
	<div class="container topbar__inner">
		<ul class="topbar__list">
			<li class="topbar__item"><?php echo acse_icon( 'pin' ); // phpcs:ignore ?> <?php echo esc_html( acse_address_line() ); ?></li>
			<li class="topbar__item"><?php echo acse_icon( 'mail' ); // phpcs:ignore ?> <a href="mailto:<?php echo antispambot( $acse['email'] ); // phpcs:ignore ?>"><?php echo antispambot( $acse['email'] ); // phpcs:ignore ?></a></li>
		</ul>
		<span class="topbar__item"><?php echo acse_icon( 'clock' ); // phpcs:ignore ?> <?php esc_html_e( '24/7 Emergency AC Service', 'acserviceexperts' ); ?></span>
	</div>
</div>

<header class="site-header" data-header>
	<div class="container site-header__inner">
		<?php acse_logo( 'header' ); ?>

		<nav class="nav" id="primary-nav" data-nav aria-label="<?php esc_attr_e( 'Primary', 'acserviceexperts' ); ?>">
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'primary',
					'container'      => false,
					'menu_class'     => 'nav__list',
					'items_wrap'     => '<ul class="%2$s">%3$s</ul>',
					'depth'          => 2,
					'walker'         => new ACSE_Nav_Walker(),
					'fallback_cb'    => 'acse_primary_menu_fallback',
				)
			);
			?>
			<div class="nav__mobile-cta">
				<?php acse_call_button( null, 'btn btn--call btn--lg btn--block' ); ?>
				<a class="btn btn--outline btn--lg btn--block" href="<?php echo esc_url( acse_quote_url() ); ?>"><?php esc_html_e( 'Get Quote', 'acserviceexperts' ); ?></a>
			</div>
		</nav>

		<div class="site-header__actions">
			<div class="header-phone">
				<span class="header-phone__label"><?php esc_html_e( 'Call 24/7', 'acserviceexperts' ); ?></span>
				<a class="header-phone__number" href="<?php echo esc_attr( acse_tel_href() ); ?>"><?php echo esc_html( $acse['phone_display'] ); ?></a>
			</div>
			<?php acse_call_button(); ?>
			<a class="btn btn--outline" href="<?php echo esc_url( acse_quote_url() ); ?>"><?php esc_html_e( 'Get Quote', 'acserviceexperts' ); ?></a>
			<button class="nav-toggle" type="button" data-nav-toggle aria-controls="primary-nav" aria-expanded="false" aria-label="<?php esc_attr_e( 'Open menu', 'acserviceexperts' ); ?>">
				<?php echo acse_icon( 'menu' ); // phpcs:ignore ?>
			</button>
		</div>
	</div>
</header>
