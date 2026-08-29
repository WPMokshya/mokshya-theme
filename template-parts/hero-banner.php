<?php
/**
 * Hero Banner Template Part
 */

// Only show if enabled and on selected pages
$show_hero = get_theme_mod( 'hero_enable', true );
if ( ! $show_hero || is_404() ) return;

$title    = get_theme_mod( 'hero_title', get_bloginfo( 'name' ) );
$subtitle = get_theme_mod( 'hero_subtitle', __( 'Your tagline goes here', 'mokshya' ) );
$btn_text = get_theme_mod( 'hero_btn_text', __( 'Get Started', 'mokshya' ) );
$btn_url  = get_theme_mod( 'hero_btn_url', '#' );
$bg_image = get_theme_mod( 'hero_bg_image', get_template_directory_uri() . '/assets/images/hero-default.jpg' );
$layout   = get_theme_mod( 'hero_layout', 'center' ); // center | left | right
?>

<section class="hero-banner hero-layout-<?php echo esc_attr( $layout ); ?>"
    style="background-image: url('<?php echo esc_url( $bg_image ); ?>');">

    <div class="hero-overlay"></div>

    <div class="container hero-content">
        <?php if ( $title ) : ?>
            <h1 class="hero-title"><?php echo esc_html( $title ); ?></h1>
        <?php endif; ?>

        <?php if ( $subtitle ) : ?>
            <p class="hero-subtitle"><?php echo esc_html( $subtitle ); ?></p>
        <?php endif; ?>

        <?php if ( $btn_text && $btn_url ) : ?>
            <a href="<?php echo esc_url( $btn_url ); ?>" class="hero-btn">
                <?php echo esc_html( $btn_text ); ?>
            </a>
        <?php endif; ?>
    </div>
</section>