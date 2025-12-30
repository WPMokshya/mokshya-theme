<?php
/**
 * Header Layout 3 - Logo Right, Menu Left
 *
 * @package Mokshya
 */

if (!defined('ABSPATH')) {
    exit;
}
?>

<div class="mokshya-header-layout-3">
    <div class="mokshya-container">
        <div class="header-row">
            <div class="header-left">
                <?php mokshya_primary_navigation(); ?>
            </div>
            <div class="header-right">
                <?php mokshya_site_branding(); ?>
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
</div>
