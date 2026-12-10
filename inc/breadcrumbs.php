<?php
/**
 * Breadcrumb trail.
 *
 * @package University_Programs
 */

defined( 'ABSPATH' ) || exit;

/**
 * Build the breadcrumb items for the current page.
 *
 * @return array List of array( 'label' => string, 'url' => string ). The last item has no URL.
 */
function university_get_breadcrumbs() {
	$items = array(
		array(
			'label' => __( 'Home', 'university-programs' ),
			'url'   => home_url( '/' ),
		),
	);

	$programmes = array(
		'label' => __( 'Programmes', 'university-programs' ),
		'url'   => get_post_type_archive_link( 'program' ),
	);

	if ( is_post_type_archive( 'program' ) ) {
		$items[] = array(
			'label' => $programmes['label'],
			'url'   => '',
		);
	} elseif ( is_tax( 'program-type' ) ) {
		$items[] = $programmes;
		$items[] = array(
			'label' => single_term_title( '', false ),
			'url'   => '',
		);
	} elseif ( is_singular( 'program' ) ) {
		$items[] = $programmes;

		$type = university_get_program_type( get_the_ID() );
		if ( $type ) {
			$items[] = array(
				'label' => $type->name,
				'url'   => get_term_link( $type ),
			);
		}

		$items[] = array(
			'label' => get_the_title(),
			'url'   => '',
		);
	} elseif ( is_singular() ) {
		$items[] = array(
			'label' => get_the_title(),
			'url'   => '',
		);
	}

	return apply_filters( 'university_breadcrumbs', $items );
}

/**
 * Main program type of a program (the first assigned term).
 *
 * @param int $post_id Program ID.
 * @return WP_Term|null
 */
function university_get_program_type( $post_id ) {
	$terms = get_the_terms( $post_id, 'program-type' );

	if ( empty( $terms ) || is_wp_error( $terms ) ) {
		return null;
	}

	return $terms[0];
}
