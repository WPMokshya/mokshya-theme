<?php
/**
 * Customizer Settings
 *
 * @package Mokshya
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Register customizer settings
 */
function mokshya_customize_register($wp_customize) {
    
    // Remove default sections if needed
    // $wp_customize->remove_section('colors');
    
    /**
     * General Settings
     */
    $wp_customize->add_section('mokshya_general_settings', array(
        'title'    => __('General Settings', 'mokshya'),
        'priority' => 10,
    ));
    
    // Container Width
    $wp_customize->add_setting('mokshya_container_width', array(
        'default'           => 1200,
        'sanitize_callback' => 'mokshya_sanitize_integer',
        'transport'         => 'postMessage',
    ));
    
    $wp_customize->add_control('mokshya_container_width', array(
        'label'       => __('Container Width (px)', 'mokshya'),
        'section'     => 'mokshya_general_settings',
        'type'        => 'number',
        'input_attrs' => array(
            'min'  => 800,
            'max'  => 1920,
            'step' => 10,
        ),
    ));
    
    // Sidebar Layout
    $wp_customize->add_setting('mokshya_layout', array(
        'default'           => 'right-sidebar',
        'sanitize_callback' => 'mokshya_sanitize_select',
    ));
    
    $wp_customize->add_control('mokshya_layout', array(
        'label'   => __('Default Layout', 'mokshya'),
        'section' => 'mokshya_general_settings',
        'type'    => 'select',
        'choices' => array(
            'right-sidebar' => __('Right Sidebar', 'mokshya'),
            'left-sidebar'  => __('Left Sidebar', 'mokshya'),
            'no-sidebar'    => __('No Sidebar', 'mokshya'),
        ),
    ));
    
    // Excerpt Length
    $wp_customize->add_setting('mokshya_excerpt_length', array(
        'default'           => 30,
        'sanitize_callback' => 'mokshya_sanitize_integer',
    ));
    
    $wp_customize->add_control('mokshya_excerpt_length', array(
        'label'       => __('Excerpt Length (words)', 'mokshya'),
        'section'     => 'mokshya_general_settings',
        'type'        => 'number',
        'input_attrs' => array(
            'min'  => 10,
            'max'  => 100,
            'step' => 5,
        ),
    ));
    
    // Enable Breadcrumbs
    $wp_customize->add_setting('mokshya_enable_breadcrumbs', array(
        'default'           => true,
        'sanitize_callback' => 'mokshya_sanitize_checkbox',
    ));
    
    $wp_customize->add_control('mokshya_enable_breadcrumbs', array(
        'label'   => __('Enable Breadcrumbs', 'mokshya'),
        'section' => 'mokshya_general_settings',
        'type'    => 'checkbox',
    ));
    
    /**
     * Header Settings
     */
    $wp_customize->add_section('mokshya_header_settings', array(
        'title'    => __('Header Settings', 'mokshya'),
        'priority' => 20,
    ));
    
    // Header Layout
    $wp_customize->add_setting('mokshya_header_layout', array(
        'default'           => 'layout-1',
        'sanitize_callback' => 'mokshya_sanitize_select',
    ));
    
    $wp_customize->add_control('mokshya_header_layout', array(
        'label'   => __('Header Layout', 'mokshya'),
        'section' => 'mokshya_header_settings',
        'type'    => 'select',
        'choices' => array(
            'layout-1' => __('Layout 1 - Logo Left, Menu Right', 'mokshya'),
            'layout-2' => __('Layout 2 - Logo Center, Menu Below', 'mokshya'),
            'layout-3' => __('Layout 3 - Logo Right, Menu Left', 'mokshya'),
        ),
    ));
    
    // Sticky Header
    $wp_customize->add_setting('mokshya_sticky_header', array(
        'default'           => true,
        'sanitize_callback' => 'mokshya_sanitize_checkbox',
    ));
    
    $wp_customize->add_control('mokshya_sticky_header', array(
        'label'   => __('Enable Sticky Header', 'mokshya'),
        'section' => 'mokshya_header_settings',
        'type'    => 'checkbox',
    ));
    
    // Transparent Header
    $wp_customize->add_setting('mokshya_transparent_header', array(
        'default'           => false,
        'sanitize_callback' => 'mokshya_sanitize_checkbox',
    ));
    
    $wp_customize->add_control('mokshya_transparent_header', array(
        'label'       => __('Transparent Header (on homepage)', 'mokshya'),
        'section'     => 'mokshya_header_settings',
        'type'        => 'checkbox',
        'description' => __('Make header transparent on homepage', 'mokshya'),
    ));
    
    // Header Search
    $wp_customize->add_setting('mokshya_header_search', array(
        'default'           => true,
        'sanitize_callback' => 'mokshya_sanitize_checkbox',
    ));
    
    $wp_customize->add_control('mokshya_header_search', array(
        'label'   => __('Show Search in Header', 'mokshya'),
        'section' => 'mokshya_header_settings',
        'type'    => 'checkbox',
    ));
    
    // Header Background Color
    $wp_customize->add_setting('mokshya_header_background_color', array(
        'default'           => '#ffffff',
        'sanitize_callback' => 'sanitize_hex_color',
        'transport'         => 'postMessage',
    ));
    
    $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'mokshya_header_background_color', array(
        'label'   => __('Header Background Color', 'mokshya'),
        'section' => 'mokshya_header_settings',
    )));
    
    /**
     * Color Settings
     */
    $wp_customize->add_section('mokshya_color_settings', array(
        'title'    => __('Color Settings', 'mokshya'),
        'priority' => 30,
    ));
    
    // Primary Color
    $wp_customize->add_setting('mokshya_primary_color', array(
        'default'           => '#0073aa',
        'sanitize_callback' => 'sanitize_hex_color',
        'transport'         => 'postMessage',
    ));
    
    $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'mokshya_primary_color', array(
        'label'   => __('Primary Color', 'mokshya'),
        'section' => 'mokshya_color_settings',
    )));
    
    // Secondary Color
    $wp_customize->add_setting('mokshya_secondary_color', array(
        'default'           => '#23282d',
        'sanitize_callback' => 'sanitize_hex_color',
        'transport'         => 'postMessage',
    ));
    
    $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'mokshya_secondary_color', array(
        'label'   => __('Secondary Color', 'mokshya'),
        'section' => 'mokshya_color_settings',
    )));
    
    // Header Background Color
    $wp_customize->add_setting('mokshya_header_bg_color', array(
        'default'           => '#ffffff',
        'sanitize_callback' => 'sanitize_hex_color',
        'transport'         => 'postMessage',
    ));
    
    $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'mokshya_header_bg_color', array(
        'label'   => __('Header Background Color', 'mokshya'),
        'section' => 'mokshya_color_settings',
    )));
    
    // Footer Background Color
    $wp_customize->add_setting('mokshya_footer_bg_color', array(
        'default'           => '#23282d',
        'sanitize_callback' => 'sanitize_hex_color',
        'transport'         => 'postMessage',
    ));
    
    $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'mokshya_footer_bg_color', array(
        'label'   => __('Footer Background Color', 'mokshya'),
        'section' => 'mokshya_color_settings',
    )));
    
    /**
     * Typography Settings
     */
    $wp_customize->add_section('mokshya_typography_settings', array(
        'title'    => __('Typography', 'mokshya'),
        'priority' => 40,
    ));
    
    // Body Font Family
    $wp_customize->add_setting('mokshya_body_font_family', array(
        'default'           => 'Roboto',
        'sanitize_callback' => 'mokshya_sanitize_google_font',
    ));
    
    $wp_customize->add_control('mokshya_body_font_family', array(
        'label'   => __('Body Font Family', 'mokshya'),
        'section' => 'mokshya_typography_settings',
        'type'    => 'select',
        'choices' => mokshya_get_google_fonts(),
    ));
    
    // Body Font Size
    $wp_customize->add_setting('mokshya_body_font_size', array(
        'default'           => 16,
        'sanitize_callback' => 'mokshya_sanitize_integer',
        'transport'         => 'postMessage',
    ));
    
    $wp_customize->add_control('mokshya_body_font_size', array(
        'label'       => __('Body Font Size (px)', 'mokshya'),
        'section'     => 'mokshya_typography_settings',
        'type'        => 'number',
        'input_attrs' => array(
            'min'  => 12,
            'max'  => 24,
            'step' => 1,
        ),
    ));
    
    // Heading Font Family
    $wp_customize->add_setting('mokshya_heading_font_family', array(
        'default'           => 'Montserrat',
        'sanitize_callback' => 'mokshya_sanitize_google_font',
    ));
    
    $wp_customize->add_control('mokshya_heading_font_family', array(
        'label'   => __('Heading Font Family', 'mokshya'),
        'section' => 'mokshya_typography_settings',
        'type'    => 'select',
        'choices' => mokshya_get_google_fonts(),
    ));
    
    /**
     * Footer Settings
     */
    $wp_customize->add_section('mokshya_footer_settings', array(
        'title'    => __('Footer Settings', 'mokshya'),
        'priority' => 50,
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
    
    /**
     * Social Media Settings
     */
    $wp_customize->add_section('mokshya_social_settings', array(
        'title'    => __('Social Media', 'mokshya'),
        'priority' => 60,
    ));
    
    $social_sites = array(
        'facebook'  => __('Facebook URL', 'mokshya'),
        'twitter'   => __('Twitter URL', 'mokshya'),
        'instagram' => __('Instagram URL', 'mokshya'),
        'linkedin'  => __('LinkedIn URL', 'mokshya'),
        'youtube'   => __('YouTube URL', 'mokshya'),
    );
    
    foreach ($social_sites as $social_site => $label) {
        $wp_customize->add_setting('mokshya_' . $social_site . '_url', array(
            'default'           => '',
            'sanitize_callback' => 'mokshya_sanitize_url',
        ));
        
        $wp_customize->add_control('mokshya_' . $social_site . '_url', array(
            'label'   => $label,
            'section' => 'mokshya_social_settings',
            'type'    => 'url',
        ));
    }
    
    // Selective Refresh
    if (isset($wp_customize->selective_refresh)) {
        $wp_customize->selective_refresh->add_partial('mokshya_container_width', array(
            'selector'        => '.mokshya-container',
            'render_callback' => '__return_false',
        ));
    }
}
add_action('customize_register', 'mokshya_customize_register');

/**
 * Get Google Fonts
 */
function mokshya_get_google_fonts() {
    return array(
        'Roboto'           => 'Roboto',
        'Open Sans'        => 'Open Sans',
        'Lato'             => 'Lato',
        'Montserrat'       => 'Montserrat',
        'Poppins'          => 'Poppins',
        'Raleway'          => 'Raleway',
        'Ubuntu'           => 'Ubuntu',
        'Nunito'           => 'Nunito',
        'Playfair Display' => 'Playfair Display',
        'Merriweather'     => 'Merriweather',
    );
}
