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

    <?php if (is_active_sidebar('footer-1') || is_active_sidebar('footer-2') || is_active_sidebar('footer-3')) : ?>
        <div class="footer-widgets">
            <div class="mokshya-container footer-widgets-grid">
                <?php for ($index = 1; $index <= 3; $index++) : ?>
                    <?php if (is_active_sidebar('footer-' . $index)) : ?>
                        <div class="footer-widget-column">
                            <?php dynamic_sidebar('footer-' . $index); ?>
                        </div>
                    <?php endif; ?>
                <?php endfor; ?>
            </div>
        </div>
    <?php endif; ?>

    <?php if (has_nav_menu('footer') || has_nav_menu('social')) : ?>
        <div class="footer-navigation">
            <div class="mokshya-container footer-navigation-content">
                <?php if (has_nav_menu('footer')) : ?>
                    <nav class="footer-menu" aria-label="<?php esc_attr_e('Footer Menu', 'mokshya'); ?>">
                        <?php wp_nav_menu(array('theme_location' => 'footer', 'menu_class' => 'footer-menu-list', 'container' => false)); ?>
                    </nav>
                <?php endif; ?>
                <?php if (has_nav_menu('social')) : ?>
                    <nav class="social-menu" aria-label="<?php esc_attr_e('Social Links', 'mokshya'); ?>">
                        <?php wp_nav_menu(array('theme_location' => 'social', 'menu_class' => 'social-menu-list', 'container' => false, 'walker' => new Mokshya_Social_Walker())); ?>
                    </nav>
                <?php endif; ?>
            </div>
        </div>
    <?php endif; ?>

    <div class="footer-bottom">
        <div class="mokshya-container">
            <div class="footer-bottom-content">
                <div class="copyright">
                    <span><?php esc_html_e('Proudly powered by WordPress', 'mokshya'); ?></span>
                    <span aria-hidden="true">|</span>
                    <span><?php esc_html_e('Theme: Mokshya by', 'mokshya'); ?> <a href="<?php echo esc_url(wp_get_theme()->get('AuthorURI')); ?>"><?php echo esc_html(wp_get_theme()->get('Author')); ?></a></span>
                </div>
            </div>
        </div>
    </div>

    <?php do_action('mokshya_after_footer'); ?>
</footer>
