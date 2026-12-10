<?php
/**
 * Program card: image, title, academic year and duration.
 *
 * Args: post_id (int), heading_level (int).
 *
 * @package University_Programs
 */

defined( 'ABSPATH' ) || exit;

$university_post_id = isset( $args['post_id'] ) ? absint( $args['post_id'] ) : get_the_ID();
$university_level   = isset( $args['heading_level'] ) ? min( 6, max( 2, absint( $args['heading_level'] ) ) ) : 3;
$university_meta    = university_get_program_meta( $university_post_id );
$university_title   = get_the_title( $university_post_id );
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
			<a class="program-card__link" href="<?php echo esc_url( get_permalink( $university_post_id ) ); ?>">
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
