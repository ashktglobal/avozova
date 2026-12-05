<?php
/**
 * Avozova Theme - Floating Actions Customizer Options
 *
 * File: inc/customizer/general/floating-actions-options.php
 *
 * General > Floating Actions. Replaces the old Scroll Navigation section
 * (scroll-navigation-options.php, removed from the General loader).
 *
 * GENERAL tab: Actions list (drag and drop order + eye + gear drawer), Position,
 *              Icon Size, Device Visibility.
 * DESIGN tab : Icon / Background / Border colours (normal + hover). Shared by every Action.
 *              The Dimensions controls (Margin, Padding, Border Width, Border Radius) are
 *              registered by the Avozova Pro plugin in its own floating-actions-options.php,
 *              in the same section, with the same setting IDs.
 *
 * Setting IDs of the old Scroll Navigation are kept, so saved settings and the
 * existing dynamic CSS keep working:
 *   avozova_enable_scroll_top, avozova_enable_scroll_bottom (the eye of each Action)
 *   avozova_scroll_top_position, _icon_size, _device_visibility
 *   avozova_scroll_top_icon_color / _icon_hover_color, _bg_color / _bg_hover_color,
 *   _border_color / _border_hover_color, _border_width, _border_radius, _margin, _padding
 *
 * The Actions list comes from avozova_floating_actions_items()
 * (inc/render/floating-actions.php), so a new Action needs no change here.
 *
 * @package Avozova
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Allows only left, center or right (same name as the old Scroll Navigation file).
 */
if ( ! function_exists( 'avozova_sanitize_scroll_top_position' ) ) {
	function avozova_sanitize_scroll_top_position( $value ) {

		return in_array( $value, array( 'left', 'center', 'right' ), true ) ? $value : 'right';
	}
}

/**
 * Register one colour (normal + hover) with the reusable colour control.
 */
if ( ! function_exists( 'avozova_floating_actions_add_color' ) ) {
	function avozova_floating_actions_add_color( $wp_customize, $id, $hover_id, $label, $default, $hover_default, $priority ) {

		$section = 'avozova_floating_actions_section';

		$wp_customize->add_setting(
			$id,
			array(
				'default'           => $default,
				'sanitize_callback' => 'sanitize_hex_color',
			)
		);

		$wp_customize->add_setting(
			$hover_id,
			array(
				'default'           => $hover_default,
				'sanitize_callback' => 'sanitize_hex_color',
			)
		);

		if ( class_exists( 'Avozova_Color_Control' ) ) {
			$wp_customize->add_control(
				new Avozova_Color_Control(
					$wp_customize,
					$id,
					array(
						'section'       => $section,
						'label'         => $label,
						'priority'      => $priority,
						'default'       => $default,
						'setting_hover' => $hover_id,
					)
				)
			);
		}
	}
}

if ( ! function_exists( 'avozova_floating_actions_register_options' ) ) {

	function avozova_floating_actions_register_options( $wp_customize ) {

		if ( ! function_exists( 'avozova_floating_actions_items' ) ) {
			return;
		}

		$section = 'avozova_floating_actions_section';
		$items   = avozova_floating_actions_items();

		// Section.
		$wp_customize->add_section(
			$section,
			array(
				'title'    => __( 'Floating Actions', 'avozova' ),
				'priority' => 30,
				'panel'    => 'avozova_general_settings',
			)
		);

		// Tabs (General / Design). Same setting ID as the old Scroll Navigation tabs.
		$wp_customize->add_setting(
			'avozova_scroll_to_top_active_tab',
			array(
				'default'           => 'general',
				'sanitize_callback' => 'sanitize_text_field',
			)
		);

		if ( class_exists( 'Avozova_Tabs_Control' ) ) {
			$wp_customize->add_control(
				new Avozova_Tabs_Control(
					$wp_customize,
					'avozova_scroll_to_top_active_tab',
					array(
						'section'  => $section,
						'priority' => 1,
						'tabs'     => array(
							'general' => __( 'General', 'avozova' ),
							'design'  => __( 'Design', 'avozova' ),
						),
					)
				)
			);
		}

		/* =====================================================
		 * GENERAL TAB
		 * ===================================================== */

		// --- Actions list: drag and drop order + eye (old toggle IDs) + gear drawer ---

		$priority = 3;

		$order_sanitizer = function_exists( 'avozova_get_order_sanitizer' )
			? avozova_get_order_sanitizer( array_keys( $items ) )
			: ( function_exists( 'avozova_sanitize_sortable_order' ) ? 'avozova_sanitize_sortable_order' : 'sanitize_text_field' );

		$wp_customize->add_setting(
			'avozova_floating_actions_order',
			array(
				'default'           => implode( ',', array_keys( $items ) ),
				'sanitize_callback' => $order_sanitizer,
			)
		);

		$sortable_items = array();

		foreach ( $items as $key => $item ) {
			$sortable_items[ $key ] = $item['toggle'];
		}

		if ( class_exists( 'Avozova_Sortable_Control' ) ) {
			$wp_customize->add_control(
				new Avozova_Sortable_Control(
					$wp_customize,
					'avozova_floating_actions_order',
					array(
						'section'  => $section,
						'priority' => $priority++,
						'items'    => $sortable_items,
					)
				)
			);
		}

		foreach ( $items as $key => $item ) {

			$aria_id = 'avozova_floating_actions_' . $key . '_aria_label';

			// Eye: the old enable setting of this Action.
			$wp_customize->add_setting(
				$item['toggle'],
				array(
					'default'           => $item['default'],
					'sanitize_callback' => 'wp_validate_boolean',
				)
			);

			// Gear drawer field: Aria Label (empty = default label).
			$wp_customize->add_setting(
				$aria_id,
				array(
					'default'           => '',
					'sanitize_callback' => 'sanitize_text_field',
				)
			);

			if ( class_exists( 'Avozova_Drawer_Control' ) ) {
				$wp_customize->add_control(
					new Avozova_Drawer_Control(
						$wp_customize,
						$item['toggle'],
						array(
							'section'         => $section,
							'label'           => $item['label'],
							'show_visibility' => true,
							'show_gear'       => true,
							'drawer_target'   => $aria_id,
							'priority'        => $priority++,
						)
					)
				);
			}

			// The drawer field itself (moved into the drawer by avozova-drawer.js).
			$wp_customize->add_control(
				$aria_id,
				array(
					'type'        => 'text',
					'label'       => __( 'Aria Label', 'avozova' ),
					'description' => __( 'Text read by screen readers. Empty = default.', 'avozova' ),
					'section'     => $section,
					'priority'    => $priority++,
				)
			);
		}

		if ( function_exists( 'avozova_add_divider_control' ) ) {
			avozova_add_divider_control( $wp_customize, 'avozova_floating_actions_div_1', $section, array(), 11 );
		}

		// --- Shared Position ---

		$wp_customize->add_setting(
			'avozova_scroll_top_position',
			array(
				'default'           => 'right',
				'sanitize_callback' => 'avozova_sanitize_scroll_top_position',
			)
		);

		if ( class_exists( 'Avozova_Alignment_Control' ) ) {
			$wp_customize->add_control(
				new Avozova_Alignment_Control(
					$wp_customize,
					'avozova_scroll_top_position',
					array(
						'section'  => $section,
						'label'    => __( 'Position', 'avozova' ),
						'choices'  => array(
							'left'   => __( 'Left', 'avozova' ),
							'center' => __( 'Center', 'avozova' ),
							'right'  => __( 'Right', 'avozova' ),
						),
						'priority' => 12,
					)
				)
			);
		}

		if ( function_exists( 'avozova_add_divider_control' ) ) {
			avozova_add_divider_control( $wp_customize, 'avozova_floating_actions_div_2', $section, array(), 16 );
		}

		// --- Shared Icon Size ---

		$wp_customize->add_setting(
			'avozova_scroll_top_icon_size',
			array(
				'default'           => 15,
				'sanitize_callback' => 'absint',
			)
		);

		if ( class_exists( 'Avozova_Customize_Slider_Control' ) ) {
			$wp_customize->add_control(
				new Avozova_Customize_Slider_Control(
					$wp_customize,
					'avozova_scroll_top_icon_size',
					array(
						'section'     => $section,
						'label'       => __( 'Icon Size', 'avozova' ),
						'input_attrs' => array(
							'min'  => 10,
							'max'  => 50,
							'step' => 1,
							'unit' => 'px',
						),
						'priority'    => 17,
					)
				)
			);
		}

		// --- Shared Device Visibility ---

		if ( function_exists( 'avozova_add_divider_control' ) ) {
			avozova_add_divider_control( $wp_customize, 'avozova_floating_actions_div_3', $section, array(), 18 );
		}

		$wp_customize->add_setting(
			'avozova_scroll_top_device_visibility',
			array(
				'default'           => '',
				'sanitize_callback' => 'sanitize_text_field',
			)
		);

		if ( class_exists( 'Avozova_Customize_Device_Visibility_Control' ) ) {
			$wp_customize->add_control(
				new Avozova_Customize_Device_Visibility_Control(
					$wp_customize,
					'avozova_scroll_top_device_visibility',
					array(
						'section'     => $section,
						'label'       => __( 'Device Visibility', 'avozova' ),
						'description' => __( 'Choose the devices on which Floating Actions are shown.', 'avozova' ),
						'priority'    => 19,
					)
				)
			);
		}

		/* =====================================================
		 * DESIGN TAB (shared by every Action)
		 * ===================================================== */

		// --- Colors ---

		avozova_floating_actions_add_color( $wp_customize, 'avozova_scroll_top_bg_color', 'avozova_scroll_top_bg_hover_color', __( 'Background Color', 'avozova' ), '#0073aa', '#005177', 25 );
		avozova_floating_actions_add_color( $wp_customize, 'avozova_scroll_top_border_color', 'avozova_scroll_top_border_hover_color', __( 'Border Color', 'avozova' ), '#0073aa', '#005177', 26 );
		avozova_floating_actions_add_color( $wp_customize, 'avozova_scroll_top_icon_color', 'avozova_scroll_top_icon_hover_color', __( 'Icon Color', 'avozova' ), '#ffffff', '#ffffff', 27 );

		// Margin, Padding, Border Width and Border Radius (priority 30 to 33) are registered
		// by the Avozova Pro plugin.
	}
}

add_action( 'customize_register', 'avozova_floating_actions_register_options' );