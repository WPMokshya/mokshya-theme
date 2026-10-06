<!DOCTYPE html>
<html <?php language_attributes(); ?>>
	<head>
		<meta charset="<?php bloginfo('charset'); ?>">
		<meta name="viewport" content="width=device-width, initial-scale=1">
		<?php wp_head(); ?>

	</head>
<body <?php body_class(); ?>>
<header class="mokshya-header <?php echo esc_attr( get_theme_mod('mokshya_header_layout', 'layout-1') ); ?>">
  <?php mokshya_display_header(); ?>
</header>
