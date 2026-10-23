<?php

/**
 * Mokshya Theme Functions
 *
 * @package Mokshya
 * @author Sakar
 * @link https://sakarshrestha.com.np/
 */

if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly
}

// Define theme constants
define('MOKSHYA_VERSION', '1.0.0');
define('MOKSHYA_THEME_DIR', get_template_directory());
define('MOKSHYA_THEME_URI', get_template_directory_uri());

/**
 * Return an inline icon SVG.
 */
function mokshya_get_icon($icon)
{
    $paths = array(
        'cart' => '<path d="M3 3h2l.4 2M7 16h10l4-9H6.4M7 16 5.4 5M7 16l-1 2h12M9 21a1 1 0 1 1-2 0 1 1 0 0 1 2 0Zm9 0a1 1 0 1 1-2 0 1 1 0 0 1 2 0Z"/>',
        'arrow-up' => '<path d="m5 11 7-7 7 7M12 4v16"/>',
        'facebook' => '<path d="M14 8h3V4h-3c-3.3 0-5 1.7-5 5v3H6v4h3v8h4v-8h3l1-4h-4V9c0-.7.3-1 1-1Z"/>',
        'github' => '<path d="M9 19c-4 1.3-4-2-5.5-2m11 4v-3.9c0-1.1.1-1.5-.5-2.1 2.8-.3 5.7-1.4 5.7-6.2 0-1.4-.5-2.5-1.3-3.4.1-.3.6-1.6-.1-3.3 0 0-1.1-.3-3.5 1.3a12.4 12.4 0 0 0-6.4 0C6 1.8 4.9 2.1 4.9 2.1c-.7 1.7-.2 3-.1 3.3-.8.9-1.3 2-1.3 3.4 0 4.8 2.9 5.9 5.7 6.2-.4.4-.6 1-.6 2.1V21"/>',
        'instagram' => '<rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r=".5" fill="currentColor"/>',
        'linkedin' => '<path d="M6 9v12M6 5.5v.1M10 21V9m0 5a4 4 0 0 1 8 0v7m0-7V9"/>',
        'link' => '<path d="M10 13a5 5 0 0 0 7.1.1l2-2a5 5 0 0 0-7.1-7.1l-1.1 1.1M14 11a5 5 0 0 0-7.1-.1l-2 2A5 5 0 0 0 12 20l1.1-1.1"/>',
        'tiktok' => '<path d="M15 4c.4 2.3 1.7 3.6 4 4v3.3c-1.5 0-2.8-.4-4-1.1V16a5 5 0 1 1-5-5v3.3a1.8 1.8 0 1 0 1.7 1.8V4H15Z"/>',
        'twitter' => '<path d="m4 4 6.2 7.4L4.4 20H7l4.4-5.5L16 20h4l-6.5-7.8L19.3 4h-2.6l-4 5-4.7-5H4Z"/>',
        'youtube' => '<path d="m10 15 5-3-5-3v6Z"/><path d="M21 12c0 4-1 5-1 5s-1 1-8 1-8-1-8-1-1-1-1-5 1-5 1-5 1-1 8-1 8 1 8 1 1 1 1 5Z"/>',
    );

    if (!isset($paths[$icon])) {
        return '';
    }

    return '<svg class="mokshya-icon mokshya-icon-' . esc_attr($icon) . '" viewBox="0 0 24 24" aria-hidden="true" focusable="false" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">' . $paths[$icon] . '</svg>';
}
/**
 * Theme Setup
 */
function mokshya_theme_setup()
{
    // Make theme available for translation
    load_theme_textdomain('mokshya', MOKSHYA_THEME_DIR . '/languages');

    // Enable dynamic title tags support
    add_theme_support('title-tag');

    // Enable feed links and block editor styles.
    add_theme_support('automatic-feed-links');
    add_theme_support('wp-block-styles');

    // Enable post thumbnails support
    add_theme_support('post-thumbnails');

    // Add custom image sizes
    add_image_size('mokshya-featured', 1200, 600, true);
    add_image_size('mokshya-thumbnail', 400, 300, true);

    // Enable HTML5 support
    add_theme_support('html5', array(
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
        'style',
        'script',
    ));

    // Add theme support for custom logo
    add_theme_support('custom-logo', array(
        'height'      => 100,
        'width'       => 400,
        'flex-height' => true,
        'flex-width'  => true,
    ));

    // Enable selective refresh for widgets
    add_theme_support('customize-selective-refresh-widgets');

    // Add support for responsive embeds
    add_theme_support('responsive-embeds');

    // Add support for editor styles
    add_theme_support('editor-styles');
    add_editor_style('assets/css/editor-style.css');

    // Add support for wide alignment
    add_theme_support('align-wide');

    // Register navigation menus
    register_nav_menus(array(
        'primary' => __('Primary Menu', 'mokshya'),
        'footer'  => __('Footer Menu', 'mokshya'),
        'social'  => __('Social Links Menu', 'mokshya'),
    ));

    // Set content width
    $GLOBALS['content_width'] = apply_filters('mokshya_content_width', 760);
}
add_action('after_setup_theme', 'mokshya_theme_setup');

/**
 * Keep theme.json design tokens aligned with Customizer values.
 */
function mokshya_theme_json_data($theme_json)
{
    $primary_color = sanitize_hex_color(get_theme_mod('mokshya_primary_color', '#0073aa')) ?: '#0073aa';
    $secondary_color = sanitize_hex_color(get_theme_mod('mokshya_secondary_color', '#23282d')) ?: '#23282d';
    $body_font = sanitize_text_field(get_theme_mod('mokshya_body_font_family', 'Roboto')) ?: 'Roboto';
    $heading_font = sanitize_text_field(get_theme_mod('mokshya_heading_font_family', 'Montserrat')) ?: 'Montserrat';

    $theme_json->update_with(array(
        'settings' => array(
            'color' => array(
                'palette' => array(
                    array('slug' => 'primary', 'color' => $primary_color, 'name' => __('Primary', 'mokshya')),
                    array('slug' => 'secondary', 'color' => $secondary_color, 'name' => __('Secondary', 'mokshya')),
                ),
            ),
        ),
        'styles' => array(
            'typography' => array(
                'fontFamily' => $body_font . ', sans-serif',
            ),
            'elements' => array(
                'heading' => array(
                    'typography' => array(
                        'fontFamily' => $heading_font . ', sans-serif',
                    ),
                ),
            ),
        ),
    ));

    return $theme_json;
}
add_filter('wp_theme_json_data_theme', 'mokshya_theme_json_data');

/**
 * Register Widget Areas
 */
function mokshya_widgets_init()
{
    // Main Sidebar
    register_sidebar(array(
        'name'          => __('Main Sidebar', 'mokshya'),
        'id'            => 'sidebar-1',
        'description'   => __('Add widgets here to appear in your sidebar.', 'mokshya'),
        'before_widget' => '<section id="%1$s" class="widget %2$s">',
        'after_widget'  => '</section>',
        'before_title'  => '<h2 class="widget-title">',
        'after_title'   => '</h2>',
    ));

    for ($index = 1; $index <= 3; $index++) {
        register_sidebar(array(
            'name'          => sprintf(__('Footer Column %d', 'mokshya'), $index),
            'id'            => 'footer-' . $index,
            'description'   => __('Add widgets here to appear in the footer.', 'mokshya'),
            'before_widget' => '<section id="%1$s" class="widget %2$s">',
            'after_widget'  => '</section>',
            'before_title'  => '<h2 class="widget-title">',
            'after_title'   => '</h2>',
        ));
    }
}
add_action('widgets_init', 'mokshya_widgets_init');

class Mokshya_Social_Walker extends Walker_Nav_Menu
{
    public function start_lvl(&$output, $depth = 0, $args = null)
    {
        $output .= '<ul class="sub-menu">';
    }

    public function end_lvl(&$output, $depth = 0, $args = null)
    {
        $output .= '</ul>';
    }

    public function start_el(&$output, $item, $depth = 0, $args = null, $id = 0)
    {
        $classes = empty($item->classes) ? array() : (array) $item->classes;
        $output .= '<li class="' . esc_attr(implode(' ', array_filter($classes))) . '">';

        $host = wp_parse_url($item->url, PHP_URL_HOST);
        $host = preg_replace('/^www\./', '', (string) $host);
        $icon = 'link';

        foreach (array('facebook', 'github', 'instagram', 'linkedin', 'tiktok', 'twitter', 'youtube') as $network) {
            if (false !== strpos($host, $network)) {
                $icon = $network;
                break;
            }
        }

        $label = $item->title ? $item->title : $host;
        $output .= '<a href="' . esc_url($item->url) . '" aria-label="' . esc_attr($label) . '">';
        $output .= mokshya_get_icon($icon);
        $output .= '<span class="screen-reader-text">' . esc_html($label) . '</span></a>';
    }

    public function end_el(&$output, $item, $depth = 0, $args = null)
    {
        $output .= '</li>';
    }
}

/**
 * Enqueue Scripts and Styles
 */
function mokshya_enqueue_scripts()
{
    // Main Stylesheet
    wp_enqueue_style('mokshya-style', get_stylesheet_uri(), array(), filemtime(get_stylesheet_directory() . '/style.css'));

    // Main JavaScript
    wp_enqueue_script('mokshya-main', MOKSHYA_THEME_URI . '/assets/js/main.js', array(), MOKSHYA_VERSION, true);

    // Comment Reply Script
    if (is_singular() && comments_open() && get_option('thread_comments')) {
        wp_enqueue_script('comment-reply');
    }

    // Localize accessible labels used by the front-end script.
    wp_localize_script('mokshya-main', 'mokshyaLocalize', array(
        'backToTopLabel' => __('Back to top', 'mokshya'),
    ));
}
add_action('wp_enqueue_scripts', 'mokshya_enqueue_scripts');

/**
 * Enqueue Customizer Scripts
 */
function mokshya_customizer_scripts()
{
    wp_enqueue_script('mokshya-customizer', MOKSHYA_THEME_URI . '/assets/js/customizer.js', array('jquery', 'customize-preview'), MOKSHYA_VERSION, true);
}
add_action('customize_preview_init', 'mokshya_customizer_scripts');

/**
 * Enqueue Customizer Control Scripts
 */
function mokshya_customizer_control_scripts()
{
    wp_enqueue_script('mokshya-customizer-controls', MOKSHYA_THEME_URI . '/assets/js/customizer-controls.js', array('jquery', 'customize-controls'), MOKSHYA_VERSION, true);
}
add_action('customize_controls_enqueue_scripts', 'mokshya_customizer_control_scripts');

/**
 * Generate Dynamic CSS
 */
function mokshya_dynamic_css()
{
    $css = '';

    // Primary Color
    $primary_color = get_theme_mod('mokshya_primary_color', '#0073aa');
    $css .= 'a, .primary-color { color: ' . esc_attr($primary_color) . '; }';
    $css .= 'button, .button, .btn { background-color: ' . esc_attr($primary_color) . '; }';

    // Secondary Color
    $secondary_color = get_theme_mod('mokshya_secondary_color', '');
    $css .= '.secondary-color { color: ' . esc_attr($secondary_color) . '; }';

    // Header Background
    $header_bg_type = get_theme_mod('mokshya_header_bg_type', 'color');
    if ($header_bg_type === 'gradient') {
        $gradient_start = get_theme_mod('mokshya_header_bg_gradient_start', '#667eea');
        $gradient_end   = get_theme_mod('mokshya_header_bg_gradient_end', '#764ba2');
        $gradient_dir   = get_theme_mod('mokshya_header_bg_gradient_direction', 'to right');

        if ($gradient_dir === 'radial') {
            $css .= 'header.mokshya-header { background: radial-gradient(circle, ' . esc_attr($gradient_start) . ', ' . esc_attr($gradient_end) . '); }';
        } else {
            $css .= 'header.mokshya-header { background: linear-gradient(' . esc_attr($gradient_dir) . ', ' . esc_attr($gradient_start) . ', ' . esc_attr($gradient_end) . '); }';
        }
    } else {
        $header_bg = get_theme_mod('mokshya_header_bg_color', '#ffffff');
        if (!empty($header_bg)) {
            $css .= 'header.mokshya-header { background: ' . esc_attr($header_bg) . '; background-color: ' . esc_attr($header_bg) . '; }';
        }
    }

    // Footer Background
    $footer_bg = get_theme_mod('mokshya_footer_bg_color', '');
    if (!empty($footer_bg)) {
        $css .= 'footer.site-footer { background-color: ' . esc_attr($footer_bg) . '; }';
    }

    // Buttons
    $button_bg_color = get_theme_mod('mokshya_button_bg_color', '#0073aa');
    $button_text_color = get_theme_mod('mokshya_button_text_color', '#ffffff');
    $button_hover_bg_color = get_theme_mod('mokshya_button_hover_bg_color', '#005177');
    $button_hover_text_color = get_theme_mod('mokshya_button_hover_text_color', '#ffffff');
    $button_border_color = get_theme_mod('mokshya_button_border_color', '#0073aa');
    $button_border_width = get_theme_mod('mokshya_button_border_width', 0);
    $button_border_style = get_theme_mod('mokshya_button_border_style', 'solid');
    $button_border_radius = get_theme_mod('mokshya_button_border_radius', 0);
    $button_padding_vertical = get_theme_mod('mokshya_button_padding_vertical', 12);
    $button_padding_horizontal = get_theme_mod('mokshya_button_padding_horizontal', 24);
    $button_font_size = get_theme_mod('mokshya_button_font_size', 16);
    $button_font_weight = get_theme_mod('mokshya_button_font_weight', '600');
    $button_transition_duration = get_theme_mod('mokshya_button_transition_duration', 200);
    $button_selectors = 'button, .button, .btn, .wp-block-button__link, .wp-element-button';
    $button_hover_selectors = 'button:hover, .button:hover, .btn:hover, .wp-block-button__link:hover, .wp-element-button:hover';
    $css .= $button_selectors . ' { background-color: ' . esc_attr($button_bg_color) . '; border: ' . absint($button_border_width) . 'px ' . esc_attr($button_border_style) . ' ' . esc_attr($button_border_color) . '; border-radius: ' . absint($button_border_radius) . 'px; color: ' . esc_attr($button_text_color) . '; font-size: ' . absint($button_font_size) . 'px; font-weight: ' . esc_attr($button_font_weight) . '; padding: ' . absint($button_padding_vertical) . 'px ' . absint($button_padding_horizontal) . 'px; transition: background-color ' . absint($button_transition_duration) . 'ms ease, border-color ' . absint($button_transition_duration) . 'ms ease, color ' . absint($button_transition_duration) . 'ms ease; }';
    $css .= $button_hover_selectors . ' { background-color: ' . esc_attr($button_hover_bg_color) . '; color: ' . esc_attr($button_hover_text_color) . '; }';

    // Typography
    $body_font = get_theme_mod('mokshya_body_font_family', 'Roboto');
    $body_font_size = get_theme_mod('mokshya_body_font_size', 16);
    $heading_font = get_theme_mod('mokshya_heading_font_family', 'Montserrat');

    $css .= 'body { font-family: "' . esc_attr($body_font) . '", sans-serif; font-size: ' . absint($body_font_size) . 'px; }';
    $css .= 'h1, h2, h3, h4, h5, h6 { font-family: "' . esc_attr($heading_font) . '", sans-serif; }';

    // Output CSS
    wp_add_inline_style('mokshya-style', $css);
}
add_action('wp_enqueue_scripts', 'mokshya_dynamic_css');

/**
 * Include Required Files
 */
require_once MOKSHYA_THEME_DIR . '/inc/template-functions.php';
require_once MOKSHYA_THEME_DIR . '/inc/template-tags.php';
require_once MOKSHYA_THEME_DIR . '/inc/customizer/sanitization.php';
require_once MOKSHYA_THEME_DIR . '/inc/customizer/settings.php';
require_once MOKSHYA_THEME_DIR . '/inc/patterns.php';

/**
 * Remove unwanted WordPress features for performance
 */
function mokshya_optimize_wordpress()
{
    // Remove WordPress version from head
    remove_action('wp_head', 'wp_generator');

    // Remove Windows Live Writer manifest
    remove_action('wp_head', 'wlwmanifest_link');

    // Remove RSD link
    remove_action('wp_head', 'rsd_link');

    // Remove emoji scripts
    remove_action('wp_head', 'print_emoji_detection_script', 7);
    remove_action('wp_print_styles', 'print_emoji_styles');
}
add_action('init', 'mokshya_optimize_wordpress');
