<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class Easy_Elements_Assets {

    private static $instance = null;
    const VERSION = EASYELEMENTS_VER;
    public static function instance() {
        if ( ! self::$instance ) self::$instance = new self();
        return self::$instance;
    }

    private function __construct() {
        // Assets
		add_action( 'wp_enqueue_scripts', [ $this, 'enqueue_frontend_assets' ], 99 );
		add_action( 'admin_enqueue_scripts', [ $this, 'enqueue_admin_styles' ] );
        add_action( 'elementor/editor/after_enqueue_scripts', [ $this, 'enqueue_editor_scripts' ] );

    }

    public function enqueue_frontend_assets() {
		$dir = EASYELEMENTS_DIR_URL;
		if ( is_admin() ) return;
		if ( ! class_exists( 'Elementor\Plugin' ) ) return;
		wp_enqueue_style( 'swiper', ELEMENTOR_ASSETS_URL . 'lib/swiper/css/swiper-bundle.min.css', [], '8.0.7' );
		wp_enqueue_style( 'easy-hfe-elementor', EASYELEMENTS_ASSETS_URL . 'header-footer/css/easy-hfe-elementor.css', [], self::VERSION  );

		wp_enqueue_style( 'eel-elements-plugins', $dir . 'assets/css/plugins.min.css', [], self::VERSION );		
		wp_enqueue_script( 'swiper', ELEMENTOR_ASSETS_URL . 'lib/swiper/swiper-bundle.min.js', [ 'jquery' ], '8.0.7', true );
		wp_enqueue_script( 'jarallax', $dir . 'assets/js/jarallax.js', [ 'jquery' ], '2.2.1', true );
		wp_enqueue_script( 'eel-custom-js', $dir . 'assets/js/custom.js', [ 'jquery' ], self::VERSION, true );		
		wp_enqueue_script( 'easy-wrapper-link', $dir . 'assets/js/easy-wrapper-link.js', [ 'jquery' ], self::VERSION, true );		
	}


	public function enqueue_admin_styles() {
		global $pagenow;
		$screen = get_current_screen();
		$dir = EASYELEMENTS_DIR_URL;
		wp_enqueue_style( 'e-e-elements-admin', $dir . 'assets/css/admin/admin.min.css', [], self::VERSION );
		wp_enqueue_style( 'e-e-easy-custom-icons', $dir . 'admin/icons/css/easy-icons.css', [], self::VERSION );
		wp_enqueue_style('e-e-admin-fonts-inter','https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap',false, self::VERSION );

		if ( ( 'ee-elementor-hf' == $screen->id && ( 'post.php' == $pagenow || 'post-new.php' == $pagenow ) ) || ( 'edit.php' == $pagenow && 'edit-ee-elementor-hf' == $screen->id ) ) {
			wp_enqueue_script( 'easy-ehf-admin-script',  $dir . 'assets/header-footer/js/ee-ehf-admin.js', [ 'jquery', 'updates' ], self::VERSION, true );

		}
	}

    public function enqueue_editor_scripts() {
		wp_enqueue_style( 'eel-elements-editor', EASYELEMENTS_DIR_URL . 'assets/css/editor.css', [], self::VERSION );
		wp_enqueue_style( 'e-e-easy-custom-icons', EASYELEMENTS_DIR_URL . 'admin/icons/css/easy-icons.css', [], self::VERSION );
	}
    
}

Easy_Elements_Assets::instance();




/**
 * Check if the current page has a specific Elementor widget
 */
function easyel_page_has_widget( $widget_name ) {
    if ( ! is_singular() ) return false;

    $post_id = get_the_ID();
    if ( ! $post_id ) return false;

    if ( ! class_exists( '\Elementor\Plugin' ) ) return false;

    $document = \Elementor\Plugin::instance()->documents->get( $post_id );
    if ( ! $document ) return false;

    $data = $document->get_elements_data();
    if ( empty( $data ) ) return false;

    return easyel_recursive_widget_search( $data, $widget_name );
}

/**
 * Recursive search for widget
 */
function easyel_recursive_widget_search( $elements, $widget_name ) {
    foreach ( $elements as $element ) {
        if ( isset( $element['widgetType'] ) && $element['widgetType'] === $widget_name ) {
            return true;
        }

        if ( ! empty( $element['elements'] ) ) {
            if ( easyel_recursive_widget_search( $element['elements'], $widget_name ) ) {
                return true;
            }
        }
    }
    return false;
}

/**
 * Conditionally enqueue multiple CSS/JS files for Elementor widgets
 */
function easyel_enqueue_widget_assets() {

    if ( ! class_exists( '\Elementor\Plugin' ) ) return;

    $widgets_assets = [
        'eel-blog-grid' => [
            'css' => ['widgets/blog-grid/css/blog-grid.min.css'],
        ],
		'eel-tab' => [
			'css' => ['widgets/tab/css/tab.min.css'],
			'js' => ['widgets/tab/js/tab.js'],
		],
    ];

    foreach ( $widgets_assets as $widget => $assets ) {
        if ( easyel_page_has_widget( $widget ) ) {

            // Enqueue CSS
            if ( ! empty( $assets['css'] ) ) {
                foreach ( $assets['css'] as $css_file ) {
                    $css_path = EASYELEMENTS_DIR_PATH . $css_file;
                    $css_url  = EASYELEMENTS_DIR_URL . $css_file;

                    if ( file_exists( $css_path ) && ! wp_style_is( $widget . '-style', 'enqueued' ) ) {
                        wp_enqueue_style(
                            $widget . '-style',
                            $css_url,
                            [],
                            filemtime( $css_path )
                        );
                    }
                }
            }

            // Enqueue JS
            if ( ! empty( $assets['js'] ) ) {
                foreach ( $assets['js'] as $js_file ) {
                    $js_path = EASYELEMENTS_DIR_PATH . $js_file;
                    $js_url  = EASYELEMENTS_DIR_URL . $js_file;

                    if ( file_exists( $js_path ) && ! wp_script_is( $widget . '-script', 'enqueued' ) ) {
                        wp_enqueue_script(
                            $widget . '-script',
                            $js_url,
                            ['jquery'],
                            filemtime( $js_path ),
                            true // footer
                        );
                    }
                }
            }
        }
    }
}
add_action( 'elementor/frontend/before_enqueue_styles', 'easyel_enqueue_widget_assets' );

/**
 * Optional: Add 'defer' to all Elementor widget scripts for better PageSpeed
 */
function easyel_add_defer_attribute( $tag, $handle ) {
    $defer_handles = [
        'eel-tab-script',
    ];

    if ( in_array( $handle, $defer_handles ) ) {
        return str_replace( ' src', ' defer="defer" src', $tag );
    }
    return $tag;
}
add_filter( 'script_loader_tag', 'easyel_add_defer_attribute', 10, 2 );
