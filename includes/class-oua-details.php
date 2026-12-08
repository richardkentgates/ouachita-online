<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class OUA_Details {

	public static function init(): void {
		add_action( 'template_redirect', array( __CLASS__, 'maybe_serve_download' ) );
	}

	public static function render_details_table( int $post_id ): void {
		$post = get_post( $post_id );
		if ( ! $post || ! OUA_Fields::is_our_cpt( $post->post_type ) ) {
			return;
		}
		$saved = get_post_meta( $post_id, 'mm_schema_fields', true );
		if ( ! is_array( $saved ) || empty( $saved ) ) {
			return;
		}

		$hidden = OUA_Fields::hidden_on_display();
		$fields = OUA_Fields::get_fields( $post->post_type );
		$label_map = array();
		foreach ( $fields as $fdef ) {
			$label_map[ $fdef['key'] ?? '' ] = $fdef['label'] ?? ( $fdef['key'] ?? '' );
		}

		$rows = '';
		$seen = array();
		foreach ( $fields as $field ) {
			$key   = $field['key'] ?? '';
			$value = trim( (string) ( $saved[ $key ] ?? '' ) );
			$seen[ $key ] = true;
			if ( '' === $value ) {
				continue;
			}
			if ( in_array( $key, $hidden, true ) ) {
				continue;
			}
			if ( ( $field['type'] ?? '' ) === 'url' && filter_var( $value, FILTER_VALIDATE_URL ) ) {
				$display = '<a href="' . esc_url( $value ) . '" target="_blank" rel="noopener">' . esc_html( $value ) . '</a>';
			} else {
				$display = esc_html( $value );
			}
			$rows .= '<div class="oua-detail-row"><dt>' . esc_html( $field['label'] ) . '</dt><dd>' . $display . '</dd></div>';
		}

		foreach ( $saved as $key => $value ) {
			if ( isset( $seen[ $key ] ) || in_array( $key, $hidden, true ) ) {
				continue;
			}
			$value = trim( (string) $value );
			if ( '' === $value ) {
				continue;
			}
			$label = $label_map[ $key ] ?? ucwords( str_replace( '_', ' ', (string) $key ) );
			$rows .= '<div class="oua-detail-row"><dt>' . esc_html( $label ) . '</dt><dd>' . esc_html( $value ) . '</dd></div>';
		}

		if ( '' === $rows ) {
			return;
		}

		$show_phone = $saved['business_show_phone'] ?? '1';
		$show_email = $saved['business_show_email'] ?? '1';
		if ( '0' === $show_phone ) {
			$rows = preg_replace( '/<div class="oua-detail-row"><dt>Telephone<\/dt>.*?<\/div>/s', '', $rows );
		}
		if ( '0' === $show_email ) {
			$rows = preg_replace( '/<div class="oua-detail-row"><dt>Email<\/dt>.*?<\/div>/s', '', $rows );
		}

		$links = array();
		if ( '1' === ( $saved['business_show_vcard'] ?? '1' ) ) {
			$links[] = '<a class="oua-detail-download" href="' . esc_url( add_query_arg( 'oua_vcard', $post_id, get_permalink( $post_id ) ) ) . '">Download vCard (.vcf)</a>';
		}
		if ( '1' === ( $saved['business_show_json'] ?? '1' ) ) {
			$links[] = '<a class="oua-detail-download" href="' . esc_url( add_query_arg( 'oua_json', $post_id, get_permalink( $post_id ) ) ) . '">Download JSON</a>';
		}
		if ( '1' === ( $saved['business_show_csv'] ?? '1' ) ) {
			$links[] = '<a class="oua-detail-download" href="' . esc_url( add_query_arg( 'oua_csv', $post_id, get_permalink( $post_id ) ) ) . '">Download CSV</a>';
		}

		$loc_type = $saved['business_location_type'] ?? 'brick_and_mortar';
		$has_addr = ! empty( $saved['business_street'] ) || ! empty( $saved['business_city'] );
		$has_geo  = ! empty( $saved['business_lat'] ) && ! empty( $saved['business_lng'] );
		if ( 'none' !== $loc_type && ( $has_addr || $has_geo ) ) {
			$map_query = $has_geo
				? $saved['business_lat'] . ',' . $saved['business_lng']
				: trim( implode( ' ', array_filter( array( $saved['business_street'] ?? '', $saved['business_city'] ?? '', $saved['business_state'] ?? '', $saved['business_zip'] ?? '' ) ) ) );
			$links[] = '<a class="oua-detail-download" href="' . esc_url( 'https://www.google.com/maps/search/?api=1&query=' . rawurlencode( $map_query ) ) . '" target="_blank" rel="noopener">Google Maps</a>';
			$links[] = '<a class="oua-detail-download" href="' . esc_url( 'https://www.bing.com/maps?q=' . rawurlencode( $map_query ) ) . '" target="_blank" rel="noopener">Bing Maps</a>';
			$links[] = '<a class="oua-detail-download" href="' . esc_url( 'https://maps.apple.com/?q=' . rawurlencode( $map_query ) ) . '" target="_blank" rel="noopener">Apple Maps</a>';
		}

		wp_enqueue_style( 'oua-directory' );

		echo '<section class="oua-schema-details">';
		echo '<h2>Details</h2>';
		echo '<dl class="oua-details-list">' . $rows . '</dl>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		if ( $links ) {
			echo '<div class="oua-detail-links">' . implode( ' ', $links ) . '</div>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		}
		echo '</section>';
	}

	public static function maybe_serve_download(): void {
		foreach ( array( 'oua_vcard' => 'vcard', 'oua_json' => 'json', 'oua_csv' => 'csv' ) as $param => $kind ) {
			if ( ! isset( $_GET[ $param ] ) ) { // phpcs:ignore WordPress.Security.NonceVerification
				continue;
			}
			$post_id = (int) $_GET[ $param ]; // phpcs:ignore WordPress.Security.NonceVerification
			$post    = get_post( $post_id );
			if ( ! $post || ! OUA_Fields::is_our_cpt( $post->post_type ) ) {
				return;
			}
			$saved = get_post_meta( $post_id, 'mm_schema_fields', true );
			if ( ! is_array( $saved ) ) {
				$saved = array();
			}
			$toggle_key = 'business_show_' . $kind;
			if ( isset( $saved[ $toggle_key ] ) && '0' === $saved[ $toggle_key ] ) {
				return;
			}
			$name = get_the_title( $post_id );
			if ( 'vcard' === $kind ) {
				self::serve_vcard( $post_id, $name, $saved );
			} elseif ( 'json' === $kind ) {
				self::serve_json( $post_id, $name, $saved );
			} else {
				self::serve_csv( $post_id, $name, $saved );
			}
			exit;
		}
	}

	private static function serve_vcard( int $post_id, string $name, array $saved ): void {
		$phone   = $saved['business_telephone'] ?? '';
		$email   = $saved['business_email'] ?? '';
		$street  = $saved['business_street'] ?? '';
		$city    = $saved['business_city'] ?? '';
		$state   = $saved['business_state'] ?? '';
		$zip     = $saved['business_zip'] ?? '';
		$country = $saved['business_country'] ?? 'US';
		$vcf     = "BEGIN:VCARD\r\nVERSION:3.0\r\n";
		$vcf    .= 'FN:' . $name . "\r\n";
		$vcf    .= 'N:;' . $name . ";;;\r\n";
		if ( $phone ) {
			$vcf .= 'TEL;TYPE=WORK,VOICE:' . $phone . "\r\n";
		}
		if ( $email ) {
			$vcf .= 'EMAIL;TYPE=WORK:' . $email . "\r\n";
		}
		if ( $street || $city ) {
			$vcf .= 'ADR;TYPE=WORK:;;' . $street . ';' . $city . ';' . $state . ';' . $zip . ';' . $country . "\r\n";
		}
		$url = get_permalink( $post_id );
		if ( $url ) {
			$vcf .= 'URL:' . $url . "\r\n";
		}
		$vcf .= "END:VCARD\r\n";
		header( 'Content-Type: text/vcard; charset=utf-8' );
		header( 'Content-Disposition: attachment; filename="' . sanitize_file_name( $name ) . '.vcf"' );
		echo $vcf; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	}

	private static function serve_json( int $post_id, string $name, array $saved ): void {
		$out = array(
			'name'             => $name,
			'type'             => $saved['business_type'] ?: 'LocalBusiness',
			'phone'            => $saved['business_telephone'] ?? '',
			'email'            => $saved['business_email'] ?? '',
			'address'          => array_filter( array(
				'street'  => $saved['business_street'] ?? '',
				'city'    => $saved['business_city'] ?? '',
				'state'   => $saved['business_state'] ?? '',
				'zip'     => $saved['business_zip'] ?? '',
				'country' => $saved['business_country'] ?? '',
			) ),
			'url'              => $saved['business_url'] ?? get_permalink( $post_id ),
			'priceRange'       => $saved['business_price_range'] ?? '',
			'openingHours'     => $saved['business_hours'] ?? '',
			'areaServed'       => $saved['business_service_areas'] ?? '',
			'paymentAccepted'  => $saved['business_payment_accepted'] ?? '',
		);
		if ( ! empty( $saved['business_lat'] ) && ! empty( $saved['business_lng'] ) ) {
			$out['geo'] = array(
				'latitude'  => (float) $saved['business_lat'],
				'longitude' => (float) $saved['business_lng'],
			);
		}
		header( 'Content-Type: application/json; charset=utf-8' );
		header( 'Content-Disposition: attachment; filename="' . sanitize_file_name( $name ) . '.json"' );
		echo wp_json_encode( $out, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES );
	}

	private static function serve_csv( int $post_id, string $name, array $saved ): void {
		$rows = array(
			array( 'Field', 'Value' ),
			array( 'Name', $name ),
			array( 'Type', $saved['business_type'] ?: 'LocalBusiness' ),
			array( 'Phone', $saved['business_telephone'] ?? '' ),
			array( 'Email', $saved['business_email'] ?? '' ),
			array( 'Street', $saved['business_street'] ?? '' ),
			array( 'City', $saved['business_city'] ?? '' ),
			array( 'State', $saved['business_state'] ?? '' ),
			array( 'ZIP', $saved['business_zip'] ?? '' ),
			array( 'Country', $saved['business_country'] ?? '' ),
			array( 'Latitude', $saved['business_lat'] ?? '' ),
			array( 'Longitude', $saved['business_lng'] ?? '' ),
			array( 'Website', $saved['business_url'] ?? '' ),
			array( 'Price Range', $saved['business_price_range'] ?? '' ),
			array( 'Hours', $saved['business_hours'] ?? '' ),
			array( 'Service Areas', $saved['business_service_areas'] ?? '' ),
			array( 'Payment Accepted', $saved['business_payment_accepted'] ?? '' ),
			array( 'Booking Link', $saved['business_booking_link'] ?? '' ),
		);
		header( 'Content-Type: text/csv; charset=utf-8' );
		header( 'Content-Disposition: attachment; filename="' . sanitize_file_name( $name ) . '.csv"' );
		$out = fopen( 'php://output', 'w' );
		foreach ( $rows as $row ) {
			fputcsv( $out, $row );
		}
		fclose( $out );
	}
}
