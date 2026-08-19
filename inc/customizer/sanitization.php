<?php
/**
 * Customizer sanitization callbacks
 *
 * @package Mokshya
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Sanitize checkbox
 */
function mokshya_sanitize_checkbox($checked) {
    return ((isset($checked) && true == $checked) ? true : false);
}

/**
 * Sanitize select
 */
function mokshya_sanitize_select($input, $setting) {
    $input = sanitize_key($input);
    $choices = $setting->manager->get_control($setting->id)->choices;
    return (array_key_exists($input, $choices) ? $input : $setting->default);
}

/**
 * Sanitize integer
 */
function mokshya_sanitize_integer($input) {
    return absint($input);
}

/**
 * Sanitize URL
 */
function mokshya_sanitize_url($url) {
    return esc_url_raw($url);
}

/**
 * Sanitize HTML
 */
function mokshya_sanitize_html($html) {
    return wp_kses_post($html);
}

/**
 * Sanitize Google Font
 */
function mokshya_sanitize_google_font($input) {
    $valid_fonts = array(
        'Roboto',
        'Open Sans',
        'Lato',
        'Montserrat',
        'Poppins',
        'Raleway',
        'Ubuntu',
        'Nunito',
        'Playfair Display',
        'Merriweather',
    );
    
    if (in_array($input, $valid_fonts)) {
        return $input;
    }
    
    return 'Roboto';
}
