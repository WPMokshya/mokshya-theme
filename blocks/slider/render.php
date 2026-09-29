<?php
/**
 * Server-side render for the mokshya/slider block.
 *
 * Wraps the slider's InnerBlocks (Featured Post and/or Slider Slide blocks)
 * with the carousel chrome (arrows, pagination, thumbnail strip) and
 * translates block attributes into sanitized data-* attributes that
 * view.js reads to drive the front-end behaviour.
 *
 * @var array    $attributes Block attributes.
 * @var string   $content    Default (unused) block content.
 * @var WP_Block $block      Block instance; used to render inner blocks individually.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$allowed_styles      = array( 'full-width', 'card-peek', 'thumbnail-nav' );
$allowed_gaps        = array( 'xs', 'sm', 'md', 'lg', 'xl', '2xl' );
$allowed_arrow_pos    = array( 'inside', 'outside' );
$allowed_pagination   = array( 'dots', 'numbered', 'progress' );

$style              = isset( $attributes['style'] ) && in_array( $attributes['style'], $allowed_styles, true ) ? $attributes['style'] : 'full-width';
$arrows_enabled     = ! empty( $attributes['arrowsEnabled'] );
$arrows_position    = isset( $attributes['arrowsPosition'] ) && in_array( $attributes['arrowsPosition'], $allowed_arrow_pos, true ) ? $attributes['arrowsPosition'] : 'inside';
$pagination_enabled = ! empty( $attributes['paginationEnabled'] );
$pagination_style   = isset( $attributes['paginationStyle'] ) && in_array( $attributes['paginationStyle'], $allowed_pagination, true ) ? $attributes['paginationStyle'] : 'dots';
$autoplay_enabled   = ! empty( $attributes['autoplayEnabled'] );
$autoplay_interval  = isset( $attributes['autoplayInterval'] ) ? min( 30, max( 2, absint( $attributes['autoplayInterval'] ) ) ) : 5;
$slides_per_view    = isset( $attributes['slidesPerView'] ) ? min( 3, max( 1, absint( $attributes['slidesPerView'] ) ) ) : 1;
$gap                = isset( $attributes['gap'] ) && in_array( $attributes['gap'], $allowed_gaps, true ) ? $attributes['gap'] : 'md';
$thumbnails_enabled = ! empty( $attributes['thumbnailsEnabled'] ) && 'thumbnail-nav' === $style;

$inner_blocks = isset( $block->parsed_block['innerBlocks'] ) ? $block->parsed_block['innerBlocks'] : array();
$slide_count  = count( $inner_blocks );

$wrapper_classes = array(
	'slider-block',
	'slider-block--style-' . sanitize_html_class( $style ),
	'slider-block--gap-' . sanitize_html_class( $gap ),
);

if ( $arrows_enabled ) {
	$wrapper_classes[] = 'slider-block--arrows-' . sanitize_html_class( $arrows_position );
}

$wrapper_data = array(
	'data-style'             => $style,
	'data-arrows'            => $arrows_enabled ? 'true' : 'false',
	'data-arrows-position'   => $arrows_position,
	'data-pagination'        => $pagination_enabled ? 'true' : 'false',
	'data-pagination-style'  => $pagination_style,
	'data-autoplay'          => $autoplay_enabled ? 'true' : 'false',
	'data-autoplay-interval' => $autoplay_interval,
	'data-slides-per-view'   => $slides_per_view,
	'data-thumbnails'        => $thumbnails_enabled ? 'true' : 'false',
);

$wrapper_attributes = get_block_wrapper_attributes(
	array(
		'class' => implode( ' ', $wrapper_classes ),
		'style' => '--sl-slides-per-view:' . $slides_per_view . ';',
	)
);

foreach ( $wrapper_data as $data_key => $data_value ) {
	$wrapper_attributes .= ' ' . esc_attr( $data_key ) . '="' . esc_attr( $data_value ) . '"';
}

if ( 0 === $slide_count ) {
	?>
	<div <?php echo $wrapper_attributes; // phpcs:ignore WordPress.Security.EscapeOutput ?>>
		<p class="slider-block__placeholder"><?php esc_html_e( 'Add a Featured Post or Slider Slide block to build your slider.', 'mokshya' ); ?></p>
	</div>
	<?php
	return;
}

$slides_html = '';
foreach ( $inner_blocks as $index => $parsed_inner_block ) {
	$inner_block_instance = new WP_Block( $parsed_inner_block, array( 'mokshya/sliderStyle' => $style ) );
	$slide_content         = $inner_block_instance->render();

	/* translators: 1: slide number, 2: total number of slides. */
	$slide_label = sprintf( __( 'Slide %1$d of %2$d', 'mokshya' ), $index + 1, $slide_count );

	$slides_html .= '<div class="slider-block__slide" role="group" aria-roledescription="slide" aria-label="' . esc_attr( $slide_label ) . '" data-slide-index="' . esc_attr( $index ) . '">' . $slide_content . '</div>';
}
?>
<div <?php echo $wrapper_attributes; // phpcs:ignore WordPress.Security.EscapeOutput ?>>
	<div class="slider-block__viewport">
		<div class="slider-block__track"><?php echo $slides_html; // phpcs:ignore WordPress.Security.EscapeOutput ?></div>

		<?php if ( $arrows_enabled ) : ?>
			<button type="button" class="slider-block__arrow slider-block__arrow--prev" aria-label="<?php esc_attr_e( 'Previous slide', 'mokshya' ); ?>">
				<span class="slider-block__arrow-icon" aria-hidden="true">&#8249;</span>
			</button>
			<button type="button" class="slider-block__arrow slider-block__arrow--next" aria-label="<?php esc_attr_e( 'Next slide', 'mokshya' ); ?>">
				<span class="slider-block__arrow-icon" aria-hidden="true">&#8250;</span>
			</button>
		<?php endif; ?>

		<?php if ( $autoplay_enabled ) : ?>
			<div class="slider-block__autoplay-indicator" aria-hidden="true">
				<svg class="slider-block__autoplay-ring" viewBox="0 0 32 32" width="28" height="28">
					<circle class="slider-block__autoplay-ring-track" cx="16" cy="16" r="13"></circle>
					<circle class="slider-block__autoplay-ring-fill" cx="16" cy="16" r="13"></circle>
				</svg>
			</div>
		<?php endif; ?>
	</div>

	<?php if ( $pagination_enabled ) : ?>
		<div class="slider-block__pagination slider-block__pagination--<?php echo esc_attr( $pagination_style ); ?>" role="tablist" aria-label="<?php esc_attr_e( 'Slides', 'mokshya' ); ?>"></div>
	<?php endif; ?>

	<?php if ( $thumbnails_enabled ) : ?>
		<div class="slider-block__thumbnails" role="tablist" aria-label="<?php esc_attr_e( 'Choose slide', 'mokshya' ); ?>"></div>
	<?php endif; ?>
</div>
