<?php
/**
 * Single page.
 *
 * @package University_Programs
 */

defined( 'ABSPATH' ) || exit;

get_header();

while ( have_posts() ) {
	the_post();
	get_template_part( 'template-parts/page-banner' );
	?>
	<div class="section section--white">
		<div class="container container--narrow">
			<?php get_template_part( 'template-parts/content' ); ?>
		</div>
	</div>
	<?php
}

get_footer();
