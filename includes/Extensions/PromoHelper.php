<?php
namespace Easyel\EasyElements\Extensions;
if ( ! defined( 'ABSPATH' ) ) exit;

class PromoHelper {

    /**
     * Kept for backward compatibility. The free version renders no
     * locked "Pro" promo markup, so this returns an empty string.
     *
     * @param string $button_url
     * @param string $button_text
     * @return string
     */
    public static function get_pro_promo_html( $button_url = '', $button_text = '' ) {
        return '';
    }

}
