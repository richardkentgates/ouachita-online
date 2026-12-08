<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class OUA_Schema {

	public static function init(): void {
		if ( class_exists( 'MM_Schema_Types' ) ) {
			add_filter( 'mm_meta_document', array( __CLASS__, 'inject_nodes' ), 20, 2 );
			return;
		}
		add_action( 'wp_head', array( __CLASS__, 'emit_fallback_jsonld' ), 5 );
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

		$node = self::apply_location_gating( $node, $fields );

		$data['schema'][] = $node;

		foreach ( $data['schema'] as $i => $existing ) {
			$existing_id = $existing['@id'] ?? '';
			if ( $existing_id === $url . '#webpage' ) {
				$data['schema'][ $i ]['mainEntity'] = array( '@id' => $url . '#localbusiness' );
			}
		}

		return $data;
	}

	public static function emit_fallback_jsonld(): void {
		if ( ! is_singular( OUA_Fields::cpt_slugs() ) ) {
			return;
		}
		$post = get_post();
		if ( ! $post || ! OUA_Fields::is_our_cpt( $post->post_type ) ) {
			return;
		}

		$url    = get_permalink( $post );
		$fields = get_post_meta( $post->ID, 'mm_schema_fields', true );
		$fields = is_array( $fields ) ? $fields : array();

		$node = array(
			'@type'            => 'LocalBusiness',
			'@id'              => $url . '#localbusiness',
			'url'              => $url,
			'name'             => get_the_title( $post ),
			'mainEntityOfPage' => array( '@type' => 'WebPage', '@id' => $url ),
		);

		$description = get_post_field( 'post_excerpt', $post );
		if ( $description ) {
			$node['description'] = $description;
		}

		$thumb_id = get_post_thumbnail_id( $post );
		if ( $thumb_id ) {
			$logo_url  = wp_get_attachment_image_url( $thumb_id, 'full' );
			$logo_meta = wp_get_attachment_metadata( $thumb_id );
			if ( $logo_url ) {
				$node['logo'] = array(
					'@type'  => 'ImageObject',
					'url'    => $logo_url,
					'width'  => $logo_meta['width'] ?? null,
					'height' => $logo_meta['height'] ?? null,
				);
			}
		}

		$node = array_merge( $node, self::build_localbusiness_additions( $fields ) );
		$node = self::apply_location_gating( $node, $fields );

		echo "\n<script type=\"application/ld+json\">\n";
		echo wp_json_encode( array( '@context' => 'https://schema.org', '@graph' => array( $node ) ), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE );
		echo "\n</script>\n";
	}

	private static function apply_location_gating( array $node, array $fields ): array {
		$location_type = $fields['business_location_type'] ?? 'brick_and_mortar';
		if ( 'service_area' === $location_type || 'none' === $location_type ) {
			unset( $node['geo'] );
		}
		if ( 'none' === $location_type ) {
			unset( $node['address'] );
		}
		return $node;
	}

	private static function build_localbusiness_additions( array $fields ): array {
		$out = array();

		$str = static function ( string $key ) use ( $fields ): string {
			return trim( (string) ( $fields[ $key ] ?? '' ) );
		};

		$subtype = $str( 'business_type' );
		if ( $subtype ) {
			$out['@type'] = $subtype;
		}

		$street  = $str( 'business_street' );
		$city    = $str( 'business_city' );
		$state   = $str( 'business_state' );
		$zip     = $str( 'business_zip' );
		$country = $str( 'business_country' );
		if ( $street || $city || $state || $zip || $country ) {
			$addr = array( '@type' => 'PostalAddress' );
			if ( $street ) {
				$addr['streetAddress'] = $street;
			}
			if ( $city ) {
				$addr['addressLocality'] = $city;
			}
			if ( $state ) {
				$addr['addressRegion'] = $state;
			}
			if ( $zip ) {
				$addr['postalCode'] = $zip;
			}
			if ( $country ) {
				$addr['addressCountry'] = $country;
			}
			$out['address'] = $addr;
		}

		if ( $str( 'business_telephone' ) ) {
			$out['telephone'] = $str( 'business_telephone' );
		}
		$biz_email = sanitize_email( $str( 'business_email' ) );
		if ( $biz_email ) {
			$out['email'] = $biz_email;
		}
		$biz_url = esc_url_raw( $str( 'business_url' ) );
		if ( $biz_url ) {
			$out['url'] = $biz_url;
		}
		if ( $str( 'business_price_range' ) ) {
			$out['priceRange'] = $str( 'business_price_range' );
		}
		if ( $str( 'business_hours' ) ) {
			$out['openingHours'] = $str( 'business_hours' );
		}
		$lat = $str( 'business_lat' );
		$lng = $str( 'business_lng' );
		if ( $lat && $lng && is_numeric( $lat ) && is_numeric( $lng ) ) {
			$out['geo'] = array( '@type' => 'GeoCoordinates', 'latitude' => (float) $lat, 'longitude' => (float) $lng );
		}
		$areas_raw = $str( 'business_service_areas' );
		if ( $areas_raw ) {
			$areas = array_filter( array_map( 'trim', explode( ',', $areas_raw ) ) );
			if ( count( $areas ) === 1 ) {
				$out['areaServed'] = array( '@type' => 'City', 'name' => reset( $areas ) );
			} elseif ( $areas ) {
				$out['areaServed'] = array_map(
					static function ( $a ) {
						return array( '@type' => 'City', 'name' => $a );
					},
					array_values( $areas )
				);
			}
		}
		if ( $str( 'business_payment_accepted' ) ) {
			$out['paymentAccepted'] = $str( 'business_payment_accepted' );
		}

		$same_as = array();
		foreach ( array( 'facebook', 'instagram', 'linkedin', 'youtube', 'twitter', 'bluesky', 'pinterest' ) as $network ) {
			$social_url = esc_url_raw( $str( 'business_' . $network ) );
			if ( $social_url ) {
				$same_as[] = $social_url;
			}
		}
		if ( $same_as ) {
			$out['sameAs'] = $same_as;
		}

		$booking = esc_url_raw( $str( 'business_booking_link' ) );
		if ( $booking ) {
			$out['potentialAction'] = array(
				'@type'  => 'ReserveAction',
				'target' => array(
					'@type'           => 'EntryPoint',
					'urlTemplate'     => $booking,
					'actionPlatform'  => array(
						'http://schema.org/DesktopWebPlatform',
						'http://schema.org/MobileWebPlatform',
					),
				),
				'reservationFor' => array(
					'@type' => 'Service',
					'name'  => sanitize_text_field( $str( 'business_booking_link_label' ) ?: 'Book Now' ),
				),
			);
		}

		if ( $str( 'business_founding_date' ) ) {
			$out['foundingDate'] = $str( 'business_founding_date' );
		}
		if ( $str( 'business_number_of_employees' ) ) {
			$out['numberOfEmployees'] = $str( 'business_number_of_employees' );
		}

		return $out;
	}
}
