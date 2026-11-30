<?php
/**
 * Blog post card (home page, blog index, archives, search, related posts).
 *
 * Args: heading_level (int, default 2).
 *
 * @package ACSE
 */

defined( 'ABSPATH' ) || exit;

$acse_level = isset( $args['heading_level'] ) ? (int) $args['heading_level'] : 2;
?>
<article class="post-card">
	<a class="post-card__media" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
		<?php
		if ( has_post_thumbnail() ) {
			the_post_thumbnail(
				'acse-card',
				array(
					'sizes'   => '(max-width: 640px) 100vw, (max-width: 1024px) 50vw, 380px',
					'loading' => 'lazy',
				)
			);
		}
		?>
	</a>
	<div class="post-card__body">
		<?php acse_posted_on( 'post-card__date' ); ?>
		<?php printf( '<h%1$d class="post-card__title"><a href="%2$s">%3$s</a></h%1$d>', $acse_level, esc_url( get_permalink() ), esc_html( get_the_title() ) ); ?>
		<p class="post-card__excerpt"><?php echo esc_html( acse_excerpt() ); ?></p>
		<span class="post-card__more" aria-hidden="true"><?php esc_html_e( 'Read More', 'acserviceexperts' ); ?> <?php echo acse_icon( 'arrow' ); // phpcs:ignore ?></span>
	</div>
</article>
