<?php
/**
 * Program detail: main content and the repeater content sections.
 *
 * @package University_Programs
 */

defined( 'ABSPATH' ) || exit;

$university_sections = university_get_program_meta( get_the_ID() )['sections'];
?>
<div class="program-body">
	<div class="container">
		<a class="back-link" href="<?php echo esc_url( get_post_type_archive_link( 'program' ) ); ?>" <?php echo program_track_attr( 'link', 'back-to-programmes', 'programme-overview', 'componentLink' ); ?>>
			<?php university_icon( 'arrow-left' ); ?>
			<?php esc_html_e( 'Back to programmes', 'university-programs' ); ?>
		</a>

		<div class="program-body__intro entry__content">
			<?php the_content(); ?>
		</div>

		<?php foreach ( $university_sections as $university_index => $university_section ) : ?>
			<?php $university_has_image = ! empty( $university_section['image_id'] ); ?>
			<section class="program-section<?php echo $university_has_image ? ' program-section--media' : ''; ?>" aria-labelledby="section-<?php echo esc_attr( $university_index ); ?>">
				<div class="program-section__text">
					<h2 id="section-<?php echo esc_attr( $university_index ); ?>" class="section-title section-title--navy"><?php echo esc_html( $university_section['title'] ); ?></h2>
					<div class="program-section__description">
						<?php echo wp_kses_post( wpautop( $university_section['description'] ) ); ?>
					</div>
				</div>

				<?php if ( $university_has_image ) : ?>
					<figure class="program-section__media">
						<?php echo wp_get_attachment_image( $university_section['image_id'], 'large', false, array( 'loading' => 'lazy' ) ); ?>
					</figure>
				<?php endif; ?>
			</section>
		<?php endforeach; ?>
	</div>
</div>
