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
}
