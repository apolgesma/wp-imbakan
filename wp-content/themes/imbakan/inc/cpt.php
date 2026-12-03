<?php
/**
 * Units post type: one post per unit size and type, with price and availability.
 *
 * Registered in the theme because this is a single-client theme. If the client may change theme,
 * move this file into a must-use plugin so the content keeps its editor.
 *
 * @package Imbakan
 */

defined( 'ABSPATH' ) || exit;

/**
 * Meta fields: key => array( label, type ).
 *
 * @return array
 */
function imbakan_unit_fields() {
	return array(
		'_imbakan_width' => array( __( 'Width in feet (door side)', 'imbakan' ), 'number' ),
		'_imbakan_depth' => array( __( 'Depth in feet', 'imbakan' ), 'number' ),
		'_imbakan_type'  => array( __( 'Type', 'imbakan' ), 'type' ),
		'_imbakan_price' => array( __( 'Price per month ($)', 'imbakan' ), 'number' ),
		'_imbakan_left'  => array( __( 'Units available', 'imbakan' ), 'number' ),
		'_imbakan_fits'  => array( __( 'What fits (one sentence)', 'imbakan' ), 'text' ),
	);
}

/**
 * Register the post type and its meta.
 */
function imbakan_register_post_types() {
	register_post_type(
		'imbakan_unit',
		array(
			'labels'       => array(
				'name'          => __( 'Units', 'imbakan' ),
				'singular_name' => __( 'Unit', 'imbakan' ),
				'add_new_item'  => __( 'Add unit size', 'imbakan' ),
				'edit_item'     => __( 'Edit unit size', 'imbakan' ),
				'all_items'     => __( 'All units', 'imbakan' ),
				'menu_name'     => __( 'Units', 'imbakan' ),
			),
			'public'       => true,
			'has_archive'  => 'units',
			'rewrite'      => array(
				'slug'       => 'units',
				'with_front' => false,
			),
			'menu_icon'    => 'dashicons-archive',
			'show_in_rest' => true,
			'supports'     => array( 'title', 'editor', 'excerpt', 'thumbnail', 'page-attributes' ),
		)
	);

	foreach ( imbakan_unit_fields() as $key => $field ) {
		register_post_meta(
			'imbakan_unit',
			$key,
			array(
				'type'              => 'text' === $field[1] || 'type' === $field[1] ? 'string' : 'number',
				'single'            => true,
				'show_in_rest'      => true,
				'sanitize_callback' => 'type' === $field[1] ? 'imbakan_sanitize_unit_type' : ( 'text' === $field[1] ? 'sanitize_text_field' : 'imbakan_sanitize_meta_number' ),
				'auth_callback'     => static function () {
					return current_user_can( 'edit_posts' );
				},
			)
		);
	}
}
add_action( 'init', 'imbakan_register_post_types' );

/**
 * Sanitize a unit type.
 *
 * @param string $value Value.
 * @return string
 */
function imbakan_sanitize_unit_type( $value ) {
	return array_key_exists( $value, imbakan_unit_types() ) ? $value : 'driveup';
}

/**
 * Sanitize a non-negative number.
 *
 * @param mixed $value Value.
 * @return float
 */
function imbakan_sanitize_meta_number( $value ) {
	return is_numeric( $value ) ? max( 0, (float) $value ) : 0;
}

/**
 * Details meta box.
 */
function imbakan_add_meta_box() {
	add_meta_box( 'imbakan_unit_details', __( 'Unit details', 'imbakan' ), 'imbakan_render_meta_box', 'imbakan_unit', 'normal', 'high' );
}
add_action( 'add_meta_boxes', 'imbakan_add_meta_box' );

/**
 * Render the meta box.
 *
 * @param WP_Post $post Post.
 */
function imbakan_render_meta_box( $post ) {
	wp_nonce_field( 'imbakan_unit_save', 'imbakan_unit_nonce' );
	echo '<table class="form-table" role="presentation"><tbody>';
	foreach ( imbakan_unit_fields() as $key => $field ) {
		$value = get_post_meta( $post->ID, $key, true );
		echo '<tr><th scope="row"><label for="' . esc_attr( $key ) . '">' . esc_html( $field[0] ) . '</label></th><td>';
		if ( 'type' === $field[1] ) {
			echo '<select id="' . esc_attr( $key ) . '" name="' . esc_attr( $key ) . '">';
			foreach ( imbakan_unit_types() as $type => $label ) {
				echo '<option value="' . esc_attr( $type ) . '"' . selected( $value, $type, false ) . '>' . esc_html( $label ) . '</option>';
			}
			echo '</select>';
		} else {
			printf(
				'<input class="regular-text" id="%1$s" name="%1$s" type="%2$s" value="%3$s"%4$s>',
				esc_attr( $key ),
				'text' === $field[1] ? 'text' : 'number',
				esc_attr( $value ),
				'text' === $field[1] ? '' : ' min="0" step="0.5"'
			);
		}
		echo '</td></tr>';
	}
	echo '</tbody></table>';
}

/**
 * Save the meta box.
 *
 * @param int $post_id Post ID.
 */
function imbakan_save_meta_box( $post_id ) {
	if ( ! isset( $_POST['imbakan_unit_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['imbakan_unit_nonce'] ) ), 'imbakan_unit_save' ) ) {
		return;
	}
	if ( ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}
	foreach ( array_keys( imbakan_unit_fields() ) as $key ) {
		if ( isset( $_POST[ $key ] ) ) {
			// Sanitized by the registered meta's sanitize_callback.
			update_post_meta( $post_id, $key, wp_unslash( $_POST[ $key ] ) ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
		}
	}
}
add_action( 'save_post_imbakan_unit', 'imbakan_save_meta_box' );
