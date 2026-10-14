<?php
/**
 * Footer template
 *
 * @package Mokshya
 */

if (!defined('ABSPATH')) {
    exit;
}
?>

<footer class="site-footer">
    <?php do_action('mokshya_before_footer'); ?>

    <div class="footer-bottom">
        <div class="mokshya-container">
            <div class="footer-bottom-content">
                <div class="copyright">
                    <?php
                    /* translators: %d is the current year, and %s is the site name. */
                    printf(
                        esc_html__('© %d %s. All rights reserved.', 'mokshya'),
                        esc_html(wp_date('Y')),
                        esc_html(get_bloginfo('name'))
                    );
                    ?>
                </div>
            </div>
        </div>
    </div>

    <?php do_action('mokshya_after_footer'); ?>
</footer>
