<?php
/**
 * Enqueue stylesheets and scripts.
 *
 * @package MMG_Academy_Edu
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class MMG_Academy_Edu_Assets {

	/**
	 * Hook everything up.
	 */
	public function register() {
		add_action( 'wp_enqueue_scripts', array( $this, 'enqueue' ) );
		add_action( 'wp_head', array( $this, 'pingback_header' ) );
	}

	/**
	 * Enqueue the theme's front-end CSS/JS.
	 */
	public function enqueue() {
		wp_enqueue_style(
			'mmg-academy-edu-style',
			get_stylesheet_uri(),
			array(),
			MMG_ACADEMY_EDU_VERSION
		);

		wp_enqueue_script(
			'mmg-academy-edu-navigation',
			MMG_ACADEMY_EDU_URI . '/assets/js/navigation.js',
			array(),
			MMG_ACADEMY_EDU_VERSION,
			true
		);

		if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
			wp_enqueue_script( 'comment-reply' );
		}
	}

	/**
	 * Add the pingback URL for singular posts.
	 */
	public function pingback_header() {
		if ( is_singular() && pings_open() ) {
			printf( '<link rel="pingback" href="%s">' . "\n", esc_url( get_bloginfo( 'pingback_url' ) ) );
		}
	}
}
