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
function mokshya_site_branding()
{
?>
    <div class="site-branding">
        <?php
        if (has_custom_logo()) {
            the_custom_logo();
        } else {
        ?>
            <span class="site-logo" aria-hidden="true"></span>
            <div class="site-title">
                <a href="<?php echo esc_url(home_url('/')); ?>" rel="home">
                    <?php bloginfo('name'); ?>
                </a>
            </div>
            <?php
            $description = get_bloginfo('description', 'display');
            if ($description || is_customize_preview()) {
            ?>
                <p class="site-description"><?php echo esc_html($description); ?></p>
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
function mokshya_primary_navigation()
{
?>
    <nav id="primary-navigation" class="primary-navigation" aria-label="<?php esc_attr_e('Primary Menu', 'mokshya'); ?>">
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
function mokshya_mobile_navigation_toggle()
{
?>
    <button class="mobile-menu-toggle" type="button" aria-controls="primary-navigation" aria-expanded="false" aria-label="<?php esc_attr_e('Toggle Menu', 'mokshya'); ?>">
        <span class="bar"></span>
        <span class="bar"></span>
        <span class="bar"></span>
    </button>
<?php
}

/**
 * Display posted on date
 */
function mokshya_posted_on()
{
    $time_string = '<time class="entry-date published updated" datetime="%1$s">%2$s</time>';

    /* translators: %1$s is the post date in ISO 8601 format, and %2$s is the localized post date. */
    $time_string = sprintf(
        $time_string,
        esc_attr(get_the_date(DATE_W3C)),
        esc_html(get_the_date())
    );

    printf('<span class="posted-on">%s</span>', $time_string);
}

/**
 * Display post author
 */
function mokshya_posted_by()
{
    /* translators: %1$s is the author's URL, and %2$s is the author's display name. */
    printf(
        '<span class="author vcard"><a href="%1$s">%2$s</a></span>',
        esc_url(get_author_posts_url(get_the_author_meta('ID'))),
        esc_html(get_the_author())
    );
}

/**
 * Display posted on date as Today / Yesterday / the date
 */
function mokshya_posted_on_relative()
{
    $post_day = strtotime('today', get_post_timestamp());

    if ($post_day === strtotime('today')) {
        $label = __('Today', 'mokshya');
    } elseif ($post_day === strtotime('yesterday')) {
        $label = __('Yesterday', 'mokshya');
    } else {
        $label = get_the_date();
    }

    /* translators: %1$s is the post date in ISO 8601 format, and %2$s is the localized relative date. */
    printf(
        '<time class="entry-date published updated" datetime="%1$s">%2$s</time>',
        esc_attr(get_the_date(DATE_W3C)),
        esc_html($label)
    );
}

/**
 * Display post categories
 */
function mokshya_post_categories()
{
    $categories_list = get_the_category_list(', ');
    if ($categories_list) {
        /* translators: %s is the list of post categories. */
        printf('<span class="cat-links">%s</span>', $categories_list);
    }
}

/**
 * Display post tags
 */
function mokshya_post_tags()
{
    $tags_list = get_the_tag_list('', ', ');
    if ($tags_list) {
        /* translators: %s is the list of post tags. */
        printf('<span class="tags-links">%s</span>', $tags_list);
    }
}

/**
 * Display estimated reading time
 */
function mokshya_reading_time()
{
    $word_count = str_word_count(wp_strip_all_tags(get_the_content()));
    $minutes    = max(1, (int) ceil($word_count / 200));

    /* translators: %s is the estimated reading time in minutes. */
    printf(
        '<span class="reading-time">%s</span>',
        esc_html(sprintf(__('%d min read', 'mokshya'), $minutes))
    );
}

/**
 * Display entry footer
 */
function mokshya_entry_footer()
{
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
function mokshya_breadcrumbs()
{
    if (!get_theme_mod('mokshya_enable_breadcrumbs', true)) {
        return;
    }

    // Never show breadcrumbs on the front page or the blog posts page
    if (is_front_page() || is_home()) {
        return;
    }

    // Prefer an active SEO plugin's breadcrumbs if available
    if (function_exists('yoast_breadcrumb')) {
        yoast_breadcrumb('<div class="breadcrumbs">', '</div>');
        return;
    }

    if (function_exists('rank_math_the_breadcrumbs')) {
        rank_math_the_breadcrumbs();
        return;
    }

    // Fallback breadcrumb trail (pages only, for now)
    if (!is_page()) {
        return;
    }

    $trail = array();

    $ancestors = array_reverse(get_post_ancestors(get_the_ID()));
    foreach ($ancestors as $ancestor_id) {
        $trail[] = '<a href="' . esc_url(get_permalink($ancestor_id)) . '">' . esc_html(get_the_title($ancestor_id)) . '</a>';
    }
    $trail[] = '<span class="breadcrumbs-current">' . esc_html(get_the_title()) . '</span>';

    echo '<nav class="breadcrumbs" aria-label="' . esc_attr__('Breadcrumb', 'mokshya') . '">';
    echo '<a href="' . esc_url(home_url('/')) . '">' . esc_html__('Home', 'mokshya') . '</a>';
    echo '<span class="breadcrumbs-sep">/</span>';
    echo implode('<span class="breadcrumbs-sep">/</span>', $trail);
    echo '</nav>';
}

/**
 * Display search form
 */
function mokshya_search_form()
{
?>
    <div class="header-search">
        <?php get_search_form(); ?>
    </div>
<?php
}

