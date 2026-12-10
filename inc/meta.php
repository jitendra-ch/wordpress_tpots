<?php
/**
 * Program meta fields.
 *
 * @package University_Programs
 */

defined( 'ABSPATH' ) || exit;

/**
 * Register meta with show_in_rest so the admin panel and REST API can use it.
 */
function university_register_program_meta() {
	$text_fields = array(
		'program_academic_year' => __( 'Academic year, e.g. 2025-26', 'university-programs' ),
		'program_duration'      => __( 'Duration, e.g. 3 Years', 'university-programs' ),
	);

	foreach ( $text_fields as $key => $description ) {
		register_post_meta(
			'program',
			$key,
			array(
				'type'              => 'string',
				'description'       => $description,
				'single'            => true,
				'default'           => '',
				'show_in_rest'      => true,
				'sanitize_callback' => 'university_sanitize_short_text',
				'auth_callback'     => 'university_can_edit_program_meta',
			)
		);
	}

	register_post_meta(
		'program',
		'program_content_sections',
		array(
			'type'              => 'array',
			'description'       => __( 'Content sections: title, description and optional image.', 'university-programs' ),
			'single'            => true,
			'default'           => array(),
			'sanitize_callback' => 'university_sanitize_content_sections',
			'auth_callback'     => 'university_can_edit_program_meta',
			'show_in_rest'      => array(
				'schema' => array(
					'type'  => 'array',
					'items' => array(
						'type'                 => 'object',
						'additionalProperties' => false,
						'properties'           => array(
							'title'       => array( 'type' => 'string' ),
							'description' => array( 'type' => 'string' ),
							'image_id'    => array( 'type' => 'integer' ),
						),
					),
				),
			),
		)
	);
}
add_action( 'init', 'university_register_program_meta' );

/**
 * Only users who can edit the program may change its meta.
 *
 * @param bool   $allowed  Whether the user can add the meta. Default false.
 * @param string $meta_key Meta key.
 * @param int    $post_id  Post ID.
 * @return bool
 */
function university_can_edit_program_meta( $allowed, $meta_key, $post_id ) {
	return current_user_can( 'edit_post', $post_id );
}

/**
 * Sanitize a short single-line text value (max 50 characters).
 *
 * @param mixed $value Raw value.
 * @return string
 */
function university_sanitize_short_text( $value ) {
	$value = sanitize_text_field( (string) $value );

	return mb_substr( $value, 0, 50 );
}

/**
 * Sanitize the repeater value. Empty rows and unknown keys are removed.
 *
 * @param mixed $sections Raw value (array, or JSON string from the form).
 * @return array
 */
function university_sanitize_content_sections( $sections ) {
	if ( is_string( $sections ) ) {
		$sections = json_decode( $sections, true );
	}

	if ( ! is_array( $sections ) ) {
		return array();
	}

	$clean = array();

	foreach ( $sections as $section ) {
		if ( ! is_array( $section ) ) {
			continue;
		}

		$title       = isset( $section['title'] ) ? sanitize_text_field( $section['title'] ) : '';
		$description = isset( $section['description'] ) ? wp_kses_post( $section['description'] ) : '';
		$image_id    = isset( $section['image_id'] ) ? absint( $section['image_id'] ) : 0;

		if ( $image_id && ! wp_attachment_is_image( $image_id ) ) {
			$image_id = 0;
		}

		if ( '' === $title && '' === trim( $description ) ) {
			continue;
		}

		$clean[] = array(
			'title'       => mb_substr( $title, 0, 150 ),
			'description' => $description,
			'image_id'    => $image_id,
		);
	}

	return array_slice( $clean, 0, 20 );
}

/**
 * Read program meta values.
 *
 * @param int $post_id Program ID.
 * @return array academic_year, duration, sections.
 */
function university_get_program_meta( $post_id ) {
	$sections = get_post_meta( $post_id, 'program_content_sections', true );

	return array(
		'academic_year' => (string) get_post_meta( $post_id, 'program_academic_year', true ),
		'duration'      => (string) get_post_meta( $post_id, 'program_duration', true ),
		'sections'      => is_array( $sections ) ? $sections : array(),
	);
}
