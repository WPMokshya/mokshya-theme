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
            <a href="<?php the_permalink(); ?>">
                <?php the_post_thumbnail('mokshya-featured'); ?>
            </a>
        </div>
    <?php endif; ?>
    
    <header class="entry-header">
        <?php
        if (is_singular()) :
            the_title('<h1 class="entry-title">', '</h1>');
        else :
            the_title('<h2 class="entry-title"><a href="' . esc_url(get_permalink()) . '" rel="bookmark">', '</a></h2>');
        endif;
        ?>
        
        <div class="entry-meta">
            <?php mokshya_posted_on(); ?>
            <?php mokshya_posted_by(); ?>
        </div>
    </header>
    
    <div class="entry-content">
        <?php
        if (is_singular()) :
            the_content();
        else :
            the_excerpt();
        endif;
        
        wp_link_pages(array(
            'before' => '<div class="page-links">' . __('Pages:', 'mokshya'),
            'after'  => '</div>',
        ));
        ?>
    </div>
    
    <?php if (is_singular()) : ?>
        <?php mokshya_entry_footer(); ?>
    <?php endif; ?>
</article>
