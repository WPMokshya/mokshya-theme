<?php
/**
 * Content template part for posts
 *
 * @package Mokshya
 */

if (!defined('ABSPATH')) {
    exit;
}
?>

<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
    <?php if (has_post_thumbnail()) : ?>
        <div class="post-thumbnail">
            <?php if (is_singular()) : ?>
                <?php the_post_thumbnail('mokshya-featured'); ?>
            <?php else : ?>
                <a href="<?php the_permalink(); ?>">
                    <?php the_post_thumbnail('mokshya-featured'); ?>
                </a>
            <?php endif; ?>
        </div>
    <?php endif; ?>

    <div class="entry-content-wrap">
        <div class="entry-meta-top">
            <?php mokshya_post_categories(); ?>
            <span class="dot"></span>
            <?php if (is_singular()) : mokshya_posted_on(); else : mokshya_reading_time(); endif; ?>
        </div>

        <header class="entry-header">
            <?php
            if (is_singular()) :
                the_title('<h1 class="entry-title">', '</h1>');
            else :
                the_title('<h2 class="entry-title"><a href="' . esc_url(get_permalink()) . '" rel="bookmark">', '</a></h2>');
            endif;
            ?>
        </header>

        <div class="entry-content">
            <?php
            if (is_singular()) :
                the_content();
            else :
                the_excerpt();
            endif;

            wp_link_pages(array(
                'before' => '<div class="page-links">' . esc_html__('Pages:', 'mokshya'),
                'after'  => '</div>',
            ));
            ?>
        </div>

        <footer class="entry-footer">
            <?php if (is_singular()) : ?>
                <?php mokshya_posted_by(); ?>
                <?php mokshya_post_tags(); ?>
            <?php else : ?>
                <span class="entry-meta">
                    <?php mokshya_posted_by(); ?>
                    <span class="dot"></span>
                    <?php mokshya_posted_on_relative(); ?>
                </span>
                <a href="<?php the_permalink(); ?>" class="read-more"><?php esc_html_e('Continue reading', 'mokshya'); ?></a>
            <?php endif; ?>
        </footer>
    </div>
</article>
