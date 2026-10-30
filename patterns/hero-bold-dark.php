<?php

/**
 * Title: Hero - Bold Dark
 * Slug: mokshya/hero-bold-dark
 * Categories: mokshya-hero, banner
 * Description: A full-screen dark hero with a centered headline, supporting text and two call-to-action buttons.
 * Viewport Width: 1400
 * Block Types: core/post-content
 *
 * @package Mokshya
 */

if (! defined('ABSPATH')) {
	exit;
}
?>
<!-- wp:cover {"overlayColor":"contrast","dimRatio":100,"minHeight":100,"minHeightUnit":"vh","isDark":true,"align":"full","layout":{"type":"constrained"}} -->
<div class="wp-block-cover alignfull" style="min-height:100vh"><span aria-hidden="true" class="wp-block-cover__background has-contrast-background-color has-background-dim-100 has-background-dim"></span><div class="wp-block-cover__inner-container"><!-- wp:heading {"textAlign":"center","level":1} -->
<h1 class="wp-block-heading has-text-align-center"><?php echo esc_html__( 'Build Something Amazing', 'mokshya' ); ?></h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"align":"center","fontSize":"large"} -->
<p class="has-text-align-center has-large-font-size"><?php echo esc_html__( 'A bold, full-screen hero to make a strong first impression on any landing page.', 'mokshya' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:buttons {"layout":{"type":"flex","justifyContent":"center"}} -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button"><?php echo esc_html__( 'Get Started', 'mokshya' ); ?></a></div>
<!-- /wp:button -->

<!-- wp:button {"className":"is-style-outline"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button"><?php echo esc_html__( 'Learn More', 'mokshya' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div></div>
<!-- /wp:cover -->
