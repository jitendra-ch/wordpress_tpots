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
