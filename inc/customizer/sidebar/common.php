<?php
/**
 * File: inc/customizer/sidebar/common.php
 *
 * Avozova - Sidebar Customizer Common
 *
 * Sanitize functions, helper functions (used by templates and dynamic CSS),
 * custom controls and shared builders used by Main, Top and Bottom sidebar.
 *
 * Icons: this file contains no SVG icon. All icons live in
 * avozova-icons.php and are returned by avozova_get_icon( 'name' ).
 *
 * Dividers: avozova_sidebar_add_divider() uses the reusable
 * Avozova_Universal_Divider component (inc/shared/avozova-divider.php),
 * so every divider of Main / Top / Bottom looks the same. The Design tab
 * divider ( {prefix}_design_divider_1 ) is added by
 * avozova_sidebar_add_design_controls().
 *
 * Panel: avozova_sidebar_add_section() puts every sidebar section inside the
 * 'avozova_sidebar_panel' panel. That panel is registered in sidebar/loader.php
 * (avozova_register_sidebar_options), before any section is added.
 *
 * Setting IDs:
 *   Main   -> avozova_sidebar_*
 *   Top    -> avozova_top_sidebar_*
 *   Bottom -> avozova_bottom_sidebar_*
 *
 * Control classes and control type strings use the Avozova prefix.
 *
 * @package Avozova
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* =========================================================
 * Sanitize + helper functions
 * ========================================================= */

if ( ! function_exists( 'avozova_sanitize_sidebar_layout' ) ) {
	function avozova_sanitize_sidebar_layout( $value ) {
		$allowed = array(
			'no-sidebar',
			'left-sidebar',
			'right-sidebar',
			'both-sidebars',
			'bottom-sidebar',
		);

		return in_array( $value, $allowed, true ) ? $value : 'right-sidebar';
	}
}

/*
 * The Enable switch of the Top / Bottom / Section sidebars is a toggle
 * (Avozova_Toggle_Control) and is saved as a real bool by the shared
 * avozova_sanitize_toggle() in inc/shared/avozova-toggle.php. Old saved
 * values ('1' / '0' strings) are still read correctly by it.
 */

if ( ! function_exists( 'avozova_get_sidebar_padding_defaults' ) ) {
	/**
	 * Widget padding defaults - defined only here.
	 */
	function avozova_get_sidebar_padding_defaults() {
		return array(
			'top'    => '20px',
			'right'  => '20px',
			'bottom' => '20px',
			'left'   => '20px',
			'link'   => true,
		);
	}
}

if ( ! function_exists( 'avozova_sanitize_sidebar_padding' ) ) {
	/**
	 * Sanitize widget padding. Accepts an array or a JSON string.
	 */
	function avozova_sanitize_sidebar_padding( $value ) {
		$defaults = avozova_get_sidebar_padding_defaults();

		// If the control sends a JSON string, turn it into an array.
		if ( is_string( $value ) ) {
			$decoded = json_decode( $value, true );
			$value   = is_array( $decoded ) ? $decoded : array();
		}

		if ( ! is_array( $value ) || empty( $value ) ) {
			return $defaults;
		}

		$link_value = $defaults['link'];
		if ( array_key_exists( 'link', $value ) ) {
			if ( is_bool( $value['link'] ) ) {
				$link_value = $value['link'];
			} else {
				$filtered = filter_var( $value['link'], FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE );
				if ( null !== $filtered ) {
					$link_value = $filtered;
				}
			}
		}

		return array(
			'top'    => isset( $value['top'] ) ? sanitize_text_field( (string) $value['top'] ) : $defaults['top'],
			'right'  => isset( $value['right'] ) ? sanitize_text_field( (string) $value['right'] ) : $defaults['right'],
			'bottom' => isset( $value['bottom'] ) ? sanitize_text_field( (string) $value['bottom'] ) : $defaults['bottom'],
			'left'   => isset( $value['left'] ) ? sanitize_text_field( (string) $value['left'] ) : $defaults['left'],
			'link'   => $link_value,
		);
	}
}

if ( ! function_exists( 'avozova_get_main_sidebar_layout' ) ) {
	function avozova_get_main_sidebar_layout() {
		return avozova_sanitize_sidebar_layout(
			get_theme_mod(
				'avozova_sidebar_default_layout',
				'right-sidebar'
			)
		);
	}
}

if ( ! function_exists( 'avozova_is_top_sidebar_enabled' ) ) {
	/**
	 * Whether the Top Sidebar is enabled.
	 *
	 * Reads true / false as well as the old '1' / '0' strings.
	 *
	 * @return bool
	 */
	function avozova_is_top_sidebar_enabled() {
		return avozova_sanitize_toggle( get_theme_mod( 'avozova_top_sidebar_enable', true ) );
	}
}

if ( ! function_exists( 'avozova_is_bottom_sidebar_enabled' ) ) {
	/**
	 * Whether the Bottom Sidebar is enabled.
	 *
	 * @return bool
	 */
	function avozova_is_bottom_sidebar_enabled() {
		return avozova_sanitize_toggle( get_theme_mod( 'avozova_bottom_sidebar_enable', true ) );
	}
}

/* =========================================================
 * Custom Controls
 * ========================================================= */

/*
 * 1. Legacy divider control (a plain <hr>).
 *
 * No longer used by avozova_sidebar_add_divider(), which now uses the
 * reusable Divider component. Kept only so any other file that still refers
 * to it does not break. Remove it after confirming that nothing else uses it.
 */
if ( class_exists( 'WP_Customize_Control' ) && ! class_exists( 'Avozova_Divider_Control' ) ) {
	class Avozova_Divider_Control extends WP_Customize_Control {
		public $type = 'avozova-divider';

		public function render_content() {
			echo '<hr class="avozova-divider-line" />';
		}
	}
}

/*
 * 2. Visual boxes for the Main / Top / Bottom Sidebar Layout.
 *
 * Thin class on top of Avozova_Radio_Cards_Control.
 * The card HTML is written only there, not here. This class only:
 *  - decides the card count from the number of choices (2 to 6, otherwise 5)
 *  - fills in the icon name from the choice key for any choice without an
 *    'icon' (the icons live in avozova-icons.php)
 */
if ( class_exists( 'Avozova_Radio_Cards_Control' ) && ! class_exists( 'Avozova_Layout_Boxes_Control' ) ) {
	class Avozova_Layout_Boxes_Control extends Avozova_Radio_Cards_Control {
		public $type = 'avozova-layout-boxes';

		public function __construct( $manager, $id, $args = array() ) {
			parent::__construct( $manager, $id, $args );

			$icon_names = array(
				'no-sidebar'     => 'no-sidebar',
				'left-sidebar'   => 'left-sidebar',
				'right-sidebar'  => 'right-sidebar',
				'bottom-sidebar' => 'bottom-sidebar',
				'both-sidebars'  => 'both-sidebars',
				'1'              => 'columns-1',
				'2'              => 'columns-2',
				'3'              => 'columns-3',
				'4'              => 'columns-4',
				'2x2'            => 'columns-2x2',
			);

			$choices = array();

			foreach ( (array) $this->choices as $key => $choice ) {
				if ( ! is_array( $choice ) ) {
					$choice = array( 'label' => $choice );
				}

				if ( empty( $choice['icon'] ) ) {
					$name           = (string) $key;
					$choice['icon'] = isset( $icon_names[ $name ] ) ? $icon_names[ $name ] : $name;
				}

				$choices[ $key ] = $choice;
			}

			$this->choices = $choices;
		}

		protected function get_card_count() {
			$count = count( (array) $this->choices );

			return ( $count >= 2 && $count <= 6 ) ? $count : 5;
		}
	}
}

/* =========================================================
 * Shared builders
 * ========================================================= */

if ( ! function_exists( 'avozova_sidebar_add_section' ) ) {
	function avozova_sidebar_add_section( $wp_customize, $section_id, $title, $priority, $tab_setting_id ) {
		$wp_customize->add_section(
			$section_id,
			array(
				'title'    => $title,
				'priority' => $priority,
				'panel'    => 'avozova_sidebar_panel',
			)
		);

		$wp_customize->add_setting(
			$tab_setting_id,
			array(
				'default'           => 'general',
				'sanitize_callback' => 'sanitize_text_field',
			)
		);

		$tab_args = array(
			'section'  => $section_id,
			'priority' => 1,
			'tabs'     => array(
				'general' => __( 'General', 'avozova' ),
				'design'  => __( 'Design', 'avozova' ),
			),
		);

		if ( class_exists( 'Avozova_Tabs_Control' ) ) {
			$wp_customize->add_control(
				new Avozova_Tabs_Control(
					$wp_customize,
					$tab_setting_id,
					$tab_args
				)
			);
			return;
		}

		error_log( 'Avozova sidebar: Avozova_Tabs_Control not found. Using plain radio for "' . $tab_setting_id . '".' ); // phpcs:ignore WordPress.PHP.DevelopmentFunctions.error_log_error_log -- debug only.

		$wp_customize->add_control(
			$tab_setting_id,
			array(
				'section'  => $section_id,
				'priority' => 1,
				'type'     => 'radio',
				'choices'  => $tab_args['tabs'],
			)
		);
	}
}

if ( ! function_exists( 'avozova_sidebar_add_style_control' ) ) {
	/**
	 * Add the Sidebar Style control (Unboxed / Boxed).
	 *
	 * @param WP_Customize_Manager $wp_customize  Customizer manager.
	 * @param string               $section_id    Section ID.
	 * @param string               $prefix        Setting ID prefix.
	 * @param string               $default_style Default style: 'unboxed' or 'boxed'.
	 * @return void
	 */
	function avozova_sidebar_add_style_control( $wp_customize, $section_id, $prefix, $default_style = 'unboxed' ) {
		$wp_customize->add_setting(
			$prefix . '_style',
			array(
				'default'           => $default_style,
				'sanitize_callback' => 'sanitize_key',
			)
		);

		$style_args = array(
			'section'  => $section_id,
			'label'    => __( 'Sidebar Style', 'avozova' ),
			'priority' => 10,
			'choices'  => array(
				'unboxed' => __( 'Unboxed', 'avozova' ),
				'boxed'   => __( 'Boxed', 'avozova' ),
			),
		);

		if ( class_exists( 'Avozova_Radio_2_Control' ) ) {
			$wp_customize->add_control(
				new Avozova_Radio_2_Control(
					$wp_customize,
					$prefix . '_style',
					$style_args
				)
			);

			return;
		}

		/*
		 * Fallback: if the radio control file did not load, use a plain radio
		 * control, so the setting is never lost and the Customizer does not break.
		 */
		error_log( 'Avozova sidebar: Avozova_Radio_2_Control not found. Using plain radio for "' . $prefix . '_style".' ); // phpcs:ignore WordPress.PHP.DevelopmentFunctions.error_log_error_log -- debug only.

		$style_args['type'] = 'radio';

		$wp_customize->add_control( $prefix . '_style', $style_args );
	}
}

if ( ! function_exists( 'avozova_sidebar_add_divider' ) ) {
	/**
	 * Add a divider to a sidebar section.
	 *
	 * Uses the reusable Divider component (saves nothing, so no setting is
	 * registered). The control ID must be listed in the tabs JS only if the
	 * generic tab logic would put it in the wrong tab.
	 *
	 * @param WP_Customize_Manager $wp_customize Customizer manager.
	 * @param string               $section_id   Section ID.
	 * @param string               $control_id   Unique divider control ID.
	 * @param int                  $priority     Control priority.
	 * @return void
	 */
	function avozova_sidebar_add_divider( $wp_customize, $section_id, $control_id, $priority ) {
		if ( ! function_exists( 'avozova_add_divider_control' ) ) {
			return;
		}

		avozova_add_divider_control(
			$wp_customize,
			$control_id,
			$section_id,
			array( 'type' => 'solid' ),
			$priority
		);
	}
}

if ( ! function_exists( 'avozova_sidebar_add_design_controls' ) ) {
	function avozova_sidebar_add_design_controls( $wp_customize, $section_id, $prefix ) {

		/*
		 * Colour defaults are EMPTY on purpose. An empty value means "no colour
		 * saved": the dynamic CSS prints nothing and the theme tokens (and Night
		 * Mode) stay in control. A colour is printed only after the user picks one.
		 */
		$colors = array(
			'bg_color'    => array( __( 'Widget Background Color', 'avozova' ), '', 25 ),
			'title_color' => array( __( 'Widget Title Color', 'avozova' ), '', 30 ),
			'text_color'  => array( __( 'Widget Text Color', 'avozova' ), '', 35 ),
			'link_color'  => array( __( 'Widget Link Color', 'avozova' ), '', 40 ),
		);

		foreach ( $colors as $key => $data ) {
			$id = $prefix . '_' . $key;

			$wp_customize->add_setting(
				$id,
				array(
					'default'           => $data[1],
					'sanitize_callback' => 'sanitize_hex_color',
				)
			);

			$color_args = array(
				'section'  => $section_id,
				'label'    => $data[0],
				'priority' => $data[2],
			);

			if ( class_exists( 'Avozova_Color_Control' ) ) {
				$wp_customize->add_control(
					new Avozova_Color_Control(
						$wp_customize,
						$id,
						$color_args
					)
				);
			} else {
				error_log( 'Avozova sidebar: Avozova_Color_Control not found. Using color input for "' . $id . '".' ); // phpcs:ignore WordPress.PHP.DevelopmentFunctions.error_log_error_log -- debug only.
				$color_args['type'] = 'color';
				$wp_customize->add_control( $id, $color_args );
			}
		}

		// Divider between the colors and the padding.
		avozova_sidebar_add_divider(
			$wp_customize,
			$section_id,
			$prefix . '_design_divider_1',
			42
		);

		$wp_customize->add_setting(
			$prefix . '_padding',
			array(
				'default'           => avozova_get_sidebar_padding_defaults(),
				'sanitize_callback' => 'avozova_sanitize_sidebar_padding',
			)
		);

		if ( class_exists( 'Avozova_Dimensions_Control' ) ) {
			$wp_customize->add_control(
				new Avozova_Dimensions_Control(
					$wp_customize,
					$prefix . '_padding',
					array(
						'section'  => $section_id,
						'label'    => __( 'Widget Padding', 'avozova' ),
						'priority' => 45,
					)
				)
			);
		} else {
			error_log( 'Avozova sidebar: Avozova_Dimensions_Control not found. Skipping control "' . $prefix . '_padding".' ); // phpcs:ignore WordPress.PHP.DevelopmentFunctions.error_log_error_log -- debug only.
		}
	}
}

if ( ! function_exists( 'avozova_sidebar_add_row_sidebar' ) ) {
	function avozova_sidebar_add_row_sidebar( $wp_customize, $section_id, $prefix, $label ) {
		/*
		 * Divider between the Column Layout boxes (priority 2, registered by the
		 * Pro sidebar file) and the Enable switch (priority 5). Priority 4 is
		 * below 20, so the tabs logic keeps it in the General tab.
		 */
		avozova_sidebar_add_divider( $wp_customize, $section_id, $prefix . '_enable_divider', 4 );

		/*
		 * Enable switch: the reusable toggle, saved as a real bool.
		 * sanitize_js_callback turns an old saved '0' / '1' string into a
		 * bool for the Customizer JS, so the toggle shows the right state
		 * (in JavaScript the string '0' would count as "on").
		 */
		$wp_customize->add_setting(
			$prefix . '_enable',
			array(
				'default'              => true,
				'sanitize_callback'    => 'avozova_sanitize_toggle',
				'sanitize_js_callback' => 'avozova_sanitize_toggle',
			)
		);

		$enable_args = array(
			'section'     => $section_id,
			/* translators: %s: sidebar name (Top, Bottom or Section). */
			'label'       => sprintf( __( 'Enable %s Sidebar', 'avozova' ), $label ),
			'description' => __( 'Rows 1–4 are shown only when widgets are added to them.', 'avozova' ),
			'priority'    => 5,
		);

		if ( class_exists( 'Avozova_Toggle_Control' ) ) {

			// Outline style: a light, see-through switch, so the panel does not look heavy.
			$enable_args['input_attrs'] = array(
				'toggle_style' => 'outline',
				'toggle_size'  => 'medium',
			);

			$wp_customize->add_control(
				new Avozova_Toggle_Control(
					$wp_customize,
					$prefix . '_enable',
					$enable_args
				)
			);

		} else {

			$enable_args['type'] = 'checkbox';

			$wp_customize->add_control( $prefix . '_enable', $enable_args );
		}

		/*
		 * Divider between the Enable switch (priority 5) and Sidebar Style
		 * (priority 10). With it, every General tab group has its own divider:
		 * Column Layout | Enable | Style | Gap | Device Visibility.
		 */
		avozova_sidebar_add_divider( $wp_customize, $section_id, $prefix . '_style_divider', 7 );

		// Top and Bottom sidebars are Boxed by default.
		avozova_sidebar_add_style_control( $wp_customize, $section_id, $prefix, 'boxed' );
		avozova_sidebar_add_divider( $wp_customize, $section_id, $prefix . '_divider_1', 12 );

		$wp_customize->add_setting(
			$prefix . '_row_gap',
			array(
				'default'           => 20,
				'sanitize_callback' => 'absint',
			)
		);

		$slider_args = array(
			'section'     => $section_id,
			'label'       => __( 'Gap Between Widgets (px)', 'avozova' ),
			'input_attrs' => array(
				'min'  => 0,
				'max'  => 60,
				'step' => 1,
				'unit' => 'px',
			),
			'priority'    => 15,
		);

		if ( class_exists( 'Avozova_Customize_Slider_Control' ) ) {
			$wp_customize->add_control(
				new Avozova_Customize_Slider_Control(
					$wp_customize,
					$prefix . '_row_gap',
					$slider_args
				)
			);
		} else {
			error_log( 'Avozova sidebar: Avozova_Customize_Slider_Control not found. Using range input for "' . $prefix . '_row_gap".' ); // phpcs:ignore WordPress.PHP.DevelopmentFunctions.error_log_error_log -- debug only.
			$slider_args['type'] = 'range';
			$wp_customize->add_control( $prefix . '_row_gap', $slider_args );
		}

		avozova_sidebar_add_design_controls( $wp_customize, $section_id, $prefix );
	}
}