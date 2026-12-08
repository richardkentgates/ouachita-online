<?php
/**
 * Plugin Name: Ouachita Online
 * Description: Ouachita.online directory — industry CPTs for local business listings (extends MetaManager) plus the Subpage Roller widget and shortcode.
 * Version: 1.1.0
 * Requires at least: 6.0
 * Requires PHP: 8.0
 * Author: Gap Creek Media
 * License: GPL-2.0-or-later
 * Text Domain: ouachita-online
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'OUA_ONLINE_VERSION', '1.1.0' );
define( 'OUA_ONLINE_PATH', plugin_dir_path( __FILE__ ) );
define( 'OUA_ONLINE_URL', plugin_dir_url( __FILE__ ) );

require_once OUA_ONLINE_PATH . 'includes/class-subpage-roller-renderer.php';
require_once OUA_ONLINE_PATH . 'includes/class-subpage-roller-widget.php';
require_once OUA_ONLINE_PATH . 'includes/class-oua-settings.php';
require_once OUA_ONLINE_PATH . 'includes/class-oua-fields.php';
require_once OUA_ONLINE_PATH . 'includes/class-oua-directory.php';
require_once OUA_ONLINE_PATH . 'includes/class-oua-metabox.php';
require_once OUA_ONLINE_PATH . 'includes/class-oua-schema.php';
require_once OUA_ONLINE_PATH . 'includes/class-oua-details.php';

add_action( 'widgets_init', static function () {
	register_widget( 'Subpage_Roller_Widget' );
} );

add_action( 'wp_enqueue_scripts', static function () {
	wp_enqueue_script( 'subpage-roller', OUA_ONLINE_URL . 'assets/roller.js', array(), OUA_ONLINE_VERSION, true );
	wp_enqueue_style( 'subpage-roller', OUA_ONLINE_URL . 'assets/roller.css', array(), OUA_ONLINE_VERSION );
	wp_register_style( 'oua-directory', OUA_ONLINE_URL . 'assets/oua-directory.css', array(), OUA_ONLINE_VERSION );

	$on_listing = is_singular( OUA_Fields::cpt_slugs() ) || is_post_type_archive( OUA_Fields::cpt_slugs() );
	if ( $on_listing ) {
		wp_enqueue_style( 'oua-directory' );
	}

	wp_add_inline_style( 'subpage-roller', OUA_Settings::button_css( '.sr-button' ) );
	if ( $on_listing ) {
		$selectors = array( '.oua-detail-download' );
		if ( ! OUA_Settings::metamanager_available() ) {
			$selectors[] = '.mm-archive-card__link';
		}
		wp_add_inline_style( 'oua-directory', OUA_Settings::button_css( ...$selectors ) );
	}
} );

add_shortcode( 'subpage_roller', static function ( $atts ) {
	$atts = shortcode_atts(
		array(
			'parent'   => 0,
			'interval' => 5,
			'button'   => 'Read More',
		),
		$atts,
		'subpage_roller'
	);

	$parent = absint( $atts['parent'] );
	if ( ! $parent ) {
		return '';
	}

	return Subpage_Roller_Renderer::render( $parent, absint( $atts['interval'] ), (string) $atts['button'] );
} );

add_action( 'admin_notices', static function () {
	if ( OUA_Settings::metamanager_available() ) {
		return;
	}
	if ( ! current_user_can( 'activate_plugins' ) ) {
		return;
	}
	echo '<div class="notice notice-warning"><p><strong>Ouachita Online:</strong> MetaManager is not active. The directory is running in fallback mode — listings work with built-in schema and styling defaults. Activate MetaManager for shared schema nodes, sitemap inclusion, and the Button Styles / MM Archives settings.</p></div>';
} );

OUA_Directory::init();
OUA_Metabox::init();
OUA_Schema::init();
OUA_Details::init();

register_activation_hook( __FILE__, array( 'OUA_Directory', 'activate' ) );
register_deactivation_hook( __FILE__, array( 'OUA_Directory', 'deactivate' ) );
