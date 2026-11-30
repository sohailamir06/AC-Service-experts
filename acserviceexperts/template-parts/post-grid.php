<?php
/**
 * Grid of post cards for the main query + pagination + promo row. Shared by home.php, archive.php, search.php.
 *
 * @package ACSE
 */

defined( 'ABSPATH' ) || exit;

if ( have_posts() ) :
	?>
	<ul class="grid grid--3">
		<?php
		while ( have_posts() ) :
			the_post();
			?>
			<li data-reveal><?php get_template_part( 'template-parts/post-card', null, array( 'heading_level' => 2 ) ); ?></li>
		<?php endwhile; ?>
	</ul>
	<?php
	the_posts_pagination(
		array(
			'mid_size'           => 1,
			'prev_text'          => esc_html__( 'Previous', 'acserviceexperts' ),
			'next_text'          => esc_html__( 'Next', 'acserviceexperts' ),
			'screen_reader_text' => esc_html__( 'Posts navigation', 'acserviceexperts' ),
			'class'              => 'pagination',
		)
	);
else :
	?>
	<div class="empty-state">
		<p><?php esc_html_e( 'Nothing found. Try a different search.', 'acserviceexperts' ); ?></p>
		<?php get_search_form(); ?>
	</div>
	<?php
endif;

acse_promo_row();
