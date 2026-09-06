/**
 * Customizer Controls
 *
 * @package Mokshya
 */

(function($) {
    'use strict';

    var previewModeClass = 'mokshya-preview-mode';
    var previewModeButton = $('<button>', {
        type: 'button',
        class: 'button mokshya-preview-mode-toggle',
        'aria-pressed': 'false',
        title: 'Preview mode'
    }).append($('<span>', {
        class: 'dashicons dashicons-visibility',
        'aria-hidden': 'true'
    })).append($('<span>', {
        class: 'screen-reader-text',
        text: 'Preview mode'
    }));

    function setPreviewMode(enabled) {
        $('body').toggleClass(previewModeClass, enabled);
        previewModeButton.attr('aria-pressed', enabled ? 'true' : 'false');
        previewModeButton.attr('title', enabled ? 'Exit preview mode' : 'Preview mode');
        previewModeButton.find('.screen-reader-text').text(enabled ? 'Exit preview mode' : 'Preview mode');
    }

    function initializePreviewMode() {
        var publishButton = $('#save');

        if (!publishButton.length || $('.mokshya-preview-mode-toggle').length) {
            return;
        }

        $('<style>', {
            text: '.mokshya-preview-mode-toggle { margin-left: 8px; min-width: 30px; padding: 4px 6px; }' +
                '.mokshya-preview-mode .wp-full-overlay-sidebar { display: none; }' +
                '.mokshya-preview-mode .wp-full-overlay-main { left: 0; }'
        }).appendTo('head');

        previewModeButton.on('click', function() {
            setPreviewMode(!$('body').hasClass(previewModeClass));
        }).insertAfter(publishButton);

        $(document).on('keydown', function(event) {
            if (event.key === 'Escape' && $('body').hasClass(previewModeClass)) {
                setPreviewMode(false);
            }
        });
    }

    $(initializePreviewMode);
    wp.customize.bind('ready', initializePreviewMode);
})(jQuery);