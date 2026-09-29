<?php
/**
 * Customizer: Sidebar Settings
 *
 * @package Mokshya
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Register sidebar settings
 */
function mokshya_register_sidebar_settings($wp_customize) {

    $wp_customize->add_section('mokshya_sidebar_settings', array(
        'title'    => __('Sidebar', 'mokshya'),
        'panel'    => 'mokshya_global_settings',
        'priority' => 22,
    ));

    // Default Sidebar Layout
    $wp_customize->add_setting('mokshya_layout', array(
        'default'           => 'right-sidebar',
        'sanitize_callback' => 'mokshya_sanitize_select',
    ));

    $wp_customize->add_control('mokshya_layout', array(
        'label'       => __('Default Sidebar Layout', 'mokshya'),
        'description' => __('Used site-wide unless overridden below for a specific page type.', 'mokshya'),
        'section'     => 'mokshya_sidebar_settings',
        'type'        => 'select',
        'choices'     => array(
            'right-sidebar' => __('Right Sidebar', 'mokshya'),
            'no-sidebar'    => __('No Sidebar', 'mokshya'),
        ),
    ));

    $mokshya_sidebar_overrides = array(
        'mokshya_sidebar_front_page' => __('Front Page', 'mokshya'),
        'mokshya_sidebar_blog'       => __('Blog Page', 'mokshya'),
        'mokshya_sidebar_archive'    => __('Archive Page', 'mokshya'),
        'mokshya_sidebar_single'     => __('Single Page', 'mokshya'),
    );

    foreach ($mokshya_sidebar_overrides as $mokshya_setting_id => $mokshya_label) {
        $wp_customize->add_setting($mokshya_setting_id, array(
            'default'           => 'default',
            'sanitize_callback' => 'mokshya_sanitize_select',
        ));

        $wp_customize->add_control($mokshya_setting_id, array(
            'label'   => $mokshya_label,
            'section' => 'mokshya_sidebar_settings',
            'type'    => 'select',
            'choices' => array(
                'default'       => __('Same as Default', 'mokshya'),
                'right-sidebar' => __('Right Sidebar', 'mokshya'),
                'no-sidebar'    => __('No Sidebar', 'mokshya'),
            ),
        ));
    }
}
