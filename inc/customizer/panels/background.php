<?php
/**
 * Customizer: Background Settings
 *
 * Relocates the core "background_color" and "background_image" controls
 * (registered by add_theme_support('custom-background') in functions.php)
 * into their own panel instead of the default Colors / Background Image sections.
 *
 * @package Mokshya
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Register background settings
 */
function mokshya_register_background_settings($wp_customize) {

    if (!$wp_customize->get_setting('background_color') || !$wp_customize->get_setting('background_image')) {
        return;
    }

    // Detach the core controls from their default sections so they can be relocated.
    $wp_customize->remove_control('background_color');
    $wp_customize->remove_control('background_image');

    $wp_customize->add_panel('mokshya_background_panel', array(
        'title'    => __('Background', 'mokshya'),
        'priority' => 30,
    ));

    $wp_customize->add_section('mokshya_background_settings', array(
        'title'    => __('Background', 'mokshya'),
        'panel'    => 'mokshya_background_panel',
        'priority' => 10,
    ));

    $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'background_color', array(
        'label'   => __('Background Color', 'mokshya'),
        'section' => 'mokshya_background_settings',
    )));

    $wp_customize->add_control(new WP_Customize_Background_Image_Control($wp_customize, 'background_image', array(
        'label'   => __('Background Image', 'mokshya'),
        'section' => 'mokshya_background_settings',
    )));
}
