<?php
/**
 * WooCommerce Integration
 *
 * @package Mokshya
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * WooCommerce Theme Support
 */
function mokshya_woocommerce_setup() {
    add_theme_support('woocommerce');
    add_theme_support('wc-product-gallery-zoom');
    add_theme_support('wc-product-gallery-lightbox');
    add_theme_support('wc-product-gallery-slider');
    
    // Set custom image sizes
    add_theme_support('woocommerce', array(
        'thumbnail_image_width' => 300,
        'single_image_width'    => 600,
        'product_grid'          => array(
            'default_rows'    => 3,
            'min_rows'        => 2,
            'max_rows'        => 8,
            'default_columns' => 4,
            'min_columns'     => 2,
            'max_columns'     => 5,
        ),
    ));
}
add_action('after_setup_theme', 'mokshya_woocommerce_setup');

/**
 * Disable WooCommerce default styles
 */
add_filter('woocommerce_enqueue_styles', '__return_empty_array');

/**
 * Enqueue WooCommerce custom styles
 */
function mokshya_woocommerce_scripts() {
    wp_enqueue_style('mokshya-woocommerce', MOKSHYA_THEME_URI . '/assets/css/woocommerce.css', array(), MOKSHYA_VERSION);
}
add_action('wp_enqueue_scripts', 'mokshya_woocommerce_scripts');

/**
 * Remove WooCommerce breadcrumbs (use theme breadcrumbs instead)
 */
remove_action('woocommerce_before_main_content', 'woocommerce_breadcrumb', 20);

/**
 * Change number of products per page
 */
function mokshya_products_per_page() {
    return get_theme_mod('mokshya_products_per_page', 12);
}
add_filter('loop_shop_per_page', 'mokshya_products_per_page', 20);

/**
 * Change number of product thumbnails
 */
function mokshya_product_thumbnails_columns() {
    return 4;
}
add_filter('woocommerce_product_thumbnails_columns', 'mokshya_product_thumbnails_columns');

/**
 * Change related products number
 */
function mokshya_related_products_args($args) {
    $args['posts_per_page'] = get_theme_mod('mokshya_related_products', 4);
    $args['columns'] = 4;
    return $args;
}
add_filter('woocommerce_output_related_products_args', 'mokshya_related_products_args');

/**
 * WooCommerce Wrapper Start
 */
function mokshya_woocommerce_wrapper_start() {
    echo '<div class="site-content woocommerce-content">';
    echo '<div class="mokshya-container">';
    echo '<div class="content-wrapper">';
    echo '<main class="main-content">';
}
remove_action('woocommerce_before_main_content', 'woocommerce_output_content_wrapper', 10);
add_action('woocommerce_before_main_content', 'mokshya_woocommerce_wrapper_start', 10);

/**
 * WooCommerce Wrapper End
 */
function mokshya_woocommerce_wrapper_end() {
    echo '</main>';
    
    if (mokshya_display_sidebar()) {
        get_sidebar();
    }
    
    echo '</div>'; // .content-wrapper
    echo '</div>'; // .mokshya-container
    echo '</div>'; // .site-content
}
remove_action('woocommerce_after_main_content', 'woocommerce_output_content_wrapper_end', 10);
add_action('woocommerce_after_main_content', 'mokshya_woocommerce_wrapper_end', 10);

/**
 * Register WooCommerce Sidebar
 */
function mokshya_woocommerce_widgets_init() {
    register_sidebar(array(
        'name'          => __('Shop Sidebar', 'mokshya'),
        'id'            => 'shop-sidebar',
        'description'   => __('Add widgets here to appear in your shop sidebar.', 'mokshya'),
        'before_widget' => '<section id="%1$s" class="widget %2$s">',
        'after_widget'  => '</section>',
        'before_title'  => '<h2 class="widget-title">',
        'after_title'   => '</h2>',
    ));
}
add_action('widgets_init', 'mokshya_woocommerce_widgets_init');

/**
 * Add cart icon to header
 */
function mokshya_woocommerce_cart_link() {
    ?>
    <a class="cart-contents" href="<?php echo esc_url(wc_get_cart_url()); ?>" title="<?php esc_attr_e('View your shopping cart', 'mokshya'); ?>">
        <i class="fa-solid fa-shopping-cart"></i>
        <span class="cart-count"><?php echo WC()->cart->get_cart_contents_count(); ?></span>
    </a>
    <?php
}

/**
 * Update cart count via AJAX
 */
function mokshya_woocommerce_header_add_to_cart_fragment($fragments) {
    ob_start();
    ?>
    <span class="cart-count"><?php echo WC()->cart->get_cart_contents_count(); ?></span>
    <?php
    $fragments['.cart-count'] = ob_get_clean();
    return $fragments;
}
add_filter('woocommerce_add_to_cart_fragments', 'mokshya_woocommerce_header_add_to_cart_fragment');

/**
 * WooCommerce Customizer Settings
 */
function mokshya_woocommerce_customizer($wp_customize) {
    $wp_customize->add_section('mokshya_woocommerce_settings', array(
        'title'    => __('WooCommerce Settings', 'mokshya'),
        'priority' => 70,
    ));
    
    // Products per page
    $wp_customize->add_setting('mokshya_products_per_page', array(
        'default'           => 12,
        'sanitize_callback' => 'absint',
    ));
    
    $wp_customize->add_control('mokshya_products_per_page', array(
        'label'       => __('Products Per Page', 'mokshya'),
        'section'     => 'mokshya_woocommerce_settings',
        'type'        => 'number',
        'input_attrs' => array(
            'min'  => 4,
            'max'  => 48,
            'step' => 4,
        ),
    ));
    
    // Related products
    $wp_customize->add_setting('mokshya_related_products', array(
        'default'           => 4,
        'sanitize_callback' => 'absint',
    ));
    
    $wp_customize->add_control('mokshya_related_products', array(
        'label'       => __('Related Products', 'mokshya'),
        'section'     => 'mokshya_woocommerce_settings',
        'type'        => 'number',
        'input_attrs' => array(
            'min'  => 2,
            'max'  => 12,
            'step' => 1,
        ),
    ));
}
add_action('customize_register', 'mokshya_woocommerce_customizer');
