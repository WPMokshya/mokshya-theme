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
require_once __DIR__ . '/panels/colors.php';
require_once __DIR__ . '/panels/background.php';
require_once __DIR__ . '/panels/typography.php';
require_once __DIR__ . '/panels/footer.php';
require_once __DIR__ . '/panels/social.php';

/**
 * Register customizer settings
 */
function mokshya_customize_register($wp_customize) {

    mokshya_register_header_settings($wp_customize);
    mokshya_register_color_settings($wp_customize);
    mokshya_register_background_settings($wp_customize);
    mokshya_register_typography_settings($wp_customize);
    mokshya_register_footer_settings($wp_customize);
    mokshya_register_social_settings($wp_customize);

    // Selective Refresh
    if (isset($wp_customize->selective_refresh)) {
        $wp_customize->selective_refresh->add_partial('mokshya_container_width', array(
            'selector'        => '.mokshya-container',
            'render_callback' => '__return_false',
        ));
    }
}
add_action('customize_register', 'mokshya_customize_register');
