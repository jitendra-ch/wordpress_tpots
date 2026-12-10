<?php
/**
 * Program post type and Program Type taxonomy.
 *
 * @package University_Programs
 */

defined( 'ABSPATH' ) || exit;

/**
 * Register the "program" post type.
 */
function university_register_program_post_type() {
	$labels = array(
		'name'               => __( 'Programs', 'university-programs' ),
		'singular_name'      => __( 'Program', 'university-programs' ),
		'menu_name'          => __( 'Programs', 'university-programs' ),
		'add_new'            => __( 'Add New', 'university-programs' ),
		'add_new_item'       => __( 'Add New Program', 'university-programs' ),
		'edit_item'          => __( 'Edit Program', 'university-programs' ),
		'new_item'           => __( 'New Program', 'university-programs' ),
		'view_item'          => __( 'View Program', 'university-programs' ),
		'search_items'       => __( 'Search Programs', 'university-programs' ),
		'not_found'          => __( 'No programs found.', 'university-programs' ),
		'not_found_in_trash' => __( 'No programs found in Trash.', 'university-programs' ),
		'all_items'          => __( 'All Programs', 'university-programs' ),
		'archives'           => __( 'Programmes', 'university-programs' ),
	);

	register_post_type(
		'program',
		array(
			'labels'        => $labels,
			'public'        => true,
			'show_in_rest'  => true,
			'menu_icon'     => 'dashicons-welcome-learn-more',
			'menu_position' => 20,
			'supports'      => array( 'title', 'editor', 'excerpt', 'thumbnail', 'custom-fields', 'page-attributes' ),
			'has_archive'   => 'programmes',
			'rewrite'       => array(
				'slug'       => 'programmes',
				'with_front' => false,
			),
		)
	);
}
add_action( 'init', 'university_register_program_post_type' );

/**
 * Register the hierarchical "program-type" taxonomy.
 *
 * Term URLs (/programmes/{term}) are added in inc/routing.php so they do
 * not clash with single program URLs, so the default rewrite is disabled.
 */
function university_register_program_type_taxonomy() {
	$labels = array(
		'name'          => __( 'Program Types', 'university-programs' ),
		'singular_name' => __( 'Program Type', 'university-programs' ),
		'menu_name'     => __( 'Program Types', 'university-programs' ),
		'all_items'     => __( 'All Program Types', 'university-programs' ),
		'edit_item'     => __( 'Edit Program Type', 'university-programs' ),
		'add_new_item'  => __( 'Add New Program Type', 'university-programs' ),
		'parent_item'   => __( 'Parent Program Type', 'university-programs' ),
		'search_items'  => __( 'Search Program Types', 'university-programs' ),
	);

	register_taxonomy(
		'program-type',
		array( 'program' ),
		array(
			'labels'            => $labels,
			'hierarchical'      => true,
			'public'            => true,
			'show_in_rest'      => true,
			'show_admin_column' => true,
			'query_var'         => 'program-type',
			'rewrite'           => false,
		)
	);
}
add_action( 'init', 'university_register_program_type_taxonomy' );

/**
 * Default program types created on theme activation.
 *
 * @return array Slug => name.
 */
function university_default_program_types() {
	return array(
		'undergraduate' => __( 'Undergraduate', 'university-programs' ),
		'postgraduate'  => __( 'Postgraduate', 'university-programs' ),
	);
}

/**
 * Create the default terms (if missing) and flush rewrite rules.
 *
 * The brief asks for a flush "on activation". For a theme that is
 * the after_switch_theme hook.
 */
function university_activate_theme() {
	university_register_program_post_type();
	university_register_program_type_taxonomy();

	$order = 1;
	foreach ( university_default_program_types() as $slug => $name ) {
		$term = term_exists( $slug, 'program-type' );

		if ( ! $term ) {
			$term = wp_insert_term( $name, 'program-type', array( 'slug' => $slug ) );
		}

		if ( ! is_wp_error( $term ) && ! get_term_meta( (int) $term['term_id'], 'sort_order', true ) ) {
			update_term_meta( (int) $term['term_id'], 'sort_order', $order );
		}
		++$order;
	}

	flush_rewrite_rules();
}
add_action( 'after_switch_theme', 'university_activate_theme' );

/**
 * Program types in display order (term meta "sort_order", then name).
 *
 * @param array $args Extra get_terms() arguments.
 * @return WP_Term[]
 */
function university_get_program_types( $args = array() ) {
	$terms = get_terms(
		wp_parse_args(
			$args,
			array(
				'taxonomy'   => 'program-type',
				'hide_empty' => false,
				'parent'     => 0,
			)
		)
	);

	if ( is_wp_error( $terms ) ) {
		return array();
	}

	usort(
		$terms,
		function ( $a, $b ) {
			$order_a = university_program_type_order( $a->term_id );
			$order_b = university_program_type_order( $b->term_id );

			if ( $order_a === $order_b ) {
				return strcmp( $a->name, $b->name );
			}

			return $order_a < $order_b ? -1 : 1;
		}
	);

	return $terms;
}

/**
 * Sort position of a program type. Terms without a value go last.
 *
 * @param int $term_id Term ID.
 * @return int
 */
function university_program_type_order( $term_id ) {
	$order = (int) get_term_meta( $term_id, 'sort_order', true );

	return $order > 0 ? $order : 999;
}
