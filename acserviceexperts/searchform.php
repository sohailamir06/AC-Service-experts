<?php
/**
 * Search form.
 *
 * @package ACSE
 */

defined( 'ABSPATH' ) || exit;

$acse_id = wp_unique_id( 'search-' );
?>
<form role="search" method="get" class="search-form" action="<?php echo esc_url( home_url( '/' ) ); ?>">
	<label class="visually-hidden" for="<?php echo esc_attr( $acse_id ); ?>"><?php esc_html_e( 'Search for:', 'acserviceexperts' ); ?></label>
	<input type="search" id="<?php echo esc_attr( $acse_id ); ?>" class="search-form__input" placeholder="<?php esc_attr_e( 'Search articles…', 'acserviceexperts' ); ?>" value="<?php echo esc_attr( get_search_query() ); ?>" name="s">
	<button type="submit" class="btn btn--primary"><?php esc_html_e( 'Search', 'acserviceexperts' ); ?></button>
</form>
