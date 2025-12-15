<?php
if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly
class Easyel_Starter_Templates {
	private $required_plugins;
	private $recommeneded_theme;

    public function __construct() {
        add_action( 'admin_menu', array( $this, 'admin_menus' ) );
		add_action( 'admin_enqueue_scripts', array( $this, 'custom_css' ) );

		$this->required_plugins = $this->required_plugins();
		$this->recommeneded_theme = $this->recommeneded_theme();

        add_action( 'wp_ajax_easyel_install_plugin', array( $this, 'install_plugin' ) );
        add_action( 'wp_ajax_easyel_activate_plugin', array( $this, 'activate_plugin' ) );
        add_action( 'wp_ajax_easyel_install_theme', array( $this, 'install_theme' ) );
        add_action( 'wp_ajax_easyel_activate_theme', array( $this, 'activate_theme' ) );
        add_action( 'wp_ajax_easyel_import_content', array( $this, 'import_content' ) );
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
		$screen = get_current_screen();

		if($screen->id !== 'easy-elements_page_starter-templates-dashboard') {
			return;
		}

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
            'nonce' => wp_create_nonce('easyel_starter_templates_nonce'),
		]);
	}

	public function import_files() {

		return array(
		  array(
			'import_file_name'           => 'PowerFlow',
			'categories'                 => array( 'PowerFlow' ),
			'import_file_url'            => EASYELEMENTS_DIR_URL . 'starter-templates/kits/powerflow.zip',
			'import_preview_image_url'   => 'https://reactheme.com/products/wordpress/powerflow/wp-content/uploads/2025/11/homepage-3-gym.webp',
			'import_notice'              => esc_html__( 'Caution: For importing demo data please click on "Import Demo Data" button. During demo data installation please do not refresh the page.', 'elitehost' ),
			'preview_url'                => 'https://themewant.com/products/wordpress/elitehost/',     
		  ),
		  array(
			'import_file_name'           => 'Greenaura',
			'categories'                 => array( 'Greenaura' ),
			'import_file_url'            => EASYELEMENTS_DIR_URL . 'starter-templates/xml/greenaura.xml',
			'import_preview_image_url'   => 'https://reactheme.com/products/wordpress/powerflow/wp-content/uploads/2025/11/homepage-3-gym.webp',
			'import_notice'              => esc_html__( 'Caution: For importing demo data please click on "Import Demo Data" button. During demo data installation please do not refresh the page.', 'elitehost' ),
			'preview_url'                => 'https://themewant.com/products/wordpress/elitehost/',     
		  )
		);
	}

    private function assign_menu() {
        $locations = get_theme_mod( 'nav_menu_locations' );
        $menus     = wp_get_nav_menus();

        if ( ! empty( $menus ) ) {
            foreach ( $menus as $menu ) {
                if ( is_object( $menu ) && ! empty( $menu->term_id ) ) {
                    if( empty($locations) ) $locations = array();
                    
                   // Get all registered locations
                   $registered_locations = get_registered_nav_menus();
                   
                   foreach($registered_locations as $location_slug => $location_name) {
                       // Try to match 'primary', 'main', 'header'
                       if( stripos($location_slug, 'primary') !== false || stripos($location_slug, 'main') !== false || stripos($location_slug, 'header') !== false ) {
                            if( !isset($locations[$location_slug]) || $locations[$location_slug] == 0 ) {
                                $locations[$location_slug] = $menu->term_id;
                            }
                       }
                   }
                   
                   // Fallback for 'menu-1' (Hello Elementor)
                   if( isset($registered_locations['menu-1']) && (!isset($locations['menu-1']) || $locations['menu-1'] == 0) ) {
                       $locations['menu-1'] = $menu->term_id;
                   }
                }
            }
            set_theme_mod( 'nav_menu_locations', $locations );
        }
    }

	public function required_plugins() {
		$plugins = array(	 
			array(
				'name' 		=> 'Elementor',
				'slug' 		=> 'elementor',
				'required' 	=> true,
			),
			array(
				'name' 		=> 'Easy Elements',
				'slug' 		=> 'easy-elements',
				'required' 	=> true,
			),
			array(
				'name' 		=> 'MetForm',
				'slug' 		=> 'metform',
				'required' 	=> true,
			),
			// array(
			// 	'name'               => 'RT Elements', // The plugin name.
			// 	'slug'               => 'rt-elements', // The plugin slug (typically the folder name).
			// 	'source'             => 'https://themewant.com/products/plugins/elitehost/rt-elements.zip', // The plugin source.
			// 	'required'           => true, // If false, the plugin is only 'recommended' instead of required.
			// 	'version'            => '', // Plugin version. E.g. 1.0.0.
			// ),	

		);
		return $plugins;
	}

	public function recommeneded_theme(){
		return array(
			'name' => 'Hello Elementor',
			'slug' => 'hello-elementor',
			'source' => 'https://downloads.wordpress.org/theme/hello-elementor.3.4.5.zip',
		);
	}

	// Starter Templates Page HTML
	public function starter_templates_page_html() {

		$templates = $this->import_files();
		$categories = array();
		foreach( $templates as $template ) {
			$categories[] = $template['categories'];
		}
	
		$is_activated_plugins = true;

		?>
		<div class="wrap"><h1><?php echo esc_html__( 'Starter Templates', 'easy-elements' ); ?></h1>
		
			<div class="easyel-grid-wrapper">
				<?php
				if(!empty($categories)) {
				?>
				<div class="easyel-grid-filters">
					<div class="easyel-grid-category-filter">
						<ul>
							<button data-category="all" class="active"><?php echo esc_html__( 'All', 'easy-elements' ); ?></button>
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
						$categories = implode(' ', $template['categories']);
						?>
						<div class="easyel-item" data-category="<?php echo esc_attr( $categories ) ?>">
							<div href="<?php echo esc_url( $preview_url )?>" target="_blank" class="easyel-card">
								<div class="easyel-thumb">
									<img src="<?php echo esc_url($thumb_url) ?>" class="easyel-thumbnail"/>
									<div class="easyel-overlay">
										<div class="easyel-action-btns">
											<a href="<?php echo esc_url( $preview_url )?>" target="_blank" class="easyel-preview-btn"><span class="dashicons dashicons-visibility"></span> <?php echo esc_html__( 'Preview', 'easy-elements' ); ?></a>
											<a href="#" data-import-file-url="<?php echo esc_url( $import_file_url )?>" class="easyel-import-btn"><span class="dashicons dashicons-download"></span> <?php echo esc_html__( 'Import', 'easy-elements' ); ?></a>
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
					<button type="button" class="easyel-importer-modal-closer"><span class="dashicons dashicons-no"></span></button>
					<div class="easyel-importer-modal-content">
						<div class="easyel-importer-step easyel-importer-modal-step-1">
							<div class="easyel-importer-step-card">
								<h2 class="easyel-importer-step-title"><?php echo esc_html__( 'Required Features', 'easy-elements' ); ?></h2>
								<p class="easyel-importer-step-subtext"><?php echo esc_html__( 'Install every plugin, theme and extension listed below.', 'easy-elements' ); ?></p>

								<div class="easyel-importer-step-group-box">
									<div class="easyel-importer-step-group-head">
										<h3><?php echo esc_html__( 'Required Plugins', 'easy-elements' ); ?></h3>
										<span><?php echo count($this->required_plugins); echo esc_html__( ' Plugins', 'easy-elements' ); ?></span>
									</div>

									<ul class="easyel-importer-required-plugins-list easyel-importer-step-item-list">
										<?php 
											//error_log('plugins' . print_r($this->required_plugins, true));
											if ( ! empty( $this->required_plugins ) ) {
												if ( ! function_exists( 'is_plugin_active' ) ) {
													include_once ABSPATH . 'wp-admin/includes/plugin.php';
												}
                                                
                                                $all_plugins = get_plugins();

												foreach ( $this->required_plugins as $plugin ) {

                                                    // Find the plugin file based on the slug (folder name)
                                                    $plugin_file = '';
                                                    $is_active = false;
                                                    
                                                    foreach ( array_keys( $all_plugins ) as $ph ) {
                                                        if ( dirname( $ph ) === $plugin['slug'] ) {
                                                            $plugin_file = $ph;
                                                            break;
                                                        }
                                                    }
                                                    
                                                    // Fallback for plugins in the root directory or if slug matches filename
                                                    if ( empty( $plugin_file ) && isset( $all_plugins[ $plugin['slug'] . '.php' ] ) ) {
                                                        $plugin_file = $plugin['slug'] . '.php';
                                                    }

                                                    if ( ! empty( $plugin_file ) ) {
                                                        $is_active = is_plugin_active( $plugin_file );
                                                    }

													 if ( ! $is_active ) {
														$is_activated_plugins = false;
													 }
													?>
													<li class="easyel-plugin-item" data-slug="<?php echo esc_attr($plugin['slug']); ?>" data-source="<?php echo esc_attr(isset($plugin['source']) ? $plugin['source'] : ''); ?>" data-active="<?php echo $is_active ? 'true' : 'false'; ?>">
														<span class="easyel-importer-step-dot"></span>

														<?php echo esc_html( $plugin['name'] ); ?>

														<?php if ( $is_active ) : ?>
															<span class="easyel-importer-step-status active"><?php echo esc_html__( 'Active', 'easy-elements' ); ?></span>
														<?php else : ?>
															<span class="easyel-importer-step-status inactive"><?php echo esc_html__( 'Inactive', 'easy-elements' ); ?></span>
														<?php endif; ?>
													</li>
													<?php
												}
											}

										?>
									</ul>
								</div>

								<div class="easyel-importer-step-group-box">
									<div class="easyel-importer-step-group-head">
										<h3><?php echo esc_html__( 'Recommended Themes', 'easy-elements' ); ?></h3>
										<span><?php echo esc_html__( '1 Theme', 'easy-elements' ); ?></span>
									</div>
									<?php 
									if(!empty($this->recommeneded_theme)){
                                        $current_theme = wp_get_theme();
                                        $is_theme_active = $current_theme->get_stylesheet() === $this->recommeneded_theme['slug'];
										?>
										<ul class="easyel-importer-step-item-list">
											<li>
												<input type="checkbox" name="recommened-theme" value="<?php echo esc_attr( $this->recommeneded_theme['slug'] )?>" data-source="<?php echo esc_attr($this->recommeneded_theme['source']); ?>" <?php checked( $is_theme_active ); ?>>
												<?php echo esc_html( $this->recommeneded_theme['name'] ); ?>
                                                <?php if ( $is_theme_active ) : ?>
												    <span class="easyel-importer-step-status active"><?php echo esc_html__( 'Active', 'easy-elements' ); ?></span>
                                                <?php else : ?>
                                                    <span class="easyel-importer-step-status inactive"><?php echo esc_html__( 'Inactive', 'easy-elements' ); ?></span>
                                                <?php endif; ?>
											</li>
										</ul>
										<?php
									}
									?>
									
								</div>
								<?php 
									if($is_activated_plugins === false) {
										?>
											<label class="easyel-importer-step-checkbox-warning">
												<?php echo esc_html__( 'Required plugins will be activated before import!', 'easy-elements' ); ?>
											</label>
										<?php
									}
								?>
								<div class="easyel-importer-step-actions">
									<button class="easyel-importer-step-btn-secondary"><?php echo esc_html__( 'Go Back', 'easy-elements' ); ?></button>
									<button class="easyel-importer-step-btn-primary easyel-importer-step-next-btn">
										<?php echo esc_html__( 'Continue to next', 'easy-elements' ); ?>
									</button>
								</div>
							</div>
						</div>
						<div class="easyel-importer-step easyel-importer-modal-step-2" style="display:none;">
							<div class="easyel-importer-step-card">
								<h2 class="easyel-importer-step-title"><?php echo esc_html__( 'Creating your website...', 'easy-elements' ); ?></h2>
								<p class="easyel-importer-step-subtext">
									<?php echo esc_html__( 'Please wait, your website is being created. It will take few minutes. Do not reload.', 'easy-elements' ); ?>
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

								<p class="easyel-importer-step-progress-text"><?php echo esc_html__( '20% Completed', 'easy-elements' ); ?></p>
							</div>
						</div>
						<div class="easyel-importer-step easyel-importer-modal-step-3" style="display:none;">
							<div class="easyel-importer-step-card">
								<h2 class="easyel-importer-step-title"><?php echo esc_html__( 'Congratulations!!!', 'easy-elements' ); ?> 🎉</h2>
								<p class="easyel-importer-step-subtext"><?php echo esc_html__( 'Your website is now imported and ready to use.', 'easy-elements' ); ?></p>
								<img src="<?php echo esc_url(EASYELEMENTS_DIR_URL.'starter-templates/assets/img/success.gif'); ?>" class="easyel-importer-success-img"/>
								<button class="easyel-importer-step-btn-primary easyel-importer-step-btn-big">
									<?php echo esc_html__( 'Visit your website', 'easy-elements' ); ?>
								</button>
								<button class="easyel-importer-step-btn-text"><?php echo esc_html__( 'Go to dashboard', 'easy-elements' ); ?></button>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
		<?php
	}

	

	public function install_plugin() {
        check_ajax_referer( 'easyel_starter_templates_nonce', 'security' );
        
        if ( ! current_user_can( 'install_plugins' ) ) {
            wp_send_json_error( array( 'message' => __( 'Insufficient permissions.', 'easy-elements' ) ) );
        }

        $slug = isset( $_POST['slug'] ) ? sanitize_text_field( $_POST['slug'] ) : '';
        $source = isset( $_POST['source'] ) ? esc_url_raw( $_POST['source'] ) : '';

        if ( empty( $slug ) ) {
            wp_send_json_error( array( 'message' => __( 'Plugin slug is missing.', 'easy-elements' ) ) );
        }

        include_once ABSPATH . 'wp-admin/includes/class-wp-upgrader.php';
        include_once ABSPATH . 'wp-admin/includes/plugin-install.php';

        $skin = new WP_Ajax_Upgrader_Skin();
        $upgrader = new Plugin_Upgrader( $skin );

        if ( ! empty( $source ) ) {
             $result = $upgrader->install( $source );
        } else {
            // If source is empty, use WordPress.org directory
            $api = plugins_api( 'plugin_information', array( 'slug' => $slug, 'fields' => array( 'sections' => false ) ) );
            if ( is_wp_error( $api ) ) {
                wp_send_json_error( array( 'message' => $api->get_error_message() ) );
            }
            $result = $upgrader->install( $api->download_link );
        }

        if ( is_wp_error( $result ) ) {
            wp_send_json_error( array( 'message' => $result->get_error_message() ) );
        } elseif ( is_wp_error( $skin->result ) ) {
            wp_send_json_error( array( 'message' => $skin->result->get_error_message() ) );
        } elseif ( $skin->get_errors()->get_error_code() ) {
            wp_send_json_error( array( 'message' => $skin->get_errors()->get_error_message() ) );
        } elseif ( is_null( $result ) ) {
             wp_send_json_error( array( 'message' => __( 'Unable to connect to the filesystem. Please confirm your credentials.', 'easy-elements' ) ) );
        }

        wp_send_json_success( array( 'message' => __( 'Plugin installed successfully.', 'easy-elements' ) ) );
    }

    public function activate_plugin() {
        check_ajax_referer( 'easyel_starter_templates_nonce', 'security' );
        
        if ( ! current_user_can( 'activate_plugins' ) ) {
            wp_send_json_error( array( 'message' => __( 'Insufficient permissions.', 'easy-elements' ) ) );
        }

        $slug = isset( $_POST['slug'] ) ? sanitize_text_field( $_POST['slug'] ) : '';
        $init = isset( $_POST['init'] ) ? sanitize_text_field( $_POST['init'] ) : '';

        if ( empty( $init ) ) {
             $init = $slug . '/' . $slug . '.php';
        }
        
        $plugin_path = WP_PLUGIN_DIR . '/' . $init;
        if ( ! file_exists( $plugin_path ) ) {
             // Try to find it
             if ( ! function_exists( 'get_plugins' ) ) {
                require_once ABSPATH . 'wp-admin/includes/plugin.php';
             }
             $plugins = get_plugins();
             foreach ( $plugins as $file => $plugin ) {
                 if ( strpos( $file, $slug ) !== false ) {
                     $init = $file;
                     break;
                 }
             }
        }

        $result = activate_plugin( $init );

        if ( is_wp_error( $result ) ) {
            wp_send_json_error( array( 'message' => $result->get_error_message() ) );
        }

        wp_send_json_success( array( 'message' => __( 'Plugin activated successfully.', 'easy-elements' ) ) );
    }

    public function install_theme() {
        check_ajax_referer( 'easyel_starter_templates_nonce', 'security' );

        if ( ! current_user_can( 'install_themes' ) ) {
            wp_send_json_error( array( 'message' => __( 'Insufficient permissions.', 'easy-elements' ) ) );
        }

        $slug = isset( $_POST['slug'] ) ? sanitize_text_field( $_POST['slug'] ) : '';
        $source = isset( $_POST['source'] ) ? esc_url_raw( $_POST['source'] ) : '';

        if ( empty( $slug ) ) {
            wp_send_json_error( array( 'message' => __( 'Theme slug is missing.', 'easy-elements' ) ) );
        }

        include_once ABSPATH . 'wp-admin/includes/class-wp-upgrader.php';
        include_once ABSPATH . 'wp-admin/includes/theme.php';

        $skin = new WP_Ajax_Upgrader_Skin();
        $upgrader = new Theme_Upgrader( $skin );

        if ( ! empty( $source ) ) {
            $result = $upgrader->install( $source );
        } else {
            $api = themes_api( 'theme_information', array( 'slug' => $slug, 'fields' => array( 'sections' => false ) ) );
            if ( is_wp_error( $api ) ) {
                wp_send_json_error( array( 'message' => $api->get_error_message() ) );
            }
            $result = $upgrader->install( $api->download_link );
        }

        if ( is_wp_error( $result ) ) {
            wp_send_json_error( array( 'message' => $result->get_error_message() ) );
        } elseif ( is_wp_error( $skin->result ) ) {
            wp_send_json_error( array( 'message' => $skin->result->get_error_message() ) );
        } elseif ( $skin->get_errors()->get_error_code() ) {
            wp_send_json_error( array( 'message' => $skin->get_errors()->get_error_message() ) );
        } elseif ( is_null( $result ) ) {
            wp_send_json_error( array( 'message' => __( 'Unable to connect to the filesystem. Please confirm your credentials.', 'easy-elements' ) ) );
        }

        wp_send_json_success( array( 'message' => __( 'Theme installed successfully.', 'easy-elements' ) ) );
    }

    public function activate_theme() {
        check_ajax_referer( 'easyel_starter_templates_nonce', 'security' );

        if ( ! current_user_can( 'switch_themes' ) ) {
            wp_send_json_error( array( 'message' => __( 'Insufficient permissions.', 'easy-elements' ) ) );
        }

        $slug = isset( $_POST['slug'] ) ? sanitize_text_field( $_POST['slug'] ) : '';

        if ( empty( $slug ) ) {
            wp_send_json_error( array( 'message' => __( 'Theme slug is missing.', 'easy-elements' ) ) );
        }

        switch_theme( $slug );

        wp_send_json_success( array( 'message' => __( 'Theme activated successfully.', 'easy-elements' ) ) );
    }

    public function import_content() {
        check_ajax_referer( 'easyel_starter_templates_nonce', 'security' );

        if ( ! current_user_can( 'manage_options' ) ) {
            wp_send_json_error( array( 'message' => __( 'Insufficient permissions.', 'easy-elements' ) ) );
        }

        $import_file_url = isset( $_POST['import_file_url'] ) ? esc_url_raw( $_POST['import_file_url'] ) : '';

        if ( empty( $import_file_url ) ) {
            wp_send_json_error( array( 'message' => __( 'Import file URL is missing.', 'easy-elements' ) ) );
        }

        require_once ABSPATH . 'wp-admin/includes/file.php';
        require_once ABSPATH . 'wp-admin/includes/plugin.php';

        $file_ext = strtolower( pathinfo( $import_file_url, PATHINFO_EXTENSION ) );

        if ( 'xml' === $file_ext ) {
            $this->process_xml_import( $import_file_url );
        } elseif ( 'zip' === $file_ext || 'kit' === $file_ext ) {
            $this->process_kit_import( $import_file_url );
        } else {
             wp_send_json_error( array( 'message' => __( 'Unsupported file type. Found: ' . $file_ext, 'easy-elements' ) ) );
        }
    }

    private function process_xml_import( $url ) {
         // Download the file
        $tmp_file = download_url( $url );

        if ( is_wp_error( $tmp_file ) ) {
            wp_send_json_error( array( 'message' => $tmp_file->get_error_message() ) );
        }

        // Check if WP_Import exists
        if ( ! defined( 'WP_LOAD_IMPORTERS' ) ) {
            define( 'WP_LOAD_IMPORTERS', true );
        }

        if ( ! class_exists( 'WP_Import' ) ) {
            $wp_importer = WP_PLUGIN_DIR . '/wordpress-importer/wordpress-importer.php';
            if ( file_exists( $wp_importer ) ) {
                include_once $wp_importer;
            } else {
                 // Try to find it in the plugins directory
                 if ( ! function_exists( 'get_plugins' ) ) {
                    require_once ABSPATH . 'wp-admin/includes/plugin.php';
                 }
                 $plugins = get_plugins();
                 foreach ( $plugins as $file => $plugin ) {
                     if ( strpos( $file, 'wordpress-importer.php' ) !== false ) {
                         include_once WP_PLUGIN_DIR . '/' . $file;
                         break;
                     }
                 }
            }
        }

        if ( ! class_exists( 'WP_Import' ) ) {
             @unlink( $tmp_file );
             wp_send_json_error( array( 'message' => __( 'WordPress Importer is not available. Please install and activate "WordPress Importer" plugin.', 'easy-elements' ) ) );
        }

        $importer = new \WP_Import();
        $importer->fetch_attachments = true;
        
        ob_start();
        $importer->import( $tmp_file );
        $output = ob_get_clean();

        @unlink( $tmp_file );

        $this->assign_menu();
        $this->clear_elementor_cache();

        wp_send_json_success( array( 'message' => __( 'Content imported successfully.', 'easy-elements' ) ) );
    }

    private function clear_elementor_cache() {
        if ( class_exists( '\Elementor\Plugin' ) ) {
            \Elementor\Plugin::$instance->files_manager->clear_cache();
        }
    }

    private function process_kit_import( $url ) {
        if ( ! did_action( 'elementor/loaded' ) ) {
             wp_send_json_error( array( 'message' => __( 'Elementor is not loaded.', 'easy-elements' ) ) );
        }

        $tmp_file = download_url( $url );

        if ( is_wp_error( $tmp_file ) ) {
            wp_send_json_error( array( 'message' => $tmp_file->get_error_message() ) );
        }

        // Repair Kit ZIP if needed
        $this->repair_kit_zip( $tmp_file );

        try {
            $import_export_module = \Elementor\Plugin::$instance->app->get_component( 'import-export' );
            
            // 1. Upload Kit
            $upload_result = $import_export_module->upload_kit( $tmp_file, 'local' );
            
            $session_id = $upload_result['session'];
            
            // 2. Import Kit (default settings include everything)
            $import_result = $import_export_module->import_kit( $session_id, [], false );

            @unlink( $tmp_file );

            $this->assign_menu();
            $this->clear_elementor_cache();
            
            wp_send_json_success( array( 'message' => __( 'Elementor Kit imported successfully.', 'easy-elements' ) ) );

        } catch ( \Exception $e ) {
            @unlink( $tmp_file );
            wp_send_json_error( array( 'message' => $e->getMessage() ) );
        } catch ( \Error $e ) {
            @unlink( $tmp_file );
            wp_send_json_error( array( 'message' => $e->getMessage() ) );
        }
    }

    private function repair_kit_zip( $zip_file ) {
        if ( ! class_exists( 'ZipArchive' ) ) {
            return;
        }

        $zip = new \ZipArchive();
        if ( $zip->open( $zip_file ) === true ) {
            
            for( $i = 0; $i < $zip->numFiles; $i++ ) {
                $filename = $zip->getNameIndex( $i );
                
                // Check if it is a JSON file in ee-elementor-hf
                if ( strpos( $filename, 'content/ee-elementor-hf/' ) !== false && substr( $filename, -5 ) === '.json' ) {
                    $json = $zip->getFromIndex( $i );
                    $data = json_decode( $json, true );

                    if ( isset( $data['metadata'] ) ) {
                        $changed = false;
                        $meta_keys = [ 'ehf_target_include_locations', 'ehf_target_exclude_locations', 'ehf_target_user_roles' ];
                        
                        foreach ( $meta_keys as $key ) {
                            if ( isset( $data['metadata'][$key] ) && is_string( $data['metadata'][$key] ) ) {
                                // Attempt to unserialize
                                $unserialized = @unserialize( $data['metadata'][$key] );
                                if ( $unserialized !== false || $data['metadata'][$key] === 'b:0;' ) {
                                     $data['metadata'][$key] = $unserialized;
                                     $changed = true;
                                }
                            }
                        }

                        if ( $changed ) {
                            $zip->addFromString( $filename, json_encode( $data ) );
                        }
                    }
                }
            }
            $zip->close();
        }
    }

}
add_action( 'plugins_loaded', function(){
	new Easyel_Starter_Templates();
} );
