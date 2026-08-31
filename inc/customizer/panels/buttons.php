<?php
/**
 * Customizer: Button Settings
 *
 * @package Mokshya
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Register button settings
 */
function mokshya_register_button_settings($wp_customize) {

    $wp_customize->add_section('mokshya_button_settings', array(
        'title'    => __('Buttons', 'mokshya'),
        'panel'    => 'mokshya_global_settings',
        'priority' => 30,
    ));

    $wp_customize->add_setting('mokshya_button_bg_color', array(
        'default'           => '#0073aa',
        'sanitize_callback' => 'sanitize_hex_color',
        'transport'         => 'postMessage',
    ));

    $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'mokshya_button_bg_color', array(
        'label'   => __('Button Background Color', 'mokshya'),
        'section' => 'mokshya_button_settings',
    )));

    $wp_customize->add_setting('mokshya_button_text_color', array(
        'default'           => '#ffffff',
        'sanitize_callback' => 'sanitize_hex_color',
        'transport'         => 'postMessage',
    ));

    $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'mokshya_button_text_color', array(
        'label'   => __('Button Text Color', 'mokshya'),
        'section' => 'mokshya_button_settings',
    )));

    $wp_customize->add_setting('mokshya_button_hover_bg_color', array(
        'default'           => '#005177',
        'sanitize_callback' => 'sanitize_hex_color',
        'transport'         => 'postMessage',
    ));

    $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'mokshya_button_hover_bg_color', array(
        'label'   => __('Hover Background Color', 'mokshya'),
        'section' => 'mokshya_button_settings',
    )));

    $wp_customize->add_setting('mokshya_button_hover_text_color', array(
        'default'           => '#ffffff',
        'sanitize_callback' => 'sanitize_hex_color',
        'transport'         => 'postMessage',
    ));

    $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'mokshya_button_hover_text_color', array(
        'label'   => __('Hover Text Color', 'mokshya'),
        'section' => 'mokshya_button_settings',
    )));

    $wp_customize->add_setting('mokshya_button_border_color', array(
        'default'           => '#0073aa',
        'sanitize_callback' => 'sanitize_hex_color',
        'transport'         => 'postMessage',
    ));

    $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'mokshya_button_border_color', array(
        'label'   => __('Border Color', 'mokshya'),
        'section' => 'mokshya_button_settings',
    )));

    $wp_customize->add_setting('mokshya_button_border_width', array(
        'default'           => 0,
        'sanitize_callback' => 'mokshya_sanitize_integer',
        'transport'         => 'postMessage',
    ));

    $wp_customize->add_control('mokshya_button_border_width', array(
        'label'       => __('Border Width (px)', 'mokshya'),
        'section'     => 'mokshya_button_settings',
        'type'        => 'number',
        'input_attrs' => array(
            'min'  => 0,
            'max'  => 10,
            'step' => 1,
        ),
    ));

    $wp_customize->add_setting('mokshya_button_border_style', array(
        'default'           => 'solid',
        'sanitize_callback' => 'mokshya_sanitize_select',
        'transport'         => 'postMessage',
    ));

    $wp_customize->add_control('mokshya_button_border_style', array(
        'label'   => __('Border Style', 'mokshya'),
        'section' => 'mokshya_button_settings',
        'type'    => 'select',
        'choices' => array(
            'solid'  => __('Solid', 'mokshya'),
            'dashed' => __('Dashed', 'mokshya'),
            'dotted' => __('Dotted', 'mokshya'),
            'double' => __('Double', 'mokshya'),
        ),
    ));

    $wp_customize->add_setting('mokshya_button_border_radius', array(
        'default'           => 0,
        'sanitize_callback' => 'mokshya_sanitize_integer',
        'transport'         => 'postMessage',
    ));

    $wp_customize->add_control('mokshya_button_border_radius', array(
        'label'       => __('Button Border Radius (px)', 'mokshya'),
        'section'     => 'mokshya_button_settings',
        'type'        => 'number',
        'input_attrs' => array(
            'min'  => 0,
            'max'  => 50,
            'step' => 1,
        ),
    ));

    $wp_customize->add_setting('mokshya_button_padding_vertical', array(
        'default'           => 12,
        'sanitize_callback' => 'mokshya_sanitize_integer',
        'transport'         => 'postMessage',
    ));

    $wp_customize->add_control('mokshya_button_padding_vertical', array(
        'label'       => __('Vertical Padding (px)', 'mokshya'),
        'section'     => 'mokshya_button_settings',
        'type'        => 'number',
        'input_attrs' => array(
            'min'  => 0,
            'max'  => 100,
            'step' => 1,
        ),
    ));

    $wp_customize->add_setting('mokshya_button_padding_horizontal', array(
        'default'           => 24,
        'sanitize_callback' => 'mokshya_sanitize_integer',
        'transport'         => 'postMessage',
    ));

    $wp_customize->add_control('mokshya_button_padding_horizontal', array(
        'label'       => __('Horizontal Padding (px)', 'mokshya'),
        'section'     => 'mokshya_button_settings',
        'type'        => 'number',
        'input_attrs' => array(
            'min'  => 0,
            'max'  => 100,
            'step' => 1,
        ),
    ));

    $wp_customize->add_setting('mokshya_button_font_size', array(
        'default'           => 16,
        'sanitize_callback' => 'mokshya_sanitize_integer',
        'transport'         => 'postMessage',
    ));

    $wp_customize->add_control('mokshya_button_font_size', array(
        'label'       => __('Font Size (px)', 'mokshya'),
        'section'     => 'mokshya_button_settings',
        'type'        => 'number',
        'input_attrs' => array(
            'min'  => 8,
            'max'  => 72,
            'step' => 1,
        ),
    ));

    $wp_customize->add_setting('mokshya_button_font_weight', array(
        'default'           => '600',
        'sanitize_callback' => 'mokshya_sanitize_select',
        'transport'         => 'postMessage',
    ));

    $wp_customize->add_control('mokshya_button_font_weight', array(
        'label'   => __('Font Weight', 'mokshya'),
        'section' => 'mokshya_button_settings',
        'type'    => 'select',
        'choices' => array(
            '400' => __('Regular', 'mokshya'),
            '500' => __('Medium', 'mokshya'),
            '600' => __('Semi Bold', 'mokshya'),
            '700' => __('Bold', 'mokshya'),
        ),
    ));

    $wp_customize->add_setting('mokshya_button_transition_duration', array(
        'default'           => 200,
        'sanitize_callback' => 'mokshya_sanitize_integer',
        'transport'         => 'postMessage',
    ));

    $wp_customize->add_control('mokshya_button_transition_duration', array(
        'label'       => __('Hover Transition (ms)', 'mokshya'),
        'section'     => 'mokshya_button_settings',
        'type'        => 'number',
        'input_attrs' => array(
            'min'  => 0,
            'max'  => 2000,
            'step' => 50,
        ),
    ));
}