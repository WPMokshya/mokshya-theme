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
				$mokshya_recent_posts = get_posts(array(
					'numberposts' => 5,
					'post_status' => 'publish',
				));
				if ($mokshya_recent_posts) :
					?>
					<h2><?php esc_html_e('Recent posts', 'mokshya'); ?></h2>
					<ul>
						<?php foreach ($mokshya_recent_posts as $mokshya_recent_post) : ?>
							<li><a href="<?php echo esc_url(get_permalink($mokshya_recent_post)); ?>"><?php echo esc_html(get_the_title($mokshya_recent_post)); ?></a></li>
						<?php endforeach; ?>
					</ul>
				<?php endif; ?>
			</div>
		</section>
	</div>
	<?php if (mokshya_display_sidebar()) : ?>
		<?php get_sidebar(); ?>
	<?php endif; ?>
</main>
<?php get_footer(); ?>