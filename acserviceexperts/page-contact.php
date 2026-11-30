<?php
/**
 * Contact page (used automatically for the page with the slug "contact"):
 * quote form, contact details with map, offers, brands.
 *
 * @package ACSE
 */

defined( 'ABSPATH' ) || exit;

get_header();

while ( have_posts() ) :
	the_post();
	?>
	<main id="main">
		<?php get_template_part( 'template-parts/page-hero' ); ?>

		<section class="section" aria-labelledby="contact-details-title">
			<div class="container">
				<h2 class="visually-hidden" id="contact-details-title"><?php esc_html_e( 'Contact Details', 'acserviceexperts' ); ?></h2>
				<?php if ( trim( get_the_content() ) ) : ?>
					<div class="prose contact__intro"><?php the_content(); ?></div>
				<?php endif; ?>
				<div class="contact-page">
					<?php get_template_part( 'template-parts/quote-form' ); ?>
					<?php get_template_part( 'template-parts/contact-block' ); ?>
				</div>
				<?php acse_promo_row(); ?>
			</div>
		</section>

		<section class="section section--alt" aria-labelledby="free-quote-title">
			<div class="container">
				<?php get_template_part( 'template-parts/free-quote' ); ?>
			</div>
		</section>
	</main>
	<?php
endwhile;

get_footer();
