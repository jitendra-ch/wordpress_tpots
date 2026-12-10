<?php
/**
 * Reusable program card.
 *
 * Usage anywhere in the theme: university_program_card( $post_id );
 *
 * @package University_Programs
 */

defined( 'ABSPATH' ) || exit;

/**
 * Print the card for one program.
 *
 * @param int   $post_id Program ID.
 * @param array $args    Optional: heading_level (2-6).
 */
function university_program_card( $post_id, $args = array() ) {
	$post = get_post( $post_id );

	if ( ! $post || 'program' !== $post->post_type || 'publish' !== $post->post_status ) {
		return;
	}

	get_template_part(
		'template-parts/program-card',
		null,
		wp_parse_args(
			$args,
			array(
				'post_id'       => $post->ID,
				'heading_level' => 3,
			)
		)
	);
}

/**
 * Print a grid of program cards.
 *
 * @param int[] $post_ids Program IDs.
 * @param array $args     Passed to university_program_card().
 */
function university_program_grid( $post_ids, $args = array() ) {
	if ( empty( $post_ids ) ) {
		return;
	}

	echo '<ul class="program-grid">';
	foreach ( $post_ids as $post_id ) {
		echo '<li class="program-grid__item">';
		university_program_card( $post_id, $args );
		echo '</li>';
	}
	echo '</ul>';
}
