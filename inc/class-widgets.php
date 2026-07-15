<?php
/**
 * Register widget areas (sidebars).
 *
 * @package MMG_Academy_Edu
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class MMG_Academy_Edu_Widgets {

	/**
	 * Hook everything up.
	 */
	public function register() {
		add_action( 'widgets_init', array( $this, 'register_sidebars' ) );
	}

	/**
	 * Register the primary sidebar and footer widget area.
	 */
	public function register_sidebars() {
		register_sidebar(
			array(
				'name'          => esc_html__( 'Primary Sidebar', 'mmg-academy-edu' ),
				'id'            => 'sidebar-1',
				'description'   => esc_html__( 'Appears on posts and pages, e.g. admissions or announcements widgets.', 'mmg-academy-edu' ),
				'before_widget' => '<section id="%1$s" class="widget %2$s">',
				'after_widget'  => '</section>',
				'before_title'  => '<h2 class="widget-title">',
				'after_title'   => '</h2>',
			)
		);

		register_sidebar(
			array(
				'name'          => esc_html__( 'Footer Widgets', 'mmg-academy-edu' ),
				'id'            => 'footer-1',
				'description'   => esc_html__( 'Displayed in the site footer, e.g. contact info or office hours.', 'mmg-academy-edu' ),
				'before_widget' => '<div id="%1$s" class="widget %2$s">',
				'after_widget'  => '</div>',
				'before_title'  => '<h2 class="widget-title">',
				'after_title'   => '</h2>',
			)
		);
	}
}
