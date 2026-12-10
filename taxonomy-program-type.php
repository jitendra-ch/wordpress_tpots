<?php
/**
 * Programmes of one type (/programmes/{program-type}).
 *
 * @package University_Programs
 */

defined( 'ABSPATH' ) || exit;

get_header();
university_render_programme_listing( get_queried_object()->slug );
get_footer();
