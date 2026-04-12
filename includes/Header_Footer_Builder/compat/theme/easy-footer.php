<?php 
if ( ! defined( 'ABSPATH' ) ) {
    exit;
} ?>
<?php if ( !is_404() ) {
    do_action( 'easy_footer' );
} ?>
</div><!-- #page -->
<?php do_action( 'easy_before_footer_close' ); ?>
<?php wp_footer(); ?>
</body>
</html>
