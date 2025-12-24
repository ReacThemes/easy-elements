<?php
/**
 * Plugin Name: Easy Elements
 * Plugin URI:  https://wpeasyelements.com/
 * Description: Provides a set of custom Elementor widgets, shortcodes, and enhancements.
 * Version:     1.2.5
 * Author:      Themewant
 * Author URI:  https://themewant.com/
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
	define('EASYELEMENTS_VER', '1.2.5' . time() );
} else {
	define( 'EASYELEMENTS_VER', '1.2.5' );
}

// Define constants
define( 'EASYELEMENTS_FILE', __FILE__ );
define( 'EASYELEMENTS_DIR_PATH', plugin_dir_path( __FILE__ ) );
define( 'EASYELEMENTS_DIR_URL', plugin_dir_url( __FILE__ ) );
define( 'EASYELEMENTS_ASSETS_URL', EASYELEMENTS_DIR_URL . 'assets/' );
define( 'EASYELEMENTS_URL', plugins_url( '/', __FILE__ ) );
define( 'EASYELEMENTS_PATH', plugin_basename( __FILE__ ) );
define( 'EASYELEMENTS_DOMAIN', trailingslashit( 'https://wpeasyelements.com/' ) );
define( 'EASYELEMENTS_URL_ADMIN', plugin_dir_url( __FILE__ ) );
define( 'EASYELEMENTS_ASSETS_ADMIN', trailingslashit( EASYELEMENTS_URL_ADMIN ) );

if ( ! defined( 'EASY_EXTENSION_BADGE' ) ) {
	define( 'EASY_EXTENSION_BADGE', '<span class="easy-extension-badge"></span>' );
}

require_once EASYELEMENTS_DIR_PATH  . 'inc/class-loader.php';

register_activation_hook( EASYELEMENTS_FILE, 'easy_elements_activate' );

function easy_elements_activate() {

    if ( class_exists( 'Easyel_Elements' ) ) {

        $option_key_extension = 'easy_element_extensions';
        $settings = get_option( $option_key_extension, [] );

        $include_extension = array(
            "enable_wrapper_link",
            "enable_post_duplicator",
            "enable_dynamic_content",
        );

        $fields2 = [];

        if ( function_exists('easyel_get_extension_fields') ) {
            $fields2 = easyel_get_extension_fields();
        }

        foreach ( $fields2 as $key => $data ) {

            if ( array_key_exists( $key, $settings ) ) {
                continue;
            }

            $settings[$key] = in_array( $key, $include_extension, true ) ? 1 : 0;
        }

        update_option( $option_key_extension, $settings );

        $include_widget = array(
            "easy_table",
            "bmi_calculator",
        );

        $available_elements = Easyel_Elements::get_instance()->easyel_elements_get_available_widgets();
        $tab = 'widget';

        foreach ( $available_elements as $key => $widget ) {

            if ( isset( $widget['tab'] ) && $widget['tab'] === $tab ) {

                $option_name = 'easy_element_' . $tab . '_' . $key;

                $existing_value = get_option( $option_name, null );

                if ( $existing_value !== null ) {
                    continue; 
                }

                if ( in_array( $key, $include_widget, true ) ) {
                    add_option( $option_name, '0' );
                }
            }
        }
    }

    flush_rewrite_rules();
}

/**
 * Initialize the plugin tracker
 *
 * @return void
 */
function easyel_init_tracker_easy_elements() {
    if ( ! class_exists( 'Appsero\Client' ) ) {
      require_once __DIR__ . '/appsero/src/Client.php';
    }
    $client = new Appsero\Client( '8c8586eb-5fc7-493d-97f3-87f342fa8a09', 'Easy Elements for Elementor &#8211; Elementor Addons &amp; Website Templates Powered by GSAP', __FILE__ );
    // Active insights
    $client->insights()->init();
}

easyel_init_tracker_easy_elements();

add_action( 'plugins_loaded', function() {
	if ( class_exists( 'Easy_Header_Footer_Elementor' ) ) {
   		Easy_Header_Footer_Elementor::instance();
	}
});



add_action( 'admin_enqueue_scripts', function() {
    wp_enqueue_script( 'easyel-admin-notice', '', [], false, true ); // Empty JS just to attach inline script
    wp_localize_script( 'easyel-admin-notice', 'easyel_ajax', [
        'ajax_url' => admin_url('admin-ajax.php'),
        'nonce'    => wp_create_nonce('easyel_promo_notice_dismiss_nonce')
    ]);

    wp_add_inline_script( 'easyel-admin-notice', "
        jQuery(document).on('click', '.easyel-promo-notice.is-dismissible .notice-dismiss', function() {
            jQuery.post(easyel_ajax.ajax_url, {
                action: 'easyel_dismiss_promo_notice',
                nonce: easyel_ajax.nonce
            });
        });
    ");
});

// AJAX handler
add_action('wp_ajax_easyel_dismiss_promo_notice', function() {
    check_ajax_referer('easyel_promo_notice_dismiss_nonce', 'nonce');
    update_option( 'easyel_admin_promo_notice_dismissed1', 1 );
    wp_send_json_success();
});
