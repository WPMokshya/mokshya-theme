<?php
/**
 * Server-side render for the mokshya/testimonial block.
 *
 * @var array $attributes Block attributes.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$text_align = isset( $attributes['textAlign'] ) ? $attributes['textAlign'] : 'center';
$title      = isset( $attributes['title'] ) ? trim( $attributes['title'] ) : '';
$description = isset( $attributes['description'] ) ? trim( $attributes['description'] ) : '';
$number_to_show = isset( $attributes['numberToShow'] ) ? min( 4, max( 1, absint( $attributes['numberToShow'] ) ) ) : 1;

$testimonials = isset( $attributes['testimonials'] ) && is_array( $attributes['testimonials'] ) ? $attributes['testimonials'] : array();

// Keep testimonials created before the slider settings were introduced renderable.
if ( empty( $testimonials ) ) {
	$testimonials[] = array(
		'quote'      => isset( $attributes['quote'] ) ? $attributes['quote'] : '',
		'authorName' => isset( $attributes['authorName'] ) ? $attributes['authorName'] : '',
		'authorRole' => isset( $attributes['authorRole'] ) ? $attributes['authorRole'] : '',
		'imageUrl'   => isset( $attributes['imageUrl'] ) ? $attributes['imageUrl'] : '',
		'rating'     => isset( $attributes['rating'] ) ? $attributes['rating'] : 5,
	);
}

$number_to_show = min( $number_to_show, count( $testimonials ) );

if ( ! in_array( $text_align, array( 'left', 'center', 'right' ), true ) ) {
	$text_align = 'center';
}

$wrapper_attributes = get_block_wrapper_attributes(
	array(
		'class'       => 'testimonial-block testimonial-block--align-' . $text_align,
		'data-slides' => count( $testimonials ),
		'style'       => '--testimonial-visible: ' . $number_to_show . ';',
	)
);
?>
<div <?php echo $wrapper_attributes; // phpcs:ignore WordPress.Security.EscapeOutput ?>>
	<?php if ( $title || $description ) : ?>
		<header class="testimonial-block__header">
			<?php if ( $title ) : ?><h2 class="testimonial-block__title"><?php echo esc_html( $title ); ?></h2><?php endif; ?>
			<?php if ( $description ) : ?><div class="testimonial-block__description"><?php echo wpautop( wp_kses_post( $description ) ); ?></div><?php endif; ?>
		</header>
	<?php endif; ?>
	<div class="testimonial-block__viewport">
		<div class="testimonial-block__track">
			<?php foreach ( $testimonials as $index => $testimonial ) :
				$quote     = isset( $testimonial['quote'] ) ? trim( $testimonial['quote'] ) : '';
				$author    = isset( $testimonial['authorName'] ) ? trim( $testimonial['authorName'] ) : '';
				$role      = isset( $testimonial['authorRole'] ) ? trim( $testimonial['authorRole'] ) : '';
				$image_url = isset( $testimonial['imageUrl'] ) ? $testimonial['imageUrl'] : '';
				$rating    = isset( $testimonial['rating'] ) ? min( 5, max( 0, absint( $testimonial['rating'] ) ) ) : 5;
			?>
			<figure class="testimonial-block__slide" data-slide-index="<?php echo esc_attr( $index ); ?>">
				<span class="testimonial-block__mark" aria-hidden="true">&ldquo;</span>
				<blockquote class="testimonial-block__quote"><?php echo wpautop( wp_kses_post( $quote ) ); ?></blockquote>
				<?php if ( $rating ) : ?>
					<div class="testimonial-block__rating" aria-label="<?php echo esc_attr( sprintf( __( '%d out of 5 stars', 'mokshya' ), $rating ) ); ?>"><?php echo wp_kses_post( str_repeat( '&#9733;', $rating ) ); ?></div>
				<?php endif; ?>
				<figcaption class="testimonial-block__author">
					<?php if ( $image_url ) : ?><img class="testimonial-block__avatar" src="<?php echo esc_url( $image_url ); ?>" alt="<?php echo esc_attr( $author ); ?>" /><?php endif; ?>
					<span class="testimonial-block__details">
						<?php if ( $author ) : ?><strong class="testimonial-block__name"><?php echo esc_html( $author ); ?></strong><?php endif; ?>
						<?php if ( $role ) : ?><span class="testimonial-block__role"><?php echo esc_html( $role ); ?></span><?php endif; ?>
					</span>
				</figcaption>
			</figure>
			<?php endforeach; ?>
		</div>
	</div>
	<?php if ( count( $testimonials ) > 1 ) : ?>
		<div class="testimonial-block__controls" aria-label="<?php esc_attr_e( 'Testimonial slider controls', 'mokshya' ); ?>">
			<button type="button" class="testimonial-block__button testimonial-block__button--previous" aria-label="<?php esc_attr_e( 'Previous testimonial', 'mokshya' ); ?>">&#8592;</button>
			<div class="testimonial-block__dots">
				<?php foreach ( $testimonials as $index => $testimonial ) : ?><button type="button" class="testimonial-block__dot<?php echo 0 === $index ? ' is-active' : ''; ?>" data-slide-to="<?php echo esc_attr( $index ); ?>" aria-label="<?php echo esc_attr( sprintf( __( 'Show testimonial %d', 'mokshya' ), $index + 1 ) ); ?>"></button><?php endforeach; ?>
			</div>
			<button type="button" class="testimonial-block__button testimonial-block__button--next" aria-label="<?php esc_attr_e( 'Next testimonial', 'mokshya' ); ?>">&#8594;</button>
		</div>
	<?php endif; ?>
</div>
