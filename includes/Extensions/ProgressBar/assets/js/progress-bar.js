(function ($) {
    "use strict";

    $(window).on('elementor/frontend/init', function () {

        $(function ($) {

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
				.css({ opacity: 0, visibility: 'hidden' });

			$(window).one('scroll', function () {
				activated = true;
				updateProgressfunc();
				easyprogressBar.css({ opacity: 1, visibility: 'visible' });
			});

			$(window).on('scroll resize', function () {
				if (!activated) return;
				window.requestAnimationFrame(updateProgressfunc);
			});

		});

    });

})(jQuery);
