<?php
/**
 * Customizer: Social Media Settings (nested under the Footer Settings panel)
 *
 * @package Mokshya
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Register social media settings
 */
function mokshya_register_social_settings($wp_customize) {

    $wp_customize->add_section('mokshya_social_settings', array(
        'title'    => __('Social Media', 'mokshya'),
        'panel'    => 'mokshya_footer_panel',
        'priority' => 20,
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
}
