<?php
/**
 * Programmes of one type (/programmes/{program-type}).
 *
 * @package University_Programs
 */

defined( 'ABSPATH' ) || exit;

get_header();

get_template_part( 'template-parts/page-banner', null, array( 'title' => university_program_listing_title() ) );

$university_intro = term_description();
$university_ids   = array();

while ( have_posts() ) {
	the_post();
	$university_ids[] = get_the_ID();
}
?>
<div class="listing">
	<div class="container">
		<?php get_template_part( 'template-parts/breadcrumbs' ); ?>

		<div class="listing__intro">
			<?php
			if ( $university_intro ) {
				echo wp_kses_post( $university_intro );
			} else {
				echo '<p>' . esc_html__( 'Discover a campus that blends Scottish heritage with Indian innovation. A global education awaits!', 'university-programs' ) . '</p>';
			}
			?>
		</div>

		<?php if ( $university_ids ) : ?>
			<?php university_program_grid( $university_ids, array( 'heading_level' => 2 ) ); ?>
		<?php else : ?>
			<p class="listing__empty"><?php esc_html_e( 'No programmes found.', 'university-programs' ); ?></p>
		<?php endif; ?>
	</div>
</div>
<?php
get_footer();
