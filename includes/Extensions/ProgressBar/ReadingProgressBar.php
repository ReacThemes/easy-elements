<?php
namespace Easyel\EasyElements\Extensions\ProgressBar;
/**
 * Easy ReadingProgressBar
 *
 * @package EasyElements
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

final class ReadingProgressBar {

	/**
	 * Holds the singleton instance
	 *
	 * @var Easy_readingprogressbar|null
	 */
	private static $instance = null;

	/**
	 * Constructor
	 */
	private function __construct() {

		error_log( print_r( "progressbar is on", true ) );
        
        $tab_slug = 'extensions';
        $extensions_settings = get_option('easy_element_' . $tab_slug, [] );

        $enable_reading_progress_bar = isset( $extensions_settings['enable_reading_progress_bar'] ) ? $extensions_settings['enable_reading_progress_bar'] : 0;

        if(  (int) $enable_reading_progress_bar !== 1 ) {
            return;
        }

	}

	/**
	 * Get instance
	 */
	public static function get_instance() : self {
		if ( null === self::$instance ) {
			self::$instance = new self();
		}
		return self::$instance;
	}

}
