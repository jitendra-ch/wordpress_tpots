<?php
/**
 * Basic tests for the tracking helper and endpoint validation.
 *
 * No PHPUnit needed. Run from the WordPress root:
 *   wp eval-file wp-content/themes/university-programs/tests/tracking-test.php
 *
 * Nothing is written to the real log: the log path is moved to a temp folder.
 *
 * @package University_Programs
 */

defined( 'ABSPATH' ) || exit;

/**
 * Print one test result and keep the totals.
 *
 * @param string|null $name      Test name, or null to only read the totals.
 * @param bool        $condition Result.
 * @return int[] Passed and failed counts.
 */
function university_test( $name = null, $condition = false ) {
	static $totals = array( 0, 0 );

	if ( null !== $name ) {
		++$totals[ $condition ? 0 : 1 ];
		echo ( $condition ? 'PASS  ' : 'FAIL  ' ) . $name . "\n"; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- CLI output.
	}

	return $totals;
}

/**
 * Send a request to the track route.
 *
 * @param string $body Raw body.
 * @return WP_REST_Response
 */
function university_test_track_request( $body ) {
	$request = new WP_REST_Request( 'POST', '/programs/v1/track' );
	$request->set_header( 'Content-Type', 'application/json' );
	$request->set_header( 'Referer', home_url( '/programmes/undergraduate/?email=someone@example.com' ) );
	$request->set_query_params( array( '_wpnonce' => wp_create_nonce( 'wp_rest' ) ) );
	$request->set_body( $body );

	return rest_do_request( $request );
}

// Keep test events out of the real log.
$university_tmp = trailingslashit( get_temp_dir() ) . 'university-track-test-' . wp_generate_password( 6, false );
add_filter(
	'university_track_log_file',
	function () use ( $university_tmp ) {
		return $university_tmp . '/test.log';
	}
);

// 1. Helper.
$university_attr = program_track_attr( 'link', 'Apply Now', 'programme-overview', 'componentLink' );
university_test( 'helper returns a data-track attribute', 0 === strpos( $university_attr, 'data-track="' ) );
university_test( 'helper escapes quotes', false === strpos( substr( $university_attr, 12, -1 ), '"' ) );

$university_payload = json_decode( html_entity_decode( substr( $university_attr, 12, -1 ) ), true );
university_test( 'helper builds the link payload', 'link' === $university_payload['event'] && 'apply-now' === $university_payload['link']['label'] );

$university_button = program_track_payload( 'button', 'open-enquiry-form', 'programme-overview', 'componentButton' );
university_test( 'button payload uses the "button" key', isset( $university_button['button']['label'] ) && ! isset( $university_button['link'] ) );

// 2. Validation.
$university_valid = wp_json_encode( $university_payload );

$university_cases = array(
	'valid link payload'         => array( $university_valid, 204 ),
	'valid button payload'       => array( wp_json_encode( $university_button ), 204 ),
	'malformed JSON'             => array( '{"type":"click",', 400 ),
	'type is not click'          => array( str_replace( '"click"', '"view"', $university_valid ), 400 ),
	'event not allowed'          => array( '{"type":"click","event":"hover","hover":{"label":"a"},"content_data":{"sectionName":"a","uiComponent":"b"}}', 400 ),
	'label is not a slug'        => array( str_replace( 'apply-now', 'Apply <b>', $university_valid ), 400 ),
	'label key does not match'   => array( '{"type":"click","event":"link","button":{"label":"a"},"content_data":{"sectionName":"a","uiComponent":"b"}}', 400 ),
	'content_data missing'       => array( '{"type":"click","event":"link","link":{"label":"a"}}', 400 ),
	'uiComponent with spaces'    => array( str_replace( 'componentLink', 'component Link', $university_valid ), 400 ),
	'oversized body'             => array( '{"type":"click","pad":"' . str_repeat( 'a', 2000 ) . '"}', 413 ),
);

foreach ( $university_cases as $university_name => $university_case ) {
	$university_response = university_test_track_request( $university_case[0] );
	university_test( $university_name . ' -> ' . $university_case[1], $university_case[1] === $university_response->get_status() );
}

// 3. Unknown keys are dropped and only the path is logged.
university_test_track_request( substr( $university_valid, 0, -1 ) . ',"email":"someone@example.com"}' );

$university_lines = file_exists( $university_tmp . '/test.log' ) ? file( $university_tmp . '/test.log', FILE_IGNORE_NEW_LINES ) : array( '' );
$university_last  = (array) json_decode( end( $university_lines ), true );

university_test( 'log line is valid JSON', is_array( $university_last ) );
university_test( 'unknown keys are dropped', isset( $university_last['payload'] ) && ! isset( $university_last['payload']['email'] ) );
university_test( 'page_url is the path only', isset( $university_last['page_url'] ) && '/programmes/undergraduate' === $university_last['page_url'] );
university_test( 'timestamp is ISO 8601', isset( $university_last['timestamp'] ) && false !== DateTime::createFromFormat( DATE_ATOM, $university_last['timestamp'] ) );
university_test( 'log folder has a deny rule', file_exists( $university_tmp . '/.htaccess' ) && file_exists( $university_tmp . '/index.php' ) );

// Clean up the temp folder.
foreach ( array( 'test.log', '.htaccess', 'index.php' ) as $university_file ) {
	wp_delete_file( $university_tmp . '/' . $university_file );
}
if ( is_dir( $university_tmp ) ) {
	rmdir( $university_tmp ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_rmdir -- Temp test folder.
}

list( $university_passed, $university_failed ) = university_test();
printf( "\n%d passed, %d failed\n", (int) $university_passed, (int) $university_failed );

if ( $university_failed ) {
	exit( 1 );
}
