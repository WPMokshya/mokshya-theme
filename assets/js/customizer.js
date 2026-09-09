/**
 * Customizer Live Preview
 *
 * @package Mokshya
 */

(function($) {
    'use strict';

    var buttonSelector = 'button, .button, .btn, .wp-block-button__link, .wp-element-button';
    var buttonHoverSelector = 'button:hover, .button:hover, .btn:hover, .wp-block-button__link:hover, .wp-element-button:hover';

    function updateButtonHoverStyles() {
        var style = document.getElementById('mokshya-customizer-button-hover-styles');

        if (!style) {
            style = document.createElement('style');
            style.id = 'mokshya-customizer-button-hover-styles';
            document.head.appendChild(style);
        }

        style.textContent = buttonHoverSelector + ' { background-color: ' + wp.customize('mokshya_button_hover_bg_color')() + '; color: ' + wp.customize('mokshya_button_hover_text_color')() + '; }';
    }

    // Primary Color
    wp.customize('mokshya_primary_color', function(value) {
        value.bind(function(to) {
            $('a, .primary-color').css('color', to);
            $('button, .button, .btn').css('background-color', to);
        });
    });

    // Secondary Color
    wp.customize('mokshya_secondary_color', function(value) {
        value.bind(function(to) {
            $('.secondary-color').css('color', to);
        });
    });

    // Header Background
    function updateHeaderBackground() {
        var bgType = wp.customize('mokshya_header_bg_type') ? wp.customize('mokshya_header_bg_type')() : 'color';
        var $header = $('header.mokshya-header');

        if (bgType === 'gradient') {
            var startColor = wp.customize('mokshya_header_bg_gradient_start') ? wp.customize('mokshya_header_bg_gradient_start')() : '#667eea';
            var endColor = wp.customize('mokshya_header_bg_gradient_end') ? wp.customize('mokshya_header_bg_gradient_end')() : '#764ba2';
            var direction = wp.customize('mokshya_header_bg_gradient_direction') ? wp.customize('mokshya_header_bg_gradient_direction')() : 'to right';

            if (direction === 'radial') {
                $header.css({
                    'background': 'radial-gradient(circle, ' + startColor + ', ' + endColor + ')',
                    'background-color': ''
                });
            } else {
                $header.css({
                    'background': 'linear-gradient(' + direction + ', ' + startColor + ', ' + endColor + ')',
                    'background-color': ''
                });
            }
        } else {
            var bgColor = wp.customize('mokshya_header_bg_color') ? wp.customize('mokshya_header_bg_color')() : '#ffffff';
            $header.css({
                'background': bgColor,
                'background-color': bgColor
            });
        }
    }

    wp.customize('mokshya_header_bg_type', function(value) {
        value.bind(updateHeaderBackground);
    });

    wp.customize('mokshya_header_bg_color', function(value) {
        value.bind(updateHeaderBackground);
    });

    wp.customize('mokshya_header_bg_gradient_start', function(value) {
        value.bind(updateHeaderBackground);
    });

    wp.customize('mokshya_header_bg_gradient_end', function(value) {
        value.bind(updateHeaderBackground);
    });

    wp.customize('mokshya_header_bg_gradient_direction', function(value) {
        value.bind(updateHeaderBackground);
    });

    // Footer Background Color
    wp.customize('mokshya_footer_bg_color', function(value) {
        value.bind(function(to) {
            $('footer').css('background-color', to);
        });
    });

    // Button Background Color
    wp.customize('mokshya_button_bg_color', function(value) {
        value.bind(function(to) {
            $(buttonSelector).css('background-color', to);
        });
    });

    // Button Text Color
    wp.customize('mokshya_button_text_color', function(value) {
        value.bind(function(to) {
            $(buttonSelector).css('color', to);
        });
    });

    // Button Hover Colors
    wp.customize('mokshya_button_hover_bg_color', function(value) {
        value.bind(updateButtonHoverStyles);
    });

    wp.customize('mokshya_button_hover_text_color', function(value) {
        value.bind(updateButtonHoverStyles);
    });

    // Button Border
    wp.customize('mokshya_button_border_color', function(value) {
        value.bind(function(to) {
            $(buttonSelector).css('border-color', to);
        });
    });

    wp.customize('mokshya_button_border_width', function(value) {
        value.bind(function(to) {
            $(buttonSelector).css('border-width', to + 'px');
        });
    });

    wp.customize('mokshya_button_border_style', function(value) {
        value.bind(function(to) {
            $(buttonSelector).css('border-style', to);
        });
    });

    // Button Border Radius
    wp.customize('mokshya_button_border_radius', function(value) {
        value.bind(function(to) {
            $(buttonSelector).css('border-radius', to + 'px');
        });
    });

    // Button Padding
    wp.customize('mokshya_button_padding_vertical', function(value) {
        value.bind(function(to) {
            $(buttonSelector).css('padding-top', to + 'px').css('padding-bottom', to + 'px');
        });
    });

    wp.customize('mokshya_button_padding_horizontal', function(value) {
        value.bind(function(to) {
            $(buttonSelector).css('padding-left', to + 'px').css('padding-right', to + 'px');
        });
    });

    // Button Typography
    wp.customize('mokshya_button_font_size', function(value) {
        value.bind(function(to) {
            $(buttonSelector).css('font-size', to + 'px');
        });
    });

    wp.customize('mokshya_button_font_weight', function(value) {
        value.bind(function(to) {
            $(buttonSelector).css('font-weight', to);
        });
    });

    // Button Transition
    wp.customize('mokshya_button_transition_duration', function(value) {
        value.bind(function(to) {
            $(buttonSelector).css('transition-duration', to + 'ms');
        });
    });

    // Body Font Size
    wp.customize('mokshya_body_font_size', function(value) {
        value.bind(function(to) {
            $('body').css('font-size', to + 'px');
        });
    });

    // Site Title
    wp.customize('blogname', function(value) {
        value.bind(function(to) {
            $('.site-title a').text(to);
        });
    });

    // Site Description
    wp.customize('blogdescription', function(value) {
        value.bind(function(to) {
            $('.site-description').text(to);
        });
    });

})(jQuery);
