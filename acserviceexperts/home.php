<?php
/**
 * Blog index (the page set as "Posts page"). Paginated, so every post is reachable.
 *
 * @package ACSE
 */

defined( 'ABSPATH' ) || exit;

get_header();
$acse_blog  = (int) get_option( 'page_for_posts' );
$acse_paged = max( 1, (int) get_query_var( 'paged' ) );
$acse_title = $acse_blog ? get_the_title( $acse_blog ) : __( 'Blog', 'acserviceexperts' );
if ( $acse_paged > 1 ) {
	/* translators: 1: blog title, 2: page number. */
	$acse_title = sprintf( __( '%1$s — Page %2$d', 'acserviceexperts' ), $acse_title, $acse_paged );
}
?>
<main id="main">
	<?php get_template_part( 'template-parts/page-hero', null, array( 'title' => esc_html( $acse_title ) ) ); ?>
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
