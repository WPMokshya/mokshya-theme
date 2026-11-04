<?php
/**
 * Customizer: Footer Settings
 *
 * @package Mokshya
 */

if (!defined('ABSPATH')) {
    exit;
}

function mokshya_register_footer_settings($wp_customize)
{
    $wp_customize->add_section('mokshya_footer_settings', array(
        'title'    => __('Footer', 'mokshya'),
        'panel'    => 'mokshya_global_settings',
        'priority' => 50,
    ));

    $wp_customize->add_setting('mokshya_footer_bg_color', array(
        'default'           => '#fafafa',
        'sanitize_callback' => 'sanitize_hex_color',
        'transport'         => 'postMessage',
    ));

    $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'mokshya_footer_bg_color', array(
        'label'   => __('Background Color', 'mokshya'),
        'section' => 'mokshya_footer_settings',
    )));
}
