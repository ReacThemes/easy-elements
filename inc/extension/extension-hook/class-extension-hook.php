<?php 
if ( ! defined( 'ABSPATH' ) ) exit;

class EasyEa_Common_Extension_Module {

	private static $instance = null;

	private $prefix = 'easy_';

	public static function instance() {
		if ( self::$instance === null ) {
			self::$instance = new self();
		}
		return self::$instance;
	}

	private function __construct() {
		add_action(
			'elementor/element/container/section_layout/after_section_end', 
			array( $this, 'register_extension_sections' ),
			10,
			2
		);

		 
	}

	/**
	 * Register multiple extension sections in a DRY way
	 */
	public function register_extension_sections( $element, $args ) {

		$sections = [
			'scroll_trigger' => [
				'label'       => __('ScrollTrigger', 'easy-elements'),
				'promo_key'   => 'scroll_trigger_html_promo',
				'pro_check'   => 'enable_scroll_trigger',
				'pro_func'    => 'easyel_scroll_trigger',
			],
			'cursor_move' => [
				'label'       => __('Cursor Move Effect', 'easy-elements'),
				'promo_key'   => 'scroll_cursor_move_html_promo',
				'pro_check'   => 'enable_cursor_move_effect',
				'pro_func'    => 'easyel_cursor_move_effect',
			],
			'sticky_elements' => [
				'label'       => __('Sticky Elements', 'easy-elements'),
				'promo_key'   => 'sticky_elements_html_promo',
				'pro_check'   => 'enable_sticky_elements',
				'pro_func'    => 'easyea_sticky_elements',
			],
			'background_parallax' => [
				'label'       => __('Background Parallax', 'easy-elements'),
				'promo_key'   => 'background_parallax_html_promo',
				'pro_check'   => 'enable_parallax_image',
				'pro_func'    => 'easyea_background_parallax_ex',
			],
			'cursor_hover' => [
				'label'       => __('Cursor Hover Effect', 'easy-elements'),
				'promo_key'   => 'cursor_move_hover_html_promo',
				'pro_check'   => 'enable_cursor_hover_effect',
				'pro_func'    => 'easyel_cursor_move_hover_effect',
			],
		];

		foreach( $sections as $id => $section ) {

			if ( in_array( $id, [ 'cursor_hover', 'cursor_move','scroll_trigger' ], true ) && class_exists( 'Easy_Elements_Pro' ) ) {
				continue;
			}

			$element->start_controls_section(
				"id_{$id}_section",
				[
					'label' => EASY_EXTENSION_BADGE . $section['label'],
					'tab'   => \Elementor\Controls_Manager::TAB_ADVANCED,
				]
			);

			if ( ! class_exists( 'Easy_Elements_Pro' ) ) {
				require_once EASYELEMENTS_DIR_PATH . 'inc/extension/extension-hook/hook-control.php';
				Easy_Extension_Hook_Section::register_controls( $element, $section['promo_key'] );
			} else {
				
				if ( function_exists( 'easy_element_is_enabled' ) && easy_element_is_enabled( $section['pro_check'] ) ) {
					call_user_func( $section['pro_func'], $element, $args );
				}
			}

			$element->end_controls_section();
		}

	}
}

// Initialize
EasyEa_Common_Extension_Module::instance();