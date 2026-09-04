<?php get_header(); ?>

<?php if (is_front_page() && !is_home()) : ?>
    <?php get_template_part('template-parts/hero', 'banner'); ?>
<?php endif; ?>

<main>
	<div class="mokshya-primary" id="mokshya-primary">
		<?php
		$mokshya_is_blog_list = !is_singular();
		$mokshya_blog_layout  = get_theme_mod('mokshya_blog_layout', 'grid');
		?>
		<?php if ($mokshya_is_blog_list) : ?>
			<div class="mokshya-blog mokshya-blog-<?php echo esc_attr($mokshya_blog_layout); ?>">
		<?php endif; ?>
		<?php

		if (have_posts()):
			while (have_posts()) : the_post();
				get_template_part('template-parts/content/content');
			endwhile;
		else:
			echo '<p>No content found</p>';
		endif;
		?>
		<?php if ($mokshya_is_blog_list) : ?>
			</div>
		<?php endif; ?>
	</div>
	<?php if (mokshya_display_sidebar()) : ?>
		<?php get_sidebar(); ?>
	<?php endif; ?>
</main>
<?php get_footer(); ?>