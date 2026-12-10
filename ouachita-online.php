<?php
/**
 * Plugin Name: Ouachita Online
 * Description: Ouachita.online site plugin — the Subpage Roller widget and [subpage_roller] shortcode, styled from the MetaManager Button Styles settings.
 * Version: 2.0.4
 * Requires at least: 6.0
 * Requires PHP: 8.0
 * Author: Gap Creek Media
 * License: GPL-2.0-or-later
 * Text Domain: ouachita-online
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'OUA_ONLINE_VERSION', '2.0.4' );
define( 'OUA_ONLINE_PATH', plugin_dir_path( __FILE__ ) );
define( 'OUA_ONLINE_URL', plugin_dir_url( __FILE__ ) );

require_once OUA_ONLINE_PATH . 'includes/class-subpage-roller-renderer.php';
require_once OUA_ONLINE_PATH . 'includes/class-subpage-roller-widget.php';
require_once OUA_ONLINE_PATH . 'includes/class-oua-settings.php';
require_once OUA_ONLINE_PATH . 'includes/class-oua-updater.php';

OUA_Updater::init();

add_action( 'widgets_init', static function () {
	register_widget( 'Subpage_Roller_Widget' );
} );

add_action( 'wp_enqueue_scripts', static function () {
	wp_enqueue_script( 'subpage-roller', OUA_ONLINE_URL . 'assets/roller.js', array(), OUA_ONLINE_VERSION, true );
	wp_enqueue_style( 'subpage-roller', OUA_ONLINE_URL . 'assets/roller.css', array(), OUA_ONLINE_VERSION );
	wp_add_inline_style( 'subpage-roller', OUA_Settings::button_css( '.sr-button' ) );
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
