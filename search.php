<?php get_header(); ?>

<main id="primary" tabindex="-1">
	<div class="mokshya-primary">
		<header class="page-header">
			<h1 class="page-title">
				<?php printf(esc_html__('Search results for: %s', 'mokshya'), '<span>' . esc_html(get_search_query()) . '</span>'); ?>
			</h1>
		</header>
		<div class="mokshya-blog mokshya-blog-<?php echo esc_attr(get_theme_mod('mokshya_blog_layout', 'grid')); ?>">
			<?php if (have_posts()) : ?>
				<?php while (have_posts()) : the_post(); ?>
					<?php get_template_part('template-parts/content/content'); ?>
				<?php endwhile; ?>
			<?php else : ?>
				<p><?php esc_html_e('No content found', 'mokshya'); ?></p>
			<?php endif; ?>
		</div>
		<?php the_posts_pagination(array(
			'mid_size' => 1,
			'prev_text' => esc_html__('Previous', 'mokshya'),
			'next_text' => esc_html__('Next', 'mokshya'),
			'screen_reader_text' => esc_html__('Posts navigation', 'mokshya'),
		)); ?>
	</div>
	<?php if (mokshya_display_sidebar()) : ?>
		<?php get_sidebar(); ?>
	<?php endif; ?>
</main>
<?php get_footer(); ?>