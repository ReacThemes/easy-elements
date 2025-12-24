<?php
use Elementor\Controls_Manager;
use Elementor\Widget_Base;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if( class_exists("Easyel_Free_Post_content_Widget")) {
	return;
}

class Easyel_Free_Post_content_Widget extends \Elementor\Widget_Base {

	public function get_name() {
		return 'eel-post-content';
	}

	public function get_title() {
		return __( 'Post Content', 'easy-elements' );
	}

	public function get_icon() {
		return 'easyicon easyelIcon-post-content';
	}

	public function get_categories() {
		return [ 'easyelements_category_pro' ];
	}

	public function get_keywords() {
        return [ 'post', 'content', 'link', 'click', 'text' ];
    }

	protected function register_controls() {

	    $this->start_controls_section(
	        'content_section',
	        [
	            'label' => esc_html__('Post Content Settings', 'easy-elements'),
	            'tab' => Controls_Manager::TAB_CONTENT,
	        ]
	    );
		
		$this->add_control(
			'content_color',
			[
				'label' => esc_html__('Color', 'easy-elements'),
				'type' => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .eel-post-content' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			[
				'name' => 'content_typography',
				'selector' => '{{WRAPPER}} .eel-post-content',
			]
		);
		
		$this->end_controls_section();

	}

	protected function render() {
		global $post;

		$is_editor = defined('ELEMENTOR_VERSION') && \Elementor\Plugin::$instance->editor->is_edit_mode();

		$post_id = function_exists('easyel_get_prepared_post_id') ? easyel_get_prepared_post_id() : get_the_ID();

		$post_obj = get_post($post_id);
		if ( ! $post_obj instanceof WP_Post ) {
			echo $is_editor 
				? '<p>' . esc_html__('Post content will appear here on the frontend.', 'easy-elements') . '</p>'
				: '';
			return;
		}

		$original_post = $post;
		$post = $post_obj;
		setup_postdata($post);

		echo '<div class="eel-post-content">';
		if ($is_editor) {
			// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			echo apply_filters('the_content', $post->post_content);
		} else {
			$content = \Elementor\Plugin::$instance->frontend->get_builder_content_for_display($post_id);
			if (empty($content)) {
				
				$content = apply_filters('the_content', $post->post_content);
			}
			// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			echo $content;
		}
		echo '</div>';

		// Restore original $post
		wp_reset_postdata();
		$post = $original_post;
	}
}
