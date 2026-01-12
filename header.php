<!DOCTYPE html>
<html <?php language_attributes(); ?>>
      <head>
          <meta charset="<?php bloginfo('charset'); ?>">
          <meta name="viewport" content="width=device-width, initial-scale=1">
          <?php wp_head(); ?>

          <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A==" crossorigin="anonymous" referrerpolicy="no-referrer" />
      </head>
<body <?php body_class(); ?>>
<header>
    <div class="mokshya-top-bar"></div>
    <div class="mokshya-header"> <div class="mokshya-header-main"> 
        <div class="mokshya-container <?php echo esc_attr( get_theme_mod('mokshya_header_layout', 'layout-1') ); ?>"><class class="branding"> <h1><?php bloginfo('name')?></h1>
        <p><?php bloginfo('description')?></p></class>
   
         <?php if (is_active_sidebar('header-sidebar')) : ?>
            <?php dynamic_sidebar('header-sidebar'); ?>
        <?php elseif (is_user_logged_in()) : ?>
            <a href="#"><?php _e('No widgets added yet, please add some widgets', 'my-theme') ?></a>
        <?php endif;?></div>
        
    </div>
   </div>
   <div class="mokshya-header-nav">
    <div class="mokshya-container">
        <div class="mobile-nav"><i class="fa-solid fa-bars"></i></div>   
        <nav>
         <?php
             wp_nav_menu(
                array(
                'theme_location'=>'primary',
                )
            )
            ?>
        </nav>          
    </div>
        
    </div>
  
</header>
