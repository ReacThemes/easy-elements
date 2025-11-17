<?php 
if (!defined('ABSPATH')) {
    exit;
} // Exit if accessed directly
?>
<div class=" easyel-overview-area">
    <!-- Start Banner Area  -->
    <div class="easyel-banner-section easyel-border-radius-20 overflow-hidden easyel-position-rl">
        <div class="easyel-banner-content-area">
            <div class="easyel-banner-content">
                <img src="<?php echo esc_url( EASYELEMENTS_DIR_URL .'admin/img/easy-logo.png') ;?>" alt="logo">
                <h1 class="title easyel-tColor"><?php echo wp_kses_post( __( 'All <span>addons</span> for Elementor page builder', 'easy-elements' ) ); ?></h1>
                <div class="easyel-banner-rating easyel-dflex easyel-align-center easyel-justify-between">
                    <div class="easyel-rating-content easyel-dflex easyel-align-center">
                        <h3 class="easyel-tColor">5.0</h3>
                        <div class="easyel-rating">
                            <div class="rating-icon">
                                <i class="dashicons dashicons-star-filled"></i>
                                <i class="dashicons dashicons-star-filled"></i>
                                <i class="dashicons dashicons-star-filled"></i>
                                <i class="dashicons dashicons-star-filled"></i>
                                <i class="dashicons dashicons-star-filled"></i>
                            </div>
                            <span><?php esc_html_e('502 reviews','easy-elements' )?></span>
                        </div>
                    </div>
                    <a href="https://wpeasyelements.com/pricing/" class="easyel-btn easyel-decoration-none" target="_blank">
                        <i class="easyelIcon-crown"></i>
                        <?php esc_html_e('Upgrade to pro','easy-elements' )?>
                    </a>
                </div>
            </div>
        </div>
        <img src="<?php echo esc_url( EASYELEMENTS_DIR_URL .'admin/img/overview/banner-shape-1.svg' ); ?>" class="easyel-position-ab easyel-top-0 easyel-start-0 easyel-shape-1" alt="logo">
        <img src="<?php echo esc_url( EASYELEMENTS_DIR_URL.'admin/img/overview/banner-shape-2.svg' ); ?>" class="easyel-position-ab easyel-top-0 easyel-start-0  easyel-shape-2" alt="logo">
        <img src="<?php echo esc_url( EASYELEMENTS_DIR_URL .'admin/img/overview/easy-right-gallery-overview.svg' ); ?>" class="easyel-position-ab easyel-top-0 easyel-end-0  easyel-shape-3" alt="logo">
    </div>
    <!-- End Banner Area  -->

    <!-- Start Documentation Area  -->
    <div class="easyel-documentation-section easyel-section-gap">
        <div class="easyel-docx-area easyel-dflex easyel-align-center">
            <div class="easyel-docx-image-area easyel-border-radius-20">
                <img src="<?php echo esc_url ( EASYELEMENTS_DIR_URL.'admin/img/overview/docx.png' ) ; ?>" alt="document-image">
            </div>
            <div class="easyel-docx-content-area">
                <div class="easyel-docx-content easyel-section-heading">
                    <h2 class="easyel-title"><?php esc_html_e('Read Easy Documentation','easy-elements');?></h2>
                    <p class="easyel-desc"><?php esc_html_e('Get started with Easy Elements by reading the quick documentation guide. Build awesome websites for you or your clients with ease.', 'easy-elements'); ?></p>
                </div>
                <a href="https://wpeasyelements.com/docs/" class="easyel-btn easyel-decoration-none" target="_blank">
                    <i class="easyelIcon-tick-square"></i>
                    <?php esc_html_e('Get started','easy-elements' )?>
                </a>
            </div>
        </div>
    </div>
    <!-- End Documentation Area  -->

    <!-- Start Video Area  -->
    <div class="easyel-video-section easyel-section-gap easyel-py-0">
        <div class="easyel-video-area">
            <div class="easyel-video-heading easyel-section-heading">
                <h2 class="easyel-title"><?php esc_html_e('Video Tutorials','easy-elements');?></h2>
                <p class="easyel-desc"><?php esc_html_e('Get started with Easy Elements by reading the quick documentation guide.', 'easy-elements'); ?></p>
            </div>
            <div class="easyel-video-items easyel-dflex easyel-align-center easyel-justify-between">
                <div class="easyel-video-item">
                    <div class="easyel-video-img">
                        <a href="https://www.youtube.com/watch?v=vFZ-y2QVHxQ" class="easyel-focus-hide easyel-position-rl easyel-video-popup">
                            <img src="<?php echo esc_url( EASYELEMENTS_DIR_URL.'admin/img/overview/video-1.png' ); ?>" alt="video-image">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 640 640"><path d="M64 320C64 178.6 178.6 64 320 64C461.4 64 576 178.6 576 320C576 461.4 461.4 576 320 576C178.6 576 64 461.4 64 320zM252.3 211.1C244.7 215.3 240 223.4 240 232L240 408C240 416.7 244.7 424.7 252.3 428.9C259.9 433.1 269.1 433 276.6 428.4L420.6 340.4C427.7 336 432.1 328.3 432.1 319.9C432.1 311.5 427.7 303.8 420.6 299.4L276.6 211.4C269.2 206.9 259.9 206.7 252.3 210.9z"/></svg>
                        </a>
                    </div>
                    <h3 class="easyel-video-text easyel-tColor"><?php esc_html_e('Demo video will play here','easy-elements'); ?></h3>
                </div>
                <div class="easyel-video-item">
                    <div class="easyel-video-img">
                        <a href="https://www.youtube.com/watch?v=vFZ-y2QVHxQ" class="easyel-focus-hide easyel-position-rl easyel-video-popup">
                            <img src="<?php echo esc_url( EASYELEMENTS_DIR_URL.'admin/img/overview/video-2.png'); ?>" alt="video-image">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 640 640"><path d="M64 320C64 178.6 178.6 64 320 64C461.4 64 576 178.6 576 320C576 461.4 461.4 576 320 576C178.6 576 64 461.4 64 320zM252.3 211.1C244.7 215.3 240 223.4 240 232L240 408C240 416.7 244.7 424.7 252.3 428.9C259.9 433.1 269.1 433 276.6 428.4L420.6 340.4C427.7 336 432.1 328.3 432.1 319.9C432.1 311.5 427.7 303.8 420.6 299.4L276.6 211.4C269.2 206.9 259.9 206.7 252.3 210.9z"/></svg>
                        </a>
                    </div>
                    <h3 class="easyel-video-text easyel-tColor"><?php esc_html_e('Demo video will play here','easy-elements'); ?></h3>
                </div>
                <div class="easyel-video-item">
                    <div class="easyel-video-img">
                       
                        <a href="https://www.youtube.com/watch?v=vFZ-y2QVHxQ" class="easyel-focus-hide easyel-position-rl easyel-video-popup">
                            <img src="<?php echo esc_url( EASYELEMENTS_DIR_URL.'admin/img/overview/video-3.png'); ?>" alt="video-image">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 640 640">
                                <path d="M64 320C64 178.6 178.6 64 320 64C461.4 64 576 178.6 576 320C576 461.4 461.4 576 320 576C178.6 576 64 461.4 64 320zM252.3 211.1C244.7 215.3 240 223.4 240 232L240 408C240 416.7 244.7 424.7 252.3 428.9C259.9 433.1 269.1 433 276.6 428.4L420.6 340.4C427.7 336 432.1 328.3 432.1 319.9C432.1 311.5 427.7 303.8 420.6 299.4L276.6 211.4C269.2 206.9 259.9 206.7 252.3 210.9z"/>
                            </svg>
                        </a>
                    </div>
                    <h3 class="easyel-video-text easyel-tColor"><?php esc_html_e('Demo video will play here','easy-elements'); ?></h3>
                </div>
            </div>
            <div class="easyel-video-btn">
                <a href="#" class="easyel-btn easyel-decoration-none" target="_blank">
                    <i class="easyelIcon-video-tick"></i>
                    <?php esc_html_e('Watch more videos','easy-elements' ); ?>
                </a>
            </div>
        </div>
    </div>
    <!-- Video Popup Area  -->
    <div id="easyel-popup-video-area">
        <div class="easyel-popup-content">
            <span class="easyel-popup-close easyel-dflex easyel-align-center">&times;</span>
            <div class="easyel-popup-video"></div>
        </div>
    </div>
    <!-- End Video Area  -->

    <!-- Start Faq Area  -->
    <div class="easyel-faq-section easyel-section-gap">
        <div class="easyel-faq-area easyel-dflex easyel-justify-between">
            <div class="easyel-faq-content-area">
                <div class="easyel-faq-heading easyel-section-heading">
                    <h2 class="easyel-title"><?php esc_html_e('Frequently Asked Questions','easy-elements'); ?></h2>
                    <p class="easyel-desc"><?php esc_html_e('Get started with Easy Elements by reading the quick documentation guide.', 'easy-elements'); ?></p>
                </div>
            </div>
            <div class="easyel-faq-item-area">
                <div class="easyel-faq-items">
                    <div class="easyel-faq-item active">
                        <button class="easyel-faq-item-heading">
                            <span> <?php esc_html_e( 'Does this require Elementor Pro?', 'easy-elements'); ?></span>					
                        </button>
                        <div class="easyel-faq-item-content">
                            <?php esc_html_e( "No. It works with Elementor Free. Some features may enhance with Pro, but it's not required.", 'easy-elements'); ?>				
                        </div>
                    </div>
                    <div class="easyel-faq-item ">
                        <button class="easyel-faq-item-heading">
                           <span><?php esc_html_e( 'Is technical support or documentation provided for this plugin?', 'easy-elements'); ?></span>				
                        </button>
                        <div class="easyel-faq-item-content">
                            <?php esc_html_e( 'Our website offers comprehensive, easy-to-follow documentation along with 24/7 dedicated support for resolving technical issues. ', 'easy-elements'); ?>
                        </div>
                    </div>
                    <div class="easyel-faq-item ">
                        <button class="easyel-faq-item-heading">
                          <span> <?php esc_html_e( 'Does Easy Elements work with Elementor Free?', 'easy-elements'); ?></span>					
                        </button>
                        <div class="easyel-faq-item-content">
                            <?php esc_html_e( 'Yes! Easy Elements is fully compatible with both Elementor Free and Elementor Pro.', 'easy-elements'); ?>				
                        </div>
                    </div>
                    <div class="easyel-faq-item ">
                        <button class="easyel-faq-item-heading">
                          <span> <?php esc_html_e( 'Will Easy Elements slow down my website?', 'easy-elements'); ?></span>					
                        </button>
                        <div class="easyel-faq-item-content">
                            <?php esc_html_e( 'No. Easy Elements is lightweight, performance-optimized, and written with clean code. You can also disable unused widgets from the Elements Control panel to keep your site fast and efficient.', 'easy-elements'); ?>				
                        </div>
                    </div>

                    <div class="easyel-faq-item ">
                        <button class="easyel-faq-item-heading">
                          <span> <?php esc_html_e( 'What extra features do I get with the Pro version?', 'easy-elements'); ?></span>					
                        </button>
                        <div class="easyel-faq-item-content">
                            <?php esc_html_e( 'The Pro version includes 30+ premium widgets, 20+ extensions, GSAP ScrollTrigger animations, Magic Cursor, Reveal Image, Image Carousel, Post Slider, Pricing Tab, Marquee, and many more advanced design tools.', 'easy-elements'); ?>				
                        </div>
                    </div>

                    <div class="easyel-faq-item ">
                        <button class="easyel-faq-item-heading">
                          <span> <?php esc_html_e( 'Can I customize all widgets inside the Elementor editor?', 'easy-elements'); ?></span>					
                        </button>
                        <div class="easyel-faq-item-content">
                            <?php esc_html_e( 'Yes. Every widget is fully customizable using Elementor’s Content, Style, and Advanced controls.', 'easy-elements'); ?>				
                        </div>
                    </div>
				</div>
            </div>
        </div>
    </div>
    <!-- End Faq Area  -->

    <!-- Start Request Feature Area  -->
     <div class="easyel-requestFeature-section easyel-border-radius-20">
        <div class="easyel-requestFeature-heading easyel-section-heading">
            <h2 class="easyel-title"><?php esc_html_e('Missing Any Feature','easy-elements');?></h2>
            <p class="easyel-desc"><?php esc_html_e('Flex is a Small SaaS Business. Flex isn’t a traditional company. We believe a diverse team, approaches to work and transparency are key to our success.', 'easy-elements'); ?></p>
            <a href="https://wpeasyelements.com/contact/" class="easyel-btn easyel-decoration-none" target="_blank">
                <i class="easyelIcon-sms-tracking"></i>
                <?php esc_html_e('Request Feature','easy-elements' ); ?>
            </a>
        </div>
        <div class="easyel-requestFeature-image">
            <img src="<?php echo esc_url( EASYELEMENTS_DIR_URL.'admin/img/overview/question.png');?>" alt="Request Image">
        </div>
     </div>
    <!-- End Request Feature Area  -->

    <!-- Start Support Area  -->
     <div class="easyel-support-section">
        <div class="easyel-support-area easyel-dflex easyel-justify-between">
            <div class="easyel-support-item easyel-border-radius-20 easyel-support-item-left">
                <img src="<?php echo esc_url( EASYELEMENTS_DIR_URL.'admin/img/overview/support.png'); ?>" alt="Support Image">
                <div class="easyel-support-heading easyel-section-heading">
                    <h2 class="easyel-title"><?php esc_html_e('Support & Feedback','easy-elements');?></h2>
                    <p class="easyel-desc"><?php esc_html_e('Feeling like to consult with an expert? Take live Chat support immediately from Easy Elements. We are always ready to help you 24/7.', 'easy-elements'); ?></p>
                </div>
                <a href="https://themewant.com/support/" class="easyel-btn easyel-decoration-none" target="_blank">
                    <i class="easyelIcon-messages"></i>
                    <?php esc_html_e('Get Support','easy-elements' ); ?>
                </a>
            </div>
            <div class="easyel-support-item easyel-border-radius-20 easyel-support-item-right">
                <img src="<?php echo esc_url(EASYELEMENTS_DIR_URL.'admin/img/overview/subscription.png'); ?>" alt="Subscription Image">
               <div class="easyel-support-heading easyel-section-heading">
                    <h2 class="easyel-title"><?php esc_html_e('News Letter Subscription','easy-elements');?></h2>
                    <p class="easyel-desc"><?php esc_html_e('To get updated news, current offers, deals, and tips please subscribe to our Newsletters.', 'easy-elements'); ?></p>
               </div>
                <a href="https://wpeasyelements.com/subscribe-now/" class="easyel-btn easyel-decoration-none" target="_blank">
                    <i class="easyelIcon-notification"></i>
                    <?php esc_html_e('Subscribe Now','easy-elements' ); ?>
                </a>
            </div>
        </div>
     </div>
    <!-- End Support Area  -->

</div>