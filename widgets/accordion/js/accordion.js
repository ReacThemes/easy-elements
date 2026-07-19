(function($) {
    "use strict";
    function handle_accordion_($scope) {
        const $faqItems = $scope.find('.eel-accordion-item');
        const duration = 300;

        $faqItems.each(function () {
            const $item = $(this);
            const $question = $item.find('.eel-accordion-question');
            const $answer = $item.find('.eel-accordion-answer');

            $question.off('click.accordionToggle');

            // Initial state
            if ($item.hasClass('active')) {
                $answer.stop().slideDown(0);
            } else {
                $answer.stop().slideUp(0);
            }

            $question.on('click.accordionToggle', function () {
                const isActive = $item.hasClass('active');

                // Close all other items
                $faqItems.not($item).each(function () {
                    var $other = $(this);
                    if ($other.hasClass('active')) {
                        $other.removeClass('active');
                        $other.find('.eel-accordion-answer').stop(true).slideUp(duration);
                    }
                });

                // Toggle current
                if (isActive) {
                    $item.removeClass('active');
                    $answer.stop(true).slideUp(duration);
                } else {
                    $item.addClass('active');
                    $answer.stop(true).slideDown(duration);
                }
            });
        });
    }

    function checkStickySection() {
        const stickySection = document.querySelector('.eel-accordion-sticky');
        document.body.classList.toggle('sticky-enabled-overlap-accordion', !!stickySection);
    }

    $(window).on('elementor/frontend/init', function () {
        elementorFrontend.hooks.addAction('frontend/element_ready/eel-accordion.default', handle_accordion_);

        checkStickySection();

        const observer = new MutationObserver(checkStickySection);
        observer.observe(document.body, { childList: true, subtree: true });
    });

})(jQuery);
