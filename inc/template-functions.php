<?php
/**
 * Template functions
 *
 * @package Mokshya
 */

if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly
}

/**
 * Get the sidebar layout for the current page, falling back to the
 * global default when no page-type override is set
 */
function mokshya_get_sidebar_layout() {
    $default_layout = get_theme_mod('mokshya_layout', 'right-sidebar');

    if (is_front_page() && !is_home()) {
        $context_setting = 'mokshya_sidebar_front_page';
    } elseif (is_home()) {
        $context_setting = 'mokshya_sidebar_blog';
    } elseif (is_archive() || is_search()) {
        $context_setting = 'mokshya_sidebar_archive';
    } elseif (is_singular()) {
        $context_setting = 'mokshya_sidebar_single';
    } else {
        $context_setting = '';
    }

    $context_layout = $context_setting ? get_theme_mod($context_setting, 'default') : 'default';

    return ($context_layout === 'default') ? $default_layout : $context_layout;
}

/**
 * Check if sidebar should be displayed
 */
function mokshya_display_sidebar() {
    if (is_page_template('page-templates/full-width.php') || is_page_template('page-templates/blank.php')) {
        return false;
    }

    return mokshya_get_sidebar_layout() !== 'no-sidebar';
}

/**
 * Body classes
 */
function mokshya_body_classes($classes) {
    $layout = mokshya_get_sidebar_layout();
    $classes[] = 'mokshya-layout-' . $layout;
    
    if (!mokshya_display_sidebar()) {
        $classes[] = 'mokshya-no-sidebar';
    }
    
    // Add header layout class
    $header_layout = get_theme_mod('mokshya_header_layout', 'layout-1');
    $classes[] = 'mokshya-header-' . $header_layout;

    return $classes;
}
add_filter('body_class', 'mokshya_body_classes');

/**
 * Custom excerpt length
 */
function mokshya_excerpt_length($length) {
    return get_theme_mod('mokshya_excerpt_length', 30);
}
add_filter('excerpt_length', 'mokshya_excerpt_length');

/**
 * Custom excerpt more
 */
function mokshya_excerpt_more($more) {
    return '...';
}
add_filter('excerpt_more', 'mokshya_excerpt_more');

/**
 * Get header layout
 */
function mokshya_get_header_layout() {
    return get_theme_mod('mokshya_header_layout', 'layout-1');
}

/**
 * Display header layout
 */
function mokshya_display_header() {
    $layout = mokshya_get_header_layout();
    get_template_part('template-parts/header/header', $layout);
}

/**
 * Display footer layout
 */
function mokshya_display_footer() {
    get_template_part('template-parts/footer/footer');
}

