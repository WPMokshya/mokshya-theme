/**
 * Customizer Live Preview
 *
 * @package Mokshya
 */

(function($) {
    'use strict';

    // Container Width
    wp.customize('mokshya_container_width', function(value) {
        value.bind(function(to) {
            $('.mokshya-container').css('max-width', to + 'px');
        });
    });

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

    // Header Background Color
    wp.customize('mokshya_header_bg_color', function(value) {
        value.bind(function(to) {
            $('header').css('background-color', to);
        });
    });

    // Footer Background Color
    wp.customize('mokshya_footer_bg_color', function(value) {
        value.bind(function(to) {
            $('footer').css('background-color', to);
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
