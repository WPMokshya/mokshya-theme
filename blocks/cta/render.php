<?php
/**
 * Server-side render for the mokshya/cta block.
 *
 * @var array $attributes Block attributes.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$layout = isset( $attributes['layout'] ) ? $attributes['layout'] : 'centered';
if ( ! in_array( $layout, array( 'banner', 'centered', 'split' ), true ) ) {
	$layout = 'centered';
}

$heading      = isset( $attributes['heading'] ) ? $attributes['heading'] : '';
$show_subtext = ! empty( $attributes['showSubtext'] );
$subtext      = isset( $attributes['subtext'] ) ? $attributes['subtext'] : '';

$button_text     = isset( $attributes['buttonText'] ) ? $attributes['buttonText'] : '';
$button_url      = isset( $attributes['buttonUrl'] ) ? $attributes['buttonUrl'] : '';
$button_new_tab  = ! empty( $attributes['buttonNewTab'] );
$button_style    = isset( $attributes['buttonStyle'] ) && 'outline' === $attributes['buttonStyle'] ? 'outline' : 'filled';

$show_secondary        = ! empty( $attributes['showSecondaryButton'] );
$secondary_text        = isset( $attributes['secondaryButtonText'] ) ? $attributes['secondaryButtonText'] : '';
$secondary_url         = isset( $attributes['secondaryButtonUrl'] ) ? $attributes['secondaryButtonUrl'] : '';
$secondary_new_tab     = ! empty( $attributes['secondaryButtonNewTab'] );

$background_style = isset( $attributes['backgroundStyle'] ) ? $attributes['backgroundStyle'] : 'subtle';
if ( ! in_array( $background_style, array( 'surface', 'subtle', 'accent', 'image' ), true ) ) {
	$background_style = 'subtle';
}

$bg_image_url = isset( $attributes['backgroundImageUrl'] ) ? $attributes['backgroundImageUrl'] : '';
$use_scrim    = ! empty( $attributes['useScrim'] );

if ( 'image' === $background_style && ! $bg_image_url ) {
	// No image chosen yet: fall back to a plain background so the block
	// never renders as a solid black box on the front end.
	$background_style = 'subtle';
}

$image_url      = isset( $attributes['imageUrl'] ) ? $attributes['imageUrl'] : '';
$image_alt      = isset( $attributes['imageAlt'] ) ? $attributes['imageAlt'] : '';
$image_position = isset( $attributes['imagePosition'] ) && 'left' === $attributes['imagePosition'] ? 'left' : 'right';

$classes = array(
	'cta-block',
	'cta-block--layout-' . sanitize_html_class( $layout ),
	'cta-block--bg-' . sanitize_html_class( $background_style ),
);

if ( 'split' === $layout ) {
	$classes[] = 'cta-block--image-' . sanitize_html_class( $image_position );
}

$inline_style = '';
if ( 'image' === $background_style && $bg_image_url ) {
	$inline_style = ' style="background-image:url(' . esc_url( $bg_image_url ) . ');"';
}

$wrapper_attributes = get_block_wrapper_attributes( array( 'class' => implode( ' ', $classes ) ) );

/**
 * Renders a single CTA button link. Defined as a local closure (rather
 * than a named function) so this file is safe to include more than once
 * per page when the block is used multiple times.
 */
$render_cta_button = function ( $text, $url, $new_tab, $variant, $style ) {
	if ( ! $text ) {
		return '';
	}

	$classes = array( 'cta-block__button', 'cta-block__button--' . $variant );
	if ( 'primary' === $variant ) {
		$classes[] = 'cta-block__button--' . $style;
	}

	$href        = $url ? $url : '#';
	$target_attr = '';
	if ( $new_tab ) {
		$target_attr = ' target="_blank" rel="noopener noreferrer"';
	}

	return sprintf(
		'<a class="%1$s" href="%2$s"%3$s>%4$s</a>',
		esc_attr( implode( ' ', $classes ) ),
		esc_url( $href ),
		$target_attr, // phpcs:ignore WordPress.Security.EscapeOutput -- static, safe markup built above.
		esc_html( $text )
	);
};

$primary_button_html   = $render_cta_button( $button_text, $button_url, $button_new_tab, 'primary', $button_style );
$secondary_button_html = $show_secondary ? $render_cta_button( $secondary_text, $secondary_url, $secondary_new_tab, 'secondary', $button_style ) : '';

$content_html  = '<div class="cta-block__content">';
if ( $heading ) {
	$content_html .= '<h2 class="cta-block__heading">' . wp_kses_post( $heading ) . '</h2>';
}
if ( $show_subtext && $subtext ) {
	$content_html .= '<p class="cta-block__subtext">' . wp_kses_post( $subtext ) . '</p>';
}
if ( $primary_button_html || $secondary_button_html ) {
	$content_html .= '<div class="cta-block__buttons">' . $primary_button_html . $secondary_button_html . '</div>';
}
$content_html .= '</div>';

$media_html = '';
if ( 'split' === $layout ) {
	if ( $image_url ) {
		$media_html = '<div class="cta-block__media"><img class="cta-block__image" src="' . esc_url( $image_url ) . '" alt="' . esc_attr( $image_alt ) . '" /></div>';
	} else {
		$media_html = '<div class="cta-block__media cta-block__media--placeholder"><p>' . esc_html__( 'Select an image in the block settings.', 'mokshya' ) . '</p></div>';
	}
}
?>
<div <?php echo $wrapper_attributes; // phpcs:ignore WordPress.Security.EscapeOutput ?><?php echo $inline_style; // phpcs:ignore WordPress.Security.EscapeOutput ?>>
	<?php if ( 'image' === $background_style && $use_scrim ) : ?>
		<span class="cta-block__scrim"></span>
	<?php endif; ?>
	<div class="cta-block__inner">
		<?php
		echo $media_html; // phpcs:ignore WordPress.Security.EscapeOutput
		echo $content_html; // phpcs:ignore WordPress.Security.EscapeOutput
		?>
	</div>
</div>
