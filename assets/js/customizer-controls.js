/**
 * Customizer Controls
 *
 * @package Mokshya
 */

(function($) {
    'use strict';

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

    if (window.wp && wp.customize) {
        wp.customize.bind('ready', function() {
            initializeHeaderBackgroundControls();
        });
    }
})(jQuery);