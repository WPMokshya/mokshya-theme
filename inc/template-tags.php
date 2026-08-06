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

/**
 * Default footer column content shown when a sidebar has no widgets
 */
function mokshya_footer_column_default( $column ) {
    switch ( $column ) {
        case 1:
            ?>
            <div class="footer-widget footer-default-about">
                <div class="footer-about">
                    <?php mokshya_site_branding(); ?>
                    <?php
                    $description = get_bloginfo( 'description', 'display' );
                    if ( $description ) : ?>
                        <p class="footer-tagline"><?php echo esc_html( $description ); ?></p>
                    <?php endif; ?>
                    <?php mokshya_social_icons(); ?>
                </div>
            </div>
            <?php
            break;

        case 2:
            ?>
            <div class="footer-widget footer-default-links">
                <h3 class="widget-title"><?php esc_html_e( 'Quick Links', 'mokshya' ); ?></h3>
                <?php
                wp_nav_menu( array(
                    'theme_location' => 'footer',
                    'menu_class'     => 'footer-menu',
                    'container'      => false,
                    'depth'          => 1,
                    'fallback_cb'    => function() {
                        echo '<ul class="footer-menu">';
                        $pages = array(
                            home_url( '/' )          => __( 'Home', 'mokshya' ),
                            get_permalink( get_option( 'page_for_posts' ) ) => __( 'Blog', 'mokshya' ),
                        );
                        $page_ids = get_pages( array( 'number' => 4 ) );
                        foreach ( $page_ids as $page ) {
                            echo '<li><a href="' . esc_url( get_permalink( $page->ID ) ) . '">' . esc_html( $page->post_title ) . '</a></li>';
                        }
                        echo '</ul>';
                    },
                ) );
                ?>
            </div>
            <?php
            break;

        case 3:
            $email   = get_option( 'admin_email' );
            $address = get_theme_mod( 'mokshya_contact_address', '' );
            $phone   = get_theme_mod( 'mokshya_contact_phone', '' );
            ?>
            <div class="footer-widget footer-default-contact">
                <h3 class="widget-title"><?php esc_html_e( 'Get In Touch', 'mokshya' ); ?></h3>
                <ul class="footer-contact-list">
                    <?php if ( $address ) : ?>
                        <li><?php echo esc_html( $address ); ?></li>
                    <?php endif; ?>
                    <?php if ( $phone ) : ?>
                        <li><a href="tel:<?php echo esc_attr( $phone ); ?>"><?php echo esc_html( $phone ); ?></a></li>
                    <?php endif; ?>
                    <?php if ( $email ) : ?>
                        <li><a href="mailto:<?php echo esc_attr( $email ); ?>"><?php echo esc_html( $email ); ?></a></li>
                    <?php endif; ?>
                </ul>
            </div>
            <?php
            break;

        case 4:
            ?>
            <div class="footer-widget footer-default-social">
                <h3 class="widget-title"><?php esc_html_e( 'Follow Us', 'mokshya' ); ?></h3>
                <p><?php esc_html_e( 'Stay connected on social media.', 'mokshya' ); ?></p>
                <?php mokshya_social_icons(); ?>
            </div>
            <?php
            break;
    }
}

/**
 * Display social icons
 */
function mokshya_social_icons() {
    $facebook = get_theme_mod('mokshya_facebook_url');
    $twitter = get_theme_mod('mokshya_twitter_url');
    $instagram = get_theme_mod('mokshya_instagram_url');
    $linkedin = get_theme_mod('mokshya_linkedin_url');
    
    if (!$facebook && !$twitter && !$instagram && !$linkedin) {
        return;
    }
    ?>
    <div class="social-icons">
        <?php if ($facebook) : ?>
            <a href="<?php echo esc_url($facebook); ?>" target="_blank" rel="noopener">
                <i class="fa-brands fa-facebook"></i>
            </a>
        <?php endif; ?>
        <?php if ($twitter) : ?>
            <a href="<?php echo esc_url($twitter); ?>" target="_blank" rel="noopener">
                <i class="fa-brands fa-twitter"></i>
            </a>
        <?php endif; ?>
        <?php if ($instagram) : ?>
            <a href="<?php echo esc_url($instagram); ?>" target="_blank" rel="noopener">
                <i class="fa-brands fa-instagram"></i>
            </a>
        <?php endif; ?>
        <?php if ($linkedin) : ?>
            <a href="<?php echo esc_url($linkedin); ?>" target="_blank" rel="noopener">
                <i class="fa-brands fa-linkedin"></i>
            </a>
        <?php endif; ?>
    </div>
    <?php
}
