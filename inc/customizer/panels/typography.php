<?php
/**
 * Customizer: Typography Settings
 *
 * @package Mokshya
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Register typography settings
 */
function mokshya_register_typography_settings($wp_customize) {

    $wp_customize->add_section('mokshya_typography_settings', array(
        'title'    => __('Typography', 'mokshya'),
        'panel'    => 'mokshya_global_settings',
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
}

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
