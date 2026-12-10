<?php
/**
 * Filter bar: All / one link per program type.
 *
 * These are normal links, so filtering works without JavaScript too.
 *
 * @package University_Programs
 */

defined( 'ABSPATH' ) || exit;

$university_filters = array(
	array(
		'type'  => '',
		'label' => __( 'All', 'university-programs' ),
		'url'   => get_post_type_archive_link( 'program' ),
	),
);

foreach ( university_get_program_types() as $university_term ) {
	$university_filters[] = array(
		'type'  => $university_term->slug,
		'label' => $university_term->name,
		'url'   => get_term_link( $university_term ),
	);
}
?>
<nav class="filter-bar" aria-label="<?php esc_attr_e( 'Filter programmes by type', 'university-programs' ); ?>">
	<ul class="filter-bar__list">
		<?php foreach ( $university_filters as $university_filter ) : ?>
			<li>
				<a
					class="filter-bar__link"
					href="<?php echo esc_url( $university_filter['url'] ); ?>"
					data-wp-context="<?php echo esc_attr( wp_json_encode( array( 'filter' => array( 'type' => $university_filter['type'] ) ) ) ); ?>"
					data-wp-on--click="actions.selectFilter"
					<?php echo program_track_attr( 'link', 'filter-' . ( $university_filter['type'] ? $university_filter['type'] : 'all' ), 'programme-listing', 'componentFilter' ); ?>
					data-wp-bind--aria-current="state.filterCurrent"
					data-wp-class--is-active="state.isFilterActive"
				><?php echo esc_html( $university_filter['label'] ); ?></a>
			</li>
		<?php endforeach; ?>
	</ul>
</nav>
