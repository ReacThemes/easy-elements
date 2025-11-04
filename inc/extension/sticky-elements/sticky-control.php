<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class Easy_Sticky_Section {

	public static function register_controls( $element ) {
		$promo_html = Easy_Promo_Helper::get_pro_promo_html(); 

        $element->add_control(
            'easy_sticky_html_promo',
            [
                'type' => \Elementor\Controls_Manager::RAW_HTML,
                'raw'  => $promo_html,
            ]
        );
	}
}