<?php
/**
 * Theme supports, menus and image sizes.
 *
 * @package University_Programs
 */

defined( 'ABSPATH' ) || exit;

/**
 * Register theme features.
 */
function university_setup() {
	load_theme_textdomain( 'university-programs', UNIVERSITY_DIR . '/languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support(
		'html5',
		array( 'search-form', 'gallery', 'caption', 'style', 'script', 'navigation-widgets' )
	);
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 74,
			'width'       => 177,
			'flex-height' => true,
			'flex-width'  => true,
		)
	);

	register_nav_menus(
		array(
			'primary' => __( 'Primary menu', 'university-programs' ),
			'footer'  => __( 'Footer menu', 'university-programs' ),
			'legal'   => __( 'Legal menu', 'university-programs' ),
		)
	);

	// Same ratio as the cards in the design (584 x 310).
	add_image_size( 'university-card', 584, 310, true );
	add_image_size( 'university-hero', 1728, 589, true );
}
add_action( 'after_setup_theme', 'university_setup' );

// Use the classic editor for posts and widgets. Program fields are edited in the custom React panel.
add_filter( 'use_block_editor_for_post', '__return_false', 10 );
add_filter( 'use_widgets_block_editor', '__return_false' );

