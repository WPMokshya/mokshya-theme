<?php

function my_custom_theme_setup() {
    // Enable dynamic title tags support.
    add_theme_support('title-tag');

    // Enable post thumbnails support.
    add_theme_support('post-thumbnails');

    // Enable custom menu support.
    register_nav_menus(array(
        'primary'=>__('Primary Menu','my-theme')
    ));
}
add_action('after_setup_theme', 'my_custom_theme_setup');

// Enqueue styles
function my_custom_theme_styles() {
    wp_enqueue_style('main-styles',get_stylesheet_uri());
}

add_action('wp_enqueue_scripts', 'my_custom_theme_styles');

require_once (get_template_directory()."/widgets/widgets.php");

wp_enqueue_scripts('main',get_template_directory()."/assets/js/main.js",array(),'1.0.0',true);

function theme_enqueue_scripts() {
    // Enqueue your script here
    wp_enqueue_script('custom-script', get_template_directory_uri() . '/assets/js/main.js', array(), '1.0', true);
}
add_action('wp_enqueue_scripts', 'theme_enqueue_scripts');