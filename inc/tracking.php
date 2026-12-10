<?php
/**
 * Click tracking: data-track helper, REST endpoint and JSON Lines log.
 *
 * Flow: templates print data-track="{...}" with program_track_attr(),
 * assets/js/tracking.js sends the payload on click, and
 * POST /wp-json/programs/v1/track checks it and appends one line to
 * uploads/logs/data-track-YYYY-MM-DD.log.
 *
 * @package University_Programs
 */

defined( 'ABSPATH' ) || exit;

/**
 * Largest request body the endpoint accepts, in bytes.
 */
define( 'UNIVERSITY_TRACK_MAX_BODY', 1024 );

/**
 * Events per minute allowed from one visitor.
 */
define( 'UNIVERSITY_TRACK_RATE_LIMIT', 60 );

/**
 * Build the click payload as an array.
 *
 * @param string $event     'link' or 'button'.
 * @param string $label     Short slug, e.g. apply-now.
 * @param string $section   sectionName, e.g. programme-overview.
 * @param string $component uiComponent, e.g. componentLink.
 * @return array
 */
function program_track_payload( $event, $label, $section, $component ) {
	$event = in_array( $event, university_track_events(), true ) ? $event : 'link';

	return array(
		'type'         => 'click',
		'event'        => $event,
		$event         => array(
			'label' => university_track_slug( $label ),
		),
		'content_data' => array(
			'sectionName' => university_track_slug( $section ),
			'uiComponent' => preg_replace( '/[^A-Za-z]/', '', $component ),
		),
	);
}

/**
 * Turn any text into a short slug (max 64 characters).
 *
 * @param string $text Text, e.g. a post slug or menu title.
 * @return string
 */
function university_track_slug( $text ) {
	return trim( substr( sanitize_title( $text ), 0, 64 ), '-' );
}

/**
 * Print-ready data-track attribute (already escaped).
 *
 * Usage: <a href="..." <?php echo program_track_attr( 'link', 'apply-now', 'programme-overview', 'componentLink' ); ?>>
 *
 * @param string $event     'link' or 'button'.
 * @param string $label     Short slug.
 * @param string $section   sectionName.
 * @param string $component uiComponent.
 * @return string data-track="..."
 */
function program_track_attr( $event, $label, $section, $component ) {
	return 'data-track="' . esc_attr( wp_json_encode( program_track_payload( $event, $label, $section, $component ) ) ) . '"';
}

/**
 * Allowed event names.
 *
 * @return string[]
 */
function university_track_events() {
	return array( 'link', 'button' );
}

/**
 * Add tracking to menu links (header, footer and legal menus).
 *
 * @param array    $atts Link attributes.
 * @param WP_Post  $item Menu item.
 * @param stdClass $args wp_nav_menu() arguments.
 * @return array
 */
function university_track_menu_links( $atts, $item, $args ) {
	$sections = array(
		'primary' => 'site-header',
		'footer'  => 'site-footer',
		'legal'   => 'footer-legal',
	);

	if ( isset( $args->theme_location, $sections[ $args->theme_location ] ) ) {
		$atts['data-track'] = wp_json_encode(
			program_track_payload( 'link', 'nav-' . $item->title, $sections[ $args->theme_location ], 'componentNav' )
		);
	}

	return $atts;
}
add_filter( 'nav_menu_link_attributes', 'university_track_menu_links', 10, 3 );

/**
 * Register POST /wp-json/programs/v1/track.
 */
function university_register_track_route() {
	register_rest_route(
		'programs/v1',
		'/track',
		array(
			'methods'             => WP_REST_Server::CREATABLE,
			'callback'            => 'university_rest_track',
			// Public on purpose: visitors are not logged in. See README "Tracking endpoint".
			'permission_callback' => 'university_track_permission',
		)
	);
}
add_action( 'rest_api_init', 'university_register_track_route' );

/**
 * Permission check: valid REST nonce from the page, plus a rate limit.
 *
 * WordPress core only checks the nonce for logged-in users, so it is checked
 * here again for guests.
 *
 * @param WP_REST_Request $request Request.
 * @return true|WP_Error
 */
function university_track_permission( $request ) {
	$nonce = $request->get_param( '_wpnonce' );

	if ( ! is_string( $nonce ) || ! wp_verify_nonce( $nonce, 'wp_rest' ) ) {
		return new WP_Error( 'rest_forbidden', __( 'Invalid or missing nonce.', 'university-programs' ), array( 'status' => 403 ) );
	}

	// The IP is only used as a hashed transient key and is never stored or logged.
	$ip  = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';
	$key = 'university_track_' . md5( wp_salt( 'nonce' ) . $ip );

	$count = (int) get_transient( $key );
	if ( $count >= UNIVERSITY_TRACK_RATE_LIMIT ) {
		return new WP_Error( 'rest_rate_limited', __( 'Too many events.', 'university-programs' ), array( 'status' => 429 ) );
	}
	set_transient( $key, $count + 1, MINUTE_IN_SECONDS );

	return true;
}

/**
 * Check a decoded payload and return a clean copy with only known keys.
 *
 * @param mixed $payload Decoded JSON body.
 * @return array|WP_Error Clean payload, or an error with status 400.
 */
function university_validate_track_payload( $payload ) {
	$error = new WP_Error( 'rest_invalid_payload', __( 'Invalid tracking payload.', 'university-programs' ), array( 'status' => 400 ) );

	if ( ! is_array( $payload ) || ! isset( $payload['type'] ) || 'click' !== $payload['type'] ) {
		return $error;
	}

	$event = isset( $payload['event'] ) ? $payload['event'] : '';
	if ( ! is_string( $event ) || ! in_array( $event, university_track_events(), true ) ) {
		return $error;
	}

	$label = isset( $payload[ $event ]['label'] ) ? $payload[ $event ]['label'] : '';
	if ( ! university_is_track_slug( $label ) ) {
		return $error;
	}

	$content   = isset( $payload['content_data'] ) && is_array( $payload['content_data'] ) ? $payload['content_data'] : array();
	$section   = isset( $content['sectionName'] ) ? $content['sectionName'] : '';
	$component = isset( $content['uiComponent'] ) ? $content['uiComponent'] : '';

	if ( ! university_is_track_slug( $section ) || ! is_string( $component ) || ! preg_match( '/^[A-Za-z]{1,40}$/', $component ) ) {
		return $error;
	}

	return array(
		'type'         => 'click',
		'event'        => $event,
		$event         => array( 'label' => $label ),
		'content_data' => array(
			'sectionName' => sanitize_text_field( $section ),
			'uiComponent' => sanitize_text_field( $component ),
		),
	);
}

/**
 * True for a short lowercase slug (a-z, 0-9 and dashes, up to 64 chars).
 *
 * @param mixed $value Value to check.
 * @return bool
 */
function university_is_track_slug( $value ) {
	return is_string( $value ) && 1 === preg_match( '/^[a-z0-9]+(?:-[a-z0-9]+)*$/', $value ) && strlen( $value ) <= 64;
}

/**
 * REST callback: validate the body and write one log line.
 *
 * @param WP_REST_Request $request Request.
 * @return WP_REST_Response|WP_Error
 */
function university_rest_track( $request ) {
	$body = $request->get_body();

	if ( strlen( $body ) > UNIVERSITY_TRACK_MAX_BODY ) {
		return new WP_Error( 'rest_payload_too_large', __( 'Payload too large.', 'university-programs' ), array( 'status' => 413 ) );
	}

	$payload = json_decode( $body, true );
	if ( JSON_ERROR_NONE !== json_last_error() ) {
		return new WP_Error( 'rest_invalid_json', __( 'Malformed JSON.', 'university-programs' ), array( 'status' => 400 ) );
	}

	$payload = university_validate_track_payload( $payload );
	if ( is_wp_error( $payload ) ) {
		return $payload;
	}

	$entry = array(
		'timestamp' => gmdate( 'c' ),
		'page_url'  => university_track_page_path( $request->get_header( 'referer' ) ),
		'payload'   => $payload,
	);

	if ( ! university_write_track_log( $entry ) ) {
		return new WP_Error( 'tracking_unavailable', __( 'Event could not be saved.', 'university-programs' ), array( 'status' => 503 ) );
	}

	return new WP_REST_Response( null, 204 );
}

/**
 * Page path from the Referer header, relative to the site home.
 *
 * Only the path is kept (no host, query string or hash), so no personal data
 * from URLs ends up in the log. Other sites give an empty value.
 *
 * @param string|null $referer Referer header.
 * @return string e.g. /programmes/undergraduate
 */
function university_track_page_path( $referer ) {
	if ( ! $referer ) {
		return '';
	}

	$home = wp_parse_url( home_url( '/' ) );
	$url  = wp_parse_url( $referer );

	if ( empty( $url['host'] ) || empty( $home['host'] ) || strtolower( $url['host'] ) !== strtolower( $home['host'] ) ) {
		return '';
	}

	$path = isset( $url['path'] ) ? $url['path'] : '/';
	$base = isset( $home['path'] ) ? untrailingslashit( $home['path'] ) : '';

	if ( $base && 0 === strpos( $path, $base ) ) {
		$path = substr( $path, strlen( $base ) );
	}

	$path = '/' . trim( $path, '/' );

	return substr( sanitize_text_field( $path ), 0, 200 );
}

/**
 * Folder that holds the log files.
 *
 * @return string
 */
function university_track_log_dir() {
	$uploads = wp_upload_dir( null, false );

	return trailingslashit( $uploads['basedir'] ) . 'logs';
}

/**
 * Full path of today's log file.
 *
 * Filter "university_track_log_file" to move it, e.g. outside the web root.
 *
 * @return string
 */
function university_track_log_file() {
	$file = university_track_log_dir() . '/data-track-' . gmdate( 'Y-m-d' ) . '.log';

	return (string) apply_filters( 'university_track_log_file', $file );
}

/**
 * Create the log folder with a deny rule and an empty index.php.
 *
 * @param string $dir Folder path.
 * @return bool True when the folder can be written to.
 */
function university_prepare_log_dir( $dir ) {
	if ( ! wp_mkdir_p( $dir ) ) {
		return false;
	}

	$files = array(
		'.htaccess' => "# Block web access to tracking logs.\n<IfModule mod_authz_core.c>\n\tRequire all denied\n</IfModule>\n<IfModule !mod_authz_core.c>\n\tDeny from all\n</IfModule>\n",
		'index.php' => "<?php\n// Silence is golden.\n",
	);

	foreach ( $files as $name => $content ) {
		$path = trailingslashit( $dir ) . $name;
		if ( ! file_exists( $path ) ) {
			file_put_contents( $path, $content ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_file_put_contents -- Small protection file.
		}
	}

	return wp_is_writable( $dir );
}

/**
 * Append one JSON line to the log, with an exclusive lock.
 *
 * @param array $entry Log entry.
 * @return bool False when the file could not be written (never throws).
 */
function university_write_track_log( $entry ) {
	$file = university_track_log_file();

	if ( ! university_prepare_log_dir( dirname( $file ) ) ) {
		return false;
	}

	$line = wp_json_encode( $entry, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE );
	if ( false === $line ) {
		return false;
	}

	// WP_Filesystem cannot append with a lock, so plain PHP is used here.
	$written = @file_put_contents( $file, $line . "\n", FILE_APPEND | LOCK_EX ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_file_put_contents, WordPress.PHP.NoSilencedErrors.Discouraged -- Append with LOCK_EX; failure is handled below.

	return false !== $written;
}

/**
 * Daily WP-Cron job: delete log files older than 30 days.
 */
function university_cleanup_track_logs() {
	$days  = (int) apply_filters( 'university_track_log_days', 30 );
	$limit = time() - ( max( 1, $days ) * DAY_IN_SECONDS );
	$files = glob( dirname( university_track_log_file() ) . '/data-track-*.log' );

	foreach ( (array) $files as $file ) {
		if ( filemtime( $file ) < $limit ) {
			wp_delete_file( $file );
		}
	}
}
add_action( 'university_cleanup_track_logs', 'university_cleanup_track_logs' );

/**
 * Schedule the cleanup job once.
 */
function university_schedule_log_cleanup() {
	if ( ! wp_next_scheduled( 'university_cleanup_track_logs' ) ) {
		wp_schedule_event( time() + HOUR_IN_SECONDS, 'daily', 'university_cleanup_track_logs' );
	}
}
add_action( 'init', 'university_schedule_log_cleanup' );

/**
 * Remove the cleanup job when the theme is switched off.
 */
function university_unschedule_log_cleanup() {
	wp_clear_scheduled_hook( 'university_cleanup_track_logs' );
}
add_action( 'switch_theme', 'university_unschedule_log_cleanup' );

/**
 * Front-end tracking script (all pages).
 */
function university_enqueue_tracking() {
	wp_enqueue_script(
		'university-tracking',
		UNIVERSITY_URI . '/assets/js/tracking.js',
		array(),
		university_asset_version( 'assets/js/tracking.js' ),
		array(
			'in_footer' => true,
			'strategy'  => 'defer',
		)
	);

	wp_add_inline_script(
		'university-tracking',
		'window.universityTracking = ' . wp_json_encode(
			array(
				'endpoint' => add_query_arg( '_wpnonce', wp_create_nonce( 'wp_rest' ), rest_url( 'programs/v1/track' ) ),
			)
		) . ';',
		'before'
	);
}
add_action( 'wp_enqueue_scripts', 'university_enqueue_tracking' );
