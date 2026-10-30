<?php get_header(); ?>

<main id="primary" tabindex="-1">
	<div class="mokshya-primary">
		<header class="page-header">
			<h1 class="page-title">
				<?php
				global $wp_query;
				printf(
					/* translators: 1: number of results, 2: search query. */
					esc_html(_n('%1$s result found for: %2$s', '%1$s results found for: %2$s', (int) $wp_query->found_posts, 'mokshya')),
					esc_html(number_format_i18n($wp_query->found_posts)),
					esc_html(get_search_query())
				);
				?>
			</h1>
		</header>
		<div class="mokshya-blog mokshya-blog-<?php echo esc_attr(get_theme_mod('mokshya_blog_layout', 'grid')); ?>">
			<?php if (have_posts()) : ?>
				<?php while (have_posts()) : the_post(); ?>
					<?php get_template_part('template-parts/content/content'); ?>
				<?php endwhile; ?>
			<?php else : ?>
				<section class="no-results not-found">
					<h2><?php esc_html_e('Nothing found', 'mokshya'); ?></h2>
					<p><?php esc_html_e('Sorry, but nothing matched your search. Try a different search term.', 'mokshya'); ?></p>
					<?php get_search_form(); ?>
				</section>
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