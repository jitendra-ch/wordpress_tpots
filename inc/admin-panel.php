<?php
/**
 * Program details panel in the admin (React app from src/admin).
 *
 * The React app keeps its state in one hidden field as JSON. On save the
 * JSON is checked (nonce, capability), validated and sanitized here.
 *
 * @package University_Programs
 */

defined( 'ABSPATH' ) || exit;

/**
 * Add the panel to the program edit screen.
 */
function university_add_program_panel() {
	add_meta_box(
		'university-program-details',
		__( 'Program Details', 'university-programs' ),
		'university_render_program_panel',
		'program',
		'normal',
		'high'
	);

	// The default "Custom Fields" box would show the same meta as plain inputs.
	remove_meta_box( 'postcustom', 'program', 'normal' );
}
add_action( 'add_meta_boxes_program', 'university_add_program_panel' );

/**
 * Data passed to the React app.
 *
 * @param int $post_id Program ID.
 * @return array
 */
function university_program_panel_data( $post_id ) {
	$meta     = university_get_program_meta( $post_id );
	$sections = array();

	foreach ( $meta['sections'] as $section ) {
		$image_id   = absint( $section['image_id'] );
		$sections[] = array(
			'title'       => $section['title'],
			'description' => $section['description'],
			'image_id'    => $image_id,
			'image_url'   => $image_id ? (string) wp_get_attachment_image_url( $image_id, 'medium' ) : '',
		);
	}

	return array(
		'academic_year' => $meta['academic_year'],
		'duration'      => $meta['duration'],
		'sections'      => $sections,
	);
}

/**
 * Panel markup: mount point, nonce and the hidden JSON field.
 *
 * @param WP_Post $post Program being edited.
 */
function university_render_program_panel( $post ) {
	$data = university_program_panel_data( $post->ID );

	wp_nonce_field( 'university_save_program', 'university_program_nonce' );
	?>
	<input type="hidden" id="university-program-data" name="university_program_data" value="<?php echo esc_attr( wp_json_encode( $data ) ); ?>">
	<div id="university-program-panel" class="up-panel-root">
		<p class="up-panel-loading"><?php esc_html_e( 'Loading program fields…', 'university-programs' ); ?></p>
	</div>
	<noscript><p><?php esc_html_e( 'JavaScript is required to edit the program details.', 'university-programs' ); ?></p></noscript>
	<?php
}

/**
 * Load the React app and the media library on the program edit screen only.
 *
 * @param string $hook_suffix Current admin page.
 */
function university_enqueue_program_panel( $hook_suffix ) {
	if ( ! in_array( $hook_suffix, array( 'post.php', 'post-new.php' ), true ) || 'program' !== get_current_screen()->post_type ) {
		return;
	}

	$asset_file = UNIVERSITY_DIR . '/build/admin/index.asset.php';
	if ( ! file_exists( $asset_file ) ) {
		return;
	}

	$asset = require $asset_file;

	wp_enqueue_media();

	wp_enqueue_script(
		'university-program-panel',
		UNIVERSITY_URI . '/build/admin/index.js',
		$asset['dependencies'],
		$asset['version'],
		true
	);
	wp_set_script_translations( 'university-program-panel', 'university-programs' );

	wp_enqueue_style(
		'university-program-panel',
		UNIVERSITY_URI . '/build/admin/style-index.css',
		array(),
		$asset['version']
	);
}
add_action( 'admin_enqueue_scripts', 'university_enqueue_program_panel' );

/**
 * Validate and save the panel data.
 *
 * @param int $post_id Program ID.
 */
function university_save_program_panel( $post_id ) {
	if ( ! isset( $_POST['university_program_nonce'], $_POST['university_program_data'] ) ) {
		return;
	}

	$nonce = sanitize_text_field( wp_unslash( $_POST['university_program_nonce'] ) );
	if ( ! wp_verify_nonce( $nonce, 'university_save_program' ) ) {
		return;
	}

	if ( ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || wp_is_post_revision( $post_id ) ) {
		return;
	}

	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	// The JSON is decoded first and every value is sanitized below.
	$raw  = wp_unslash( $_POST['university_program_data'] ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
	$data = json_decode( $raw, true );

	if ( ! is_array( $data ) ) {
		university_add_panel_notice( __( 'Program details could not be read and were not saved.', 'university-programs' ) );
		return;
	}

	$errors = array();

	$year = isset( $data['academic_year'] ) ? university_sanitize_short_text( $data['academic_year'] ) : '';
	$year = str_replace( '–', '-', $year ); // Accept "2025–26" as typed from the hint.
	if ( '' === $year || university_is_valid_academic_year( $year ) ) {
		update_post_meta( $post_id, 'program_academic_year', $year );
	} else {
		$errors[] = __( 'Academic year must look like 2025-26, so it was not changed.', 'university-programs' );
	}

	$duration = isset( $data['duration'] ) ? university_sanitize_short_text( $data['duration'] ) : '';
	update_post_meta( $post_id, 'program_duration', $duration );

	$sections = isset( $data['sections'] ) ? university_sanitize_content_sections( $data['sections'] ) : array();
	if ( isset( $data['sections'] ) && is_array( $data['sections'] ) && count( $sections ) < count( $data['sections'] ) ) {
		$errors[] = __( 'Empty content sections were removed.', 'university-programs' );
	}
	update_post_meta( $post_id, 'program_content_sections', $sections );

	foreach ( $errors as $error ) {
		university_add_panel_notice( $error );
	}
}
add_action( 'save_post_program', 'university_save_program_panel' );

/**
 * Check the "2025-26" academic year format (second year follows the first).
 *
 * @param string $year Value to check.
 * @return bool
 */
function university_is_valid_academic_year( $year ) {
	if ( ! preg_match( '/^(\d{4})-(\d{2})$/', $year, $parts ) ) {
		return false;
	}

	return ( (int) $parts[1] + 1 ) % 100 === (int) $parts[2];
}

/**
 * Keep a message to show after the redirect that follows saving.
 *
 * @param string $message Notice text.
 */
function university_add_panel_notice( $message ) {
	$key     = 'university_panel_notices_' . get_current_user_id();
	$notices = get_transient( $key );
	$notices = is_array( $notices ) ? $notices : array();

	$notices[] = $message;
	set_transient( $key, $notices, MINUTE_IN_SECONDS );
}

/**
 * Show saved panel notices on the program screen.
 */
function university_show_panel_notices() {
	$screen = get_current_screen();
	if ( ! $screen || 'program' !== $screen->post_type ) {
		return;
	}

	$key     = 'university_panel_notices_' . get_current_user_id();
	$notices = get_transient( $key );

	if ( ! is_array( $notices ) ) {
		return;
	}

	delete_transient( $key );

	foreach ( $notices as $notice ) {
		printf( '<div class="notice notice-warning is-dismissible"><p>%s</p></div>', esc_html( $notice ) );
	}
}
add_action( 'admin_notices', 'university_show_panel_notices' );
