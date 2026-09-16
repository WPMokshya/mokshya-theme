<?php
/**
 * Server-side render for the mokshya/team-members block.
 *
 * The block's save() only serializes the InnerBlocks list container, so all
 * wrapper markup (heading, layout/gap/card/shape classes) is regenerated
 * here from attributes on every render.
 *
 * @var array    $attributes Block attributes.
 * @var string   $content    Rendered inner blocks (team member cards), already
 *                            wrapped in the ".team-members-block__list" div
 *                            produced by save().
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$layout       = isset( $attributes['layout'] ) ? $attributes['layout'] : 'grid';
$columns      = isset( $attributes['columns'] ) ? max( 2, min( 4, absint( $attributes['columns'] ) ) ) : 3;
$gap          = isset( $attributes['gap'] ) ? $attributes['gap'] : 'lg';
$show_heading = ! empty( $attributes['showHeading'] );
$heading      = isset( $attributes['heading'] ) ? $attributes['heading'] : '';
$card_style   = isset( $attributes['cardStyle'] ) ? $attributes['cardStyle'] : 'bordered';
$photo_shape  = isset( $attributes['photoShape'] ) ? $attributes['photoShape'] : 'rounded';

$classes = array(
	'team-members-block',
	'team-members-block--layout-' . sanitize_html_class( $layout ),
	'team-members-block--gap-' . sanitize_html_class( $gap ),
	'team-members-block--card-' . sanitize_html_class( $card_style ),
	'team-members-block--shape-' . sanitize_html_class( $photo_shape ),
);

$wrapper_attributes = get_block_wrapper_attributes(
	array(
		'class' => implode( ' ', $classes ),
		'style' => '--tm-columns:' . $columns . ';',
	)
);
?>
<div <?php echo $wrapper_attributes; // phpcs:ignore WordPress.Security.EscapeOutput ?>>
	<?php if ( $show_heading && $heading ) : ?>
		<h2 class="team-members-block__heading"><?php echo wp_kses_post( $heading ); ?></h2>
	<?php endif; ?>
	<?php echo $content; // phpcs:ignore WordPress.Security.EscapeOutput ?>
</div>
