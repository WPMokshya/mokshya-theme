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
    return in_array($checked, array(true, 1, '1', 'on'), true);
}

/**
 * Sanitize select
 */
function mokshya_sanitize_select($input, $setting) {
    $control = $setting->manager->get_control($setting->id);
    $choices = ($control && is_array($control->choices)) ? $control->choices : array();
    $input   = sanitize_key($input);

    return (array_key_exists($input, $choices) ? $input : $setting->default);
}

/**
 * Sanitize integer
 */
function mokshya_sanitize_integer($input) {
    return absint($input);
}

/**
 * Sanitize HTML
 */
function mokshya_sanitize_html($html) {
    return wp_kses_post($html);
}

/**
 * Sanitize bundled font
 */
function mokshya_sanitize_google_font($input) {
    $valid_fonts = array(
        'Roboto',
        'Montserrat',
        'Merriweather',
    );
    
    if (in_array($input, $valid_fonts, true)) {
        return $input;
    }
    
    return 'Roboto';
}
