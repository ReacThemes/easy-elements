<?php
namespace Easyel\EasyElements\Extensions\ExtensionHook;
if ( ! defined( 'ABSPATH' ) ) exit;

class HookControl {

	public static function register_controls( $element, $scroll_trigger = 'scroll_trigger_html_promo' ) {
		// No-op: the free version does not render locked "Pro" promo controls.
	}
}