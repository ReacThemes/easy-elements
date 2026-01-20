<?php
namespace Easyel\EasyElements\Extensions\ProgressBar;
/**
 * Easy ReadingProgressBar
 *
 * @package EasyElements
 */

if (!defined('ABSPATH')) {
    exit;
}

use \Elementor\Controls_Manager;

class ReadingProgressBar {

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

		
        
        $tab_slug = 'extensions';
        $extensions_settings = get_option('easy_element_' . $tab_slug, [] );

        $enable_reading_progress_bar = isset( $extensions_settings['enable_reading_progress_bar'] ) ? $extensions_settings['enable_reading_progress_bar'] : 0;

        // if(  (int) $enable_reading_progress_bar !== 1 ) {
        //     return;
        // }

		add_action('elementor/documents/register_controls', [$this, 'easyel_progressbar_controls'], 10);

		add_action('wp_footer', [$this, 'easyel_render_progressbar_html']);

		add_action( 'wp_enqueue_scripts', [ $this, "easy_progressbar_css" ] );  

		add_action( 'wp_enqueue_scripts', function() {
			wp_enqueue_script(
				'easyel-editor-script',
				EASYELEMENTS_DIR_URL . 'includes/Extensions/ProgressBar/assets/js/progress-bar.js',
				['jquery'],
				EASYELEMENTS_VER,
				true
			);
		});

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

	 public  function easy_progressbar_css() {
        wp_enqueue_style(
            'easy-progress-bar',
            EASYELEMENTS_DIR_URL . 'includes/Extensions/ProgressBar/assets/css/progress-bar.css',
            [],
            EASYELEMENTS_VER
        );
    }

	public function easyel_progressbar_controls( $element ) {
		$element->start_controls_section(
            'easyel_progress_section',
            [
                'label' => EASY_EXTENSION_BADGE . __('Reading Progress Bar', 'easy-elements'),
                'tab' => Controls_Manager::TAB_SETTINGS,
            ]
        );

        $element->add_control(
            'easyel_enable_progress',
            [
                'label' => __('Enable Reading Progress Bar', 'easy-elements'),
                'type' => Controls_Manager::SWITCHER,
                'default' => 'no',
                'label_on' => __('Yes', 'easy-elements'),
                'label_off' => __('No', 'easy-elements'),
                'return_value' => 'yes',
            ]
        );

		$element->add_control(
            'easyel_enable_global_specific_page',
            [
                'label' => __('Enable Global Page', 'easy-elements'),
                'type' => Controls_Manager::SWITCHER,
                'default' => 'no',
                'label_on' => __('Yes', 'easy-elements'),
                'label_off' => __('No', 'easy-elements'),
                'return_value' => 'yes',
            ]
        );

		$element->add_control(
			'easyel_progress_position',
			[
				'label' => __('Position', 'easy-elements'),
				'type' => Controls_Manager::SELECT,
				'default' => 'top',
				'options' => [
					'top'    => __('Top', 'easy-elements'),
					'bottom' => __('Bottom', 'easy-elements'),
				],
				'selectors' => [
					'.easyel-reading-progress-bar' => '{{VALUE}}: 0; {{VALUE === "top" ? "bottom: auto;" : "top: auto;"}}',
				],
				'condition' => [ 'easyel_enable_progress' => 'yes' ],
			]
		);

		$element->add_control(
            'easyel_progress_color',
            [
                'label' => __('Bar Color', 'easy-elements'),
                'type' => Controls_Manager::COLOR,
                'default' => '#0073aa',
                'selectors' => [
                    '.easyel-reading-progress-bar::-webkit-progress-value' => 'background-color: {{VALUE}};',
                    '.easyel-reading-progress-bar::-moz-progress-bar' => 'background-color: {{VALUE}};',
                ],
                'condition' => [ 'easyel_enable_progress' => 'yes' ],
            ]
        );

        $element->add_control(
            'easyel_progress_height',
            [
                'label' => __('Height (px)', 'easy-elements'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => [ 'px' ],
                'range' => [ 'px' => [ 'min' => 1, 'max' => 20 ] ],
                'default' => [ 'size' => 5 ],
                'selectors' => [
                    '.easyel-reading-progress-bar' => 'height: {{SIZE}}{{UNIT}};',
                ],
                'condition' => [ 'easyel_enable_progress' => 'yes' ],
            ]
        );

		$element->end_controls_section();
	}

	public function easyel_render_progressbar_html() {

		
		$document = \Elementor\Plugin::$instance->documents->get( get_the_ID() );

		if ( ! $document ) return;

		if ( $document ) {
			error_log( "progressbar document ID: " . get_the_ID() );
		}
		
		$settings = $document->get_settings();

		if ( ! isset( $settings['easyel_enable_progress'] ) || 'yes' !== $settings['easyel_enable_progress'] ) {
			return; 
		}

		$position = $settings['easyel_progress_position'] ?? 'top';
		$color    = $settings['easyel_progress_color'] ?? '#0073aa';
		$height   = $settings['easyel_progress_height']['size'] ?? 5;

		$pos_css = ( $position === 'bottom' )
    ? 'bottom:0; top:auto;'
    : 'top:0; bottom:auto;';


		if ( isset($settings['easyel_enable_progress']) && $settings['easyel_enable_progress'] === 'yes' ) {
			echo '<progress value="0" id="easyel-reading-progress-bar" class="easyel-reading-progress-bar" style="
        position: fixed;
		--easyel-progress-color: '. esc_attr( $color ) .';
        height: '. esc_attr( $height ) .'px;
        '. esc_attr( $pos_css ) .'
    "></progress>';

			?>
			<script>
			jQuery(function ($) {

				let easyprogressBar = $('#easyel-reading-progress-bar');
				if (!easyprogressBar.length) return;

				let activated = false;

				function updateProgressfunc() {
					let winHeight = $(window).height();
					let docHeight = $(document).height();
					let scrollTop = $(window).scrollTop();

					let max = docHeight - winHeight;

					easyprogressBar.attr('max', max);
					easyprogressBar.val(scrollTop);
				}

				easyprogressBar
					.val(0)
					.css({
						opacity: 0,
						visibility: 'hidden'
					});

				$(window).one('scroll', function () {
					activated = true;

					updateProgressfunc(); 

					easyprogressBar.css({
						opacity: 1,
						visibility: 'visible'
					});
				});

				/*  After activation → live update */
				$(window).on('scroll resize', function () {
					if (!activated) return;
					window.requestAnimationFrame(updateProgressfunc);
				});

			});
			</script>


			<?php
		}
	}

}
