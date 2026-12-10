<?php
/**
 * Program detail: other programs of the same type.
 *
 * @package University_Programs
 */

defined( 'ABSPATH' ) || exit;

$university_type = university_get_program_type( get_the_ID() );

if ( ! $university_type ) {
	return;
}

$university_related = get_posts(
	array(
		'post_type'      => 'program',
		'posts_per_page' => 3,
		'post__not_in'   => array( get_the_ID() ), // phpcs:ignore WordPressVIPMinimum.Performance.WPQueryParams.PostNotIn_post__not_in -- Excludes one post on a small list.
		'fields'         => 'ids',
		'orderby'        => array(
			'menu_order' => 'ASC',
			'title'      => 'ASC',
		),
		'tax_query'      => array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_tax_query -- Needed to find programs of the same type.
			array(
				'taxonomy' => 'program-type',
				'field'    => 'term_id',
				'terms'    => $university_type->term_id,
			),
		),
	)
);

if ( ! $university_related ) {
	return;
}
?>
<section class="related-programmes">
	<div class="container">
		<h2 class="section-title section-title--center"><?php esc_html_e( 'Related Programmes', 'university-programs' ); ?></h2>
		<?php university_program_grid( $university_related, array( 'track_section' => 'related-programmes' ) ); ?>
	</div>
</section>
