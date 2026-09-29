<?php
/**
 * Server-side render for the mokshya/slider-slide block.
 *
 * @var array    $attributes Block attributes.
 * @var string   $content    Block default content.
 * @var WP_Block $block      Block instance, carries context from the parent Slider.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$media_url  = isset( $attributes['mediaUrl'] ) ? $attributes['mediaUrl'] : '';
$media_alt  = isset( $attributes['mediaAlt'] ) ? $attributes['mediaAlt'] : '';
$media_type = isset( $attributes['mediaType'] ) && 'video' === $attributes['mediaType'] ? 'video' : 'image';
$caption    = isset( $attributes['caption'] ) ? $attributes['caption'] : '';
$cta_text   = isset( $attributes['ctaText'] ) ? $attributes['ctaText'] : '';
$cta_url    = isset( $attributes['ctaUrl'] ) ? $attributes['ctaUrl'] : '';

$slider_style = isset( $block->context['mokshya/sliderStyle'] ) ? $block->context['mokshya/sliderStyle'] : 'full-width';
$has_overlay  = ( 'full-width' === $slider_style ) && ( $caption || $cta_text );

$classes = array( 'slider-slide-block' );
if ( $has_overlay ) {
	$classes[] = 'slider-slide-block--overlay';
}
if ( ! $media_url ) {
	$classes[] = 'slider-slide-block--placeholder';
}

$wrapper_attributes = get_block_wrapper_attributes( array( 'class' => implode( ' ', $classes ) ) );
?>
<div <?php echo $wrapper_attributes; // phpcs:ignore WordPress.Security.EscapeOutput ?>>
	<div class="slider-slide-block__media">
		<?php if ( $media_url && 'video' === $media_type ) : ?>
			<video class="slider-slide-block__video" src="<?php echo esc_url( $media_url ); ?>" muted playsinline loop></video>
		<?php elseif ( $media_url ) : ?>
			<img class="slider-slide-block__image" src="<?php echo esc_url( $media_url ); ?>" alt="<?php echo esc_attr( $media_alt ); ?>" />
		<?php else : ?>
			<img class="slider-slide-block__image slider-slide-block__image--placeholder" src="<?php echo esc_url( MOKSHYA_THEME_URI . '/assets/images/image.png' ); ?>" alt="" />
		<?php endif; ?>
	</div>
	<?php if ( $caption || $cta_text ) : ?>
		<div class="slider-slide-block__caption-wrap">
			<?php if ( $caption ) : ?>
				<p class="slider-slide-block__caption"><?php echo wp_kses_post( $caption ); ?></p>
			<?php endif; ?>
			<?php if ( $cta_text ) : ?>
				<a class="slider-slide-block__cta" href="<?php echo esc_url( $cta_url ? $cta_url : '#' ); ?>"><?php echo esc_html( $cta_text ); ?></a>
			<?php endif; ?>
		</div>
	<?php endif; ?>
</div>
