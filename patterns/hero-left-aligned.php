<?php
/**
 * Title: Hero - Left Aligned
 * Slug: mokshya/hero-left-aligned
 * Categories: mokshya-hero, banner
 * Description: A large hero with left-aligned content and two call-to-action buttons, well suited for wide layouts.
 * Viewport Width: 1400
 * Block Types: core/post-content
 *
 * @package Mokshya
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<!-- wp:cover {"overlayColor":"base","dimRatio":100,"minHeight":70,"minHeightUnit":"vh","isDark":false,"align":"wide","layout":{"type":"constrained"}} -->
<div class="wp-block-cover alignwide is-light" style="min-height:70vh"><span aria-hidden="true" class="wp-block-cover__background has-base-background-color has-background-dim-100 has-background-dim"></span><div class="wp-block-cover__inner-container"><!-- wp:heading {"level":1} -->
<h1 class="wp-block-heading"><?php echo esc_html__( 'Grow Your Business With Confidence', 'mokshya' ); ?></h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"fontSize":"large"} -->
<p class="has-large-font-size"><?php echo esc_html__( 'Left-aligned hero content works well for pages with a strong directional flow, like landing pages with a form or image alongside.', 'mokshya' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:buttons {"layout":{"type":"flex","justifyContent":"left"}} -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button"><?php echo esc_html__( 'Get Started', 'mokshya' ); ?></a></div>
<!-- /wp:button -->

<!-- wp:button {"className":"is-style-outline"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button"><?php echo esc_html__( 'Contact Sales', 'mokshya' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div></div>
<!-- /wp:cover -->
