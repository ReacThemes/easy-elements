<?php
if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly
class Easyel_Starter_Templates {
    public function __construct() {
        add_action( 'admin_menu', array( $this, 'admin_menus' ) );
		add_action( 'admin_enqueue_scripts', array( $this, 'custom_css' ) );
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

	public static function custom_css() {
		wp_enqueue_style(
			'easy-elements-starter-templates-css',
			EASYELEMENTS_DIR_URL . 'starter-templates/assets/css/starter-templates.css',
			[],
			EASYELEMENTS_VER
		);

		wp_enqueue_script(
			'easy-elements-starter-templates-isotope-js',
			EASYELEMENTS_DIR_URL . 'starter-templates/assets/js/isotope.pkgd.min.js',
			[],
			EASYELEMENTS_VER,
			true
		);
		wp_localize_script('easy-elements-starter-templates-isotope-js', 'easyElementsStarterTemplatesajax', [
			'ajaxUrl' => admin_url('admin-ajax.php'),
		]);

		wp_enqueue_script(
			'easy-elements-starter-templates-js',
			EASYELEMENTS_DIR_URL . 'starter-templates/assets/js/starter-templates.js',
			[],
			[
				'easy-elements-starter-templates-isotope-js',
				'jquery',
				'wp-element',
				'imagesloaded',
			],
			EASYELEMENTS_VER,
			true
		);
		wp_localize_script('easy-elements-starter-templates-js', 'easyElementsStarterTemplatesajax', [
			'previewBaseUrl' => "https://wpeasyelements.com/demotemplate/", 
			'ajaxUrl' => admin_url('admin-ajax.php'),
		]);
	}

	public function import_files() {
		return array(
		  //default demo import
		  array(
			'import_file_name'           => 'Demo 1',
			'categories'                 => array( 'Demo 1' ),
			'import_file_url'            => 'https://reacthemesdemo.vercel.app/elitehost/demo-1.xml',
			'import_preview_image_url'   => 'https://html.themewant.com/elitehost/landing/assets/images/demos/01.webp',
			'import_notice'              => esc_html__( 'Caution: For importing demo data please click on "Import Demo Data" button. During demo data installation please do not refresh the page.', 'elitehost' ),
			'preview_url'                => 'https://themewant.com/products/wordpress/elitehost/',    
			'import_customizer_file_url' => 'https://reacthemesdemo.vercel.app/elitehost/elitehost.dat'  
		  ),
		  array(
			'import_file_name'           => 'Demo 2',
			'categories'                 => array( 'Demo 2' ),
			'import_file_url'            => 'https://reacthemesdemo.vercel.app/elitehost/demo-2.xml',
			'import_preview_image_url'   => 'https://html.themewant.com/elitehost/landing/assets/images/demos/02.webp',
		   	'import_notice'              => esc_html__( 'Caution: For importing demo data please click on "Import Demo Data" button. During demo data installation please do not refresh the page.', 'elitehost' ),
			'preview_url'                => 'https://themewant.com/products/wordpress/elitehost/home-2',   
			'import_customizer_file_url' => 'https://reacthemesdemo.vercel.app/elitehost/elitehost.dat'  
		  ),
		  array(
			'import_file_name'           => 'Demo 3',
			'categories'                 => array( 'Demo 3' ),
			'import_file_url'            => 'https://reacthemesdemo.vercel.app/elitehost/demo-3.xml',
			'import_preview_image_url'   => 'https://html.themewant.com/elitehost/landing/assets/images/demos/03.webp',
		   	'import_notice'              => esc_html__( 'Caution: For importing demo data please click on "Import Demo Data" button. During demo data installation please do not refresh the page.', 'elitehost' ),
			'preview_url'                => 'https://themewant.com/products/wordpress/elitehost/home-3', 
			'import_customizer_file_url' => 'https://reacthemesdemo.vercel.app/elitehost/elitehost.dat'     
		  ),
		  array(
			'import_file_name'           => 'Demo 4',
			'categories'                 => array( 'Demo 4' ),
			'import_file_url'            => 'https://reacthemesdemo.vercel.app/elitehost/demo-4.xml',
			'import_preview_image_url'   => 'https://html.themewant.com/elitehost/landing/assets/images/demos/04.webp',
		   	'import_notice'              => esc_html__( 'Caution: For importing demo data please click on "Import Demo Data" button. During demo data installation please do not refresh the page.', 'elitehost' ),
			'preview_url'                => 'https://themewant.com/products/wordpress/elitehost/home-4', 
			'import_customizer_file_url' => 'https://reacthemesdemo.vercel.app/elitehost/elitehost.dat'     
		  ),
		  array(
			'import_file_name'           => 'Demo 5',
			'categories'                 => array( 'Demo 5' ),
			'import_file_url'            => 'https://reacthemesdemo.vercel.app/elitehost/demo-5.xml',
			'import_preview_image_url'   => 'https://html.themewant.com/elitehost/landing/assets/images/demos/05.webp',
		   	'import_notice'              => esc_html__( 'Caution: For importing demo data please click on "Import Demo Data" button. During demo data installation please do not refresh the page.', 'elitehost' ),
			'preview_url'                => 'https://themewant.com/products/wordpress/elitehost/home-5',
			'import_customizer_file_url' => 'https://reacthemesdemo.vercel.app/elitehost/elitehost.dat'      
		  ),
		  array(
			'import_file_name'           => 'Demo 6',
			'categories'                 => array( 'Demo 6' ),
			'import_file_url'            => 'https://reacthemesdemo.vercel.app/elitehost/demo-6.xml',
			'import_preview_image_url'   => 'https://html.themewant.com/elitehost/landing/assets/images/demos/06.webp',
		   	'import_notice'              => esc_html__( 'Caution: For importing demo data please click on "Import Demo Data" button. During demo data installation please do not refresh the page.', 'elitehost' ),
			'preview_url'                => 'https://themewant.com/products/wordpress/elitehost/home-6',
			'import_customizer_file_url' => 'https://reacthemesdemo.vercel.app/elitehost/elitehost.dat'      
		  ), 
		);
	}

	// Starter Templates Page HTML
	public function starter_templates_page_html() {

		$templates = $this->import_files();
		$categories = array();
		foreach( $templates as $template ) {
			$categories[] = $template['categories'];
		}
	
		
		?>
		<div class="wrap"><h1>Starter Templates</h1>
		
			<div class="easyel-grid-wrapper">
				<?php
				if(!empty($categories)) {
				?>
				<div class="easyel-grid-filters">
					<div class="easyel-grid-category-filter">
						<ul>
							<button data-category="all" class="active">All</button>
							<?php foreach( $categories as $category ) { 
								$category = implode(' ', $category);
								?>
								<button data-category="<?php echo esc_attr( $category ) ?>"><?php echo esc_html( $category ) ?></button>
							<?php } ?>
						</ul>
					</div>
				</div>
				<?php } ?>
				<?php
				if(!empty($templates)) {
				?>
				<div class="easyel-grid" id="easyel-importer-steps-grid" style="min-height:100px;display: grid;">
					<?php
					foreach ($templates as $template) {
						$title     = $template['import_file_name'];
						$thumb_url = $template['import_preview_image_url'];
						$preview_url = $template['preview_url'];
						$import_file_url = $template['import_file_url'];
						$import_customizer_file_url = $template['import_customizer_file_url'];
						$categories = implode(' ', $template['categories']);
						?>
						<div class="easyel-item" data-category="<?php echo esc_attr( $categories ) ?>">
							<div href="<?php echo esc_url( $preview_url )?>" target="_blank" class="easyel-card">
								<div class="easyel-thumb">
									<img src="<?php echo esc_url($thumb_url) ?>" class="easyel-thumbnail"/>
									<div class="easyel-overlay">
										<div class="easyel-action-btns">
											<a href="<?php echo esc_url( $preview_url )?>" target="_blank" class="easyel-preview-btn"><span class="dashicons dashicons-visibility"></span> Preview</a>
											<a href="<?php echo esc_url( $import_file_url )?>" target="_blank" class="easyel-import-btn"><span class="dashicons dashicons-download"></span> Import</a>
										</div>
									</div>
									
								</div>
								<div class="easyel-meta">
									<span class="easyel-title"><?php echo esc_html($title) ?></span>
									<span class="easyel-groups"><?php echo esc_html($categories) ?></span>
								</div>
							</div>
						</div>
						<?php
					}
					?>
				</div>
				<div class="easyel-load-target"></div>
				<?php } ?>
				<?php
				if(empty($templates)) {
				?>
				<div class="easyel-empty-notice">
					<h3><?php echo esc_html__( 'No templates found.', 'rt-elements-templates' )?></h3>
				</div>
				<?php } ?>
			</div>
				
			<!-- Wrapper -->
			<div id="easyel-importer-modal">
				<div class="easyel-importer-modal-overlay"></div>
				<div class="easyel-importer-modal-body">
					<div class="easyel-importer-modal-content">
						<div class="easyel-importer-step easyel-importer-modal-step-1">
							<div class="easyel-importer-step-card">
								<h2 class="easyel-importer-step-title">Required Features</h2>
								<p class="easyel-importer-step-subtext">Install every plugin, theme and extension listed below.</p>

								<div class="easyel-importer-step-group-box">
									<div class="easyel-importer-step-group-head">
										<h3>Required Plugins</h3>
										<span>3 Plugins</span>
									</div>

									<ul class="easyel-importer-step-item-list">
										<li>
											<span class="easyel-importer-step-dot"></span>
											Elementor
											<span class="easyel-importer-step-status active">Active</span>
										</li>
										<li>
											<span class="easyel-importer-step-dot"></span>
											Contact Form 7
											<span class="easyel-importer-step-status active">Active</span>
										</li>
										<li>
											<span class="easyel-importer-step-dot"></span>
											Animation Addons for Sass Extension
											<span class="easyel-importer-step-status active">Active</span>
										</li>
									</ul>
								</div>

								<div class="easyel-importer-step-group-box">
									<div class="easyel-importer-step-group-head">
										<h3>Recommended Themes</h3>
										<span>1 Theme</span>
									</div>

									<ul class="easyel-importer-step-item-list">
										<li>
											<input type="checkbox">
											Hello Animation
											<span class="easyel-importer-step-status active">Active</span>
										</li>
									</ul>
								</div>

								<label class="easyel-importer-step-checkbox-warning">
									<input type="checkbox">
									Import demo with attachments (recommended)
								</label>

								<div class="easyel-importer-step-actions">
									<button class="easyel-importer-step-btn-secondary">Go Back</button>
									<button class="easyel-importer-step-btn-primary easyel-importer-step-next-btn">
										Continue to next
									</button>
								</div>
							</div>
						</div>
						<div class="easyel-importer-step easyel-importer-modal-step-2" style="display:none;">
							<div class="easyel-importer-step-card">
								<h2 class="easyel-importer-step-title">Creating your website...</h2>
								<p class="easyel-importer-step-subtext">
									Please wait, your website is being created. It will take few minutes. Do not reload.
								</p>

								<!-- <img src="progress-illustration.png" class="easyel-importer-step-center-img"/> -->
								<div id="preloader-skeleton">
									<div class="skeleton-header">
										<div class="skeleton-logo"></div>
										<div class="skeleton-profile"></div>
									</div>

									<div class="skeleton-layout-container">
										
										<div class="skeleton-sidebar">
											<div class="skeleton-list-item"></div>
											<div class="skeleton-list-item"></div>
											<div class="skeleton-list-item"></div>
											<div class="skeleton-list-item medium"></div>
										</div>
										
										<div class="skeleton-main-content">
											
											<div class="skeleton-card large-top"></div>
											
											<div class="skeleton-grid-row">
												
												<div class="skeleton-card large-left"></div>
												
												<div class="skeleton-stack-right">
													<div class="skeleton-card small-right"></div>
													<div class="skeleton-card small-right"></div>
												</div>
											</div>
										</div>
									</div>
								</div>

								<div class="easyel-importer-step-progress-bar">
									<div class="easyel-importer-step-progress-fill" style="width:20%;"></div>
								</div>

								<p class="easyel-importer-step-progress-text">20% Completed</p>
							</div>
						</div>
						<div class="easyel-importer-step easyel-importer-modal-step-3" style="display:none;">
							<div class="easyel-importer-step-card">
								<h2 class="easyel-importer-step-title">Congratulations!!! 🎉</h2>
								<p class="easyel-importer-step-subtext">Your website is now imported and ready to use.</p>

								<img src="<?php echo esc_url(EASYELEMENTS_DIR_URL.'starter-templates/assets/img/success.gif'); ?>" class="easyel-importer-success-img"/>

								<button class="easyel-importer-step-btn-primary easyel-importer-step-btn-big">
									Visit your website
								</button>

								<button class="easyel-importer-step-btn-text">Go to dashboard</button>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
		<?php
	}

	

}

new Easyel_Starter_Templates();