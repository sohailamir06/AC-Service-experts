<?php
/**
 * Site footer: about, services, recent posts, contacts; mobile call bar.
 *
 * @package ACSE
 */

defined( 'ABSPATH' ) || exit;
$acse = acse_business();
?>

<footer class="site-footer">
	<div class="container site-footer__main">
		<div class="site-footer__about">
			<?php acse_logo( 'footer' ); ?>
			<p><?php echo esc_html( $acse['about_short'] ); ?></p>
			<ul class="social">
				<?php foreach ( $acse['social'] as $acse_network => $acse_url ) : ?>
					<li><a href="<?php echo esc_url( $acse_url ); ?>" target="_blank" rel="noopener" aria-label="<?php echo esc_attr( ucfirst( $acse_network ) ); ?>"><?php echo acse_icon( $acse_network ); // phpcs:ignore ?></a></li>
				<?php endforeach; ?>
			</ul>
		</div>

		<div>
			<p class="site-footer__title"><?php esc_html_e( 'Services', 'acserviceexperts' ); ?></p>
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'footer',
					'container'      => false,
					'menu_class'     => 'footer-links',
					'depth'          => 1,
					'fallback_cb'    => 'acse_footer_menu_fallback',
				)
			);
			?>
		</div>

		<div>
			<p class="site-footer__title"><?php esc_html_e( 'Recent Posts', 'acserviceexperts' ); ?></p>
			<ul class="footer-links">
				<?php
				$acse_recent = get_posts(
					array(
						'numberposts'         => 4,
						'post_status'         => 'publish',
						'ignore_sticky_posts' => true,
						'no_found_rows'       => true,
					)
				);
				foreach ( $acse_recent as $acse_post ) :
					?>
					<li><a href="<?php echo esc_url( get_permalink( $acse_post ) ); ?>"><?php echo esc_html( get_the_title( $acse_post ) ); ?></a></li>
				<?php endforeach; ?>
			</ul>
		</div>

		<div>
			<p class="site-footer__title"><?php esc_html_e( 'Contact Us', 'acserviceexperts' ); ?></p>
			<ul class="footer-contact">
				<li><?php echo acse_icon( 'pin' ); // phpcs:ignore ?><address><?php echo esc_html( acse_address_line() ); ?></address></li>
				<li><?php echo acse_icon( 'phone' ); // phpcs:ignore ?><a href="<?php echo esc_attr( acse_tel_href() ); ?>"><?php echo esc_html( $acse['phone_display'] ); ?></a></li>
				<li><?php echo acse_icon( 'mail' ); // phpcs:ignore ?><a href="mailto:<?php echo antispambot( $acse['email'] ); // phpcs:ignore ?>"><?php echo antispambot( $acse['email'] ); // phpcs:ignore ?></a></li>
			</ul>
		</div>
	</div>

	<div class="site-footer__bottom">
		<div class="container site-footer__bottom-inner">
			<span>&copy; <?php echo esc_html( $acse['name'] ); ?>. <?php esc_html_e( 'All Rights Reserved.', 'acserviceexperts' ); ?></span>
			<?php the_privacy_policy_link(); ?>
		</div>
	</div>
</footer>

<div class="call-bar">
	<?php acse_call_button(); ?>
	<a class="btn btn--primary" href="<?php echo esc_url( acse_quote_url() ); ?>"><?php esc_html_e( 'Get Quote', 'acserviceexperts' ); ?></a>
</div>

<?php wp_footer(); ?>
</body>
</html>
