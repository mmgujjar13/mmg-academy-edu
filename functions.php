<?php
/**
 * Academy Edu theme bootstrap.
 *
 * Loads the OOP class files and boots the theme through a singleton
 * controller. Kept deliberately thin: functions.php should only wire
 * things together, never contain business logic.
 *
 * @package MMG_Academy_Edu
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

define( 'MMG_ACADEMY_EDU_VERSION', '1.0.7' );
define( 'MMG_ACADEMY_EDU_DIR', get_template_directory() );
define( 'MMG_ACADEMY_EDU_URI', get_template_directory_uri() );

/**
 * Class map for a lightweight PSR-4-ish autoloader.
 * Avoids requiring Composer for a theme that must run on any host.
 */
spl_autoload_register(
	function ( $class ) {
		if ( strpos( $class, 'MMG_Academy_Edu_' ) !== 0 ) {
			return;
		}

		$file_name = strtolower( str_replace( '_', '-', $class ) );
		$file_name = str_replace( 'mmg-academy-edu-', 'class-', $file_name );
		$path      = MMG_ACADEMY_EDU_DIR . '/inc/' . $file_name . '.php';

		if ( file_exists( $path ) ) {
			require_once $path;
		}
	}
);

/**
 * The main controller class is required directly (not left to the
 * autoloader) because the whole theme depends on it — if this file were
 * ever misnamed, the resulting fatal should point straight here.
 */
require_once MMG_ACADEMY_EDU_DIR . '/inc/class-theme.php';

/**
 * Boot the theme once all plugins are loaded, via the singleton controller.
 */
function mmg_academy_edu_boot() {
	MMG_Academy_Edu_Theme::instance();
}
add_action( 'after_setup_theme', 'mmg_academy_edu_boot', 1 );
