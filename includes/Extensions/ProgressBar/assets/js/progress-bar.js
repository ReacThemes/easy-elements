(function ($) {
    "use strict";

   
    $(window).on('elementor/frontend/init', function () {

        elementor.settings.page.addChangeCallback(
            'easyel_enable_progress',
            function (newValue) {
                if (newValue === 'yes') {
                    elementor.reloadPreview();
                } else {
                    $('#easyel-reading-progress-bar').hide();
                }
            }
        );

        elementor.settings.page.addChangeCallback(
            'easyel_progress_position',
            function (newValue) {
                let $bar = $('#easyel-reading-progress-bar');

                if (newValue === 'bottom') {
                    $bar.css({ top: 'auto', bottom: '0' });
                } else {
                    $bar.css({ top: '0', bottom: 'auto' });
                }
            }
        );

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

        elementor.settings.page.addChangeCallback(
            'easyel_progress_height',
            function (newValue) {
                if (newValue && newValue.size) {
                    $('#easyel-reading-progress-bar').css(
                        'height',
                        newValue.size + 'px'
                    );
                }
            }
        );

    });

})(jQuery);