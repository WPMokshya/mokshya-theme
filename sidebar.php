<aside class="secondary" id="secondary" class="widget-area">
    <?php if (is_active_sidebar('right-sidebar')): ?>
        <?php dynamic_sidebar('right-sidebar'); ?>
        <?php else: ?>
            <p><?php _e('No widgets added yet, please add some widgets','my-theme') ?></p>
        <?php endif;?>
</aside>