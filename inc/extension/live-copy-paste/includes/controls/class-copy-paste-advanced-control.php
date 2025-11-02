<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class Easy_Live_Copy_Paste_Section {

	public static function register_controls( $element ) {
		
		$promo_html = sprintf(
            '<div class="easy-elements-pro-badge">
                <div class="easy-elements-pro-icon">
                    <!-- SVG Lock Icon -->
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect>
                        <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
                    </svg>
                </div>
                <p class="easy-elements-pro-text">
                   Upgrade now to access every advanced feature!
                </p>
                <a href="%s" target="_blank" class="easy-elements-pro-btn">%s</a>
            </div>',
            esc_url( 'https://wpeasyelements.com' ),
            esc_html__( 'Upgrade Easy Elements', 'easy-elements' )
        );

		$element->add_control(
			'easy_live_copy_paste_html_promo',
			[
				'type' => \Elementor\Controls_Manager::RAW_HTML,
				'raw'  => $promo_html,
			]
		);

	}
}