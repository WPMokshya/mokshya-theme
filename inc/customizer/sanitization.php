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
 * Sanitize hex color
 */
function mokshya_sanitize_hex_color($color) {
    if ('' === $color) {
        return '';
    }
    
    if (preg_match('|^#([A-Fa-f0-9]{3}){1,2}$|', $color)) {
        return $color;
    }
    
    return '';
}

/**
 * Sanitize URL
 */
function mokshya_sanitize_url($url) {
    return esc_url_raw($url);
}

/**
 * Sanitize number range
 */
function mokshya_sanitize_number_range($input, $setting) {
    $input = absint($input);
    $atts = $setting->manager->get_control($setting->id)->input_attrs;
    
    $min = (isset($atts['min']) ? $atts['min'] : $input);
    $max = (isset($atts['max']) ? $atts['max'] : $input);
    $step = (isset($atts['step']) ? $atts['step'] : 1);
    
    $number = floor($input / $atts['step']) * $atts['step'];
    
    return mokshya_in_range($number, $min, $max);
}

/**
 * Check if value is in range
 */
function mokshya_in_range($input, $min, $max) {
    if ($input < $min) {
        $input = $min;
    }
    
    if ($input > $max) {
        $input = $max;
    }
    
    return $input;
}

/**
 * Sanitize RGBA color
 */
function mokshya_sanitize_rgba($color) {
    if (empty($color) || is_array($color)) {
        return 'rgba(0,0,0,0)';
    }
    
    if (false === strpos($color, 'rgba')) {
        return mokshya_sanitize_hex_color($color);
    }
    
    $color = str_replace(' ', '', $color);
    sscanf($color, 'rgba(%d,%d,%d,%f)', $red, $green, $blue, $alpha);
    return 'rgba(' . $red . ',' . $green . ',' . $blue . ',' . $alpha . ')';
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
