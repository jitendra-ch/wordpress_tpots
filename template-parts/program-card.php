<?php
/**
 * Program card: image, title, academic year and duration.
 *
 * Args:
 * - post_id (int)        Program to show.
 * - heading_level (int)  2-6, default 3.
 * - track_section (str)  sectionName for click tracking, default programme-listing.
 * - interactive (bool)   Output Interactivity API bindings instead of values.
 *                        Used inside the data-wp-each template of the listing,
 *                        where each card reads "context.program".
 *
 * @package University_Programs
 */

defined( 'ABSPATH' ) || exit;

$university_level = isset( $args['heading_level'] ) ? min( 6, max( 2, absint( $args['heading_level'] ) ) ) : 3;

if ( ! empty( $args['interactive'] ) ) :
	?>
	<article class="program-card">
		<div class="program-card__media">
			<img
				data-wp-bind--src="context.program.image"
				data-wp-bind--alt="context.program.alt"
				data-wp-bind--hidden="!context.program.image"
				width="584"
				height="310"
				loading="lazy"
				decoding="async"
			>
		</div>

		<div class="program-card__body">
			<h<?php echo esc_attr( $university_level ); ?> class="program-card__title">
				<a class="program-card__link" data-wp-bind--href="context.program.link" data-wp-bind--data-track="context.program.track" data-wp-text="context.program.title"></a>
			</h<?php echo esc_attr( $university_level ); ?>>

			<dl class="program-card__meta">
				<div data-wp-bind--hidden="!context.program.year">
					<dt><?php esc_html_e( 'Academic Year', 'university-programs' ); ?></dt>
					<dd data-wp-text="context.program.year"></dd>
				</div>
				<div data-wp-bind--hidden="!context.program.duration">
					<dt><?php esc_html_e( 'Duration', 'university-programs' ); ?></dt>
					<dd data-wp-text="context.program.duration"></dd>
				</div>
			</dl>
		</div>
	</article>
	<?php
	return;
endif;

$university_post_id = isset( $args['post_id'] ) ? absint( $args['post_id'] ) : get_the_ID();
$university_meta    = university_get_program_meta( $university_post_id );
$university_title   = get_the_title( $university_post_id );
$university_section = isset( $args['track_section'] ) ? $args['track_section'] : 'programme-listing';
?>
<article class="program-card">
	<div class="program-card__media">
		<?php
		if ( has_post_thumbnail( $university_post_id ) ) {
			echo get_the_post_thumbnail(
				$university_post_id,
				'university-card',
				array(
					'alt'     => $university_title,
					'loading' => 'lazy',
				)
			);
		}
		?>
	</div>

	<div class="program-card__body">
		<h<?php echo esc_attr( $university_level ); ?> class="program-card__title">
			<a class="program-card__link" href="<?php echo esc_url( get_permalink( $university_post_id ) ); ?>" <?php echo program_track_attr( 'link', get_post_field( 'post_name', $university_post_id ), $university_section, 'componentCard' ); ?>>
				<?php echo esc_html( $university_title ); ?>
			</a>
		</h<?php echo esc_attr( $university_level ); ?>>

		<dl class="program-card__meta">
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
	</div>
</article>
