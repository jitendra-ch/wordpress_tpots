<?php
/**
 * All programmes (/programmes), grouped and ordered by program type.
 *
 * @package University_Programs
 */

defined( 'ABSPATH' ) || exit;

get_header();

get_template_part( 'template-parts/page-banner', null, array( 'title' => university_program_listing_title() ) );

// Group the main query posts by program type, so no extra query is needed.
$university_groups = array();
while ( have_posts() ) {
	the_post();
	$university_type = university_get_program_type( get_the_ID() );

	if ( $university_type ) {
		$university_groups[ $university_type->term_id ][] = get_the_ID();
	}
}
?>
<div class="listing">
	<div class="container">
		<?php get_template_part( 'template-parts/breadcrumbs' ); ?>

		<p class="listing__intro"><?php esc_html_e( 'Discover a campus that blends Scottish heritage with Indian innovation. A global education awaits!', 'university-programs' ); ?></p>

		<?php if ( $university_groups ) : ?>
			<?php foreach ( university_get_program_types() as $university_type ) : ?>
				<?php
				if ( empty( $university_groups[ $university_type->term_id ] ) ) {
					continue;
				}
				?>
				<section class="listing__group" aria-labelledby="type-<?php echo esc_attr( $university_type->slug ); ?>">
					<h2 id="type-<?php echo esc_attr( $university_type->slug ); ?>" class="section-title section-title--navy">
						<?php
						/* translators: %s: program type name. */
						echo esc_html( sprintf( __( '%s Programmes', 'university-programs' ), $university_type->name ) );
						?>
					</h2>
					<?php university_program_grid( $university_groups[ $university_type->term_id ] ); ?>
				</section>
			<?php endforeach; ?>
		<?php else : ?>
			<p class="listing__empty"><?php esc_html_e( 'No programmes found.', 'university-programs' ); ?></p>
		<?php endif; ?>
	</div>
</div>
<?php
get_footer();
