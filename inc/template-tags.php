<?php
/**
 * Custom template tags
 *
 * @package Mokshya
 */

if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly
}

/**
 * Display site branding
 */
function mokshya_site_branding() {
    ?>
    <div class="site-branding">
        <?php
        if (has_custom_logo()) {
            the_custom_logo();
        } else {
            ?>
            <div class="site-title">
                <a href="<?php echo esc_url(home_url('/')); ?>" rel="home">
                    <?php bloginfo('name'); ?>
                </a>
            </div>
            <?php
            $description = get_bloginfo('description', 'display');
            if ($description || is_customize_preview()) {
                ?>
                <p class="site-description"><?php echo $description; ?></p>
                <?php
            }
        }
        ?>
    </div>
    <?php
}

/**
 * Display primary navigation
 */
function mokshya_primary_navigation() {
    ?>
    <nav class="primary-navigation">
        <?php
        wp_nav_menu(array(
            'theme_location' => 'primary',
            'menu_class'     => 'primary-menu',
            'container'      => false,
            'fallback_cb'    => false,
        ));
        ?>
    </nav>
    <?php
}

/**
 * Display mobile navigation toggle
 */
function mokshya_mobile_navigation_toggle() {
    ?>
    <button class="mobile-menu-toggle" aria-label="<?php esc_attr_e('Toggle Menu', 'mokshya'); ?>">
        <span class="bar"></span>
        <span class="bar"></span>
        <span class="bar"></span>
    </button>
    <?php
}

/**
 * Display posted on date
 */
function mokshya_posted_on() {
    $time_string = '<time class="entry-date published updated" datetime="%1$s">%2$s</time>';
    
    $time_string = sprintf($time_string,
        esc_attr(get_the_date(DATE_W3C)),
        esc_html(get_the_date())
    );
    
    printf('<span class="posted-on">%s</span>', $time_string);
}

/**
 * Display post author
 */
function mokshya_posted_by() {
    printf('<span class="author vcard"><a href="%1$s">%2$s</a></span>',
        esc_url(get_author_posts_url(get_the_author_meta('ID'))),
        esc_html(get_the_author())
    );
}

/**
 * Display post categories
 */
function mokshya_post_categories() {
    $categories_list = get_the_category_list(', ');
    if ($categories_list) {
        printf('<span class="cat-links">%s</span>', $categories_list);
    }
}

/**
 * Display post tags
 */
function mokshya_post_tags() {
    $tags_list = get_the_tag_list('', ', ');
    if ($tags_list) {
        printf('<span class="tags-links">%s</span>', $tags_list);
    }
}

/**
 * Display entry footer
 */
function mokshya_entry_footer() {
    ?>
    <footer class="entry-footer">
        <?php mokshya_post_categories(); ?>
        <?php mokshya_post_tags(); ?>
    </footer>
    <?php
}

/**
 * Display breadcrumbs
 */
function mokshya_breadcrumbs() {
    if (!get_theme_mod('mokshya_enable_breadcrumbs', true)) {
        return;
    }
    
    // You can integrate Yoast SEO or Rank Math breadcrumbs here
    if (function_exists('yoast_breadcrumb')) {
        yoast_breadcrumb('<div class="breadcrumbs">', '</div>');
    }
}

/**
 * Display search form
 */
function mokshya_search_form() {
    ?>
    <div class="header-search">
        <?php get_search_form(); ?>
    </div>
    <?php
}

/**
 * Display header cart (WooCommerce)
 */
function mokshya_header_cart() {
    if (!class_exists('WooCommerce')) {
        return;
    }
    ?>
    <div class="header-cart">
        <a href="<?php echo esc_url(wc_get_cart_url()); ?>" class="cart-icon">
            <i class="fa-solid fa-shopping-cart"></i>
            <span class="cart-count"><?php echo WC()->cart->get_cart_contents_count(); ?></span>
        </a>
    </div>
    <?php
}

