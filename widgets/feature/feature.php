<?php
use Elementor\Widget_Base;
use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;
use Elementor\Group_Control_Background;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class Easyel_Feature_Widget extends Widget_Base {
    public function get_style_depends() {
	    $handle = 'eel-feature-style';
	    $css_path = plugin_dir_path( __FILE__ ) . 'css/feature.css';
	    
	    if ( get_option( 'easyel_elements_minify_css', '0' ) === '1' && class_exists( 'Easyel_Elements_CSS_Loader_Helper' ) ) {
	        Easyel_Elements_CSS_Loader_Helper::easyel_elements_load_minified_inline_css( $handle, $css_path );
	        return [ $handle ];
	    }
	    
	    if ( ! wp_style_is( $handle, 'registered' ) && file_exists( $css_path ) ) {
	        wp_register_style( $handle, plugins_url( 'css/feature.css', __FILE__ ), [], defined( 'WP_DEBUG' ) && WP_DEBUG ? filemtime( $css_path ) : '1.0.0' );
	    }
	    return [ $handle ];
	}

    public function get_name() {
        return 'eel-feature';
    }

    public function get_title() {
        return __( 'Easy Feature', 'easy-elements' );
    }

    public function get_icon() {
        return 'easy-elements-icon';
    }

    public function get_categories() {
		return [ 'easyelements_category' ];
	}

    protected function register_controls(){
        $this->start_controls_section(
            'easy_content_section',
            [
                'label' => __( 'Content', 'easy-elements' ),
                'tab' => Controls_Manager::TAB_CONTENT,
            ]
        );

        $this->add_control(
            'easy_item_link',[
                'label' => __( 'Link', 'easy-elements' ),
                'type' => Controls_Manager::URL,
                'show_external' => true,
                'default' => [
                    'url' => '#',
                ],
            ]
        );
        $this->add_control(
            'easy_feature_image',
            [
                'label' => __( 'Feature Image', 'easy-elements' ),
                'type' => Controls_Manager::MEDIA,
                'label_block' => true,
                'default' => [
                    'url' => \Elementor\Utils::get_placeholder_image_src(),
                ],
            ]
        );
        $this->add_control(
            'easy_title',
            [
                'label' => __( 'Title', 'easy-elements' ),
                'type' => Controls_Manager::TEXT,
                'label_block' => true,
            ]
        );

        $this->add_control(
            'easy_title_tag',
            [
                'label' => __( 'Title Tag', 'easy-elements' ),
                'type' => Controls_Manager::SELECT,
                'options' => [
                    'h1' => 'H1',
                    'h2' => 'H2',
                    'h3' => 'H3',
                    'h4' => 'H4',
                    'h5' => 'H5',
                    'h6' => 'H6',
                ],
                'default' => 'h3',
            ]
        );

        $this->add_control(
          'easy_description',
          [
              'label' => __( 'Description', 'easy-elements' ),
              'type' => Controls_Manager::TEXTAREA,
              'label_block' => true,
          ]
        );

        $this->add_control(
            'easy_readmore',
            [
                'label' => __( 'Read More', 'easy-elements' ),
                'type' => Controls_Manager::TEXT,
                'label_block' => true,
            ]
        );  


        // easy feature meta

        $this->add_control(
            'easy_meta_switcher',
            [
                'label' => __( 'Show Experience', 'easy-elements' ),
                'type' => Controls_Manager::SWITCHER,
                'label_on' => __( 'Show', 'easy-elements' ),
                'label_off' => __( 'Hide', 'easy-elements' ),
                'return_value' => 'yes',
                'default' => 'yes',
            ]
        );

        $this->add_control(
            'easy_experience_year',
            [
                'label' => __( 'Experience', 'easy-elements' ),
                'type' => Controls_Manager::TEXT,
                'label_block' => true,
                'condition' => [
                    'easy_meta_switcher' => 'yes'
                ],
            ]
        );

        $this->add_control(
            'easy_experience_title',
            [
                'label' => __( 'Experience Title', 'easy-elements' ),
                'type' => Controls_Manager::TEXT,
                'label_block' => true,
                'condition' => [
                    'easy_meta_switcher' => 'yes'
                ],
            ]
        );
        $this->end_controls_section();

        $this->start_controls_section(
            'easy_style_section',
            [
                'label' => __( 'Style', 'easy-elements' ),
                'tab' => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
            'easy_item_radius',
            [
                'label' => __( 'Border Radius', 'easy-elements' ),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', '%', 'em' ],
                'selectors' => [
                    '{{WRAPPER}} .easy__feature__box' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]  
        );

        $this->add_control(
            'show_gradient',[
                'label' => __( 'Show Bottom Gradient', 'easy-elements' ),
                'type' => Controls_Manager::SWITCHER,
                'label_on' => __( 'Show', 'easy-elements' ),
                'label_off' => __( 'Hide', 'easy-elements' ),
                'return_value' => 'yes',
                'default' => 'yes',
            ]
        );

        $this->add_group_control(
            Group_Control_Background::get_type(),
            [
                'name' => 'background',
                'label' => __( 'Background', 'easy-elements' ),
                'types' => [ 'classic', 'gradient' ],
                'selector' => '{{WRAPPER}} .feature__bottom__gradient',
                'condition' => [
                    'show_gradient' => 'yes'
                ],
            ]
        );
        $this->end_controls_section();

        $this->start_controls_section(
            'easy_item_date_style_section',
            [
                'label' => __( 'Date Style', 'easy-elements' ),
                'tab' => Controls_Manager::TAB_STYLE,
                'condition' => [
                    'easy_meta_switcher' => 'yes'
                ],
            ]
        );

        $this->add_control(
            'easy_date_bg',
            [
                'label' => __( 'Background Color', 'easy-elements' ),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .easy__feature__meta__experience' => 'background: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'easy_date_color',
            [
                'label' => __( 'Big Text Color', 'easy-elements' ),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .easy__feature__meta__experience__year' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'easy_date_typography',
                'label' => __( 'Bigt Text Typography', 'easy-elements' ),
                'selector' => '{{WRAPPER}} .easy__feature__meta__experience__year',
            ]
        );

        $this->add_responsive_control(
            'easy_date_margin',
            [
                'label' => __( 'Margin', 'easy-elements' ),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', '%', 'em' ],
                'selectors' => [
                    '{{WRAPPER}} .easy__feature__meta__experience__year' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'easy_meta_title_color',
            [
                'label' => __( 'Title Color', 'easy-elements' ),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .easy__feature__meta__experience__title' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'easy_meta_title_typography',
                'label' => __( 'Title Typography', 'easy-elements' ),
                'selector' => '{{WRAPPER}} .easy__feature__meta__experience__title',
            ]
        );

        $this->end_controls_section();

$this->start_controls_section(
    'easy_meta_title_section',
    [
        'label' => __( 'Meta', 'easy-elements' ),
        'tab'   => Controls_Manager::TAB_STYLE,
    ]
);

$this->add_control(
    'easy_meta_title_top_border',
    [
        'label'     => __( 'Top Border', 'easy-elements' ),
        'type'      => Controls_Manager::COLOR,
        'default'   => '#e5e5e5',
        'selectors' => [
            '{{WRAPPER}} .easy__feature__meta__title' => 'border-top-color: {{VALUE}};',
        ]
    ]
);

$this->add_control(
    'easy_meta_title_color2',
    [
        'label'     => __( 'Title Color', 'easy-elements' ),
        'type'      => Controls_Manager::COLOR,
        'selectors' => [
            '{{WRAPPER}} .easy__feature__meta__title' => 'color: {{VALUE}};',
        ],
    ]
);

$this->add_group_control(
    Group_Control_Typography::get_type(),
    [
        'name'     => 'easy_meta_title_typography2',
        'label'    => __( 'Title Typography', 'easy-elements' ),
        'selector' => '{{WRAPPER}} .easy__feature__meta__title',
    ]
);

$this->add_control(
    'easy_meta_description_color',
    [
        'label'     => __( 'Description Color', 'easy-elements' ),
        'type'      => Controls_Manager::COLOR,
        'selectors' => [
            '{{WRAPPER}} .easy__feature__meta__description' => 'color: {{VALUE}};',
        ],
        'condition' => [
            'easy_description!' => '',
        ],
    ]
);

$this->add_group_control(
    Group_Control_Typography::get_type(),
    [
        'name'     => 'easy_meta_description_typography',
        'label'    => __( 'Typography', 'easy-elements' ),
        'selector' => '{{WRAPPER}} .easy__feature__meta__description',
        'condition' => [
            'easy_description!' => '',
        ],
    ]
);

$this->add_control(
    'easy_meta_readmore_color',
    [
        'label'     => __( 'Readmore Color', 'easy-elements' ),
        'type'      => Controls_Manager::COLOR,
        'selectors' => [
            '{{WRAPPER}} .easy__feature__meta__readmore' => 'color: {{VALUE}};',
        ],
    ]
);

$this->add_group_control(
    Group_Control_Typography::get_type(),
    [
        'name'     => 'easy_meta_readmore_typography',
        'label'    => __( 'Readmore Typography', 'easy-elements' ),
        'selector' => '{{WRAPPER}} .easy__feature__meta__readmore',
    ]
);

$this->end_controls_section();

    }

    protected function render(){
        $settings = $this->get_settings_for_display();
        $title = $settings['easy_title'];
        $description = $settings['easy_description'];
        $readmore = $settings['easy_readmore'];
        $feature_image = $settings['easy_feature_image']['url'];
        $item_link = $settings['easy_item_link']['url'];
        $experience_year = $settings['easy_experience_year'];
        $experience_title = $settings['easy_experience_title'];
        $title_tag = $settings['easy_title_tag'];
        ?>
                <a href="<?php echo esc_url($item_link); ?>" class="easy__feature__box">
                    <div class="easy__feature__box__wrapper"> 
                    <img src="<?php echo esc_url($feature_image); ?>" alt="Feature Image" class="easy__feature__image">
                    <?php if($settings['easy_meta_switcher'] == 'yes') : ?>
                        <div class="easy__feature__meta__experience">
                            <div class="easy__feature__meta__experience__year">
                                <?php echo esc_html($experience_year); ?>
                            </div>
                            <div class="easy__feature__meta__experience__title">
                                <?php echo esc_html($experience_title); ?>
                            </div>
                        </div>
                    <?php endif; ?>


                    <div class="easy__feature__meta">
                        <<?php echo esc_attr($title_tag); ?> class="easy__feature__meta__title"><?php echo esc_html($title); ?></<?php echo esc_attr($title_tag); ?>>
                        <?php if($description) : ?>
                        <div class="easy__feature__meta__description">
                            <p><?php echo esc_html($description); ?></p>
                        </div>
                        <?php endif; ?>

                        <div class="easy__feature__meta__readmore">
                            <?php echo esc_html($readmore); ?>
                        </div>
                    </div>
                    <?php if($settings['show_gradient'] == 'yes') : ?>
                        <div class="feature__bottom__gradient">
                        </div>
                    <?php endif; ?>
                </div>
                </a>
        <?php
    }

}