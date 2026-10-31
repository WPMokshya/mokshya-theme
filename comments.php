<?php
/**
 * The template for displaying comments
 *
 * @package Mokshya
 */

if (post_password_required()) {
    return;
}
?>

<section id="comments" class="comments-area">
    <?php if (have_comments()) : ?>
        <h2 class="comments-title">
            <?php
            $comments_number = get_comments_number();
            printf(
                /* translators: %1$s: number of comments. */
                esc_html(_n('%1$s comment', '%1$s comments', $comments_number, 'mokshya')),
                number_format_i18n($comments_number)
            );
            ?>
        </h2>

        <ol class="comment-list">
            <?php
            wp_list_comments(array(
                'style'      => 'ol',
                'short_ping' => true,
                'avatar_size' => 48,
            ));
            ?>
        </ol>

        <?php if (get_comment_pages_count() > 1 && get_option('page_comments')) : ?>
            <?php the_comments_navigation(); ?>
        <?php endif; ?>
    <?php endif; ?>

    <?php if (!comments_open() && get_comments_number()) : ?>
        <p class="comments-closed"><?php esc_html_e('Comments are closed.', 'mokshya'); ?></p>
    <?php endif; ?>

    <?php if (comments_open()) : ?>
        <div class="comment-respond-wrap">
            <?php comment_form(); ?>
        </div>
    <?php endif; ?>
</section>