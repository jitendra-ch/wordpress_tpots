<?php
/**
 * Programme listing with the Interactivity API filter.
 *
 * The same data function feeds the first server render and the REST route,
 * so the page looks the same with or without JavaScript.
 *
 * @package University_Programs
 */

defined( 'ABSPATH' ) || exit;

/**
 * Card data for one program (used by the REST API and the initial state).
 *
 * @param int $post_id Program ID.
 * @return array
 */
function university_program_card_data( $post_id ) {
	$meta  = university_get_program_meta( $post_id );
	$title = get_the_title( $post_id );

	return array(
		'id'       => (int) $post_id,
		'title'    => html_entity_decode( $title, ENT_QUOTES, get_bloginfo( 'charset' ) ),
		'link'     => get_permalink( $post_id ),
		'image'    => (string) get_the_post_thumbnail_url( $post_id, 'university-card' ),
		'alt'      => html_entity_decode( $title, ENT_QUOTES, get_bloginfo( 'charset' ) ),
		'year'     => $meta['academic_year'],
		'duration' => $meta['duration'],
		'track'    => wp_json_encode( program_track_payload( 'link', get_post_field( 'post_name', $post_id ), 'programme-listing', 'componentCard' ) ),
	);
}

/**
 * Program IDs of one type, in admin order.
 *
 * @param int $term_id Program type term ID.
 * @return int[]
 */
function university_program_ids_by_type( $term_id ) {
	return get_posts(
		array(
			'post_type'      => 'program',
			'posts_per_page' => 50,
			'fields'         => 'ids',
			'no_found_rows'  => true,
			'orderby'        => array(
				'menu_order' => 'ASC',
				'title'      => 'ASC',
			),
			'tax_query'      => array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_tax_query -- Result is cached.
				array(
					'taxonomy'         => 'program-type',
					'field'            => 'term_id',
					'terms'            => (int) $term_id,
					'include_children' => true,
				),
			),
		)
	);
}

/**
 * Program IDs of one type, cached per type (used by "Related Programmes").
 *
 * @param WP_Term $term Program type.
 * @return int[]
 */
function university_cached_program_ids_by_type( $term ) {
	$cache_key = 'university_program_ids_' . $term->slug;
	$ids       = get_transient( $cache_key );

	if ( ! is_array( $ids ) ) {
		$ids = array_map( 'intval', university_program_ids_by_type( $term->term_id ) );
		set_transient( $cache_key, $ids, DAY_IN_SECONDS );
	}

	return $ids;
}

/**
 * Other programs of the same type as this one.
 *
 * @param int $post_id Program ID.
 * @param int $count   How many to return.
 * @return int[]
 */
function university_get_related_program_ids( $post_id, $count = 3 ) {
	$type = university_get_program_type( $post_id );

	if ( ! $type ) {
		return array();
	}

	$ids = array_diff( university_cached_program_ids_by_type( $type ), array( (int) $post_id ) );

	return array_slice( array_values( $ids ), 0, $count );
}

/**
 * Listing data: one group per program type ("All"), or a single group.
 *
 * Cached in a transient; the cache is cleared when programs or types change.
 *
 * @param string $type Program type slug, or '' for all.
 * @return array type, typeName, title, groups.
 */
function university_programme_listing_data( $type = '' ) {
	$cache_key = 'university_programmes_' . ( $type ? $type : 'all' );
	$cached    = get_transient( $cache_key );

	if ( is_array( $cached ) ) {
		return $cached;
	}

	$term   = $type ? get_term_by( 'slug', $type, 'program-type' ) : null;
	$terms  = $term ? array( $term ) : university_get_program_types();
	$groups = array();

	foreach ( $terms as $item ) {
		$ids = university_program_ids_by_type( $item->term_id );

		if ( ! $ids && ! $term ) {
			continue;
		}

		$groups[] = array(
			'slug'        => $item->slug,
			/* translators: %s: program type name. */
			'heading'     => sprintf( __( '%s Programmes', 'university-programs' ), $item->name ),
			'showHeading' => ! $term,
			'programs'    => array_map( 'university_program_card_data', $ids ),
		);
	}

	$data = array(
		'type'     => $term ? $term->slug : '',
		'typeName' => $term ? $term->name : '',
		/* translators: %s: program type name. */
		'title'    => $term ? sprintf( __( '%s Programmes', 'university-programs' ), $term->name ) : __( 'Our Programmes', 'university-programs' ),
		'groups'   => $groups,
	);

	set_transient( $cache_key, $data, DAY_IN_SECONDS );

	return $data;
}

/**
 * Clear the listing cache.
 */
function university_clear_listing_cache() {
	delete_transient( 'university_programmes_all' );

	$slugs = get_terms(
		array(
			'taxonomy'   => 'program-type',
			'hide_empty' => false,
			'fields'     => 'slugs',
		)
	);

	if ( ! is_wp_error( $slugs ) ) {
		foreach ( $slugs as $slug ) {
			delete_transient( 'university_programmes_' . $slug );
			delete_transient( 'university_program_ids_' . $slug );
		}
	}
}
add_action( 'save_post_program', 'university_clear_listing_cache' );
add_action( 'deleted_post', 'university_clear_listing_cache' );
add_action( 'trashed_post', 'university_clear_listing_cache' );
add_action( 'set_object_terms', 'university_clear_listing_cache' );
add_action( 'created_program-type', 'university_clear_listing_cache' );
add_action( 'edited_program-type', 'university_clear_listing_cache' );
add_action( 'delete_program-type', 'university_clear_listing_cache' );

/**
 * REST route used by the filter: GET /wp-json/programs/v1/programs?type=slug.
 */
function university_register_programmes_route() {
	register_rest_route(
		'programs/v1',
		'/programs',
		array(
			'methods'             => WP_REST_Server::READABLE,
			'callback'            => 'university_rest_get_programmes',
			// Public, read-only data that is already shown on the public listing pages.
			'permission_callback' => '__return_true',
			'args'                => array(
				'type' => array(
					'type'              => 'string',
					'default'           => '',
					'sanitize_callback' => 'sanitize_key',
					'validate_callback' => 'university_validate_program_type_param',
				),
			),
		)
	);
}
add_action( 'rest_api_init', 'university_register_programmes_route' );

/**
 * Allow '' (all) or an existing program type slug.
 *
 * @param string $value Requested type.
 * @return bool
 */
function university_validate_program_type_param( $value ) {
	return '' === $value || (bool) term_exists( sanitize_key( $value ), 'program-type' );
}

/**
 * REST callback.
 *
 * @param WP_REST_Request $request Request.
 * @return WP_REST_Response
 */
function university_rest_get_programmes( $request ) {
	return rest_ensure_response( university_programme_listing_data( $request->get_param( 'type' ) ) );
}

/**
 * Load the Interactivity API view module on the listing pages.
 */
function university_enqueue_listing_module() {
	if ( ! is_post_type_archive( 'program' ) && ! is_tax( 'program-type' ) ) {
		return;
	}

	$asset_file = UNIVERSITY_DIR . '/build/frontend/view.asset.php';
	if ( ! file_exists( $asset_file ) ) {
		return;
	}

	$asset = require $asset_file;

	wp_enqueue_script_module(
		'university-programmes-view',
		UNIVERSITY_URI . '/build/frontend/view.js',
		$asset['dependencies'],
		$asset['version']
	);
}
add_action( 'wp_enqueue_scripts', 'university_enqueue_listing_module' );

/**
 * Derived state used by the directives, so the server output already has the
 * right active filter, aria-current and empty message. The same values are
 * worked out again in src/frontend/view.js after a filter click.
 *
 * @return array Closures keyed by state name.
 */
function university_listing_derived_state() {
	return array(
		'isEmpty'                => function () {
			$state = wp_interactivity_state( 'university/programmes' );
			foreach ( $state['groups'] as $group ) {
				if ( ! empty( $group['programs'] ) ) {
					return false;
				}
			}
			return true;
		},
		'isFilterActive'         => function () {
			$state   = wp_interactivity_state( 'university/programmes' );
			$context = wp_interactivity_get_context();
			return isset( $context['filter']['type'] ) && $context['filter']['type'] === $state['type'];
		},
		'filterCurrent'          => function () {
			$state   = wp_interactivity_state( 'university/programmes' );
			$context = wp_interactivity_get_context();
			return isset( $context['filter']['type'] ) && $context['filter']['type'] === $state['type'] ? 'page' : false;
		},
		'programmesCrumbCurrent' => function () {
			$state = wp_interactivity_state( 'university/programmes' );
			return '' === $state['type'] ? 'page' : false;
		},
	);
}

/**
 * Print the listing (banner, breadcrumbs, filter bar and cards).
 *
 * Sets the initial Interactivity state and runs the server-side directive
 * processing, which classic themes have to do themselves.
 *
 * @param string $type Program type slug, or '' for all.
 */
function university_render_programme_listing( $type = '' ) {
	$data = university_programme_listing_data( $type );

	wp_interactivity_state(
		'university/programmes',
		array_merge(
			$data,
			array(
				'isLoading'     => false,
				'hasError'      => false,
				'initialType'   => $data['type'],
				'restUrl'       => rest_url( 'programs/v1/programs' ),
				'titleTemplate' => '%s – ' . html_entity_decode( get_bloginfo( 'name' ), ENT_QUOTES, get_bloginfo( 'charset' ) ),
			),
			university_listing_derived_state()
		)
	);

	ob_start();
	get_template_part( 'template-parts/programme-listing', null, array( 'data' => $data ) );
	$html = ob_get_clean();

	echo wp_interactivity_process_directives( $html ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Template output is escaped; processing only fills directive values.
}
