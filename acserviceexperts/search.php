<?php
/**
 * Search results.
 *
 * @package ACSE
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>
<main id="main">
	<?php
	/* translators: %s: search query. */
	get_template_part( 'template-parts/page-hero', null, array( 'title' => esc_html( sprintf( __( 'Search results for “%s”', 'acserviceexperts' ), get_search_query() ) ) ) );
	?>
	<section class="section" aria-label="<?php esc_attr_e( 'Results', 'acserviceexperts' ); ?>">
		<div class="container">
			<div class="search-bar"><?php get_search_form(); ?></div>
			<?php get_template_part( 'template-parts/post-grid' ); ?>
		</div>
	</section>
</main>
<?php
get_footer();
