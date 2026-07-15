<?php
/**
 * Core theme setup: supports, menus, image sizes, content width.
 *
 * @package MMG_Academy_Edu
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class MMG_Academy_Edu_Setup {

	/**
	 * Hook everything up. Called by MMG_Academy_Edu_Theme.
	 */
	public function register() {
		add_action( 'after_setup_theme', array( $this, 'theme_support' ) );
		add_action( 'after_setup_theme', array( $this, 'content_width' ) );
		add_action( 'init', array( $this, 'register_menus' ) );
		add_action( 'init', array( $this, 'register_block_extras' ) );
		add_filter( 'excerpt_length', array( $this, 'excerpt_length' ) );
		add_filter( 'excerpt_more', array( $this, 'excerpt_more' ) );
	}

	/**
	 * Declare theme support features.
	 */
	public function theme_support() {
		load_theme_textdomain( 'mmg-academy-edu', MMG_ACADEMY_EDU_DIR . '/languages' );

		add_theme_support( 'title-tag' );
		add_theme_support( 'post-thumbnails' );
		add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script', 'navigation-widgets' ) );
		add_theme_support( 'automatic-feed-links' );
		add_theme_support( 'custom-logo', array(
			'height'      => 80,
			'width'       => 240,
			'flex-height' => true,
			'flex-width'  => true,
		) );
		add_theme_support( 'custom-header', array(
			'width'  => 1600,
			'height' => 400,
			'flex-height' => true,
		) );
		add_theme_support( 'align-wide' );
		add_theme_support( 'responsive-embeds' );
		add_theme_support( 'wp-block-styles' );
		add_theme_support( 'editor-styles' );
		add_editor_style( 'editor-style.css' );

		add_theme_support(
			'custom-background',
			array(
				'default-color' => 'f7f8fa',
				'default-image' => '',
			)
		);

		add_image_size( 'mmg-academy-edu-card', 480, 320, true );

		register_nav_menus(
			array(
				'primary' => esc_html__( 'Primary Menu', 'mmg-academy-edu' ),
				'footer'  => esc_html__( 'Footer Menu', 'mmg-academy-edu' ),
			)
		);
	}

	/**
	 * Register custom block styles and block patterns so the theme has a
	 * documented on-ramp toward full site editing / block themes, even
	 * though it remains a classic theme for now.
	 */
	public function register_block_extras() {
		if ( function_exists( 'register_block_style' ) ) {
			register_block_style(
				'core/button',
				array(
					'name'         => 'mmg-academy-edu-gold-outline',
					'label'        => esc_html__( 'Gold Outline', 'mmg-academy-edu' ),
					'inline_style' => '.wp-block-button__link.is-style-mmg-academy-edu-gold-outline {
						background: transparent;
						border: 2px solid var(--ae-gold);
						color: var(--ae-navy);
					}',
				)
			);

			register_block_style(
				'core/group',
				array(
					'name'         => 'mmg-academy-edu-card',
					'label'        => esc_html__( 'Academy Card', 'mmg-academy-edu' ),
					'inline_style' => '.wp-block-group.is-style-mmg-academy-edu-card {
						background: #fff;
						border-radius: 10px;
						padding: 22px;
						box-shadow: 0 1px 4px rgba(16, 36, 62, 0.08);
					}',
				)
			);
		}

		if ( function_exists( 'register_block_pattern' ) ) {
			register_block_pattern(
				'mmg-academy-edu/grade-band-notice',
				array(
					'title'       => esc_html__( 'Grade Band Notice', 'mmg-academy-edu' ),
					'description' => esc_html__( 'A highlighted notice box for grade-specific announcements.', 'mmg-academy-edu' ),
					'categories'  => array( 'text' ),
					'content'     => '<!-- wp:group {"style":{"color":{"background":"#f7f8fa"}},"className":"is-style-mmg-academy-edu-card"} -->
<div class="wp-block-group is-style-mmg-academy-edu-card" style="background-color:#f7f8fa"><!-- wp:heading {"level":3} -->
<h3>' . esc_html__( 'Grades 9-12 Notice', 'mmg-academy-edu' ) . '</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>' . esc_html__( 'Add your announcement text here.', 'mmg-academy-edu' ) . '</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->',
				)
			);
		}
	}

	/**
	 * Set the $content_width global used by embeds/images.
	 */
	public function content_width() {
		$GLOBALS['content_width'] = apply_filters( 'mmg_academy_edu_content_width', 780 );
	}

	/**
	 * Register nav menu locations (kept separate from theme_support on purpose
	 * so menus are available even if theme_support runs on a different hook
	 * in a child theme).
	 */
	public function register_menus() {
		// Intentionally empty: registration happens in theme_support().
		// Present here so child themes have a stable, late `init` hook
		// to add additional menu locations without re-declaring existing ones.
	}

	/**
	 * Shorten default excerpt length to suit card layouts.
	 *
	 * @param int $length Default length.
	 * @return int
	 */
	public function excerpt_length( $length ) {
		return 30;
	}

	/**
	 * Replace the default "[...]" excerpt suffix.
	 *
	 * @param string $more Default more string.
	 * @return string
	 */
	public function excerpt_more( $more ) {
		return '&hellip;';
	}
}
