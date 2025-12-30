<?php
/**
 * Template Name: Blank (Page Builder)
 * Description: Blank template for page builders like Elementor
 *
 * @package Mokshya
 */
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php wp_head(); ?>
</head>
<body <?php body_class('mokshya-blank-template'); ?>>
<?php wp_body_open(); ?>

<div class="site-content blank-content">
    <?php
    while (have_posts()) :
        the_post();
        the_content();
    endwhile;
    ?>
</div>

<?php wp_footer(); ?>
</body>
</html>
