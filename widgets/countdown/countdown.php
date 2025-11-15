<?php
use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;

defined( 'ABSPATH' ) || die();

class Easyel_Count_Down_Widget extends \Elementor\Widget_Base {

	public function get_style_depends() {
	    $handle = 'eel-countdown-style';
	    $css_path = plugin_dir_path( __FILE__ ) . 'css/countdown.css';
	    
	    if ( ! wp_style_is( $handle, 'registered' ) && file_exists( $css_path ) ) {
	        wp_register_style( $handle, plugins_url( 'css/countdown.css', __FILE__ ), [], defined( 'WP_DEBUG' ) && WP_DEBUG ? filemtime( $css_path ) : time() );
	    }
	    return [ $handle ];
	}

	public function get_name() {
		return 'eel-countdown';
	}

	public function get_title() {
		return __( 'Countdown', 'easy-elements' );
	}

	public function get_icon() {
		return 'easyicon eicon-countdown';
	}

	public function get_categories() {
		return [ 'easyelements_category' ];
	}

	protected function register_controls() {

		$this->start_controls_section(
			 'countdown_settings',
			 [
				  'label' => esc_html__('Settings', 'easy-elements'),
			 ]
		);
		$this->add_control(
			'day_label',
			[
				'label' => esc_html__( 'Days', 'easy-elements' ),
				'type' => \Elementor\Controls_Manager::TEXT,
				'default' => esc_html__( 'Days', 'easy-elements' ),
				'placeholder' => esc_html__( 'Type your days here', 'easy-elements' ),
			]
		);  
		$this->add_control(
			'hours_label',
			[
				'label' => esc_html__( 'Hours', 'easy-elements' ),
				'type' => \Elementor\Controls_Manager::TEXT,
				'default' => esc_html__( 'Hours', 'easy-elements' ),
				'placeholder' => esc_html__( 'Type your hours here', 'easy-elements' ),
			]
		);  
		$this->add_control(
			'minute_label',
			[
				'label' => esc_html__( 'Minute', 'easy-elements' ),
				'type' => \Elementor\Controls_Manager::TEXT,
				'default' => esc_html__( 'Minutes', 'easy-elements' ),
				'placeholder' => esc_html__( 'Type your minute here', 'easy-elements' ),
			]
		); 
		$this->add_control(
			'seconds_label',
			[
				'label' => esc_html__( 'Seconds', 'easy-elements' ),
				'type' => \Elementor\Controls_Manager::TEXT,
				'default' => esc_html__( 'Seconds', 'easy-elements' ),
				'placeholder' => esc_html__( 'Type your seconds here', 'easy-elements' ),
			]
		);
		$this->add_control(
			 'target_date',
			 [
				  'label' => esc_html__('Target Date', 'easy-elements'),
				  'type' => \Elementor\Controls_Manager::DATE_TIME,
				  'picker_options' => [
						'enableTime' => true,
						'time_24hr' => true,
				  ],
				  'default' => date('Y-m-d H:i:s', strtotime('+1 day')), 
			 ]
		);  
		$this->end_controls_section();

		// Style section for label typography and colors
		$this->start_controls_section(
			'label_style',
			[
					'label' => esc_html__('Label', 'easy-elements'),
					'tab' => \Elementor\Controls_Manager::TAB_STYLE,
			]
		);
	
		// Typography for labels
		$this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			[
					'name' => 'label_typography',
					'label' => esc_html__('Typography', 'easy-elements'),
					'selector' => '{{WRAPPER}} .eel-countdown li',
			]
		);
	
		// Label color
		$this->add_control(
			'label_color',
			[
					'label' => esc_html__('Label Color', 'easy-elements'),
					'type' => \Elementor\Controls_Manager::COLOR,
					'selectors' => [
						'{{WRAPPER}} .eel-countdown li' => 'color: {{VALUE}};',
					],
			]
		);
		$this->add_responsive_control(
			'label_spacing_margin',
			[
				'label' => esc_html__( 'Margin', 'easy-elements' ),
				'type' => \Elementor\Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'rem', 'custom' ],
				'selectors' => [
					'{{WRAPPER}} .eel-countdown li' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);
		$this->end_controls_section();

		// Days Style
		$this->start_controls_section(
			'days_style',
			[
				 'label' => esc_html__('Days', 'easy-elements'),
				 'tab' => \Elementor\Controls_Manager::TAB_STYLE,
			]
	  ); 
	  $this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			[
				 'name' => 'days_typography',
				 'label' => esc_html__('Typography', 'easy-elements'),
				 'selector' => '{{WRAPPER}} #days',
			]
	  ); 
	  $this->add_control(
			'days_color',
			[
				 'label' => esc_html__('Color', 'easy-elements'),
				 'type' => \Elementor\Controls_Manager::COLOR,
				 'selectors' => [
					  '{{WRAPPER}} #days' => 'color: {{VALUE}};',
				 ],
			]
	  ); 
	$this->add_responsive_control(
		'days_spacing_margin',
		[
			'label' => esc_html__( 'Margin', 'easy-elements' ),
			'type' => \Elementor\Controls_Manager::DIMENSIONS,
			'size_units' => [ 'px', '%', 'em', 'rem', 'custom' ],
			'selectors' => [
				'{{WRAPPER}} #days' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
			],
		]
	); 
	$this->end_controls_section();
 
	  // Hours Style
	  $this->start_controls_section(
			'hours_style',
			[
				 'label' => esc_html__('Hours', 'easy-elements'),
				 'tab' => \Elementor\Controls_Manager::TAB_STYLE,
			]
	  );
 
	  $this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			[
				 'name' => 'hours_typography',
				 'label' => esc_html__('Typography', 'easy-elements'),
				 'selector' => '{{WRAPPER}} #hours',
			]
	  ); 
	  $this->add_control(
			'hours__color',
			[
				 'label' => esc_html__('Color', 'easy-elements'),
				 'type' => \Elementor\Controls_Manager::COLOR,
				 'selectors' => [
					  '{{WRAPPER}} #hours' => 'color: {{VALUE}} !important;',
				 ],
			]
	  );
	  $this->add_responsive_control(
			'hours_spacing_margin',
			[
				'label' => esc_html__( 'Margin', 'easy-elements' ),
				'type' => \Elementor\Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'rem', 'custom' ],
				'selectors' => [
					'{{WRAPPER}} #hours' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		); 
	  $this->end_controls_section();
 
	  // Minutes Style
	  $this->start_controls_section(
			'minutes_style',
			[
				 'label' => esc_html__('Minutes', 'easy-elements'),
				 'tab' => \Elementor\Controls_Manager::TAB_STYLE,
			]
	  );
 
	  $this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			[
				 'name' => 'minutes_typography',
				 'label' => esc_html__('Typography', 'easy-elements'),
				 'selector' => '{{WRAPPER}} #minutes',
			]
	  ); 
	  $this->add_control(
		'minutes__color',
		[
			 'label' => esc_html__('Color', 'easy-elements'),
			 'type' => \Elementor\Controls_Manager::COLOR,
			 'selectors' => [
				  '{{WRAPPER}} #minutes' => 'color: {{VALUE}};',
			 ],
		]
  );
	  $this->add_responsive_control(
		'minutes_spacing_margin',
		[
			'label' => esc_html__( 'Margin', 'easy-elements' ),
			'type' => \Elementor\Controls_Manager::DIMENSIONS,
			'size_units' => [ 'px', '%', 'em', 'rem', 'custom' ],
			'selectors' => [
				'{{WRAPPER}} #minutes' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
			],
		]
	); 
	  $this->end_controls_section();
 
	  // Seconds Style
	  $this->start_controls_section(
			'seconds_style',
			[
				 'label' => esc_html__('Seconds', 'easy-elements'),
				 'tab' => \Elementor\Controls_Manager::TAB_STYLE,
			]
	  ); 
	  $this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			[
				 'name' => 'seconds_typography',
				 'label' => esc_html__('Typography', 'easy-elements'),
				 'selector' => '{{WRAPPER}} #seconds',
			]
	  ); 
	  $this->add_control(
		'seconds__color',
		[
			'label' => esc_html__('Color', 'easy-elements'),
			'type' => \Elementor\Controls_Manager::COLOR,
			'selectors' => [
				'{{WRAPPER}} #seconds' => 'color: {{VALUE}};',
			],
		]
  	);
	  $this->add_responsive_control(
		'second_spacing_margin',
			[
				'label' => esc_html__( 'Margin', 'easy-elements' ),
				'type' => \Elementor\Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'rem', 'custom' ],
				'selectors' => [
					'{{WRAPPER}} #seconds' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		); 
	  $this->end_controls_section();
  }
  
  protected function render() {
		$settings = $this->get_settings_for_display();
  
		// Get the target date set by the user
		$target_date = isset($settings['target_date']) ? $settings['target_date'] : date('Y-m-d H:i:s', strtotime('+1 day'));
		?>
		<div id="eel-countdown">
			 <ul class="eel-cnt-dwn">
				  <li><span id="eel-cnt-dwn-days" class="eel-cnt-dwn-days"></span> <?php echo wp_kses_post($settings['day_label']); ?></li>
				  <li><span id="eel-cnt-dwn-hours" class="eel-cnt-dwn-hours"></span> <?php echo wp_kses_post($settings['hours_label']); ?></li>
				  <li><span id="eel-cnt-dwn-minutes" class="eel-cnt-dwn-minutes"></span> <?php echo wp_kses_post($settings['minute_label']); ?></li>
				  <li><span id="eel-cnt-dwn-seconds" class="eel-cnt-dwn-seconds"></span> <?php echo wp_kses_post($settings['seconds_label']); ?></li>
			 </ul>
		</div>
  
		<script>
			 document.addEventListener('DOMContentLoaded', function () {
				  const second = 1000,
						minute = second * 60,
						hour = minute * 60,
						day = hour * 24;
  
				  // Set the target date from PHP
				  const countDownDate = new Date("<?php echo esc_js($target_date); ?>").getTime();
  
				  // Countdown function
				  const x = setInterval(function () {
						const now = new Date().getTime(),
							 distance = countDownDate - now;
  
						document.getElementById("eel-cnt-dwn-days").innerText = Math.floor(distance / day);
						document.getElementById("eel-cnt-dwn-hours").innerText = Math.floor((distance % day) / hour);
						document.getElementById("eel-cnt-dwn-minutes").innerText = Math.floor((distance % hour) / minute);
						document.getElementById("eel-cnt-dwn-seconds").innerText = Math.floor((distance % minute) / second);
  
						if (distance < 0) {
							 document.getElementById("eel-countdown").innerHTML = "Countdown Finished!";
							 clearInterval(x);
						}
				  }, 1000);
			 });
		</script>

		<?php 
	}
}