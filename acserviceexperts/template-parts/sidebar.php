<?php
/**
 * Sidebar for inner pages and posts: call card, services list, recent posts (on posts), promo images.
 *
 * @package ACSE
 */

defined( 'ABSPATH' ) || exit;

$acse_b       = acse_business();
$acse_current = is_page() ? get_post_field( 'post_name', get_queried_object_id() ) : '';
?>
<aside class="sidebar" aria-label="<?php esc_attr_e( 'Sidebar', 'acserviceexperts' ); ?>">
	<div class="sidebar-card sidebar-card--dark">
		<p class="sidebar-card__title"><?php esc_html_e( 'Call 24/7', 'acserviceexperts' ); ?></p>
		<p><?php esc_html_e( 'Get a free service call with any repair during normal business hours. Not valid with any other offer.', 'acserviceexperts' ); ?></p>
		<?php acse_call_button( $acse_b['phone_display'], 'btn btn--call btn--block' ); ?>
		<a class="btn btn--ghost-light btn--block sidebar-card__quote" href="<?php echo esc_url( acse_quote_url() ); ?>"><?php esc_html_e( 'Get a Free Quote', 'acserviceexperts' ); ?></a>
	</div>

	<nav class="sidebar-card" aria-label="<?php esc_attr_e( 'Services', 'acserviceexperts' ); ?>">
		<p class="sidebar-card__title"><?php esc_html_e( 'Services', 'acserviceexperts' ); ?></p>
		<ul class="footer-links">
			<?php foreach ( array_reverse( $acse_b['services'], true ) as $acse_slug => $acse_service ) : ?>
				<li><a href="<?php echo esc_url( acse_page_url( $acse_slug ) ); ?>"<?php echo $acse_slug === $acse_current ? ' aria-current="page"' : ''; ?>><?php echo esc_html( $acse_service[0] ); ?></a></li>
			<?php endforeach; ?>
		</ul>
	</nav>

	<?php
	if ( is_singular( 'post' ) ) :
		$acse_recent = get_posts(
			array(
				'numberposts'         => 6,
				'post_status'         => 'publish',
				'post__not_in'        => array( get_queried_object_id() ),
				'ignore_sticky_posts' => true,
				'no_found_rows'       => true,
			)
		);
		if ( $acse_recent ) :
			?>
			<nav class="sidebar-card" aria-label="<?php esc_attr_e( 'Recent posts', 'acserviceexperts' ); ?>">
				<p class="sidebar-card__title"><?php esc_html_e( 'Recent Posts', 'acserviceexperts' ); ?></p>
				<ul class="recent-posts">
					<?php foreach ( $acse_recent as $acse_post ) : ?>
						<li>
							<?php if ( has_post_thumbnail( $acse_post ) ) : ?>
								<a class="recent-posts__thumb" href="<?php echo esc_url( get_permalink( $acse_post ) ); ?>" tabindex="-1" aria-hidden="true"><?php echo get_the_post_thumbnail( $acse_post, 'thumbnail', array( 'alt' => '', 'loading' => 'lazy', 'sizes' => '72px' ) ); // phpcs:ignore ?></a>
							<?php endif; ?>
							<div><a href="<?php echo esc_url( get_permalink( $acse_post ) ); ?>"><?php echo esc_html( get_the_title( $acse_post ) ); ?></a><time datetime="<?php echo esc_attr( get_the_date( 'Y-m-d', $acse_post ) ); ?>"><?php echo esc_html( get_the_date( '', $acse_post ) ); ?></time></div>
						</li>
					<?php endforeach; ?>
				</ul>
			</nav>
			<?php
		endif;
	endif;
	?>

	<div class="sidebar-promos">
		<?php foreach ( $acse_b['promos'] as $acse_file => $acse_alt ) : ?>
			<a class="offer-card" href="<?php echo esc_attr( acse_tel_href() ); ?>"><img src="<?php echo esc_url( acse_asset( 'images/promos/' . $acse_file ) ); ?>" alt="<?php echo esc_attr( $acse_alt ); ?>" width="340" height="200" loading="lazy" decoding="async"></a>
		<?php endforeach; ?>
	</div>
</aside>
