<?php
/**
 * Server-side render for the mokshya/featured-post block.
 *
 * Queries the site's posts and renders each as a card in a grid (or a
 * stacked list for the Image Left layout), using the selected layout:
 * image-top, image-left, or text-only.
 *
 * @var array $attributes Block attributes.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$posts_to_show = isset( $attributes['postsToShow'] ) ? max( 1, absint( $attributes['postsToShow'] ) ) : 4;
$category_id   = isset( $attributes['categoryId'] ) ? absint( $attributes['categoryId'] ) : 0;
$author_id     = isset( $attributes['authorId'] ) ? absint( $attributes['authorId'] ) : 0;

$layout = isset( $attributes['layout'] ) ? $attributes['layout'] : 'image-top';
if ( ! in_array( $layout, array( 'image-top', 'image-left', 'text-only' ), true ) ) {
	$layout = 'image-top';
}

$show_category      = ! empty( $attributes['showCategory'] );
$show_excerpt        = ! empty( $attributes['showExcerpt'] );
$show_date           = ! empty( $attributes['showDate'] );
$show_author         = ! empty( $attributes['showAuthor'] );
$show_author_avatar  = ! empty( $attributes['showAuthorAvatar'] );
$show_read_time      = ! empty( $attributes['showReadTime'] );
$read_time_override  = isset( $attributes['readTimeOverride'] ) ? trim( wp_strip_all_tags( $attributes['readTimeOverride'] ) ) : '';
$feature_first_post  = ! empty( $attributes['featureFirstPost'] );

$show_media = ( 'text-only' !== $layout );

$wrapper_attributes = get_block_wrapper_attributes(
	array( 'class' => 'featured-post-block featured-post-block--' . sanitize_html_class( $layout ) )
);

$query_args = array(
	'post_type'           => 'post',
	'post_status'         => 'publish',
	'posts_per_page'      => $posts_to_show,
	'ignore_sticky_posts' => true,
	'orderby'             => 'date',
	'order'               => 'DESC',
	'no_found_rows'       => true,
);

if ( $category_id ) {
	$query_args['cat'] = $category_id;
}

if ( $author_id ) {
	$query_args['author'] = $author_id;
}

$featured_query = new WP_Query( $query_args );

if ( ! $featured_query->have_posts() ) {
	?>
	<div <?php echo $wrapper_attributes; // phpcs:ignore WordPress.Security.EscapeOutput ?>>
		<p class="featured-post-block__placeholder"><?php esc_html_e( 'No posts found for the selected filters.', 'mokshya' ); ?></p>
	</div>
	<?php
	return;
}

/**
 * Renders a single post card. Defined as a local closure (rather than a
 * named function) so this file is safe to include more than once per page.
 */
$render_featured_post_card = function ( $card_post, $is_featured = false ) use ( $show_media, $show_category, $show_excerpt, $show_date, $show_author, $show_author_avatar, $show_read_time, $read_time_override ) {
	$permalink    = get_permalink( $card_post );
	$thumbnail_id = get_post_thumbnail_id( $card_post );
	$has_image    = (bool) $thumbnail_id;

	$title = get_the_title( $card_post );

	$excerpt = $show_excerpt ? wp_strip_all_tags( get_the_excerpt( $card_post ) ) : '';

	$categories     = $show_category ? get_the_category( $card_post->ID ) : array();
	$primary_term   = ! empty( $categories ) ? $categories[0] : null;
	$category_text  = $primary_term ? $primary_term->name : '';
	$category_color = mokshya_featured_post_category_color( $primary_term );

	$date_text = $show_date ? get_the_date( '', $card_post ) : '';

	$author_id_field = $card_post->post_author;
	$author_name     = $show_author ? get_the_author_meta( 'display_name', $author_id_field ) : '';
	$author_avatar   = $show_author && $show_author_avatar
		? get_avatar( $author_id_field, 40, '', $author_name, array( 'class' => 'featured-post-block__avatar' ) )
		: '';

	$read_time_text = '';
	if ( $show_read_time ) {
		$read_time_text = $read_time_override ? $read_time_override : mokshya_featured_post_read_time( $card_post );
	}

	$media_html = '';
	if ( $show_media ) {
		if ( $has_image ) {
			$image_html = get_the_post_thumbnail(
				$card_post,
				'mokshya-thumbnail',
				array(
					'class' => 'featured-post-block__image',
					'alt'   => esc_attr( wp_strip_all_tags( $title ) ),
				)
			);
		} else {
			$image_html = '<img class="featured-post-block__image featured-post-block__image--placeholder" src="' . esc_url( MOKSHYA_THEME_URI . '/assets/images/image.png' ) . '" alt="" />';
		}
		$media_html = '<div class="featured-post-block__media">' . $image_html . '</div>';
	}

	$content_html = '<div class="featured-post-block__content">';
	if ( $show_category && $category_text ) {
		$content_html .= '<span class="featured-post-block__category" style="--featured-post-category-color: ' . esc_attr( $category_color ) . ';"><span class="featured-post-block__category-dot"></span>' . esc_html( $category_text ) . '</span>';
	}
	$content_html .= '<h3 class="featured-post-block__title">' . esc_html( $title ) . '</h3>';
	if ( $show_excerpt && $excerpt ) {
		$content_html .= '<p class="featured-post-block__excerpt">' . esc_html( $excerpt ) . '</p>';
	}
	if ( ( $show_date && $date_text ) || ( $show_author && $author_name ) || ( $show_read_time && $read_time_text ) ) {
		$content_html .= '<div class="featured-post-block__meta">';
		if ( $show_author && $author_name ) {
			$content_html .= '<span class="featured-post-block__author">' . $author_avatar . '<span class="featured-post-block__author-name">' . esc_html( $author_name ) . '</span></span>';
		}
		if ( $show_date && $date_text ) {
			$content_html .= '<span class="featured-post-block__date">' . esc_html( $date_text ) . '</span>';
		}
		if ( $show_read_time && $read_time_text ) {
			$content_html .= '<span class="featured-post-block__read-time">' . esc_html( $read_time_text ) . '</span>';
		}
		$content_html .= '</div>';
	}
	$content_html .= '</div>';

	$inner_html = $media_html . $content_html;

	$item_class = 'featured-post-block__item';
	if ( $is_featured ) {
		$item_class .= ' featured-post-block__item--featured';
	}

	ob_start();
	?>
	<article class="<?php echo esc_attr( $item_class ); ?>">
		<a class="featured-post-block__link" href="<?php echo esc_url( $permalink ); ?>">
			<?php echo $inner_html; // phpcs:ignore WordPress.Security.EscapeOutput ?>
		</a>
	</article>
	<?php
	return ob_get_clean();
};

$card_posts = $featured_query->posts;

$items_html = '';
if ( $feature_first_post && ! empty( $card_posts ) ) {
	$featured_card_post = array_shift( $card_posts );
	$items_html         = $render_featured_post_card( $featured_card_post, true );
}
foreach ( $card_posts as $card_post ) {
	$items_html .= $render_featured_post_card( $card_post );
}

?>
<div <?php echo $wrapper_attributes; // phpcs:ignore WordPress.Security.EscapeOutput ?>>
	<div class="featured-post-block__grid">
		<?php echo $items_html; // phpcs:ignore WordPress.Security.EscapeOutput ?>
	</div>
</div>
