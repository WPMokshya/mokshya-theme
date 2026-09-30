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
	$featured_post_dir = MOKSHYA_THEME_DIR . '/blocks/featured-post';
	$testimonial_dir   = MOKSHYA_THEME_DIR . '/blocks/testimonial';
	$team_members_dir  = MOKSHYA_THEME_DIR . '/blocks/team-members';
	$team_member_dir   = MOKSHYA_THEME_DIR . '/blocks/team-member';
	$stats_counter_dir = MOKSHYA_THEME_DIR . '/blocks/stats-counter';
	$slider_dir        = MOKSHYA_THEME_DIR . '/blocks/slider';
	$slider_slide_dir  = MOKSHYA_THEME_DIR . '/blocks/slider-slide';

	wp_register_script(
		'mokshya-featured-post-editor',
		MOKSHYA_THEME_URI . '/blocks/featured-post/index.js',
		array( 'wp-blocks', 'wp-element', 'wp-block-editor', 'wp-components', 'wp-i18n', 'wp-api-fetch', 'wp-server-side-render' ),
		filemtime( $featured_post_dir . '/index.js' ),
	);
	wp_register_script(
		'mokshya-hero-editor',
		MOKSHYA_THEME_URI . '/blocks/hero-block/index.js',
		array( 'wp-blocks', 'wp-element', 'wp-block-editor', 'wp-components', 'wp-i18n', 'wp-server-side-render' ),
		MOKSHYA_VERSION,
		true
	);
	wp_register_script(
		'mokshya-testimonial-editor',
		MOKSHYA_THEME_URI . '/blocks/testimonial/index.js',
		array( 'wp-blocks', 'wp-element', 'wp-block-editor', 'wp-components', 'wp-i18n', 'wp-server-side-render' ),
		filemtime( $testimonial_dir . '/index.js' ),
		true
	);
	wp_register_script(
		'mokshya-testimonial-view',
		MOKSHYA_THEME_URI . '/blocks/testimonial/view.js',
		array(),
		filemtime( $testimonial_dir . '/view.js' ),
		true
	);
	wp_register_script(
		'mokshya-team-members-editor',
		MOKSHYA_THEME_URI . '/blocks/team-members/index.js',
		array( 'wp-blocks', 'wp-element', 'wp-block-editor', 'wp-components', 'wp-i18n' ),
		filemtime( $team_members_dir . '/index.js' ),
		true
	);
	wp_register_script(
		'mokshya-team-member-editor',
		MOKSHYA_THEME_URI . '/blocks/team-member/index.js',
		array( 'wp-blocks', 'wp-element', 'wp-block-editor', 'wp-components', 'wp-i18n' ),
		filemtime( $team_member_dir . '/index.js' ),
		true
	);
	wp_register_script(
		'mokshya-stats-counter-editor',
		MOKSHYA_THEME_URI . '/blocks/stats-counter/index.js',
		array( 'wp-blocks', 'wp-element', 'wp-block-editor', 'wp-components', 'wp-i18n', 'wp-server-side-render' ),
		filemtime( $stats_counter_dir . '/index.js' ),
		true
	);
	wp_register_script(
		'mokshya-slider-editor',
		MOKSHYA_THEME_URI . '/blocks/slider/index.js',
		array( 'wp-blocks', 'wp-element', 'wp-block-editor', 'wp-components', 'wp-i18n', 'wp-data' ),
		filemtime( $slider_dir . '/index.js' ),
	);
	wp_register_script(
		'mokshya-slider-slide-editor',
		MOKSHYA_THEME_URI . '/blocks/slider-slide/index.js',
		array( 'wp-blocks', 'wp-element', 'wp-block-editor', 'wp-components', 'wp-i18n', 'wp-server-side-render' ),
		filemtime( $slider_slide_dir . '/index.js' ),
	);
	wp_register_script(
		'mokshya-slider-view',
		MOKSHYA_THEME_URI . '/blocks/slider/view.js',
		array(),
		filemtime( $slider_dir . '/view.js' ),
		true
	);

	wp_register_style(
		'mokshya-featured-post-style',
		MOKSHYA_THEME_URI . '/blocks/featured-post/style.css',
		array(),
		filemtime( $featured_post_dir . '/style.css' )
	);
	wp_register_style(
		'mokshya-hero-style',
		MOKSHYA_THEME_URI . '/blocks/hero-block/style.css',
		array(),
		MOKSHYA_VERSION
	);
	wp_register_style(
		'mokshya-testimonial-style',
		MOKSHYA_THEME_URI . '/blocks/testimonial/style.css',
		array(),
		filemtime( $testimonial_dir . '/style.css' )
	);
	wp_register_style(
		'mokshya-team-members-style',
		MOKSHYA_THEME_URI . '/blocks/team-members/style.css',
		array(),
		filemtime( $team_members_dir . '/style.css' )
	);
	wp_register_style(
		'mokshya-team-member-style',
		MOKSHYA_THEME_URI . '/blocks/team-member/style.css',
		array( 'mokshya-team-members-style' ),
		filemtime( $team_member_dir . '/style.css' )
	);
	wp_register_style(
		'mokshya-stats-counter-style',
		MOKSHYA_THEME_URI . '/blocks/stats-counter/style.css',
		array(),
		filemtime( $stats_counter_dir . '/style.css' )
	);
	wp_register_style(
		'mokshya-slider-style',
		MOKSHYA_THEME_URI . '/blocks/slider/style.css',
		array(),
		filemtime( $slider_dir . '/style.css' )
	);
	wp_register_style(
		'mokshya-slider-editor-style',
		MOKSHYA_THEME_URI . '/blocks/slider/editor.css',
		array( 'mokshya-slider-style', 'wp-edit-blocks' ),
		filemtime( $slider_dir . '/editor.css' )
	);
	wp_register_style(
		'mokshya-slider-slide-style',
		MOKSHYA_THEME_URI . '/blocks/slider-slide/style.css',
		array(),
		filemtime( $slider_slide_dir . '/style.css' )
	);

	register_block_type( $featured_post_dir );
	register_block_type( MOKSHYA_THEME_DIR . '/blocks/hero-block' );
	register_block_type( $testimonial_dir );
	register_block_type( $team_members_dir );
	register_block_type( $team_member_dir );
	register_block_type( $stats_counter_dir );
	register_block_type( $slider_dir );
	register_block_type( $slider_slide_dir );
}
add_action( 'init', 'mokshya_register_blocks' );

/**
 * Register a dedicated "Mokshya Blocks" category and pin it to the top of
 * the block inserter so theme blocks are easy to find.
 *
 * @param array $categories Registered block categories.
 * @return array Modified block categories.
 */
function mokshya_register_block_categories( $categories ) {
	return array_merge(
		array(
			array(
				'slug'  => 'mokshya-blocks',
				'title' => __( 'Mokshya Blocks', 'mokshya' ),
				'icon'  => 'star-filled',
			),
		),
		$categories
	);
}
add_filter( 'block_categories_all', 'mokshya_register_block_categories' );

/**
 * Deterministically assign a swatch color to a category term so the same
 * category always renders with the same tag color across the site.
 *
 * @param WP_Term|int $term Category term or term ID.
 * @return string Hex color.
 */
function mokshya_featured_post_category_color( $term ) {
	$palette = array( '#C4622D', '#4A7C59', '#3B6E8F', '#8A5FB0', '#B0533B', '#5C7A99' );

	$term_id = is_object( $term ) ? $term->term_id : absint( $term );

	if ( ! $term_id ) {
		return $palette[0];
	}

	$index = $term_id % count( $palette );

	return $palette[ $index ];
}

/**
 * Estimate reading time for a post based on word count (~200 words/min).
 *
 * @param WP_Post $post Post object.
 * @return string e.g. "4 min read".
 */
function mokshya_featured_post_read_time( $post ) {
	$word_count = str_word_count( wp_strip_all_tags( $post->post_content ) );
	$minutes    = max( 1, (int) ceil( $word_count / 200 ) );

	/* translators: %d: number of minutes. */
	return sprintf( _n( '%d min read', '%d min read', $minutes, 'mokshya' ), $minutes );
}
