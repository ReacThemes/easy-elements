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
		wp_enqueue_style( 'eel-elements-editor', EASYELEMENTS_DIR_URL . 'assets/css/editor.css', [], time() );
		wp_enqueue_style( 'e-e-easy-custom-icons', EASYELEMENTS_DIR_URL . 'admin/icons/css/easy-icons.css', [], self::VERSION );
	}
    
}

Easy_Elements_Assets::instance();



/**
 * Check if header/footer templates have a specific Elementor widget
 */
function easyel_header_footer_has_widget( $widget_name ) {
    if ( ! class_exists( '\Elementor\Plugin' ) ) return false;

    // Check header template
    if ( function_exists( 'get_ee_easy_header_id' ) ) {
        $header_id = get_ee_easy_header_id();
        if ( $header_id ) {
            $document = \Elementor\Plugin::instance()->documents->get( $header_id );
            if ( $document ) {
                $data = $document->get_elements_data();
                if ( ! empty( $data ) && easyel_recursive_widget_search( $data, $widget_name ) ) {
                    return true;
                }
            }
        }
    }

    // Check footer template
    if ( function_exists( 'get_ee_easy_footer_id' ) ) {
        $footer_id = get_ee_easy_footer_id();
        if ( $footer_id ) {
            $document = \Elementor\Plugin::instance()->documents->get( $footer_id );
            if ( $document ) {
                $data = $document->get_elements_data();
                if ( ! empty( $data ) && easyel_recursive_widget_search( $data, $widget_name ) ) {
                    return true;
                }
            }
        }
    }

    // Check before header template
    if ( function_exists( 'hfe_get_before_header_id' ) ) {
        $before_header_id = hfe_get_before_header_id();
        if ( $before_header_id ) {
            $document = \Elementor\Plugin::instance()->documents->get( $before_header_id );
            if ( $document ) {
                $data = $document->get_elements_data();
                if ( ! empty( $data ) && easyel_recursive_widget_search( $data, $widget_name ) ) {
                    return true;
                }
            }
        }
    }

    // Check before footer template
    if ( function_exists( 'ee_hfe_get_before_footer_id' ) ) {
        $before_footer_id = ee_hfe_get_before_footer_id();
        if ( $before_footer_id ) {
            $document = \Elementor\Plugin::instance()->documents->get( $before_footer_id );
            if ( $document ) {
                $data = $document->get_elements_data();
                if ( ! empty( $data ) && easyel_recursive_widget_search( $data, $widget_name ) ) {
                    return true;
                }
            }
        }
    }

    return false;
}

/**
 * Check if easy-offcanvas post type has a specific Elementor widget
 */
function easyel_offcanvas_has_widget( $widget_name ) {
    if ( ! class_exists( '\Elementor\Plugin' ) ) return false;

    // Get all published easy-offcanvas posts
    $offcanvas_posts = get_posts([
        'post_type' => 'any',
        'posts_per_page' => -1,
        'post_status' => 'publish',
    ]);

    foreach ( $offcanvas_posts as $post ) {
        $document = \Elementor\Plugin::instance()->documents->get( $post->ID );
        if ( $document ) {
            $data = $document->get_elements_data();
            if ( ! empty( $data ) && easyel_recursive_widget_search( $data, $widget_name ) ) {
                return true;
            }
        }
    }

    return false;
}

/**
 * Check if the current page has a specific Elementor widget
 */
function easyel_page_has_widget( $widget_name ) {
    if ( ! class_exists( '\Elementor\Plugin' ) ) return false;

    // Check header/footer templates first
    if ( easyel_header_footer_has_widget( $widget_name ) ) {
        return true;
    }

    // Check easy-offcanvas post type
    if ( easyel_offcanvas_has_widget( $widget_name ) ) {
        return true;
    }

    // Check current page/post - check all post types that have Elementor document
    $post_id = get_the_ID();
    if ( ! $post_id ) return false;

    // Try to get Elementor document for any post type
    $document = \Elementor\Plugin::instance()->documents->get( $post_id );
    if ( $document ) {
        $data = $document->get_elements_data();
        if ( ! empty( $data ) && easyel_recursive_widget_search( $data, $widget_name ) ) {
            return true;
        }
    }

    return false;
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
 * Enqueue assets only for widgets used on current page/post
 */
function easyel_enqueue_widget_assets() {
    if ( ! class_exists( '\Elementor\Plugin' ) ) return;

    $widgets_assets = [
        'eel-archive-post' => [
            'css' => ['widgets/archive-post/css/archive-post.min.css'],
        ],
        'eel-blog-grid' => [
            'css' => ['widgets/blog-grid/css/blog-grid.min.css'],
        ],
        'eel-breadcrumb' => [
            'css' => ['widgets/breadcrumb/css/breadcrumb.min.css'],
        ],
        'eel-button' => [
            'css' => ['widgets/button/css/button.min.css'],
        ],
        'eel-cf7' => [
            'css' => ['widgets/cf7/css/cf7.min.css'],
        ],
        'eel-clients-logo-grid' => [
            'css' => ['widgets/clients-logo-grid/css/clients-logo.min.css'],
        ],
        'eel-contact-box' => [
            'css' => ['widgets/contact-box/css/contact-box.min.css'],
        ],
        'eel-countdown' => [
            'css' => ['widgets/countdown/css/countdown.min.css'],
            'js'  => ['widgets/countdown/js/countdown.js'],
        ],
        'eel-counter' => [
            'css' => ['widgets/counter/css/counter.min.css'],
            'js'  => ['widgets/counter/js/counter.js'],
        ],
        'eel-domain-search' => [
            'css' => ['widgets/domain-search/css/domain-search.min.css'],
        ],
        'eel-excerpt' => [
            'css' => ['widgets/excerpt/css/excerpt.min.css'],
        ],
        'eel-faq-accordion' => [
            'css' => ['widgets/faq/css/faq.min.css'],
            'js'  => ['widgets/faq/js/faq.js'],
        ],
        'eel-feature-list' => [
            'css' => ['widgets/feature-list/css/feature-list.min.css'],
        ],
        'eel-featured-image' => [
            'css' => ['widgets/featured-image/css/featured-image.min.css'],
        ],
        'eel-gallery' => [
            'css' => ['widgets/gallery/css/gallery.min.css'],
            'js'  => ['widgets/gallery/js/simple-gallery.js'],
        ],
        'eel-heading' => [
            'css' => ['widgets/heading/css/heading.min.css'],
        ],
        'eel-icon-box' => [
            'css' => ['widgets/icon-box/css/icon-box.min.css'],
        ],
        'eel-login-register' => [
            'css' => ['widgets/login-register/css/login-register.min.css'],
            'js'  => ['widgets/login-register/js/login-register.js'],
        ],
        'eel-navigation-menu' => [
            'css' => ['widgets/navigation-menu/css/navigation-menu.min.css'],
            'js'  => [
                'widgets/navigation-menu/js/navigation-menu.min.js',
                'widgets/navigation-menu/js/eel-sticky-header.js',
            ],
        ],
        'eel-offcanvas' => [
            'css' => ['widgets/offcanvas/css/offcanvas.min.css'],
            'js'  => ['widgets/offcanvas/js/offcanvas.js'],
        ],
        'eel-page-title' => [
            'css' => ['widgets/page-title/css/page-title.min.css'],
        ],
        'eel-post-author-info' => [
            'css' => ['widgets/post-author/css/post-author.min.css'],
        ],
        'eel-post-comments' => [
            'css' => ['widgets/post-comments/css/post-comments.min.css'],
        ],
        'eel-post-content' => [
            'css' => ['widgets/post-content/css/post-content.min.css'],
        ],
        'eel-post-meta' => [
            'css' => ['widgets/post-meta/css/post-meta.min.css'],
        ],
        'eel-post-pagination' => [
            'css' => ['widgets/post-pagination/css/post-pagination.min.css'],
        ],
        'eel-post-tags' => [
            'css' => ['widgets/post-tag/css/post-tag.min.css'],
        ],
        'eel-post-title' => [
            'css' => ['widgets/post-title/css/post-title.min.css'],
        ],
        'eel-pricing' => [
            'css' => ['widgets/pricing-table/css/pricing.min.css'],
        ],
        'eel-process' => [
            'css' => ['widgets/process-grid/css/process.min.css'],
        ],
        'eel-process-list' => [
            'css' => ['widgets/process-list/css/process-list.min.css'],
        ],
        'easyel-progress-bar' => [
            'css' => ['widgets/progress/css/progress.min.css'],
        ],
        'eel-scroll-to-top' => [
            'css' => ['widgets/scroll-to-top/css/scroll.min.css'],
            'js'  => ['widgets/scroll-to-top/js/scroll.js'],
        ],
        'eel-search' => [
            'css' => ['widgets/search/css/search.min.css'],
            'js'  => ['widgets/search/js/search.js'],
        ],
        'eel-service-list' => [
            'css' => ['widgets/service-list/css/service-list.min.css'],
        ],
        'eel-site-logo' => [
            'css' => ['widgets/site-logo/css/logo.min.css'],
        ],
        'eel-social-icon' => [
            'css' => ['widgets/social-icon/css/social.min.css'],
        ],
        'eel-social-share' => [
            'css' => ['widgets/social-share/css/social-share.min.css'],
        ],
        'eel-tab' => [
            'css' => ['widgets/tab/css/tab.min.css'],
            'js'  => ['widgets/tab/js/tab.js'],
        ],
        'eel-table' => [
            'css' => ['widgets/table/css/table.min.css'],
            'js'  => ['widgets/table/js/table.js'],
        ],
        'eel-team-grid' => [
            'css' => ['widgets/team-grid/css/team-grid.min.css'],
            'js'  => ['widgets/team-grid/js/team.js'],
        ],
        'eel-testimonials' => [
            'css' => ['widgets/testimonials-grid/css/testimonials.min.css'],
            'js'  => ['widgets/testimonials-grid/js/testimonial.js'],
        ],
        'eel-video-popup' => [
            'css' => ['widgets/video/css/video.min.css'],
        ],
    ];

    foreach ( $widgets_assets as $widget => $assets ) {

        if ( ! easyel_page_has_widget( $widget ) ) continue;

        if ( ! empty( $assets['css'] ) ) {
            foreach ( $assets['css'] as $css ) {
                $path = EASYELEMENTS_DIR_PATH . $css;
                if ( file_exists( $path ) ) {
                    wp_enqueue_style(
                        $widget . '-style',
                        EASYELEMENTS_DIR_URL . $css,
                        [],
                        filemtime( $path )
                    );
                }
            }
        }

        if ( ! empty( $assets['js'] ) ) {
            foreach ( $assets['js'] as $js ) {
                $path = EASYELEMENTS_DIR_PATH . $js;
                if ( file_exists( $path ) ) {
                    wp_enqueue_script(
                        $widget . '-script',
                        EASYELEMENTS_DIR_URL . $js,
                        ['jquery'],
                        filemtime( $path ),
                        true
                    );
                }
            }
        }
    }
}
add_action( 'elementor/frontend/before_enqueue_styles', 'easyel_enqueue_widget_assets' );



/**
 * ------------------------------------------------------------
 * Add defer attribute
 * ------------------------------------------------------------
 */
function easyel_add_defer_attribute_free( $tag, $handle ) {

    $defer_handles = [
        'swiper',
        'jarallax',
        'eel-custom-js',
        'easy-wrapper-link',
        'eel-countdown-script',
        'eel-counter-script',
        'eel-faq-accordion-script',
        'eel-gallery-script',
        'eel-login-register-script',
        'eel-navigation-menu-script',
        'eel-offcanvas-script',
        'eel-scroll-to-top-script',
        'eel-search-script',
        'eel-tab-script',
        'eel-table-script',
        'eel-team-grid-script',
        'eel-testimonials-script',
    ];

    if ( in_array( $handle, $defer_handles, true ) ) {
        return str_replace( ' src', ' defer src', $tag );
    }

    return $tag;
}
add_filter( 'script_loader_tag', 'easyel_add_defer_attribute_free', 10, 2 );
