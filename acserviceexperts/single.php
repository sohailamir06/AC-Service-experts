<?php
/**
 * Single blog post.
 * The post title is the page's only <h1> (the previous theme printed none).
 *
 * @package ACSE
 */

defined( 'ABSPATH' ) || exit;

get_header();

while ( have_posts() ) :
	the_post();
	?>
	<main id="main">
		<?php
		get_template_part(
			'template-parts/page-hero',
			null,
			array(
				'meta' => function () {
					acse_posted_on( 'page-hero__meta' );
				},
			)
		);
		?>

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

					<?php
					$acse_tags = get_the_tags();
					if ( $acse_tags ) :
						?>
						<ul class="tag-list" aria-label="<?php esc_attr_e( 'Tags', 'acserviceexperts' ); ?>">
							<?php foreach ( $acse_tags as $acse_tag ) : ?>
								<li><a href="<?php echo esc_url( get_tag_link( $acse_tag ) ); ?>" rel="tag"><?php echo esc_html( $acse_tag->name ); ?></a></li>
							<?php endforeach; ?>
						</ul>
					<?php endif; ?>

					<?php
					the_post_navigation(
						array(
							'prev_text' => '<span class="post-nav__label">' . esc_html__( 'Previous article', 'acserviceexperts' ) . '</span><span class="post-nav__title">%title</span>',
							'next_text' => '<span class="post-nav__label">' . esc_html__( 'Next article', 'acserviceexperts' ) . '</span><span class="post-nav__title">%title</span>',
						)
					);

					// The previous theme showed no comments; enable with add_filter( 'acse_show_comments', '__return_true' ).
					if ( apply_filters( 'acse_show_comments', false ) && ( comments_open() || get_comments_number() ) ) {
						comments_template();
					}
					?>
				</article>

				<?php get_template_part( 'template-parts/sidebar' ); ?>
			</div>
		</div>

		<?php
		// Related posts: up to 3 sharing a tag, topped up with the latest posts.
		$acse_ids = array();
		if ( $acse_tags ) {
			$acse_ids = get_posts(
				array(
					'fields'              => 'ids',
					'posts_per_page'      => 3,
					'post__not_in'        => array( get_the_ID() ),
					'tag__in'             => wp_list_pluck( $acse_tags, 'term_id' ),
					'ignore_sticky_posts' => true,
					'no_found_rows'       => true,
				)
			);
		}
		if ( count( $acse_ids ) < 3 ) {
			$acse_ids = array_merge(
				$acse_ids,
				get_posts(
					array(
						'fields'              => 'ids',
						'posts_per_page'      => 3 - count( $acse_ids ),
						'post__not_in'        => array_merge( array( get_the_ID() ), $acse_ids ),
						'ignore_sticky_posts' => true,
						'no_found_rows'       => true,
					)
				)
			);
		}
		$acse_related = new WP_Query(
			array(
				'post__in'            => $acse_ids ? $acse_ids : array( 0 ),
				'orderby'             => 'post__in',
				'posts_per_page'      => 3,
				'ignore_sticky_posts' => true,
				'no_found_rows'       => true,
			)
		);
		if ( $acse_related->have_posts() ) :
			?>
			<section class="section section--tint" aria-labelledby="related-title">
				<div class="container">
					<div class="section-head">
						<h2 id="related-title"><?php esc_html_e( 'Related Posts', 'acserviceexperts' ); ?></h2>
					</div>
					<ul class="grid grid--3">
						<?php
						while ( $acse_related->have_posts() ) :
							$acse_related->the_post();
							?>
							<li><?php get_template_part( 'template-parts/post-card', null, array( 'heading_level' => 3 ) ); ?></li>
						<?php endwhile; ?>
					</ul>
				</div>
			</section>
			<?php
			wp_reset_postdata();
		endif;
		?>

		<section class="section" aria-labelledby="free-quote-title">
			<div class="container">
				<?php get_template_part( 'template-parts/free-quote' ); ?>
			</div>
		</section>
	</main>
	<?php
endwhile;

get_footer();
