<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Subpage_Roller_Widget extends WP_Widget {

	public function __construct() {
		parent::__construct(
			'subpage_roller',
			__( 'Subpage Roller', 'ouachita-online' ),
			array(
				'classname'   => 'subpage-roller-widget',
				'description' => __( 'Rolls the subpages of a selected page, or the posts of a selected post type: image, excerpt, and button per slide.', 'ouachita-online' ),
			)
		);
	}

	public function widget( $args, $instance ) {
		$parent_raw = $instance['parent'] ?? 0;
		$interval   = isset( $instance['interval'] ) ? absint( $instance['interval'] ) : 5;
		$button     = isset( $instance['button'] ) && '' !== $instance['button'] ? $instance['button'] : __( 'Read More', 'ouachita-online' );

		// Selection is either a page ID (legacy and page mode) or "cpt:{slug}".
		if ( is_string( $parent_raw ) && 0 === strpos( $parent_raw, 'cpt:' ) ) {
			$output = Subpage_Roller_Renderer::render( 0, $interval, $button, substr( $parent_raw, 4 ) );
		} else {
			$parent = absint( $parent_raw );
			if ( ! $parent ) {
				return;
			}
			$output = Subpage_Roller_Renderer::render( $parent, $interval, $button );
		}
		if ( '' === $output ) {
			return;
		}

		echo $args['before_widget']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- theme widget chrome.
		if ( ! empty( $instance['title'] ) ) {
			echo $args['before_title'] . esc_html( $instance['title'] ) . $args['after_title']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- theme widget chrome around escaped title.
		}
		echo $output; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- assembled from esc_html()/esc_url()/esc_attr() parts in Subpage_Roller_Renderer.
		echo $args['after_widget']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- theme widget chrome.
	}

	public function form( $instance ) {
		$title    = isset( $instance['title'] ) ? $instance['title'] : '';
		$parent   = $instance['parent'] ?? 0;
		$interval = isset( $instance['interval'] ) ? absint( $instance['interval'] ) : 5;
		$button   = isset( $instance['button'] ) ? $instance['button'] : __( 'Read More', 'ouachita-online' );
		$selected = is_numeric( $parent ) ? (string) (int) $parent : (string) $parent;
		?>
		<p>
			<label for="<?php echo esc_attr( $this->get_field_id( 'title' ) ); ?>"><?php esc_html_e( 'Title:', 'ouachita-online' ); ?></label>
			<input class="widefat" id="<?php echo esc_attr( $this->get_field_id( 'title' ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( 'title' ) ); ?>" type="text" value="<?php echo esc_attr( $title ); ?>">
		</p>
		<p>
			<label for="<?php echo esc_attr( $this->get_field_id( 'parent' ) ); ?>"><?php esc_html_e( 'Rolls:', 'ouachita-online' ); ?></label>
			<select class="widefat" id="<?php echo esc_attr( $this->get_field_id( 'parent' ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( 'parent' ) ); ?>">
				<option value="0" <?php selected( $selected, '0' ); ?>><?php esc_html_e( '— select a page or post type —', 'ouachita-online' ); ?></option>
				<optgroup label="<?php esc_attr_e( 'Pages', 'ouachita-online' ); ?>">
					<?php foreach ( get_pages( array( 'sort_column' => 'menu_order post_title' ) ) as $roll_page ) : ?>
					<option value="<?php echo (int) $roll_page->ID; ?>" <?php selected( $selected, (string) $roll_page->ID ); ?>><?php echo esc_html( $roll_page->post_title ); ?></option>
					<?php endforeach; ?>
				</optgroup>
				<optgroup label="<?php esc_attr_e( 'Post Types', 'ouachita-online' ); ?>">
					<?php foreach ( self::roller_post_types() as $pt ) : ?>
					<option value="cpt:<?php echo esc_attr( $pt->name ); ?>" <?php selected( $selected, 'cpt:' . $pt->name ); ?>><?php echo esc_html( $pt->label ); ?></option>
					<?php endforeach; ?>
				</optgroup>
			</select>
		</p>
		<p>
			<label for="<?php echo esc_attr( $this->get_field_id( 'interval' ) ); ?>"><?php esc_html_e( 'Seconds per slide:', 'ouachita-online' ); ?></label>
			<input class="tiny-text" id="<?php echo esc_attr( $this->get_field_id( 'interval' ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( 'interval' ) ); ?>" type="number" min="2" max="60" value="<?php echo esc_attr( $interval ); ?>">
		</p>
		<p>
			<label for="<?php echo esc_attr( $this->get_field_id( 'button' ) ); ?>"><?php esc_html_e( 'Button label:', 'ouachita-online' ); ?></label>
			<input class="widefat" id="<?php echo esc_attr( $this->get_field_id( 'button' ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( 'button' ) ); ?>" type="text" value="<?php echo esc_attr( $button ); ?>">
		</p>
		<?php
	}

	public function update( $new_instance, $old_instance ) {
		$instance          = array();
		$instance['title']    = sanitize_text_field( $new_instance['title'] );

		// "cpt:{slug}" survives when the post type exists; anything else is a page ID.
		$parent_raw = sanitize_text_field( $new_instance['parent'] );
		if ( preg_match( '/^cpt:([a-z0-9_\-]+)$/', $parent_raw, $m ) && post_type_exists( $m[1] ) ) {
			$instance['parent'] = 'cpt:' . $m[1];
		} else {
			$instance['parent'] = absint( $parent_raw );
		}

		$instance['interval'] = min( 60, max( 2, absint( $new_instance['interval'] ) ) );
		$instance['button']   = sanitize_text_field( $new_instance['button'] );

		return $instance;
	}

	/** Public, non-builtin post types offered in the roller dropdown. */
	private static function roller_post_types(): array {
		$types = get_post_types( array( 'public' => true, '_builtin' => false ), 'objects' );
		unset( $types['attachment'] );
		uasort(
			$types,
			static function ( $a, $b ) {
				return strcasecmp( $a->label, $b->label );
			}
		);
		return $types;
	}
}
