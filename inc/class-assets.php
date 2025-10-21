<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class Easy_Elements_Assets {

    private static $instance = null;
    const VERSION = EASYELEMENTS_VER;
    public static function instance() {
        if ( ! self::$instance ) self::$instance = new self();
        return self::$instance;
    }

    private function __construct() {
        // Assets
		add_action( 'wp_enqueue_scripts', [ $this, 'enqueue_frontend_assets' ] );
		add_action( 'admin_enqueue_scripts', [ $this, 'enqueue_admin_styles' ] );
        add_action( 'elementor/editor/after_enqueue_scripts', [ $this, 'enqueue_editor_scripts' ] );

        add_action( 'wp_enqueue_scripts', [ $this, 'enqueue_easyel_gsap_scripts'], 99 );
		add_action( 'elementor/editor/after_enqueue_scripts', [ $this, 'enqueue_easyel_gsap_scripts'], 99 );
    }

    public function enqueue_frontend_assets() {
		$dir = plugin_dir_url( __FILE__ );

		if ( is_admin() ) return;
		wp_enqueue_style( 'swiper', ELEMENTOR_ASSETS_URL . 'lib/swiper/css/swiper-bundle.min.css', [], '8.0.7' );
		wp_enqueue_style( 'easy-hfe-elementor', EASYELEMENTS_ASSETS_URL . 'header-footer/css/easy-hfe-elementor.css', [], self::VERSION  );

		wp_enqueue_style( 'eel-elements-plugins', $dir . 'assets/css/plugins.css', [], self::VERSION );		
		wp_enqueue_script( 'swiper', ELEMENTOR_ASSETS_URL . 'lib/swiper/swiper-bundle.min.js', [ 'jquery' ], '8.0.7', true );
		wp_enqueue_script( 'jarallax', $dir . 'assets/js/jarallax.js', [ 'jquery' ], '2.2.1', true );
		wp_enqueue_script( 'eel-custom-js', $dir . 'assets/js/custom.js', [ 'jquery' ], self::VERSION, true );		
	}


	public function enqueue_admin_styles() {

		global $pagenow;
		$screen = get_current_screen();

		$dir = plugin_dir_url( __FILE__ );
		wp_enqueue_style( 'e-e-elements-admin', $dir . 'assets/css/admin/admin.css', [], self::VERSION );
		wp_enqueue_style( 'e-e-easy-custom-icons', $dir . 'admin/icons/css/easy-icons.css', [], self::VERSION );
		wp_enqueue_style('e-e-admin-fonts-inter','https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap',false, self::VERSION );

		if ( ( 'ee-elementor-hf' == $screen->id && ( 'post.php' == $pagenow || 'post-new.php' == $pagenow ) ) || ( 'edit.php' == $pagenow && 'edit-ee-elementor-hf' == $screen->id ) ) {
			wp_enqueue_script( 'easy-ehf-admin-script',  $dir . 'assets/header-footer/js/ee-ehf-admin.js', [ 'jquery', 'updates' ], time(), true );

		}
	}

    public function enqueue_editor_scripts() {
		wp_enqueue_style( 'eel-elements-editor', plugin_dir_url( __FILE__ ) . 'assets/css/editor.css', [], self::VERSION );
	}

    function enqueue_easyel_gsap_scripts() {

		if ( ! did_action( 'elementor/loaded' ) ) return;

		$suffix = defined('SCRIPT_DEBUG') && SCRIPT_DEBUG ? '' : '.min';

		$scripts = [
			'gsap' => "assets/js/gsap/gsap{$suffix}.js",
			'scrolltrigger' => "assets/js/gsap/ScrollTrigger{$suffix}.js",
			'splittext' => "assets/js/gsap/SplitText{$suffix}.js",
			'splittype' => "assets/js/gsap/splittype{$suffix}.js",
			'eel-easyel-animation' => "assets/js/gsap/easyel-animation.js",
		];

		foreach($scripts as $handle => $path){
			$deps = [];
			if($handle === 'scrolltrigger' || $handle === 'splittext') $deps = ['gsap'];
			if($handle === 'splittype') $deps = ['gsap'];
			if($handle === 'eel-easyel-animation') $deps = ['gsap','scrolltrigger','splittext','splittype'];

			wp_enqueue_script(
				$handle,
				EASYELEMENTS_DIR_URL . $path,
				$deps,
				self::VERSION,
				true
			);
		}

		// Add defer attribute safely
		add_filter('script_loader_tag', function($tag, $handle){
			$defer_scripts = ['gsap','scrolltrigger','splittext','splittype','eel-easyel-animation'];
			if(in_array($handle, $defer_scripts)){
				return str_replace(' src', ' defer src', $tag);
			}
			return $tag;
		}, 10, 2);
	}
    
}

Easy_Elements_Assets::instance();
