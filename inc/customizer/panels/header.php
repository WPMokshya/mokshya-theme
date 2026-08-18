<?php
/**
 * Customizer: Header Settings
 *
 * @package Mokshya
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Register header settings
 */
function mokshya_register_header_settings($wp_customize) {

    $wp_customize->add_section('mokshya_header_settings', array(
        'title'    => __('Header Settings', 'mokshya'),
        'priority' => 20,
    ));

    // Header Layout
    $wp_customize->add_setting('mokshya_header_layout', array(
        'default'           => 'layout-1',
        'sanitize_callback' => 'mokshya_sanitize_select',
    ));

    $wp_customize->add_control('mokshya_header_layout', array(
        'label'   => __('Header Layout', 'mokshya'),
        'section' => 'mokshya_header_settings',
        'type'    => 'select',
        'choices' => array(
            'layout-1' => __('Layout 1 - Logo Left, Menu Right', 'mokshya'),
            'layout-2' => __('Layout 2 - Logo Center, Menu Below', 'mokshya'),
            'layout-3' => __('Layout 3 - Logo Right, Menu Left', 'mokshya'),
        ),
    ));

    // Sticky Header
    $wp_customize->add_setting('mokshya_sticky_header', array(
        'default'           => true,
        'sanitize_callback' => 'mokshya_sanitize_checkbox',
    ));

    $wp_customize->add_control('mokshya_sticky_header', array(
        'label'   => __('Enable Sticky Header', 'mokshya'),
        'section' => 'mokshya_header_settings',
        'type'    => 'checkbox',
    ));

    // Transparent Header
    $wp_customize->add_setting('mokshya_transparent_header', array(
        'default'           => false,
        'sanitize_callback' => 'mokshya_sanitize_checkbox',
    ));

    $wp_customize->add_control('mokshya_transparent_header', array(
        'label'       => __('Transparent Header (on homepage)', 'mokshya'),
        'section'     => 'mokshya_header_settings',
        'type'        => 'checkbox',
        'description' => __('Make header transparent on homepage', 'mokshya'),
    ));

    // Header Search
    $wp_customize->add_setting('mokshya_header_search', array(
        'default'           => true,
        'sanitize_callback' => 'mokshya_sanitize_checkbox',
    ));

    $wp_customize->add_control('mokshya_header_search', array(
        'label'   => __('Show Search in Header', 'mokshya'),
        'section' => 'mokshya_header_settings',
        'type'    => 'checkbox',
    ));

    // Header Background Color
    $wp_customize->add_setting('mokshya_header_background_color', array(
        'default'           => '#ffffff',
        'sanitize_callback' => 'sanitize_hex_color',
        'transport'         => 'postMessage',
    ));

    $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'mokshya_header_background_color', array(
        'label'   => __('Header Background Color', 'mokshya'),
        'section' => 'mokshya_header_settings',
    )));
}
