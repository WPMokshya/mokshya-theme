<?php
/**
 * Customizer: Blog Settings
 *
 * @package Mokshya
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Register blog settings
 */
function mokshya_register_blog_settings($wp_customize) {

    $wp_customize->add_section('mokshya_blog_settings', array(
        'title'    => __('Blog', 'mokshya'),
        'panel'    => 'mokshya_global_settings',
        'priority' => 30,
    ));

    $wp_customize->add_setting('mokshya_layout', array(
        'default'           => 'right-sidebar',
        'sanitize_callback' => 'mokshya_sanitize_select',
    ));

    // Blog Layout
    $wp_customize->add_setting('mokshya_blog_layout', array(
        'default'           => 'grid',
        'sanitize_callback' => 'mokshya_sanitize_select',
    ));

    $wp_customize->add_control('mokshya_blog_layout', array(
        'label'   => __('Blog Layout', 'mokshya'),
        'section' => 'mokshya_blog_settings',
        'type'    => 'select',
        'choices' => array(
            'grid'    => __('Grid - Cards in Columns', 'mokshya'),
            'list'    => __('List - Thumbnail Beside Content', 'mokshya'),
            'classic' => __('Classic - Stacked Single Column', 'mokshya'),
        ),
    ));

    $wp_customize->add_setting('mokshya_blog_sidebar_layout', array(
        'default'           => 'right-sidebar',
        'sanitize_callback' => 'mokshya_sanitize_select',
    ));

    $wp_customize->add_control('mokshya_blog_sidebar_layout', array(
        'label'   => __('Sidebar Layout', 'mokshya'),
        'section' => 'mokshya_blog_settings',
        'type'    => 'select',
        'choices' => array(
            'right-sidebar' => __('Right Sidebar', 'mokshya'),
            'left-sidebar'  => __('Left Sidebar', 'mokshya'),
            'no-sidebar'    => __('No Sidebar', 'mokshya'),
            'full-width'    => __('Full Width', 'mokshya'),
        ),
    ));

    $wp_customize->add_setting('mokshya_excerpt_length', array(
        'default'           => 30,
        'sanitize_callback' => 'mokshya_sanitize_integer',
    ));

    $wp_customize->add_control('mokshya_excerpt_length', array(
        'label'       => __('Excerpt Length (words)', 'mokshya'),
        'section'     => 'mokshya_blog_settings',
        'type'        => 'number',
        'input_attrs' => array(
            'min'  => 5,
            'max'  => 100,
            'step' => 1,
        ),
    ));
}
