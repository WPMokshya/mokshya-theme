<?php
/**
 * Content template for single posts
 *
 * @package Mokshya
 */

if (!defined('ABSPATH')) {
    exit;
}

$show_author   = get_theme_mod('mokshya_single_show_author', true);
$show_nav      = get_theme_mod('mokshya_single_show_navigation', true);
$show_related  = get_theme_mod('mokshya_single_show_related', true);
$author_bio    = get_the_author_meta('description');
$published_at  = get_the_time('U');
$modified_at   = get_the_modified_time('U');
$category_ids  = wp_get_post_categories(get_the_ID());
?>

<article id="post-<?php the_ID(); ?>" <?php post_class('single-post'); ?>>
    <?php if (has_post_thumbnail()) : ?>
        <div class="post-thumbnail">
            <?php the_post_thumbnail('mokshya-featured'); ?>
        </div>
    <?php endif; ?>

    <div class="entry-content-wrap">
        <div class="entry-meta-top">
            <?php mokshya_post_categories(); ?>
            <span class="dot"></span>
            <?php mokshya_posted_on(); ?>
            <?php if ($modified_at > $published_at) : ?>
                <span class="dot"></span>
                <time class="entry-date updated" datetime="<?php echo esc_attr(get_the_modified_date(DATE_W3C)); ?>">
                    <?php
                    printf(
                        /* translators: %s: post last modified date. */
                        esc_html__('Updated %s', 'mokshya'),
                        esc_html(get_the_modified_date())
                    );
                    ?>
                </time>
            <?php endif; ?>
        </div>

        <header class="entry-header">
            <?php the_title('<h1 class="entry-title">', '</h1>'); ?>
        </header>

        <div class="entry-content">
            <?php
            the_content();
            wp_link_pages(array(
                'before' => '<div class="page-links">' . esc_html__('Pages:', 'mokshya'),
                'after'  => '</div>',
            ));
            ?>
        </div>
    </div>
</article>

<?php if ($show_author && $author_bio) : ?>
    <section class="single-post-author author-box" aria-labelledby="author-title">
        <?php echo get_avatar(get_the_author_meta('ID'), 80); ?>
        <div>
            <h2 id="author-title"><?php esc_html_e('About the author', 'mokshya'); ?></h2>
            <p class="author-name"><?php echo esc_html(get_the_author()); ?></p>
            <p class="author-bio"><?php echo esc_html($author_bio); ?></p>
        </div>
    </section>
<?php endif; ?>

<?php if ($show_nav) : ?>
    <div class="single-post-navigation">
        <?php
        the_post_navigation(array(
            'prev_text' => '<span class="nav-subtitle">' . esc_html__('Previous post', 'mokshya') . '</span><span class="nav-title">%title</span>',
            'next_text' => '<span class="nav-subtitle">' . esc_html__('Next post', 'mokshya') . '</span><span class="nav-title">%title</span>',
        ));
        ?>
    </div>
<?php endif; ?>

<?php if ($show_related && $category_ids) : ?>
    <?php
    $related_posts = new WP_Query(array(
        'category__in'        => $category_ids,
        'post__not_in'        => array(get_the_ID()),
        'posts_per_page'      => 3,
        'ignore_sticky_posts' => true,
    ));
    ?>
    <?php if ($related_posts->have_posts()) : ?>
        <section class="single-post-related" aria-labelledby="related-posts-title">
            <h2 id="related-posts-title"><?php esc_html_e('Related posts', 'mokshya'); ?></h2>
            <div class="related-posts-grid">
                <?php while ($related_posts->have_posts()) : $related_posts->the_post(); ?>
                    <article <?php post_class('related-post'); ?>>
                        <?php if (has_post_thumbnail()) : ?>
                            <a href="<?php the_permalink(); ?>" class="related-post-thumbnail" aria-hidden="true" tabindex="-1">
                                <?php the_post_thumbnail('mokshya-thumbnail'); ?>
                            </a>
                        <?php endif; ?>
                        <h3 class="related-post-title">
                            <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                        </h3>
                    </article>
                <?php endwhile; ?>
            </div>
        </section>
    <?php endif; ?>
    <?php wp_reset_postdata(); ?>
<?php endif; ?>