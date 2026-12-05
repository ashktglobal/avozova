<?php
/**
 * Avozova - Search Page Header Customizer Options
 *
 * File: inc/customizer/post-types/search-page/search-page-header-options.php
 *
 * Search Page > Search Page Header ke gear icon se khulne wala sub-panel section.
 * Section ID 'avozova_search_page_header_section' search-page-options.php ke
 * subpanel_id se match karti hai.
 *
 * Tab rule: ID mein color / design / padding / margin ... ho to Design tab,
 * baaki General tab. Elements aur drawer fields inc/render/search-page-header-render.php se aate hain.
 *
 * GENERAL: Title Text, Count Text, Alignment, Structure (Title / Results Count / Search Form
 *          drag and drop + eye + gear drawer).
 * DESIGN : Colours (Background, Title Text), then Box Shadow (right after the colours).
 *          Registered by the Avozova Pro plugin in its own search-page-header-options.php,
 *          in the same section, with the same setting IDs:
 *          - Colours: Border, Search Word, Results Count, Divider.
 *          - Dimensions: Margin, Padding, Border Width, Border Radius.
 *
 * Dynamic CSS: inc/dynamic-css/post-types/search-page/search-page-header-options.php
 *
 * @package Avozova
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Sanitize a colour setting. Empty = use theme default.
 */
if ( ! function_exists( 'avozova_search_page_header_sanitize_color' ) ) {
	function avozova_search_page_header_sanitize_color( $value ) {

		if ( ! is_string( $value ) || '' === trim( $value ) ) {
			return '';
		}

		$hex = sanitize_hex_color( trim( $value ) );

		if ( $hex ) {
			return $hex;
		}

		if ( function_exists( 'avozova_sanitize_color_val' ) ) {
			return (string) avozova_sanitize_color_val( $value );
		}

		return '';
	}
}

/**
 * Sanitize the alignment setting.
 */
if ( ! function_exists( 'avozova_search_page_header_sanitize_align' ) ) {
	function avozova_search_page_header_sanitize_align( $value ) {

		$value = sanitize_key( (string) $value );

		return in_array( $value, array( 'left', 'center', 'right' ), true ) ? $value : 'left';
	}
}

/**
 * Register one colour setting + reusable colour control (single mode).
 */
if ( ! function_exists( 'avozova_search_page_header_add_color' ) ) {
	function avozova_search_page_header_add_color( $wp_customize, $id, $label, $priority ) {

		$wp_customize->add_setting(
			$id,
			array(
				'default'           => '',
				'type'              => 'theme_mod',
				'transport'         => 'refresh',
				'sanitize_callback' => 'avozova_search_page_header_sanitize_color',
			)
		);

		if ( class_exists( 'Avozova_Color_Control' ) ) {
			$wp_customize->add_control(
				new Avozova_Color_Control(
					$wp_customize,
					$id,
					array(
						'label'    => $label,
						'section'  => 'avozova_search_page_header_section',
						'priority' => $priority,
						'default'  => '',
					)
				)
			);
		} else {
			$wp_customize->add_control(
				new WP_Customize_Color_Control(
					$wp_customize,
					$id,
					array(
						'label'    => $label,
						'section'  => 'avozova_search_page_header_section',
						'priority' => $priority,
					)
				)
			);
		}
	}
}

if ( ! function_exists( 'avozova_search_page_header_customizer_init' ) ) {

	function avozova_search_page_header_customizer_init( $wp_customize ) {

		$section = 'avozova_search_page_header_section';
		$p       = 'avozova_search_page_header_';

		$alignment_choices = array(
			'left'   => __( 'Left', 'avozova' ),
			'center' => __( 'Center', 'avozova' ),
			'right'  => __( 'Right', 'avozova' ),
		);

		$shadow_choices = array(
			'default' => __( 'Default', 'avozova' ),
			'none'    => __( 'None', 'avozova' ),
			'soft'    => __( 'Soft', 'avozova' ),
			'strong'  => __( 'Strong', 'avozova' ),
		);

		// Elements, toggle defaults and gear drawer fields (inc/render/search-page-header-render.php).
		$elements        = avozova_search_page_header_elements();
		$toggle_defaults = avozova_search_page_header_toggle_defaults();
		$drawer_fields   = avozova_search_page_header_drawer_fields();
		$drawer_defaults = avozova_search_page_header_drawer_defaults();

		// 1. Section (sub-panel).
		$wp_customize->add_section(
			$section,
			array(
				'title'    => __( 'Search Page Header', 'avozova' ),
				'panel'    => 'avozova_post_types_panel',
				'priority' => 29,
			)
		);

		// 2. Tabs (General / Design).
		$wp_customize->add_setting(
			$p . 'tab_state',
			array(
				'default'           => 'general',
				'sanitize_callback' => 'sanitize_text_field',
			)
		);

		if ( class_exists( 'Avozova_Tabs_Control' ) ) {
			$wp_customize->add_control(
				new Avozova_Tabs_Control(
					$wp_customize,
					$p . 'tab_state',
					array(
						'section'  => $section,
						'tabs'     => array(
							'general' => __( 'General', 'avozova' ),
							'design'  => __( 'Design', 'avozova' ),
						),
						'priority' => 5,
					)
				)
			);
		}

		/* ---------------------------------------------------------
		 * DRAWER FIELD SETTINGS (fields inside the gear drawers)
		 * Setting / control ID: avozova_search_page_header_{element}_{field}
		 * --------------------------------------------------------- */

		foreach ( $drawer_fields as $element_key => $fields ) {
			foreach ( $fields as $field_key => $field ) {

				$field_setting_id = $p . $element_key . '_' . $field_key;

				$wp_customize->add_setting(
					$field_setting_id,
					array(
						'default'           => $drawer_defaults[ $field_setting_id ],
						'sanitize_callback' => function_exists( 'avozova_get_choice_sanitizer' )
							? avozova_get_choice_sanitizer( $field['choices'], $drawer_defaults[ $field_setting_id ] )
							: 'sanitize_text_field',
					)
				);
			}
		}

		/* =========================================================
		 * GENERAL TAB
		 * ========================================================= */

		// Title Text.
		$wp_customize->add_setting(
			'avozova_search_page_title_text',
			array(
				'default'           => __( 'Search Results for: %s', 'avozova' ),
				'transport'         => 'refresh',
				'sanitize_callback' => 'sanitize_text_field',
			)
		);

		$wp_customize->add_control(
			'avozova_search_page_title_text',
			array(
				'type'        => 'text',
				'label'       => __( 'Title Text', 'avozova' ),
				'description' => __( 'Use %s where the searched word should appear.', 'avozova' ),
				'section'     => $section,
				'priority'    => 10,
			)
		);

		// Results Count text.
		$wp_customize->add_setting(
			'avozova_search_page_count_text',
			array(
				'default'           => __( '%d results found', 'avozova' ),
				'transport'         => 'refresh',
				'sanitize_callback' => 'sanitize_text_field',
			)
		);

		$wp_customize->add_control(
			'avozova_search_page_count_text',
			array(
				'type'        => 'text',
				'label'       => __( 'Results Count Text', 'avozova' ),
				'description' => __( 'Use %d where the number of results should appear.', 'avozova' ),
				'section'     => $section,
				'priority'    => 12,
			)
		);

		// Alignment (setting ID purani wali hi hai, dynamic CSS search-page-options.php mein).
		$wp_customize->add_setting(
			'avozova_search_page_title_align',
			array(
				'default'           => 'left',
				'type'              => 'theme_mod',
				'transport'         => 'refresh',
				'sanitize_callback' => 'avozova_search_page_header_sanitize_align',
			)
		);

		if ( class_exists( 'Avozova_Alignment_Control' ) ) {
			$wp_customize->add_control(
				new Avozova_Alignment_Control(
					$wp_customize,
					'avozova_search_page_title_align',
					array(
						'label'    => __( 'Alignment', 'avozova' ),
						'section'  => $section,
						'priority' => 15,
						'choices'  => $alignment_choices,
					)
				)
			);
		}

		if ( function_exists( 'avozova_sidebar_add_divider' ) ) {
			avozova_sidebar_add_divider( $wp_customize, $section, $p . 'div_1', 18 );
		}

		// --- Structure (drag and drop order + eye toggles + gear drawers) ---

		$priority = 20;

		$wp_customize->add_setting( $p . 'structure_heading', array( 'sanitize_callback' => 'sanitize_text_field' ) );
		if ( class_exists( 'Avozova_Heading_Control' ) ) {
			$wp_customize->add_control(
				new Avozova_Heading_Control(
					$wp_customize,
					$p . 'structure_heading',
					array(
						'label'    => __( 'Structure', 'avozova' ),
						'section'  => $section,
						'priority' => $priority++,
					)
				)
			);
		}

		$element_items = array();
		foreach ( array_keys( $elements ) as $key ) {
			$element_items[ $key ] = $p . $key . '_toggle';
		}

		$wp_customize->add_setting(
			$p . 'elements_order',
			array(
				'default'           => implode( ',', array_keys( $elements ) ),
				'sanitize_callback' => function_exists( 'avozova_get_order_sanitizer' )
					? avozova_get_order_sanitizer( array_keys( $elements ) )
					: 'sanitize_text_field',
			)
		);

		if ( class_exists( 'Avozova_Sortable_Control' ) ) {
			$wp_customize->add_control(
				new Avozova_Sortable_Control(
					$wp_customize,
					$p . 'elements_order',
					array(
						'section'  => $section,
						'priority' => $priority++,
						'items'    => $element_items,
					)
				)
			);
		}

		foreach ( $elements as $key => $label ) {
			$toggle_id = $p . $key . '_toggle';

			// Drawer fields for this element (empty for eye-only rows: count, form).
			$fields     = isset( $drawer_fields[ $key ] ) ? $drawer_fields[ $key ] : array();
			$target_ids = array();

			foreach ( array_keys( $fields ) as $field_key ) {
				$target_ids[] = $p . $key . '_' . $field_key;
			}

			$wp_customize->add_setting(
				$toggle_id,
				array(
					'default'           => $toggle_defaults[ $key ],
					'sanitize_callback' => 'wp_validate_boolean',
				)
			);

			if ( class_exists( 'Avozova_Drawer_Control' ) ) {
				$wp_customize->add_control(
					new Avozova_Drawer_Control(
						$wp_customize,
						$toggle_id,
						array(
							'section'         => $section,
							'label'           => $label,
							'show_visibility' => true,
							'show_gear'       => ! empty( $fields ),
							'drawer_target'   => implode( ',', $target_ids ),
							'priority'        => $priority++,
						)
					)
				);
			}

			// The drawer fields themselves (moved into the drawer by avozova-drawer.js).
			if ( function_exists( 'avozova_add_drawer_field_control' ) ) {
				foreach ( $fields as $field_key => $field ) {
					avozova_add_drawer_field_control(
						$wp_customize,
						$section,
						$p . $key . '_' . $field_key,
						$field,
						$priority++
					);
				}
			}
		}

		/* =========================================================
		 * DESIGN TAB
		 * Order: Colours (Background 100, Title Text 102), Box Shadow 106 (right after the
		 * colours), then the Dimensions (Pro).
		 * Registered by the Avozova Pro plugin:
		 * Border Color 101, Search Word Color 103, Results Count Color 104,
		 * Divider Color 105, Margin 110, Padding 111, Border Width 112, Border Radius 113.
		 * ========================================================= */

		avozova_search_page_header_add_color( $wp_customize, 'avozova_search_page_title_bg_color', __( 'Background Color', 'avozova' ), 100 );
		avozova_search_page_header_add_color( $wp_customize, 'avozova_search_page_title_color', __( 'Title Text Color', 'avozova' ), 102 );

		$wp_customize->add_setting(
			$p . 'design_shadow',
			array(
				'default'           => 'default',
				'type'              => 'theme_mod',
				'transport'         => 'refresh',
				'sanitize_callback' => function_exists( 'avozova_get_choice_sanitizer' )
					? avozova_get_choice_sanitizer( $shadow_choices, 'default' )
					: 'sanitize_key',
			)
		);

		$wp_customize->add_control(
			$p . 'design_shadow',
			array(
				'type'     => 'select',
				'label'    => __( 'Box Shadow', 'avozova' ),
				'section'  => $section,
				'choices'  => $shadow_choices,
				'priority' => 106,
			)
		);
	}
}

add_action( 'customize_register', 'avozova_search_page_header_customizer_init' );