<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class OUA_Schema {

	public static function init(): void {
		add_filter( 'mm_meta_document', array( __CLASS__, 'inject_nodes' ), 20, 2 );
	}

	public static function inject_nodes( array $data, $context ): array {
		if ( ! is_singular( OUA_Fields::cpt_slugs() ) ) {
			return $data;
		}
		$post = get_post();
		if ( ! $post || ! OUA_Fields::is_our_cpt( $post->post_type ) ) {
			return $data;
		}

		$url    = get_permalink( $post );
		$fields = get_post_meta( $post->ID, 'mm_schema_fields', true );
		$fields = is_array( $fields ) ? $fields : array();

		$node = array(
			'@type'            => 'LocalBusiness',
			'@id'              => $url . '#localbusiness',
			'url'              => $url,
			'name'             => get_the_title( $post ),
			'mainEntityOfPage' => array( '@id' => $url . '#webpage' ),
		);

		foreach ( $data['meta'] as $mt ) {
			if ( ( $mt['name'] ?? '' ) === 'description' ) {
				$node['description'] = $mt['content'];
				break;
			}
		}

		$thumb_id = get_post_thumbnail_id( $post );
		if ( $thumb_id ) {
			$logo_url  = wp_get_attachment_image_url( $thumb_id, 'full' );
			$logo_meta = wp_get_attachment_metadata( $thumb_id );
			if ( $logo_url ) {
				$node['image'] = array( '@id' => $url . '#primaryimage' );
				$node['logo']  = array(
					'@type'  => 'ImageObject',
					'url'    => $logo_url,
					'width'  => $logo_meta['width'] ?? null,
					'height' => $logo_meta['height'] ?? null,
				);
			}
		}

		if ( ! empty( $fields ) ) {
			$additions = MM_Schema_Types::build_node_additions( $fields, 'LocalBusiness' );
			if ( ! empty( $additions ) ) {
				$node = array_merge( $node, $additions );
			}
		}

		$location_type = $fields['business_location_type'] ?? 'brick_and_mortar';
		if ( 'service_area' === $location_type || 'none' === $location_type ) {
			unset( $node['geo'] );
		}
		if ( 'none' === $location_type ) {
			unset( $node['address'] );
		}

		$data['schema'][] = $node;

		foreach ( $data['schema'] as $i => $existing ) {
			$existing_id = $existing['@id'] ?? '';
			if ( $existing_id === $url . '#webpage' ) {
				$data['schema'][ $i ]['mainEntity'] = array( '@id' => $url . '#localbusiness' );
			}
		}

		return $data;
	}
}
