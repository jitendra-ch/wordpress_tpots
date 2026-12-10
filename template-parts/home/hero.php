<?php
/**
 * Home: hero slider.
 *
 * @package University_Programs
 */

defined( 'ABSPATH' ) || exit;

$university_slides = array();

for ( $university_i = 1; $university_i <= 3; $university_i++ ) {
	$university_title = university_option( "hero_{$university_i}_title" );

	if ( $university_title ) {
		$university_slides[] = $university_i;
	}
}

if ( ! $university_slides ) {
	return;
}
?>
<section class="hero" aria-roledescription="carousel" aria-label="<?php esc_attr_e( 'Highlights', 'university-programs' ); ?>" data-slider>
	<div class="hero__track">
		<?php foreach ( $university_slides as $university_index => $university_slide ) : ?>
			<?php $university_url = university_option( "hero_{$university_slide}_url" ); ?>
			<div
				class="hero__slide<?php echo 0 === $university_index ? ' is-active' : ''; ?>"
				role="group"
				aria-roledescription="slide"
				aria-label="<?php echo esc_attr( sprintf( '%1$d / %2$d', $university_index + 1, count( $university_slides ) ) ); ?>"
				<?php echo 0 === $university_index ? '' : 'hidden'; ?>
				data-slide
			>
				<div class="hero__media">
					<?php
					university_option_image(
						"hero_{$university_slide}_image",
						'hero-campus.jpg',
						'university-hero',
						array(
							'alt'     => '',
							'loading' => 0 === $university_index ? 'eager' : 'lazy',
						)
					);
					?>
				</div>

				<div class="hero__content container">
					<h2 class="hero__title"><?php echo esc_html( university_option( "hero_{$university_slide}_title" ) ); ?></h2>
					<p class="hero__text">
						<a href="<?php echo esc_url( $university_url ? $university_url : university_programmes_url() ); ?>" <?php echo program_track_attr( 'link', 'hero-slide-' . ( $university_index + 1 ), 'home-hero', 'componentLink' ); ?>>
							<?php echo esc_html( university_option( "hero_{$university_slide}_text" ) ); ?>
							<?php university_icon( 'arrow-right' ); ?>
						</a>
					</p>
				</div>
			</div>
		<?php endforeach; ?>
	</div>

	<?php if ( count( $university_slides ) > 1 ) : ?>
		<button class="hero__arrow hero__arrow--prev" type="button" data-slider-prev <?php echo program_track_attr( 'button', 'slide-previous', 'home-hero', 'componentSlider' ); ?>>
			<?php university_icon( 'chevron-left' ); ?>
			<span class="screen-reader-text"><?php esc_html_e( 'Previous slide', 'university-programs' ); ?></span>
		</button>
		<button class="hero__arrow hero__arrow--next" type="button" data-slider-next <?php echo program_track_attr( 'button', 'slide-next', 'home-hero', 'componentSlider' ); ?>>
			<?php university_icon( 'chevron-right' ); ?>
			<span class="screen-reader-text"><?php esc_html_e( 'Next slide', 'university-programs' ); ?></span>
		</button>

		<div class="hero__dots">
			<?php foreach ( $university_slides as $university_index => $university_slide ) : ?>
				<button
					class="hero__dot<?php echo 0 === $university_index ? ' is-active' : ''; ?>"
					type="button"
					aria-current="<?php echo 0 === $university_index ? 'true' : 'false'; ?>"
					data-slider-dot="<?php echo esc_attr( $university_index ); ?>"
					<?php echo program_track_attr( 'button', 'slide-' . ( $university_index + 1 ), 'home-hero', 'componentSlider' ); ?>
				>
					<span class="screen-reader-text">
						<?php
						/* translators: %d: slide number. */
						echo esc_html( sprintf( __( 'Go to slide %d', 'university-programs' ), $university_index + 1 ) );
						?>
					</span>
				</button>
			<?php endforeach; ?>
		</div>
	<?php endif; ?>
</section>
