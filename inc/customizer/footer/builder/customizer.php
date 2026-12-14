<?php
/**
 * File: inc/customizer/footer/builder/customizer.php
 *
 * Avozova Theme - Footer Builder: Customizer Registration
 *
 * The dividers below the "Show Builder Panel" toggle and below "Panel Position"
 * use the reusable Avozova_Universal_Divider component
 * (inc/customizer/controls/avozova-divider.php).
 *
 * The Design tab controls of the <footer> wrapper (Background Color,
 * Border Color, Border Width, Margin, Padding) are registered in
 * wrapper.php, by avozova_register_footer_wrapper_controls().
 *
 * @package Avozova
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'avozova_register_footer_builder_customizer' ) ) {

	function avozova_register_footer_builder_customizer( $wp_customize ) {

		/* Footer row settings sections (controls come from rows.php). */

		$rows = array(
			'above'   => __( 'Above Footer Settings', 'avozova' ),
			'primary' => __( 'Primary Footer Settings', 'avozova' ),
			'below'   => __( 'Below Footer Settings', 'avozova' ),
		);

		$priority = 11;

		foreach ( $rows as $row_id => $row_title ) {

			$section_id = 'avozova_footer_' . $row_id . '_footer';

			$wp_customize->add_section(
				$section_id,
				array(
					'title'    => $row_title,
					'priority' => $priority++,
				)
			);

			if ( function_exists( 'avozova_register_footer_row_settings_controls' ) ) {
				avozova_register_footer_row_settings_controls( $wp_customize, $row_id, $section_id );
			}
		}


		/* Builder data setting. */

		$wp_customize->add_setting(
			'avozova_footer_builder_data',
			array(
				'default'           => wp_json_encode( avozova_get_default_footer_layout() ),
				'sanitize_callback' => 'avozova_sanitize_footer_builder_data',
				'transport'         => 'refresh',
			)
		);


		/* Tabs. */

		$wp_customize->add_setting(
			'avozova_footer_builder_tab_state',
			array(
				'default'           => 'general',
				'sanitize_callback' => 'sanitize_text_field',
			)
		);

		if ( class_exists( 'Avozova_Tabs_Control' ) ) {

			$wp_customize->add_control(
				new Avozova_Tabs_Control(
					$wp_customize,
					'avozova_footer_builder_tab_state',
					array(
						'section'  => 'avozova_footer_builder',
						'tabs'     => array(
							'general' => __( 'Elements', 'avozova' ),
							'design'  => __( 'Design', 'avozova' ),
						),
						'priority' => 5,
					)
				)
			);
		}


		/* =====================================================
		 * 5.3b BUILDER PANEL ON/OFF TOGGLE (Elements tab, top)
		 * ===================================================== */

		$wp_customize->add_setting(
			'avozova_footer_builder_panel_visible',
			array(
				'default'           => true,
				'sanitize_callback' => 'wp_validate_boolean',
				'transport'         => 'postMessage',
			)
		);

		$panel_visible_args = array(
			'label'       => __( 'Show Builder Panel', 'avozova' ),
			'description' => __( 'Turn the panel off to see a clean preview.', 'avozova' ),
			'section'     => 'avozova_footer_builder',
			'priority'    => 6,
		);

		if ( class_exists( 'Avozova_Toggle_Control' ) ) {

			$panel_visible_args['input_attrs'] = array(
				'toggle_style' => 'square',
				'toggle_size'  => 'medium',
			);

			$wp_customize->add_control(
				new Avozova_Toggle_Control(
					$wp_customize,
					'avozova_footer_builder_panel_visible',
					$panel_visible_args
				)
			);

		} else {

			$panel_visible_args['type'] = 'checkbox';

			$wp_customize->add_control(
				'avozova_footer_builder_panel_visible',
				$panel_visible_args
			);
		}


		/* =====================================================
		 * 5.3b.1 DIVIDER AFTER THE PANEL TOGGLE (Priority 7)
		 *
		 * Reusable Divider control (saves nothing). The ID has no
		 * "design" keyword, so the tabs JS keeps it in the Elements tab.
		 * ===================================================== */

		if ( function_exists( 'avozova_add_divider_control' ) ) {

			avozova_add_divider_control(
				$wp_customize,
				'avozova_footer_builder_panel_divider',
				'avozova_footer_builder',
				array( 'type' => 'solid' ),
				7
			);
		}


		/* =====================================================
		 * 5.3c BUILDER PANEL POSITION (Top / Bottom)
		 * ===================================================== */

		$wp_customize->add_setting(
			'avozova_footer_builder_panel_position',
			array(
				'default'           => 'top',
				'sanitize_callback' => function_exists( 'avozova_sanitize_builder_panel_position' )
					? 'avozova_sanitize_builder_panel_position'
					: 'sanitize_key',
				'transport'         => 'postMessage',
			)
		);

		$panel_position_args = array(
			'label'    => __( 'Panel Position', 'avozova' ),
			'section'  => 'avozova_footer_builder',
			'priority' => 8,
			'choices'  => array(
				'top'    => __( 'Top', 'avozova' ),
				'bottom' => __( 'Bottom', 'avozova' ),
			),
		);

		if ( class_exists( 'Avozova_Radio_2_Control' ) ) {

			$wp_customize->add_control(
				new Avozova_Radio_2_Control(
					$wp_customize,
					'avozova_footer_builder_panel_position',
					$panel_position_args
				)
			);

		} else {

			$panel_position_args['type'] = 'radio';

			$wp_customize->add_control(
				'avozova_footer_builder_panel_position',
				$panel_position_args
			);
		}


		/* =====================================================
		 * 5.3c.1 DIVIDER AFTER PANEL POSITION (Priority 9)
		 *
		 * Reusable Divider control (saves nothing). The ID has no
		 * "design" keyword, so the tabs JS keeps it in the Elements tab.
		 * The Builder control follows at priority 10.
		 * ===================================================== */

		if ( function_exists( 'avozova_add_divider_control' ) ) {

			avozova_add_divider_control(
				$wp_customize,
				'avozova_footer_builder_position_divider',
				'avozova_footer_builder',
				array( 'type' => 'solid' ),
				9
			);
		}


		/* Builder control. */

		if ( class_exists( 'Avozova_Footer_Builder_Control' ) ) {

			$wp_customize->add_control(
				new Avozova_Footer_Builder_Control(
					$wp_customize,
					'avozova_footer_builder_data',
					array(
						'label'    => __( 'Footer Builder', 'avozova' ),
						'section'  => 'avozova_footer_builder',
						'priority' => 10,
					)
				)
			);
		}


		/* =====================================================
		 * DESIGN TAB: FOOTER WRAPPER CONTROLS (priority 110-114)
		 *
		 * Background Color, Border Color, Border Width, Margin and
		 * Padding live in wrapper.php.
		 * ===================================================== */

		if ( function_exists( 'avozova_register_footer_wrapper_controls' ) ) {
			avozova_register_footer_wrapper_controls( $wp_customize, 'avozova_footer_builder' );
		}
	}
}