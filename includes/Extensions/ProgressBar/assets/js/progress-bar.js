(function ($) {
    "use strict";

    $(window).on('elementor/frontend/init', function () {

        // Enable/disable progress
        elementor.settings.page.addChangeCallback(
            'easyel_enable_progress',
            function (newValue) {
                let $wrapper = $('.easyel-progress-wrapper');
                if (newValue === 'yes') {
                    elementor.reloadPreview();
                    $wrapper.show();
                    $('#easyel-reading-progress-bar').show();
                } else {
                    $wrapper.hide();
                    $('#easyel-reading-progress-bar').hide();
                }
            }
        );

        // Position change
        elementor.settings.page.addChangeCallback(
            'easyel_progress_position',
            function (newValue) {
                let $wrapper = $('.easyel-progress-wrapper');
                if ($wrapper.length) {
                    if (newValue === 'bottom') {
                        $wrapper.css({ top: 'auto', bottom: '0' });
                    } else {
                        $wrapper.css({ top: '0', bottom: 'auto' });
                    }
                }
            }
        );

        elementor.settings.page.addChangeCallback(
            'easyel_progress_bg_color',
            function (newValue) {
                let $wrapper = $('.easyel-progress-wrapper');

                console.log( newValue )
                if ($wrapper.length && newValue) {
                   
                    $wrapper.css({
                        'background-color': newValue,
                        '--easyel-progress-bg-color': newValue
                    });
                }
            }
        );

        // Progress bar color
        elementor.settings.page.addChangeCallback(
            'easyel_progress_color',
            function (newValue) {
                let styleTag = $('#easyel-progress-dynamic-style');
                if (!styleTag.length) {
                    $('head').append('<style id="easyel-progress-dynamic-style"></style>');
                    styleTag = $('#easyel-progress-dynamic-style');
                }
                styleTag.html(`
                    #easyel-reading-progress-bar::-webkit-progress-value {
                        background-color: ${newValue} !important;
                    }
                    #easyel-reading-progress-bar::-moz-progress-bar {
                        background-color: ${newValue} !important;
                    }
                `);
            }
        );

        // Height change
        elementor.settings.page.addChangeCallback(
            'easyel_progress_height',
            function (newValue) {
                if (newValue && newValue.size) {
                    let $wrapper = $('.easyel-progress-wrapper');
                    let $bar = $('#easyel-reading-progress-bar');

                    if ($wrapper.length) {
                        $wrapper.css('height', newValue.size + 'px');
                    }
                    if ($bar.length) {
                        $bar.css('height', newValue.size + 'px');
                    }
                }
            }
        );

    });

})(jQuery);
