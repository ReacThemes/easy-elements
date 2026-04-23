/**
 * Easy Elements - Mini Cart Widget JavaScript
 */

(function ($) {
	'use strict';

	class EELMiniCart {
		constructor($element) {
			this.$element = $element;
			this.cartType = $element.data('cart-type') || 'dropdown';
			this.isOpen = false;
			this.isRemoving = false;
			this.init();
		}

		init() {
			this.bindEvents();
			this.updateCartCount();
		}

		bindEvents() {
			const self = this;

			// Toggle cart
			this.$element.find('.eel-mini-cart-toggle').on('click', function(e) {
				e.preventDefault();
				e.stopPropagation();
				self.toggleCart();
			});

			// Close when clicking outside
			$(document).on('click', function(e) {
				if (!self.$element.is(e.target) && self.$element.has(e.target).length === 0) {
					self.closeCart();
				}
			});

			// WooCommerce: fragments updated (shop page add to cart)
			// Skip during remove to prevent old cart data overriding our update
			$(document.body).on('wc_fragments_refreshed wc_fragments_loaded', function() {
				if (!self.isRemoving) self.updateCartContent();
			});

			// Product added to cart
			$(document.body).on('added_to_cart', function() {
				self.updateCartContent();
			});

			// Cart totals updated
			$(document.body).on('updated_cart_totals', function() {
				self.updateCartContent();
			});

			// Quantity plus/minus buttons
			this.$element.on('click', '.eel-qty-plus, .eel-qty-minus', function(e) {
				e.preventDefault();
				if (self.isRemoving) return;

				const $btn = $(this);
				const cartItemKey = $btn.data('cart-item-key');
				if (!cartItemKey) return;

				const $qtySpan = $btn.closest('.eel-item-quantity').find('.quantity');
				let currentQty = parseInt($qtySpan.text()) || 1;

				if ($btn.hasClass('eel-qty-plus')) {
					currentQty++;
				} else {
					currentQty--;
					if (currentQty < 1) currentQty = 0;
				}

				$qtySpan.text(currentQty);
				self.isRemoving = true;

				$.ajax({
					url: self.getAjaxUrl(),
					type: 'POST',
					data: $.extend({
						action: 'eel_update_cart_quantity',
						cart_item_key: cartItemKey,
						quantity: currentQty
					}, self.getCartSettings()),
					success: function(response) {
						if (response.success) {
							self.$element.find('.eel-mini-cart-content').html(response.data.content);
							self.$element.find('.eel-cart-count').text(response.data.count);
							if (self.$element.data('subtotal-type') !== 'text') {
								self.$element.find('.eel-toggle-subtotal').html(response.data.subtotal);
							}
						}
					},
					complete: function() {
						self.isRemoving = false;
					}
				});
			});

			// Remove item button — single AJAX removes item and returns fresh cart
			this.$element.on('click', '.eel-item-remove .remove', function(e) {
				e.preventDefault();

				if (self.isRemoving) return;

				const $btn        = $(this);
				const cartItemKey = $btn.data('cart_item_key');
				if (!cartItemKey) return;

				self.isRemoving = true;

				// Instantly remove from DOM
				$btn.closest('.eel-cart-item').remove();
				self.$element.find('.eel-cart-count').text(
					self.$element.find('.eel-cart-item').length
				);

				// One AJAX: remove + get updated cart
				$.ajax({
					url: self.getAjaxUrl(),
					type: 'POST',
					data: $.extend({
						action: 'eel_remove_and_get_cart',
						cart_item_key: cartItemKey
					}, self.getCartSettings()),
					success: function(response) {
						if (response.success) {
							self.$element.find('.eel-mini-cart-content').html(response.data.content);
							self.$element.find('.eel-cart-count').text(response.data.count);
							if ( self.$element.data('subtotal-type') !== 'text' ) {
								self.$element.find('.eel-toggle-subtotal').html(response.data.subtotal);
							}
						}
					},
					complete: function() {
						self.isRemoving = false;
					}
				});
			});
		}

		toggleCart() {
			this.isOpen ? this.closeCart() : this.openCart();
		}

		openCart() {
			this.isOpen = true;
			this.$element.addClass('active');
			if (this.cartType === 'modal' || this.cartType === 'offcanvas') {
				this.addModalOverlay();
			}
			this.updateCartContent();
		}

		closeCart() {
			this.isOpen = false;
			this.$element.removeClass('active');
			if (this.cartType === 'modal' || this.cartType === 'offcanvas') {
				this.removeModalOverlay();
			}
		}

		addModalOverlay() {
			if (!$('.eel-mini-cart-overlay').length) {
				$('body').append('<div class="eel-mini-cart-overlay"></div>');
			}
			$('.eel-mini-cart-overlay').addClass('active').on('click', () => this.closeCart());
		}

		removeModalOverlay() {
			$('.eel-mini-cart-overlay').removeClass('active');
		}

		getCartSettings() {
			const el = this.$element;
			const nonce = (typeof eel_mini_cart_params !== 'undefined' && eel_mini_cart_params.nonce)
				? eel_mini_cart_params.nonce
				: '';
			return {
				nonce:          nonce,
				show_view_cart: el.data('show-view-cart') || 'yes',
				show_checkout:  el.data('show-checkout')  || 'yes',
				show_empty_msg: el.data('show-empty-msg') || 'yes',
				empty_text:     el.data('empty-text')     || '',
				view_cart_text: el.data('view-cart-text') || '',
				checkout_text:  el.data('checkout-text')  || '',
			};
		}

		getAjaxUrl() {
			if (typeof eel_mini_cart_params !== 'undefined' && eel_mini_cart_params.ajax_url) {
				return eel_mini_cart_params.ajax_url;
			}
			if (typeof wc_add_to_cart_params !== 'undefined' && wc_add_to_cart_params.ajax_url) {
				return wc_add_to_cart_params.ajax_url;
			}
			if (typeof ajaxurl !== 'undefined') {
				return ajaxurl;
			}
			return '/wp-admin/admin-ajax.php';
		}

		updateCartContent() {
			const self     = this;
			const $content = this.$element.find('.eel-mini-cart-content');

			$.ajax({
				url: self.getAjaxUrl(),
				type: 'POST',
				data: $.extend({ action: 'eel_get_cart_content' }, self.getCartSettings()),
				success: function(response) {
					if (response.success) {
						$content.html(response.data.content);
						self.$element.find('.eel-cart-count').text(response.data.count);
						if ( self.$element.data('subtotal-type') !== 'text' ) {
							self.$element.find('.eel-toggle-subtotal').html(response.data.subtotal);
						}
					}
				}
			});
		}

		updateCartCount() {
			const self = this;

			$.ajax({
				url: self.getAjaxUrl(),
				type: 'POST',
				data: $.extend({ action: 'eel_get_cart_content' }, self.getCartSettings()),
				success: function(response) {
					if (response.success) {
						self.$element.find('.eel-cart-count').text(response.data.count);
						if ( self.$element.data('subtotal-type') !== 'text' ) {
							self.$element.find('.eel-toggle-subtotal').html(response.data.subtotal);
						}
					}
				}
			});
		}
	}

	function initMiniCarts() {
		$('.eel-mini-cart').each(function() {
			if (!$(this).data('eel-mini-cart-init')) {
				new EELMiniCart($(this));
				$(this).data('eel-mini-cart-init', true);
			}
		});
	}

	$(document).ready(function() {
		initMiniCarts();
	});

	$(window).on('elementor/frontend/init', function() {
		elementorFrontend.hooks.addAction('frontend/element_ready/eel-mini-cart.default', function() {
			initMiniCarts();
		});
	});

})(jQuery);
