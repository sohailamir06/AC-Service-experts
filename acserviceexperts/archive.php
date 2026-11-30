<?php
/**
 * Tag, category and date archives.
 *
 * @package ACSE
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>
<main id="main">
	<?php
	get_template_part(
		'template-parts/page-hero',
		null,
		array(
			'title' => esc_html( wp_strip_all_tags( get_the_archive_title() ) ),
			'intro' => get_the_archive_description(),
		)
	);
	?>
	<section class="section" aria-label="<?php esc_attr_e( 'Articles', 'acserviceexperts' ); ?>">
		<div class="container">
			<?php get_template_part( 'template-parts/post-grid' ); ?>
		</div>
	</section>
	<section class="section" aria-labelledby="free-quote-title">
		<div class="container">
			<?php get_template_part( 'template-parts/free-quote' ); ?>
		</div>
	</section>
</main>
<?php
get_footer();
