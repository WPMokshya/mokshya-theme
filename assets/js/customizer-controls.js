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

    function initializeHeaderBackgroundControls() {
        if (!window.wp || !wp.customize || !wp.customize.control) {
            return;
        }

        wp.customize('mokshya_header_bg_type', function(setting) {
            var toggleControls = function(bgType) {
                var isGradient = (bgType === 'gradient');
                var solidControl = wp.customize.control('mokshya_header_bg_color');
                var gradStartControl = wp.customize.control('mokshya_header_bg_gradient_start');
                var gradEndControl = wp.customize.control('mokshya_header_bg_gradient_end');
                var gradDirControl = wp.customize.control('mokshya_header_bg_gradient_direction');

                if (solidControl && solidControl.container) {
                    solidControl.container.toggle(!isGradient);
                }
                if (gradStartControl && gradStartControl.container) {
                    gradStartControl.container.toggle(isGradient);
                }
                if (gradEndControl && gradEndControl.container) {
                    gradEndControl.container.toggle(isGradient);
                }
                if (gradDirControl && gradDirControl.container) {
                    gradDirControl.container.toggle(isGradient);
                }
            };

            setting.bind(toggleControls);
            toggleControls(setting.get());
        });
    }

    $(initializePreviewMode);
    if (window.wp && wp.customize) {
        wp.customize.bind('ready', function() {
            initializePreviewMode();
            initializeHeaderBackgroundControls();
        });
    }
})(jQuery);