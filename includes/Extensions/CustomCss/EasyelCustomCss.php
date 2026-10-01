<?php
namespace Easyel\EasyElements\Extensions\CustomCss;
use Elementor\Controls_Manager;
use Elementor\Controls_Stack;
use Elementor\Element_Base;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class EasyelCustomCss {


    private static $instance = null;

	private $prefix = 'easy_';

	public static function get_instance() {
		if ( self::$instance === null ) {
			self::$instance = new self();
		}
		return self::$instance;
	}

    public static function init() {

        $tab_slug = 'extensions';
        $extensions_settings = get_option('easy_element_' . $tab_slug, [] );

        $enable_easy_custom_css = isset( $extensions_settings['enable_easy_custom_css'] ) ? $extensions_settings['enable_easy_custom_css'] : 0;

        add_action( 'elementor/element/after_section_end', [ __CLASS__, 'register_controls' ], 10, 2 );
    }

    public static function register_controls( Controls_Stack $element, $section_id ) {
        if ( 'section_custom_css_pro' !== $section_id ) {
            return;
        }

        if ( ! easyel_premium_addon_active() ) {
            // Free version: no locked "Pro" Custom CSS teaser section.
            return;
        } else {
            if ( did_action( 'plugins_loaded' ) && function_exists( 'easyel_element_is_enabled' ) &&  easyel_element_is_enabled( 'enable_easy_custom_css' ) ) {

                $pro_version = easyel_get_pro_clean_version();
                
                if ( ( $pro_version && version_compare( $pro_version, '1.0.8', '>=' ) ) || defined( 'EASYELEMENTS_FOR_ELEMENTOR' ) ) {

                    if(  class_exists( '\EasyElements_Elementor\Pro\Extension\CustomCss\CustomCssPro' ) ) {
                        \EasyElements_Elementor\Pro\Extension\CustomCss\CustomCssPro::get_instance()->easy_add_custom_css_section(  $element );
                    }
      
        	    } else {
                    \Easy_Elements_Custom_CSS_Module_Pro::easy_add_custom_css_section( $element );
                }
                
            }
            
        }
    }

}

