<?php get_header(); ?>

<?php if (is_front_page() && !is_home()) : ?>
    <?php get_template_part('template-parts/hero', 'banner'); ?>
<?php endif; ?>

<main>
	<div class="mokshya-primary" id="mokshya-primary">
		<?php

		if (have_posts()):
			while (have_posts()) : the_post();
				get_template_part('template-parts/content/content');
			endwhile;
		else:
			echo '<p>No content found</p>';
		endif;
		?>
	</div>
	<?php if (mokshya_display_sidebar()) : ?>
		<?php get_sidebar(); ?>
	<?php endif; ?>
</main>
<?php get_footer(); ?>