<?php
/**
 * Front-end styles and scripts.
 *
 * @package University_Programs
 */

defined( 'ABSPATH' ) || exit;

/**
 * Version string for a theme file, based on its modified time.
 *
 * @param string $path Path relative to the theme folder.
 * @return string
 */
function university_asset_version( $path ) {
	$file = UNIVERSITY_DIR . '/' . ltrim( $path, '/' );

	return file_exists( $file ) ? (string) filemtime( $file ) : UNIVERSITY_VERSION;
}

/**
 * Enqueue front-end assets.
 */
function university_enqueue_assets() {
	wp_enqueue_style(
		'university-main',
		UNIVERSITY_URI . '/assets/css/main.css',
		array(),
		university_asset_version( 'assets/css/main.css' )
	);

	wp_enqueue_script(
		'university-navigation',
		UNIVERSITY_URI . '/assets/js/navigation.js',
		array(),
		university_asset_version( 'assets/js/navigation.js' ),
		array(
			'in_footer' => true,
			'strategy'  => 'defer',
		)
	);

	wp_enqueue_script(
		'university-lead-form',
		UNIVERSITY_URI . '/assets/js/lead-form.js',
		array(),
		university_asset_version( 'assets/js/lead-form.js' ),
		array(
			'in_footer' => true,
			'strategy'  => 'defer',
		)
	);

	if ( is_front_page() ) {
		wp_enqueue_script(
			'university-slider',
			UNIVERSITY_URI . '/assets/js/slider.js',
			array(),
			university_asset_version( 'assets/js/slider.js' ),
			array(
				'in_footer' => true,
				'strategy'  => 'defer',
			)
		);
	}
}
add_action( 'wp_enqueue_scripts', 'university_enqueue_assets' );

/**
 * Preload the main font file so text does not flash.
 */
function university_preload_font() {
	printf(
		'<link rel="preload" href="%s" as="font" type="font/woff2" crossorigin>' . "\n",
		esc_url( UNIVERSITY_URI . '/assets/fonts/lexend-latin.woff2' )
	);
}
add_action( 'wp_head', 'university_preload_font', 1 );
