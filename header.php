<?php
/**
 * Site header.
 *
 * @package University_Programs
 */

defined( 'ABSPATH' ) || exit;
?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link screen-reader-text" href="#main"><?php esc_html_e( 'Skip to content', 'university-programs' ); ?></a>

<header class="site-header">
	<div class="site-header__bar container">
		<div class="site-header__brand">
			<?php if ( has_custom_logo() ) : ?>
				<?php the_custom_logo(); ?>
			<?php else : ?>
				<a class="custom-logo-link" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home" <?php echo program_track_attr( 'link', 'logo', 'site-header', 'componentLink' ); ?>>
					<img class="custom-logo" src="<?php echo esc_url( UNIVERSITY_URI . '/assets/images/logo.png' ); ?>" width="177" height="74" alt="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>">
				</a>
			<?php endif; ?>
		</div>

		<button class="site-header__toggle" type="button" aria-controls="site-navigation" aria-expanded="false" <?php echo program_track_attr( 'button', 'toggle-menu', 'site-header', 'componentButton' ); ?>>
			<?php university_icon( 'menu', 'icon-open' ); ?>
			<?php university_icon( 'close', 'icon-close' ); ?>
			<span class="screen-reader-text"><?php esc_html_e( 'Menu', 'university-programs' ); ?></span>
		</button>

		<nav id="site-navigation" class="site-nav" aria-label="<?php esc_attr_e( 'Primary', 'university-programs' ); ?>">
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'primary',
					'menu_class'     => 'site-nav__menu',
					'container'      => false,
					'depth'          => 1,
					'fallback_cb'    => false,
				)
			);
			?>
			<?php if ( university_option( 'apply_url' ) ) : ?>
				<a class="button button--yellow site-nav__apply" href="<?php echo esc_url( university_option( 'apply_url' ) ); ?>" <?php echo program_track_attr( 'link', 'apply-now', 'site-header', 'componentLink' ); ?>>
					<?php echo esc_html( university_option( 'apply_label' ) ); ?>
				</a>
			<?php else : ?>
				<a class="button button--yellow site-nav__apply" href="#enquire" data-enquiry-open <?php echo program_track_attr( 'link', 'apply-now', 'site-header', 'componentLink' ); ?>>
					<?php echo esc_html( university_option( 'apply_label' ) ); ?>
				</a>
			<?php endif; ?>
		</nav>
	</div>

	<?php if ( university_option( 'parent_site_url' ) ) : ?>
		<div class="site-header__sub">
			<div class="container">
				<a class="site-header__parent" href="<?php echo esc_url( university_option( 'parent_site_url' ) ); ?>" <?php echo program_track_attr( 'link', 'parent-site', 'site-header', 'componentLink' ); ?>>
					<?php echo esc_html( university_option( 'parent_site_label' ) ); ?>
				</a>
			</div>
		</div>
	<?php endif; ?>
</header>

<main id="main" class="site-main">
