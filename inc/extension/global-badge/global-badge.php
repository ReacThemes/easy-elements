<?php
use Elementor\Controls_Manager;
use Elementor\Control_Media;
use Elementor\Core\Kits\Documents\Tabs\Global_Typography;
use Elementor\Group_Control_Background;
use Elementor\Group_Control_Border;
use Elementor\Group_Control_Box_Shadow;
use Elementor\Group_Control_Text_Shadow;
use Elementor\Group_Control_Typography;

defined( 'ABSPATH' ) || die();

class Easy_Global_Badge {

	private static $instance = null;

	public static function instance() {
			if ( self::$instance === null ) {
				self::$instance = new self();
			}
			return self::$instance;
		}

	public function __construct() {

		add_action( 'elementor/element/section/section_layout/after_section_end', [ $this, 'register_controls' ], 10 );
		add_action( 'elementor/element/column/section_advanced/after_section_end', [ $this, 'register_controls' ], 10 );
		add_action( 'elementor/element/common/_section_style/after_section_end', [ $this, 'register_controls' ], 10 );


		add_action( 'elementor/element/container/section_layout/after_section_end', array( $this, 'register_controls' ), 10 );
			
	}

    public function register_controls( $element ) {
        $tab = Controls_Manager::TAB_LAYOUT;

        if ( in_array( $element->get_name(), [ 'common', 'common-optimized' ] ) ) {
            $tab = Controls_Manager::TAB_CONTENT;
        }

        $element->start_controls_section(
			'easyea_badge_global',
			array(
				'label' =>  EASY_EXTENSION_BADGE . __( 'Easy Global Badge', 'easy-elements'  ),
				'tab'   => $tab,
			)
		);

        $element->add_control(
			'easy_global_badge_switcher',
			[
				'label' => esc_html__( 'Enable Global Badge', 'easy-elements' ),
				'type' => \Elementor\Controls_Manager::SWITCHER,
				'label_on' => esc_html__( 'Show', 'easy-elements' ),
				'label_off' => esc_html__( 'Hide', 'easy-elements' ),
				'return_value' => 'yes',
				'default' => 'no',
			]
		);

        $element->add_control(
			'badge_text',
			[
				'label' => esc_html__( 'Badge Text', 'easy-elements' ),
				'type' => \Elementor\Controls_Manager::TEXT,
				'default' => esc_html__( 'New', 'easy-elements' ),
                'dynamic'     => [ 'active' => true ],
				'label_block' => true,
                'condition' => ['easy_global_badge_switcher' => 'yes']
			]
		);

        $element->add_control(
			'easy_global_badge_style',
			[
				'label' => esc_html__( 'Badge Style', 'easy-elements' ),
				'type' => \Elementor\Controls_Manager::SELECT,
				'default' => 'stripe',
				'options' => [
					'stripe' => esc_html__( 'stripe', 'easy-elements' ),
					'flag'  => esc_html__( 'flag', 'easy-elements' ),
					'triangle' => esc_html__( 'Triangle', 'easy-elements' ),
					'circle' => esc_html__( 'circle', 'easy-elements' ),
					'bookmark' => esc_html__( 'bookmark', 'easy-elements' ),
					'custom' => esc_html__( 'custom Layout', 'easy-elements' ),
                ],
                'condition' => ['easy_global_badge_switcher' => 'yes']
			]
		);

        $element->add_control(
			'easy_icon_type',
			[
				'label' => esc_html__( 'Icon Type', 'easy-elements' ),
				'type' => \Elementor\Controls_Manager::SELECT,
				'default' => 'none',
				'options' => [
					'none' => esc_html__( 'None', 'easy-elements' ),
					'icon'  => esc_html__( 'Icon', 'easy-elements' ),
					'image' => esc_html__( 'Image', 'easy-elements' ),
					'lottie' => esc_html__( 'Lottie', 'easy-elements' ),
                ],
                'condition' => ['easy_global_badge_switcher' => 'yes']
			]
		);

        $element->add_control(
			'easy_global_badge_icon',
			[
				'label'     => __( 'Choose Icon', 'easy-elements' ),
				'type'      => Controls_Manager::ICONS,
				'default'   => [
					'value'   => 'fas fa-rocket',
					'library' => 'fa-solid',
				],
				'condition' => [
					'easy_global_badge_switcher'  => 'yes',
					'easy_icon_type' => 'icon',
				],
			]
		);

		$element->add_control(
			'easy_global_badge_image',
			[
				'label'     => __( 'Choose Image', 'easy-elements' ),
				'type'      => Controls_Manager::MEDIA,
				'condition' => [
					'easy_global_badge_switcher'  => 'yes',
					'easy_icon_type' => 'image',

				],
			]
		);

		$element->add_control(
			'easy_global_badge_lottie_url',
			[
				'label'       => __( 'Animation JSON URL', 'easy-elements' ),
				'type'        => Controls_Manager::TEXT,
				'dynamic'     => [ 'active' => true ],
				'description' => 'Use a JSON link from <a href="https://lottiefiles.com/" target="_blank">this site</a>.',
				'label_block' => true,
				'condition'   => [
					'easy_global_badge_switcher'  => 'yes',
					'easy_icon_type' => 'lottie',

				],
			]
		);

        $element->add_control(
			'easy_enable_clip_path',
			[
				'label'       => __( 'Enable Clip Path', 'easy-elements' ),
				'type'        => Controls_Manager::SWITCHER,
				'render_type' => 'template',
				'condition'   => [
					'easy_global_badge_switcher' => 'yes',
					'easy_global_badge_style'     => 'custom',
				],
			]
		);

        $element->add_control(
			'easy_dynamic_clip_path',
			[
				'label'          => __( 'Clip Path Value', 'easy-elements' ),
				'type'           => Controls_Manager::TEXTAREA,
				'description'    => 'Enter a CSS clip-path value. You can use any online clip-path generator for help.',
				'placeholder'    => __( 'Paste your Path code here. EX: polygon(50% 0%, 0% 10%, 100% 100%)', 'easy-elements' ),
				'label_block'    => true,
				'condition'      => [
					'easy_global_badge_switcher'     => 'yes',
					'easy_global_badge_style'         => 'custom',
					'easy_enable_clip_path' => 'yes',
				],
				'selectors'      => [
					'{{WRAPPER}}.easy-global-badge > .easy-global-badge-wrap-{{ID}}' => 'filter:blur(.25px); clip-path: {{VALUE}}; -webkit-clip-path: {{VALUE}}; -ms-clip-path: {{VALUE}};',
				],
				'style_transfer' => true,
			]
		); 

        $element->add_control(
			'easy_floting_effect_switcher',
			[
				'label' => esc_html__( 'Floating Effect', 'easy-elements' ),
				'type' => \Elementor\Controls_Manager::SWITCHER,
				'label_on' => esc_html__( 'Show', 'easy-elements' ),
				'label_off' => esc_html__( 'Hide', 'easy-elements' ),
				'return_value' => 'yes',
				'default' => 'no',
                'condition' => ['easy_global_badge_switcher' => 'yes']
			]
		);

       // === Opacity ===
        $element->add_control(
            'easyel_opacity_toggle',
            [
                'label'              => __( 'Opacity', 'easy-elements' ),
                'type'               => \Elementor\Controls_Manager::POPOVER_TOGGLE,
                'return_value'       => 'yes',
                'frontend_available' => true,
                'condition' => ['easy_floting_effect_switcher' => 'yes']
            ]
        );

        $element->start_popover();

        $element->add_control(
            'easyel_opacity_value',
            [
                'label'     => __( 'Value', 'easy-elements' ),
                'type'           => Controls_Manager::SLIDER,
				'default'        => [
					'sizes' => [
						'start' => 0,
						'end'   => 50,
					],
					'unit'  => '%',
				],
				'labels'         => [
					__( 'From', 'easy-elements' ),
					__( 'To', 'easy-elements' ),
				],
				'scales'         => 1,
				'handles'        => 'range',
                'condition' => [
                    'easyel_opacity_toggle' => 'yes',
                ],
                'style_transfer' => true,
                'condition' => ['easy_floting_effect_switcher' => 'yes']
            ]
        );

        $element->add_control(
            'easyel_opacity_speed',
            [
                'label'     => __( 'Speed', 'easy-elements' ),
               'type'           => Controls_Manager::SLIDER,
				'range'          => [
					'px' => [
						'min'  => 0,
						'max'  => 10,
						'step' => 0.1,
					],
				],
				'default'        => [
					'size' => 1,
				],
                'condition' => [
                    'easyel_opacity_toggle' => 'yes',
                ],
                'style_transfer' => true,
                'condition' => ['easy_floting_effect_switcher' => 'yes']
            ]
        );

        $element->end_popover();


        // === Blur ===
        $element->add_control(
            'easyel_blur_toggle',
            [
                'label'              => __( 'Blur', 'easy-elements' ),
                'type'               => \Elementor\Controls_Manager::POPOVER_TOGGLE,
                'return_value'       => 'yes',
                'frontend_available' => true,
                'condition' => ['easy_floting_effect_switcher' => 'yes']
            ]
        );

        $element->start_popover();

        $element->add_control(
            'easyel_blur_value',
            [
                'label'     => __( 'Value', 'easy-elements' ),
                'type'      => \Elementor\Controls_Manager::SLIDER,
                'default'   => [
					'sizes' => [
						'start' => 0,
						'end'   => 1,
					],
					'unit'  => 'px',
				],
				'range'     => [
					'px' => [
						'min'  => 0,
						'max'  => 3,
						'step' => 0.1,
					],
				],
				'labels'    => [
					__( 'From', 'easy-elements' ),
					__( 'To', 'easy-elements' ),
				],
				'scales'    => 1,
				'handles'   => 'range',
                'condition' => [
                    'easyel_blur_toggle' => 'yes',
                ],
            ]
        );

        $element->add_control(
            'easyel_blur_speed',
            [
                'label'     => __( 'Speed', 'easy-elements' ),
                'type'      => Controls_Manager::SLIDER,
				'range'     => [
					'px' => [
						'min'  => 0,
						'max'  => 10,
						'step' => 0.1,
					],
				],
				'default'   => [
					'size' => 1,
				],
                'condition' => [
                    'easyel_blur_toggle' => 'yes',
                ],
            ]
        );

        $element->end_popover();

        // === Grayscale ===
        $element->add_control(
            'easyel_grayscale_toggle',
            [
                'label'              => __( 'Grayscale', 'easy-elements' ),
                'type'               => \Elementor\Controls_Manager::POPOVER_TOGGLE,
                'return_value'       => 'yes',
                'frontend_available' => true,
                'condition' => ['easy_floting_effect_switcher' => 'yes']
            ],
           
        );

        $element->start_popover();

        $element->add_control(
            'easyel_grayscale_value',
            [
                'label'     => __( 'Value', 'easy-elements' ),
                'type'      => Controls_Manager::SLIDER,
                    'default'   => [
                        'sizes' => [
                            'start' => 0,
                            'end'   => 50,
                        ],
                        'unit'  => '%',
                    ],
                    'labels'    => [
                        __( 'From', 'easy-elements' ),
                        __( 'To', 'easy-elements' ),
                    ],
                    'scales'    => 1,
                    'handles'   => 'range',
                'condition' => [
                    'easyel_grayscale_toggle' => 'yes',
                ],
            ]
        );

        $element->add_control(
            'easyel_grayscale_speed',
            [
                'label'     => __( 'Speed', 'easy-elements' ),
                'type'      => Controls_Manager::SLIDER,
				'range'     => [
					'px' => [
						'min'  => 0,
						'max'  => 10,
						'step' => 0.1,
					],
				],
				'default'   => [
					'size' => 1,
				],
                'condition' => [
                    'easyel_grayscale_toggle' => 'yes',
                ],
            ]
        );

        $element->end_popover();

        // scale effect 

        // === Scale Effect ===
        $element->add_control(
            'easyel_scale_toggle',
            [
                'label'              => __( 'Scale', 'easy-elements' ),
                'type'               => \Elementor\Controls_Manager::POPOVER_TOGGLE,
                'return_value'       => 'yes',
                'frontend_available' => true,
                'style_transfer'     => true,
                'condition' => [
                    'easy_global_badge_style!'           => 'stripe',
                ],
                
            ]
        );

        $element->start_popover();

        $element->add_control(
            'easyel_scale_x',
            [
                'label'          => __( 'Scale X', 'easy-elements' ),
                'type'           => \Elementor\Controls_Manager::SLIDER,
                'default'        => [
                    'sizes' => [
                        'from' => 1,
                        'to'   => 1.2,
                    ],
                    'unit'  => '',
                ],
                'range'          => [
                    'px' => [
                        'min'  => 0,
                        'max'  => 5,
                        'step' => 0.1,
                    ],
                ],
                'labels'         => [
                    __( 'From', 'easy-elements' ),
                    __( 'To', 'easy-elements' ),
                ],
                'scales'         => 1,
                'handles'        => 'range',
                'condition'      => [
                    'easyel_scale_toggle' => 'yes',
                ],
                'style_transfer' => true,
            ]
        );

        $element->add_control(
            'easyel_scale_y',
            [
                'label'          => __( 'Scale Y', 'easy-elements' ),
                'type'           => \Elementor\Controls_Manager::SLIDER,
                'default'        => [
                    'sizes' => [
                        'from' => 1,
                        'to'   => 1.2,
                    ],
                    'unit'  => '',
                ],
                'range'          => [
                    'px' => [
                        'min'  => 0,
                        'max'  => 5,
                        'step' => 0.1,
                    ],
                ],
                'labels'         => [
                    __( 'From', 'easy-elements' ),
                    __( 'To', 'easy-elements' ),
                ],
                'scales'         => 1,
                'handles'        => 'range',
                'condition'      => [
                    'easyel_scale_toggle' => 'yes',
                ],
                'style_transfer' => true,
            ]
        );

        $element->add_control(
            'easyel_scale_speed',
            [
                'label'          => __( 'Speed', 'easy-elements' ),
                'type'           => \Elementor\Controls_Manager::SLIDER,
                'range'          => [
                    'px' => [
                        'min'  => 0,
                        'max'  => 10,
                        'step' => 0.1,
                    ],
                ],
                'default'        => [
                    'size' => 1,
                ],
                'condition'      => [
                    'easyel_scale_toggle' => 'yes',
                ],
                'style_transfer' => true,
            ]
        );

        $element->end_popover();

        // rotate

        $element->add_control(
            'easyel_badge_rotate_toggle',
            [
                'label'              => __( 'Rotate', 'easy-elements' ),
                'type'               => \Elementor\Controls_Manager::POPOVER_TOGGLE,
                'return_value'       => 'yes',
                'frontend_available' => true,
                'condition'          =>[ 'easy_global_badge_style!' => 'stripe' ],
                'style_transfer'     => true,
            ]
        );

        $element->start_popover();

        $element->add_control(
            'easyel_badge_rotatex',
            [
                'label'          => __( 'Rotate X', 'easy-elements' ),
                'type'           => \Elementor\Controls_Manager::SLIDER,
                'default'        => [
                    'sizes' => [
                        'start' => 0,
                        'end'   => 45,
                    ],
                    'unit'  => 'deg',
                ],
                'range'          => [
                    'deg' => [
                        'min' => -180,
                        'max' => 180,
                    ],
                ],
                'labels'         => [
                    __( 'From', 'easy-elements' ),
                    __( 'To', 'easy-elements' ),
                ],
                'scales'         => 1,
                'handles'        => 'range',
                'condition'      => 
                    [
                        'easyel_badge_rotate_toggle' => 'yes',
                        'easy_global_badge_style!'           => 'stripe',
                    ],
                'style_transfer' => true,
            ]
        );

        $element->add_control(
            'easyel_badge_rotatey',
            [
                'label'          => __( 'Rotate Y', 'easy-elements' ),
                'type'           => \Elementor\Controls_Manager::SLIDER,
                'default'        => [
                    'sizes' => [
                        'start' => 0,
                        'end'   => 45,
                    ],
                    'unit'  => 'deg',
                ],
                'range'          => [
                    'deg' => [
                        'min' => -180,
                        'max' => 180,
                    ],
                ],
                'labels'         => [
                    __( 'From', 'easy-elements' ),
                    __( 'To', 'easy-elements' ),
                ],
                'scales'         => 1,
                'handles'        => 'range',
                'condition'      => 
                [
                    'easyel_badge_rotate_toggle' => 'yes',
                    'easy_global_badge_style!'  => 'stripe',
                ],
                'style_transfer' => true,
            ]
        );

        $element->add_control(
            'easyel_badge_rotatez',
            [
                'label'          => __( 'Rotate Z', 'easy-elements' ),
                'type'           => \Elementor\Controls_Manager::SLIDER,
                'default'        => [
                    'sizes' => [
                        'start' => 0,
                        'end'   => 45,
                    ],
                    'unit'  => 'deg',
                ],
                'range'          => [
                    'deg' => [
                        'min' => -180,
                        'max' => 180,
                    ],
                ],
                'labels'         => [
                    __( 'From', 'easy-elements' ),
                    __( 'To', 'easy-elements' ),
                ],
                'scales'         => 1,
                'handles'        => 'range',
                'condition'      => 
                [
                    'easyel_badge_rotate_toggle' => 'yes',
                    'easy_global_badge_style!' => 'stripe',
                ],
                'style_transfer' => true,
            ]
        );

        $element->add_control(
            'easyel_badge_rotate_speed',
            [
                'label'          => __( 'Speed', 'easy-elements' ),
                'type'           => \Elementor\Controls_Manager::SLIDER,
                'range'          => [
                    'px' => [
                        'min'  => 0,
                        'max'  => 10,
                        'step' => 0.1,
                    ],
                ],
                'default'        => [
                    'size' => 1,
                ],
                'condition'      => 
                [
                    'easyel_badge_rotate_toggle' => 'yes',
                    'easy_global_badge_style!'           => 'stripe',
                ],
                'style_transfer' => true,
            ]
        );

        $element->end_popover();

        // translate

        $element->add_control(
            'easyel_global_translate_toggle',
            [
                'label'              => __( 'Translate', 'easy-elements' ),
                'type'               => \Elementor\Controls_Manager::POPOVER_TOGGLE,
                'return_value'       => 'yes',
                'frontend_available' => true,
                'condition'          => 
                [
                    'easy_global_badge_style!' => 'stripe',
                ],
            ]
        );

        $element->start_popover();

        $element->add_control(
            'easyel_badge_translatex',
            [
                'label'          => __( 'Translate X', 'easy-elements' ),
                'type'           => \Elementor\Controls_Manager::SLIDER,
                'default'        => [
                    'sizes' => [
                        'start' => -5,
                        'end'   => 5,
                    ],
                    'unit'  => 'px',
                ],
                'range'          => [
                    'px' => [
                        'min' => -100,
                        'max' => 100,
                    ],
                ],
                'labels'         => [
                    __( 'From', 'easy-elements' ),
                    __( 'To', 'easy-elements' ),
                ],
                'scales'         => 1,
                'handles'        => 'range',
                'condition'      => 
                [
                    'easyel_global_translate_toggle' => 'yes',
                    'easy_global_badge_style!'              => 'stripe',
                ],
                'style_transfer' => true,
            ]
        );

        $element->add_control(
            'easyel_badge_translatey',
            [
                'label'          => __( 'Translate Y', 'easy-elements' ),
                'type'           => \Elementor\Controls_Manager::SLIDER,
                'default'        => [
                    'sizes' => [
                        'start' => -5,
                        'end'   => 5,
                    ],
                    'unit'  => 'px',
                ],
                'range'          => [
                    'px' => [
                        'min' => -100,
                        'max' => 100,
                    ],
                ],
                'labels'         => [
                    __( 'From', 'easy-elements' ),
                    __( 'To', 'easy-elements' ),
                ],
                'scales'         => 1,
                'handles'        => 'range',
                'condition'      => 
                [
                    'easyel_global_translate_toggle' => 'yes',
                    'easy_global_badge_style!'              => 'stripe',
                ],
                'style_transfer' => true,
            ]
        );

        $element->add_control(
            'easyel_badge_translate_speed',
            [
                'label'          => __( 'Speed', 'easy-elements' ),
                'type'           => \Elementor\Controls_Manager::SLIDER,
                'range'          => [
                    'px' => [
                        'min'  => 0,
                        'max'  => 10,
                        'step' => 0.1,
                    ],
                ],
                'default'        => [
                    'size' => 1,
                ],
                'condition'      => 
                [
                    'easyel_global_translate_toggle' => 'yes',
                    'easy_global_badge_style!'  => 'stripe',
                ],
                'style_transfer' => true,
            ]
        );

        $element->end_popover();

        $element->end_controls_section();

    }

}

Easy_Global_Badge::instance();