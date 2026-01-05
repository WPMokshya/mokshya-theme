<?php
/**
 * Footer Layout 1 - 4 Columns
 *
 * @package Mokshya
 */

if (!defined('ABSPATH')) {
    exit;
}
?>

<footer class="site-footer footer-layout-1">
    <?php do_action('mokshya_before_footer'); ?>
    
    <?php if (is_active_sidebar('footer-1') || is_active_sidebar('footer-2') || is_active_sidebar('footer-3') || is_active_sidebar('footer-4')) : ?>
        <div class="footer-widgets">
            <div class="mokshya-container">
                <div class="footer-widget-area">
                    <div class="footer-widget-column">
                        <?php dynamic_sidebar('footer-1'); ?>
                    </div>
                    <div class="footer-widget-column">
                        <?php dynamic_sidebar('footer-2'); ?>
                    </div>
                    <div class="footer-widget-column">
                        <?php dynamic_sidebar('footer-3'); ?>
                    </div>
                    <div class="footer-widget-column">
                        <?php dynamic_sidebar('footer-4'); ?>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>
    
    <div class="footer-bottom">
        <div class="mokshya-container">
            <div class="footer-bottom-content">
                <div class="copyright">
                    <?php echo wp_kses_post(get_theme_mod('mokshya_copyright_text', sprintf(__('© %d %s. All rights reserved.', 'mokshya'), date('Y'), get_bloginfo('name')))); ?>
                </div>
                <?php mokshya_social_icons(); ?>
            </div>
        </div>
    </div>
    
    <?php do_action('mokshya_after_footer'); ?>
</footer>
