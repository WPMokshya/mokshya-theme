<!DOCTYPE html>
<html <?php language_attributes(); ?>>
      <head>
          <meta charset="<?php bloginfo('charset'); ?>">
          <meta name="viewport" content="width=device-width, initial-scale=1">
          <?php wp_head(); ?>
      </head>
<body <?php body_class(); ?>>
<header>
    <h1><?php bloginfo('name')?></h1>
    <p><?php bloginfo('description')?></p>
    <?php if (is_active_sidebar('header-sidebar')): ?>
        <?php dynamic_sidebar('header-sidebar'); ?>
        <?php else: ?>
            <p><?php _e('No widgets added yet, please add some widgets','my-theme') ?></p>
        <?php endif;?>
    <nav>
        <?php
            wp_nav_menu(array(
                'theme_location'=>'primary',
            ))
        ?>
    </nav>
</header>
