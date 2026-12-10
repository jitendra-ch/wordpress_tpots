<?php
/**
 * Home page.
 *
 * @package University_Programs
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>
<h1 class="screen-reader-text"><?php bloginfo( 'name' ); ?></h1>
<?php

get_template_part( 'template-parts/home/hero' );
get_template_part( 'template-parts/home/careers' );
get_template_part( 'template-parts/home/programmes' );

get_footer();
