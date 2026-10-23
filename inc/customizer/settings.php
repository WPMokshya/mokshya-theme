<?php
/**
 * Customizer Settings
 *
 * @package Mokshya
 */

if (!defined('ABSPATH')) {
    exit;
}

require_once __DIR__ . '/panels/header.php';
require_once __DIR__ . '/panels/page-header.php';
require_once __DIR__ . '/panels/colors.php';
require_once __DIR__ . '/panels/footer.php';
require_once __DIR__ . '/panels/buttons.php';
require_once __DIR__ . '/panels/typography.php';
require_once __DIR__ . '/panels/blog.php';
require_once __DIR__ . '/panels/single-post.php';

/**
 * Register customizer settings
 */
function mokshya_customize_register($wp_customize) {

    $wp_customize->add_panel('mokshya_global_settings', array(
        'title'    => __('Global Settings', 'mokshya'),
        'priority' => 1,
    ));

    mokshya_register_header_settings($wp_customize);
    mokshya_register_page_header_settings($wp_customize);
    mokshya_register_color_settings($wp_customize);
    mokshya_register_footer_settings($wp_customize);
    mokshya_register_button_settings($wp_customize);
    mokshya_register_typography_settings($wp_customize);
    mokshya_register_blog_settings($wp_customize);
    mokshya_register_single_post_settings($wp_customize);
}
add_action('customize_register', 'mokshya_customize_register');
