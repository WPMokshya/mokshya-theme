<?php
/**
 * Server-side render for the mokshya/stats-counter block.
 *
 * @var array $attributes Block attributes.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$stats = isset( $attributes['stats'] ) && is_array( $attributes['stats'] ) ? $attributes['stats'] : array();
$layout = isset( $attributes['layout'] ) && 'minimal' === $attributes['layout'] ? 'minimal' : 'boxed';
$padding_top    = isset( $attributes['paddingTop'] ) ? max( 0, min( 160, absint( $attributes['paddingTop'] ) ) ) : 48;
$padding_bottom = isset( $attributes['paddingBottom'] ) ? max( 0, min( 160, absint( $attributes['paddingBottom'] ) ) ) : 48;
$wrapper_attributes = get_block_wrapper_attributes(
	array(
		'class' => 'stats-counter-block stats-counter-block--' . $layout,
		'style' => '--stats-counter-padding-top: ' . $padding_top . 'px; --stats-counter-padding-bottom: ' . $padding_bottom . 'px;',
	)
);
?>
<div <?php echo $wrapper_attributes; // phpcs:ignore WordPress.Security.EscapeOutput ?>>
	<?php foreach ( $stats as $stat ) :
		$value       = isset( $stat['value'] ) ? trim( $stat['value'] ) : '';
		$suffix      = isset( $stat['suffix'] ) ? trim( $stat['suffix'] ) : '';
		$label       = isset( $stat['label'] ) ? trim( $stat['label'] ) : '';
		$description = isset( $stat['description'] ) ? trim( $stat['description'] ) : '';
	?>
		<article class="stats-counter-block__item">
			<?php if ( $value || $suffix ) : ?><p class="stats-counter-block__value"><span><?php echo esc_html( $value ); ?></span><?php echo esc_html( $suffix ); ?></p><?php endif; ?>
			<?php if ( $label ) : ?><h2 class="stats-counter-block__label"><?php echo esc_html( $label ); ?></h2><?php endif; ?>
			<?php if ( $description ) : ?><p class="stats-counter-block__description"><?php echo esc_html( $description ); ?></p><?php endif; ?>
		</article>
	<?php endforeach; ?>
</div>
