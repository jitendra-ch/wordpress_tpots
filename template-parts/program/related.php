<?php
/**
 * Program detail: other programs of the same type (cached list, see
 * university_get_related_program_ids()).
 *
 * @package University_Programs
 */

defined( 'ABSPATH' ) || exit;

$university_related = university_get_related_program_ids( get_the_ID() );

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
