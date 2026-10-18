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
<a class="skip-link" href="#primary"><?php esc_html_e('Skip to content', 'mokshya'); ?></a>

<main class="site-content blank-content" id="primary" tabindex="-1">
    <?php
    while (have_posts()) :
        the_post();
        the_content();
    endwhile;
    ?>
</main>

<?php wp_footer(); ?>
</body>
</html>
