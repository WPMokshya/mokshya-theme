<?php
/**
 * Server-side render for the mokshya/hero block.
 *
 * @var array $attributes Block attributes.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$heading        = isset( $attributes['heading'] ) ? $attributes['heading'] : '';
$subheading     = isset( $attributes['subheading'] ) ? $attributes['subheading'] : '';
$primary_text   = isset( $attributes['primaryButtonText'] ) ? $attributes['primaryButtonText'] : '';
$primary_url    = isset( $attributes['primaryButtonUrl'] ) ? $attributes['primaryButtonUrl'] : '#';
$secondary_text = isset( $attributes['secondaryButtonText'] ) ? $attributes['secondaryButtonText'] : '';
$secondary_url  = isset( $attributes['secondaryButtonUrl'] ) ? $attributes['secondaryButtonUrl'] : '#';
$bg_url         = isset( $attributes['backgroundImageUrl'] ) ? $attributes['backgroundImageUrl'] : '';
$overlay        = isset( $attributes['overlayOpacity'] ) ? (int) $attributes['overlayOpacity'] : 50;
$dark_mode      = ! empty( $attributes['darkMode'] );
$text_align     = isset( $attributes['textAlign'] ) ? $attributes['textAlign'] : 'center';
$size           = isset( $attributes['size'] ) ? $attributes['size'] : 'large';

$classes = array( 'hero-block', 'hero-block--' . sanitize_html_class( $size ), 'hero-block--align-' . sanitize_html_class( $text_align ) );

if ( $bg_url ) {
	$classes[] = 'hero-block--has-image';
}

if ( $dark_mode ) {
	$classes[] = 'hero-block--dark';
}

$wrapper_attributes = get_block_wrapper_attributes( array( 'class' => implode( ' ', $classes ) ) );

$style_attr = $bg_url ? ' style="background-image:url(' . esc_url( $bg_url ) . ');"' : '';
?>
<div <?php echo $wrapper_attributes; // phpcs:ignore WordPress.Security.EscapeOutput ?><?php echo $style_attr; // phpcs:ignore WordPress.Security.EscapeOutput ?>>
	<?php if ( $bg_url ) : ?>
		<span class="hero-block__overlay" style="opacity:<?php echo esc_attr( $overlay / 100 ); ?>;"></span>
	<?php endif; ?>
	<div class="hero-block__inner">
		<?php if ( $heading ) : ?>
			<h1 class="hero-block__heading"><?php echo wp_kses_post( $heading ); ?></h1>
		<?php endif; ?>
		<?php if ( $subheading ) : ?>
			<p class="hero-block__subheading"><?php echo wp_kses_post( $subheading ); ?></p>
		<?php endif; ?>
		<?php if ( $primary_text || $secondary_text ) : ?>
			<div class="hero-block__buttons">
				<?php if ( $primary_text ) : ?>
					<a class="hero-block__button hero-block__button--primary" href="<?php echo esc_url( $primary_url ); ?>"><?php echo esc_html( $primary_text ); ?></a>
				<?php endif; ?>
				<?php if ( $secondary_text ) : ?>
					<a class="hero-block__button hero-block__button--secondary" href="<?php echo esc_url( $secondary_url ); ?>"><?php echo esc_html( $secondary_text ); ?></a>
				<?php endif; ?>
			</div>
		<?php endif; ?>
	</div>
</div>
