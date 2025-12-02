<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'easyel_enable_svg_upload' ) ) {
    function easyel_enable_svg_upload( $mimes ) {
        $mimes['svg']  = 'image/svg+xml';
        $mimes['svgz'] = 'image/svg+xml';
        return $mimes;
    }
    add_filter( 'upload_mimes', 'easyel_enable_svg_upload' );
}

if ( ! function_exists( 'easyel_fix_svg_filetype' ) ) {
    function easyel_fix_svg_filetype( $data, $file, $filename, $mimes ) {
        $ext = pathinfo( $filename, PATHINFO_EXTENSION );
        if ( strtolower( $ext ) === 'svg' || strtolower( $ext ) === 'svgz' ) {
            $data['ext']  = 'svg';
            $data['type'] = 'image/svg+xml';
        }
        return $data;
    }
    add_filter( 'wp_check_filetype_and_ext', 'easyel_fix_svg_filetype', 10, 4 );
}

if ( ! function_exists( 'easyel_handle_sideload_svg' ) ) {
    function easyel_handle_sideload_svg( $file ) {
        $ext = pathinfo( $file['name'], PATHINFO_EXTENSION );
        if ( strtolower( $ext ) === 'svg' || strtolower( $ext ) === 'svgz' ) {
            $file['type'] = 'image/svg+xml';
        }
        return $file;
    }

    add_filter( 'wp_handle_sideload_prefilter', 'easyel_handle_sideload_svg' );
}

if ( ! function_exists( 'easyel_get_cf7_forms' ) ) {
    /**
     * Get a list of all CF7 forms
     *
     * @return array
     */
    function easyel_get_cf7_forms() {
        $forms = get_posts( [
            'post_type'      => 'wpcf7_contact_form',
            'post_status'    => 'publish',
            'posts_per_page' => -1,
            'orderby'        => 'title',
            'order'          => 'ASC',
        ] );

        if ( ! empty( $forms ) ) {
            return wp_list_pluck( $forms, 'post_title', 'ID' );
        }
        return [];
    }
}


// Domain Search Code
add_action('template_redirect', function(){
    // phpcs:ignore WordPress.Security.NonceVerification.Missing
	if (isset($_POST['easyel_domain_redirect'])) {
        // phpcs:ignore WordPress.Security.NonceVerification.Missing
		$domain   = isset($_POST['domain']) ? sanitize_text_field(wp_unslash($_POST['domain'])) : '';
        // phpcs:ignore WordPress.Security.NonceVerification.Missing
        $base_url = isset($_POST['base_url']) ? esc_url_raw( wp_unslash($_POST['base_url'] ) ) : '';

        if ( !empty($domain) && !empty($base_url) && filter_var($base_url, FILTER_VALIDATE_URL) ) {
            $redirect_url = esc_url_raw($base_url . urlencode($domain));
            wp_redirect($redirect_url);
            exit;
        }
	}
});

function easyel_get_extension_fields() {
    $fields = [
        'enable_cursor' => [
            'label'   => __('Magic Cursor', 'easy-elements'),
            'icon'        => EASYELEMENTS_DIR_URL . 'admin/icons/extension/magic-cursor.svg',
            'is_pro'  => true,
            'group' => 'GSAP Extensions',
            'demo_url'    => 'https://wpeasyelements.com/',
        ],
        'enable_sticky_elements' => [
            'label'   => __('Sticky Elements', 'easy-elements'),
            'icon'        => EASYELEMENTS_DIR_URL . 'admin/icons/extension/sticky-elements.svg',
            'is_pro'  => true,
            'group' => 'General Extensions',
            'demo_url'    => 'https://wpeasyelements.com/',
        ],
        'enable_cursor_hover_effect' => [
            'label'   => __('Cursor Hover Effect', 'easy-elements'),
            'icon'        => EASYELEMENTS_DIR_URL . 'admin/icons/extension/cursor-hover-effect.svg',
            'is_pro'  => true,
            'group' => 'GSAP Extensions',
            'demo_url'    => 'https://wpeasyelements.com/',
        ],
        'enable_cursor_move_effect' => [
            'label'   => __('Cursor Move Effect', 'easy-elements'),
            'icon'        => EASYELEMENTS_DIR_URL . 'admin/icons/extension/cursor-move-effect.svg',
            'is_pro'  => true,
            'group' => 'GSAP Extensions',
            'demo_url'    => 'https://wpeasyelements.com/',
        ],
        'enable_scroll_trigger' => [
            'label'   => __('ScrollTrigger', 'easy-elements'),
            'icon'        => EASYELEMENTS_DIR_URL . 'admin/icons/extension/scrolltrigger.svg',
            'is_pro'  => true,
            'group' => 'GSAP Extensions',
            'demo_url'    => 'https://wpeasyelements.com/',
        ],
        'enable_parallax_image' => [
            'label'   => __('Background Parallax', 'easy-elements'),
            'icon'        => EASYELEMENTS_DIR_URL . 'admin/icons/extension/background-parallax.svg',
            'is_pro'  => true,
            'group' => 'GSAP Extensions',
            'demo_url'    => 'https://wpeasyelements.com/',
        ],
        'enable_drawsvg' => [
            'label'   => __('DrawSVG', 'easy-elements'),
            'icon'        => EASYELEMENTS_DIR_URL . 'admin/icons/extension/drawsvg.svg',
            'is_pro'  => true,
            'upcoming' => true,
            'group' => 'GSAP Extensions',
            'demo_url'    => 'https://wpeasyelements.com/',
        ],
        'enable_image_3d_effect' => [
            'label'   => __('Image 3D Effect', 'easy-elements'),
            'icon'        => EASYELEMENTS_DIR_URL . 'admin/icons/extension/image-3d-effect.svg',
            'is_pro'  => true,
            'upcoming' => true,
            'group' => 'GSAP Extensions',
            'demo_url'    => 'https://wpeasyelements.com/',
        ],

        'enable_smooth_scroller' => [
            'label'   => __('Scroll Smoother', 'easy-elements'),
            'icon'        => EASYELEMENTS_DIR_URL . 'admin/icons/extension/image-3d-effect.svg',
            'is_pro'  => true,
            'setting' => true,
            'group' => 'GSAP Extensions',
            'demo_url'    => 'https://wpeasyelements.com/extensions/scroll-smoother/',
            'docx_url'    => 'https://wpeasyelements.com/extensions/docs/scroll-smoother/',
        ],
        
        'enable_wrapper_link' => [
            'label'   => __('Wrapper Link', 'easy-elements'),
            'icon'        => EASYELEMENTS_DIR_URL . 'admin/icons/extension/wrapper-link.svg',
            'is_pro'  => false,
            'group' => 'General Extensions',
            'demo_url'    => 'https://wpeasyelements.com/extensions/wrapper-link/',
            'docx_url'    => 'https://wpeasyelements.com/extensions/wrapper-link/',
        ],

        'enable_post_duplicator' => [
            'label'   => __('Duplicator', 'easy-elements'),
            'icon'        => EASYELEMENTS_DIR_URL . 'admin/icons/extension/duplicator.svg',
            'is_pro'  => false,
            'group' => 'General Extensions',
            'demo_url'    => 'https://wpeasyelements.com/docs/post-page-duplicate/',
            'docx_url'    => 'https://wpeasyelements.com/docs/post-page-duplicate/',
        ],

        'enable_postpage_export' => [
            'label'   => __('Easy Export', 'easy-elements'),
            'icon'        => EASYELEMENTS_DIR_URL . 'admin/icons/extension/duplicator.svg',
            'is_pro'  => false,
            'group' => 'General Extensions',
            'demo_url'    => 'https://wpeasyelements.com/extensions/docs/easy-export/',
            'docx_url'    => 'https://wpeasyelements.com/extensions/docs/easy-export/',
        ],

        'enable_visibility_control' => [
            'label'   => __('Visibility Control', 'easy-elements'),
            'icon'        => EASYELEMENTS_DIR_URL . 'admin/icons/extension/visibility-control.svg',
            'is_pro'  => true,
            'group' => 'General Extensions',
            'demo_url'    => 'https://wpeasyelements.com/',
        ],
        'enable_dynamic_content' => [
            'label'   => __('Dynamic Content', 'easy-elements'),
            'icon'        => EASYELEMENTS_DIR_URL . 'admin/icons/extension/dynamic-content.svg',
            'is_pro'  => true,
            'group' => 'General Extensions',
            'demo_url'    => 'https://wpeasyelements.com/',
        ],
        'enable_live_copy_paste' => [
            'label'   => __('Live Copy Paste', 'easy-elements'),
            'icon'        => EASYELEMENTS_DIR_URL . 'admin/icons/extension/live-copy.svg',
            'is_pro'  => true,
            'group' => 'General Extensions',
            'demo_url'    => 'https://wpeasyelements.com/',
        ],
        'enable_easy_custom_css' => [
            'label'   => __('Custom CSS', 'easy-elements'),
            'icon'        => EASYELEMENTS_DIR_URL . 'admin/icons/extension/easy-custom-css.svg',
            'is_pro'  => true,
            'group' => 'General Extensions',
            'demo_url'    => 'https://wpeasyelements.com/',
        ],
        'enable_global_badge' => [
            'label'   => __('Global Badge', 'easy-elements'),
            'icon'        => EASYELEMENTS_DIR_URL . 'admin/icons/extension/live-copy.svg',
            'is_pro'  => true,
            'group' => 'General Extensions',
            'demo_url'    => 'https://wpeasyelements.com/extensions/docs/global-badge/',
            'docx_url'    => 'https://wpeasyelements.com/extensions/docs/lobal-badge/',
        ],
        
    ];

    return apply_filters('easyel_extension_fields', $fields);
}

function sanitize_conditions_array( $conditions ) {
    if ( ! is_array( $conditions ) ) {
        return [];
    }

    $sanitized = [];
    foreach ( $conditions as $cond ) {
        if ( ! is_array( $cond ) ) continue;

        $sanitized[] = [
            'include' => isset($cond['include']) ? sanitize_text_field($cond['include']) : 'include',
            'main'    => isset($cond['main']) ? sanitize_text_field($cond['main']) : '',
            'sub'     => isset($cond['sub']) ? sanitize_text_field($cond['sub']) : '',
        ];
    }

    return $sanitized;
}

/**
 * Safely decode JSON or return array as-is
 */
function safe_json_decode( $data ) {
    if ( is_string($data) ) {
        $decoded = json_decode($data, true);
        if ( json_last_error() === JSON_ERROR_NONE && is_array($decoded) ) {
            return $decoded;
        }
        return []; 
    } elseif ( is_array($data) ) {
        return $data; 
    } else {
        return []; 
    }
}

class Easy_Widget_Injection {
    public static function init() {
        add_filter( 'elementor/controls/animations/additional_animations', [ __CLASS__, 'inject_easy_animations' ] );
    }

    public static function inject_easy_animations( $animations ) {
        $animations['Easy Animations'] = [
            'scaleIn' => __( 'Scale In', 'easy-elements' ),
        ];
        return $animations;
    }
}

// Initialize the class
Easy_Widget_Injection::init();


/**
 * Check if a specific Easy Element extension setting is enabled.
 *
 * @param string $setting_key The key of the setting to check (e.g. 'enable_sticky_elements').
 * @return bool True if enabled, false otherwise.
 */
function easy_element_is_enabled( $setting_key ) {
    if ( empty( $setting_key ) ) {
        return false;
    }

    $tab_slug = 'extensions';
    $settings = get_option( 'easy_element_' . $tab_slug, [] );

    // Sanitize and check
    $value = isset( $settings[ $setting_key ] ) ? (int) $settings[ $setting_key ] : 0;

    return ( $value === 1 );
}


function easyel_translate_hfe_template( $template_id ) {
    if ( function_exists( 'pll_get_post' ) ) {
        $translated = pll_get_post( $template_id );
        if ( $translated ) {
            $template_id = $translated;
        }
    }
    if ( has_filter( 'wpml_object_id' ) ) {
        $translated = apply_filters( 'wpml_object_id', $template_id, 'ee-elementor-hf', true );
        if ( $translated ) {
            $template_id = $translated;
        }
    }
    return $template_id;
}

add_filter( 'easyel_get_settings_type_header', 'easyel_translate_hfe_template' );
add_filter( 'easyel_get_settings_type_footer', 'easyel_translate_hfe_template' );
add_filter( 'easyel_get_settings_type_easy_topbar', 'easyel_translate_hfe_template' );
add_filter( 'easyel_get_settings_type_easy_after__header', 'easyel_translate_hfe_template' );
add_filter( 'easyel_get_settings_type_before_footer', 'easyel_translate_hfe_template' );



// Jarallax Use Background
use Elementor\Controls_Manager;
class EasyEls_Global_Jarallax {

    private static $instance = null;

    public static function instance() {
        if ( self::$instance === null ) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    public function __construct() {

        // Add controls
        add_action( 'elementor/element/container/section_background/before_section_end', [ $this, 'eel_add_jarallax_controls' ], 10, 2 );
        add_action( 'elementor/element/common/section_background/before_section_end', [ $this, 'eel_add_jarallax_controls' ], 10, 2 );
        add_action( 'elementor/element/section/section_background/before_section_end', [ $this, 'eel_add_jarallax_controls' ], 10, 2 );

        // Add render actions
        add_action( 'elementor/frontend/section/before_render', [ $this, 'easyel_jarallax_before_render' ] );
        add_action( 'elementor/frontend/column/before_render', [ $this, 'easyel_jarallax_before_render' ] );
        add_action( 'elementor/widget/before_render_content', [ $this, 'easyel_jarallax_before_render' ], 10, 1 );
        add_action( 'elementor/frontend/container/before_render', [ $this, 'easyel_jarallax_before_render' ] );

        add_action( 'elementor/section/print_template', [ $this, 'easyel_jarallax_print_template' ], 10, 2 );
        add_action( 'elementor/column/print_template', [ $this, 'easyel_jarallax_print_template' ], 10, 2 );
        add_action( 'elementor/widget/print_template', [ $this, 'easyel_jarallax_print_template' ], 10, 2 );
        add_action( 'elementor/container/print_template', [ $this, 'easyel_jarallax_print_template' ], 10, 2 );

    }

    // Controls function
    
    public function eel_add_jarallax_controls( $element, $args ) {
        $element->add_control(
			'easy_jarallax_switcher',
			[
				'label' => esc_html__( 'Enable Jarallax', 'easy-elements' ),
				'type' => \Elementor\Controls_Manager::SWITCHER,
				'label_on' => esc_html__( 'Show', 'easy-elements' ),
				'label_off' => esc_html__( 'Hide', 'easy-elements' ),
				'return_value' => 'yes',
				'default' => 'no',
                'prefix_class' => 'easy-enable-jarallax-',
				'render_type'  => 'template',
			]
		);

        $element->add_control(
            'eel_jarallax_bg',
            [
                'label' => __( 'Jarallax Background Image', 'easy-elements' ),
                'type'  => Controls_Manager::MEDIA,
                'default' => [
                    'url' => '',
                ],
                'condition' => [
                    'easy_jarallax_switcher' => 'yes',
                ],
            ]
        );       

        $element->add_control(
            'eel_jarallax_speed',
            [
                'label' => __( 'Parallax Speed', 'easy-elements' ),
                'type'  => Controls_Manager::SLIDER,
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 1,
                        'step' => 0.1,
                    ],
                ],
                'default' => [
                    'size' => 0.5,
                ],
                'condition' => [
                    'eel_jarallax_bg[url]!' => '',
                    'easy_jarallax_switcher' => 'yes',
                ],
            ]
        );
    }

    public function easyel_jarallax_print_template( $template, $element ) {

        $before_template = $template;
        ob_start();
        ?>
        <#
            // Get settings directly from the widget
            var bg  = settings.eel_jarallax_bg ? settings.eel_jarallax_bg.url : '';
            var spd = settings.eel_jarallax_speed ? settings.eel_jarallax_speed.size : 0.5;

            if ( bg ) {

                // Add wrapper attributes including jarallax data
                view.addRenderAttribute( 'jarallax_data', {
                    'id': 'eele-jarallax-data-' + view.getID(),
                    'class': 'eele-has-jarallax',
                    'data-jarallax-bg': bg,
                    'data-jarallax-speed': spd
                } );
        #>
                <div {{{ view.getRenderAttributeString( 'jarallax_data' ) }}}></div>
        <#
            }
        #>
        <?php
        $jarallax_content = ob_get_clean();

        return $jarallax_content . $before_template;
    }

    public function easyel_jarallax_before_render( $element ) {

    $settings = $element->get_settings_for_display();

        if ( empty( $settings['eel_jarallax_bg']['url'] ) ) {
            return;
        }

        $bg  = $settings['eel_jarallax_bg']['url'];
        $spd = ! empty( $settings['eel_jarallax_speed']['size'] ) ? $settings['eel_jarallax_speed']['size'] : 0.5;

        // Add the wrapper class
        $element->add_render_attribute( '_wrapper', 'class', 'eele-has-jarallax' );

        // Add custom data attributes to the wrapper
        $element->add_render_attribute( '_wrapper', 'data-jarallax-bg', esc_url($bg) );
        $element->add_render_attribute( '_wrapper', 'data-jarallax-speed', esc_attr($spd) );
    }
}

// Initialize
EasyEls_Global_Jarallax::instance();
