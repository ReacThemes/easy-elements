<?php 
if ( ! defined( 'ABSPATH' ) ) exit;

class Easy_Sticky_Elements {

	private static $instance = null;

	private $prefix = 'easy_';

	public static function instance() {
		if ( self::$instance === null ) {
			self::$instance = new self();
		}
		return self::$instance;
	}

	private function __construct() {

		add_action('elementor/element/container/section_layout/after_section_end', array( $this, 'easy_sticky_register_controls'),10,2 );
	
	}

	/**
	 * Register visibility controls in Elementor panel
	 */
	public function easy_sticky_register_controls( $element, $args ) {

        $element->start_controls_section(
            'easyel_sticky_section',
            [
                'label' => EASY_EXTENSION_BADGE . __('Sticky Elements', 'easy-elements-pro'),
                'tab'   => \Elementor\Controls_Manager::TAB_ADVANCED,
            ]
        );

		if ( ! class_exists( 'Easy_Elements_Pro' ) ) {
			require_once EASYELEMENTS_DIR_PATH . 'inc/extension/sticky-elements/sticky-elements.php';
			Easy_Sticky_Section::register_controls( $element );
		} else {
            if ( function_exists( 'easy_element_is_enabled' ) &&  easy_element_is_enabled( 'enable_visibility_control' ) ) {
                Easy_Visibility_Module_Pro::easy_add_visibility_section_control( $element, $args );
            }
		}

        $element->end_controls_section();
	}
}

// Initialize
Easy_Sticky_Elements::instance();