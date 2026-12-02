<?php
namespace Easyel\EasyElements\Extensions\ExtensionHook;

if ( ! defined( 'ABSPATH' ) ) exit;

class ExtensionModule {

	private static $instance = null;

	private $prefix = 'easy_';

	public static function get_instance() {
		if ( self::$instance === null ) {
			self::$instance = new self();
		}
		return self::$instance;
	}

	private function __construct() {
		// ScrollTrigger, Cursor Move, Sticky Elements, Background Parallax and
		// Cursor Hover effects are provided by the Easy Elements Pro add-on,
		// which registers its own controls. The free version intentionally adds
		// no locked "Pro" teaser sections in the Elementor editor.
	}
}
