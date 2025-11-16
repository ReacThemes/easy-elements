<?php
use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;
use Elementor\Group_Control_Text_Stroke;

defined('ABSPATH') || die();

class Easyel_Counter_Widget extends \Elementor\Widget_Base {
	public function get_style_depends() {
	    $handle = 'eel-counter-style';
	    $css_path = plugin_dir_path( __FILE__ ) . 'css/counter.css';
	    
	    if ( ! wp_style_is( $handle, 'registered' ) && file_exists( $css_path ) ) {
	        wp_register_style( $handle, plugins_url( 'css/counter.css', __FILE__ ), [], defined( 'WP_DEBUG' ) && WP_DEBUG ? filemtime( $css_path ) : time() );
	    }
	    return [ $handle ];
	}

	public function get_name() {
		return 'eel-counter';
	}

	public function get_title() {
		return __( 'Counter', 'easy-elements' );
	}

	public function get_icon() {
		return 'easyicon eicon-counter';
	}

	public function get_categories() {
		return [ 'easyelements_category' ];
	}

	protected function register_controls()
	{
		$this->start_controls_section(
			'section_counter',
			[
				'label' => esc_html__('Counter', 'easy-elements'),
			]
		);	

		$this->add_control(
			'number',
			[
				'label' => esc_html__('Ending Number', 'easy-elements'),
				'type' => Controls_Manager::NUMBER,
				'default' => 500,
				'dynamic' => [
					'active' => true, 
				],
			]
		);

		$this->add_control(
			'prefix',
			[
				'label' => esc_html__('Prefix', 'easy-elements'),
				'type' => Controls_Manager::TEXT,
				'default' => '',
				'placeholder' => esc_html__('Prefix', 'easy-elements'),
				'dynamic' => [
					'active' => true, 
				],
			]
		);

		$this->add_control(
			'suffix',
			[
				'label' => esc_html__('Suffix', 'easy-elements'),
				'type' => Controls_Manager::TEXT,
				'default' => '',
				'placeholder' => 'Suffix',
				'dynamic' => [
					'active' => true, 
				],
			]
		);

		$this->add_control(
			'title',
			[
				'label' => esc_html__('Title', 'easy-elements'),
				'type' => Controls_Manager::TEXT,
				'placeholder' => esc_html__('Label', 'easy-elements'),
				'default' => esc_html__('Easy Elements', 'easy-elements'),
				'dynamic' => [
					'active' => true, 
				],
			]
		);

		$this->add_control(
			'duration',
			[
				'label' => esc_html__('Animation Duration (ms)', 'easy-elements'),
				'type' => Controls_Manager::NUMBER,
				'default' => 1000,
				'placeholder' => 'Suffix',
			]
		);

		$this->add_responsive_control(
			'text_align',
			[
				'label' => esc_html__( 'Alignment', 'easy-elements' ),
				'type' => \Elementor\Controls_Manager::CHOOSE,
				'options' => [
					'left' => [
						'title' => esc_html__( 'Left', 'easy-elements' ),
						'icon' => 'eicon-text-align-left',
					],
					'center' => [
						'title' => esc_html__( 'Center', 'easy-elements' ),
						'icon' => 'eicon-text-align-center',
					],
					'right' => [
						'title' => esc_html__( 'Right', 'easy-elements' ),
						'icon' => 'eicon-text-align-right',
					],
				],
				'toggle' => true,
				'selectors' => [
					'{{WRAPPER}} .eel-cnt-wrap' => 'text-align: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'format',
			[
				'label' => __('Separator', 'easy-elements'),
				'type' => \Elementor\Controls_Manager::SELECT,
				'default' => 'default',
				'options' => [
						'default'   => __('Default', 'easy-elements'),
						'comma'   => __('Comma', 'easy-elements'),
						'dot'       => __('Dot', 'easy-elements'),
						'space'     => __('Space', 'easy-elements'),
						'underline' => __('Underline', 'easy-elements'),
				],
			]
		);

		$this->add_control(
			'title_tag',
			[
				'label'   => esc_html__('Select Title Tag', 'easy-elements'),
				'type'    => Controls_Manager::SELECT,
				'default' => 'span',
				'options' => [
					'h1' => esc_html__('H1', 'easy-elements'),
					'h2' => esc_html__('H2', 'easy-elements'),
					'h3' => esc_html__('H3', 'easy-elements'),
					'h4' => esc_html__('H4', 'easy-elements'),
					'h5' => esc_html__('H5', 'easy-elements'),
					'h6' => esc_html__('H6', 'easy-elements'),
					'p' => esc_html__('P', 'easy-elements'),
					'div' => esc_html__('div', 'easy-elements'),
					'span' => esc_html__('span', 'easy-elements'),
				],
			]
		);
				
		$this->end_controls_section();		

		$this->start_controls_section(
			'section_number',
			[
				'label' => esc_html__('Number', 'easy-elements'),
				'tab' => Controls_Manager::TAB_STYLE,				
				'condition' => [
					'number!' => '' 
				]
			]
		);

		$this->add_control(
			'number_color',
			[
				'label' => esc_html__('Color', 'easy-elements'),
				'type' => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .eel-cnt-number' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'label' => esc_html__('Typography', 'easy-elements'),
				'name' => 'number_typography',
				'selector' => '{{WRAPPER}} .eel-cnt-number',		
			]
		);

		$this->add_group_control(
			\Elementor\Group_Control_Text_Stroke::get_type(),
			[
				'name' => 'number_stroke',
				'selector' => '{{WRAPPER}} .eel-cnt-number',
			]
		);	

		$this->add_group_control(
			\Elementor\Group_Control_Text_Shadow::get_type(),
			[
				'name'     => 'number_text_shadow',
				'label'    => esc_html__('Text Shadow', 'easy-elements'),
				'selector' => '{{WRAPPER}} .eel-cnt-number',
			]
		);	

		$this->add_responsive_control(
			'number_padding',
			[
				'label' => esc_html__('Padding', 'easy-elements'),
				'type' => Controls_Manager::DIMENSIONS,
				'size_units' => ['px', 'em', '%'],
				'selectors' => [
					'{{WRAPPER}} .eel-cnt-nmbr-wrap' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);		
		$this->end_controls_section();	

		$this->start_controls_section(
			'prefix_styles',
			[
				'label' => esc_html__('Prefix', 'easy-elements'),
				'tab' => Controls_Manager::TAB_STYLE,
				'condition' => [
					'prefix!' => '',
				]
			]
		);
		$this->add_control(
			'prefix_color',
			[
				'label' => esc_html__('Color', 'easy-elements'),
				'type' => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .eel-cnt-prefix' => 'color: {{VALUE}};',
				],
			]
		);
		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'label' => esc_html__('Typography', 'easy-elements'),
				'name' => 'prefix_typography',
				'selector' => '{{WRAPPER}} .eel-cnt-prefix',
			]
		);
		
		$this->add_group_control(
			\Elementor\Group_Control_Text_Shadow::get_type(),
			[
				'name'     => 'prefix_text_shadow',
				'label'    => esc_html__('Text Shadow', 'easy-elements'),
				'selector' => '{{WRAPPER}} .eel-cnt-prefix',
			]
		);

		$this->add_responsive_control(
			'prefix_padding',
			[
				'label' => esc_html__('Padding', 'easy-elements'),
				'type' => Controls_Manager::DIMENSIONS,'size_units' => ['px', 'em', '%'],
				'selectors' => [
					'{{WRAPPER}} .eel-cnt-prefix' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);		
		$this->end_controls_section();

		$this->start_controls_section(
			'suffix_styles',
			[
				'label' => esc_html__('Suffix', 'easy-elements'),
				'tab' => Controls_Manager::TAB_STYLE,
				'condition' => [
					'suffix!' => '',
				]
			]
		);

		$this->add_control(
			'suffix_color',
			[
				'label' => esc_html__('Color', 'easy-elements'),
				'type' => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .eel-cnt-suffix' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'label' => esc_html__('Typography', 'easy-elements'),
				'name' => 'suffix_typography',
				'selector' => '{{WRAPPER}} .eel-cnt-suffix',
			]
		);

		$this->add_group_control(
			\Elementor\Group_Control_Text_Shadow::get_type(),
			[
				'name'     => 'suffix_text_shadow',
				'label'    => esc_html__('Text Shadow', 'easy-elements'),
				'selector' => '{{WRAPPER}} .eel-cnt-suffix',
			]
		);

		$this->add_responsive_control(
			'suffix_padding',
			[
				'label' => esc_html__('Padding', 'easy-elements'),
				'type' => Controls_Manager::DIMENSIONS,
				'size_units' => ['px', 'em', '%'],
				'selectors' => [
					'{{WRAPPER}} .eel-cnt-suffix' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);		
		$this->end_controls_section();

		$this->start_controls_section(
			'title_styles',
			[
				'label' => esc_html__('Title', 'easy-elements'),
				'tab' => Controls_Manager::TAB_STYLE,				
				'condition' => [
					'title!' => '',
				]
			]
		);

		$this->add_control(
			'title_color',
			[
				'label' => esc_html__('Color', 'easy-elements'),
				'type' => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .eel-cnt-title' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'label' => esc_html__('Typography', 'easy-elements'),
				'name' => 'title_typography',
				'selector' => '{{WRAPPER}} .eel-cnt-title',
			]
		);

		$this->add_group_control(
			\Elementor\Group_Control_Text_Shadow::get_type(),
			[
				'name'     => 'title_text_shadow',
				'label'    => esc_html__('Text Shadow', 'easy-elements'),
				'selector' => '{{WRAPPER}} .eel-cnt-title',
			]
		);

		$this->add_responsive_control(
			'title_margin',
			[
				'label' => esc_html__( 'Margin', 'easy-elements' ),
				'type' => \Elementor\Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'rem', 'custom' ],
				'selectors' => [
					'{{WRAPPER}} .eel-cnt-title' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);
		$this->end_controls_section();
	}

	protected function render() {
		$settings	= $this->get_settings_for_display();			
		$values 		= 0;	
		$eel_tags	= $settings['title_tag'];
		$duration	= !empty($settings['duration']) ? $settings['duration'] : 1000;
		$format   	= !empty($settings['format']) ? $settings['format'] : 'default';
		
		$this->add_inline_editing_attributes('suffix', 'basic');
		$this->add_render_attribute('suffix', 'class', 'eel-cnt-suffix');
  
		$this->add_inline_editing_attributes('prefix', 'basic');
		$this->add_render_attribute('prefix', 'class', 'eel-cnt-prefix');
	?>	
		<div class="eel-cnt-wrap">
			<?php if ( !empty($settings['number']) ) : ?>			
				<div class="eel-cnt-nmbr-wrap">
					<?php if ( !empty($settings['prefix']) ) : 
						// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Safe, output contains trusted HTML attributes. ?>
						<span <?php echo $this->get_render_attribute_string('prefix'); ?>>
							<?php echo esc_html($settings['prefix']); ?>
						</span>
					<?php endif; ?>

					<span class="eel-cnt-number countervalue start" 
						data-count="<?php echo esc_attr($settings['number']); ?>" 
						data-duration="<?php echo wp_kses_post( $duration ); ?>"
						data-format="<?php echo esc_attr($format); ?>">
						<?php echo wp_kses_post($values); ?>
					</span>

					<?php if ( !empty($settings['suffix']) ) : 
						// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Safe, output contains trusted HTML attributes. ?>
						<span <?php echo $this->get_render_attribute_string('suffix'); ?>>
							<?php echo esc_html($settings['suffix']); ?>
						</span>
					<?php endif; ?>
				</div>				
			<?php endif; ?>

			<?php if ( !empty($settings['title']) ) : ?>
				<<?php echo esc_attr( $eel_tags ); ?> class="eel-cnt-title"><?php echo wp_kses_post($settings['title']); ?></<?php echo esc_attr( $eel_tags ); ?>
			<?php endif; ?>
		</div>
	<?php
	}
}
