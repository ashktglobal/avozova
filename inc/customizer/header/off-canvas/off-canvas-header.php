<?php
/**
 * Avozova Theme - Off Canvas Header Section
 *
 * File: inc/customizer/header/off-canvas/off-canvas-header.php
 *
 * Registers the "Off Canvas Header" Customizer section.
 * The header is the row at the top of the panel: the optional title on the
 * left and the close button on the right (<header class="avozova-off-canvas__header">).
 *
 * Loaded by inc/customizer/header/loader.php, AFTER off-canvas/off-canvas.php.
 * That file gives this one its helpers:
 * - avozova_sanitize_dimensions()
 * - avozova_sanitize_off_canvas_color()
 *
 * Frontend CSS: printed by
 * inc/dynamic-css/header/off-canvas/off-canvas-header.php
 * (this file prints no CSS).
 *
 * Settings (an empty value = the theme default of off-canvas.css, section 9a):
 * General Tab:
 * - avozova_off_canvas_title               Title text (empty = no title).
 *
 * Design Tab (Colors at the top per theme convention):
 * - avozova_off_canvas_title_color         Title color (its CSS variable is
 *                                          printed by inc/dynamic-css/header/off-canvas.php).
 * - avozova_off_canvas_header_bg_color     Header background color.
 * - avozova_off_canvas_header_border_color Bottom border color.
 * - avozova_off_canvas_header_border_width Bottom border width in px (0 = none).
 * - avozova_off_canvas_header_padding      Dimensions (top, right, bottom, left).
 * - avozova_off_canvas_header_margin       Dimensions (top, right, bottom, left).
 *
 * Tabs JS (getControlTab, section 'avozova_off_canvas_header_section'):
 * 'avozova_off_canvas_header_tabs' and 'avozova_off_canvas_title' belong to
 * General; all the other IDs above belong to Design.
 *
 * The template part (template-parts/header/off-canvas.php) gets the title
 * from avozova_render_off_canvas() in inc/customizer/header/off-canvas.php.
 *
 * @package Avozova
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}


/* =========================================================
 * 1. SANITIZE
 * ========================================================= */

if ( ! function_exists( 'avozova_sanitize_off_canvas_header_border_width' ) ) :

	/**
	 * Border width in px: '' (not set) or a whole number from 0 to 10.
	 *
	 * @param mixed $value Raw value.
	 * @return string
	 */
	function avozova_sanitize_off_canvas_header_border_width( $value ) {

		if ( '' === $value || null === $value || ! is_numeric( $value ) ) {
			return '';
		}

		return (string) min( 10, absint( $value ) );
	}

endif;


/* =========================================================
 * 2. CUSTOMIZER SECTION AND SETTINGS
 * ========================================================= */

if ( ! function_exists( 'avozova_register_off_canvas_header_customizer' ) ) :

	/**
	 * @param WP_Customize_Manager $wp_customize Customizer manager.
	 * @return void
	 */
	function avozova_register_off_canvas_header_customizer( $wp_customize ) {

		static $done = false;

		if ( $done ) {
			return;
		}

		$done = true;

		$section_id = 'avozova_off_canvas_header_section';

		/*
		 * Same panel as the main Off Canvas section (if it has one),
		 * so this section appears in the same place in the Customizer.
		 */
		$main_section = $wp_customize->get_section( 'avozova_header_off_canvas' );
		$panel        = ( $main_section && ! empty( $main_section->panel ) )
			? $main_section->panel
			: '';

		$section_args = array(
			'title'    => __( 'Off Canvas Header', 'avozova' ),
			'priority' => 56,
		);

		if ( '' !== $panel ) {
			$section_args['panel'] = $panel;
		}

		$wp_customize->add_section( $section_id, $section_args );


		/* ---------- Reusable Tabs Control ---------- */

		if ( class_exists( 'Avozova_Tabs_Control' ) ) {

			$wp_customize->add_setting(
				'avozova_off_canvas_header_tabs',
				array(
					'default'           => 'general',
					'sanitize_callback' => 'sanitize_key',
					'transport'         => 'postMessage',
				)
			);

			$wp_customize->add_control(
				new Avozova_Tabs_Control(
					$wp_customize,
					'avozova_off_canvas_header_tabs',
					array(
						'section'  => $section_id,
						'priority' => 1,
						'tabs'     => array(
							'general' => __( 'General', 'avozova' ),
							'design'  => __( 'Design', 'avozova' ),
						),
					)
				)
			);
		}


		/*
		 * Dimensions control class (Padding and Margin).
		 * Change it with this filter if your control has another class name.
		 */
		$dimensions_class = apply_filters(
			'avozova_off_canvas_dimensions_control_class',
			'Avozova_Dimensions_Control'
		);

		/* Dimensions start empty on every side: an empty field keeps the theme default. */
		$dimensions_default = array(
			'top'    => '',
			'right'  => '',
			'bottom' => '',
			'left'   => '',
			'unit'   => 'px',
			'linked' => '1',
		);


		/* ---------- Helpers for this section ---------- */

		$add_color = function ( $setting_id, $label, $priority, $description = '' ) use ( $wp_customize, $section_id ) {

			$wp_customize->add_setting(
				$setting_id,
				array(
					'default'           => '',
					'sanitize_callback' => 'avozova_sanitize_off_canvas_color',
					'transport'         => 'refresh',
				)
			);

			$args = array(
				'label'       => $label,
				'description' => $description,
				'section'     => $section_id,
				'priority'    => $priority,
			);

			if ( class_exists( 'Avozova_Color_Control' ) ) {
				$wp_customize->add_control(
					new Avozova_Color_Control( $wp_customize, $setting_id, $args )
				);
			} elseif ( class_exists( 'WP_Customize_Color_Control' ) ) {
				$wp_customize->add_control(
					new WP_Customize_Color_Control( $wp_customize, $setting_id, $args )
				);
			}
		};

		$add_dimensions = function ( $setting_id, $label, $priority, $description = '' ) use ( $wp_customize, $section_id, $dimensions_class, $dimensions_default ) {

			$wp_customize->add_setting(
				$setting_id,
				array(
					'default'           => $dimensions_default,
					'sanitize_callback' => 'avozova_sanitize_dimensions',
					'transport'         => 'refresh',
				)
			);

			if ( ! class_exists( $dimensions_class ) ) {

				if ( defined( 'WP_DEBUG' ) && WP_DEBUG ) {
					error_log( // phpcs:ignore WordPress.PHP.DevelopmentFunctions.error_log_error_log -- debug only.
						'Avozova Off-Canvas Header: missing control class ' . $dimensions_class
					);
				}

				return;
			}

			$wp_customize->add_control(
				new $dimensions_class(
					$wp_customize,
					$setting_id,
					array(
						'label'       => $label,
						'description' => $description,
						'section'     => $section_id,
						'priority'    => $priority,
					)
				)
			);
		};


		/* =========================================================
		 * GENERAL TAB CONTROLS
		 * ========================================================= */

		/* 1. Title (empty = no title) */

		$wp_customize->add_setting(
			'avozova_off_canvas_title',
			array(
				'default'           => '',
				'sanitize_callback' => 'sanitize_text_field',
				'transport'         => 'refresh',
			)
		);

		$wp_customize->add_control(
			'avozova_off_canvas_title',
			array(
				'type'        => 'text',
				'label'       => __( 'Panel Title', 'avozova' ),
				'description' => __( 'Shown at the top left of the panel. Leave empty for no title.', 'avozova' ),
				'section'     => $section_id,
				'priority'    => 10,
			)
		);


		/* =========================================================
		 * DESIGN TAB CONTROLS (Colors at the top)
		 * ========================================================= */

		/* 1. Title Color (empty = same as the drawer text color) */

		$add_color(
			'avozova_off_canvas_title_color',
			__( 'Title Color', 'avozova' ),
			20
		);


		/* 2. Background Color (empty = same as the panel) */

		$add_color(
			'avozova_off_canvas_header_bg_color',
			__( 'Header Background Color', 'avozova' ),
			30,
			__( 'Empty = the panel background.', 'avozova' )
		);


		/* 3. Bottom Border Color */

		$add_color(
			'avozova_off_canvas_header_border_color',
			__( 'Bottom Border Color', 'avozova' ),
			40,
			__( 'Empty = the theme border color.', 'avozova' )
		);


		/* 4. Bottom Border Width (Reusable Slider Control) */

		$wp_customize->add_setting(
			'avozova_off_canvas_header_border_width',
			array(
				'default'           => '',
				'sanitize_callback' => 'avozova_sanitize_off_canvas_header_border_width',
				'transport'         => 'refresh',
			)
		);

		$border_width_args = array(
			'label'       => __( 'Bottom Border Width', 'avozova' ),
			'description' => __( 'A line below the header. Empty or 0 = no line.', 'avozova' ),
			'section'     => $section_id,
			'priority'    => 50,
			'input_attrs' => array(
				'min'  => 0,
				'max'  => 10,
				'step' => 1,
				'unit' => 'px',
			),
		);

		if ( class_exists( 'Avozova_Customize_Slider_Control' ) ) {
			$wp_customize->add_control(
				new Avozova_Customize_Slider_Control( $wp_customize, 'avozova_off_canvas_header_border_width', $border_width_args )
			);
		} else {
			$border_width_args['type'] = 'number';
			$wp_customize->add_control( 'avozova_off_canvas_header_border_width', $border_width_args );
		}


		/* 5. Padding and Margin */

		$add_dimensions(
			'avozova_off_canvas_header_padding',
			__( 'Header Padding', 'avozova' ),
			60,
			__( 'Empty fields keep the theme default.', 'avozova' )
		);

		$add_dimensions(
			'avozova_off_canvas_header_margin',
			__( 'Header Margin', 'avozova' ),
			70,
			__( 'Empty fields keep the theme default.', 'avozova' )
		);
	}

endif;

add_action( 'customize_register', 'avozova_register_off_canvas_header_customizer', 21 );