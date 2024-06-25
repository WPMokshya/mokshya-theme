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

// Register sidebar
function my_custom_theme_widgets_init() {
    register_sidebar(array(
        'name' => __('Main Sidebar', 'my-theme'),
        'id'=>'right-sidebar',
        'description' =>__('Widgets in add here will be shown on right side of pages and posts.'),
        'before_widget' => '<div id="%1$s" class="widget %2$s">',
        'after_widget' => '</div',
        'before_title' => '<h2 class="widget-title">',
        'after_title' => '</h2>',
    ));

    register_sidebar(array(
        'name' => __('Header Widget', 'my-theme'),
        'id' => 'header-sidebar',
        'description' =>__('Widgets in add here will be shown on right header side.'),
        'before_widget' => '<div id="%1$s" class="widget %2$s">',
        'after_widget' => '</div',
        'before_title' => '<h2 class="widget-title">',
        'after_title' => '</h2>',
    ));
}
add_action('widgets_init', 'my_custom_theme_widgets_init');