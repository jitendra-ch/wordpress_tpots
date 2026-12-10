<?php
/**
 * "Register your interest" lead form.
 *
 * The form posts to admin-post.php. With JavaScript it is sent with fetch()
 * and gets a JSON reply; without JavaScript the visitor is redirected back.
 * Submissions are saved as private "program_lead" posts.
 *
 * @package University_Programs
 */

defined( 'ABSPATH' ) || exit;

/**
 * Register the private post type that stores leads.
 */
function university_register_lead_post_type() {
	register_post_type(
		'program_lead',
		array(
			'labels'          => array(
				'name'          => __( 'Leads', 'university-programs' ),
				'singular_name' => __( 'Lead', 'university-programs' ),
				'all_items'     => __( 'Leads', 'university-programs' ),
				'edit_item'     => __( 'View Lead', 'university-programs' ),
			),
			'public'          => false,
			'show_ui'         => true,
			'show_in_menu'    => 'edit.php?post_type=program',
			'show_in_rest'    => false,
			'supports'        => array( 'title' ),
			'capability_type' => 'post',
			'capabilities'    => array( 'create_posts' => 'do_not_allow' ),
			'map_meta_cap'    => true,
		)
	);
}
add_action( 'init', 'university_register_lead_post_type' );

/**
 * Options for "I am enquiring as".
 *
 * @return array
 */
function university_lead_enquirer_types() {
	return array(
		'student'      => __( 'Student', 'university-programs' ),
		'parent'       => __( 'Parent / Guardian', 'university-programs' ),
		'counsellor'   => __( 'Teacher / Counsellor', 'university-programs' ),
		'professional' => __( 'Working professional', 'university-programs' ),
	);
}

/**
 * Countries and their cities.
 *
 * @return array Country => list of cities.
 */
function university_lead_locations() {
	return apply_filters(
		'university_lead_locations',
		array(
			'India'                => array( 'Mumbai', 'Delhi', 'Bengaluru', 'Pune', 'Hyderabad', 'Chennai', 'Kolkata', 'Ahmedabad' ),
			'United Arab Emirates' => array( 'Dubai', 'Abu Dhabi', 'Sharjah' ),
			'Nepal'                => array( 'Kathmandu', 'Pokhara' ),
			'Sri Lanka'            => array( 'Colombo', 'Kandy' ),
			'Bangladesh'           => array( 'Dhaka', 'Chittagong' ),
		)
	);
}

/**
 * Programs grouped by program type, for the "Programme of interest" select.
 *
 * @return array Term slug => array( 'term' => WP_Term, 'programs' => WP_Post[] ).
 */
function university_lead_programmes() {
	$groups = array();

	foreach ( university_get_program_types() as $term ) {
		$groups[ $term->slug ] = array(
			'term'     => $term,
			'programs' => get_posts(
				array(
					'post_type'      => 'program',
					'posts_per_page' => 50,
					'orderby'        => array(
						'menu_order' => 'ASC',
						'title'      => 'ASC',
					),
					'tax_query'      => array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_tax_query -- Small, cached list.
						array(
							'taxonomy' => 'program-type',
							'field'    => 'term_id',
							'terms'    => $term->term_id,
						),
					),
				)
			),
		);
	}

	return $groups;
}

/**
 * Validate the submitted lead.
 *
 * @param array $data Raw $_POST data (unslashed).
 * @return array array( 'values' => array, 'errors' => array( field => message ) ).
 */
function university_validate_lead( $data ) {
	$required = __( 'This field is required.', 'university-programs' );
	$invalid  = __( 'Please choose a valid option.', 'university-programs' );
	$errors   = array();

	$values = array(
		'enquiring_as' => isset( $data['enquiring_as'] ) ? sanitize_key( $data['enquiring_as'] ) : '',
		'level'        => isset( $data['level'] ) ? sanitize_title( $data['level'] ) : '',
		'programme'    => isset( $data['programme'] ) ? absint( $data['programme'] ) : 0,
		'first_name'   => isset( $data['first_name'] ) ? sanitize_text_field( $data['first_name'] ) : '',
		'last_name'    => isset( $data['last_name'] ) ? sanitize_text_field( $data['last_name'] ) : '',
		'country'      => isset( $data['country'] ) ? sanitize_text_field( $data['country'] ) : '',
		'city'         => isset( $data['city'] ) ? sanitize_text_field( $data['city'] ) : '',
		'phone'        => isset( $data['phone'] ) ? sanitize_text_field( $data['phone'] ) : '',
		'email'        => isset( $data['email'] ) ? sanitize_email( $data['email'] ) : '',
	);

	foreach ( $values as $field => $value ) {
		if ( empty( $value ) ) {
			$errors[ $field ] = $required;
		}
	}

	if ( $values['enquiring_as'] && ! array_key_exists( $values['enquiring_as'], university_lead_enquirer_types() ) ) {
		$errors['enquiring_as'] = $invalid;
	}

	$level = $values['level'] ? get_term_by( 'slug', $values['level'], 'program-type' ) : false;
	if ( $values['level'] && ! $level ) {
		$errors['level'] = $invalid;
	}

	if ( $values['programme'] ) {
		$program = get_post( $values['programme'] );

		if ( ! $program || 'program' !== $program->post_type || 'publish' !== $program->post_status
			|| ( $level && ! has_term( $level->term_id, 'program-type', $program ) ) ) {
			$errors['programme'] = $invalid;
		}
	}

	$locations = university_lead_locations();
	if ( $values['country'] && ! isset( $locations[ $values['country'] ] ) ) {
		$errors['country'] = $invalid;
	} elseif ( $values['city'] && $values['country'] && ! in_array( $values['city'], $locations[ $values['country'] ], true ) ) {
		$errors['city'] = $invalid;
	}

	foreach ( array( 'first_name', 'last_name' ) as $field ) {
		if ( mb_strlen( $values[ $field ] ) > 60 ) {
			$errors[ $field ] = __( 'Please use 60 characters or fewer.', 'university-programs' );
		}
	}

	$digits = preg_replace( '/\D/', '', $values['phone'] );
	if ( $values['phone'] && ( strlen( $digits ) < 10 || strlen( $digits ) > 15 ) ) {
		$errors['phone'] = __( 'Please enter a valid phone number.', 'university-programs' );
	}

	if ( $values['email'] && ! is_email( $values['email'] ) ) {
		$errors['email'] = __( 'Please enter a valid email address.', 'university-programs' );
	}

	return array(
		'values' => $values,
		'errors' => $errors,
	);
}

/**
 * Handle the form submission (logged-in and logged-out visitors).
 */
function university_handle_lead_submission() {
	$is_json  = wp_is_json_request();
	$redirect = wp_get_referer() ? wp_get_referer() : home_url( '/' );

	$respond = function ( $success, $message, $errors = array() ) use ( $is_json, $redirect ) {
		if ( $is_json ) {
			$payload = array(
				'message' => $message,
				'errors'  => $errors,
			);
			if ( $success ) {
				wp_send_json_success( $payload );
			}
			wp_send_json_error( $payload, 400 );
		}

		$url = add_query_arg( 'enquiry', $success ? 'sent' : 'error', $redirect );
		wp_safe_redirect( $url . '#enquire' );
		exit;
	};

	$nonce = isset( $_POST['university_lead_nonce'] ) ? sanitize_text_field( wp_unslash( $_POST['university_lead_nonce'] ) ) : '';
	if ( ! wp_verify_nonce( $nonce, 'university_lead' ) ) {
		$respond( false, __( 'Your session has expired. Please reload the page and try again.', 'university-programs' ) );
	}

	// Honeypot: real visitors never fill this hidden field.
	if ( ! empty( $_POST['website'] ) ) {
		$respond( true, '' );
	}

	// Simple rate limit: 5 submissions per 10 minutes per visitor.
	$ip       = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';
	$rate_key = 'university_lead_' . md5( wp_salt() . $ip );
	$count    = (int) get_transient( $rate_key );
	if ( $count >= 5 ) {
		$respond( false, __( 'Too many requests. Please try again in a few minutes.', 'university-programs' ) );
	}

	$result = university_validate_lead( wp_unslash( $_POST ) );

	if ( $result['errors'] ) {
		$respond( false, __( 'Please check the highlighted fields.', 'university-programs' ), $result['errors'] );
	}

	$values  = $result['values'];
	$lead_id = wp_insert_post(
		array(
			'post_type'   => 'program_lead',
			'post_status' => 'private',
			'post_title'  => sprintf( '%1$s %2$s - %3$s', $values['first_name'], $values['last_name'], get_the_title( $values['programme'] ) ),
			'meta_input'  => array(
				'lead_enquiring_as' => $values['enquiring_as'],
				'lead_level'        => $values['level'],
				'lead_programme'    => $values['programme'],
				'lead_first_name'   => $values['first_name'],
				'lead_last_name'    => $values['last_name'],
				'lead_country'      => $values['country'],
				'lead_city'         => $values['city'],
				'lead_phone'        => $values['phone'],
				'lead_email'        => $values['email'],
			),
		),
		true
	);

	if ( is_wp_error( $lead_id ) ) {
		$respond( false, __( 'Something went wrong. Please try again.', 'university-programs' ) );
	}

	set_transient( $rate_key, $count + 1, 10 * MINUTE_IN_SECONDS );

	$respond( true, __( 'Thank you for registering your interest', 'university-programs' ) );
}
add_action( 'admin_post_university_lead', 'university_handle_lead_submission' );
add_action( 'admin_post_nopriv_university_lead', 'university_handle_lead_submission' );

/**
 * Show the lead details on the lead edit screen.
 */
function university_lead_meta_box() {
	add_meta_box( 'university-lead-details', __( 'Lead details', 'university-programs' ), 'university_render_lead_meta_box', 'program_lead', 'normal', 'high' );
}
add_action( 'add_meta_boxes', 'university_lead_meta_box' );

/**
 * Lead details table (read only).
 *
 * @param WP_Post $post Lead post.
 */
function university_render_lead_meta_box( $post ) {
	$types   = university_lead_enquirer_types();
	$type    = get_post_meta( $post->ID, 'lead_enquiring_as', true );
	$details = array(
		array( __( 'Name', 'university-programs' ), get_post_meta( $post->ID, 'lead_first_name', true ) . ' ' . get_post_meta( $post->ID, 'lead_last_name', true ) ),
		array( __( 'Email', 'university-programs' ), get_post_meta( $post->ID, 'lead_email', true ) ),
		array( __( 'Phone', 'university-programs' ), get_post_meta( $post->ID, 'lead_phone', true ) ),
		array( __( 'Enquiring as', 'university-programs' ), isset( $types[ $type ] ) ? $types[ $type ] : '' ),
		array( __( 'Level', 'university-programs' ), get_post_meta( $post->ID, 'lead_level', true ) ),
		array( __( 'Programme', 'university-programs' ), get_the_title( (int) get_post_meta( $post->ID, 'lead_programme', true ) ) ),
		array( __( 'Location', 'university-programs' ), get_post_meta( $post->ID, 'lead_city', true ) . ', ' . get_post_meta( $post->ID, 'lead_country', true ) ),
		array( __( 'Submitted on', 'university-programs' ), get_the_date( 'j M Y, H:i', $post ) ),
	);

	echo '<table class="widefat striped"><tbody>';
	foreach ( $details as $detail ) {
		printf( '<tr><th scope="row" style="width:160px">%1$s</th><td>%2$s</td></tr>', esc_html( $detail[0] ), esc_html( $detail[1] ) );
	}
	echo '</tbody></table>';
}

/**
 * Print the modal once, in the footer.
 */
function university_print_lead_modal() {
	get_template_part( 'template-parts/lead-modal' );
}
add_action( 'wp_footer', 'university_print_lead_modal', 5 );
