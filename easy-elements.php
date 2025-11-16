<?php
/**
 * Plugin Name: Easy Elements
 * Plugin URI:  http://themewant.com/
 * Description: Provides a set of custom Elementor widgets, shortcodes, and enhancements.
 * Version:     1.0.6
 * Author:      Themewant
 * Author URI:  http://themewant.com/
 * Text Domain: easy-elements
 * Domain Path: /languages
 * License:     GPLv2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}


define( 'EASY_ELEMENTS_DEV', false );
if ( defined( 'EASY_ELEMENTS_DEV' ) && true == EASY_ELEMENTS_DEV ) {
	define('EASYELEMENTS_VER', '1.0.5' . time() );
} else {
	define( 'EASYELEMENTS_VER', '1.0.5' );
}

// Define constants
define( 'EASYELEMENTS_FILE', __FILE__ );
define( 'EASYELEMENTS_DIR_PATH', plugin_dir_path( __FILE__ ) );
define( 'EASYELEMENTS_DIR_URL', plugin_dir_url( __FILE__ ) );
define( 'EASYELEMENTS_ASSETS_URL', EASYELEMENTS_DIR_URL . 'assets/' );
define( 'EASYELEMENTS_URL', plugins_url( '/', __FILE__ ) );
define( 'EASYELEMENTS_PATH', plugin_basename( __FILE__ ) );
define( 'EASYELEMENTS_DOMAIN', trailingslashit( 'http://themewant.com' ) );
define( 'EASYELEMENTS_URL_ADMIN', plugin_dir_url( __FILE__ ) );
define( 'EASYELEMENTS_ASSETS_ADMIN', trailingslashit( EASYELEMENTS_URL_ADMIN ) );

if ( ! defined( 'EASY_EXTENSION_BADGE' ) ) {
	define( 'EASY_EXTENSION_BADGE', '<span class="easy-extension-badge"></span>' );
}

require_once EASYELEMENTS_DIR_PATH  . 'inc/class-loader.php';

register_activation_hook( EASYELEMENTS_FILE, 'easy_elements_activate' );

function easy_elements_activate() {
	flush_rewrite_rules();
}

add_action( 'plugins_loaded', function() {
	if ( class_exists( 'Easy_Header_Footer_Elementor' ) ) {
   		Easy_Header_Footer_Elementor::instance();
	}
});

