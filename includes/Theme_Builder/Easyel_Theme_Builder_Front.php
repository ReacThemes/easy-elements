<?php
namespace Easyel\EasyElements\Theme_Builder;
defined('ABSPATH') || exit;

class Easyel_Theme_Builder_Front {

    const CPT = 'easy_theme_builder';

    public static $instance = null;

    public static function get_instance() {
        if ( null === self::$instance ) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    public function __construct() {
        $this->init_hooks();
    }

    public function init_hooks() {
        add_filter('template_include', [$this, 'easyel_load_templates'], 999 );
        add_action('easyel_builder_archive_content', [$this, 'easyel_archive_content_elementor'], 999 );
        add_action('easyel_builder_singular_content', [$this, 'easyel_singular_content_elementor'], 999 );
        add_filter( 'body_class', [ $this, 'easyel_body_class' ] );

    }

    public function easyel_load_templates( $template ) {
        if (!class_exists('\Elementor\Plugin')) return $template;
        if ( is_embed() ) return $template;

        
        $template_id = $this->easyel_match_template();

        if ( $template_id ) {
            $page_template = get_page_template_slug( $template_id );

            if ( is_404() ) {
                return EASYELEMENTS_DIR_PATH . 'includes/Theme_Builder/elementor-canvas/archive.php';
            }

            if ( is_singular() || is_front_page() || is_singular('easy_theme_builder') ) {

                    
                if ( 'elementor_canvas' === $page_template ) {
                    return EASYELEMENTS_DIR_PATH . 'includes/Theme_Builder/elementor-canvas/single-canvas.php';
                } else {
                   
                    return EASYELEMENTS_DIR_PATH . 'includes/Theme_Builder/elementor-canvas/single.php';
                }
            }
            elseif ( is_archive() || is_search() || is_home() || is_date() || is_author() ) {
                if ( 'elementor_canvas' === $page_template ) {
                    return EASYELEMENTS_DIR_PATH . 'includes/Theme_Builder/elementor-canvas/archive-canvas.php';
                } else {
                    return EASYELEMENTS_DIR_PATH . 'includes/Theme_Builder/elementor-canvas/archive.php';
                }
            }
        }

        return $template;
    }

    /**
     * Template Condition Match System
     */

    public function easyel_match_template() {
        $templates = get_posts([
            'post_type'   => self::CPT,
            'post_status' => 'publish',
            'numberposts' => -1,
        ]);

        foreach ( $templates as $tmpl ) {
            $template_type = get_post_meta( $tmpl->ID, 'easyel_template_type', true );
            $conditions    = get_post_meta($tmpl->ID, 'easyel_conditions', true );

            // safe decode
            $conditions = safe_json_decode($conditions);

            foreach ( $conditions as $key => $cond ) {
                if ( ! is_array($cond) ) {
                    $conditions[$key] = [
                        'include' => 'include',
                        'main'    => '',
                        'sub'     => '',
                        'child_sub'     => '',
                    ];
                } else {
                    $conditions[$key]['include'] = $cond['include'] ?? 'include';
                    $conditions[$key]['main']    = $cond['main'] ?? '';
                    $conditions[$key]['sub']     = $cond['sub'] ?? '';
                    $conditions[$key]['child_sub']     = $cond['child_sub'] ?? '';
                }
            }

            if ( $this->check_conditions( $template_type, $conditions ) ) {
                return $tmpl->ID; 
            }
        }

        return false;
    }

    public function check_conditions( $type, $conditions ) {

        $pro_version = easyel_get_pro_clean_version();

        if (
            $pro_version &&
            version_compare( $pro_version, '1.0.8', '>=' )
        ) {

            if ( did_action( 'plugins_loaded' ) && class_exists( '\EasyElements_Elementor\Pro\ThemeBuilder\ThemeBuilderPro' ) ) {

                $instance = \EasyElements_Elementor\Pro\ThemeBuilder\ThemeBuilderPro::get_instance();

                if ( $instance && method_exists( $instance, 'check_conditions_pro' ) ) {
                   return $instance->check_conditions_pro( $type, $conditions );
                }
            }
                            
        } else {
            if ( did_action( 'plugins_loaded' ) && class_exists( '\EasyEL_Free_Pro_Unlock' ) ) {

                $instance = \EasyEL_Free_Pro_Unlock::instance();

                if ( $instance && method_exists( $instance, 'check_conditions_pro' ) ) {
                    
                    return $instance->check_conditions_pro( $type, $conditions );
                }
            }
        }

        foreach ( $conditions as $cond ) {
            $main = $cond['main'] ?? '';
            $sub  = $cond['sub'] ?? $main;

            if ( ($cond['include'] ?? 'include') !== 'include' ) continue;

            // Only allow "all archive" and "all singular"
            if ( ( $type === 'archive' && $sub === 'index' ) ) {

                if ( class_exists('WooCommerce') && ( is_shop() || is_product_category() || is_product_tag() || is_product_taxonomy() ) ) {
                    return false;
                } else {
                    if ( is_home() || is_archive() || is_search() || is_date() || is_author() ) {
                        return true;
                    }
                }
            }

            if ( ( $type === 'single' && $sub === 'all' ) ) {
                if ( class_exists('WooCommerce') && (
                    is_singular('product') || 
                    is_cart() || 
                    is_checkout() || 
                    is_account_page()
                ) ) {
                    return false;
                } {
                    if ( is_singular() || is_front_page() || is_404() ) {
                        return true;
                    }
                }
            }
        }

        return false;
    }

    public function get_builder_content_for_display( $post_id ) {
        if ( empty( $post_id ) || ! get_post_status( $post_id ) ) return ''; 
        if ( ! did_action('elementor/loaded') || ! class_exists('Elementor\Plugin') ) return ''; 

        $elementor = \Elementor\Plugin::instance();
        if ( 'elementor_library' !== get_post_type( $post_id ) && self::CPT !== get_post_type($post_id) ) {
            return '';
        }

        return $elementor->frontend->get_builder_content_for_display( $post_id, true );
    }

    public function easyel_archive_content_elementor( $query = null ) {
        $template_id = $this->easyel_match_template();
        if ( $template_id ) {
            // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Safe because output is intended HTML.
            echo $this->get_builder_content_for_display( $template_id ); 
        } else {
            the_content();
        }
    }

    public function easyel_singular_content_elementor( $post_id = null ) {

        if ( ! $post_id ) {
            global $post;
            if ( ! $post ) {
                return;
            }
            $post_id = $post->ID;
        }

        $is_built_with_elementor = \Elementor\Plugin::$instance->db
            ->is_built_with_elementor( $post_id );

        $template_id = $this->easyel_match_template();

        /**
         *  Filters
         */
        $builder_position = apply_filters(
            'easyel_builder_content_position',
            'before' 
        );

        $enable_builder_on_elementor = apply_filters(
            'easyel_enable_builder_on_elementor_page',
            false 
        );

        $enable_builder_on_elementor = true;

        if ( $is_built_with_elementor && ! $enable_builder_on_elementor ) {
            the_content();
            return;
        }

        if ( $template_id && 'before' === $builder_position ) {
            // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
            echo \Elementor\Plugin::instance()
                ->frontend
                ->get_builder_content_for_display( $template_id );
        }

        if ( $template_id && 'after' === $builder_position ) {
            // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
            echo \Elementor\Plugin::instance()
                ->frontend
                ->get_builder_content_for_display( $template_id );
        }
    }


    public function easyel_body_class( $classes ) {
       
        if ( ! class_exists('\Elementor\Plugin') ) return $classes;

        $template_id = $this->easyel_match_template();

        if ( $template_id ) {
            $template_type = get_post_meta( $template_id, 'easyel_template_type', true );

            if ( $template_type === 'archive' && ( is_archive() || is_search() || is_home() || is_date() || is_author() ) ) {
                $classes[] = 'elementor-archive-template';
            }

            if ( $template_type === 'single' && ( is_singular() || is_front_page() || is_404() ) ) {
                $classes[] = 'elementor-single-template';
            }
        }

        return $classes;
    }

}