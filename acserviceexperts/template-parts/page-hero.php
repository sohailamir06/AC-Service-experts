<?php
/**
 * Inner page hero: breadcrumb, the page's single <h1>, optional meta line.
 *
 * Args: title (string), meta (callable|null), intro (string|null).
 *
 * @package ACSE
 */

defined( 'ABSPATH' ) || exit;

$acse_title = isset( $args['title'] ) ? $args['title'] : get_the_title();
?>
<section class="page-hero">
	<div class="container">
		<?php acse_breadcrumbs(); ?>
		<h1 class="page-hero__title"><?php echo wp_kses_post( $acse_title ); ?></h1>
		<?php if ( ! empty( $args['intro'] ) ) : ?>
			<div class="page-hero__intro"><?php echo wp_kses_post( $args['intro'] ); ?></div>
		<?php endif; ?>
		<?php
		if ( ! empty( $args['meta'] ) && is_callable( $args['meta'] ) ) {
			call_user_func( $args['meta'] );
		}
		?>
	</div>
</section>
