<?php
/**
 * Home: careers and employability section.
 *
 * @package University_Programs
 */

defined( 'ABSPATH' ) || exit;

$university_button_url = university_option( 'careers_button_url' );
?>
<section class="careers section">
	<div class="container">
		<h2 class="section-title section-title--dark"><?php echo esc_html( university_option( 'careers_title' ) ); ?></h2>

		<div class="careers__grid">
			<div class="careers__media">
				<?php
				university_option_image(
					'careers_image',
					'careers-employability.jpg',
					'large',
					array( 'alt' => __( 'Two students talking outside a university building', 'university-programs' ) )
				);
				?>
			</div>

			<div class="careers__content">
				<?php university_paragraphs( university_option( 'careers_text' ) ); ?>

				<?php if ( university_option( 'careers_button_label' ) ) : ?>
					<a class="button button--yellow careers__button" href="<?php echo esc_url( $university_button_url ? $university_button_url : university_programmes_url() ); ?>" <?php echo program_track_attr( 'link', 'careers-cta', 'home-careers', 'componentButton' ); ?>>
						<?php echo esc_html( university_option( 'careers_button_label' ) ); ?>
					</a>
				<?php endif; ?>
			</div>
		</div>
	</div>
</section>
