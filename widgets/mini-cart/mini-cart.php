<?php
namespace Easyel\EasyElements\Widgets;
use Elementor\Controls_Manager;
use Elementor\Widget_Base;
use Elementor\Group_Control_Typography;
use Elementor\Group_Control_Border;
use Elementor\Group_Control_Box_Shadow;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Easyel_Free_Mini_Cart_Widget extends \Elementor\Widget_Base {

	public function get_name() {
		return 'eel-mini-cart';
	}

	public function get_title() {
		return __( 'Mini Cart', 'easy-elements' );
	}

	public function get_icon() {
		return 'easyicon eicon-cart';
	}

	public function get_categories() {
		return [ 'easyelements_category' ];
	}

	public function get_keywords() {
		return [
			'woo',
			'woocommerce',
			'mini cart',
			'cart',
			'shopping cart',
			'header cart',
		];
	}

	public function get_style_depends() {
		return [
			'eel-mini-cart',
		];
	}

	public function get_script_depends() {
		return [ 'eel-mini-cart' ];
	}

	protected function register_controls() {
		if ( ! function_exists( 'WC' ) ) {
			return;
		}

		$this->register_content_controls();
		$this->register_style_controls();
	}

	protected function register_content_controls() {
		$this->start_controls_section(
			'content_section',
			[
				'label' => __( 'Content', 'easy-elements' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'cart_icon',
			[
				'label'   => __( 'Cart Icon', 'easy-elements' ),
				'type'    => Controls_Manager::ICONS,
				'default' => [
					'value'   => 'fas fa-shopping-cart',
					'library' => 'fa-solid',
				],
			]
		);

		$this->add_control(
			'show_cart_count',
			[
				'label'        => __( 'Show Cart Count', 'easy-elements' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => __( 'Show', 'easy-elements' ),
				'label_off'    => __( 'Hide', 'easy-elements' ),
				'return_value' => 'yes',
				'default'      => 'yes',
			]
		);

		$this->add_control(
			'show_subtotal',
			[
				'label'        => __( 'Show Subtotal', 'easy-elements' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => __( 'Show', 'easy-elements' ),
				'label_off'    => __( 'Hide', 'easy-elements' ),
				'return_value' => 'yes',
				'default'      => 'yes',
			]
		);

		$this->add_control(
			'subtotal_display_type',
			[
				'label'     => __( 'Subtotal Display', 'easy-elements' ),
				'type'      => Controls_Manager::SELECT,
				'default'   => 'amount',
				'options'   => [
					'amount' => __( 'Amount', 'easy-elements' ),
					'text'   => __( 'Custom Text', 'easy-elements' ),
				],
				'condition' => [ 'show_subtotal' => 'yes' ],
			]
		);

		$this->add_control(
			'subtotal_custom_text',
			[
				'label'       => __( 'Custom Text', 'easy-elements' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => __( 'My Cart', 'easy-elements' ),
				'placeholder' => __( 'e.g. My Cart', 'easy-elements' ),
				'condition'   => [
					'show_subtotal'         => 'yes',
					'subtotal_display_type' => 'text',
				],
			]
		);

		$this->add_control(
			'cart_type',
			[
				'label'   => __( 'Cart Type', 'easy-elements' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'dropdown',
				'options' => [
					'dropdown'  => __( 'Dropdown', 'easy-elements' ),
					'offcanvas' => __( 'Off Canvas', 'easy-elements' ),
					'modal'     => __( 'Modal', 'easy-elements' ),
				],
			]
		);

		$this->add_control(
			'show_empty_cart',
			[
				'label'        => __( 'Show Empty Cart Message', 'easy-elements' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => __( 'Show', 'easy-elements' ),
				'label_off'    => __( 'Hide', 'easy-elements' ),
				'return_value' => 'yes',
				'default'      => 'yes',
			]
		);

		$this->add_control(
			'empty_cart_text',
			[
				'label'     => __( 'Empty Cart Text', 'easy-elements' ),
				'type'      => Controls_Manager::TEXT,
				'default'   => __( 'Your cart is empty', 'easy-elements' ),
				'condition' => [
					'show_empty_cart' => 'yes',
				],
			]
		);

		$this->add_control(
			'show_checkout_button',
			[
				'label'        => __( 'Show Checkout Button', 'easy-elements' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => __( 'Show', 'easy-elements' ),
				'label_off'    => __( 'Hide', 'easy-elements' ),
				'return_value' => 'yes',
				'default'      => 'yes',
			]
		);

		$this->add_control(
			'checkout_button_text',
			[
				'label'     => __( 'Checkout Button Text', 'easy-elements' ),
				'type'      => Controls_Manager::TEXT,
				'default'   => __( 'Checkout', 'easy-elements' ),
				'condition' => [
					'show_checkout_button' => 'yes',
				],
			]
		);

		$this->add_control(
			'show_view_cart_button',
			[
				'label'        => __( 'Show View Cart Button', 'easy-elements' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => __( 'Show', 'easy-elements' ),
				'label_off'    => __( 'Hide', 'easy-elements' ),
				'return_value' => 'yes',
				'default'      => 'yes',
			]
		);

		$this->add_control(
			'view_cart_button_text',
			[
				'label'     => __( 'View Cart Button Text', 'easy-elements' ),
				'type'      => Controls_Manager::TEXT,
				'default'   => __( 'View Cart', 'easy-elements' ),
				'condition' => [
					'show_view_cart_button' => 'yes',
				],
			]
		);

		$this->end_controls_section();
	}

	protected function register_style_controls() {

		// -------------------------------------------------------
		// Wrapper
		// -------------------------------------------------------
		$this->start_controls_section(
			'wrapper_style_section',
			[
				'label' => __( 'Wrapper', 'easy-elements' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_responsive_control(
			'wrapper_padding',
			[
				'label'      => __( 'Padding', 'easy-elements' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', 'em', '%' ],
				'selectors'  => [
					'{{WRAPPER}} .eel-mini-cart' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_control(
			'wrapper_border_radius',
			[
				'label'      => __( 'Border Radius', 'easy-elements' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors'  => [
					'{{WRAPPER}} .eel-mini-cart' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_control(
			'wrapper_transition',
			[
				'label'      => __( 'Transition Duration (s)', 'easy-elements' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 's' ],
				'range'      => [ 's' => [ 'min' => 0, 'max' => 2, 'step' => 0.1 ] ],
				'default'    => [ 'size' => 0.3, 'unit' => 's' ],
				'selectors'  => [
					'{{WRAPPER}} .eel-mini-cart' => 'transition: all {{SIZE}}{{UNIT}} ease;',
				],
			]
		);

		$this->start_controls_tabs( 'wrapper_tabs' );

		$this->start_controls_tab(
			'wrapper_normal_tab',
			[ 'label' => __( 'Normal', 'easy-elements' ) ]
		);

		$this->add_control(
			'wrapper_bg_color',
			[
				'label'     => __( 'Background Color', 'easy-elements' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [ '{{WRAPPER}} .eel-mini-cart' => 'background-color: {{VALUE}};' ],
			]
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name'     => 'wrapper_border',
				'selector' => '{{WRAPPER}} .eel-mini-cart',
			]
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'wrapper_box_shadow',
				'selector' => '{{WRAPPER}} .eel-mini-cart',
			]
		);

		$this->end_controls_tab();

		$this->start_controls_tab(
			'wrapper_hover_tab',
			[ 'label' => __( 'Hover', 'easy-elements' ) ]
		);

		$this->add_control(
			'wrapper_hover_bg_color',
			[
				'label'     => __( 'Background Color', 'easy-elements' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [ '{{WRAPPER}} .eel-mini-cart:hover' => 'background-color: {{VALUE}};' ],
			]
		);

		$this->add_control(
			'wrapper_hover_border_color',
			[
				'label'     => __( 'Border Color', 'easy-elements' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [ '{{WRAPPER}} .eel-mini-cart:hover' => 'border-color: {{VALUE}};' ],
			]
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'wrapper_hover_box_shadow',
				'selector' => '{{WRAPPER}} .eel-mini-cart:hover',
			]
		);

		$this->end_controls_tab();

		$this->end_controls_tabs();

		$this->end_controls_section();

		// -------------------------------------------------------
		// Icon
		// -------------------------------------------------------
		$this->start_controls_section(
			'icon_style_section',
			[
				'label' => __( 'Icon', 'easy-elements' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_control(
			'icon_color',
			[
				'label'     => __( 'Color', 'easy-elements' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '#333333',
				'selectors' => [
					'{{WRAPPER}} .eel-mini-cart-icon'     => 'color: {{VALUE}};',
					'{{WRAPPER}} .eel-mini-cart-icon svg' => 'fill: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'icon_size',
			[
				'label'      => __( 'Size', 'easy-elements' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', 'em' ],
				'range'      => [ 'px' => [ 'min' => 10, 'max' => 100 ] ],
				'default'    => [ 'size' => 20, 'unit' => 'px' ],
				'selectors'  => [
					'{{WRAPPER}} .eel-mini-cart-icon'     => 'font-size: {{SIZE}}{{UNIT}};',
					'{{WRAPPER}} .eel-mini-cart-icon svg' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_responsive_control(
			'icon_spacing',
			[
				'label'      => __( 'Spacing (right)', 'easy-elements' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'range'      => [ 'px' => [ 'min' => 0, 'max' => 50 ] ],
				'selectors'  => [
					'{{WRAPPER}} .eel-mini-cart-icon' => 'margin-right: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->end_controls_section();

		// -------------------------------------------------------
		// Cart Count Badge
		// -------------------------------------------------------
		$this->start_controls_section(
			'count_style_section',
			[
				'label'     => __( 'Cart Count Badge', 'easy-elements' ),
				'tab'       => Controls_Manager::TAB_STYLE,
				'condition' => [ 'show_cart_count' => 'yes' ],
			]
		);

		$this->add_control(
			'count_color',
			[
				'label'     => __( 'Text Color', 'easy-elements' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '#ffffff',
				'selectors' => [ '{{WRAPPER}} .eel-cart-count' => 'color: {{VALUE}};' ],
			]
		);

		$this->add_control(
			'count_background_color',
			[
				'label'     => __( 'Background Color', 'easy-elements' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '#ff0000',
				'selectors' => [ '{{WRAPPER}} .eel-cart-count' => 'background-color: {{VALUE}};' ],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'count_typography',
				'selector' => '{{WRAPPER}} .eel-cart-count',
			]
		);

		$this->add_responsive_control(
			'count_size',
			[
				'label'      => __( 'Badge Size', 'easy-elements' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'range'      => [ 'px' => [ 'min' => 10, 'max' => 50 ] ],
				'selectors'  => [
					'{{WRAPPER}} .eel-cart-count' => 'min-width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_responsive_control(
			'count_position_top',
			[
				'label'      => __( 'Position Top', 'easy-elements' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'range'      => [ 'px' => [ 'min' => -30, 'max' => 30 ] ],
				'selectors'  => [ '{{WRAPPER}} .eel-cart-count' => 'top: {{SIZE}}{{UNIT}};' ],
			]
		);

		$this->add_responsive_control(
			'count_position_left',
			[
				'label'      => __( 'Position Left', 'easy-elements' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'range'      => [ 'px' => [ 'min' => -30, 'max' => 50 ] ],
				'selectors'  => [ '{{WRAPPER}} .eel-cart-count' => 'left: {{SIZE}}{{UNIT}};' ],
			]
		);

		$this->end_controls_section();

		// -------------------------------------------------------
		// Toggle Subtotal
		// -------------------------------------------------------
		$this->start_controls_section(
			'toggle_subtotal_style_section',
			[
				'label'     => __( 'Subtotal / Label Text', 'easy-elements' ),
				'tab'       => Controls_Manager::TAB_STYLE,
				'condition' => [ 'show_subtotal' => 'yes' ],
			]
		);

		$this->add_control(
			'toggle_subtotal_color',
			[
				'label'     => __( 'Color', 'easy-elements' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [ '{{WRAPPER}} .eel-toggle-subtotal' => 'color: {{VALUE}};' ],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'toggle_subtotal_typography',
				'selector' => '{{WRAPPER}} .eel-toggle-subtotal',
			]
		);

		$this->add_responsive_control(
			'toggle_subtotal_spacing',
			[
				'label'      => __( 'Spacing (left)', 'easy-elements' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'range'      => [ 'px' => [ 'min' => 0, 'max' => 50 ] ],
				'selectors'  => [ '{{WRAPPER}} .eel-toggle-subtotal' => 'margin-left: {{SIZE}}{{UNIT}};' ],
			]
		);

		$this->end_controls_section();

		// -------------------------------------------------------
		// Cart Content Panel
		// -------------------------------------------------------
		$this->start_controls_section(
			'cart_content_style_section',
			[
				'label' => __( 'Cart Content Panel', 'easy-elements' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_control(
			'cart_content_width',
			[
				'label'      => __( 'Panel Width', 'easy-elements' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', 'vw' ],
				'range'      => [ 'px' => [ 'min' => 200, 'max' => 800 ] ],
				'selectors'  => [
					'{{WRAPPER}} .eel-mini-cart-dropdown .eel-mini-cart-content'  => 'min-width: {{SIZE}}{{UNIT}};',
					'{{WRAPPER}} .eel-mini-cart-offcanvas .eel-mini-cart-content' => 'width: {{SIZE}}{{UNIT}};',
					'{{WRAPPER}} .eel-mini-cart-modal .eel-mini-cart-content'     => 'min-width: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_control(
			'cart_content_background',
			[
				'label'     => __( 'Background Color', 'easy-elements' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '#ffffff',
				'selectors' => [ '{{WRAPPER}} .eel-mini-cart-content' => 'background-color: {{VALUE}};' ],
			]
		);

		$this->add_responsive_control(
			'cart_content_padding',
			[
				'label'      => __( 'Padding', 'easy-elements' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', 'em' ],
				'selectors'  => [
					'{{WRAPPER}} .eel-mini-cart-content' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name'     => 'cart_content_border',
				'selector' => '{{WRAPPER}} .eel-mini-cart-content',
			]
		);

		$this->add_control(
			'cart_content_border_radius',
			[
				'label'      => __( 'Border Radius', 'easy-elements' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors'  => [
					'{{WRAPPER}} .eel-mini-cart-content' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'cart_content_box_shadow',
				'selector' => '{{WRAPPER}} .eel-mini-cart-content',
			]
		);

		$this->add_control(
			'cart_items_max_height',
			[
				'label'      => __( 'Items List Max Height', 'easy-elements' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', 'vh' ],
				'range'      => [ 'px' => [ 'min' => 100, 'max' => 800 ] ],
				'selectors'  => [
					'{{WRAPPER}} .eel-cart-items'                        => 'max-height: {{SIZE}}{{UNIT}};',
					'{{WRAPPER}} .eel-mini-cart-offcanvas .eel-cart-items' => 'max-height: {{SIZE}}{{UNIT}};',
					'{{WRAPPER}} .eel-mini-cart-modal .eel-cart-items'    => 'max-height: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->end_controls_section();

		// -------------------------------------------------------
		// Cart Items
		// -------------------------------------------------------
		$this->start_controls_section(
			'cart_items_style_section',
			[
				'label' => __( 'Cart Items', 'easy-elements' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_responsive_control(
			'item_padding',
			[
				'label'      => __( 'Item Padding', 'easy-elements' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', 'em' ],
				'selectors'  => [ '{{WRAPPER}} .eel-cart-item' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ],
			]
		);

		$this->add_control(
			'item_divider_color',
			[
				'label'     => __( 'Divider Color', 'easy-elements' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [ '{{WRAPPER}} .eel-cart-item' => 'border-bottom-color: {{VALUE}};' ],
			]
		);

		$this->add_control(
			'item_image_size',
			[
				'label'      => __( 'Image Size', 'easy-elements' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'range'      => [ 'px' => [ 'min' => 30, 'max' => 150 ] ],
				'selectors'  => [
					'{{WRAPPER}} .eel-item-image' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_control(
			'item_title_color',
			[
				'label'     => __( 'Title Color', 'easy-elements' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .eel-item-title'   => 'color: {{VALUE}};',
					'{{WRAPPER}} .eel-item-title a' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'item_title_hover_color',
			[
				'label'     => __( 'Title Hover Color', 'easy-elements' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .eel-item-title a:hover' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'item_title_typography',
				'label'    => __( 'Title Typography', 'easy-elements' ),
				'selector' => '{{WRAPPER}} .eel-item-title',
			]
		);

		$this->add_control(
			'item_price_color',
			[
				'label'     => __( 'Price Color', 'easy-elements' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [ '{{WRAPPER}} .eel-item-price' => 'color: {{VALUE}};' ],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'item_price_typography',
				'label'    => __( 'Price Typography', 'easy-elements' ),
				'selector' => '{{WRAPPER}} .eel-item-price',
			]
		);

		$this->add_control(
			'item_quantity_color',
			[
				'label'     => __( 'Quantity Color', 'easy-elements' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [ '{{WRAPPER}} .eel-item-quantity' => 'color: {{VALUE}};' ],
			]
		);

		$this->end_controls_section();

		// -------------------------------------------------------
		// Remove Button
		// -------------------------------------------------------
		$this->start_controls_section(
			'remove_button_style_section',
			[
				'label' => __( 'Remove Button', 'easy-elements' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_control(
			'remove_color',
			[
				'label'     => __( 'Color', 'easy-elements' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [ '{{WRAPPER}} .eel-item-remove .remove' => 'color: {{VALUE}};' ],
			]
		);

		$this->add_control(
			'remove_bg_color',
			[
				'label'     => __( 'Background Color', 'easy-elements' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [ '{{WRAPPER}} .eel-item-remove .remove' => 'background-color: {{VALUE}};' ],
			]
		);

		$this->add_control(
			'remove_hover_color',
			[
				'label'     => __( 'Hover Color', 'easy-elements' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [ '{{WRAPPER}} .eel-item-remove .remove:hover' => 'color: {{VALUE}};' ],
			]
		);

		$this->add_control(
			'remove_hover_bg_color',
			[
				'label'     => __( 'Hover Background Color', 'easy-elements' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [ '{{WRAPPER}} .eel-item-remove .remove:hover' => 'background-color: {{VALUE}};' ],
			]
		);

		$this->end_controls_section();

		// -------------------------------------------------------
		// Footer Subtotal
		// -------------------------------------------------------
		$this->start_controls_section(
			'footer_subtotal_style_section',
			[
				'label' => __( 'Footer Subtotal', 'easy-elements' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_control(
			'footer_subtotal_color',
			[
				'label'     => __( 'Color', 'easy-elements' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [ '{{WRAPPER}} .eel-cart-footer .eel-cart-subtotal' => 'color: {{VALUE}};' ],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'footer_subtotal_typography',
				'selector' => '{{WRAPPER}} .eel-cart-footer .eel-cart-subtotal',
			]
		);

		$this->add_control(
			'footer_divider_color',
			[
				'label'     => __( 'Top Divider Color', 'easy-elements' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [ '{{WRAPPER}} .eel-cart-footer' => 'border-top-color: {{VALUE}};' ],
			]
		);

		$this->add_responsive_control(
			'footer_padding',
			[
				'label'      => __( 'Padding', 'easy-elements' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', 'em' ],
				'selectors'  => [ '{{WRAPPER}} .eel-cart-footer' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ],
			]
		);

		$this->end_controls_section();

		// -------------------------------------------------------
		// View Cart Button
		// -------------------------------------------------------
		$this->start_controls_section(
			'view_cart_button_style_section',
			[
				'label'     => __( 'View Cart Button', 'easy-elements' ),
				'tab'       => Controls_Manager::TAB_STYLE,
				'condition' => [ 'show_view_cart_button' => 'yes' ],
			]
		);

		$this->add_control(
			'view_cart_color',
			[
				'label'     => __( 'Text Color', 'easy-elements' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '#333333',
				'selectors' => [ '{{WRAPPER}} .eel-view-cart-button' => 'color: {{VALUE}};' ],
			]
		);

		$this->add_control(
			'view_cart_bg_color',
			[
				'label'     => __( 'Background Color', 'easy-elements' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '#f5f5f5',
				'selectors' => [ '{{WRAPPER}} .eel-view-cart-button' => 'background-color: {{VALUE}};' ],
			]
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name'     => 'view_cart_border',
				'selector' => '{{WRAPPER}} .eel-view-cart-button',
			]
		);

		$this->add_control(
			'view_cart_border_radius',
			[
				'label'      => __( 'Border Radius', 'easy-elements' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors'  => [ '{{WRAPPER}} .eel-view-cart-button' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'view_cart_typography',
				'selector' => '{{WRAPPER}} .eel-view-cart-button',
			]
		);

		$this->add_responsive_control(
			'view_cart_padding',
			[
				'label'      => __( 'Padding', 'easy-elements' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', 'em' ],
				'selectors'  => [ '{{WRAPPER}} .eel-view-cart-button' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ],
			]
		);

		$this->add_control(
			'view_cart_hover_color',
			[
				'label'     => __( 'Hover Text Color', 'easy-elements' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [ '{{WRAPPER}} .eel-view-cart-button:hover' => 'color: {{VALUE}};' ],
			]
		);

		$this->add_control(
			'view_cart_hover_bg_color',
			[
				'label'     => __( 'Hover Background Color', 'easy-elements' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '#e0e0e0',
				'selectors' => [ '{{WRAPPER}} .eel-view-cart-button:hover' => 'background-color: {{VALUE}};' ],
			]
		);

		$this->end_controls_section();

		// -------------------------------------------------------
		// Checkout Button
		// -------------------------------------------------------
		$this->start_controls_section(
			'checkout_button_style_section',
			[
				'label'     => __( 'Checkout Button', 'easy-elements' ),
				'tab'       => Controls_Manager::TAB_STYLE,
				'condition' => [ 'show_checkout_button' => 'yes' ],
			]
		);

		$this->add_control(
			'checkout_color',
			[
				'label'     => __( 'Text Color', 'easy-elements' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '#ffffff',
				'selectors' => [ '{{WRAPPER}} .eel-checkout-button' => 'color: {{VALUE}};' ],
			]
		);

		$this->add_control(
			'checkout_bg_color',
			[
				'label'     => __( 'Background Color', 'easy-elements' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '#629D23',
				'selectors' => [ '{{WRAPPER}} .eel-checkout-button' => 'background-color: {{VALUE}};' ],
			]
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name'     => 'checkout_border',
				'selector' => '{{WRAPPER}} .eel-checkout-button',
			]
		);

		$this->add_control(
			'checkout_border_radius',
			[
				'label'      => __( 'Border Radius', 'easy-elements' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors'  => [ '{{WRAPPER}} .eel-checkout-button' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'checkout_typography',
				'selector' => '{{WRAPPER}} .eel-checkout-button',
			]
		);

		$this->add_responsive_control(
			'checkout_padding',
			[
				'label'      => __( 'Padding', 'easy-elements' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', 'em' ],
				'selectors'  => [ '{{WRAPPER}} .eel-checkout-button' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ],
			]
		);

		$this->add_control(
			'checkout_hover_color',
			[
				'label'     => __( 'Hover Text Color', 'easy-elements' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [ '{{WRAPPER}} .eel-checkout-button:hover' => 'color: {{VALUE}};' ],
			]
		);

		$this->add_control(
			'checkout_hover_bg_color',
			[
				'label'     => __( 'Hover Background Color', 'easy-elements' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '#629D23',
				'selectors' => [ '{{WRAPPER}} .eel-checkout-button:hover' => 'background-color: {{VALUE}};' ],
			]
		);

		$this->end_controls_section();

		// -------------------------------------------------------
		// Empty Cart
		// -------------------------------------------------------
		$this->start_controls_section(
			'empty_cart_style_section',
			[
				'label'     => __( 'Empty Cart', 'easy-elements' ),
				'tab'       => Controls_Manager::TAB_STYLE,
				'condition' => [ 'show_empty_cart' => 'yes' ],
			]
		);

		$this->add_control(
			'empty_cart_color',
			[
				'label'     => __( 'Text Color', 'easy-elements' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [ '{{WRAPPER}} .eel-empty-cart' => 'color: {{VALUE}};' ],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'empty_cart_typography',
				'selector' => '{{WRAPPER}} .eel-empty-cart',
			]
		);

		$this->add_responsive_control(
			'empty_cart_padding',
			[
				'label'      => __( 'Padding', 'easy-elements' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', 'em' ],
				'selectors'  => [ '{{WRAPPER}} .eel-empty-cart' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ],
			]
		);

		$this->end_controls_section();
	}

	protected function render() {
		if ( ! function_exists( 'WC' ) ) {
			echo '<p>' . esc_html__( 'WooCommerce is not active.', 'easy-elements' ) . '</p>';
			return;
		}

		$settings = $this->get_settings_for_display();

		$cart_count    = ( WC()->cart ) ? WC()->cart->get_cart_contents_count() : 0;
		$cart_subtotal = ( WC()->cart ) ? WC()->cart->get_cart_subtotal() : '';

		$this->add_render_attribute( 'mini-cart', 'class', 'eel-mini-cart' );
		$this->add_render_attribute( 'mini-cart', 'data-cart-type', $settings['cart_type'] );

		$this->add_render_attribute( 'mini-cart', 'data-show-count', $settings['show_cart_count'] );
		$this->add_render_attribute( 'mini-cart', 'data-show-subtotal', $settings['show_subtotal'] );
		$this->add_render_attribute( 'mini-cart', 'data-subtotal-type', $settings['subtotal_display_type'] ?? 'amount' );
		$this->add_render_attribute( 'mini-cart', 'data-show-view-cart', $settings['show_view_cart_button'] );
		$this->add_render_attribute( 'mini-cart', 'data-show-checkout', $settings['show_checkout_button'] );
		$this->add_render_attribute( 'mini-cart', 'data-show-empty-msg', $settings['show_empty_cart'] );
		$this->add_render_attribute( 'mini-cart', 'data-empty-text', $settings['empty_cart_text'] );
		$this->add_render_attribute( 'mini-cart', 'data-view-cart-text', $settings['view_cart_button_text'] );
		$this->add_render_attribute( 'mini-cart', 'data-checkout-text', $settings['checkout_button_text'] );

		if ( $settings['cart_type'] === 'dropdown' ) {
			$this->add_render_attribute( 'mini-cart', 'class', 'eel-mini-cart-dropdown' );
		} elseif ( $settings['cart_type'] === 'offcanvas' ) {
			$this->add_render_attribute( 'mini-cart', 'class', 'eel-mini-cart-offcanvas' );
		} elseif ( $settings['cart_type'] === 'modal' ) {
			$this->add_render_attribute( 'mini-cart', 'class', 'eel-mini-cart-modal' );
		}
		?>
		<div <?php echo $this->get_render_attribute_string( 'mini-cart' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
			<div class="eel-mini-cart-toggle">
				<span class="eel-mini-cart-icon">
					<?php \Elementor\Icons_Manager::render_icon( $settings['cart_icon'], [ 'aria-hidden' => 'true' ] ); ?>
				</span>
				<?php if ( $settings['show_cart_count'] === 'yes' ) : ?>
					<span class="eel-cart-count"><?php echo esc_html( $cart_count ); ?></span>
				<?php endif; ?>
				<?php if ( $settings['show_subtotal'] === 'yes' ) : ?>
					<?php if ( isset( $settings['subtotal_display_type'] ) && $settings['subtotal_display_type'] === 'text' ) : ?>
						<span class="eel-toggle-subtotal eel-toggle-subtotal--text"><?php echo esc_html( $settings['subtotal_custom_text'] ?? __( 'My Cart', 'easy-elements' ) ); ?></span>
					<?php else : ?>
						<span class="eel-toggle-subtotal eel-toggle-subtotal--amount"><?php echo wp_kses_post( $cart_subtotal ); ?></span>
					<?php endif; ?>
				<?php endif; ?>
			</div>

			<div class="eel-mini-cart-content">
				<?php $this->render_cart_items( $settings ); ?>
			</div>
		</div>
		<?php
	}

	protected function render_cart_items( $settings = [] ) {
		if ( ! function_exists( 'WC' ) || ! WC()->cart ) {
			return;
		}

		$cart_count = WC()->cart->get_cart_contents_count();

		if ( $cart_count > 0 ) {
			?>
			<div class="eel-cart-items">
				<?php
				foreach ( WC()->cart->get_cart() as $cart_item_key => $cart_item ) {
					$_product   = apply_filters( 'woocommerce_cart_item_product', $cart_item['data'], $cart_item, $cart_item_key );
					$product_id = apply_filters( 'woocommerce_cart_item_product_id', $cart_item['product_id'], $cart_item, $cart_item_key );

					if ( ! $_product || ! $_product->exists() || $cart_item['quantity'] <= 0 ) {
						continue;
					}

					if ( ! apply_filters( 'woocommerce_widget_cart_item_visible', true, $cart_item, $cart_item_key ) ) {
						continue;
					}

					$product_name      = apply_filters( 'woocommerce_cart_item_name', $_product->get_name(), $cart_item, $cart_item_key );
					$thumbnail         = apply_filters( 'woocommerce_cart_item_thumbnail', $_product->get_image(), $cart_item, $cart_item_key );
					$product_price     = apply_filters( 'woocommerce_cart_item_price', WC()->cart->get_product_price( $_product ), $cart_item, $cart_item_key );
					$product_permalink = apply_filters( 'woocommerce_cart_item_permalink', $_product->is_visible() ? $_product->get_permalink( $cart_item ) : '', $cart_item, $cart_item_key );
					$line_total        = $cart_item['line_total'] + $cart_item['line_tax'];
					?>
					<div class="eel-cart-item" data-line-total="<?php echo esc_attr( $line_total ); ?>" data-formatted-total="<?php echo esc_attr( wp_strip_all_tags( wc_price( $line_total ) ) ); ?>">
						<div class="eel-item-image">
							<?php echo wp_kses_post( $thumbnail ); ?>
						</div>
						<div class="eel-item-details">
							<h4 class="eel-item-title">
								<?php if ( empty( $product_permalink ) ) : ?>
									<?php echo wp_kses_post( $product_name ); ?>
								<?php else : ?>
									<a href="<?php echo esc_url( $product_permalink ); ?>">
										<?php echo wp_kses_post( $product_name ); ?>
									</a>
								<?php endif; ?>
							</h4>
							<div class="eel-item-price"><?php echo wp_kses_post( $product_price ); ?></div>
							<div class="eel-item-quantity">
								<button type="button" class="eel-qty-btn eel-qty-minus" aria-label="<?php esc_attr_e( 'Decrease quantity', 'easy-elements' ); ?>" data-cart-item-key="<?php echo esc_attr( $cart_item_key ); ?>"><svg width="12" height="12" viewBox="0 0 12 12" aria-hidden="true" focusable="false"><path d="M1 6h10" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg></button>
								<span class="quantity"><?php echo esc_html( $cart_item['quantity'] ); ?></span>
								<button type="button" class="eel-qty-btn eel-qty-plus" aria-label="<?php esc_attr_e( 'Increase quantity', 'easy-elements' ); ?>" data-cart-item-key="<?php echo esc_attr( $cart_item_key ); ?>"><svg width="12" height="12" viewBox="0 0 12 12" aria-hidden="true" focusable="false"><path d="M1 6h10M6 1v10" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg></button>
							</div>
						</div>
						<div class="eel-item-remove">
							<?php
							echo apply_filters( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
								'woocommerce_cart_item_remove_link',
								sprintf(
									'<a href="%s" class="remove" aria-label="%s" data-product_id="%s" data-cart_item_key="%s" data-product_sku="%s">&times;</a>',
									esc_url( wc_get_cart_remove_url( $cart_item_key ) ),
									esc_attr__( 'Remove this item', 'woocommerce' ),
									esc_attr( $product_id ),
									esc_attr( $cart_item_key ),
									esc_attr( $_product->get_sku() )
								),
								$cart_item_key
							);
							?>
						</div>
					</div>
					<?php
				}
				?>
			</div>

			<div class="eel-cart-footer">
				<div class="eel-cart-subtotal">
					<strong><?php esc_html_e( 'Subtotal:', 'easy-elements' ); ?></strong>
					<span><?php echo wp_kses_post( WC()->cart->get_cart_subtotal() ); ?></span>
				</div>

				<div class="eel-cart-buttons">
					<?php if ( ! isset( $settings['show_view_cart_button'] ) || $settings['show_view_cart_button'] === 'yes' ) : ?>
						<a href="<?php echo esc_url( wc_get_cart_url() ); ?>" class="eel-cart-button eel-view-cart-button">
							<?php echo esc_html( isset( $settings['view_cart_button_text'] ) ? $settings['view_cart_button_text'] : __( 'View Cart', 'easy-elements' ) ); ?>
						</a>
					<?php endif; ?>

					<?php if ( ! isset( $settings['show_checkout_button'] ) || $settings['show_checkout_button'] === 'yes' ) : ?>
						<a href="<?php echo esc_url( wc_get_checkout_url() ); ?>" class="eel-cart-button eel-checkout-button">
							<?php echo esc_html( isset( $settings['checkout_button_text'] ) ? $settings['checkout_button_text'] : __( 'Checkout', 'easy-elements' ) ); ?>
						</a>
					<?php endif; ?>
				</div>
			</div>
			<?php
		} else {
			$empty_text = isset( $settings['empty_cart_text'] ) ? $settings['empty_cart_text'] : __( 'Your cart is empty', 'easy-elements' );
			$show_empty = ! isset( $settings['show_empty_cart'] ) || $settings['show_empty_cart'] === 'yes';

			if ( $show_empty ) {
				?>
				<div class="eel-empty-cart">
					<?php echo esc_html( $empty_text ); ?>
				</div>
				<?php
			}
		}
	}

	protected function content_template() {
		?>
		<#
		var cartCount = 0;
		var cartSubtotal = '';
		#>
		<div class="eel-mini-cart eel-mini-cart-{{ settings.cart_type }}"
			data-cart-type="{{ settings.cart_type }}"
			data-show-count="{{ settings.show_cart_count }}"
			data-show-subtotal="{{ settings.show_subtotal }}">

			<div class="eel-mini-cart-toggle">
				<span class="eel-mini-cart-icon">
					<# if ( settings.cart_icon && settings.cart_icon.value ) { #>
						<i class="{{ settings.cart_icon.value }}" aria-hidden="true"></i>
					<# } else { #>
						<i class="fas fa-shopping-cart" aria-hidden="true"></i>
					<# } #>
				</span>
				<# if ( settings.show_cart_count === 'yes' ) { #>
					<span class="eel-cart-count">{{ cartCount }}</span>
				<# } #>
				<# if ( settings.show_subtotal === 'yes' ) { #>
					<# if ( settings.subtotal_display_type === 'text' ) { #>
						<span class="eel-toggle-subtotal eel-toggle-subtotal--text">{{ settings.subtotal_custom_text || 'My Cart' }}</span>
					<# } else { #>
						<span class="eel-toggle-subtotal eel-toggle-subtotal--amount">{{ cartSubtotal }}</span>
					<# } #>
				<# } #>
			</div>

			<div class="eel-mini-cart-content">
				<# if ( settings.show_empty_cart === 'yes' ) { #>
					<div class="eel-empty-cart">
						{{ settings.empty_cart_text }}
					</div>
				<# } #>
			</div>
		</div>
		<?php
	}
}

// AJAX handlers are registered in plugin.php to ensure they load on all pages.
// Do not register duplicate handlers here.