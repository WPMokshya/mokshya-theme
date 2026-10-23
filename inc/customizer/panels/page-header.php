<?php
/**
 * Customizer: Page Header & Breadcrumbs Settings
 *
 * @package Mokshya
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Register page header & breadcrumbs settings
 */
function mokshya_register_page_header_settings($wp_customize) {

    $wp_customize->add_section('mokshya_page_header_settings', array(
        'title'    => __('Page Header & Breadcrumbs', 'mokshya'),
        'panel'    => 'mokshya_global_settings',
        'priority' => 21,
    ));

    // Page Header
    $wp_customize->add_setting('mokshya_page_header_enable', array(
        'default'           => true,
        'sanitize_callback' => 'mokshya_sanitize_checkbox',
    ));

    $wp_customize->add_control('mokshya_page_header_enable', array(
        'label'   => __('Show Page Header (Page Title)', 'mokshya'),
        'section' => 'mokshya_page_header_settings',
        'type'    => 'checkbox',
    ));

    // Breadcrumbs
    $wp_customize->add_setting('mokshya_enable_breadcrumbs', array(
        'default'           => true,
        'sanitize_callback' => 'mokshya_sanitize_checkbox',
    ));

    $wp_customize->add_control('mokshya_enable_breadcrumbs', array(
        'label'   => __('Show Breadcrumbs', 'mokshya'),
        'section' => 'mokshya_page_header_settings',
        'type'    => 'checkbox',
    ));

    $wp_customize->add_setting('mokshya_page_sidebar_layout', array(
        'default'           => 'right-sidebar',
        'sanitize_callback' => 'mokshya_sanitize_select',
    ));

    $wp_customize->add_control('mokshya_page_sidebar_layout', array(
        'label'   => __('Sidebar Layout', 'mokshya'),
        'section' => 'mokshya_page_header_settings',
        'type'    => 'select',
        'choices' => array(
            'right-sidebar' => __('Right Sidebar', 'mokshya'),
            'left-sidebar'  => __('Left Sidebar', 'mokshya'),
            'no-sidebar'    => __('No Sidebar', 'mokshya'),
        ),
    ));
}
