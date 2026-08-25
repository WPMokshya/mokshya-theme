<?php
/**
 * Custom block registration.
 *
 * @package Mokshya
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register theme blocks.
 */
function mokshya_register_blocks() {
	wp_register_script(
		'mokshya-hero-editor',
		MOKSHYA_THEME_URI . '/blocks/hero-block/index.js',
		array( 'wp-blocks', 'wp-element', 'wp-block-editor', 'wp-components', 'wp-i18n', 'wp-server-side-render' ),
		MOKSHYA_VERSION,
		true
	);

	wp_register_style(
		'mokshya-hero-style',
		MOKSHYA_THEME_URI . '/blocks/hero-block/style.css',
		array(),
		MOKSHYA_VERSION
	);

	register_block_type( MOKSHYA_THEME_DIR . '/blocks/hero-block' );
}
add_action( 'init', 'mokshya_register_blocks' );
