<?php
/**
 * WP-CLI command to create the sample programs.
 *
 * Usage: wp programs seed
 *
 * @package University_Programs
 */

defined( 'ABSPATH' ) || exit;

/**
 * Sample program data. Images are bundled in assets/images.
 *
 * @return array
 */
function university_sample_programs() {
	$overview = 'The programme combines lectures, workshops and real projects with industry partners. Teaching follows the University of Aberdeen curriculum, delivered on our Mumbai campus.';
	$careers  = 'Graduates move into roles with leading companies in India and abroad. Our careers team supports you with internships, CV reviews and interview preparation.';

	$programs = array(
		array( 'undergraduate', 'Bachelor of Computer Applications (BCA)', 'bachelor-of-computer-applications', 'programme-bca.jpg', '3 Years', 'Learn programming, software development, and modern technologies through practical, industry-focused education.' ),
		array( 'undergraduate', 'Bachelor of Engineering (B.E.)', 'bachelor-of-engineering', 'programme-be.jpg', '4 Years', 'Gain technical knowledge and practical engineering skills to solve real-world challenges.' ),
		array( 'undergraduate', 'Bachelor of Business Administration (BBA)', 'bachelor-of-business-administration', 'postgraduate-programmes.jpg', '3 Years', 'Build a strong base in management, marketing and finance with a global business outlook.' ),
		array( 'undergraduate', 'BSc Data Science', 'bsc-data-science', 'undergraduate-programmes.jpg', '3 Years', 'Turn data into decisions with statistics, programming and machine learning.' ),
		array( 'undergraduate', 'BA Economics', 'ba-economics', 'programme-city-west.jpg', '3 Years', 'Understand markets, policy and development with a focus on the Indian economy.' ),
		array( 'postgraduate', 'Master of Business Administration (MBA)', 'master-of-business-administration', 'postgraduate-programmes.jpg', '2 Years', 'Develop the leadership and strategic skills needed to manage organisations in a global market.' ),
		array( 'postgraduate', 'MSc Artificial Intelligence', 'msc-artificial-intelligence', 'undergraduate-programmes.jpg', '1 Year', 'Study machine learning, deep learning and responsible AI with hands-on lab projects.' ),
		array( 'postgraduate', 'MSc Data Analytics', 'msc-data-analytics', 'programme-bca.jpg', '1 Year', 'Learn advanced analytics, visualisation and big data tools used across industries.' ),
		array( 'postgraduate', 'MSc Finance and Investment', 'msc-finance-and-investment', 'programme-be.jpg', '1 Year', 'Prepare for careers in banking, investment and corporate finance.' ),
		array( 'postgraduate', 'MA International Relations', 'ma-international-relations', 'programme-city-east.jpg', '1 Year', 'Explore global politics, security and diplomacy from an Asian perspective.' ),
	);

	$data = array();

	foreach ( $programs as $index => $program ) {
		list( $type, $title, $slug, $image, $duration, $summary ) = $program;

		$data[] = array(
			'type'          => $type,
			'title'         => $title,
			'slug'          => $slug,
			'image'         => $image,
			'menu_order'    => $index,
			'excerpt'       => $summary,
			'content'       => '<!-- wp:paragraph --><p>' . $summary . ' ' . $overview . '</p><!-- /wp:paragraph -->',
			'academic_year' => '2025-26',
			'duration'      => $duration,
			'sections'      => array(
				array(
					'title'       => 'Programme Overview',
					'description' => $overview,
					'image'       => '',
				),
				array(
					'title'       => 'What You Will Study',
					'description' => 'Core modules in year one build the foundations. Later years add specialist options, a research project and a placement with an industry partner.',
					'image'       => 'careers-employability.jpg',
				),
				array(
					'title'       => 'Career Opportunities',
					'description' => $careers,
					'image'       => '',
				),
			),
		);
	}

	return $data;
}

/**
 * Import a bundled theme image into the media library once.
 *
 * @param string $file File name in assets/images.
 * @return int Attachment ID, or 0 on failure.
 */
function university_import_theme_image( $file ) {
	$existing = get_posts(
		array(
			'post_type'      => 'attachment',
			'post_status'    => 'inherit',
			'posts_per_page' => 1,
			'fields'         => 'ids',
			'meta_key'       => '_university_seed_file', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key -- One-off CLI command.
			'meta_value'     => $file, // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_value -- One-off CLI command.
		)
	);

	if ( $existing ) {
		return (int) $existing[0];
	}

	$source = UNIVERSITY_DIR . '/assets/images/' . $file;
	if ( ! file_exists( $source ) ) {
		return 0;
	}

	require_once ABSPATH . 'wp-admin/includes/file.php';
	require_once ABSPATH . 'wp-admin/includes/media.php';
	require_once ABSPATH . 'wp-admin/includes/image.php';

	$tmp = wp_tempnam( $file );
	copy( $source, $tmp );

	$attachment_id = media_handle_sideload(
		array(
			'name'     => $file,
			'tmp_name' => $tmp,
		),
		0
	);

	if ( is_wp_error( $attachment_id ) ) {
		wp_delete_file( $tmp );
		return 0;
	}

	update_post_meta( $attachment_id, '_university_seed_file', $file );

	return (int) $attachment_id;
}

/**
 * Create the program types and the 10 sample programs.
 *
 * Existing programs (same slug) are skipped, so the command is safe to run again.
 *
 * ## EXAMPLES
 *
 *     wp programs seed
 *
 * @param array $args       Positional arguments (unused).
 * @param array $assoc_args Named arguments (unused).
 */
function university_cli_seed_programs( $args, $assoc_args ) {
	university_activate_theme();

	$created = 0;

	foreach ( university_sample_programs() as $program ) {
		if ( get_page_by_path( $program['slug'], OBJECT, 'program' ) ) {
			WP_CLI::log( 'Skipped (exists): ' . $program['title'] );
			continue;
		}

		$post_id = wp_insert_post(
			array(
				'post_type'    => 'program',
				'post_status'  => 'publish',
				'post_title'   => $program['title'],
				'post_name'    => $program['slug'],
				'post_excerpt' => $program['excerpt'],
				'post_content' => $program['content'],
				'menu_order'   => $program['menu_order'],
			),
			true
		);

		if ( is_wp_error( $post_id ) ) {
			WP_CLI::warning( $program['title'] . ': ' . $post_id->get_error_message() );
			continue;
		}

		wp_set_object_terms( $post_id, $program['type'], 'program-type' );

		$thumbnail_id = university_import_theme_image( $program['image'] );
		if ( $thumbnail_id ) {
			set_post_thumbnail( $post_id, $thumbnail_id );
			update_post_meta( $thumbnail_id, '_wp_attachment_image_alt', $program['title'] );
		}

		$sections = array();
		foreach ( $program['sections'] as $section ) {
			$sections[] = array(
				'title'       => $section['title'],
				'description' => $section['description'],
				'image_id'    => $section['image'] ? university_import_theme_image( $section['image'] ) : 0,
			);
		}

		update_post_meta( $post_id, 'program_academic_year', $program['academic_year'] );
		update_post_meta( $post_id, 'program_duration', $program['duration'] );
		update_post_meta( $post_id, 'program_content_sections', $sections );

		++$created;
		WP_CLI::log( 'Created: ' . $program['title'] );
	}

	WP_CLI::success( sprintf( '%d program(s) created.', $created ) );
}
WP_CLI::add_command( 'programs seed', 'university_cli_seed_programs' );
