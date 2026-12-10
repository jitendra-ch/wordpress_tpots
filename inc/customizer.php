<?php
/**
 * Customizer settings for the header, home page and footer content.
 *
 * Content from the design is used as the default, so the site looks
 * complete on a fresh install and every text can still be edited.
 *
 * @package University_Programs
 */

defined( 'ABSPATH' ) || exit;

/**
 * Default values for all theme options.
 *
 * @return array
 */
function university_option_defaults() {
	return array(
		// Header.
		'apply_label'        => __( 'Apply Now', 'university-programs' ),
		'apply_url'          => '',
		'parent_site_label'  => __( 'University of Aberdeen UK', 'university-programs' ),
		'parent_site_url'    => 'https://www.abdn.ac.uk/',

		// Hero slider.
		'hero_1_title'       => __( 'Join the University of Aberdeen in India', 'university-programs' ),
		'hero_1_text'        => __( 'Global challenges are waiting for new ways of thinking. Discover your true north and start creating a more inclusive and sustainable world', 'university-programs' ),
		'hero_1_url'         => '',
		'hero_1_image'       => 0,
		'hero_2_title'       => __( 'Five Centuries of Academic Excellence', 'university-programs' ),
		'hero_2_text'        => __( 'Founded in 1495, Aberdeen brings its research-led teaching to Mumbai, so you can earn a UK degree without leaving India', 'university-programs' ),
		'hero_2_url'         => '',
		'hero_2_image'       => 0,
		'hero_3_title'       => __( 'Programmes Built for Tomorrow', 'university-programs' ),
		'hero_3_text'        => __( 'Choose from undergraduate and postgraduate programmes designed with industry partners and taught by global faculty', 'university-programs' ),
		'hero_3_url'         => '',
		'hero_3_image'       => 0,

		// Careers section.
		'careers_title'      => __( 'Careers and Employability', 'university-programs' ),
		'careers_text'       => "Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry's standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book.\n\nLorem Ipsum has been the industry's standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book.",
		'careers_image'      => 0,
		'careers_button_label'=> __( 'See More', 'university-programs' ),
		'careers_button_url' => '',

		// Programmes section.
		'programmes_title'   => __( 'Our Programmes', 'university-programs' ),
		'programme_ug_title' => __( 'Undergraduate Programmes', 'university-programs' ),
		'programme_ug_text'  => __( 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Vestibulum ante tortor.', 'university-programs' ),
		'programme_ug_image' => 0,
		'programme_pg_title' => __( 'Postgraduate Programmes', 'university-programs' ),
		'programme_pg_text'  => __( 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Vestibulum ante tortor.', 'university-programs' ),
		'programme_pg_image' => 0,

		// Footer.
		'footer_address'     => "The University of Aberdeen\nIndia Location,\nMumbai",
		'footer_phone'       => '+91-1212121212',
		'footer_social_title'=> __( 'Connect With Us', 'university-programs' ),
		'social_x'           => 'https://x.com/',
		'social_instagram'   => 'https://www.instagram.com/',
		'social_linkedin'    => 'https://www.linkedin.com/',
		'footer_copyright'   => __( 'University of Aberdeen', 'university-programs' ),
	);
}

/**
 * Get a theme option with its default.
 *
 * @param string $key Option key from university_option_defaults().
 * @return mixed
 */
function university_option( $key ) {
	$defaults = university_option_defaults();
	$default  = isset( $defaults[ $key ] ) ? $defaults[ $key ] : '';

	return get_theme_mod( $key, $default );
}

/**
 * Register Customizer panels, sections, settings and controls.
 *
 * @param WP_Customize_Manager $wp_customize Customizer object.
 */
function university_customize_register( $wp_customize ) {
	$defaults = university_option_defaults();

	$wp_customize->add_panel(
		'university_theme',
		array(
			'title'    => __( 'University Theme', 'university-programs' ),
			'priority' => 30,
		)
	);

	$sections = array(
		'university_header'     => __( 'Header', 'university-programs' ),
		'university_hero'       => __( 'Home: Hero slider', 'university-programs' ),
		'university_careers'    => __( 'Home: Careers', 'university-programs' ),
		'university_programmes' => __( 'Home: Programmes', 'university-programs' ),
		'university_footer'     => __( 'Footer', 'university-programs' ),
	);

	foreach ( $sections as $id => $title ) {
		$wp_customize->add_section(
			$id,
			array(
				'title' => $title,
				'panel' => 'university_theme',
			)
		);
	}

	// Field list: key => array( section, type, label ).
	$fields = array(
		'apply_label'          => array( 'university_header', 'text', __( 'Apply button label', 'university-programs' ) ),
		'apply_url'            => array( 'university_header', 'url', __( 'Apply button link (empty = open the enquiry form)', 'university-programs' ) ),
		'parent_site_label'    => array( 'university_header', 'text', __( 'Parent site label', 'university-programs' ) ),
		'parent_site_url'      => array( 'university_header', 'url', __( 'Parent site link', 'university-programs' ) ),
		'careers_title'        => array( 'university_careers', 'text', __( 'Title', 'university-programs' ) ),
		'careers_text'         => array( 'university_careers', 'textarea', __( 'Text', 'university-programs' ) ),
		'careers_image'        => array( 'university_careers', 'image', __( 'Image', 'university-programs' ) ),
		'careers_button_label' => array( 'university_careers', 'text', __( 'Button label', 'university-programs' ) ),
		'careers_button_url'   => array( 'university_careers', 'url', __( 'Button link', 'university-programs' ) ),
		'programmes_title'     => array( 'university_programmes', 'text', __( 'Section title', 'university-programs' ) ),
		'programme_ug_title'   => array( 'university_programmes', 'text', __( 'Undergraduate card title', 'university-programs' ) ),
		'programme_ug_text'    => array( 'university_programmes', 'textarea', __( 'Undergraduate card text', 'university-programs' ) ),
		'programme_ug_image'   => array( 'university_programmes', 'image', __( 'Undergraduate card image', 'university-programs' ) ),
		'programme_pg_title'   => array( 'university_programmes', 'text', __( 'Postgraduate card title', 'university-programs' ) ),
		'programme_pg_text'    => array( 'university_programmes', 'textarea', __( 'Postgraduate card text', 'university-programs' ) ),
		'programme_pg_image'   => array( 'university_programmes', 'image', __( 'Postgraduate card image', 'university-programs' ) ),
		'footer_address'       => array( 'university_footer', 'textarea', __( 'Address', 'university-programs' ) ),
		'footer_phone'         => array( 'university_footer', 'text', __( 'Phone', 'university-programs' ) ),
		'footer_social_title'  => array( 'university_footer', 'text', __( 'Social title', 'university-programs' ) ),
		'social_x'             => array( 'university_footer', 'url', __( 'X link', 'university-programs' ) ),
		'social_instagram'     => array( 'university_footer', 'url', __( 'Instagram link', 'university-programs' ) ),
		'social_linkedin'      => array( 'university_footer', 'url', __( 'LinkedIn link', 'university-programs' ) ),
		'footer_copyright'     => array( 'university_footer', 'text', __( 'Copyright text', 'university-programs' ) ),
	);

	for ( $i = 1; $i <= 3; $i++ ) {
		/* translators: %d: slide number. */
		$slide = sprintf( __( 'Slide %d', 'university-programs' ), $i );

		$fields[ "hero_{$i}_title" ] = array( 'university_hero', 'text', $slide . ': ' . __( 'title', 'university-programs' ) );
		$fields[ "hero_{$i}_text" ]  = array( 'university_hero', 'textarea', $slide . ': ' . __( 'text', 'university-programs' ) );
		$fields[ "hero_{$i}_url" ]   = array( 'university_hero', 'url', $slide . ': ' . __( 'link', 'university-programs' ) );
		$fields[ "hero_{$i}_image" ] = array( 'university_hero', 'image', $slide . ': ' . __( 'image', 'university-programs' ) );
	}

	$sanitizers = array(
		'text'     => 'sanitize_text_field',
		'textarea' => 'sanitize_textarea_field',
		'url'      => 'esc_url_raw',
		'image'    => 'absint',
	);

	foreach ( $fields as $key => $field ) {
		list( $section, $type, $label ) = $field;

		$wp_customize->add_setting(
			$key,
			array(
				'default'           => $defaults[ $key ],
				'sanitize_callback' => $sanitizers[ $type ],
			)
		);

		if ( 'image' === $type ) {
			$wp_customize->add_control(
				new WP_Customize_Media_Control(
					$wp_customize,
					$key,
					array(
						'label'     => $label,
						'section'   => $section,
						'mime_type' => 'image',
					)
				)
			);
			continue;
		}

		$wp_customize->add_control(
			$key,
			array(
				'label'   => $label,
				'section' => $section,
				'type'    => $type,
			)
		);
	}
}
add_action( 'customize_register', 'university_customize_register' );
