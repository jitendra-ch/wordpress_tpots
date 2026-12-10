<?php
/**
 * Page not found.
 *
 * @package University_Programs
 */

defined( 'ABSPATH' ) || exit;

get_header();

get_template_part( 'template-parts/page-banner', null, array( 'title' => __( 'Page not found', 'university-programs' ) ) );
?>
<div class="section section--white">
	<div class="container container--narrow not-found">
		<p><?php esc_html_e( 'Sorry, the page you are looking for does not exist or has been moved.', 'university-programs' ); ?></p>
		<a class="button button--yellow" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Back to home', 'university-programs' ); ?></a>
	</div>
</div>
<?php
get_footer();
