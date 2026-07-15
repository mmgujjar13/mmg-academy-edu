<?php
/**
 * Core singleton controller for the theme.
 *
 * Responsible only for instantiating the theme's component classes.
 * Each component owns one concern (setup, assets, widgets, customizer,
 * nav walker), which keeps the codebase testable and WPCS-friendly.
 *
 * @package MMG_Academy_Edu
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

final class MMG_Academy_Edu_Theme {

	/**
	 * Single stored instance.
	 *
	 * @var MMG_Academy_Edu_Theme|null
	 */
	private static $instance = null;

	/**
	 * Instantiated component objects, keyed by name.
	 *
	 * @var array
	 */
	private $components = array();

	/**
	 * Get (and lazily create) the singleton instance.
	 *
	 * @return MMG_Academy_Edu_Theme
	 */
	public static function instance() {
		if ( null === self::$instance ) {
			self::$instance = new self();
		}

		return self::$instance;
	}

	/**
	 * Private constructor: wires up components. Use instance() instead.
	 */
	private function __construct() {
		$this->components['setup']      = new MMG_Academy_Edu_Setup();
		$this->components['assets']      = new MMG_Academy_Edu_Assets();
		$this->components['widgets']     = new MMG_Academy_Edu_Widgets();
		$this->components['customizer']  = new MMG_Academy_Edu_Customizer();

		foreach ( $this->components as $component ) {
			if ( method_exists( $component, 'register' ) ) {
				$component->register();
			}
		}
	}

	/**
	 * Prevent cloning of the singleton instance.
	 */
	private function __clone() {}

	/**
	 * Prevent unserializing of the singleton instance.
	 */
	public function __wakeup() {
		throw new \Exception( 'Cannot unserialize a singleton.' );
	}

	/**
	 * Fetch a registered component by key, e.g. instance()->get( 'assets' ).
	 *
	 * @param string $key Component key.
	 * @return object|null
	 */
	public function get( $key ) {
		return isset( $this->components[ $key ] ) ? $this->components[ $key ] : null;
	}
}
