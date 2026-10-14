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
            <?php mokshya_mobile_navigation_toggle(); ?>
        </div>
    </div>
</div>
