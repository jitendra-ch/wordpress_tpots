<?php
/**
 * Small helpers used by the templates.
 *
 * @package University_Programs
 */

defined( 'ABSPATH' ) || exit;

/**
 * Print an image from a Customizer image option, or the bundled theme image.
 *
 * @param string $option   Option key that stores an attachment ID.
 * @param string $fallback File name inside assets/images.
 * @param string $size     Registered image size for uploaded images.
 * @param array  $attr     Extra attributes (alt, class, loading...).
 */
function university_option_image( $option, $fallback, $size = 'large', $attr = array() ) {
	$attachment_id = absint( university_option( $option ) );

	if ( $attachment_id && wp_attachment_is_image( $attachment_id ) ) {
		echo wp_get_attachment_image( $attachment_id, $size, false, $attr );
		return;
	}

	$file = UNIVERSITY_DIR . '/assets/images/' . $fallback;
	$dims = file_exists( $file ) ? wp_getimagesize( $file ) : false;

	$attr = wp_parse_args(
		$attr,
		array(
			'alt'      => '',
			'loading'  => 'lazy',
			'decoding' => 'async',
		)
	);

	if ( $dims ) {
		$attr['width']  = $dims[0];
		$attr['height'] = $dims[1];
	}

	$html = '<img src="' . esc_url( UNIVERSITY_URI . '/assets/images/' . $fallback ) . '"';
	foreach ( $attr as $name => $value ) {
		$html .= ' ' . esc_attr( $name ) . '="' . esc_attr( $value ) . '"';
	}
	$html .= '>';

	echo $html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Every part is escaped above.
}

/**
 * Print text from a textarea option as paragraphs.
 *
 * @param string $text Plain text with blank lines between paragraphs.
 */
function university_paragraphs( $text ) {
	echo wp_kses_post( wpautop( esc_html( $text ) ) );
}

/**
 * Link for the header "Apply Now" button.
 *
 * @return string
 */
function university_apply_url() {
	$url = university_option( 'apply_url' );

	return $url ? $url : university_programmes_url();
}

/**
 * URL of the programmes listing page.
 *
 * @param string $type Optional program type slug, e.g. "undergraduate".
 * @return string
 */
function university_programmes_url( $type = '' ) {
	if ( $type && taxonomy_exists( 'program-type' ) ) {
		$link = get_term_link( $type, 'program-type' );

		if ( ! is_wp_error( $link ) ) {
			return $link;
		}
	}

	$base = post_type_exists( 'program' ) ? get_post_type_archive_link( 'program' ) : '';
	$base = $base ? $base : home_url( '/programmes/' );

	return $type ? trailingslashit( $base ) . sanitize_title( $type ) . '/' : $base;
}

/**
 * Print an inline SVG icon.
 *
 * @param string $name  Icon name.
 * @param string $class Extra CSS class.
 */
function university_icon( $name, $class = '' ) {
	$icons = array(
		'arrow-right'   => '<path d="M3 12h17m-6-6 6 6-6 6" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"/>',
		'chevron-left'  => '<path d="m15 5-7 7 7 7" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"/>',
		'chevron-right' => '<path d="m9 5 7 7-7 7" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"/>',
		'menu'          => '<path d="M3 6h18M3 12h18M3 18h18" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"/>',
		'close'         => '<path d="M6 6l12 12M18 6 6 18" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"/>',
		'x'             => '<path d="M3 2.5h5.2l4.6 6.5 5.6-6.5h2.3l-6.9 7.9 7.7 11.1h-5.2l-5-7.1-6.2 7.1H2.8l7.5-8.6z" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linejoin="round"/>',
		'instagram'     => '<rect x="2.5" y="2.5" width="19" height="19" rx="5.5" fill="none" stroke="currentColor" stroke-width="2.2"/><circle cx="12" cy="12" r="4.4" fill="none" stroke="currentColor" stroke-width="2.2"/><circle cx="17.6" cy="6.4" r="1.4" fill="currentColor"/>',
		'linkedin'      => '<path d="M2 2h20v20H2z" fill="currentColor"/><path d="M6.2 9.6h2.6v8.2H6.2zM7.5 5.6a1.5 1.5 0 1 1 0 3 1.5 1.5 0 0 1 0-3zM10.6 9.6h2.5v1.1c.4-.7 1.3-1.3 2.6-1.3 2.7 0 3.2 1.7 3.2 4v4.4h-2.6v-3.9c0-.9 0-2.2-1.3-2.2s-1.6 1-1.6 2.1v4h-2.8z" fill="#082b40"/>',
	);

	if ( ! isset( $icons[ $name ] ) ) {
		return;
	}

	printf(
		'<svg class="icon icon-%1$s %2$s" viewBox="0 0 24 24" aria-hidden="true" focusable="false">%3$s</svg>',
		esc_attr( $name ),
		esc_attr( $class ),
		$icons[ $name ] // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Static SVG markup defined above.
	);
}

/**
 * Social links for the footer.
 *
 * @return array List of array( 'icon', 'label', 'url' ).
 */
function university_social_links() {
	$links = array(
		array( 'x', __( 'X (Twitter)', 'university-programs' ), university_option( 'social_x' ) ),
		array( 'instagram', __( 'Instagram', 'university-programs' ), university_option( 'social_instagram' ) ),
		array( 'linkedin', __( 'LinkedIn', 'university-programs' ), university_option( 'social_linkedin' ) ),
	);

	return array_filter(
		$links,
		function ( $link ) {
			return ! empty( $link[2] );
		}
	);
}
