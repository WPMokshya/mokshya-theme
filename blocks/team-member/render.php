<?php
/**
 * Server-side render for the mokshya/team-member block.
 *
 * Photo shape and card style are controlled entirely by the parent
 * mokshya/team-members block via CSS (this markup carries no shape/style
 * classes of its own), so members stay visually consistent as a set.
 *
 * @var array $attributes Block attributes.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Minimal inline SVG icons per platform, kept in sync with the JS versions
 * in index.js. Path data is static/hardcoded, so it is safe to echo as-is.
 *
 * Defined as local closures (rather than named functions) so this file is
 * safe to include more than once per page.
 */
$mokshya_team_member_social_icon = function ( $platform ) {
	$stroke_icons = array(
		'website' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M3 12h18M12 3c2.4 2.5 3.7 5.6 3.7 9s-1.3 6.5-3.7 9c-2.4-2.5-3.7-5.6-3.7-9s1.3-6.5 3.7-9z"/></svg>',
		'email'   => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="M3.5 6.5l8.5 6.5 8.5-6.5"/></svg>',
	);

	$fill_paths = array(
		'linkedin' => 'M4.98 3.5a2.5 2.5 0 11-.02 5 2.5 2.5 0 01.02-5zM3 8.98h4v12H3v-12zm7 0h3.83v1.64h.05c.53-1 1.83-2.05 3.77-2.05 4.03 0 4.77 2.65 4.77 6.1v6.31h-4v-5.6c0-1.34-.02-3.06-1.87-3.06-1.87 0-2.16 1.46-2.16 2.96v5.7h-4v-12z',
		'github'   => 'M12 2C6.48 2 2 6.58 2 12.25c0 4.53 2.87 8.37 6.84 9.73.5.1.68-.22.68-.49 0-.24-.01-.87-.01-1.71-2.78.62-3.37-1.37-3.37-1.37-.46-1.2-1.11-1.52-1.11-1.52-.91-.64.07-.63.07-.63 1 .07 1.53 1.05 1.53 1.05.89 1.56 2.34 1.11 2.91.85.09-.66.35-1.11.63-1.37-2.22-.26-4.56-1.14-4.56-5.07 0-1.12.39-2.03 1.03-2.75-.1-.26-.45-1.3.1-2.71 0 0 .84-.27 2.75 1.05a9.3 9.3 0 015 0c1.91-1.32 2.75-1.05 2.75-1.05.55 1.41.2 2.45.1 2.71.64.72 1.03 1.63 1.03 2.75 0 3.94-2.34 4.8-4.57 5.06.36.32.68.94.68 1.9 0 1.37-.01 2.48-.01 2.82 0 .27.18.6.69.49A10.03 10.03 0 0022 12.25C22 6.58 17.52 2 12 2z',
		'x'        => 'M18.9 2H22l-7.6 8.7L23 22h-6.9l-5.4-6.6L4.5 22H1.4l8.1-9.3L1 2h7.1l4.9 6.1L18.9 2zm-1.2 18h1.9L7.4 4h-2l12.3 16z',
	);

	if ( isset( $stroke_icons[ $platform ] ) ) {
		return $stroke_icons[ $platform ];
	}

	$path = isset( $fill_paths[ $platform ] ) ? $fill_paths[ $platform ] : $fill_paths['linkedin'];

	return '<svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="' . $path . '"/></svg>';
};

/**
 * Human-readable label for a social platform key.
 */
$mokshya_team_member_platform_label = function ( $platform ) {
	$labels = array(
		'linkedin' => __( 'LinkedIn', 'mokshya' ),
		'github'   => __( 'GitHub', 'mokshya' ),
		'x'        => __( 'X (Twitter)', 'mokshya' ),
		'website'  => __( 'Website', 'mokshya' ),
		'email'    => __( 'Email', 'mokshya' ),
	);

	return isset( $labels[ $platform ] ) ? $labels[ $platform ] : ucfirst( $platform );
};

$photo_url  = isset( $attributes['photoUrl'] ) ? $attributes['photoUrl'] : '';
$photo_alt  = isset( $attributes['photoAlt'] ) && '' !== $attributes['photoAlt']
	? $attributes['photoAlt']
	: ( isset( $attributes['name'] ) ? wp_strip_all_tags( $attributes['name'] ) : '' );

$name        = isset( $attributes['name'] ) ? $attributes['name'] : '';
$role        = isset( $attributes['role'] ) ? $attributes['role'] : '';
$show_bio    = ! empty( $attributes['showBio'] );
$bio         = isset( $attributes['bio'] ) ? $attributes['bio'] : '';
$show_social = ! empty( $attributes['showSocial'] );
$social      = ! empty( $attributes['socialLinks'] ) && is_array( $attributes['socialLinks'] ) ? $attributes['socialLinks'] : array();

$name_text = wp_strip_all_tags( $name );

$wrapper_attributes = get_block_wrapper_attributes( array( 'class' => 'team-member-card' ) );
?>
<div <?php echo $wrapper_attributes; // phpcs:ignore WordPress.Security.EscapeOutput ?>>
	<?php if ( $photo_url ) : ?>
		<img class="team-member-card__photo" src="<?php echo esc_url( $photo_url ); ?>" alt="<?php echo esc_attr( $photo_alt ); ?>" />
	<?php else : ?>
		<div class="team-member-card__photo team-member-card__photo--placeholder" aria-hidden="true"></div>
	<?php endif; ?>

	<div class="team-member-card__body">
		<?php if ( $name ) : ?>
			<h3 class="team-member-card__name"><?php echo wp_kses_post( $name ); ?></h3>
		<?php endif; ?>

		<?php if ( $role ) : ?>
			<p class="team-member-card__role"><?php echo wp_kses_post( $role ); ?></p>
		<?php endif; ?>

		<?php if ( $show_bio && $bio ) : ?>
			<p class="team-member-card__bio"><?php echo wp_kses_post( $bio ); ?></p>
		<?php endif; ?>

		<?php if ( $show_social && $social ) : ?>
			<div class="team-member-card__social">
				<?php foreach ( $social as $link ) : ?>
					<?php
					$platform = isset( $link['platform'] ) ? sanitize_key( $link['platform'] ) : '';
					$url      = isset( $link['url'] ) ? trim( $link['url'] ) : '';

					if ( ! $platform || ! $url ) {
						continue;
					}

					if ( 'email' === $platform ) {
						// antispambot() HTML-entity-encodes every character, so the
						// result must be echoed as-is rather than passed through
						// esc_attr() again (which would corrupt the entities).
						$href = 'mailto:' . antispambot( preg_replace( '/^mailto:/i', '', $url ) );
					} else {
						$href = esc_url( $url );
					}

					/* translators: 1: team member name, 2: social platform name, e.g. "Jane Doe on LinkedIn". */
					$aria_label = sprintf( __( '%1$s on %2$s', 'mokshya' ), $name_text, $mokshya_team_member_platform_label( $platform ) );
					?>
					<a
						class="team-member-card__social-link team-member-card__social-link--<?php echo esc_attr( $platform ); ?>"
						href="<?php echo $href; // phpcs:ignore WordPress.Security.EscapeOutput ?>"
						aria-label="<?php echo esc_attr( $aria_label ); ?>"
						<?php echo 'email' === $platform ? '' : 'target="_blank" rel="noopener noreferrer"'; // phpcs:ignore WordPress.Security.EscapeOutput ?>
					><?php echo $mokshya_team_member_social_icon( $platform ); // phpcs:ignore WordPress.Security.EscapeOutput ?></a>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>
	</div>
</div>
