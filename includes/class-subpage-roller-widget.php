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
				'description' => __( 'Rolls the subpages of a selected page: image, excerpt, and button per slide.', 'ouachita-online' ),
			)
		);
	}

	public function widget( $args, $instance ) {
		$parent   = isset( $instance['parent'] ) ? absint( $instance['parent'] ) : 0;
		$interval = isset( $instance['interval'] ) ? absint( $instance['interval'] ) : 5;
		$button   = isset( $instance['button'] ) && '' !== $instance['button'] ? $instance['button'] : __( 'Read More', 'ouachita-online' );

		if ( ! $parent ) {
			return;
		}

		$output = Subpage_Roller_Renderer::render( $parent, $interval, $button );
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
		$parent   = isset( $instance['parent'] ) ? absint( $instance['parent'] ) : 0;
		$interval = isset( $instance['interval'] ) ? absint( $instance['interval'] ) : 5;
		$button   = isset( $instance['button'] ) ? $instance['button'] : __( 'Read More', 'ouachita-online' );
		?>
		<p>
			<label for="<?php echo esc_attr( $this->get_field_id( 'title' ) ); ?>"><?php esc_html_e( 'Title:', 'ouachita-online' ); ?></label>
			<input class="widefat" id="<?php echo esc_attr( $this->get_field_id( 'title' ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( 'title' ) ); ?>" type="text" value="<?php echo esc_attr( $title ); ?>">
		</p>
		<p>
			<label for="<?php echo esc_attr( $this->get_field_id( 'parent' ) ); ?>"><?php esc_html_e( 'Parent page (its subpages roll):', 'ouachita-online' ); ?></label>
			<?php
			wp_dropdown_pages( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- core function escapes and echoes its own output.
				array(
					'name'              => $this->get_field_name( 'parent' ),
					'id'                => $this->get_field_id( 'parent' ),
					'selected'          => $parent,
					'show_option_none'  => __( '— select a page —', 'ouachita-online' ),
					'option_none_value' => 0,
				)
			);
			?>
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
		$instance['parent']   = absint( $new_instance['parent'] );
		$instance['interval'] = min( 60, max( 2, absint( $new_instance['interval'] ) ) );
		$instance['button']   = sanitize_text_field( $new_instance['button'] );

		return $instance;
	}
}
