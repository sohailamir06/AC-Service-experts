<?php
/**
 * Default page template (About, service pages and any other page).
 * Layout: page hero (H1 + breadcrumb) → content with sidebar → Free Quote block.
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

		<div class="section">
			<div class="container article">
				<article id="post-<?php the_ID(); ?>" <?php post_class( 'article__content' ); ?>>
					<?php if ( has_post_thumbnail() ) : ?>
						<figure class="article__media">
							<?php the_post_thumbnail( 'acse-wide', array( 'sizes' => '(max-width: 1024px) 100vw, 780px', 'loading' => 'eager', 'fetchpriority' => 'high' ) ); ?>
						</figure>
					<?php endif; ?>

					<div class="prose">
						<?php
						the_content();
						wp_link_pages( array( 'before' => '<nav class="page-links">', 'after' => '</nav>' ) );
						?>
					</div>

					<section class="article__quote" aria-labelledby="free-quote-title">
						<?php get_template_part( 'template-parts/free-quote', null, array( 'align_left' => true ) ); ?>
					</section>
				</article>

				<?php get_template_part( 'template-parts/sidebar' ); ?>
			</div>
		</div>
	</main>
	<?php
endwhile;

get_footer();
