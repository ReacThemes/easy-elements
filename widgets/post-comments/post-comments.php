<?php
use Elementor\Widget_Base;
use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if( class_exists("Easyel_Free_Post_Comments_Widget")) {
	return;
}

class Easyel_Free_Post_Comments_Widget extends \Elementor\Widget_Base {

	public function get_style_depends() {
	    $handle = 'eel-post-comments';
	    $css_path = plugin_dir_path( __FILE__ ) . 'css/post-comments.css';
	    
	    if ( ! wp_style_is( $handle, 'registered' ) && file_exists( $css_path ) ) {
	        wp_register_style( $handle, plugins_url( 'css/post-comments.css', __FILE__ ), [], defined( 'WP_DEBUG' ) && WP_DEBUG ? filemtime( $css_path ) : EASYELEMENTS_VER );
	    }

	    return [ $handle ];
	}

	public function get_name() {
		return 'eel-post-comments';
	}

	public function get_title() {
		return __( 'Post Comments', 'easy-elements' );
	}

	public function get_icon() {
		return 'easyicon easyelIcon-comments';
	}

	public function get_categories() {
		return [ 'easyelements_category_pro' ];
	}

	public function get_keywords() {
		return [ 'comments', 'posts', 'next', 'prev', 'page', 'blog' ];
	}

	protected function register_controls() {
		// button style
		$this->start_controls_section(
			'comments_content',
			[
				'label' => __( 'Comments', 'easy-elements' ),
				'tab' => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'show_comments',
			[
				'label' => __( 'Show Comments', 'easy-elements' ),
				'type' => Controls_Manager::SWITCHER,
				'label_on' => __( 'Yes', 'easy-elements' ),
				'label_off' => __( 'No', 'easy-elements' ),
				'default' => '',
			]
		);

		$this->add_control(
            'button_color',
            [
                'label' => esc_html__( 'Button Text Color', 'easy-elements' ),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .comment-respond .form-submit #submit' => 'color: {{VALUE}};',
                ],
            ]
        );
		$this->add_control(
            'button_hover_color',
            [
                'label' => esc_html__( 'Button Hover Text Color', 'easy-elements' ),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .comment-respond .form-submit #submit:hover' => 'color: {{VALUE}};',
                ],
            ]
        );
		$this->add_control(
            'button_bg_color',
            [
                'label' => esc_html__( 'Button Background', 'easy-elements' ),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .comment-respond .form-submit #submit' => 'background: {{VALUE}};',
                ],
            ]
        );
		$this->add_control(
            'button_bg_hover_color',
            [
                'label' => esc_html__( 'Button Hover Background', 'easy-elements' ),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .comment-respond .form-submit #submit:hover' => 'background: {{VALUE}};',
                ],
            ]
        );
		$this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			[
				'name' => 'button_typography',
				'selector' => '{{WRAPPER}} .comment-respond .form-submit #submit',
			]
		);
		$this->add_responsive_control(
            'button_padding',
            [
                'label' => esc_html__('Padding', 'easy-elements'),
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em', '%'],
                'selectors' => [
                    '{{WRAPPER}} .comment-respond .form-submit #submit' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );
		$this->end_controls_section();	
		
		// form style 
		$this->start_controls_section(
			'form_content',
			[
				'label' => __( 'Form', 'easy-elements' ),
				'tab' => Controls_Manager::TAB_CONTENT,
			]
		);
		// Input Color Picker
		$this->add_group_control(
    		\Elementor\Group_Control_Typography::get_type(),
			[
				'name' => 'input_label_typography',
				'label' => __( 'Label Typography', 'easy-elements' ),
				'selector' => '{{WRAPPER}} .comment-form-comment label, 
							{{WRAPPER}} .comment-form-author label, 
							{{WRAPPER}} .comment-form-email label, 
							{{WRAPPER}} .comment-form-url label',
				'description' => __( 'Customize the typography for form field labels', 'easy-elements' ),
			]
		);
		$this->add_control(
			'input_label_color',
			[
				'label' => __( 'Label Color', 'easy-elements' ),
				'type' => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .comment-form-comment label' => 'color: {{VALUE}};',
					'{{WRAPPER}} .comment-form-author label' => 'color: {{VALUE}};',
					'{{WRAPPER}} .comment-form-email label' => 'color: {{VALUE}};',
					'{{WRAPPER}} .comment-form-url label' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_responsive_control(
			'input_label_margin',[
				'label' => __( 'Label Margin', 'easy-elements' ),
				'type' => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em' ],
				'selectors' => [
					'{{WRAPPER}} .comment-form-comment label' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
					'{{WRAPPER}} .comment-form-author label' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
					'{{WRAPPER}} .comment-form-email label' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
					'{{WRAPPER}} .comment-form-url label' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_group_control(
    		\Elementor\Group_Control_Typography::get_type(),
			[
				'name' => 'input_form_typography',
				'label' => __( 'Input Typography', 'easy-elements' ),
				'selector' => '{{WRAPPER}} .comment-form-comment textarea, 
							{{WRAPPER}} .comment-form-author input, 
							{{WRAPPER}} .comment-form-email input, 
							{{WRAPPER}} .comment-form-url input',
				'description' => __( 'Customize the typography for form field inputs', 'easy-elements' ),
			]
		);
		$this->add_group_control(
			\Elementor\Group_Control_Background::get_type(),
			[
				'name' => 'input_background',
				'label' => __( 'Input Background', 'easy-elements' ), // Added label for clarity
				'types' => ['classic', 'gradient'], // Removed 'video' as it's not typically used for form fields
				'selector' => '{{WRAPPER}} .comment-form-comment textarea, 
							{{WRAPPER}} .comment-form-author input, 
							{{WRAPPER}} .comment-form-email input, 
							{{WRAPPER}} .comment-form-url input',
				'description' => __( 'Customize the background for form input fields', 'easy-elements' ),
			]
		);

		// Input Color Picker
		$this->add_control(
			'input_color',
			[
				'label' => __( 'Input Color', 'easy-elements' ),
				'type' => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .comment-form-comment textarea' => 'color: {{VALUE}};',
					'{{WRAPPER}} .comment-form-author input' => 'color: {{VALUE}};',
					'{{WRAPPER}} .comment-form-email input' => 'color: {{VALUE}};',
					'{{WRAPPER}} .comment-form-url input' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'input_focus_color',
			[
				'label' => __( 'Input Focus Color', 'easy-elements' ),
				'type' => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .comment-form-comment textarea:focus' => 'color: {{VALUE}};',
					'{{WRAPPER}} .comment-form-author input:focus' => 'color: {{VALUE}};',
					'{{WRAPPER}} .comment-form-email input:focus' => 'color: {{VALUE}};',
					'{{WRAPPER}} .comment-form-url input:focus' => 'color: {{VALUE}};',
				],
				'description' => __( 'Select the text color for form fields when focused', 'easy-elements' ),
			]
		);

		$this->add_control(
			'placeholder_color',
			[
				'label' => __( 'Placeholder Color', 'easy-elements' ),
				'type' => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .comment-form-comment textarea::placeholder' => 'color: {{VALUE}} ;',
					'{{WRAPPER}} .comment-form-author input::placeholder' => 'color: {{VALUE}};',
					'{{WRAPPER}} .comment-form-email input::placeholder' => 'color: {{VALUE}} ;',
					'{{WRAPPER}} .comment-form-url input::placeholder' => 'color: {{VALUE}};',
				],
				'description' => __( 'Select the color for placeholder text in form fields', 'easy-elements' ),
			]
		);

		$this->add_group_control(
			\Elementor\Group_Control_Border::get_type(),
			[
				'name' => 'input_border',
				'label' => __( 'Input Border', 'easy-elements' ),
				'selector' => '{{WRAPPER}} .comment-form-comment textarea, 
							{{WRAPPER}} .comment-form-author input, 
							{{WRAPPER}} .comment-form-email input, 
							{{WRAPPER}} .comment-form-url input',
			]
		);

		$this->add_control(
			'input_focus_border_color',
			[
				'label' => __( 'Focus Border Color', 'easy-elements' ),
				'type' => Controls_Manager::COLOR,
				'selectors' => [
					// Use :focus-visible for better accessibility
					'{{WRAPPER}} .comment-form-comment textarea:focus-visible' => 'outline-color: {{VALUE}} !important;',
					'{{WRAPPER}} .comment-form-author input:focus-visible' => 'outline-color: {{VALUE}} !important;',
					'{{WRAPPER}} .comment-form-email input:focus-visible' => 'outline-color: {{VALUE}} !important;',
					'{{WRAPPER}} .comment-form-url input:focus-visible' => 'outline-color: {{VALUE}} !important;',
				],
				'description' => __( 'Select the border color for form fields when focused via keyboard navigation', 'easy-elements' ),
			]
		);

		$this->add_responsive_control(
			'input_form_padding',[
				'label' => __( 'Input Padding', 'easy-elements' ),
				'type' => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em' ],
				'selectors' => [
					'{{WRAPPER}} .comment-form-comment textarea' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
					'{{WRAPPER}} .comment-form-author input' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
					'{{WRAPPER}} .comment-form-email input' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
					'{{WRAPPER}} .comment-form-url input' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_responsive_control(
			'input_border_radius',
			[
				'label' => __( 'Border Radius', 'easy-elements' ),
				'type' => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em' ],
				'selectors' => [
					'{{WRAPPER}} .comment-form-comment textarea' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
					'{{WRAPPER}} .comment-form-author input' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
					'{{WRAPPER}} .comment-form-email input' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
					'{{WRAPPER}} .comment-form-url input' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->end_controls_section();

	}
	

	protected function render() {
		$settings = $this->get_settings_for_display();

		// Always show the comment form in Elementor editor mode
		if ( \Elementor\Plugin::$instance->editor->is_edit_mode() ) {
			echo '<div class="eel-post-comments-widget">';

			global $post;
			$has_comments_form = false;

			if ( $post && post_type_supports( $post->post_type, 'comments' ) ) {
				ob_start();
				comments_template();
				$output = ob_get_clean();
				if ( trim( wp_strip_all_tags( $output ) ) ) {
					// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
					echo $output;
					$has_comments_form = true;
				}
			}

			if ( ! $has_comments_form ) {
				// Show only a message for preview				
				echo '<p>' . esc_html__( 'Comments form will appear here on the frontend.', 'easy-elements' ) . '</p>';				
			}

			echo '</div>';
			return;
		}

		if ( 'yes' === $settings['show_comments'] ) {
			if ( post_password_required() ) {
				echo '<p>' . esc_html__( 'This post is password protected. Enter the password to view comments.', 'easy-elements' ) . '</p>';
				return;
			}

			// Output the comments template
			echo '<div class="eel-post-comments-widget">';
			comments_template();
			echo '</div>';
		} else {
			
		}
	}
} 
