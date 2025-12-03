<?php
use Elementor\Utils;
use Elementor\Controls_Manager;
use Elementor\Responsive_Control;

defined( 'ABSPATH' ) || die();
class Easyel_Feature_List__Widget extends \Elementor\Widget_Base {

    public function get_style_depends() {
        $handle = 'eel-feature-list-style';
        $css_path = plugin_dir_path( __FILE__ ) . 'css/feature-list.css';
        
        if ( ! wp_style_is( $handle, 'registered' ) && file_exists( $css_path ) ) {
            wp_register_style( $handle, plugins_url( 'css/feature-list.css', __FILE__ ), [], defined( 'WP_DEBUG' ) && WP_DEBUG ? filemtime( $css_path ) : EASYELEMENTS_VER );
        }
        return [ $handle ];
    }

    public function get_name() {
        return 'eel-feature-list';
    }

    public function get_title() {
        return esc_html__( 'Feature List', 'easy-elements' );
    }

    public function get_icon() {
        return 'easyicon easyelIcon-service-list';
    }

    public function get_categories() {
        return [ 'easyelements_category' ];
    }

    public function get_keywords() {
        return [ 'feature', 'list', 'icon', 'icon-box', 'text' ];
    }

    protected function register_controls() {

        $this->start_controls_section(
            'section_feature_list',
            [
                'label' => esc_html__( 'Feature Settings', 'easy-elements' ),
                'tab' => Controls_Manager::TAB_CONTENT,
            ]
        );        

        $repeater = new \Elementor\Repeater();

        // Icon Type
        $repeater->add_control(
            'icon_type',
            [
                'label' => esc_html__( 'Select Type', 'easy-elements' ),
                'type' => \Elementor\Controls_Manager::SELECT,
                'options' => [
                    'icon'   => esc_html__( 'Icon', 'easy-elements' ),
                    'number' => esc_html__( 'Number', 'easy-elements' ),
                ],
                'default' => 'icon',
                'label_block' => true,
            ]
        );

        // Icon
        $repeater->add_control(
            'fea_list_icon',
            [
                'label' => esc_html__( 'Icon', 'easy-elements' ),
                'type' => \Elementor\Controls_Manager::ICONS,
                'label_block' => true,
                'default' => [
                    'value' => 'fas fa-star',
                    'library' => 'fa-solid',
                ],
                'condition' => [
                    'icon_type' => 'icon',
                ],
            ]
        );

        // Number
        $repeater->add_control(
            'fea_list_number_title',
            [
                'label' => esc_html__( 'Number', 'easy-elements' ),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => esc_html__( '01', 'easy-elements' ),
                'condition' => [
                    'icon_type' => 'number',
                ],
                'label_block' => true,
            ]
        );

        // Title
        $repeater->add_control(
            'fea_list_title',
            [
                'label' => esc_html__( 'Title', 'easy-elements' ),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => esc_html__( 'Easy Elements', 'easy-elements' ),
                'label_block' => true,
            ]
        );

        // Description
        $repeater->add_control(
            'fea_list_desc',
            [
                'label' => esc_html__( 'Description', 'easy-elements' ),
                'type' => \Elementor\Controls_Manager::TEXTAREA,
                'default' => esc_html__( 'Feature description goes here...', 'easy-elements' ),
                'label_block' => true,
            ]
        );

        // Add Repeater to widget
        $this->add_control(
            'features_list',
            [
                'label' => esc_html__( 'Feature Items', 'easy-elements' ),
                'type' => \Elementor\Controls_Manager::REPEATER,
                'fields' => $repeater->get_controls(),
                'default' => [
                    [
                        'icon_type'             => 'icon',
                        'fea_list_icon'      => [ 'value' => 'fas fa-clock', 'library' => 'fa-solid' ],
                        'fea_list_title'     => 'Lightning Fast',
                        'fea_list_desc'      => 'Your site loads in seconds with our highly optimized structure.',
                    ],
                    [
                        'icon_type'          => 'icon',
                        'fea_list_icon'      => [ 'value' => 'far fa-clone', 'library' => 'fa-solid' ],
                        'fea_list_title'     => 'Smart & Flexible',
                        'fea_list_desc'      => 'Build exactly what you envision with powerful styling controls.',
                    ],
                    [
                        'icon_type'          => 'icon',
                        'fea_list_icon'      => [ 'value' => 'fas fa-star', 'library' => 'fa-solid' ],
                        'fea_list_title'     => 'Reliable Support',
                        'fea_list_desc'      => 'Our expert team is always ready to assist you with quick, friendly.',
                    ]
                ],
                'title_field' => '{{{ fea_list_title }}}',
            ]
        );           
            
        $this->end_controls_section();
    }

    protected function render() {
    $settings = $this->get_settings_for_display();

    if ( empty( $settings['features_list'] ) ) {
        return;
    }

    echo '<div class="eel-fea-list-wrapper">';

    foreach ( $settings['features_list'] as $item ) {

        echo '<div class="eel-fea-list">';

        // ICON / NUMBER WRAPPER
        echo '<div class="eel-fea-list-icon">';

        // ICON
        if ( $item['icon_type'] === 'icon' && !empty($item['fea_list_icon']['value']) ) {
            \Elementor\Icons_Manager::render_icon(
                $item['fea_list_icon'],
                ['aria-hidden' => 'true']
            );
        }

        // NUMBER
        if ( $item['icon_type'] === 'number' && !empty($item['fea_list_number_title']) ) {
            echo '<span class="eel-fea-list-number">' . esc_html($item['fea_list_number_title']) . '</span>';
        }

        echo '</div>'; // icon end

        // TEXT WRAPPER
        echo '<div class="eel-fea-list-info">';

        if ( !empty($item['fea_list_title']) ) {
            echo '<h3 class="eel-fea-list-title">' . esc_html($item['fea_list_title']) . '</h3>';
        }

        if ( !empty($item['fea_list_desc']) ) {
            echo '<p class="eel-fea-list-desc">' . esc_html($item['fea_list_desc']) . '</p>';
        }

        echo '</div>'; // info end

        echo '</div>'; // single item end
    }

    echo '</div>'; // wrapper end
}

} ?>