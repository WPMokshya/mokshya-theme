<?php
/**
 * Customizer: Single post settings
 *
 * @package Mokshya
 */

if (!defined('ABSPATH')) {
    exit;
}

function mokshya_register_single_post_settings($wp_customize)
{
    $wp_customize->add_section('mokshya_single_post_settings', array(
        'title'    => __('Single Post', 'mokshya'),
        'panel'    => 'mokshya_global_settings',
        'priority' => 35,
    ));

    $settings = array(
        'mokshya_single_show_author' => __('Show author box', 'mokshya'),
        'mokshya_single_show_navigation' => __('Show post navigation', 'mokshya'),
        'mokshya_single_show_related' => __('Show related posts', 'mokshya'),
    );

    foreach ($settings as $setting_id => $label) {
        $wp_customize->add_setting($setting_id, array(
            'default'           => true,
            'sanitize_callback' => 'mokshya_sanitize_checkbox',
        ));

        $wp_customize->add_control($setting_id, array(
            'label'   => $label,
            'section' => 'mokshya_single_post_settings',
            'type'    => 'checkbox',
        ));
    }
}