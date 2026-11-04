/**
 * Customizer Live Preview
 *
 * @package Mokshya
 */

(function($) {
    'use strict';

    var buttonSelector = 'button, .button, .btn, .wp-block-button__link, .wp-element-button';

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

    function updateHeaderBackground(to) {
        $('header.mokshya-header').css({
            background: to,
            'background-color': to
        });
    }

    wp.customize('mokshya_header_bg_color', function(value) {
        value.bind(function(to) {
            updateHeaderBackground(to);
        });
    });

    // Footer Background Color
    wp.customize('mokshya_footer_bg_color', function(value) {
        value.bind(function(to) {
            $('footer.site-footer').css('background-color', to);
        });
    });

    wp.customize('mokshya_button_radius', function(value) {
        value.bind(function(to) {
            $(buttonSelector).css('border-radius', to + 'px');
        });
    });

    wp.customize('mokshya_button_style', function(value) {
        value.bind(function(to) {
            $(buttonSelector).css({
                'background-color': to === 'outline' ? 'transparent' : '',
                'border': to === 'outline' ? '1px solid var(--wp--preset--color--primary, #0073aa)' : '',
                color: to === 'outline' ? 'var(--wp--preset--color--primary, #0073aa)' : ''
            });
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
