<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class OUA_Fields {

	public const GROUPS = [
		'General'                 => [ 'oua_general',      'General',                 'general',                  'groups' ],
		'Professional Services'   => [ 'oua_professional', 'Professional Services',   'professional-services',    'businessperson' ],
		'Medical & Wellness'      => [ 'oua_medical',      'Medical & Wellness',      'medical-wellness',         'heart' ],
		'Home & Construction'     => [ 'oua_construction', 'Home & Construction',     'home-construction',        'hammer' ],
		'Food & Dining'           => [ 'oua_food',         'Food & Dining',           'food-dining',              'food' ],
		'Retail'                  => [ 'oua_retail',       'Retail',                  'retail',                   'store' ],
		'Automotive'              => [ 'oua_automotive',   'Automotive',              'automotive',               'car' ],
		'Beauty & Personal Care'  => [ 'oua_beauty',       'Beauty & Personal Care',  'beauty-personal-care',     'admin-appearance' ],
		'Education & Fitness'     => [ 'oua_fitness',      'Education & Fitness',     'education-fitness',        'fitness' ],
		'Lodging & Travel'        => [ 'oua_lodging',      'Lodging & Travel',        'lodging-travel',           'building' ],
		'Tourism & Recreation'    => [ 'oua_tourism',      'Tourism & Recreation',    'tourism-recreation',       'location-alt' ],
	];

	public static function metamanager_available(): bool {
		return class_exists( 'MM_Schema_Types' ) && class_exists( 'MM_Mod_Local' );
	}

	public static function group_for_cpt( string $cpt ): ?string {
		foreach ( self::GROUPS as $group => $config ) {
			if ( $config[0] === $cpt ) {
				return $group;
			}
		}
		return null;
	}

	public static function cpt_slugs(): array {
		return array_map(
			static function ( $config ) {
				return $config[0];
			},
			self::GROUPS
		);
	}

	public static function subtype_options( string $group ): array {
		$options = [ '' => '— LocalBusiness (general) —' ];
		if ( ! self::metamanager_available() ) {
			return $options;
		}
		$types = MM_Mod_Local::get_business_types();
		$members = $types[ $group ] ?? null;
		if ( null === $members ) {
			return $options;
		}
		foreach ( $members as $subtype_slug => $subtype_label ) {
			$options[ $subtype_slug ] = $subtype_label;
		}
		return $options;
	}

	public static function get_fields( string $cpt ): array {
		$group = self::group_for_cpt( $cpt );
		if ( null === $group ) {
			return [];
		}

		return [
			[
				'key'         => 'business_type',
				'label'       => 'Business Type',
				'type'        => 'select',
				'description' => 'The most specific Schema.org LocalBusiness subtype.',
				'options'     => self::subtype_options( $group ),
			],
			[
				'key'         => 'business_email',
				'label'       => 'Email',
				'type'        => 'email',
			],
			[
				'key'         => 'business_telephone',
				'label'       => 'Telephone',
				'type'        => 'tel',
			],
			[
				'key'         => 'business_street',
				'label'       => 'Street Address',
				'type'        => 'text',
			],
			[
				'key'         => 'business_city',
				'label'       => 'City',
				'type'        => 'text',
			],
			[
				'key'         => 'business_state',
				'label'       => 'State',
				'type'        => 'text',
			],
			[
				'key'         => 'business_zip',
				'label'       => 'ZIP Code',
				'type'        => 'text',
			],
			[
				'key'         => 'business_country',
				'label'       => 'Country',
				'type'        => 'text',
			],
			[
				'key'         => 'business_lat',
				'label'       => 'Latitude',
				'type'        => 'text',
			],
			[
				'key'         => 'business_lng',
				'label'       => 'Longitude',
				'type'        => 'text',
			],
			[
				'key'         => 'business_location_type',
				'label'       => 'Location Type',
				'type'        => 'select',
				'description' => 'Controls address/geo visibility in schema and detail output.',
				'options'     => [
					'brick_and_mortar' => 'Brick & Mortar',
					'service_area'     => 'Service Area (no exact coordinates)',
					'none'             => 'None (online only)',
				],
			],
			[
				'key'         => 'business_url',
				'label'       => 'Website',
				'type'        => 'url',
			],
			[
				'key'         => 'business_price_range',
				'label'       => 'Price Range',
				'type'        => 'select',
				'options'     => [
					''     => '— Not specified —',
					'$'    => '$ — Inexpensive',
					'$$'   => '$$ — Moderate',
					'$$$'  => '$$$ — Upscale',
					'$$$$' => '$$$$ — Premium',
				],
			],
			[
				'key'         => 'business_payment_accepted',
				'label'       => 'Payment Accepted',
				'type'        => 'text',
				'description' => 'Comma-separated.',
			],
			[
				'key'         => 'business_hours',
				'label'       => 'Opening Hours',
				'type'        => 'text',
				'description' => 'Schema.org openingHours syntax.',
			],
			[
				'key'         => 'business_service_areas',
				'label'       => 'Service Areas',
				'type'        => 'text',
				'description' => 'Comma-separated.',
			],
			[
				'key'         => 'business_booking_link',
				'label'       => 'Booking Link',
				'type'        => 'url',
			],
			[
				'key'         => 'business_booking_link_label',
				'label'       => 'Booking Link Label',
				'type'        => 'text',
			],
			[
				'key'         => 'business_founding_date',
				'label'       => 'Founding Date',
				'type'        => 'text',
			],
			[
				'key'         => 'business_number_of_employees',
				'label'       => 'Number of Employees',
				'type'        => 'text',
			],
			[
				'key'         => 'business_show_phone',
				'label'       => 'Show Phone',
				'type'        => 'select',
				'description' => 'Display phone in the detail output.',
				'options'     => [ '1' => 'Yes', '0' => 'No' ],
			],
			[
				'key'         => 'business_show_email',
				'label'       => 'Show Email',
				'type'        => 'select',
				'description' => 'Display email in the detail output.',
				'options'     => [ '1' => 'Yes', '0' => 'No' ],
			],
			[
				'key'         => 'business_show_vcard',
				'label'       => 'Show vCard Download',
				'type'        => 'select',
				'description' => 'Offer .vcf download in the detail output.',
				'options'     => [ '1' => 'Yes', '0' => 'No' ],
			],
			[
				'key'         => 'business_show_json',
				'label'       => 'Show JSON Download',
				'type'        => 'select',
				'description' => 'Offer JSON download in the detail output.',
				'options'     => [ '1' => 'Yes', '0' => 'No' ],
			],
			[
				'key'         => 'business_show_csv',
				'label'       => 'Show CSV Download',
				'type'        => 'select',
				'description' => 'Offer CSV download in the detail output.',
				'options'     => [ '1' => 'Yes', '0' => 'No' ],
			],
			[
				'key'   => 'business_facebook',
				'label' => 'Facebook',
				'type'  => 'url',
			],
			[
				'key'   => 'business_instagram',
				'label' => 'Instagram',
				'type'  => 'url',
			],
			[
				'key'   => 'business_linkedin',
				'label' => 'LinkedIn',
				'type'  => 'url',
			],
			[
				'key'   => 'business_youtube',
				'label' => 'YouTube',
				'type'  => 'url',
			],
			[
				'key'   => 'business_twitter',
				'label' => 'Twitter / X',
				'type'  => 'url',
			],
			[
				'key'   => 'business_bluesky',
				'label' => 'Bluesky',
				'type'  => 'url',
			],
			[
				'key'   => 'business_pinterest',
				'label' => 'Pinterest',
				'type'  => 'url',
			],
		];
	}

	public static function hidden_on_display(): array {
		return [
			'business_type',
			'business_hours',
			'business_location_type',
			'business_show_phone',
			'business_show_email',
			'business_show_vcard',
			'business_show_json',
			'business_show_csv',
		];
	}

	public static function is_our_cpt( string $post_type ): bool {
		return in_array( $post_type, self::cpt_slugs(), true );
	}
}
