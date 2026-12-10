<?php
/**
 * Fallback template.
 *
 * @package University_Programs
 */

defined( 'ABSPATH' ) || exit;

get_header();

get_template_part(
	'template-parts/page-banner',
	null,
	array( 'title' => is_home() ? single_post_title( '', false ) : get_the_archive_title() )
);
?>
<div class="section section--white">
	<div class="container container--narrow">
		<?php
		if ( have_posts() ) {
			while ( have_posts() ) {
				the_post();
				get_template_part( 'template-parts/content' );
			}
			the_posts_pagination();
		} else {
			echo '<p>' . esc_html__( 'Nothing found.', 'university-programs' ) . '</p>';
		}
		?>
	</div>
</div>
<?php
get_footer();
