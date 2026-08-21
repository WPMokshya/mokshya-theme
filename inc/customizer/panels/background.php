<?php
/**
 * Customizer: Background Settings
 *
 * Relocates the core "background_color" and "background_image" controls
 * (registered by add_theme_support('custom-background') in functions.php)
 * into a single section instead of the default Colors / Background Image sections.
 *
 * WP_Customize_Background_Image_Control's constructor only accepts $manager and
 * always hardcodes its own section to 'background_image', so it can't be moved by
 * passing 'section' through add_control() like WP_Customize_Color_Control can — the
 * control instance's $section property has to be overridden directly instead.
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
    $wp_customize->remove_control('background_preset');
    $wp_customize->remove_control('background_position');
    $wp_customize->remove_control('background_size');
    $wp_customize->remove_control('background_repeat');
    $wp_customize->remove_control('background_attachment');
    $wp_customize->remove_section('background_image');

    $wp_customize->add_section('mokshya_background_settings', array(
        'title'    => __('Background', 'mokshya'),
        'priority' => 30,
    ));

    $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'background_color', array(
        'label'   => __('Background Color', 'mokshya'),
        'section' => 'mokshya_background_settings',
    )));

    $background_image_control = new WP_Customize_Background_Image_Control($wp_customize);
    $background_image_control->section = 'mokshya_background_settings';
    $wp_customize->add_control($background_image_control);
}
