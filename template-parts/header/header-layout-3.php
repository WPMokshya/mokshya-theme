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
                <?php mokshya_mobile_navigation_toggle(); ?>
            </div>
        </div>
    </div>
</div>
