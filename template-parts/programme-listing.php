<?php
/**
 * Programme listing region (Interactivity API).
 *
 * Args: data (array from university_programme_listing_data()).
 *
 * @package University_Programs
 */

defined( 'ABSPATH' ) || exit;

$university_data = $args['data'];
?>
<div
	class="programme-listing"
	data-wp-interactive="university/programmes"
	data-wp-init="callbacks.init"
	data-wp-watch="callbacks.updateDocumentTitle"
	data-wp-on-window--popstate="callbacks.onPopState"
>
	<header class="page-banner">
		<div class="container">
			<h1 class="section-title section-title--center page-banner__title" data-wp-text="state.title"><?php echo esc_html( $university_data['title'] ); ?></h1>
		</div>
	</header>

	<div class="listing">
		<div class="container">
			<nav class="breadcrumbs" aria-label="<?php esc_attr_e( 'Breadcrumb', 'university-programs' ); ?>">
				<ol>
					<li><a href="<?php echo esc_url( home_url( '/' ) ); ?>" <?php echo program_track_attr( 'link', 'breadcrumb-home', 'programme-listing', 'componentBreadcrumb' ); ?>><?php esc_html_e( 'Home', 'university-programs' ); ?></a></li>
					<li>
						<a
							href="<?php echo esc_url( get_post_type_archive_link( 'program' ) ); ?>"
							data-wp-bind--aria-current="state.programmesCrumbCurrent"
							data-wp-context='{"filter":{"type":""}}'
							data-wp-on--click="actions.selectFilter"
							<?php echo program_track_attr( 'link', 'breadcrumb-programmes', 'programme-listing', 'componentBreadcrumb' ); ?>
						><?php esc_html_e( 'Programmes', 'university-programs' ); ?></a>
					</li>
					<li data-wp-bind--hidden="!state.typeName">
						<span aria-current="page" data-wp-text="state.typeName"></span>
					</li>
				</ol>
			</nav>

			<p class="listing__intro"><?php esc_html_e( 'Discover a campus that blends Scottish heritage with Indian innovation. A global education awaits!', 'university-programs' ); ?></p>

			<?php get_template_part( 'template-parts/filter-bar' ); ?>

			<div
				class="listing__results"
				aria-live="polite"
				data-wp-bind--aria-busy="state.isLoading"
				data-wp-class--is-loading="state.isLoading"
			>
				<p class="listing__status" data-wp-bind--hidden="!state.isLoading">
					<span class="spinner" aria-hidden="true"></span>
					<?php esc_html_e( 'Loading programmes…', 'university-programs' ); ?>
				</p>

				<template data-wp-each--group="state.groups" data-wp-each-key="context.group.slug">
					<section class="listing__group">
						<h2
							class="section-title section-title--navy"
							data-wp-class--screen-reader-text="!context.group.showHeading"
							data-wp-text="context.group.heading"
						></h2>
						<ul class="program-grid">
							<template data-wp-each--program="context.group.programs" data-wp-each-key="context.program.id">
								<li class="program-grid__item">
									<?php get_template_part( 'template-parts/program-card', null, array( 'interactive' => true ) ); ?>
								</li>
							</template>
						</ul>
					</section>
				</template>

				<p class="listing__empty" data-wp-bind--hidden="!state.isEmpty">
					<?php esc_html_e( 'No programmes found for this type yet.', 'university-programs' ); ?>
				</p>

				<p class="listing__error" hidden data-wp-bind--hidden="!state.hasError">
					<?php esc_html_e( 'Programmes could not be loaded.', 'university-programs' ); ?>
					<a data-wp-bind--href="state.currentUrl" href="<?php echo esc_url( university_programmes_url( $university_data['type'] ) ); ?>"><?php esc_html_e( 'Reload the page', 'university-programs' ); ?></a>
				</p>
			</div>
		</div>
	</div>
</div>
