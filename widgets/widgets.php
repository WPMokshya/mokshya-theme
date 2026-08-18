<?php
// Register sidebar
function my_custom_theme_widgets_init() {
    register_sidebar(array(
        'name' => __('Main Sidebar', 'my-theme'),
        'id'=>'right-sidebar',
        'description' =>__('Widgets in add here will be shown on right side of pages and posts.'),
        'before_widget' => '<div id="%1$s" class="widget %2$s">',
        'after_widget' => '</div>',
        'before_title' => '<h2 class="widget-title">',
        'after_title' => '</h2>',
    ));

    register_sidebar(array(
        'name' => __('Header Widget', 'my-theme'),
        'id' => 'header-sidebar',
        'description' =>__('Widgets in add here will be shown on right header side.'),
        'before_widget' => '<div id="%1$s" class="widget %2$s">',
        'after_widget' => '</div>',
        'before_title' => '<h2 class="widget-title">',
        'after_title' => '</h2>',
    ));
}
add_action('widgets_init', 'my_custom_theme_widgets_init');

