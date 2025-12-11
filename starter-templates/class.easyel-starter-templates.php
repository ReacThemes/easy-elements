<?php
if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly
class Easyel_Starter_Templates {
    public function __construct() {
        add_action( 'admin_menu', array( $this, 'admin_menus' ) );
    }

    // Admin Menu
	public function admin_menus() {
		add_submenu_page(
			'easy-elements-dashboard',
			__('Starter Templates', 'easy-elements'),
			__('Starter Templates', 'easy-elements'),
			'manage_options',
			'starter-templates-dashboard',
			array( $this, 'starter_templates_page_html' )
		);
	}

	// Starter Templates Page HTML
	public function starter_templates_page_html() {
		echo '<div class="wrap"><h1>Starter Templates</h1></div>';
	}

	function import_files() {
		return array(
		  array(
			'import_file_name'           => 'Main Demo',
			
			'import_file_url'            => get_template_directory_uri() . '/inc/demo-data/main.xml',
				   
			'import_redux'               => array(
			  array(
				'file_url'    => get_template_directory_uri() . '/inc/demo-data/almaris-options.json',
				'option_name' => 'almaris_option',
			  ),
			),
	  
			'import_preview_image_url'   => 'https://themewant.com/products/wordpress/landing/almaris/demo-wp/preview/homepage-1.webp',
		    'import_notice'              => esc_html__( 'Caution: For importing demo data please click on "Import Demo Data" button. During demo data installation please do not refresh the page.', 'almaris' ),
			'preview_url'                => 'https://themewant.com/products/wordpress/almaris',     
			
		  ),
		  array(
			'import_file_name'           => 'Homepage Bold',
			
		   'import_file_url'            => get_template_directory_uri() . '/inc/demo-data/main.xml',
				   
			'import_redux'               => array(
			  array(
				'file_url'    => get_template_directory_uri() . '/inc/demo-data/almaris-options.json',
				'option_name' => 'almaris_option',
			  ),
			),
	  
			'import_preview_image_url'   => 'https://themewant.com/products/wordpress/landing/almaris/demo-wp/preview/homepage-7.webp',
		   'import_notice'              => esc_html__( 'Caution: For importing demo data please click on "Import Demo Data" button. During demo data installation please do not refresh the page.', 'almaris' ),
			'preview_url'                => 'https://themewant.com/products/wordpress/almaris/bold/',     
			
		  ), 
		  array(
		  'import_file_name'           => 'Homepage Bold 2',
		   'import_file_url'            => get_template_directory_uri() . '/inc/demo-data/main.xml',      
			'import_redux'               => array(
			  array(
				'file_url'    => get_template_directory_uri() . '/inc/demo-data/almaris-options.json',
				'option_name' => 'almaris_option',
			  ),
			),
	  
			'import_preview_image_url'   => 'https://themewant.com/products/wordpress/landing/almaris/demo-wp/preview/homepage-8.webp',
		   'import_notice'              => esc_html__( 'Caution: For importing demo data please click on "Import Demo Data" button. During demo data installation please do not refresh the page.', 'almaris' ),
			'preview_url'                => 'https://themewant.com/products/wordpress/almaris/bold-2/',     
			
		  ),
	  
		  array(
			'import_file_name'           => 'Homepage Modern 2',
		   'import_file_url'            => get_template_directory_uri() . '/inc/demo-data/main.xml',
				   
			'import_redux'               => array(
			  array(
				'file_url'    => get_template_directory_uri() . '/inc/demo-data/almaris-options.json',
				'option_name' => 'almaris_option',
			  ),
			),
	  
			'import_preview_image_url'   => 'https://themewant.com/products/wordpress/landing/almaris/demo-wp/preview/homepage-6.webp',
		   'import_notice'              => esc_html__( 'Caution: For importing demo data please click on "Import Demo Data" button. During demo data installation please do not refresh the page.', 'almaris' ),
			'preview_url'                => 'https://themewant.com/products/wordpress/almaris/modern-2/',     
			
		  ),
		  array(
			'import_file_name'           => 'Beach Resort',
		   
		   'import_file_url'            => get_template_directory_uri() . '/inc/demo-data/main.xml',
				   
			'import_redux'               => array(
			  array(
				'file_url'    => get_template_directory_uri() . '/inc/demo-data/almaris-options.json',
				'option_name' => 'almaris_option',
			  ),
			),
			'import_preview_image_url'   => 'https://themewant.com/products/wordpress/landing/almaris/demo-wp/preview/homepage-3.webp',
		   'import_notice'              => esc_html__( 'Caution: For importing demo data please click on "Import Demo Data" button. During demo data installation please do not refresh the page.', 'almaris' ),
			'preview_url'                => 'https://themewant.com/products/wordpress/almaris/beach-resort/',           
		  ),  
	  
		  array(
			'import_file_name'           => 'City Appartment',
		   
		   'import_file_url'            => get_template_directory_uri() . '/inc/demo-data/main.xml',
				   
			'import_redux'               => array(
			  array(
				'file_url'    => get_template_directory_uri() . '/inc/demo-data/almaris-options.json',
				'option_name' => 'almaris_option',
			  ),
			),
			'import_preview_image_url'   => 'https://themewant.com/products/wordpress/landing/almaris/demo-wp/preview/homepage-4.webp',
		   'import_notice'              => esc_html__( 'Caution: For importing demo data please click on "Import Demo Data" button. During demo data installation please do not refresh the page.', 'almaris' ),
			'preview_url'                => 'https://themewant.com/products/wordpress/almaris/city-apartment/',           
		  ),  
	  
		  array(
			'import_file_name'           => 'Mountain Hotel',
		   
		   'import_file_url'            => get_template_directory_uri() . '/inc/demo-data/main.xml',
				   
			'import_redux'               => array(
			  array(
				'file_url'    => get_template_directory_uri() . '/inc/demo-data/almaris-options.json',
				'option_name' => 'almaris_option',
			  ),
			),
			'import_preview_image_url'   => 'https://themewant.com/products/wordpress/landing/almaris/demo-wp/preview/homepage-2.webp',
		   'import_notice'              => esc_html__( 'Caution: For importing demo data please click on "Import Demo Data" button. During demo data installation please do not refresh the page.', 'almaris' ),
			'preview_url'                => 'https://themewant.com/products/wordpress/almaris/mountain-hotel/',           
		  ),  
	  
	  
		  array(
			'import_file_name'           => 'Modern',
		   
		   'import_file_url'            => get_template_directory_uri() . '/inc/demo-data/main.xml',
				   
			'import_redux'               => array(
			  array(
				'file_url'    => get_template_directory_uri() . '/inc/demo-data/almaris-options.json',
				'option_name' => 'almaris_option',
			  ),
			),
			'import_preview_image_url'   => 'https://themewant.com/products/wordpress/landing/almaris/demo-wp/preview/homepage-5.webp',
		   'import_notice'              => esc_html__( 'Caution: For importing demo data please click on "Import Demo Data" button. During demo data installation please do not refresh the page.', 'almaris' ),
			'preview_url'                => 'https://themewant.com/products/wordpress/almaris/modern/',           
		  ),  
	  
	  
		  
	  
		  array(
			'import_file_name'           => 'Elegant',
		   
		  'import_file_url'            => get_template_directory_uri() . '/inc/demo-data/dark/dark.xml',
				   
			'import_redux'               => array(
			  array(
				'file_url'    => get_template_directory_uri() . '/inc/demo-data/dark/elegant-options.json',
				'option_name' => 'almaris_option',
			  ),
			),
			'import_preview_image_url'   => 'https://madebydesignesia.com/themes/almaris/demo/preview/homepage-9.webp',
		   'import_notice'              => esc_html__( 'Caution: For importing demo data please click on "Import Demo Data" button. During demo data installation please do not refresh the page.', 'almaris' ),
			'preview_url'                => 'https://themewant.com/products/wordpress/almaris/elegant/',           
		  ),  
	  
	  
		  array(
			'import_file_name'           => 'Ski Resort',
		   
		   'import_file_url'            => get_template_directory_uri() . '/inc/demo-data/main.xml',
				   
			'import_redux'               => array(
			  array(
				'file_url'    => get_template_directory_uri() . '/inc/demo-data/almaris-options.json',
				'option_name' => 'almaris_option',
			  ),
			),
			'import_preview_image_url'   => 'https://madebydesignesia.com/themes/almaris/demo/preview/homepage-11.webp',
		   'import_notice'              => esc_html__( 'Caution: For importing demo data please click on "Import Demo Data" button. During demo data installation please do not refresh the page.', 'almaris' ),
			'preview_url'                => 'https://themewant.com/products/wordpress/almaris/ski-resort/',           
		  ), 
	  
		  array(
			'import_file_name'           => 'Holiday',
		   
		  'import_file_url'            => get_template_directory_uri() . '/inc/demo-data/main.xml',
				   
			'import_redux'               => array(
			  array(
				'file_url'    => get_template_directory_uri() . '/inc/demo-data/almaris-options.json',
				'option_name' => 'almaris_option',
			  ),
			),
			'import_preview_image_url'   => 'https://madebydesignesia.com/themes/almaris/demo/preview/homepage-10.webp',
		   'import_notice'              => esc_html__( 'Caution: For importing demo data please click on "Import Demo Data" button. During demo data installation please do not refresh the page.', 'almaris' ),
			'preview_url'                => 'https://themewant.com/products/wordpress/almaris/holiday/',           
		  ), 
	  
		  array(
			'import_file_name'           => 'Lake Side',
		   
			'import_file_url'            => get_template_directory_uri() . '/inc/demo-data/main.xml',
				   
			'import_redux'               => array(
			  array(
				'file_url'    => get_template_directory_uri() . '/inc/demo-data/almaris-options.json',
				'option_name' => 'almaris_option',
			  ),
			),
			'import_preview_image_url'   => 'https://madebydesignesia.com/themes/almaris/demo/preview/homepage-13.webp',
		   'import_notice'              => esc_html__( 'Caution: For importing demo data please click on "Import Demo Data" button. During demo data installation please do not refresh the page.', 'almaris' ),
			'preview_url'                => 'https://themewant.com/products/wordpress/almaris/home-lake-view/',           
		  ), 
	  
		  array(
			'import_file_name'           => 'Lake Side 2',
		   
			'import_file_url'            => get_template_directory_uri() . '/inc/demo-data/main.xml',
				   
			'import_redux'               => array(
			  array(
				'file_url'    => get_template_directory_uri() . '/inc/demo-data/almaris-options.json',
				'option_name' => 'almaris_option',
			  ),
			),
			'import_preview_image_url'   => 'https://madebydesignesia.com/themes/almaris/demo/preview/homepage-14.webp',
		   'import_notice'              => esc_html__( 'Caution: For importing demo data please click on "Import Demo Data" button. During demo data installation please do not refresh the page.', 'almaris' ),
			'preview_url'                => 'https://themewant.com/products/wordpress/almaris/home-lake-view-2/',           
		  ), 
	  
		  array(
			'import_file_name'           => 'Golf Resort',
		   
			'import_file_url'            => get_template_directory_uri() . '/inc/demo-data/main.xml',
				   
			'import_redux'               => array(
			  array(
				'file_url'    => get_template_directory_uri() . '/inc/demo-data/almaris-options.json',
				'option_name' => 'almaris_option',
			  ),
			),
			'import_preview_image_url'   => 'https://madebydesignesia.com/themes/almaris/demo/preview/homepage-15.webp',
		   'import_notice'              => esc_html__( 'Caution: For importing demo data please click on "Import Demo Data" button. During demo data installation please do not refresh the page.', 'almaris' ),
			'preview_url'                => 'https://themewant.com/products/wordpress/almaris/golf-resort/',           
		  ), 
	  
		  array(
			'import_file_name'           => 'Beach Resort 2',
		   
			'import_file_url'            => get_template_directory_uri() . '/inc/demo-data/main.xml',
				   
			'import_redux'               => array(
			  array(
				'file_url'    => get_template_directory_uri() . '/inc/demo-data/almaris-options.json',
				'option_name' => 'almaris_option',
			  ),
			),
			'import_preview_image_url'   => 'https://madebydesignesia.com/themes/almaris/demo/preview/homepage-16.webp',
		   'import_notice'              => esc_html__( 'Caution: For importing demo data please click on "Import Demo Data" button. During demo data installation please do not refresh the page.', 'almaris' ),
			'preview_url'                => 'https://themewant.com/products/wordpress/almaris/ocean-dreams/',           
		  ), 
		  
		);
	  }
}

new Easyel_Starter_Templates();