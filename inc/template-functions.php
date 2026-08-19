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
 * Check if sidebar should be displayed
 */
function mokshya_display_sidebar() {
    $layout = get_theme_mod('mokshya_layout', 'right-sidebar');
    
    if (is_page_template('page-templates/full-width.php') || is_page_template('page-templates/blank.php')) {
        return false;
    }
    
    if ($layout === 'no-sidebar' || $layout === 'full-width') {
        return false;
    }
    
    return true;
}

/**
 * Body classes
 */
function mokshya_body_classes($classes) {
    $layout = get_theme_mod('mokshya_layout', 'right-sidebar');
    $classes[] = 'mokshya-layout-' . $layout;
    
    if (!mokshya_display_sidebar()) {
        $classes[] = 'mokshya-no-sidebar';
    }
    
    // Add header layout class
    $header_layout = get_theme_mod('mokshya_header_layout', 'layout-1');
    $classes[] = 'mokshya-header-' . $header_layout;

    // Add footer layout class
    $footer_layout = get_theme_mod('mokshya_footer_layout', 'layout-1');
    $classes[] = 'mokshya-footer-' . $footer_layout;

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
 * Get footer layout
 */
function mokshya_get_footer_layout() {
    return get_theme_mod('mokshya_footer_layout', 'layout-1');
}

/**
 * Display footer layout
 */
function mokshya_display_footer() {
    get_template_part('template-parts/footer/footer');
}

