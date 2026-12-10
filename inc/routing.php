<?php
/**
 * Custom URLs for programs.
 *
 * /programmes                  All programs, grouped by program type.
 * /programmes/{program-type}   Programs of one type.
 * /programmes/{program-slug}   Single program (from the post type rewrite).
 *
 * Term rules are added at the top and only match real term slugs, so they
 * never catch a program URL. Program slugs that equal a term slug are changed
 * on save, so the two URL types can not collide.
 *
 * @package University_Programs
 */

defined( 'ABSPATH' ) || exit;

/**
 * URL base for programme pages, e.g. "programmes/".
 *
 * Includes the "index.php/" prefix when the site uses PATHINFO permalinks
 * (servers without mod_rewrite), the same way core builds post type URLs.
 *
 * @return string
 */
function university_programmes_base() {
	global $wp_rewrite;

	return $wp_rewrite->root . 'programmes/';
}

/**
 * Add rewrite rules for program type archives.
 */
function university_add_program_rewrite_rules() {
	$slugs = get_terms(
		array(
			'taxonomy'   => 'program-type',
			'hide_empty' => false,
			'fields'     => 'slugs',
		)
	);

	if ( is_wp_error( $slugs ) || empty( $slugs ) ) {
		return;
	}

	$base    = university_programmes_base();
	$pattern = implode( '|', array_map( 'preg_quote', $slugs ) );

	add_rewrite_rule(
		'^' . $base . '(' . $pattern . ')/page/([0-9]{1,})/?$',
		'index.php?program-type=$matches[1]&paged=$matches[2]',
		'top'
	);
	add_rewrite_rule(
		'^' . $base . '(' . $pattern . ')/?$',
		'index.php?program-type=$matches[1]',
		'top'
	);
}
add_action( 'init', 'university_add_program_rewrite_rules', 20 );

/**
 * Build pretty links for program type terms: /programmes/{term}/.
 *
 * @param string  $url      Term link.
 * @param WP_Term $term     Term object.
 * @param string  $taxonomy Taxonomy name.
 * @return string
 */
function university_program_type_link( $url, $term, $taxonomy ) {
	if ( 'program-type' !== $taxonomy || ! get_option( 'permalink_structure' ) ) {
		return $url;
	}

	return home_url( user_trailingslashit( university_programmes_base() . $term->slug ) );
}
add_filter( 'term_link', 'university_program_type_link', 10, 3 );

/**
 * Ask for a rewrite flush when program types change.
 */
function university_schedule_rewrite_flush() {
	update_option( 'university_flush_rewrite_rules', 1, false );
}
add_action( 'created_program-type', 'university_schedule_rewrite_flush' );
add_action( 'edited_program-type', 'university_schedule_rewrite_flush' );
add_action( 'delete_program-type', 'university_schedule_rewrite_flush' );

/**
 * Flush once, after the new rules have been added.
 */
function university_maybe_flush_rewrite_rules() {
	if ( get_option( 'university_flush_rewrite_rules' ) ) {
		delete_option( 'university_flush_rewrite_rules' );
		flush_rewrite_rules( false );
	}
}
add_action( 'init', 'university_maybe_flush_rewrite_rules', 99 );

/**
 * Stop a program from using a slug that belongs to a program type.
 *
 * @param string $slug        Unique slug.
 * @param int    $post_id     Post ID.
 * @param string $post_status Post status.
 * @param string $post_type   Post type.
 * @return string
 */
function university_unique_program_slug( $slug, $post_id, $post_status, $post_type ) {
	if ( 'program' === $post_type && ( term_exists( $slug, 'program-type' ) || 'page' === $slug ) ) {
		$slug .= '-programme';
	}

	return $slug;
}
add_filter( 'wp_unique_post_slug', 'university_unique_program_slug', 10, 4 );

/**
 * Stop a program type from using the slug of an existing program.
 *
 * @param string|WP_Error $term     Term name.
 * @param string          $taxonomy Taxonomy.
 * @param array|string    $args     Term arguments.
 * @return string|WP_Error
 */
function university_check_program_type_slug( $term, $taxonomy, $args = array() ) {
	if ( 'program-type' !== $taxonomy || is_wp_error( $term ) ) {
		return $term;
	}

	$slug = ! empty( $args['slug'] ) ? $args['slug'] : sanitize_title( $term );

	if ( get_page_by_path( $slug, OBJECT, 'program' ) || 'page' === $slug ) {
		return new WP_Error(
			'university_slug_taken',
			__( 'A program already uses this slug. Please choose another slug for the program type.', 'university-programs' )
		);
	}

	return $term;
}
add_filter( 'pre_insert_term', 'university_check_program_type_slug', 10, 3 );

/**
 * Show all programs on the listing pages, in the order set in the admin.
 *
 * @param WP_Query $query Main query.
 */
function university_program_archive_query( $query ) {
	if ( is_admin() || ! $query->is_main_query() ) {
		return;
	}

	if ( $query->is_post_type_archive( 'program' ) || $query->is_tax( 'program-type' ) ) {
		$query->set( 'post_type', 'program' );
		$query->set( 'posts_per_page', 50 );
		$query->set(
			'orderby',
			array(
				'menu_order' => 'ASC',
				'title'      => 'ASC',
			)
		);
	}
}
add_action( 'pre_get_posts', 'university_program_archive_query' );

/**
 * Title shown in the page banner for program listings.
 *
 * @return string
 */
function university_program_listing_title() {
	if ( is_tax( 'program-type' ) ) {
		/* translators: %s: program type name, e.g. Undergraduate. */
		return sprintf( __( '%s Programmes', 'university-programs' ), single_term_title( '', false ) );
	}

	return __( 'Our Programmes', 'university-programs' );
}

/**
 * Browser title for program listings, e.g. "Undergraduate Programmes - Site".
 *
 * @param array $parts Title parts.
 * @return array
 */
function university_program_document_title( $parts ) {
	if ( is_post_type_archive( 'program' ) || is_tax( 'program-type' ) ) {
		$parts['title'] = university_program_listing_title();
	}

	return $parts;
}
add_filter( 'document_title_parts', 'university_program_document_title' );
