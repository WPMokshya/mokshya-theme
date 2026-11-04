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
 * Get the sidebar layout for the current request context.
 */
function mokshya_get_sidebar_layout() {
    if (is_page_template('page-templates/full-width.php')) {
        return 'full-width';
    }

    if (is_page_template('page-templates/blank.php')) {
        return 'no-sidebar';
    }

    if (is_singular('post')) {
        $setting = 'mokshya_single_sidebar_layout';
    } elseif (is_page()) {
        $setting = 'mokshya_page_sidebar_layout';
    } else {
        $setting = 'mokshya_blog_sidebar_layout';
    }

    $layout = get_theme_mod($setting, get_theme_mod('mokshya_layout', 'right-sidebar'));
    $allowed_layouts = array('right-sidebar', 'left-sidebar', 'no-sidebar', 'full-width');

    return in_array($layout, $allowed_layouts, true) ? $layout : 'right-sidebar';
}

/**
 * Check if sidebar should be displayed.
 */
function mokshya_display_sidebar() {
    $layout = mokshya_get_sidebar_layout();

    return !in_array($layout, array('no-sidebar', 'full-width'), true) && is_active_sidebar('sidebar-1');
}

/**
 * Body classes
 */
function mokshya_body_classes($classes) {
    $layout = mokshya_get_sidebar_layout();
    $classes[] = 'mokshya-layout-' . sanitize_html_class($layout, 'right-sidebar');
    
    if (!mokshya_display_sidebar()) {
        $classes[] = 'mokshya-no-sidebar';
    }
    
    // Add header layout class
    $header_layout = get_theme_mod('mokshya_header_layout', 'layout-1');
    $classes[] = 'mokshya-header-' . sanitize_html_class($header_layout, 'layout-1');

    return $classes;
}
add_filter('body_class', 'mokshya_body_classes');

/**
 * Custom excerpt length
 */
function mokshya_excerpt_length($length) {
    if (is_admin()) {
        return $length;
    }

    return absint(get_theme_mod('mokshya_excerpt_length', 30));
}
add_filter('excerpt_length', 'mokshya_excerpt_length');

/**
 * Custom excerpt more
 */
function mokshya_excerpt_more($more) {
    if (is_admin()) {
        return $more;
    }

    return '&hellip;';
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

