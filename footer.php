<?php
/**
 * Site footer.
 *
 * @package University_Programs
 */

defined( 'ABSPATH' ) || exit;
?>
</main>

<footer class="site-footer">
	<div class="site-footer__main">
		<div class="container site-footer__grid">
			<div class="site-footer__about">
				<a class="site-footer__logo" href="<?php echo esc_url( home_url( '/' ) ); ?>" <?php echo program_track_attr( 'link', 'logo', 'site-footer', 'componentLink' ); ?>>
					<img src="<?php echo esc_url( UNIVERSITY_URI . '/assets/images/logo.png' ); ?>" width="153" height="64" alt="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>" loading="lazy">
				</a>

				<address class="site-footer__address">
					<?php echo nl2br( esc_html( university_option( 'footer_address' ) ) ); ?>
				</address>

				<?php $university_phone = university_option( 'footer_phone' ); ?>
				<?php if ( $university_phone ) : ?>
					<p class="site-footer__phone">
						<?php esc_html_e( 'Tel:', 'university-programs' ); ?>
						<a href="<?php echo esc_url( 'tel:' . preg_replace( '/[^0-9+]/', '', $university_phone ) ); ?>" <?php echo program_track_attr( 'link', 'phone', 'site-footer', 'componentLink' ); ?>><?php echo esc_html( $university_phone ); ?></a>
					</p>
				<?php endif; ?>

				<?php
				wp_nav_menu(
					array(
						'theme_location'       => 'footer',
						'menu_class'           => 'site-footer__menu',
						'container'            => 'nav',
						'container_aria_label' => __( 'Footer', 'university-programs' ),
						'depth'                => 1,
						'fallback_cb'          => false,
					)
				);
				?>
			</div>

			<?php $university_social = university_social_links(); ?>
			<?php if ( $university_social ) : ?>
				<div class="site-footer__social">
					<h2 class="site-footer__title"><?php echo esc_html( university_option( 'footer_social_title' ) ); ?></h2>
					<ul class="social-links">
						<?php foreach ( $university_social as $university_link ) : ?>
							<li>
								<a href="<?php echo esc_url( $university_link[2] ); ?>" target="_blank" rel="noopener noreferrer" <?php echo program_track_attr( 'link', 'social-' . $university_link[0], 'site-footer', 'componentSocial' ); ?>>
									<?php university_icon( $university_link[0] ); ?>
									<span class="screen-reader-text"><?php echo esc_html( $university_link[1] ); ?></span>
								</a>
							</li>
						<?php endforeach; ?>
					</ul>
				</div>
			<?php endif; ?>
		</div>
	</div>

	<div class="site-footer__bottom">
		<div class="container">
			<?php
			wp_nav_menu(
				array(
					'theme_location'       => 'legal',
					'menu_class'           => 'site-footer__legal',
					'container'            => 'nav',
					'container_aria_label' => __( 'Legal', 'university-programs' ),
					'depth'                => 1,
					'fallback_cb'          => false,
				)
			);
			?>
			<p class="site-footer__copyright">&copy; <?php echo esc_html( university_option( 'footer_copyright' ) ); ?></p>
		</div>
	</div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
