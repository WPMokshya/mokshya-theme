<?php
/**
 * Theme hooks
 *
 * @package Mokshya
 */

if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly
}

/**
 * Header hooks
 */
// Before header
do_action('mokshya_before_header');

// Header top
do_action('mokshya_header_top');

// Header main
do_action('mokshya_header_main');

// Header bottom
do_action('mokshya_header_bottom');

// After header
do_action('mokshya_after_header');

/**
 * Content hooks
 */
// Before content
do_action('mokshya_before_content');

// Content top
do_action('mokshya_content_top');

// Before main content
do_action('mokshya_before_main_content');

// After main content
do_action('mokshya_after_main_content');

// Content bottom
do_action('mokshya_content_bottom');

// After content
do_action('mokshya_after_content');

/**
 * Footer hooks
 */
// Before footer
do_action('mokshya_before_footer');

// Footer top
do_action('mokshya_footer_top');

// Footer widgets
do_action('mokshya_footer_widgets');

// Footer bottom
do_action('mokshya_footer_bottom');

// After footer
do_action('mokshya_after_footer');

/**
 * Sidebar hooks
 */
do_action('mokshya_before_sidebar');
do_action('mokshya_after_sidebar');

/**
 * Entry hooks
 */
do_action('mokshya_before_entry');
do_action('mokshya_entry_top');
do_action('mokshya_entry_content');
do_action('mokshya_entry_bottom');
do_action('mokshya_after_entry');
