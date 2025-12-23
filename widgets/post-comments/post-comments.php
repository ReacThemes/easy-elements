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
	    $css_path = plugin_dir_path( __FILE__ ) . 'css/post-comments.min.css';
	    
	    if ( ! wp_style_is( $handle, 'registered' ) && file_exists( $css_path ) ) {
	        wp_register_style( $handle, plugins_url( 'css/post-comments.min.css', __FILE__ ), [], defined( 'WP_DEBUG' ) && WP_DEBUG ? filemtime( $css_path ) : EASYELEMENTS_VER );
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
		$this->end_controls_section();	


		$this->start_controls_section(
			'form_content_label',
			[
				'label' => __( 'Label', 'easy-elements' ),
				'tab' => Controls_Manager::TAB_CONTENT,
			]
		);
		
		$this->add_control(
			'input_label_color',
			[
				'label' => __( 'Color', 'easy-elements' ),
				'type' => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .eel-post-comments-widget #comments .comment-form label' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_responsive_control(
			'input_label_margin',[
				'label' => __( 'Margin', 'easy-elements' ),
				'type' => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em' ],
				'selectors' => [
					'{{WRAPPER}} .eel-post-comments-widget #comments .comment-form label' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		// Input Color Picker
		$this->add_group_control(
    		\Elementor\Group_Control_Typography::get_type(),
			[
				'name' => 'input_label_typography',
				'label' => __( 'Typography', 'easy-elements' ),
				'selector' => '{{WRAPPER}} .eel-post-comments-widget #comments .comment-form label',
				'description' => __( 'Customize the typography for form field labels', 'easy-elements' ),
			]
		);
		$this->end_controls_section();	
		
		// form style 
		$this->start_controls_section(
			'form_content',
			[
				'label' => __( 'Input', 'easy-elements' ),
				'tab' => Controls_Manager::TAB_CONTENT,
			]
		);

		// Input Color Picker
		$this->add_control(
			'input_color',
			[
				'label' => __( 'Color', 'easy-elements' ),
				'type' => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .eel-post-comments-widget #comments .comment-form input, {{WRAPPER}} .eel-post-comments-widget #comments .comment-form textarea' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			\Elementor\Group_Control_Background::get_type(),
			[
				'name' => 'input_background',
				'label' => __( 'Background', 'easy-elements' ), 
				'types' => ['classic', 'gradient'],
				'selector' => '{{WRAPPER}} .eel-post-comments-widget #comments .comment-form input, {{WRAPPER}} .eel-post-comments-widget #comments .comment-form textarea',
				'description' => __( 'Customize the background for form input fields', 'easy-elements' ),
			]
		);

		$this->add_control(
			'input_focus_color',
			[
				'label' => __( 'Focus Color', 'easy-elements' ),
				'type' => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .eel-post-comments-widget #comments .comment-form input:focus, {{WRAPPER}} .eel-post-comments-widget #comments .comment-form textarea:focus' => 'color: {{VALUE}};',
				],
				'description' => __( 'Select the text color for form fields when focused', 'easy-elements' ),
			]
		);

		$this->add_group_control(
    		\Elementor\Group_Control_Typography::get_type(),
			[
				'name' => 'input_form_typography',
				'label' => __( 'Input Typography', 'easy-elements' ),
				'selector' => '{{WRAPPER}} .eel-post-comments-widget #comments .comment-form input, {{WRAPPER}} .eel-post-comments-widget #comments .comment-form textarea',
				'description' => __( 'Customize the typography for form field inputs', 'easy-elements' ),
			]
		);

		$this->add_control(
			'placeholder_color',
			[
				'label' => __( 'Placeholder Color', 'easy-elements' ),
				'type' => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .eel-post-comments-widget #comments .comment-form input::placeholder, {{WRAPPER}} .eel-post-comments-widget #comments .comment-form textarea::placeholder' => 'color: {{VALUE}};',
				],
				'description' => __( 'Select the color for placeholder text in form fields', 'easy-elements' ),
			]
		);

		$this->add_control(
			'input_focus_border_color',
			[
				'label' => __( 'Focus Border Color', 'easy-elements' ),
				'type' => Controls_Manager::COLOR,
				'selectors' => [
					// Use :focus-visible for better accessibility
					'{{WRAPPER}} .eel-post-comments-widget #comments .comment-form input:focus-visible, {{WRAPPER}} .eel-post-comments-widget #comments .comment-form textarea:focus-visible' => 'outline-color: {{VALUE}} !important;',
				],
				'description' => __( 'Select the border color for form fields when focused via keyboard navigation', 'easy-elements' ),
			]
		);

		$this->add_responsive_control(
			'input_form_padding',[
				'label' => __( 'Padding', 'easy-elements' ),
				'type' => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em' ],
				'selectors' => [
					'{{WRAPPER}} .eel-post-comments-widget #comments .comment-form input, {{WRAPPER}} .eel-post-comments-widget #comments .comment-form textarea' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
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
					'{{WRAPPER}} .eel-post-comments-widget #comments .comment-form input, {{WRAPPER}} .eel-post-comments-widget #comments .comment-form textarea' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_group_control(
			\Elementor\Group_Control_Border::get_type(),
			[
				'name' => 'input_border',
				'label' => __( 'Border', 'easy-elements' ),
				'selector' => '{{WRAPPER}} .eel-post-comments-widget #comments .comment-form input, {{WRAPPER}} .eel-post-comments-widget #comments .comment-form textarea',
			]
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'comments_content_button_style',
			[
				'label' => __( 'Button', 'easy-elements' ),
				'tab' => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
            'button_color',
            [
                'label' => esc_html__( 'Color', 'easy-elements' ),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .comment-respond .form-submit #submit' => 'color: {{VALUE}};',
                ],
            ]
        );
		$this->add_control(
            'button_hover_color',
            [
                'label' => esc_html__( 'Color (Hover)', 'easy-elements' ),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .comment-respond .form-submit #submit:hover' => 'color: {{VALUE}};',
                ],
            ]
        );
		$this->add_control(
            'button_bg_color',
            [
                'label' => esc_html__( 'Background', 'easy-elements' ),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .comment-respond .form-submit #submit' => 'background: {{VALUE}};',
                ],
            ]
        );
		$this->add_control(
            'button_bg_hover_color',
            [
                'label' => esc_html__( 'Background (Hover)', 'easy-elements' ),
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
	}
	

	protected function render() {
		$settings = $this->get_settings_for_display();

		global $post;
		$original_post = $post;

		// Get post object: editor mode uses prepared post, frontend uses current post
		if ( \Elementor\Plugin::$instance->editor->is_edit_mode() ) {
			if ( ($settings['show_comments'] ?? 'no') !== 'yes' ) {
				// Editor mode: show nothing if 'show_comments' is not 'yes'
				echo '<p>' . esc_html__( 'Comments are disabled in editor preview.', 'easy-elements' ) . '</p>';
				return;
			}

			$post_id = function_exists('easyel_get_prepared_post_id') 
				? easyel_get_prepared_post_id() 
				: get_the_ID();
			$post_obj = get_post( $post_id );

		} else {
			if ( ($settings['show_comments'] ?? 'no') !== 'yes' ) {
				// Frontend: comments disabled in settings
				return;
			}

			$post_obj = $post;
			if ( ! $post_obj instanceof WP_Post ) {
				echo '<p>' . esc_html__( 'Invalid post object.', 'easy-elements' ) . '</p>';
				return;
			}
		}

		$post = $post_obj;
		setup_postdata( $post );

		echo '<div class="eel-post-comments-widget">';

		if ( post_type_supports( $post->post_type, 'comments' ) ) {
			if ( post_password_required() ) {
				echo '<p>' . esc_html__( 'This post is password protected. Enter the password to view comments.', 'easy-elements' ) . '</p>';
			} else {
				comments_template();
			}
		} else {
			if ( \Elementor\Plugin::$instance->editor->is_edit_mode() ) {
				echo '<p>' . esc_html__( 'Comments are not enabled for this post type.', 'easy-elements' ) . '</p>';
			}
		}

		echo '</div>';

		wp_reset_postdata();
		$post = $original_post;

	}

} 
