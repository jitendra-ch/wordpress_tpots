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

if ( defined( 'WP_CLI' ) && WP_CLI ) {
	require UNIVERSITY_DIR . '/inc/cli.php';
}
