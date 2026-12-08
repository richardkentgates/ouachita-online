<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class OUA_Metabox {

	public static function init(): void {
		add_action( 'add_meta_boxes', array( __CLASS__, 'add_meta_boxes' ) );
		add_action( 'save_post', array( __CLASS__, 'save_meta' ), 10, 2 );
	}

	public static function add_meta_boxes(): void {
		foreach ( OUA_Fields::cpt_slugs() as $slug ) {
			add_meta_box(
				'oua_schema_fields',
				'Listing Details',
				array( __CLASS__, 'render_metabox' ),
				$slug,
				'normal',
				'high'
			);
		}
	}

	public static function render_metabox( WP_Post $post ): void {
		wp_nonce_field( 'oua_schema_meta', 'oua_schema_nonce' );

		$saved  = get_post_meta( $post->ID, 'mm_schema_fields', true );
		$saved  = is_array( $saved ) ? $saved : array();
		$fields = OUA_Fields::get_fields( $post->post_type );

		echo '<table class="form-table" role="presentation"><tbody>';

		foreach ( $fields as $field ) {
			$key   = $field['key'];
			$value = (string) ( $saved[ $key ] ?? '' );
			$id    = 'oua_field_' . $key;
			echo '<tr><th scope="row"><label for="' . esc_attr( $id ) . '">' . esc_html( $field['label'] ) . '</label></th><td>';

			if ( 'select' === $field['type'] ) {
				echo '<select name="mm_schema_fields[' . esc_attr( $key ) . ']" id="' . esc_attr( $id ) . '">';
				foreach ( $field['options'] as $opt_value => $opt_label ) {
					printf(
						'<option value="%s"%s>%s</option>',
						esc_attr( $opt_value ),
						selected( $value, $opt_value, false ),
						esc_html( $opt_label )
					);
				}
				echo '</select>';
			} else {
				printf(
					'<input type="%s" name="mm_schema_fields[%s]" id="%s" value="%s" class="regular-text" />',
					esc_attr( $field['type'] ),
					esc_attr( $key ),
					esc_attr( $id ),
					esc_attr( $value )
				);
			}

			if ( ! empty( $field['description'] ) ) {
				echo '<p class="description">' . esc_html( $field['description'] ) . '</p>';
			}
			echo '</td></tr>';
		}

		$bc_label = (string) get_post_meta( $post->ID, 'mm_breadcrumb_label', true );
		echo '<tr><th scope="row"><label for="oua_breadcrumb_label">Breadcrumb Label</label></th><td>';
		printf(
			'<input type="text" name="mm_breadcrumb_label" id="oua_breadcrumb_label" value="%s" class="regular-text" />',
			esc_attr( $bc_label )
		);
		echo '</td></tr>';

		echo '</tbody></table>';
	}

	public static function save_meta( int $post_id, WP_Post $post ): void {
		if ( ! OUA_Fields::is_our_cpt( $post->post_type ) ) {
			return;
		}
		if ( ! isset( $_POST['oua_schema_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['oua_schema_nonce'] ) ), 'oua_schema_meta' ) ) {
			return;
		}
		if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
			return;
		}
		if ( wp_is_post_revision( $post_id ) || wp_is_post_autosave( $post_id ) ) {
			return;
		}
		if ( ! current_user_can( 'edit_post', $post_id ) ) {
			return;
		}

		// phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
		$raw_fields = (array) wp_unslash( $_POST['mm_schema_fields'] ?? array() );
		$fields     = array();
		foreach ( $raw_fields as $key => $value ) {
			if ( is_array( $value ) ) {
				continue;
			}
			$fields[ sanitize_key( (string) $key ) ] = sanitize_text_field( $value );
		}
		update_post_meta( $post_id, 'mm_schema_fields', $fields );

		$bc_label = sanitize_text_field( wp_unslash( $_POST['mm_breadcrumb_label'] ?? '' ) );
		update_post_meta( $post_id, 'mm_breadcrumb_label', $bc_label );
	}
}
