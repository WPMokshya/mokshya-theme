<?php
/**
 * Content template for pages
 *
 * @package Mokshya
 */

if (!defined('ABSPATH')) {
    exit;
}
?>

<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
    <?php if (has_post_thumbnail() && !is_front_page()) : ?>
        <div class="post-thumbnail">
            <?php the_post_thumbnail('mokshya-featured'); ?>
        </div>
    <?php endif; ?>
    
    <header class="entry-header">
        <?php the_title('<h1 class="entry-title">', '</h1>'); ?>
    </header>
    
    <div class="entry-content">
        <?php
        the_content();
        
        wp_link_pages(array(
            'before' => '<div class="page-links">' . __('Pages:', 'mokshya'),
            'after'  => '</div>',
        ));
        ?>
    </div>
</article>
