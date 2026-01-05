<?php
/**
 * Header Layout 2 - Logo Center, Menu Below
 *
 * @package Mokshya
 */

if (!defined('ABSPATH')) {
    exit;
}
?>

<div class="mokshya-header-layout-2">
    <div class="mokshya-container">
        <div class="header-top">
            <div class="header-center">
                <?php mokshya_site_branding(); ?>
            </div>
        </div>
        <div class="header-bottom">
            <?php mokshya_primary_navigation(); ?>
            <?php if (get_theme_mod('mokshya_header_search', true)) : ?>
                <?php mokshya_search_form(); ?>
            <?php endif; ?>
            <?php if (class_exists('WooCommerce')) : ?>
                <?php mokshya_header_cart(); ?>
            <?php endif; ?>
            <?php mokshya_mobile_navigation_toggle(); ?>
        </div>
    </div>
</div>
