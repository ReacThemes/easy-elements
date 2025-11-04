<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class Easy_Extension_Hook_Section {

	public static function register_controls( $element, $scroll_trigger = 'scroll_trigger_html_promo' ) {
		$promo_html = Easy_Promo_Helper::get_pro_promo_html(); 

        $element->add_control(
            'easy_' . $scroll_trigger,
            [
                'type' => \Elementor\Controls_Manager::RAW_HTML,
                'raw'  => $promo_html,
            ]
        );
	}
}