<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class OUA_Updater {

	private const METADATA_URL = 'https://apt.richardkentgates.com/ouachita-online/metadata.json';
	private const METADATA_URL_TEST = 'https://apt.richardkentgates.com/ouachita-online-test/metadata.json';

	private string $plugin_basename;

	public static function init(): void {
		static $instance = null;
		if ( null === $instance ) {
			$instance = new self();
		}
	}

	private function __construct() {
		$this->plugin_basename = plugin_basename( OUA_ONLINE_PATH . 'ouachita-online.php' );
		$this->hooks();
	}

	private function hooks(): void {
		add_filter( 'pre_set_site_transient_update_plugins', [ $this, 'inject_update' ] );
		add_filter( 'plugins_api', [ $this, 'plugin_info' ], 10, 3 );
	}

	private function get_metadata(): ?object {
		$channel = defined( 'OUA_ONLINE_UPDATE_CHANNEL' ) ? OUA_ONLINE_UPDATE_CHANNEL : 'production';
		$url     = ( 'test' === $channel ) ? self::METADATA_URL_TEST : self::METADATA_URL;

		$response = wp_remote_get( $url, [
			'timeout'    => 10,
			'user-agent' => 'WordPress/' . get_bloginfo( 'version' ) . '; Ouachita Online/' . OUA_ONLINE_VERSION,
		] );

		if ( is_wp_error( $response ) || wp_remote_retrieve_response_code( $response ) !== 200 ) {
			return null;
		}

		$metadata = json_decode( wp_remote_retrieve_body( $response ) );
		if ( empty( $metadata->version ) || empty( $metadata->download_url ) ) {
			return null;
		}
		if ( empty( $metadata->requires ) || ! is_object( $metadata->requires ) ) {
			$metadata->requires = (object) [ 'php' => '8.0', 'wordpress' => '6.0' ];
		}
		if ( empty( $metadata->requires->php ) ) {
			$metadata->requires->php = '8.0';
		}
		if ( empty( $metadata->requires->wordpress ) ) {
			$metadata->requires->wordpress = '6.0';
		}
		return $metadata;
	}

	public function inject_update( $transient ) {
		$metadata = $this->get_metadata();
		if ( null === $metadata ) {
			return $transient;
		}

		if ( version_compare( (string) $metadata->version, OUA_ONLINE_VERSION, '>' ) ) {
			if ( ! is_object( $transient ) ) {
				$transient = new \stdClass();
			}
			if ( ! isset( $transient->response ) || ! is_array( $transient->response ) ) {
				$transient->response = [];
			}

			$transient->response[ $this->plugin_basename ] = (object) [
				'id'            => 'ouachita-online/apt-server',
				'slug'          => 'ouachita-online',
				'plugin'        => $this->plugin_basename,
				'new_version'   => $metadata->version,
				'url'           => 'https://github.com/richardkentgates/ouachita-online',
				'package'       => $metadata->download_url,
				'icons'         => [],
				'banners'       => [],
				'banners_rtl'   => [],
				'tested'        => $metadata->requires->wordpress ?? '6.0',
				'requires'      => $metadata->requires->wordpress ?? '6.0',
				'requires_php'  => $metadata->requires->php ?? '8.0',
				'compatibility' => new \stdClass(),
			];
		}

		return $transient;
	}

	public function plugin_info( $result, string $action, object $args ) {
		if ( 'plugin_information' !== $action ) {
			return $result;
		}
		if ( empty( $args->slug ) || 'ouachita-online' !== $args->slug ) {
			return $result;
		}
		$metadata = $this->get_metadata();
		if ( null === $metadata ) {
			return $result;
		}
		return (object) [
			'name'          => 'Ouachita Online',
			'slug'          => 'ouachita-online',
			'version'       => $metadata->version,
			'requires'      => $metadata->requires->wordpress ?? '6.0',
			'requires_php'  => $metadata->requires->php ?? '8.0',
			'download_link' => $metadata->download_url,
			'tested'        => $metadata->requires->wordpress ?? '6.0',
		];
	}
}
