<?php
if ( ! defined( 'ABSPATH' ) ) exit;
if( ! class_exists( 'Easy_Live_Copy_Paste' )) {
    class Easy_Live_Copy_Paste {

        /**
         * Singleton instance
         * @var Easy_Live_Copy_Paste|null
         */
        protected static $instance = null;

        /**
         * Constructor
         */
        private function __construct() {

            add_action( 'init', [ $this, 'easy_init' ] );
        }

        /**
         * Get instance
         */
        public static function getInstance() {
            if ( null === self::$instance ) {
                self::$instance = new self();
            }
            return self::$instance;
        }

        /**
         * Initialize actions
         */
        public function easy_init() {

            add_action('elementor/element/common/_section_style/after_section_end', [ $this, 'easy_live_copy_register_section'] );
            add_action('elementor/element/section/section_advanced/after_section_end', [ $this, 'easy_live_copy_register_section'] );

            add_action('elementor/element/common/easy_live_copy_section/before_section_end', [ $this, 'easy_live_copy_register_controls'], 10, 2 );
            add_action('elementor/element/section/easy_live_copy_section/before_section_end', [ $this, 'easy_live_copy_register_controls'], 10, 2 );

            add_action('elementor/element/container/section_layout/after_section_end', [ $this, 'easy_live_copy_register_section'] );

            add_action('elementor/element/container/easy_live_copy_section/before_section_end', [ $this, 'easy_live_copy_register_controls'], 10, 2 );

        }


        public function easy_live_copy_register_section( $element ) {

            $enable_live_copy = get_option( 'easy_live_copy_btn_enable', true );

            if(  ( int ) $enable_live_copy !== 1 && class_exists( 'Easy_Elements_Pro' ) ) {
                return;
            }

            if ( function_exists( 'easy_element_is_enabled' ) &&  easy_element_is_enabled( 'enable_live_copy_paste' ) || ! class_exists( 'Easy_Elements_Pro' ) ) { 

                $element->start_controls_section(
                    'easy_live_copy_section',
                    [
                        'label' => EASY_EXTENSION_BADGE . __( 'Live Copy Paste', 'easy-elements' ),
                        'tab'   => \Elementor\Controls_Manager::TAB_ADVANCED,
                    ]
                );
        
                $element->end_controls_section();
            }
        }

        /**
         * Register visibility controls in Elementor panel
        */
        public function easy_live_copy_register_controls( $element, $args ) {
            if(  ! class_exists( 'Easy_Elements_Pro' ) ) {

                require_once EASYELEMENTS_DIR_PATH . 'inc/extension/live-copy-paste/includes/controls/class-copy-paste-advanced-control.php';
                Easy_Live_Copy_Paste_Section::register_controls( $element );
            } else {
                if ( function_exists( 'easy_element_is_enabled' ) &&  easy_element_is_enabled( 'enable_live_copy_paste' ) && class_exists( 'Easy_Live_Copy_Paste_Pro' ) ) {
                    Easy_Live_Copy_Paste_Pro::easy_live_copy_register_controls_pro( $element, $args );
                }
            }
        } 
    }

    // Initialize singleton
    Easy_Live_Copy_Paste::getInstance();
}