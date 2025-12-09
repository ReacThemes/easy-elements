<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class Easy_Elements_Loader {
    private static $instance = null;
    /**
     * Get instance (singleton)
     */
    public static function instance() {
        if ( self::$instance === null ) {
            self::$instance = new self();
        }
        return self::$instance;
    }
    /**
     * Constructor (private to prevent multiple instantiation)
     */
    private function __construct() {
        $this->includes();

        add_action('elementor/init', function() {
            require_once EASYELEMENTS_DIR_PATH . 'inc/easyel-custom-search-select.php';
        });
    }

    
    /**
     * Include necessary files
     */
    private function includes() {
       
        $includes = [
            'helpers' => [
                'inc/class-assets.php',
                'inc/helper.php',
                'inc/canvas-content.php',
                'inc/extension/class-easy-promo-helper.php',
                'inc/extension/class-wrapper-link.php',
                'inc/extension/custom-css/easy-custom-css.php',
                'inc/extension/global-jarallax/global-jarallax.php',
                'inc/jaralax-control.php',
                'inc/custom-code/easy-custom-code.php',
                'easy-template-library/class-easy-elements-template-library.php',
                'inc/extension/duplicator/easy-duplicator.php',
                'inc/extension/pagepostexport/pagepostexport.php',
                'inc/extension/visibility-control/class-easy-visibility-module.php',
                'inc/extension/live-copy-paste/live-copy-paste.php',
                'inc/extension/extension-hook/class-extension-hook.php',
                'inc/class-custom-select2-ajax.php',
            ],
            'admin' => [
                'admin/settings.php',
            ],
            'frontend' => [
                'base.php',
                'templates/theme-builder/easyel-builder-frontend.php',
            ],
            'addons' => [
               'header-footer-builder/classes/easy-header-footer.php',
            ],
            'cpt' => [
               'templates/theme-builder/easy-theme-builder-post-type.php',
            ],
        ];

        foreach ( $includes as $group ) {
            foreach ( $group as $file ) {
                $this->easyelements_include_file( $file );
            }
        }
    }

    public function easyelements_include_file( $file ) {

        $filepath = EASYELEMENTS_DIR_PATH . $file;
        if ( file_exists( $filepath ) ) {
            require_once $filepath;
        } 
    }
}

//  Initialize
Easy_Elements_Loader::instance();