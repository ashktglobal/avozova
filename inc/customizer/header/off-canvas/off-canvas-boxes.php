<?php
/**
 * Avozova Theme - Off Canvas Element Boxes Section
 *
 * File: inc/customizer/header/off-canvas/off-canvas-boxes.php
 *
 * Registers the "Element Boxes" Customizer section of the Off Canvas.
 * Every element of the Off Canvas (menu, search, social ...) sits in its own
 * box (<div class="avozova-off-canvas__item">, off-canvas.css section 10b).
 * This section holds all the settings of those boxes.
 *
 * The section and the tabs are registered here, by the theme. The theme also
 * registers the one free setting (Box Border Color). The other box settings
 * are Pro features: the Avozova Pro plugin adds them to this same section
 * (inc/customizer/header/off-canvas/off-canvas-boxes.php of the plugin,
 * priority 30). Without the plugin the section shows only Box Border Color.
 *
 * Loaded by inc/customizer/header/loader.php, AFTER off-canvas.php. That file
 * gives this one its helpers:
 * - avozova_sanitize_off_canvas_color()
 *
 * The sub-panel trigger that opens this section is in
 * inc/customizer/header/off-canvas.php (General tab, control ID
 * 'avozova_oc_boxes_subpanel').
 *
 * Settings (an empty value = the theme default of off-canvas.css, section 10b).
 * All setting IDs start with avozova_off_canvas_ and are the same as before the
 * boxes got their own section, so values already saved keep working.
 *
 * General Tab (Layout), Pro:
 * - box_style               Soft, Flat or Outline.             Priority 10
 * - box_width               Width in percent (40 to 100).      Priority 20
 * - box_gap                 Distance between the boxes (px).   Priority 30
 * - box_padding             Dimensions.                        Priority 40
 * - box_margin              Dimensions.                        Priority 50
 *
 * Design Tab (Colors at the top per theme convention):
 * - box_bg_color            Background color, Pro.             Priority 110
 * - box_border_color        Border color, FREE (this file).    Priority 120
 * - box_hover_border_color  Border color on hover, Pro.        Priority 130
 * - box_glow_color          Glow color on hover, Pro.          Priority 140
 * - divider_color           Line color between the elements,
 *                           FREE (this file).                  Priority 145
 * - box_glow_size           Glow size (px), Pro.               Priority 150
 * - box_border_width        Dimensions, Pro.                   Priority 160
 * - box_border_style        Solid, Dashed, Dotted, Double, Pro. Priority 170
 * - box_border_radius       Dimensions, Pro.                   Priority 180
 * - divider_thickness       Line thickness (px), Pro.          Priority 190
 * - divider_length          Line length (percent), Pro.        Priority 200
 * - divider_opacity         Line opacity (percent), Pro.       Priority 210
 *
 * The Divider settings change the line between the elements, which is printed
 * only while "Item Divider" is on (General tab of the Off Canvas section).
 * Divider Style (General tab, priority 60) is registered by the Pro plugin.
 *
 * Tabs JS (getControlTab, section 'avozova_off_canvas_boxes_section'):
 * - General: 'avozova_off_canvas_boxes_tabs', 'avozova_off_canvas_box_style',
 *   'avozova_off_canvas_box_width', 'avozova_off_canvas_box_gap',
 *   'avozova_off_canvas_box_padding', 'avozova_off_canvas_box_margin',
 *   'avozova_off_canvas_divider_style'.
 * - Design: all the other IDs above.
 *
 * The CSS of all these settings is printed by
 * inc/dynamic-css/header/off-canvas/off-canvas-boxes.php.
 *
 * @package Avozova
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}


/* =========================================================
 * 1. CUSTOMIZER SECTION AND SETTINGS
 * ========================================================= */

if ( ! function_exists( 'avozova_register_off_canvas_boxes_customizer' ) ) :

	/**
	 * @param WP_Customize_Manager $wp_customize Customizer manager.
	 * @return void
	 */
	function avozova_register_off_canvas_boxes_customizer( $wp_customize ) {

		static $done = false;

		if ( $done ) {
			return;
		}

		$done = true;

		$section_id = 'avozova_off_canvas_boxes_section';

		/*
		 * Same panel as the main Off Canvas section (if it has one),
		 * so this section appears in the same place in the Customizer.
		 */
		$main_section = $wp_customize->get_section( 'avozova_header_off_canvas' );
		$panel        = ( $main_section && ! empty( $main_section->panel ) )
			? $main_section->panel
			: '';

		$section_args = array(
			'title'    => __( 'Element Boxes', 'avozova' ),
			'priority' => 58,
		);

		if ( '' !== $panel ) {
			$section_args['panel'] = $panel;
		}

		$wp_customize->add_section( $section_id, $section_args );


		/* ---------- Reusable Tabs Control ---------- */

		if ( class_exists( 'Avozova_Tabs_Control' ) ) {

			$wp_customize->add_setting(
				'avozova_off_canvas_boxes_tabs',
				array(
					'default'           => 'general',
					'sanitize_callback' => 'sanitize_key',
					'transport'         => 'postMessage',
				)
			);

			$wp_customize->add_control(
				new Avozova_Tabs_Control(
					$wp_customize,
					'avozova_off_canvas_boxes_tabs',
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


		/* =========================================================
		 * DESIGN TAB CONTROLS (free)
		 * ========================================================= */

		/* Box Border Color (empty = theme border color) */

		$wp_customize->add_setting(
			'avozova_off_canvas_box_border_color',
			array(
				'default'           => '',
				'sanitize_callback' => 'avozova_sanitize_off_canvas_color',
				'transport'         => 'refresh',
			)
		);

		$border_color_args = array(
			'label'       => __( 'Box Border Color', 'avozova' ),
			'description' => __( 'Empty = the theme border color.', 'avozova' ),
			'section'     => $section_id,
			'priority'    => 120,
		);

		if ( class_exists( 'Avozova_Color_Control' ) ) {

			$wp_customize->add_control(
				new Avozova_Color_Control(
					$wp_customize,
					'avozova_off_canvas_box_border_color',
					$border_color_args
				)
			);

		} elseif ( class_exists( 'WP_Customize_Color_Control' ) ) {

			$wp_customize->add_control(
				new WP_Customize_Color_Control(
					$wp_customize,
					'avozova_off_canvas_box_border_color',
					$border_color_args
				)
			);
		}


		/* Divider Color: the line between the elements (empty = the drawer text color) */

		$wp_customize->add_setting(
			'avozova_off_canvas_divider_color',
			array(
				'default'           => '',
				'sanitize_callback' => 'avozova_sanitize_off_canvas_color',
				'transport'         => 'refresh',
			)
		);

		$divider_color_args = array(
			'label'       => __( 'Divider Color', 'avozova' ),
			'description' => __( 'The line between the elements (shown when Item Divider is on). Empty = the drawer text color.', 'avozova' ),
			'section'     => $section_id,
			'priority'    => 145,
		);

		if ( class_exists( 'Avozova_Color_Control' ) ) {

			$wp_customize->add_control(
				new Avozova_Color_Control(
					$wp_customize,
					'avozova_off_canvas_divider_color',
					$divider_color_args
				)
			);

		} elseif ( class_exists( 'WP_Customize_Color_Control' ) ) {

			$wp_customize->add_control(
				new WP_Customize_Color_Control(
					$wp_customize,
					'avozova_off_canvas_divider_color',
					$divider_color_args
				)
			);
		}
	}

endif;

add_action( 'customize_register', 'avozova_register_off_canvas_boxes_customizer', 21 );