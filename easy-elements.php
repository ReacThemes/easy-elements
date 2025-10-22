<?php
/**
 * Plugin Name: Easy Elements
 * Plugin URI:  https://easyelements.reactheme.com/
 * Description: Provides a set of custom Elementor widgets, shortcodes, and enhancements.
 * Version:     1.0.0
 * Author:      Themewant
 * Author URI:  http://themewant.com/
 * Text Domain: easy-elements
 * Domain Path: /languages
 * License:     GPLv2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Requires Plugins: elementor
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Define constants
define( 'EASYELEMENTS_VER', '1.0.0' );
define( 'EASYELEMENTS_FILE', __FILE__ );
define( 'EASYELEMENTS_DIR_PATH', plugin_dir_path( __FILE__ ) );
define( 'EASYELEMENTS_DIR_URL', plugin_dir_url( __FILE__ ) );
define( 'EASYELEMENTS_ASSETS_URL', EASYELEMENTS_DIR_URL . 'assets/' );
define( 'EASYELEMENTS_URL', plugins_url( '/', __FILE__ ) );
define( 'EASYELEMENTS_PATH', plugin_basename( __FILE__ ) );
define( 'EASYELEMENTS_DOMAIN', trailingslashit( 'http://themewant.com' ) );
define( 'EASYELEMENTS_URL_ADMIN', plugin_dir_url( __FILE__ ) );
define( 'EASYELEMENTS_ASSETS_ADMIN', trailingslashit( EASYELEMENTS_URL_ADMIN ) );


require_once EASYELEMENTS_DIR_PATH  . 'inc/class-loader.php';

register_activation_hook( EASYELEMENTS_FILE, 'easy_elements_activate' );

function easy_elements_activate() {
	flush_rewrite_rules();
}

add_action( 'plugins_loaded', function() {
   Easy_Header_Footer_Elementor::instance();
});
