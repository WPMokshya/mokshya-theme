<?php
/**
 * Block pattern categories.
 *
 * Patterns themselves live in /patterns and are auto-registered by
 * WordPress from their file headers.
 *
 * @package Mokshya
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register custom pattern categories.
 */
function mokshya_register_pattern_categories() {
	register_block_pattern_category(
		'mokshya-hero',
		array( 'label' => __( 'Mokshya Hero', 'mokshya' ) )
	);
}
add_action( 'init', 'mokshya_register_pattern_categories', 5 );
