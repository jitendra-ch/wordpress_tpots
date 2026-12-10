<?php
/**
 * JSON-LD schema markup on the program detail page.
 *
 * Prints a schema.org Course (with its CourseInstance) and the BreadcrumbList
 * in one @graph, built from the same data the page shows.
 *
 * @package University_Programs
 */

defined( 'ABSPATH' ) || exit;

/**
 * Turn a duration like "3 Years", "18 Months" or "10 Weeks" into ISO 8601 (P3Y).
 *
 * @param string $duration Duration text from the program meta.
 * @return string ISO 8601 duration, or '' when the text is not understood.
 */
function university_duration_to_iso( $duration ) {
	if ( ! preg_match( '/(\d+(?:\.\d+)?)\s*(year|yr|month|week|day)/i', $duration, $match ) ) {
		return '';
	}

	$units = array(
		'year'  => 'Y',
		'yr'    => 'Y',
		'month' => 'M',
		'week'  => 'W',
		'day'   => 'D',
	);

	return 'P' . (float) $match[1] . $units[ strtolower( $match[2] ) ];
}

/**
 * Plain text for schema values (no tags, no HTML entities).
 *
 * @param string $text Text.
 * @return string
 */
function university_schema_text( $text ) {
	return trim( html_entity_decode( wp_strip_all_tags( $text ), ENT_QUOTES, get_bloginfo( 'charset' ) ) );
}

/**
 * Schema data for one program.
 *
 * Filter "university_program_schema" to add or change values.
 *
 * @param int $post_id Program ID.
 * @return array
 */
function university_program_schema( $post_id ) {
	$meta = university_get_program_meta( $post_id );
	$type = university_get_program_type( $post_id );
	$url  = get_permalink( $post_id );
	$site = university_schema_text( get_bloginfo( 'name' ) );

	$provider = array(
		'@type'   => 'CollegeOrUniversity',
		'@id'     => home_url( '/#organization' ),
		'name'    => $site,
		'url'     => home_url( '/' ),
		'address' => university_schema_text( str_replace( "\n", ' ', university_option( 'footer_address' ) ) ),
	);

	$course = array(
		'@type'       => 'Course',
		'@id'         => $url . '#course',
		'name'        => university_schema_text( get_the_title( $post_id ) ),
		'description' => university_schema_text( get_the_excerpt( $post_id ) ),
		'url'         => $url,
		'inLanguage'  => get_bloginfo( 'language' ),
		'provider'    => $provider,
	);

	$image = get_the_post_thumbnail_url( $post_id, 'full' );
	if ( $image ) {
		$course['image'] = $image;
	}

	if ( $type ) {
		$course['educationalLevel'] = university_schema_text( $type->name );
	}

	$instance = array(
		'@type'      => 'CourseInstance',
		'courseMode' => 'Onsite',
		'location'   => $provider['address'],
	);

	$iso = university_duration_to_iso( $meta['duration'] );
	if ( $iso ) {
		$course['timeToComplete'] = $iso;
		$instance['courseWorkload'] = $iso;
	}

	if ( $meta['academic_year'] ) {
		$instance['name'] = sprintf( '%1$s (%2$s)', $course['name'], $meta['academic_year'] );
	}

	$course['hasCourseInstance'] = $instance;

	return (array) apply_filters( 'university_program_schema', $course, $post_id );
}

/**
 * BreadcrumbList from the same breadcrumbs the page shows.
 *
 * @return array
 */
function university_breadcrumb_schema() {
	$items = array();

	foreach ( university_get_breadcrumbs() as $index => $crumb ) {
		$item = array(
			'@type'    => 'ListItem',
			'position' => $index + 1,
			'name'     => university_schema_text( $crumb['label'] ),
		);

		if ( $crumb['url'] ) {
			$item['item'] = $crumb['url'];
		}

		$items[] = $item;
	}

	return array(
		'@type'           => 'BreadcrumbList',
		'itemListElement' => $items,
	);
}

/**
 * Print the JSON-LD on single program pages.
 */
function university_print_program_schema() {
	if ( ! is_singular( 'program' ) ) {
		return;
	}

	$data = array(
		'@context' => 'https://schema.org',
		'@graph'   => array(
			university_program_schema( get_queried_object_id() ),
			university_breadcrumb_schema(),
		),
	);

	// JSON_HEX_TAG escapes < and > as \u003C and \u003E, so the JSON cannot close the script tag.
	wp_print_inline_script_tag(
		wp_json_encode( $data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG ),
		array( 'type' => 'application/ld+json' )
	);
}
add_action( 'wp_head', 'university_print_program_schema' );
