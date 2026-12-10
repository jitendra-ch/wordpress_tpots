<?php
/**
 * Breadcrumbs.
 *
 * @package University_Programs
 */

defined( 'ABSPATH' ) || exit;

$university_crumbs  = university_get_breadcrumbs();
$university_section = isset( $args['track_section'] ) ? $args['track_section'] : 'page-header';

if ( count( $university_crumbs ) < 2 ) {
	return;
}
?>
<nav class="breadcrumbs<?php echo ( isset( $args['variant'] ) && 'light' === $args['variant'] ) ? ' breadcrumbs--light' : ''; ?>" aria-label="<?php esc_attr_e( 'Breadcrumb', 'university-programs' ); ?>">
	<ol>
		<?php foreach ( $university_crumbs as $university_crumb ) : ?>
			<li>
				<?php if ( $university_crumb['url'] ) : ?>
					<a href="<?php echo esc_url( $university_crumb['url'] ); ?>" <?php echo program_track_attr( 'link', 'breadcrumb-' . $university_crumb['label'], $university_section, 'componentBreadcrumb' ); ?>><?php echo esc_html( $university_crumb['label'] ); ?></a>
				<?php else : ?>
					<span aria-current="page"><?php echo esc_html( $university_crumb['label'] ); ?></span>
				<?php endif; ?>
			</li>
		<?php endforeach; ?>
	</ol>
</nav>
