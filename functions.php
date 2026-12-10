<?php
/**
 * Theme bootstrap. Only loads the files from inc/.
 *
 * @package University_Programs
 */

defined( 'ABSPATH' ) || exit;

define( 'UNIVERSITY_VERSION', '1.0.0' );
define( 'UNIVERSITY_DIR', get_template_directory() );
define( 'UNIVERSITY_URI', get_template_directory_uri() );

require UNIVERSITY_DIR . '/inc/setup.php';
require UNIVERSITY_DIR . '/inc/enqueue.php';
require UNIVERSITY_DIR . '/inc/customizer.php';
require UNIVERSITY_DIR . '/inc/template-functions.php';
require UNIVERSITY_DIR . '/inc/post-types.php';
require UNIVERSITY_DIR . '/inc/meta.php';
require UNIVERSITY_DIR . '/inc/routing.php';
require UNIVERSITY_DIR . '/inc/breadcrumbs.php';
require UNIVERSITY_DIR . '/inc/program-card.php';
require UNIVERSITY_DIR . '/inc/programme-listing.php';
require UNIVERSITY_DIR . '/inc/lead-form.php';
require UNIVERSITY_DIR . '/inc/admin-panel.php';
require UNIVERSITY_DIR . '/inc/tracking.php';
require UNIVERSITY_DIR . '/inc/schema.php';

if ( defined( 'WP_CLI' ) && WP_CLI ) {
	require UNIVERSITY_DIR . '/inc/cli.php';
}
