<?php
/**
 * Footer template.
 *
 * @package MMG_Academy_Edu
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
</div><!-- #content .site-content-wrapper -->

<footer id="colophon" class="site-footer">
	<div class="ae-container">

		<?php if ( is_active_sidebar( 'footer-1' ) ) : ?>
			<div class="footer-widgets">
				<?php dynamic_sidebar( 'footer-1' ); ?>
			</div>
		<?php endif; ?>

		<nav class="footer-navigation" aria-label="<?php esc_attr_e( 'Footer Menu', 'mmg-academy-edu' ); ?>">
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'footer',
					'menu_id'        => 'footer-menu',
					'container'      => false,
					'depth'          => 1,
					'fallback_cb'    => false,
				)
			);
			?>
		</nav>

		<p class="site-info">
			&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?>
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php bloginfo( 'name' ); ?></a>.
			<?php esc_html_e( 'All rights reserved.', 'mmg-academy-edu' ); ?>
		</p>
	</div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
