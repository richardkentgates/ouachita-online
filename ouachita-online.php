<?php
/**
 * Plugin Name: Ouachita Online
 * Description: Ouachita.online directory — industry CPTs for local business listings (extends MetaManager) plus the Subpage Roller widget and shortcode.
 * Version: 1.0.0
 * Requires at least: 6.0
 * Requires PHP: 8.0
 * Author: Gap Creek Media
 * License: GPL-2.0-or-later
 * Text Domain: ouachita-online
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'OUA_ONLINE_VERSION', '1.0.0' );
define( 'OUA_ONLINE_PATH', plugin_dir_path( __FILE__ ) );
define( 'OUA_ONLINE_URL', plugin_dir_url( __FILE__ ) );

require_once OUA_ONLINE_PATH . 'includes/class-subpage-roller-renderer.php';
require_once OUA_ONLINE_PATH . 'includes/class-subpage-roller-widget.php';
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
	if ( is_singular( OUA_Fields::cpt_slugs() ) || is_post_type_archive( OUA_Fields::cpt_slugs() ) ) {
		wp_enqueue_style( 'oua-directory' );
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
	if ( OUA_Fields::metamanager_available() ) {
		return;
	}
	if ( ! current_user_can( 'activate_plugins' ) ) {
		return;
	}
	echo '<div class="notice notice-error"><p><strong>Ouachita Online:</strong> MetaManager is required for the directory features (industry CPTs, schema, downloads). Install and activate MetaManager. The Subpage Roller remains available.</p></div>';
} );

if ( OUA_Fields::metamanager_available() ) {
	OUA_Directory::init();
	OUA_Metabox::init();
	OUA_Schema::init();
	OUA_Details::init();
}

register_activation_hook( __FILE__, array( 'OUA_Directory', 'activate' ) );
register_deactivation_hook( __FILE__, array( 'OUA_Directory', 'deactivate' ) );
