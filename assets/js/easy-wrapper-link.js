jQuery(document).ready(function ($) {
    'use strict';

    $('body').on('click', '.easyel-wrapper-link', function (e) {
        e.preventDefault();

        const $el = $(this);
        const settings = $el.data('easyel-wrapper-link'); 

        if (!settings || !settings.url) return;

        if (settings.url.startsWith('#')) {
            const target = $(settings.url);
            if (target.length) {
                $('html, body').animate({ scrollTop: target.offset().top }, 600);
            }
            return;
        }

        if (!/^https?:\/\//i.test(settings.url)) return;

       
        const linkId = 'easyel-wrapper-link-' + $el.data('id');

        if ($('#' + linkId).length === 0) {
            $('<a/>', {
                id: linkId,
                href: settings.url,
                target: settings.is_external ? '_blank' : '_self',
                rel: settings.is_external ? 'noopener noreferrer' : '',
                class: 'easyel-hidden-link'
            }).appendTo('body');
        }

        document.getElementById(linkId).click();
    });
});
