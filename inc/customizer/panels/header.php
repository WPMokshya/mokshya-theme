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
        'title'    => __('Header', 'mokshya'),
        'panel'    => 'mokshya_global_settings',
        'priority' => 10,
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

    $wp_customize->add_setting('mokshya_header_bg_color', array(
        'default'           => '#ffffff',
        'sanitize_callback' => 'sanitize_hex_color',
        'transport'         => 'postMessage',
    ));

    $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'mokshya_header_bg_color', array(
        'label'   => __('Background Color', 'mokshya'),
        'section' => 'mokshya_header_settings',
    )));

    $wp_customize->add_setting('mokshya_header_sticky', array(
        'default'           => true,
        'sanitize_callback' => 'mokshya_sanitize_checkbox',
    ));

    $wp_customize->add_control('mokshya_header_sticky', array(
        'label'   => __('Enable Sticky Header', 'mokshya'),
        'section' => 'mokshya_header_settings',
        'type'    => 'checkbox',
    ));
}
