<?php
/**
 * "SEO" box on posts and pages: custom title and meta description. Hidden when an SEO plugin is active.
 *
 * @package ACSE
 */

defined( 'ABSPATH' ) || exit;

add_action(
	'init',
	function () {
		foreach ( array( 'post', 'page' ) as $type ) {
			foreach ( array( '_acse_meta_description' => 'sanitize_textarea_field', '_acse_seo_title' => 'sanitize_text_field' ) as $key => $sanitize ) {
				register_post_meta(
					$type,
					$key,
					array(
						'type'              => 'string',
						'single'            => true,
						'show_in_rest'      => true,
						'sanitize_callback' => $sanitize,
						'auth_callback'     => fn() => current_user_can( 'edit_posts' ),
					)
				);
			}
		}
	}
);

add_action(
	'add_meta_boxes',
	function () {
		if ( acse_seo_plugin_active() ) {
			return;
		}
		add_meta_box( 'acse-seo', __( 'SEO', 'acserviceexperts' ), 'acse_render_seo_box', array( 'post', 'page' ), 'side' );
	}
);

function acse_render_seo_box( $post ) {
	wp_nonce_field( 'acse_seo_save', 'acse_seo_nonce' );
	printf(
		'<p><label for="acse-seo-title"><strong>%1$s</strong></label><input type="text" id="acse-seo-title" name="acse_seo_title" value="%2$s" style="width:100%%" maxlength="70"></p><p class="description">%3$s</p>',
		esc_html__( 'SEO title', 'acserviceexperts' ),
		esc_attr( get_post_meta( $post->ID, '_acse_seo_title', true ) ),
		esc_html__( 'Up to 60 characters. Leave empty to use "Title | AC Service Experts".', 'acserviceexperts' )
	);
	printf(
		'<p><label for="acse-seo-desc"><strong>%1$s</strong></label><textarea id="acse-seo-desc" name="acse_meta_description" rows="4" style="width:100%%" maxlength="170">%2$s</textarea></p><p class="description">%3$s</p>',
		esc_html__( 'Meta description', 'acserviceexperts' ),
		esc_textarea( get_post_meta( $post->ID, '_acse_meta_description', true ) ),
		esc_html__( '140–160 characters shown in Google results. Leave empty to use the excerpt or first paragraph.', 'acserviceexperts' )
	);
}

add_action(
	'save_post',
	function ( $post_id ) {
		if ( ! isset( $_POST['acse_seo_nonce'] ) || ! wp_verify_nonce( sanitize_key( $_POST['acse_seo_nonce'] ), 'acse_seo_save' ) ) {
			return;
		}
		if ( ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || ! current_user_can( 'edit_post', $post_id ) ) {
			return;
		}
		$fields = array(
			'_acse_meta_description' => isset( $_POST['acse_meta_description'] ) ? sanitize_textarea_field( wp_unslash( $_POST['acse_meta_description'] ) ) : '',
			'_acse_seo_title'        => isset( $_POST['acse_seo_title'] ) ? sanitize_text_field( wp_unslash( $_POST['acse_seo_title'] ) ) : '',
		);
		foreach ( $fields as $key => $value ) {
			if ( $value ) {
				update_post_meta( $post_id, $key, $value );
			} else {
				delete_post_meta( $post_id, $key );
			}
		}
	}
);
