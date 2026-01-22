( function( $ ) {
	// Mega menu
	// if ( $('.easyel--elementor-template-mega-menu').hasClass('easyel-mega--current') ) {
    //     $('.easyel--elementor-template-mega-menu').parent().addClass("easyel-mega--current-active menu-item-has-children");
    // }

	// Mobile Menu Sidebar
	if ($('.sidebar-on-mobile').length) {
		// Add icon inside each .sub-arrow dynamically
		$('.sidebar-on-mobile ul > .menu-item-has-children a').each(function(){	
			var $a = $(this);
			var href = $a.attr('href');

			if (href === '#' || href === '' || href === 'javascript:void(0)') {
				$a.addClass('easyel-hash');
			}

			$a.append('<i class="unicon-chevron-down"></i>');
		});	
		
		// Sidebar toggle
		$('.eel-nav-menu-icon').on('click', function(e){
			e.stopPropagation();
			$('.sidebar-on-mobile').toggleClass('easyel-open');
			$('body').toggleClass('sidebar-on-mobile-active');
		});

		// Submenu toggle on click of .sub-arrow OR .easyel-hash link
		$('.sidebar-on-mobile').on('click', '.unicon-chevron-down, a.easyel-hash', function(e){
			e.preventDefault();
			e.stopPropagation();

			var $parentLi = $(this).closest('li.menu-item-has-children');
			var $submenu = $parentLi.children('ul.sub-menu');

			// Toggle current submenu
			$submenu.stop(true, true).slideToggle(300);

			// Close other submenus at same level
			$parentLi.siblings('li.menu-item-has-children').children('ul.sub-menu').slideUp(300);

			// Toggle aria-expanded
			var expanded = $(this).attr('aria-expanded') === 'true';
			$(this).attr('aria-expanded', !expanded);

			// Toggle active class for icon rotation
			$(this).toggleClass('active');
		});

		// Click outside to close sidebar
		$(document).on('click', function(){
			$('.sidebar-on-mobile').removeClass('easyel-open');
			$('body').removeClass('sidebar-on-mobile-active');
			$('.sidebar-on-mobile ul.sub-menu').slideUp(300);
			$('.sidebar-on-mobile .sub-arrow').removeClass('active').attr('aria-expanded', false);
		});

		$('.sidebar-on-mobile, .eel-nav-menu').on('click', 'li:not(.menu-item-has-children) a', function(e){
			$('.sidebar-on-mobile li a, .eel-nav-menu li a').removeClass('eel-active');
			$(this).addClass('eel-active');
			$('.sidebar-on-mobile').removeClass('easyel-open');
			$('body').removeClass('sidebar-on-mobile-active');
		});

		// Prevent closing when clicking inside sidebar
		$('.sidebar-on-mobile').on('click', function(e){
			e.stopPropagation();
		});
	}
	
	$( window ).on( 'elementor/frontend/init', function () {
		elementorFrontend.hooks.addAction( 'frontend/element_ready/eel-navigation-menu.default' );
	});

} )( jQuery ); 



( function($){

    var EasyMenuIconHandler = function( $scope ){

        var $menu = $scope.find('.eel-nav-menu__layout-vertical');

        if (!$menu.length) return;

        var icon = $menu.data('vertical-icon');
        if (!icon) return;

        $menu.find('li > a.eel-menu-item').each(function() {
            if (!$(this).find('.eel-menu-dynamic-icon').length) {
                $(this).prepend('<i class="eel-menu-dynamic-icon ' + icon + '"></i>');
            }
        });
    };

    // Elementor Frontend + Editor
    $(window).on('elementor/frontend/init', function(){
        elementorFrontend.hooks.addAction(
            'frontend/element_ready/eel-navigation-menu.default', // YOUR WIDGET NAME
            EasyMenuIconHandler
        );
    });

	document.addEventListener('DOMContentLoaded', function () {
	const toggle = document.querySelector('.eel-nav-menu__toggle');
	const menu   = document.querySelector('.eel-nav-menu');

	if (!toggle || !menu) return;

	toggle.addEventListener('click', function () {
		menu.classList.toggle('is-open');
	});
});


})(jQuery);
