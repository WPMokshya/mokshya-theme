<?php
/**
 * Footer template — handles all layouts from a single file.
 *
 * Column count per layout is defined here; add new layouts by
 * extending $layout_columns and registering the sidebar widgets.
 *
 * @package Mokshya
 */

if (!defined('ABSPATH')) {
    exit;
}

$layout_columns = array(
    'layout-1' => 4,
    'layout-2' => 3,
    'layout-3' => 2,
);

$layout  = mokshya_get_footer_layout();
$columns = isset($layout_columns[$layout]) ? $layout_columns[$layout] : 4;
?>

<footer class="site-footer footer-<?php echo esc_attr($layout); ?>">
    <?php do_action('mokshya_before_footer'); ?>

    <div class="footer-widgets">
        <div class="mokshya-container">
            <div class="footer-widget-area grid-cols-<?php echo esc_attr($columns); ?>">
                <?php for ($i = 1; $i <= $columns; $i++) : ?>
                    <div class="footer-widget-column">
                        <?php
                        $sidebar_id = 'footer-' . $i;
                        if (is_active_sidebar($sidebar_id)) {
                            dynamic_sidebar($sidebar_id);
                        } else {
                            mokshya_footer_column_default($i);
                        }
                        ?>
                    </div>
                <?php endfor; ?>
            </div>
        </div>
    </div>

    <div class="footer-bottom">
        <div class="mokshya-container">
            <div class="footer-bottom-content">
                <div class="copyright">
                    <?php
                    $default_copyright = sprintf(
                        __('© %d %s. All rights reserved.', 'mokshya'),
                        date('Y'),
                        get_bloginfo('name')
                    );
                    echo wp_kses_post(get_theme_mod('mokshya_copyright_text', $default_copyright));
                    ?>
                </div>
                <?php mokshya_social_icons(); ?>
            </div>
        </div>
    </div>

    <?php do_action('mokshya_after_footer'); ?>
</footer>
