<?php get_header(); ?>

<main id="primary" tabindex="-1">
	<div class="mokshya-primary">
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
				if (is_singular('post') && (comments_open() || get_comments_number())) :
					comments_template();
				endif;
			endwhile;
		else:
			echo '<p>';
			esc_html_e('No content found', 'mokshya');
			echo '</p>';
		endif;
		?>
		<?php if ($mokshya_is_blog_list) : ?>
			</div>
			<?php the_posts_pagination(array(
				'mid_size'  => 1,
				'prev_text' => esc_html__('Previous', 'mokshya'),
				'next_text' => esc_html__('Next', 'mokshya'),
				'screen_reader_text' => esc_html__('Posts navigation', 'mokshya'),
			)); ?>
		<?php endif; ?>
	</div>
	<?php if (mokshya_display_sidebar()) : ?>
		<?php get_sidebar(); ?>
	<?php endif; ?>
</main>
<?php get_footer(); ?>