<?php
/**
 * Customizer settings: hero text, grade range, contact info, colors.
 *
 * @package MMG_Academy_Edu
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class MMG_Academy_Edu_Customizer {

	/**
	 * Hook everything up.
	 */
	public function register() {
		add_action( 'customize_register', array( $this, 'customize_register' ) );
	}

	/**
	 * Register Customizer panel, sections, settings and controls.
	 *
	 * @param WP_Customize_Manager $wp_customize Customizer manager instance.
	 */
	public function customize_register( $wp_customize ) {

		$wp_customize->add_panel(
			'mmg_academy_edu_panel',
			array(
				'title'    => esc_html__( 'Academy Edu Settings', 'mmg-academy-edu' ),
				'priority' => 30,
			)
		);

		// --- Hero section -------------------------------------------------
		$wp_customize->add_section(
			'mmg_academy_edu_hero',
			array(
				'title' => esc_html__( 'Homepage Hero', 'mmg-academy-edu' ),
				'panel' => 'mmg_academy_edu_panel',
			)
		);

		$this->add_text_setting(
			$wp_customize,
			'mmg_academy_edu_hero_title',
			esc_html__( 'Empowering Students, Grades 5 to 12', 'mmg-academy-edu' ),
			esc_html__( 'Hero Title', 'mmg-academy-edu' ),
			'mmg_academy_edu_hero'
		);

		$this->add_text_setting(
			$wp_customize,
			'mmg_academy_edu_hero_subtitle',
			esc_html__( 'A supportive academic community preparing middle and high school students for what comes next.', 'mmg-academy-edu' ),
			esc_html__( 'Hero Subtitle', 'mmg-academy-edu' ),
			'mmg_academy_edu_hero',
			'textarea'
		);

		$this->add_text_setting(
			$wp_customize,
			'mmg_academy_edu_hero_button_text',
			esc_html__( 'Apply for Admission', 'mmg-academy-edu' ),
			esc_html__( 'Hero Button Text', 'mmg-academy-edu' ),
			'mmg_academy_edu_hero'
		);

		$wp_customize->add_setting(
			'mmg_academy_edu_hero_button_url',
			array(
				'default'           => home_url( '/admissions/' ),
				'sanitize_callback' => 'esc_url_raw',
			)
		);

		$wp_customize->add_control(
			'mmg_academy_edu_hero_button_url',
			array(
				'label'   => esc_html__( 'Hero Button URL', 'mmg-academy-edu' ),
				'section' => 'mmg_academy_edu_hero',
				'type'    => 'url',
			)
		);

		// --- Contact section ------------------------------------------------
		$wp_customize->add_section(
			'mmg_academy_edu_contact',
			array(
				'title' => esc_html__( 'Contact Info', 'mmg-academy-edu' ),
				'panel' => 'mmg_academy_edu_panel',
			)
		);

		$this->add_text_setting(
			$wp_customize,
			'mmg_academy_edu_phone',
			'',
			esc_html__( 'Phone Number', 'mmg-academy-edu' ),
			'mmg_academy_edu_contact'
		);

		$this->add_text_setting(
			$wp_customize,
			'mmg_academy_edu_address',
			'',
			esc_html__( 'Campus Address', 'mmg-academy-edu' ),
			'mmg_academy_edu_contact',
			'textarea'
		);

		// --- Colors ----------------------------------------------------
		$wp_customize->add_setting(
			'mmg_academy_edu_accent_color',
			array(
				'default'           => '#d4a017',
				'sanitize_callback' => 'sanitize_hex_color',
			)
		);

		$wp_customize->add_control(
			new WP_Customize_Color_Control(
				$wp_customize,
				'mmg_academy_edu_accent_color',
				array(
					'label'   => esc_html__( 'Accent Color', 'mmg-academy-edu' ),
					'section' => 'colors',
				)
			)
		);
	}

	/**
	 * Helper to register a text/textarea setting + control pair with
	 * sane sanitization, so each call site stays a single readable line.
	 *
	 * @param WP_Customize_Manager $wp_customize Customizer manager instance.
	 * @param string                $id           Setting id.
	 * @param string                $default      Default value.
	 * @param string                $label        Control label.
	 * @param string                $section      Section id.
	 * @param string                $type         'text' or 'textarea'.
	 */
	private function add_text_setting( $wp_customize, $id, $default, $label, $section, $type = 'text' ) {
		$sanitize_callback = ( 'textarea' === $type ) ? 'sanitize_textarea_field' : 'sanitize_text_field';

		$wp_customize->add_setting(
			$id,
			array(
				'default'           => $default,
				'sanitize_callback' => $sanitize_callback,
			)
		);

		$wp_customize->add_control(
			$id,
			array(
				'label'   => $label,
				'section' => $section,
				'type'    => $type,
			)
		);
	}
}
