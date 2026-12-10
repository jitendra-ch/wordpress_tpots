<?php
/**
 * Program detail: top section with title, type, key facts and actions.
 *
 * @package University_Programs
 */

defined( 'ABSPATH' ) || exit;

$university_meta = university_get_program_meta( get_the_ID() );
$university_type = university_get_program_type( get_the_ID() );
$university_cta  = university_option( 'apply_url' );
?>
<header class="program-hero">
	<div class="container">
		<?php
		get_template_part(
			'template-parts/breadcrumbs',
			null,
			array(
				'variant'       => 'light',
				'track_section' => 'programme-overview',
			)
		);
		?>

		<div class="program-hero__grid">
			<div class="program-hero__content">
				<?php if ( $university_type ) : ?>
					<a class="program-hero__type" href="<?php echo esc_url( get_term_link( $university_type ) ); ?>" <?php echo program_track_attr( 'link', 'programme-type-' . $university_type->slug, 'programme-overview', 'componentLink' ); ?>>
						<?php echo esc_html( $university_type->name ); ?>
					</a>
				<?php endif; ?>

				<h1 class="program-hero__title"><?php the_title(); ?></h1>

				<dl class="program-facts">
					<?php if ( $university_meta['academic_year'] ) : ?>
						<div>
							<dt><?php esc_html_e( 'Academic Year', 'university-programs' ); ?></dt>
							<dd><?php echo esc_html( $university_meta['academic_year'] ); ?></dd>
						</div>
					<?php endif; ?>
					<?php if ( $university_meta['duration'] ) : ?>
						<div>
							<dt><?php esc_html_e( 'Duration', 'university-programs' ); ?></dt>
							<dd><?php echo esc_html( $university_meta['duration'] ); ?></dd>
						</div>
					<?php endif; ?>
				</dl>

				<div class="program-hero__actions">
					<?php if ( $university_cta ) : ?>
						<a class="button button--yellow" href="<?php echo esc_url( $university_cta ); ?>" <?php echo program_track_attr( 'link', 'apply-now', 'programme-overview', 'componentLink' ); ?>>
							<?php esc_html_e( 'Apply now', 'university-programs' ); ?>
						</a>
					<?php else : ?>
						<a class="button button--yellow" href="#enquire" data-enquiry-open data-programme="<?php the_ID(); ?>" <?php echo program_track_attr( 'link', 'apply-now', 'programme-overview', 'componentLink' ); ?>>
							<?php esc_html_e( 'Apply now', 'university-programs' ); ?>
						</a>
					<?php endif; ?>
					<button class="button button--outline" type="button" data-enquiry-open data-programme="<?php the_ID(); ?>" <?php echo program_track_attr( 'button', 'open-enquiry-form', 'programme-overview', 'componentButton' ); ?>>
						<?php esc_html_e( 'Enquire now', 'university-programs' ); ?>
					</button>
				</div>
			</div>

			<?php if ( has_post_thumbnail() ) : ?>
				<figure class="program-hero__media">
					<?php
					the_post_thumbnail(
						'large',
						array(
							'alt'     => get_the_title(),
							'loading' => 'eager',
						)
					);
					?>
				</figure>
			<?php endif; ?>
		</div>
	</div>
</header>
