<?php
/**
 * Home: "Our Programmes" section with one card per program type.
 *
 * @package University_Programs
 */

defined( 'ABSPATH' ) || exit;

$university_types = array(
	'undergraduate' => array( 'programme_ug', 'undergraduate-programmes.jpg' ),
	'postgraduate'  => array( 'programme_pg', 'postgraduate-programmes.jpg' ),
);
?>
<section class="programmes section">
	<div class="container">
		<h2 class="section-title section-title--center"><?php echo esc_html( university_option( 'programmes_title' ) ); ?></h2>

		<div class="type-cards">
			<?php foreach ( $university_types as $university_slug => $university_type ) : ?>
				<?php list( $university_key, $university_image ) = $university_type; ?>
				<article class="type-card">
					<div class="type-card__media">
						<?php university_option_image( $university_key . '_image', $university_image, 'university-card' ); ?>
					</div>
					<div class="type-card__body">
						<h3 class="type-card__title"><?php echo esc_html( university_option( $university_key . '_title' ) ); ?></h3>
						<p class="type-card__text"><?php echo esc_html( university_option( $university_key . '_text' ) ); ?></p>
						<a class="type-card__link" href="<?php echo esc_url( university_programmes_url( $university_slug ) ); ?>" <?php echo program_track_attr( 'link', 'see-more-' . $university_slug, 'home-programmes', 'componentCard' ); ?>>
							<?php esc_html_e( 'See More', 'university-programs' ); ?>
							<span class="screen-reader-text"><?php echo esc_html( university_option( $university_key . '_title' ) ); ?></span>
							<?php university_icon( 'arrow-right' ); ?>
						</a>
					</div>
				</article>
			<?php endforeach; ?>
		</div>
	</div>
</section>
