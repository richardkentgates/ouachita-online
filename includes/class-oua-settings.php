<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class OUA_Settings {

	public static function metamanager_available(): bool {
		return class_exists( 'MM_Schema_Types' ) && class_exists( 'MM_Mod_Local' );
	}

	public static function button_label(): string {
		if ( self::metamanager_available() && class_exists( 'MM_Listing_Card_CSS' ) ) {
			return html_entity_decode( MM_Listing_Card_CSS::get_button_text(), ENT_QUOTES );
		}
		$settings = self::option_array( 'mm_meta_settings' );
		$listing  = is_array( $settings['listing'] ?? null ) ? $settings['listing'] : array();
		return trim( (string) ( $listing['btn_text'] ?? 'Learn more' ) );
	}

	public static function button_settings(): array {
		if ( self::metamanager_available() && class_exists( 'MM_Mod_Business_Contact' ) ) {
			return MM_Mod_Business_Contact::get_style_settings();
		}

		$merged  = self::style_defaults();
		$saved   = self::option_array( 'mm_meta_contact_style' );
		$merged  = array_merge( $merged, $saved );
		$settings = self::option_array( 'mm_meta_settings' );
		$listing = is_array( $settings['listing'] ?? null ) ? $settings['listing'] : array();
		if ( $listing ) {
			$merged['btn_bg']                = $listing['btn_bg'] ?? $merged['btn_bg'];
			$merged['btn_text']              = $listing['btn_text_color'] ?? $merged['btn_text'];
			$merged['btn_radius']            = $listing['btn_radius'] ?? $merged['btn_radius'];
			$merged['btn_padding']           = $listing['btn_padding'] ?? $merged['btn_padding'];
			$merged['btn_font_size']         = $listing['btn_font_size'] ?? $merged['btn_font_size'];
			$merged['btn_font_weight']       = $listing['btn_font_weight'] ?? $merged['btn_font_weight'];
			$merged['btn_border_thickness']  = $listing['btn_border_thickness'] ?? $merged['btn_border_thickness'];
			$merged['btn_border_color']      = $listing['btn_border_color'] ?? $merged['btn_border_color'];
			$merged['btn_box_shadow']        = $listing['btn_box_shadow'] ?? $merged['btn_box_shadow'];
			$merged['btn_box_shadow_color']  = $listing['btn_box_shadow_color'] ?? $merged['btn_box_shadow_color'];
			$merged['btn_box_shadow_x']      = $listing['btn_box_shadow_x'] ?? $merged['btn_box_shadow_x'];
			$merged['btn_box_shadow_y']      = $listing['btn_box_shadow_y'] ?? $merged['btn_box_shadow_y'];
			$merged['btn_box_shadow_blur']   = $listing['btn_box_shadow_blur'] ?? $merged['btn_box_shadow_blur'];
			$merged['btn_box_shadow_spread'] = $listing['btn_box_shadow_spread'] ?? $merged['btn_box_shadow_spread'];
			$merged['btn_hover_enabled']     = $listing['btn_hover_enabled'] ?? $merged['btn_hover_enabled'];
			$merged['btn_hover_bg']          = $listing['btn_hover_bg'] ?? $merged['btn_hover_bg'];
			$merged['btn_hover_text']        = $listing['btn_hover_text'] ?? $merged['btn_hover_text'];
		}
		return $merged;
	}

	public static function layout_for( string $cpt ): string {
		if ( self::metamanager_available() && class_exists( 'MM_Customizer' ) ) {
			return MM_Customizer::get_layout( $cpt );
		}
		$settings = self::option_array( 'mm_meta_settings' );
		$layout   = (string) ( $settings['schema']['archive_layouts'][ $cpt ] ?? 'menu' );
		return in_array( $layout, array( 'menu', 'grid' ), true ) ? $layout : 'menu';
	}

	public static function button_css( string ...$selectors ): string {
		if ( ! $selectors ) {
			return '';
		}
		$s             = self::button_settings();
		$btn_bg        = self::color( (string) ( $s['btn_bg'] ?? '#f4e9d4' ) );
		$btn_text      = self::color( (string) ( $s['btn_text'] ?? '#2b221c' ) );
		$btn_radius    = self::shorthand( (string) ( $s['btn_radius'] ?? '4px' ) );
		$btn_padding   = self::shorthand( (string) ( $s['btn_padding'] ?? '10px 16px' ) );
		$btn_font_size = self::length( (string) ( $s['btn_font_size'] ?? '14px' ) );
		$btn_weight    = in_array( (string) ( $s['btn_font_weight'] ?? '' ), array( '400', '500', '600', '700' ), true ) ? (string) $s['btn_font_weight'] : '600';
		$btn_border_t  = self::shorthand( (string) ( $s['btn_border_thickness'] ?? '0px' ) );
		$btn_border_c  = self::color( (string) ( $s['btn_border_color'] ?? '#f4e9d4' ) );
		$shadow_on     = ! empty( $s['btn_box_shadow'] );
		$shadow_color  = (string) ( $s['btn_box_shadow_color'] ?? 'rgba(0,0,0,0.15)' );
		$shadow_x      = self::shorthand( (string) ( $s['btn_box_shadow_x'] ?? '1px' ) );
		$shadow_y      = self::shorthand( (string) ( $s['btn_box_shadow_y'] ?? '1px' ) );
		$shadow_blur   = self::shorthand( (string) ( $s['btn_box_shadow_blur'] ?? '4px' ) );
		$shadow_spread = self::shorthand( (string) ( $s['btn_box_shadow_spread'] ?? '0px' ) );
		$shadow_css    = $shadow_on ? "box-shadow:{$shadow_x} {$shadow_y} {$shadow_blur} {$shadow_spread} {$shadow_color};" : '';
		$hover_on      = $s['btn_hover_enabled'] ?? true;
		$hover_bg      = trim( (string) ( $s['btn_hover_bg'] ?? '' ) );
		$hover_text    = trim( (string) ( $s['btn_hover_text'] ?? '' ) );

		$selector = implode( ',', $selectors );

		$css  = "{$selector}{display:inline-block;text-decoration:none;transition:background 0.2s ease,color 0.2s ease;";
		$css .= "background:{$btn_bg};color:{$btn_text} !important;padding:{$btn_padding};";
		$css .= "border-radius:{$btn_radius};font-size:{$btn_font_size};font-weight:{$btn_weight};";
		$css .= "border:{$btn_border_t} solid {$btn_border_c};{$shadow_css}";
		$css .= "cursor:pointer;line-height:1.4;}\n";

		if ( $hover_on ) {
			$hover_parts = array();
			if ( $hover_bg ) {
				$hover_parts[] = 'background:' . self::color( $hover_bg );
			}
			if ( $hover_text ) {
				$hover_parts[] = 'color:' . self::color( $hover_text ) . ' !important';
			}
			if ( ! $hover_bg && ! $hover_text ) {
				$hover_parts[] = 'opacity:0.88';
			}
			$css .= "{$selector}:hover{" . implode( ';', $hover_parts ) . ";text-decoration:none;}\n";
		}

		$css .= "{$selector}:focus{outline:none;}\n";
		return $css;
	}

	public static function style_defaults(): array {
		return array(
			'btn_bg'                => '#f4e9d4',
			'btn_text'              => '#2b221c',
			'btn_radius'            => '4px',
			'btn_padding'           => '10px 16px',
			'btn_font_size'         => '14px',
			'btn_font_weight'       => '600',
			'btn_border_thickness'  => '0px',
			'btn_border_color'      => '#f4e9d4',
			'btn_box_shadow'        => true,
			'btn_box_shadow_color'  => 'rgba(0,0,0,0.15)',
			'btn_box_shadow_x'      => '1px',
			'btn_box_shadow_y'      => '1px',
			'btn_box_shadow_blur'   => '4px',
			'btn_box_shadow_spread' => '0px',
			'btn_hover_enabled'     => true,
			'btn_hover_bg'          => '#c47a2c',
			'btn_hover_text'        => '#f4e9d4',
		);
	}

	private static function option_array( string $name ): array {
		$value = get_option( $name, array() );
		return is_array( $value ) ? $value : array();
	}

	private static function color( string $v ): string {
		$v = trim( $v );
		$sanitized = preg_replace( '/[^a-zA-Z0-9#%(),.\s]/', '', $v );
		return $sanitized ?: '#000000';
	}

	private static function length( string $v ): string {
		$v = trim( $v );
		$sanitized = preg_replace( '/[^a-zA-Z0-9.%]/', '', $v );
		return $sanitized ?: '0';
	}

	private static function shorthand( string $v ): string {
		$v = trim( $v );
		$sanitized = preg_replace( '/[^a-zA-Z0-9.% ]/', '', $v );
		return $sanitized ?: '0';
	}
}
