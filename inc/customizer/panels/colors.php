<?php

/**
 * Customizer: Color Settings (registered under the default "Colors" panel)
 *
 * @package Mokshya
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Register color settings
 */
function mokshya_register_color_settings($wp_customize)
{

    // Primary Color
    $wp_customize->add_setting('mokshya_primary_color', array(
        'default'           => '#0073aa',
        'sanitize_callback' => 'sanitize_hex_color',
        'transport'         => 'postMessage',
    ));

    $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'mokshya_primary_color', array(
        'label'   => __('Primary Color', 'mokshya'),
        'section' => 'colors',
    )));

    // Secondary Color
    $wp_customize->add_setting('mokshya_secondary_color', array(
        'default'           => '#23282d',
        'sanitize_callback' => 'sanitize_hex_color',
        'transport'         => 'postMessage',
    ));

    $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'mokshya_secondary_color', array(
        'label'   => __('Secondary Color', 'mokshya'),
        'section' => 'colors',
    )));

    // Header Background Color
    $wp_customize->add_setting('mokshya_header_bg_color', array(
        'default'           => '#F5F0E8',
        'sanitize_callback' => 'sanitize_hex_color',
        'transport'         => 'postMessage',
    ));

    $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'mokshya_header_bg_color', array(
        'label'   => __('Header Background Color', 'mokshya'),
        'section' => 'colors',
    )));

    // Footer Background Color
    $wp_customize->add_setting('mokshya_footer_bg_color', array(
        'default'           => '#23282d',
        'sanitize_callback' => 'sanitize_hex_color',
        'transport'         => 'postMessage',
    ));

    $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'mokshya_footer_bg_color', array(
        'label'   => __('Footer Background Color', 'mokshya'),
        'section' => 'colors',
    )));
}
