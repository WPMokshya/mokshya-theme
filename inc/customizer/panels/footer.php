<?php
/**
 * Customizer: Footer Settings
 *
 * @package Mokshya
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Register footer settings
 */
function mokshya_register_footer_settings($wp_customize) {

    $wp_customize->add_panel('mokshya_footer_panel', array(
        'title'    => __('Footer Settings', 'mokshya'),
        'priority' => 50,
    ));

    $wp_customize->add_section('mokshya_footer_settings', array(
        'title'    => __('General', 'mokshya'),
        'panel'    => 'mokshya_footer_panel',
        'priority' => 10,
    ));

    // Footer Layout
    $wp_customize->add_setting('mokshya_footer_layout', array(
        'default'           => 'layout-1',
        'sanitize_callback' => 'mokshya_sanitize_select',
    ));

    $wp_customize->add_control('mokshya_footer_layout', array(
        'label'   => __('Footer Layout', 'mokshya'),
        'section' => 'mokshya_footer_settings',
        'type'    => 'select',
        'choices' => array(
            'layout-1' => __('Layout 1 - 4 Columns', 'mokshya'),
            'layout-2' => __('Layout 2 - 3 Columns', 'mokshya'),
            'layout-3' => __('Layout 3 - 2 Columns', 'mokshya'),
        ),
    ));

    // Copyright Text
    $wp_customize->add_setting('mokshya_copyright_text', array(
        'default'           => sprintf(__('© %d %s. All rights reserved.', 'mokshya'), date('Y'), get_bloginfo('name')),
        'sanitize_callback' => 'mokshya_sanitize_html',
    ));

    $wp_customize->add_control('mokshya_copyright_text', array(
        'label'   => __('Copyright Text', 'mokshya'),
        'section' => 'mokshya_footer_settings',
        'type'    => 'textarea',
    ));
}
