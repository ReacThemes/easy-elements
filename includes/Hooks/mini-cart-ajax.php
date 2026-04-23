<?php
if ( ! defined( 'ABSPATH' ) ) exit;

/**
 * Mini Cart AJAX Handlers
 *
 * Registered early in the plugin bootstrap so they are available
 * on every request — including admin-ajax.php — not just when
 * Elementor loads its widgets.
 */

// Register the AJAX actions ALWAYS — no early bail. The function definitions
// below are wrapped in function_exists so a duplicate include cannot fatal,
// but the action registration must always run so the handlers fire.
add_action( 'wp_ajax_eel_get_cart_content',           'eel_ajax_get_cart_content' );
add_action( 'wp_ajax_nopriv_eel_get_cart_content',    'eel_ajax_get_cart_content' );
add_action( 'wp_ajax_eel_remove_and_get_cart',        'eel_ajax_remove_and_get_cart' );
add_action( 'wp_ajax_nopriv_eel_remove_and_get_cart', 'eel_ajax_remove_and_get_cart' );
add_action( 'wp_ajax_eel_update_cart_quantity',        'eel_ajax_update_cart_quantity' );
add_action( 'wp_ajax_nopriv_eel_update_cart_quantity', 'eel_ajax_update_cart_quantity' );

/**
 * Register mini cart fragments so WooCommerce auto-refreshes the count and
 * subtotal in our mini cart whenever a product is added/removed via AJAX.
 */
add_filter( 'woocommerce_add_to_cart_fragments', 'eel_mini_cart_add_fragments' );

/**
 * Verify the mini cart AJAX nonce. Sends a JSON error and dies if invalid.
 */
if ( ! function_exists( 'eel_mini_cart_verify_nonce' ) ) {
    function eel_mini_cart_verify_nonce() {
        $nonce = isset( $_REQUEST['nonce'] ) ? sanitize_text_field( wp_unslash( $_REQUEST['nonce'] ) ) : '';
        if ( ! wp_verify_nonce( $nonce, 'eel_mini_cart_nonce' ) ) {
            wp_send_json_error( [ 'message' => __( 'Security check failed.', 'easy-elements' ) ], 403 );
        }
    }
}

/**
 * Return current cart items, count and subtotal as JSON.
 */
if ( ! function_exists( 'eel_ajax_get_cart_content' ) ) {
function eel_ajax_get_cart_content() {
    eel_mini_cart_verify_nonce();

    if ( ! function_exists( 'WC' ) || ! WC()->cart ) {
        wp_send_json_error( [ 'message' => __( 'WooCommerce is not active.', 'easy-elements' ) ] );
    }

    WC()->cart->calculate_totals();

    $show_view_cart = isset( $_POST['show_view_cart'] ) ? sanitize_text_field( wp_unslash( $_POST['show_view_cart'] ) ) : 'yes';
    $show_checkout  = isset( $_POST['show_checkout'] )  ? sanitize_text_field( wp_unslash( $_POST['show_checkout'] ) )  : 'yes';
    $show_empty_msg = isset( $_POST['show_empty_msg'] ) ? sanitize_text_field( wp_unslash( $_POST['show_empty_msg'] ) ) : 'yes';
    $empty_text     = isset( $_POST['empty_text'] )     ? sanitize_text_field( wp_unslash( $_POST['empty_text'] ) )     : __( 'Your cart is empty', 'easy-elements' );
    $view_cart_text = ( isset( $_POST['view_cart_text'] ) && $_POST['view_cart_text'] !== '' ) ? sanitize_text_field( wp_unslash( $_POST['view_cart_text'] ) ) : __( 'View Cart', 'easy-elements' );
    $checkout_text  = ( isset( $_POST['checkout_text'] )  && $_POST['checkout_text']  !== '' ) ? sanitize_text_field( wp_unslash( $_POST['checkout_text'] ) )  : __( 'Checkout', 'easy-elements' );

    ob_start();
    $cart_count = WC()->cart->get_cart_contents_count();

    if ( $cart_count > 0 ) {
        echo '<div class="eel-cart-items">';
        foreach ( WC()->cart->get_cart() as $cart_item_key => $cart_item ) {
            $_product   = apply_filters( 'woocommerce_cart_item_product', $cart_item['data'], $cart_item, $cart_item_key );
            $product_id = apply_filters( 'woocommerce_cart_item_product_id', $cart_item['product_id'], $cart_item, $cart_item_key );

            if ( ! $_product || ! $_product->exists() || $cart_item['quantity'] <= 0 ) continue;
            if ( ! apply_filters( 'woocommerce_widget_cart_item_visible', true, $cart_item, $cart_item_key ) ) continue;

            $product_name      = apply_filters( 'woocommerce_cart_item_name', $_product->get_name(), $cart_item, $cart_item_key );
            $thumbnail         = apply_filters( 'woocommerce_cart_item_thumbnail', $_product->get_image(), $cart_item, $cart_item_key );
            $product_price     = apply_filters( 'woocommerce_cart_item_price', WC()->cart->get_product_price( $_product ), $cart_item, $cart_item_key );
            $product_permalink = apply_filters( 'woocommerce_cart_item_permalink', $_product->is_visible() ? $_product->get_permalink( $cart_item ) : '', $cart_item, $cart_item_key );
            $line_total        = $cart_item['line_total'] + $cart_item['line_tax'];
            $remove_link       = apply_filters(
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
            <div class="eel-cart-item" data-line-total="<?php echo esc_attr( $line_total ); ?>">
                <div class="eel-item-image"><?php echo wp_kses_post( $thumbnail ); ?></div>
                <div class="eel-item-details">
                    <h4 class="eel-item-title">
                        <?php if ( $product_permalink ) : ?>
                            <a href="<?php echo esc_url( $product_permalink ); ?>"><?php echo wp_kses_post( $product_name ); ?></a>
                        <?php else : ?>
                            <?php echo wp_kses_post( $product_name ); ?>
                        <?php endif; ?>
                    </h4>
                    <div class="eel-item-price"><?php echo wp_kses_post( $product_price ); ?></div>
                    <div class="eel-item-quantity">
                        <button type="button" class="eel-qty-btn eel-qty-minus" aria-label="<?php esc_attr_e( 'Decrease quantity', 'easy-elements' ); ?>" data-cart-item-key="<?php echo esc_attr( $cart_item_key ); ?>"><svg width="12" height="12" viewBox="0 0 12 12" aria-hidden="true" focusable="false"><path d="M1 6h10" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg></button>
                        <span class="quantity"><?php echo esc_html( $cart_item['quantity'] ); ?></span>
                        <button type="button" class="eel-qty-btn eel-qty-plus" aria-label="<?php esc_attr_e( 'Increase quantity', 'easy-elements' ); ?>" data-cart-item-key="<?php echo esc_attr( $cart_item_key ); ?>"><svg width="12" height="12" viewBox="0 0 12 12" aria-hidden="true" focusable="false"><path d="M1 6h10M6 1v10" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg></button>
                    </div>
                </div>
                <div class="eel-item-remove"><?php echo wp_kses_post( $remove_link ); ?></div>
            </div>
            <?php
        }
        echo '</div>';
        ?>
        <div class="eel-cart-footer">
            <div class="eel-cart-subtotal">
                <strong><?php esc_html_e( 'Subtotal:', 'easy-elements' ); ?></strong>
                <span><?php echo wp_kses_post( WC()->cart->get_cart_subtotal() ); ?></span>
            </div>
            <div class="eel-cart-buttons">
                <?php if ( $show_view_cart === 'yes' ) : ?>
                    <a href="<?php echo esc_url( wc_get_cart_url() ); ?>" class="eel-cart-button eel-view-cart-button"><?php echo esc_html( $view_cart_text ); ?></a>
                <?php endif; ?>
                <?php if ( $show_checkout === 'yes' ) : ?>
                    <a href="<?php echo esc_url( wc_get_checkout_url() ); ?>" class="eel-cart-button eel-checkout-button"><?php echo esc_html( $checkout_text ); ?></a>
                <?php endif; ?>
            </div>
        </div>
        <?php
    } else {
        if ( $show_empty_msg === 'yes' ) {
            echo '<div class="eel-empty-cart">' . esc_html( $empty_text ) . '</div>';
        }
    }

    $content = ob_get_clean();

    wp_send_json_success( [
        'content'  => $content,
        'count'    => WC()->cart->get_cart_contents_count(),
        'subtotal' => WC()->cart->get_cart_subtotal(),
    ] );
}
}

/**
 * Remove item from cart AND return updated cart content in one request.
 */
if ( ! function_exists( 'eel_ajax_remove_and_get_cart' ) ) {
function eel_ajax_remove_and_get_cart() {
    eel_mini_cart_verify_nonce();

    if ( ! function_exists( 'WC' ) || ! WC()->cart ) {
        wp_send_json_error( [ 'message' => __( 'WooCommerce is not active.', 'easy-elements' ) ] );
    }

    $cart_item_key = isset( $_POST['cart_item_key'] ) ? sanitize_text_field( wp_unslash( $_POST['cart_item_key'] ) ) : '';

    if ( $cart_item_key ) {
        WC()->cart->remove_cart_item( $cart_item_key );
        WC()->cart->calculate_totals();
    }

    eel_ajax_get_cart_content();
}
}

/**
 * Update cart item quantity and return updated cart content.
 */
if ( ! function_exists( 'eel_ajax_update_cart_quantity' ) ) {
function eel_ajax_update_cart_quantity() {
    eel_mini_cart_verify_nonce();

    if ( ! function_exists( 'WC' ) || ! WC()->cart ) {
        wp_send_json_error( [ 'message' => __( 'WooCommerce is not active.', 'easy-elements' ) ] );
    }

    $cart_item_key = isset( $_POST['cart_item_key'] ) ? sanitize_text_field( wp_unslash( $_POST['cart_item_key'] ) ) : '';
    $quantity      = isset( $_POST['quantity'] ) ? absint( wp_unslash( $_POST['quantity'] ) ) : 1;

    if ( $cart_item_key ) {
        if ( $quantity <= 0 ) {
            WC()->cart->remove_cart_item( $cart_item_key );
        } else {
            WC()->cart->set_quantity( $cart_item_key, $quantity );
        }
        WC()->cart->calculate_totals();
    }

    eel_ajax_get_cart_content();
}
}

/**
 * Provide WooCommerce fragments for the mini cart toggle (count + subtotal).
 * WC sends these in its AJAX add-to-cart response and replaces matching
 * elements on the page automatically — no extra AJAX call needed.
 *
 * @param array $fragments Existing fragments.
 * @return array Modified fragments.
 */
if ( ! function_exists( 'eel_mini_cart_add_fragments' ) ) {
function eel_mini_cart_add_fragments( $fragments ) {
    if ( ! function_exists( 'WC' ) || ! WC()->cart ) {
        return $fragments;
    }

    $fragments['span.eel-cart-count']                = '<span class="eel-cart-count">' . esc_html( WC()->cart->get_cart_contents_count() ) . '</span>';
    $fragments['span.eel-toggle-subtotal--amount']   = '<span class="eel-toggle-subtotal eel-toggle-subtotal--amount">' . wp_kses_post( WC()->cart->get_cart_subtotal() ) . '</span>';

    return $fragments;
}
}
