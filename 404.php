<?php get_header(); ?>

<main id="primary" tabindex="-1">
	<div class="mokshya-primary">
		<section class="error-404 not-found">
			<header class="page-header">
				<h1 class="page-title"><?php esc_html_e('Page not found', 'mokshya'); ?></h1>
			</header>
			<div class="page-content">
				<p><?php esc_html_e('The page you are looking for does not exist or may have moved.', 'mokshya'); ?></p>
				<?php get_search_form(); ?>
				<?php
				$recent_posts = get_posts(array(
					'numberposts' => 5,
					'post_status' => 'publish',
				));
				if ($recent_posts) :
					?>
					<h2><?php esc_html_e('Recent posts', 'mokshya'); ?></h2>
					<ul>
						<?php foreach ($recent_posts as $post) : setup_postdata($post); ?>
							<li><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></li>
						<?php endforeach; ?>
					</ul>
					<?php wp_reset_postdata(); ?>
				<?php endif; ?>
			</div>
		</section>
	</div>
	<?php if (mokshya_display_sidebar()) : ?>
		<?php get_sidebar(); ?>
	<?php endif; ?>
</main>
<?php get_footer(); ?>