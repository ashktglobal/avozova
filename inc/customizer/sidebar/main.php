<?php
/**
 * Avozova - Main Sidebar Customizer options
 *
 * File: inc/customizer/sidebar/main.php
 *
 * Section ID: avozova_sidebar_section
 * Setting IDs: avozova_sidebar_*
 *
 * General tab: Layout (No/Left/Right/Bottom), Style (Boxed/Unboxed), Width (%)
 * Design tab: Widget colors + padding
 *
 * Style default: Boxed. The same default is used in
 * inc/dynamic-css/sidebar/main.php, so the Customizer and the site match
 * even before the user saves anything.
 *
 * Dividers: every divider is added with
 * avozova_sidebar_add_divider() (common.php), which uses the reusable
 * Avozova Universal Divider component.
 *
 * Icons: this file contains no SVG. Layout card icons are loaded by name
 * through avozova_get_icon() from avozova-icons.php.
 *
 * @package Avozova
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'avozova_sanitize_sidebar_style' ) ) {
	function avozova_sanitize_sidebar_style( $value ) {
		$value   = sanitize_key( $value );
		$allowed = array( 'boxed', 'unboxed' );

		return in_array( $value, $allowed, true ) ? $value : 'boxed';
	}
}

if ( ! function_exists( 'avozova_sanitize_sidebar_width' ) ) {
	function avozova_sanitize_sidebar_width( $value ) {
		$width = absint( $value );

		if ( $width < 20 ) {
			return 20;
		}

		if ( $width > 50 ) {
			return 50;
		}

		return $width;
	}
}

if ( ! function_exists( 'avozova_sidebar_register_main' ) ) {
	function avozova_sidebar_register_main( $wp_customize ) {

		avozova_sidebar_add_section(
			$wp_customize,
			'avozova_sidebar_section',
			__( 'Main Sidebar', 'avozova' ),
			20,
			'avozova_sidebar_active_tab'
		);

		/* ---------- GENERAL TAB (priority < 20) ---------- */

		// A. Layout: No, Left, Right or Bottom Sidebar.
		$wp_customize->add_setting(
			'avozova_sidebar_default_layout',
			array(
				'default'           => 'right-sidebar',
				'sanitize_callback' => 'avozova_sanitize_sidebar_layout',
				'transport'         => 'refresh',
			)
		);

		$layout_choices = array(
			'no-sidebar'     => array(
				'label' => __( 'No Sidebar', 'avozova' ),
				'icon'  => 'no-sidebar',
			),
			'left-sidebar'   => array(
				'label' => __( 'Left Sidebar', 'avozova' ),
				'icon'  => 'left-sidebar',
			),
			'right-sidebar'  => array(
				'label' => __( 'Right Sidebar', 'avozova' ),
				'icon'  => 'right-sidebar',
			),
			'bottom-sidebar' => array(
				'label' => __( 'Bottom Sidebar', 'avozova' ),
				'icon'  => 'bottom-sidebar',
			),
		);

		$layout_args = array(
			'section'     => 'avozova_sidebar_section',
			'label'       => __( 'Main Sidebar Layout', 'avozova' ),
			'description' => __( 'Choose the sidebar layout for your main content.', 'avozova' ),
			'priority'    => 5,
			'choices'     => $layout_choices,
		);

		if ( class_exists( 'Avozova_Layout_Boxes_Control' ) ) {
			$wp_customize->add_control(
				new Avozova_Layout_Boxes_Control(
					$wp_customize,
					'avozova_sidebar_default_layout',
					$layout_args
				)
			);
		} else {
			error_log( 'Avozova sidebar: Avozova_Layout_Boxes_Control not found. Using radio fallback for "avozova_sidebar_default_layout".' ); // phpcs:ignore WordPress.PHP.DevelopmentFunctions.error_log_error_log -- debug only.
			$fallback_choices = array();
			foreach ( $layout_choices as $key => $choice ) {
				$fallback_choices[ $key ] = $choice['label'];
			}
			$layout_args['type']    = 'radio';
			$layout_args['choices'] = $fallback_choices;
			$wp_customize->add_control( 'avozova_sidebar_default_layout', $layout_args );
		}

		// A.1 Divider directly below the Layout cards.
		avozova_sidebar_add_divider(
			$wp_customize,
			'avozova_sidebar_section',
			'avozova_sidebar_layout_divider',
			6
		);

		// B. Style: Boxed (default) / Unboxed.
		$wp_customize->add_setting(
			'avozova_sidebar_style',
			array(
				'default'           => 'boxed',
				'sanitize_callback' => 'avozova_sanitize_sidebar_style',
				'transport'         => 'refresh',
			)
		);

		$style_args = array(
			'section'     => 'avozova_sidebar_section',
			'label'       => __( 'Sidebar Style', 'avozova' ),
			'description' => __( 'Choose between boxed or unboxed sidebar style.', 'avozova' ),
			'priority'    => 8,
			'choices'     => array(
				'boxed'   => __( 'Boxed', 'avozova' ),
				'unboxed' => __( 'Unboxed', 'avozova' ),
			),
		);

		if ( class_exists( 'Avozova_Radio_2_Control' ) ) {
			$wp_customize->add_control(
				new Avozova_Radio_2_Control(
					$wp_customize,
					'avozova_sidebar_style',
					$style_args
				)
			);
		} else {
			error_log( 'Avozova sidebar: Avozova_Radio_2_Control not found. Using radio fallback for "avozova_sidebar_style".' ); // phpcs:ignore WordPress.PHP.DevelopmentFunctions.error_log_error_log -- debug only.
			$style_args['type'] = 'radio';
			$wp_customize->add_control( 'avozova_sidebar_style', $style_args );
		}

		// C. Divider 1.
		avozova_sidebar_add_divider(
			$wp_customize,
			'avozova_sidebar_section',
			'avozova_sidebar_divider_1',
			12
		);

		// D. Width (%).
		$wp_customize->add_setting(
			'avozova_sidebar_width',
			array(
				'default'           => 30,
				'sanitize_callback' => 'avozova_sanitize_sidebar_width',
			)
		);

		$width_args = array(
			'section'     => 'avozova_sidebar_section',
			'label'       => __( 'Sidebar Width (%)', 'avozova' ),
			'input_attrs' => array(
				'min'  => 20,
				'max'  => 50,
				'step' => 1,
				'unit' => '%',
			),
			'priority'    => 15,
		);

		if ( class_exists( 'Avozova_Customize_Slider_Control' ) ) {
			$wp_customize->add_control(
				new Avozova_Customize_Slider_Control(
					$wp_customize,
					'avozova_sidebar_width',
					$width_args
				)
			);
		} else {
			error_log( 'Avozova sidebar: Avozova_Customize_Slider_Control not found. Using range fallback for "avozova_sidebar_width".' ); // phpcs:ignore WordPress.PHP.DevelopmentFunctions.error_log_error_log -- debug only.
			$width_args['type'] = 'range';
			$wp_customize->add_control( 'avozova_sidebar_width', $width_args );
		}

		// E. Width notice.
		$wp_customize->add_setting(
			'avozova_sidebar_width_notice',
			array(
				'default'           => '',
				'sanitize_callback' => 'sanitize_text_field',
			)
		);

		if ( class_exists( 'Avozova_Notice_Control' ) ) {
			$wp_customize->add_control(
				new Avozova_Notice_Control(
					$wp_customize,
					'avozova_sidebar_width_notice',
					array(
						'section'     => 'avozova_sidebar_section',
						'description' => __( 'Sidebar width will apply only when Left, Right or Bottom Sidebars are selected.', 'avozova' ),
						'priority'    => 16,
					)
				)
			);
		} else {
			error_log( 'Avozova sidebar: Avozova_Notice_Control not found. Skipping control "avozova_sidebar_width_notice".' ); // phpcs:ignore WordPress.PHP.DevelopmentFunctions.error_log_error_log -- debug only.
		}

		/* ---------- DESIGN TAB (priority >= 20) ---------- */

		avozova_sidebar_add_design_controls(
			$wp_customize,
			'avozova_sidebar_section',
			'avozova_sidebar'
		);
	}
}