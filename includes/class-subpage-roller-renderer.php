<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Subpage_Roller_Renderer {

	/**
	 * @param int    $parent_id    Page whose subpages roll (page mode).
	 * @param int    $interval     Seconds per slide.
	 * @param string $button_label Slide button label.
	 * @param string $cpt          Post type slug whose posts roll (CPT mode);
	 *                              when set, $parent_id is ignored.
	 */
	public static function render( int $parent_id, int $interval, string $button_label, string $cpt = '' ): string {
		if ( '' !== $cpt ) {
			if ( ! post_type_exists( $cpt ) ) {
				return '';
			}
			$children = get_posts(
				array(
					'post_type'      => $cpt,
					'post_status'    => 'publish',
					'orderby'        => 'menu_order title',
					'order'          => 'ASC',
					'posts_per_page' => -1,
				)
			);
		} else {
			$children = get_posts(
				array(
					'post_type'      => 'any',
					'post_parent'    => $parent_id,
					'post_status'    => 'publish',
					'orderby'        => 'menu_order title',
					'order'          => 'ASC',
					'posts_per_page' => -1,
				)
			);
		}

		if ( empty( $children ) ) {
			return '';
		}

		$slides = '';
		foreach ( $children as $child ) {
			$slides .= self::slide( $child, $button_label );
		}

		return sprintf(
			'<div class="sr-roller" data-interval="%d"><div class="sr-track">%s</div></div>',
			max( 2, $interval ) * 1000,
			$slides
		);
	}

	private static function slide( WP_Post $page, string $button_label ): string {
		$thumb_id = get_post_thumbnail_id( $page );
		$image    = '';
		if ( $thumb_id ) {
			$src = wp_get_attachment_image_src( $thumb_id, 'medium_large' );
			if ( $src ) {
				$image = sprintf(
					'<div class="sr-image"><img src="%s" alt="%s" loading="lazy"></div>',
					esc_url( $src[0] ),
					esc_attr( get_the_title( $page ) )
				);
			}
		}

		$excerpt = get_the_excerpt( $page );

		$button_html = sprintf(
			'<a class="sr-button" href="%s">%s</a>',
			esc_url( get_permalink( $page ) ),
			esc_html( $button_label )
		);

		$excerpt_html = '' !== $excerpt
			? sprintf( '<p class="sr-excerpt">%s</p>', esc_html( $excerpt ) )
			: '';

		return sprintf(
			'<div class="sr-slide">%s<div class="sr-body"><h3 class="sr-title">%s</h3>%s%s</div></div>',
			$image,
			esc_html( get_the_title( $page ) ),
			$excerpt_html,
			$button_html
		);
	}
}
