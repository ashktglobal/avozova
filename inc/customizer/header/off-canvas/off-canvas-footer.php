<?php
/**
 * Avozova Theme - Off Canvas Footer Section
 *
 * File: inc/customizer/header/off-canvas/off-canvas-footer.php
 *
 * Registers the "Off Canvas Footer" Customizer section.
 * The footer sits at the bottom of the panel, below the scrolling content
 * (<footer class="avozova-off-canvas__footer">). It is printed only when
 * the footer text is not empty.
 *
 * Loaded by inc/customizer/header/loader.php, AFTER off-canvas/off-canvas.php.
 * That file gives this one its helpers:
 * - avozova_sanitize_dimensions()
 * - avozova_sanitize_off_canvas_color()
 *
 * Frontend CSS: printed by
 * inc/dynamic-css/header/off-canvas/off-canvas-footer.php
 * (this file prints no CSS).
 *
 * Settings (an empty value = the theme default of off-canvas.css, section 9b):
 * General Tab:
 * - avozova_off_canvas_footer              Footer text (empty = no footer).
 *
 * Design Tab (Colors at the top per theme convention):
 * - avozova_off_canvas_footer_text_color   Text color.
 * - avozova_off_canvas_footer_bg_color     Footer background color.
 * - avozova_off_canvas_footer_border_color Top border color.
 * - avozova_off_canvas_footer_font_size    Font size in px (10 to 24).
 * - avozova_off_canvas_footer_border_width Top border width in px (0 = none).
 * - avozova_off_canvas_footer_padding      Dimensions (top, right, bottom, left).
 * - avozova_off_canvas_footer_margin       Dimensions (top, right, bottom, left).
 *
 * Tabs JS (getControlTab, section 'avozova_off_canvas_footer_section'):
 * 'avozova_off_canvas_footer_tabs' and 'avozova_off_canvas_footer' belong to
 * General; all the other IDs above belong to Design.
 *
 * The template part (template-parts/header/off-canvas.php) gets the text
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

if ( ! function_exists( 'avozova_sanitize_off_canvas_footer_border_width' ) ) :

	/**
	 * Border width in px: '' (not set) or a whole number from 0 to 10.
	 *
	 * @param mixed $value Raw value.
	 * @return string
	 */
	function avozova_sanitize_off_canvas_footer_border_width( $value ) {

		if ( '' === $value || null === $value || ! is_numeric( $value ) ) {
			return '';
		}

		return (string) min( 10, absint( $value ) );
	}

endif;


if ( ! function_exists( 'avozova_sanitize_off_canvas_footer_font_size' ) ) :

	/**
	 * Font size in px: '' (not set) or a whole number from 10 to 24.
	 *
	 * @param mixed $value Raw value.
	 * @return string
	 */
	function avozova_sanitize_off_canvas_footer_font_size( $value ) {

		if ( '' === $value || null === $value || ! is_numeric( $value ) ) {
			return '';
		}

		return (string) min( 24, max( 10, absint( $value ) ) );
	}

endif;


/* =========================================================
 * 2. CUSTOMIZER SECTION AND SETTINGS
 * ========================================================= */

if ( ! function_exists( 'avozova_register_off_canvas_footer_customizer' ) ) :

	/**
	 * @param WP_Customize_Manager $wp_customize Customizer manager.
	 * @return void
	 */
	function avozova_register_off_canvas_footer_customizer( $wp_customize ) {

		static $done = false;

		if ( $done ) {
			return;
		}

		$done = true;

		$section_id = 'avozova_off_canvas_footer_section';

		/*
		 * Same panel as the main Off Canvas section (if it has one),
		 * so this section appears in the same place in the Customizer.
		 */
		$main_section = $wp_customize->get_section( 'avozova_header_off_canvas' );
		$panel        = ( $main_section && ! empty( $main_section->panel ) )
			? $main_section->panel
			: '';

		$section_args = array(
			'title'    => __( 'Off Canvas Footer', 'avozova' ),
			'priority' => 57,
		);

		if ( '' !== $panel ) {
			$section_args['panel'] = $panel;
		}

		$wp_customize->add_section( $section_id, $section_args );


		/* ---------- Reusable Tabs Control ---------- */

		if ( class_exists( 'Avozova_Tabs_Control' ) ) {

			$wp_customize->add_setting(
				'avozova_off_canvas_footer_tabs',
				array(
					'default'           => 'general',
					'sanitize_callback' => 'sanitize_key',
					'transport'         => 'postMessage',
				)
			);

			$wp_customize->add_control(
				new Avozova_Tabs_Control(
					$wp_customize,
					'avozova_off_canvas_footer_tabs',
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

		$add_slider = function ( $setting_id, $sanitize_callback, $label, $priority, $input_attrs, $description = '' ) use ( $wp_customize, $section_id ) {

			$wp_customize->add_setting(
				$setting_id,
				array(
					'default'           => '',
					'sanitize_callback' => $sanitize_callback,
					'transport'         => 'refresh',
				)
			);

			$args = array(
				'label'       => $label,
				'description' => $description,
				'section'     => $section_id,
				'priority'    => $priority,
				'input_attrs' => $input_attrs,
			);

			if ( class_exists( 'Avozova_Customize_Slider_Control' ) ) {
				$wp_customize->add_control(
					new Avozova_Customize_Slider_Control( $wp_customize, $setting_id, $args )
				);
			} else {
				$args['type'] = 'number';
				$wp_customize->add_control( $setting_id, $args );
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
						'Avozova Off-Canvas Footer: missing control class ' . $dimensions_class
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

		/* 1. Footer text (empty = no footer) */

		$wp_customize->add_setting(
			'avozova_off_canvas_footer',
			array(
				'default'           => '',
				'sanitize_callback' => 'wp_kses_post',
				'transport'         => 'refresh',
			)
		);

		$wp_customize->add_control(
			'avozova_off_canvas_footer',
			array(
				'type'        => 'textarea',
				'label'       => __( 'Footer Text', 'avozova' ),
				'description' => __(
					'Shown at the bottom of the panel. Simple links and bold text are allowed. Leave empty for no footer.',
					'avozova'
				),
				'section'     => $section_id,
				'priority'    => 10,
			)
		);


		/* =========================================================
		 * DESIGN TAB CONTROLS (Colors at the top)
		 * ========================================================= */

		/* 1. Text Color (empty = same as the drawer text color) */

		$add_color(
			'avozova_off_canvas_footer_text_color',
			__( 'Text Color', 'avozova' ),
			20
		);


		/* 2. Background Color (empty = same as the panel) */

		$add_color(
			'avozova_off_canvas_footer_bg_color',
			__( 'Footer Background Color', 'avozova' ),
			30,
			__( 'Empty = the panel background.', 'avozova' )
		);


		/* 3. Top Border Color */

		$add_color(
			'avozova_off_canvas_footer_border_color',
			__( 'Top Border Color', 'avozova' ),
			40,
			__( 'Empty = the theme border color.', 'avozova' )
		);


		/* 4. Font Size (Reusable Slider Control) */

		$add_slider(
			'avozova_off_canvas_footer_font_size',
			'avozova_sanitize_off_canvas_footer_font_size',
			__( 'Font Size', 'avozova' ),
			50,
			array(
				'min'  => 10,
				'max'  => 24,
				'step' => 1,
				'unit' => 'px',
			),
			__( 'From 10 to 24. Empty = the theme default.', 'avozova' )
		);


		/* 5. Top Border Width (Reusable Slider Control) */

		$add_slider(
			'avozova_off_canvas_footer_border_width',
			'avozova_sanitize_off_canvas_footer_border_width',
			__( 'Top Border Width', 'avozova' ),
			60,
			array(
				'min'  => 0,
				'max'  => 10,
				'step' => 1,
				'unit' => 'px',
			),
			__( 'The line above the footer. Empty = the theme default (1px), 0 = no line.', 'avozova' )
		);


		/* 6. Padding and Margin */

		$add_dimensions(
			'avozova_off_canvas_footer_padding',
			__( 'Footer Padding', 'avozova' ),
			70,
			__( 'Empty fields keep the theme default.', 'avozova' )
		);

		$add_dimensions(
			'avozova_off_canvas_footer_margin',
			__( 'Footer Margin', 'avozova' ),
			80,
			__( 'Empty fields keep the theme default.', 'avozova' )
		);
	}

endif;

add_action( 'customize_register', 'avozova_register_off_canvas_footer_customizer', 21 );