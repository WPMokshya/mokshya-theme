<?php
/**
 * Server-side render for the mokshya/team-member block.
 *
 * @var array $attributes Block attributes.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$team_members = isset( $attributes['teamMembers'] ) && is_array( $attributes['teamMembers'] ) ? $attributes['teamMembers'] : array();
$card_layout  = isset( $attributes['cardLayout'] ) && 'stacked' === $attributes['cardLayout'] ? 'stacked' : 'horizontal';

if ( empty( $team_members ) ) {
	$team_members[] = array(
		'name'     => isset( $attributes['name'] ) ? $attributes['name'] : __( 'Team Member', 'mokshya' ),
		'role'     => isset( $attributes['role'] ) ? $attributes['role'] : __( 'Role', 'mokshya' ),
		'bio'      => isset( $attributes['bio'] ) ? $attributes['bio'] : '',
		'imageUrl' => isset( $attributes['imageUrl'] ) ? $attributes['imageUrl'] : '',
	);
}

$wrapper_attributes = get_block_wrapper_attributes( array( 'class' => 'team-member-block team-member-block--' . $card_layout ) );
?>
<div <?php echo $wrapper_attributes; // phpcs:ignore WordPress.Security.EscapeOutput ?>>
	<?php foreach ( $team_members as $team_member ) :
		$name      = isset( $team_member['name'] ) ? trim( $team_member['name'] ) : '';
		$role      = isset( $team_member['role'] ) ? trim( $team_member['role'] ) : '';
		$bio       = isset( $team_member['bio'] ) ? trim( $team_member['bio'] ) : '';
		$image_url = isset( $team_member['imageUrl'] ) ? $team_member['imageUrl'] : '';
	?>
		<article class="team-member-block__card">
			<?php if ( $image_url ) : ?><img class="team-member-block__image" src="<?php echo esc_url( $image_url ); ?>" alt="<?php echo esc_attr( $name ); ?>" /><?php endif; ?>
			<div class="team-member-block__content">
				<?php if ( $name ) : ?><h2 class="team-member-block__name"><?php echo esc_html( $name ); ?></h2><?php endif; ?>
				<?php if ( $role ) : ?><p class="team-member-block__role"><?php echo esc_html( $role ); ?></p><?php endif; ?>
				<?php if ( $bio ) : ?><p class="team-member-block__bio"><?php echo esc_html( $bio ); ?></p><?php endif; ?>
			</div>
		</article>
	<?php endforeach; ?>
</div>
