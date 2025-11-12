<?php
use Elementor\Controls_Manager;
use Elementor\Widget_Base;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Easyel_Typewriter_Widget extends \Elementor\Widget_Base {

	public function get_style_depends() {
	    $handle = 'eel-typewriter-style';
	    $css_path = plugin_dir_path( __FILE__ ) . 'css/typewriter.css';
	    
	    if ( ! wp_style_is( $handle, 'registered' ) && file_exists( $css_path ) ) {
	        wp_register_style( $handle, plugins_url( 'css/typewriter.css', __FILE__ ), [], defined( 'WP_DEBUG' ) && WP_DEBUG ? filemtime( $css_path ) : time() );
	    }
	    return [ $handle ];
	}

	public function get_name() {
		return 'eel-typewriter';
	}

	public function get_title() {
		return __( 'Typewriter', 'easy-elements' );
	}

	public function get_icon() {
		return 'easyicon easyelIcon-heading';
	}

	public function get_categories() {
		return [ 'easyelements_category' ];
	}

	protected function register_controls() {

	    $this->start_controls_section(
	        'content_section',
	        [
	            'label' => esc_html__('Typewriter Settings', 'easy-elements'),
	            'tab' => Controls_Manager::TAB_CONTENT,
	        ]
	    );

		$this->add_control(
			'typewriter_text',
			[
				'label' => esc_html__('Typewriter Text', 'easy-elements'),
				'type' => Controls_Manager::TEXTAREA,
				'label_block' => true,
				'default' => esc_html__('Hello World, Welcome, Amazing', 'easy-elements'),
				'placeholder' => esc_html__('Enter words separated by commas (e.g., Hello, World, Welcome)', 'easy-elements'),
				'description' => esc_html__('Separate multiple words with commas. Each word will be typed out in sequence.', 'easy-elements'),
				'dynamic'     => [
					'active' => true,
				],
			]
		);

		$this->add_control(
			'prefix_text',
			[
				'label' => esc_html__('Prefix Text', 'easy-elements'),
				'type' => Controls_Manager::TEXT,
				'label_block' => true,
				'default' => '',
				'placeholder' => esc_html__('Static text before animated words (e.g., We are)', 'easy-elements'),
				'dynamic'     => [
					'active' => true,
				],
			]
		);

		$this->add_control(
			'typewriter_cursor',
			[
				'label' => esc_html__('Typewriter Cursor', 'easy-elements'),
				'type' => Controls_Manager::TEXT,
				'default' => esc_html__('|', 'easy-elements'),
			]
		);

		$this->add_control(
			'typewriter_speed',
			[
				'label' => esc_html__('Typing Speed', 'easy-elements'),
				'type' => Controls_Manager::SLIDER,
				'size_units' => ['ms'],
				'range' => [
					'ms' => [
						'min' => 50,
						'max' => 500,
						'step' => 10,
					],
				],
				'default' => [
					'unit' => 'ms',
					'size' => 100,
				],
				'description' => esc_html__('Speed of typing animation in milliseconds per character', 'easy-elements'),
			]
		);

		$this->add_control(
			'typewriter_delay',
			[
				'label' => esc_html__('Pause Duration', 'easy-elements'),
				'type' => Controls_Manager::SLIDER,
				'size_units' => ['s'],
				'range' => [
					's' => [
						'min' => 0.5,
						'max' => 5,
						'step' => 0.1,
					],
				],
				'default' => [
					'unit' => 's',
					'size' => 1,
				],
				'description' => esc_html__('How long to pause before erasing text', 'easy-elements'),
			]
		);

		$this->add_control(
			'typewriter_style',
			[
				'label' => esc_html__('Animation Style', 'easy-elements'),
				'type' => Controls_Manager::SELECT,
				'default' => 'classic',
				'options' => [
					'classic' => esc_html__('Classic (type + delete)', 'easy-elements'),
					'instant_clear' => esc_html__('Instant Clear (no delete)', 'easy-elements'),
					'fade' => esc_html__('Fade Switch', 'easy-elements'),
					'slide' => esc_html__('Slide In/Out', 'easy-elements'),
				],
				'description' => esc_html__('Choose one of three typewriter animation styles.', 'easy-elements'),
			]
		);
		$this->end_controls_section();
		
		$this->start_controls_section(
			'style_section',
			[
				'label' => esc_html__( 'Text', 'easy-elements' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);
		
		// 🔹 Text Color
		$this->add_control(
			'text_color',
			[
				'label' => esc_html__( 'Color', 'easy-elements' ),
				'type'  => Controls_Manager::COLOR,
				'default' => '#333',
				'selectors' => [
					'{{WRAPPER}} .typewriter-text' => 'color: {{VALUE}};',
				],
			]
		);
		
		// 🔹 Typography
		$this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			[
				'name' => 'text_typography',
				'label' => esc_html__( 'Typography', 'easy-elements' ),
				'selector' => '{{WRAPPER}} .typewriter-text',
			]
		);
		
		$this->end_controls_section();
		
		
		// ================= Cursor Style ===================
		$this->start_controls_section(
			'cursor_style_section',
			[
				'label' => esc_html__( 'Cursor', 'easy-elements' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);
		
		// 🔹 Cursor Color
		$this->add_control(
			'cursor_color',
			[
				'label' => esc_html__( 'Color', 'easy-elements' ),
				'type'  => Controls_Manager::COLOR,
				'default' => '#ff6600',
				'selectors' => [
					'{{WRAPPER}} .cursor' => 'color: {{VALUE}};',
				],
			]
		);
		
		// 🔹 Cursor Size
		$this->add_responsive_control(
			'cursor_size',
			[
				'label' => esc_html__( 'Font Size', 'easy-elements' ),
				'type'  => Controls_Manager::SLIDER,
				'size_units' => [ 'px', 'em', 'rem' ],
				'range' => [
					'px' => [
						'min' => 8,
						'max' => 100,
					],
				],
				'default' => [
					'unit' => 'px',
					'size' => 20,
				],
				'selectors' => [
					'{{WRAPPER}} .cursor' => 'font-size: {{SIZE}}{{UNIT}};',
				],
			]
		);
		
		$this->end_controls_section();

		$this->start_controls_section(
			'prefix_style_section',
			[
				'label' => esc_html__( 'Prefix', 'easy-elements' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);
		$this->add_control(
			'prefix_color',
			[
				'label' => esc_html__( 'Color', 'easy-elements' ),
				'type'  => Controls_Manager::COLOR,
				'default' => '#333',
				'selectors' => [
					'{{WRAPPER}} .typewriter-prefix' => 'color: {{VALUE}};',
				],
			]
		);
		
		$this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			[
				'name' => 'prefix_typography',
				'label' => esc_html__( 'Typography', 'easy-elements' ),
				'selector' => '{{WRAPPER}} .typewriter-prefix',
			]
		);
		$this->end_controls_section();
	}

	protected function render() {
		$settings = $this->get_settings_for_display();
		$texts = esc_attr( $settings['typewriter_text'] );
		$cursor = esc_html( $settings['typewriter_cursor'] );
		$speed = $settings['typewriter_speed']['size'] / 1000; 
		$delay = $settings['typewriter_delay']['size'];
		$prefix = isset($settings['prefix_text']) ? $settings['prefix_text'] : '';
		?>
		<div class="eel-typewriter-wrap" 
		     data-words="<?php echo esc_attr( $texts ); ?>" 
		     data-speed="<?php echo esc_attr( $speed ); ?>" 
		     data-delay="<?php echo esc_attr( $delay ); ?>"
		     data-variant="<?php echo esc_attr( $settings['typewriter_style'] ); ?>">
			<?php if ( ! empty( $prefix ) ) : ?>
				<span class="typewriter-prefix"><?php echo esc_html( $prefix ); ?> </span>
			<?php endif; ?>
			<span class="typewriter-text"></span>
			<span class="cursor"><?php echo wp_kses_post( $cursor ); ?></span>
		</div>
		<?php
	}
}
