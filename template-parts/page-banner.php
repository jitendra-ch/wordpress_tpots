<?php
/**
 * Dark page banner with the page title.
 *
 * Args: title (string), intro (string, optional).
 *
 * @package University_Programs
 */

defined( 'ABSPATH' ) || exit;

$university_title = isset( $args['title'] ) ? $args['title'] : get_the_title();
?>
<header class="page-banner">
	<div class="container">
		<h1 class="section-title section-title--center page-banner__title"><?php echo esc_html( $university_title ); ?></h1>
	</div>
</header>
