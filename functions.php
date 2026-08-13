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
 * Theme Setup
 */
function mokshya_theme_setup() {
    // Make theme available for translation
    load_theme_textdomain('mokshya', MOKSHYA_THEME_DIR . '/languages');
    
    // Enable dynamic title tags support
    add_theme_support('title-tag');
    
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
    
    // Add theme support for custom background
    add_theme_support('custom-background', array(
        'default-color' => 'ffffff',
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
        'mobile'  => __('Mobile Menu', 'mokshya'),
    ));
    
    // Set content width
    $GLOBALS['content_width'] = apply_filters('mokshya_content_width', 1200);
}
add_action('after_setup_theme', 'mokshya_theme_setup');

/**
 * Register Widget Areas
 */
function mokshya_widgets_init() {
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
    
    // Header Sidebar
    register_sidebar(array(
        'name'          => __('Header Sidebar', 'mokshya'),
        'id'            => 'header-sidebar',
        'description'   => __('Add widgets here to appear in your header.', 'mokshya'),
        'before_widget' => '<div id="%1$s" class="header-widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h3 class="widget-title">',
        'after_title'   => '</h3>',
    ));
    
    // Footer Widgets (4 columns)
    for ($i = 1; $i <= 4; $i++) {
        register_sidebar(array(
            'name'          => sprintf(__('Footer Widget %d', 'mokshya'), $i),
            'id'            => 'footer-' . $i,
            'description'   => sprintf(__('Add widgets here to appear in footer column %d.', 'mokshya'), $i),
            'before_widget' => '<div id="%1$s" class="footer-widget %2$s">',
            'after_widget'  => '</div>',
            'before_title'  => '<h3 class="widget-title">',
            'after_title'   => '</h3>',
        ));
    }
}
add_action('widgets_init', 'mokshya_widgets_init');

/**
 * Enqueue Scripts and Styles
 */
function mokshya_enqueue_scripts() {
    // Main Stylesheet
    wp_enqueue_style('mokshya-style', get_stylesheet_uri(), array(), filemtime(get_stylesheet_directory() . '/style.css'));
    
    // Google Fonts
    $body_font = get_theme_mod('mokshya_body_font_family', 'Roboto');
    $heading_font = get_theme_mod('mokshya_heading_font_family', 'Montserrat');
    
    if ($body_font || $heading_font) {
        $font_families = array();
        if ($body_font) {
            $font_families[] = $body_font . ':300,400,500,600,700';
        }
        if ($heading_font && $heading_font !== $body_font) {
            $font_families[] = $heading_font . ':300,400,500,600,700';
        }
        
        $query_args = array(
            'family'  => implode('|', $font_families),
            'display' => 'swap',
        );
        
        wp_enqueue_style('mokshya-google-fonts', add_query_arg($query_args, 'https://fonts.googleapis.com/css'), array(), null);
    }
    
    // Font Awesome
    wp_enqueue_style('font-awesome', 'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css', array(), '6.5.2');
    
    // Main JavaScript
    wp_enqueue_script('mokshya-main', MOKSHYA_THEME_URI . '/assets/js/main.js', array('jquery'), MOKSHYA_VERSION, true);
    
    // Comment Reply Script
    if (is_singular() && comments_open() && get_option('thread_comments')) {
        wp_enqueue_script('comment-reply');
    }
    
    // Localize Script
    wp_localize_script('mokshya-main', 'mokshyaLocalize', array(
        'ajaxUrl' => admin_url('admin-ajax.php'),
        'nonce'   => wp_create_nonce('mokshya-nonce'),
    ));
}
add_action('wp_enqueue_scripts', 'mokshya_enqueue_scripts');

/**
 * Enqueue Customizer Scripts
 */
function mokshya_customizer_scripts() {
    wp_enqueue_script('mokshya-customizer', MOKSHYA_THEME_URI . '/assets/js/customizer.js', array('jquery', 'customize-preview'), MOKSHYA_VERSION, true);
}
add_action('customize_preview_init', 'mokshya_customizer_scripts');

/**
 * Generate Dynamic CSS
 */
function mokshya_dynamic_css() {
    $css = '';
    
    // Container Width
    $container_width = get_theme_mod('mokshya_container_width', 1200);
    $css .= '.mokshya-container { max-width: ' . absint($container_width) . 'px; }';
    
    // Primary Color
    $primary_color = get_theme_mod('mokshya_primary_color', '#0073aa');
    $css .= 'a, .primary-color { color: ' . esc_attr($primary_color) . '; }';
    $css .= 'button, .button, .btn { background-color: ' . esc_attr($primary_color) . '; }';
    
    // Secondary Color
    $secondary_color = get_theme_mod('mokshya_secondary_color', '#23282d');
    $css .= '.secondary-color { color: ' . esc_attr($secondary_color) . '; }';
    
    // Header Background
    $header_bg = get_theme_mod('mokshya_header_bg_color', '#ffffff');
    $css .= 'header { background-color: ' . esc_attr($header_bg) . '; }';
    
    // Footer Background
    $footer_bg = get_theme_mod('mokshya_footer_bg_color', '#23282d');
    $css .= 'footer { background-color: ' . esc_attr($footer_bg) . '; }';
    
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
require_once MOKSHYA_THEME_DIR . '/inc/hooks.php';
require_once MOKSHYA_THEME_DIR . '/inc/customizer/sanitization.php';
require_once MOKSHYA_THEME_DIR . '/inc/customizer/settings.php';
require_once MOKSHYA_THEME_DIR . '/widgets/widgets.php';
require_once MOKSHYA_THEME_DIR . '/inc/customizer.php';

// Include WooCommerce integration if WooCommerce is active
if (class_exists('WooCommerce')) {
    require_once MOKSHYA_THEME_DIR . '/integrations/woocommerce.php';
}

/**
 * Remove unwanted WordPress features for performance
 */
function mokshya_optimize_wordpress() {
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

/**
 * Add custom CSS for customizer settings
 */
function mokshya_customizer_css() {
    $header_bg_color = get_theme_mod('mokshya_header_background_color', '#ffffff');
    ?>
    <style type="text/css">
        .mokshya-header {
            background-color: <?php echo esc_attr($header_bg_color); ?>;
        }
    </style>
    <?php
}
add_action('wp_head', 'mokshya_customizer_css');

function themename_hero_assets() {
    if ( is_front_page() && get_theme_mod( 'hero_enable', true ) ) {
        wp_enqueue_style( 'themename-hero', get_template_directory_uri() . '/assets/css/hero-banner.css' );
    }
}
add_action( 'wp_enqueue_scripts', 'themename_hero_assets' );