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

    // Header Background Type
    $wp_customize->add_setting('mokshya_header_bg_type', array(
        'default'           => 'color',
        'sanitize_callback' => 'mokshya_sanitize_select',
        'transport'         => 'postMessage',
    ));

    $wp_customize->add_control('mokshya_header_bg_type', array(
        'label'   => __('Background Type', 'mokshya'),
        'section' => 'mokshya_header_settings',
        'type'    => 'select',
        'choices' => array(
            'color'    => __('Solid Color', 'mokshya'),
            'gradient' => __('Gradient', 'mokshya'),
        ),
    ));

    // Header Background Solid Color
    $wp_customize->add_setting('mokshya_header_bg_color', array(
        'default'           => '#ffffff',
        'sanitize_callback' => 'sanitize_hex_color',
        'transport'         => 'postMessage',
    ));

    $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'mokshya_header_bg_color', array(
        'label'           => __('Background Color', 'mokshya'),
        'section'         => 'mokshya_header_settings',
        'active_callback' => 'mokshya_is_header_bg_solid',
    )));

    // Header Background Gradient Start Color
    $wp_customize->add_setting('mokshya_header_bg_gradient_start', array(
        'default'           => '#667eea',
        'sanitize_callback' => 'sanitize_hex_color',
        'transport'         => 'postMessage',
    ));

    $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'mokshya_header_bg_gradient_start', array(
        'label'           => __('Gradient Start Color', 'mokshya'),
        'section'         => 'mokshya_header_settings',
        'active_callback' => 'mokshya_is_header_bg_gradient',
    )));

    // Header Background Gradient End Color
    $wp_customize->add_setting('mokshya_header_bg_gradient_end', array(
        'default'           => '#764ba2',
        'sanitize_callback' => 'sanitize_hex_color',
        'transport'         => 'postMessage',
    ));

    $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'mokshya_header_bg_gradient_end', array(
        'label'           => __('Gradient End Color', 'mokshya'),
        'section'         => 'mokshya_header_settings',
        'active_callback' => 'mokshya_is_header_bg_gradient',
    )));

    // Header Background Gradient Direction
    $wp_customize->add_setting('mokshya_header_bg_gradient_direction', array(
        'default'           => 'to right',
        'sanitize_callback' => 'mokshya_sanitize_select',
        'transport'         => 'postMessage',
    ));

    $wp_customize->add_control('mokshya_header_bg_gradient_direction', array(
        'label'           => __('Gradient Direction', 'mokshya'),
        'section'         => 'mokshya_header_settings',
        'type'            => 'select',
        'choices'         => array(
            'to right'        => __('Left to Right (90°)', 'mokshya'),
            'to left'         => __('Right to Left (270°)', 'mokshya'),
            'to bottom'       => __('Top to Bottom (180°)', 'mokshya'),
            'to top'          => __('Bottom to Top (0°)', 'mokshya'),
            'to bottom right' => __('Diagonal - Top Left to Bottom Right (135°)', 'mokshya'),
            'to top right'    => __('Diagonal - Bottom Left to Top Right (45°)', 'mokshya'),
            'radial'          => __('Radial (Center Circle)', 'mokshya'),
        ),
        'active_callback' => 'mokshya_is_header_bg_gradient',
    ));
}

/**
 * Active callback for solid background color
 */
function mokshya_is_header_bg_solid($control) {
    return $control->manager->get_setting('mokshya_header_bg_type')->value() !== 'gradient';
}

/**
 * Active callback for gradient background
 */
function mokshya_is_header_bg_gradient($control) {
    return $control->manager->get_setting('mokshya_header_bg_type')->value() === 'gradient';
}
