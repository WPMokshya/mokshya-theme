<?php
/**
 * Template Name: Full Width
 * Description: Full width page template without sidebar
 *
 * @package Mokshya
 */

get_header(); ?>

<div class="site-content full-width">
    <div class="mokshya-container">
        <main class="main-content" id="primary" tabindex="-1">
            <?php
            while (have_posts()) :
                the_post();
                get_template_part('template-parts/content/content', 'page');
                
                // If comments are open or we have at least one comment, load up the comment template.
                if (comments_open() || get_comments_number()) :
                    comments_template();
                endif;
            endwhile;
            ?>
        </main>
    </div>
</div>

<?php get_footer(); ?>
