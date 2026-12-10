<?php
/**
 * Single program (/programmes/{program-slug}).
 *
 * @package University_Programs
 */

defined( 'ABSPATH' ) || exit;

get_header();

while ( have_posts() ) {
	the_post();

	get_template_part( 'template-parts/program/hero' );
	get_template_part( 'template-parts/program/content' );
	get_template_part( 'template-parts/program/related' );
}

get_footer();
