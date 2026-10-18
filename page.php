<?php get_header(); ?>

<main id="primary" tabindex="-1">
	<div class="mokshya-primary">
		<?php
		while (have_posts()) :
			the_post();
			get_template_part('template-parts/content/content', 'page');

			if (comments_open() || get_comments_number()) :
				comments_template();
			endif;
		endwhile;
		?>
	</div>
	<?php if (mokshya_display_sidebar()) : ?>
		<?php get_sidebar(); ?>
	<?php endif; ?>
</main>
<?php get_footer(); ?>
