<?php
/**
 * Fallback template (WordPress requires index.php). Behaves like the blog index.
 *
 * @package ACSE
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>
<main id="main">
	<?php get_template_part( 'template-parts/page-hero', null, array( 'title' => esc_html( wp_get_document_title() ) ) ); ?>
	<section class="section">
		<div class="container">
			<?php get_template_part( 'template-parts/post-grid' ); ?>
		</div>
	</section>
</main>
<?php
get_footer();
