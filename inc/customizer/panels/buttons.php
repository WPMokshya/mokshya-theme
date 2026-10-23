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

    $wp_customize->add_setting('mokshya_button_radius', array(
        'default'           => 0,
        'sanitize_callback' => 'mokshya_sanitize_integer',
        'transport'         => 'postMessage',
    ));

    $wp_customize->add_control('mokshya_button_radius', array(
        'label'       => __('Button Border Radius (px)', 'mokshya'),
        'section'     => 'mokshya_button_settings',
        'type'        => 'number',
        'input_attrs' => array(
            'min'  => 0,
            'max'  => 50,
            'step' => 1,
        ),
    ));

    $wp_customize->add_setting('mokshya_button_style', array(
        'default'           => 'filled',
        'sanitize_callback' => 'mokshya_sanitize_select',
        'transport'         => 'postMessage',
    ));

    $wp_customize->add_control('mokshya_button_style', array(
        'label'   => __('Button Style', 'mokshya'),
        'section' => 'mokshya_button_settings',
        'type'    => 'select',
        'choices' => array(
            'filled'  => __('Filled', 'mokshya'),
            'outline' => __('Outline', 'mokshya'),
        ),
    ));
}