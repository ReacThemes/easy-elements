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
		return 'easy-elements-icon';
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
				'default' => esc_html__('Typewriter Text', 'easy-elements'),
				'placeholder' => esc_html__('Enter typewriter text', 'easy-elements'),
				'dynamic'     => [
					'active' => true,
				],
			]
		);

		$this->add_control(
			'typewriter_type',
			[
				'label' => esc_html__('Typewriter Type', 'easy-elements'),
				'type' => Controls_Manager::SELECT,
				'default' => 'primary',
				'options' => [
					'normal' => esc_html__('Normal', 'easy-elements'),
					'gradient' => esc_html__('Gradient', 'easy-elements'),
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
		$this->end_controls_section();
	}

	protected function render() {
		$settings = $this->get_settings_for_display();	
		?>		
		<p><span class="typewriter-text"><?php echo wp_kses_post( $settings['typewriter_text'] ); ?></span><span class="cursor"><?php echo esc_html( $settings['typewriter_cursor'] ); ?></span></p>		
		<?php
	}
}
