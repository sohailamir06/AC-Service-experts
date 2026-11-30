<?php
/**
 * 404 page.
 *
 * @package ACSE
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>
<main id="main">
	<?php get_template_part( 'template-parts/page-hero', null, array( 'title' => esc_html__( 'Page not found', 'acserviceexperts' ) ) ); ?>
	<section class="section">
		<div class="container container--narrow empty-state">
			<p class="lead"><?php esc_html_e( 'The page you are looking for may have moved. Browse our services or call us 24/7.', 'acserviceexperts' ); ?></p>
			<div class="empty-state__actions">
				<?php acse_call_button( acse_business( 'phone_display' ) ); ?>
				<a class="btn btn--outline" href="<?php echo esc_url( home_url( '/#services' ) ); ?>"><?php esc_html_e( 'Our Services', 'acserviceexperts' ); ?></a>
			</div>
		</div>
	</section>
</main>
<?php
get_footer();
