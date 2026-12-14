<?php
/**
 * File: inc/customizer/general/accessibility-options.php
 *
 * Accessibility Options for Customizer
 *
 * General tab priorities : 10 – 130  (step 10)
 * Design tab priorities  : 210 – 270 (step 10)
 *
 * A reusable Divider sits above every setting except the first one in each
 * tab. Its control ID is "{control id}_divider" and its priority is the
 * control priority minus 5, so it always lands between two settings.
 * The Customizer script shows and hides the divider together with its
 * setting (assets/js/accessibility-options.js).
 *
 * Reusable components used (load them BEFORE this file; each has a fallback):
 *  - avozova-radio-card.php + avozova-boxes.php  (icon cards for highlight styles)
 *  - avozova-radio.php                         (Avozova_Radio_2/3_Control, 2nd choice)
 *  - avozova-slider.php                        (thickness / offset)
 *  - avozova-color.php, avozova-tabs.php
 *  - avozova-toggle.php                        (Avozova_Toggle_Control)
 *  - avozova-divider.php                       (avozova_add_divider_control)
 *
 * The Customizer show/hide logic (General / Design tabs and the
 * dependent controls) lives in assets/js/accessibility-options.js.
 * The front-end output of these settings lives in
 * inc/dynamic-css/general/accessibility-options.php.
 * Control IDs added here must also be listed in that JS file.
 *
 * @package Avozova
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* =========================================================
 * Defaults & helpers (single source of truth)
 * ========================================================= */

if ( ! function_exists( 'avozova_accessibility_defaults' ) ) {
	/**
	 * Default values for every accessibility setting.
	 *
	 * @return array
	 */
	function avozova_accessibility_defaults() {
		return apply_filters(
			'avozova_accessibility_defaults',
			array(
				'avozova_accessibility_active_tab'    => 'general',

				// General tab.
				'avozova_site_accessibility'          => true,
				'avozova_skip_link'                   => true,
				'avozova_skip_link_text'              => __( 'Skip to content', 'avozova' ),
				'avozova_skip_link_target'            => 'content',
				'avozova_focus_visible_only'          => true,
				'avozova_global_highlight_style'      => 'dots',
				'avozova_input_highlight_style'       => 'icon',
				'avozova_respect_reduced_motion'      => true,
				'avozova_underline_links'             => false,
				'avozova_large_touch_targets'         => false,
				'avozova_forced_colors_support'       => true,
				'avozova_statement_page'              => 0,
				'avozova_statement_link_text'         => __( 'Accessibility Statement', 'avozova' ),

				// Design tab.
				'avozova_global_highlight_color'      => '#0073aa',
				'avozova_input_highlight_color'       => '#0073aa',
				'avozova_highlight_color_dark'        => '#ffffff',
				'avozova_highlight_width'             => 2,
				'avozova_highlight_offset'            => 2,
				'avozova_skip_link_bg'                => '#000000',
				'avozova_skip_link_text_color'        => '#ffffff',
			)
		);
	}
}

if ( ! function_exists( 'avozova_get_accessibility_option' ) ) {
	/**
	 * Get a saved accessibility option, falling back to its default.
	 *
	 * @param string $key Setting ID.
	 * @return mixed
	 */
	function avozova_get_accessibility_option( $key ) {
		$defaults = avozova_accessibility_defaults();
		$default  = isset( $defaults[ $key ] ) ? $defaults[ $key ] : null;

		return get_theme_mod( $key, $default );
	}
}

/* =========================================================
 * Sanitize / validate callbacks
 * ========================================================= */

if ( ! function_exists( 'avozova_sanitize_choice' ) ) {
	/**
	 * Allow only values that exist in the control's choices.
	 */
	function avozova_sanitize_choice( $value, $setting ) {
		$value   = sanitize_key( $value );
		$control = $setting->manager->get_control( $setting->id );
		$choices = ( $control && ! empty( $control->choices ) )
			? array_keys( $control->choices )
			: array();

		return in_array( $value, $choices, true ) ? $value : $setting->default;
	}
}

if ( ! function_exists( 'avozova_sanitize_color' ) ) {
	/**
	 * Hex colour, falling back to the default if invalid.
	 */
	function avozova_sanitize_color( $value, $setting ) {
		$color = sanitize_hex_color( $value );

		return $color ? $color : $setting->default;
	}
}

if ( ! function_exists( 'avozova_sanitize_highlight_width' ) ) {
	/** Highlight thickness: 1–6 px. */
	function avozova_sanitize_highlight_width( $value ) {
		return max( 1, min( 6, absint( $value ) ) );
	}
}

if ( ! function_exists( 'avozova_sanitize_highlight_offset' ) ) {
	/** Highlight offset: 0–6 px. */
	function avozova_sanitize_highlight_offset( $value ) {
		return max( 0, min( 6, absint( $value ) ) );
	}
}

if ( ! function_exists( 'avozova_sanitize_accessibility_tab' ) ) {
	function avozova_sanitize_accessibility_tab( $value ) {
		return in_array( $value, array( 'general', 'design' ), true )
			? $value
			: 'general';
	}
}

if ( ! function_exists( 'avozova_sanitize_html_id' ) ) {
	/**
	 * Valid HTML id (letters, numbers, dash, underscore). No leading '#'.
	 */
	function avozova_sanitize_html_id( $value, $setting ) {
		$value = preg_replace( '/[^A-Za-z0-9_\-]/', '', ltrim( (string) $value, '#' ) );

		return '' !== $value ? $value : $setting->default;
	}
}

if ( ! function_exists( 'avozova_sanitize_published_page' ) ) {
	/** Page ID that exists and is published, otherwise 0. */
	function avozova_sanitize_published_page( $value ) {
		$id = absint( $value );

		return ( $id && 'publish' === get_post_status( $id ) ) ? $id : 0;
	}
}

if ( ! function_exists( 'avozova_color_contrast_ratio' ) ) {
	/**
	 * WCAG contrast ratio between two hex colours (1–21).
	 *
	 * @return float|null Null if a colour is invalid.
	 */
	function avozova_color_contrast_ratio( $hex_a, $hex_b ) {
		$lum = function ( $hex ) {
			$hex = ltrim( (string) $hex, '#' );

			if ( 3 === strlen( $hex ) ) {
				$hex = $hex[0] . $hex[0] . $hex[1] . $hex[1] . $hex[2] . $hex[2];
			}

			if ( 6 !== strlen( $hex ) || ! ctype_xdigit( $hex ) ) {
				return null;
			}

			$channels = array();

			foreach ( array( 0, 2, 4 ) as $i ) {
				$c          = hexdec( substr( $hex, $i, 2 ) ) / 255;
				$channels[] = ( $c <= 0.03928 )
					? $c / 12.92
					: pow( ( $c + 0.055 ) / 1.055, 2.4 );
			}

			return 0.2126 * $channels[0]
				+ 0.7152 * $channels[1]
				+ 0.0722 * $channels[2];
		};

		$l1 = $lum( $hex_a );
		$l2 = $lum( $hex_b );

		if ( null === $l1 || null === $l2 ) {
			return null;
		}

		return ( max( $l1, $l2 ) + 0.05 ) / ( min( $l1, $l2 ) + 0.05 );
	}
}

if ( ! function_exists( 'avozova_validate_skip_link_contrast' ) ) {
	/**
	 * The skip link background and text colours must have at least 4.5:1 contrast.
	 */
	function avozova_validate_skip_link_contrast( $validity, $value, $setting ) {
		if ( ! is_wp_error( $validity ) ) {
			return $validity;
		}

		$bg_setting   = $setting->manager->get_setting( 'avozova_skip_link_bg' );
		$text_setting = $setting->manager->get_setting( 'avozova_skip_link_text_color' );

		if ( ! $bg_setting || ! $text_setting ) {
			return $validity;
		}

		$bg = ( 'avozova_skip_link_bg' === $setting->id )
			? $value
			: $bg_setting->post_value( $bg_setting->value() );

		$text = ( 'avozova_skip_link_text_color' === $setting->id )
			? $value
			: $text_setting->post_value( $text_setting->value() );

		$ratio = avozova_color_contrast_ratio(
			sanitize_hex_color( $text ),
			sanitize_hex_color( $bg )
		);

		if ( null !== $ratio && $ratio < 4.5 ) {
			$validity->add(
				'avozova_low_contrast',
				sprintf(
					/* translators: %s: contrast ratio, e.g. 3.2 */
					__( 'Skip link text and background contrast is too low (%s:1). At least 4.5:1 is required for readability.', 'avozova' ),
					number_format_i18n( $ratio, 1 )
				)
			);
		}

		return $validity;
	}
}

/* =========================================================
 * Customizer assets (CSS & JS)
 * ========================================================= */

if ( ! function_exists( 'avozova_accessibility_asset_version' ) ) {
	/** Cache-busting version based on file modification time. */
	function avozova_accessibility_asset_version( $relative_path ) {
		$path = get_template_directory() . $relative_path;

		return file_exists( $path ) ? (string) filemtime( $path ) : '1.0.0';
	}
}

function avozova_accessibility_customizer_assets() {
	$theme_url = get_template_directory_uri();

	wp_enqueue_style(
		'avozova-accessibility-css',
		$theme_url . '/assets/css/accessibility-options.css',
		array(),
		avozova_accessibility_asset_version( '/assets/css/accessibility-options.css' )
	);

	// Customizer controls script (tabs, dependent controls, radio button-set).
	$script = '/assets/js/accessibility-options.js';

	if ( file_exists( get_template_directory() . $script ) ) {
		wp_enqueue_script(
			'avozova-accessibility-options',
			$theme_url . $script,
			array( 'jquery', 'customize-controls' ),
			avozova_accessibility_asset_version( $script ),
			true
		);
	}
}
add_action( 'customize_controls_enqueue_scripts', 'avozova_accessibility_customizer_assets' );

/* =========================================================
 * Register section, settings and controls
 * ========================================================= */

if ( ! function_exists( 'avozova_register_accessibility_options' ) ) {
	function avozova_register_accessibility_options( $wp_customize ) {

		$defaults = avozova_accessibility_defaults();
		$section  = 'avozova_accessibility_section';

		/* ---------- Section ---------- */
		$wp_customize->add_section(
			$section,
			array(
				'title'       => __( 'Accessibility', 'avozova' ),
				'description' => __( 'These options help improve accessibility but do not by themselves guarantee compliance with WCAG, ADA, EAA or any other standard. Please test your final site.', 'avozova' ),
				'priority'    => 35,
				'panel'       => 'avozova_general_settings',
			)
		);

		/* ---------- Field helpers ---------- */

		/**
		 * Register a toggle using the reusable Avozova_Toggle_Control.
		 *
		 * Falls back to a native checkbox if the reusable control
		 * is not available.
		 */
		$add_toggle = function ( $id, $label, $priority, $description = '' ) use ( $wp_customize, $defaults, $section ) {

			$wp_customize->add_setting(
				$id,
				array(
					'default'           => $defaults[ $id ],
					'sanitize_callback' => 'wp_validate_boolean',
				)
			);

			$args = array(
				'section'     => $section,
				'label'       => $label,
				'description' => $description,
				'priority'    => $priority,
				'input_attrs' => array(
					'toggle_style' => 'pill',
					'toggle_size'  => 'medium',
				),
			);

			if ( class_exists( 'Avozova_Toggle_Control' ) ) {
				$wp_customize->add_control(
					new Avozova_Toggle_Control(
						$wp_customize,
						$id,
						$args
					)
				);
			} else {
				$args['type'] = 'checkbox';
				unset( $args['input_attrs'] );

				$wp_customize->add_control( $id, $args );
			}
		};

		$add_text = function ( $id, $label, $priority, $sanitize, $description = '' ) use ( $wp_customize, $defaults, $section ) {
			$wp_customize->add_setting(
				$id,
				array(
					'default'           => $defaults[ $id ],
					'sanitize_callback' => $sanitize,
				)
			);

			$wp_customize->add_control(
				$id,
				array(
					'type'        => 'text',
					'section'     => $section,
					'label'       => $label,
					'description' => $description,
					'priority'    => $priority,
				)
			);
		};

		// Slider: reusable Avozova_Customize_Slider_Control, native number field as fallback.
		$add_slider = function ( $id, $label, $priority, $min, $max, $sanitize, $description = '' ) use ( $wp_customize, $defaults, $section ) {
			$wp_customize->add_setting(
				$id,
				array(
					'default'           => $defaults[ $id ],
					'sanitize_callback' => $sanitize,
				)
			);

			$args = array(
				'section'     => $section,
				'label'       => $label,
				'description' => $description,
				'priority'    => $priority,
				'input_attrs' => array(
					'min'       => $min,
					'max'       => $max,
					'step'      => 1,
					'unit'      => 'px',
					'hide_unit' => true,
				),
			);

			if ( class_exists( 'Avozova_Customize_Slider_Control' ) ) {
				$wp_customize->add_control(
					new Avozova_Customize_Slider_Control(
						$wp_customize,
						$id,
						$args
					)
				);
			} else {
				$args['type'] = 'number';
				unset( $args['input_attrs']['unit'], $args['input_attrs']['hide_unit'] );
				$wp_customize->add_control( $id, $args );
			}
		};

		// Radio: icon cards -> segmented radio -> native radio.
		$add_radio = function ( $id, $label, $options, $priority, $control_class, $description = '' ) use ( $wp_customize, $defaults, $section ) {
			$cards   = array();
			$symbols = array();
			$labels  = array();

			foreach ( $options as $key => $option ) {
				$cards[ $key ] = array(
					'label' => $option['label'],
					'icon'  => $option['icon'],
				);

				$symbols[ $key ] = $option['symbol'];
				$labels[ $key ]  = $option['label'];
			}

			// First choice: icon cards.
			if ( function_exists( 'avozova_add_radio_cards' ) && class_exists( 'Avozova_Boxes_Manager' ) ) {
				avozova_add_radio_cards(
					$wp_customize,
					$id,
					array(
						'section'     => $section,
						'label'       => $label,
						'description' => $description,
						'default'     => $defaults[ $id ],
						'choices'     => $cards,
						'priority'    => $priority,
					)
				);

				return;
			}

			$wp_customize->add_setting(
				$id,
				array(
					'default'           => $defaults[ $id ],
					'sanitize_callback' => 'avozova_sanitize_choice',
				)
			);

			$args = array(
				'section'     => $section,
				'label'       => $label,
				'description' => $description,
				'choices'     => $symbols,
				'priority'    => $priority,
			);

			if ( class_exists( $control_class ) ) {
				$wp_customize->add_control(
					new $control_class( $wp_customize, $id, $args )
				);
			} else {
				$args['type']    = 'radio';
				$args['choices'] = $labels;
				$wp_customize->add_control( $id, $args );
			}
		};

		/*
		 * Color: the settings array is written directly inside add_setting()
		 * so the WordPress.org Theme Check scanner can see sanitize_callback.
		 * A null validate_callback is ignored by WP_Customize_Setting.
		 */
		$add_color = function ( $id, $label, $priority, $description = '', $validate = null ) use ( $wp_customize, $defaults, $section ) {
			$wp_customize->add_setting(
				$id,
				array(
					'default'           => $defaults[ $id ],
					'sanitize_callback' => 'avozova_sanitize_color',
					'validate_callback' => $validate,
				)
			);

			$args = array(
				'section'     => $section,
				'label'       => $label,
				'description' => $description,
				'priority'    => $priority,
			);

			if ( class_exists( 'Avozova_Color_Control' ) ) {
				unset( $args['description'] );
				$args['default'] = $defaults[ $id ];

				$wp_customize->add_control(
					new Avozova_Color_Control( $wp_customize, $id, $args )
				);
			} else {
				$wp_customize->add_control(
					new WP_Customize_Color_Control( $wp_customize, $id, $args )
				);
			}
		};

		/**
		 * Divider ABOVE a setting (reusable avozova_add_divider_control()).
		 *
		 * Pass the ID and the priority of the setting the divider belongs to.
		 * The divider ID is "{control id}_divider" and its priority is the
		 * control priority minus 5, so it sits between the previous setting
		 * and this one. It saves nothing.
		 *
		 * Use it for every setting except the first one in each tab.
		 */
		$add_divider = function ( $control_id, $control_priority ) use ( $wp_customize, $section ) {

			if ( ! function_exists( 'avozova_add_divider_control' ) ) {
				return;
			}

			avozova_add_divider_control(
				$wp_customize,
				$control_id . '_divider',
				$section,
				array( 'type' => 'solid' ),
				$control_priority - 5
			);
		};

		/* ---------- Tabs ---------- */
		$wp_customize->add_setting(
			'avozova_accessibility_active_tab',
			array(
				'default'           => $defaults['avozova_accessibility_active_tab'],
				'sanitize_callback' => 'avozova_sanitize_accessibility_tab',
				'transport'         => 'postMessage',
			)
		);

		if ( class_exists( 'Avozova_Tabs_Control' ) ) {
			$wp_customize->add_control(
				new Avozova_Tabs_Control(
					$wp_customize,
					'avozova_accessibility_active_tab',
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
		 * GENERAL TAB (priorities 10 – 130)
		 * ===================================================== */

		// First setting of the tab: no divider above it.
		$add_toggle(
			'avozova_site_accessibility',
			__( 'Site Accessibility', 'avozova' ),
			10,
			__( 'Turn all accessibility enhancements on or off.', 'avozova' )
		);

		$add_divider( 'avozova_skip_link', 20 );
		$add_toggle(
			'avozova_skip_link',
			__( 'Skip to Content Link', 'avozova' ),
			20,
			__( 'Lets keyboard users jump straight to the main content.', 'avozova' )
		);

		$add_divider( 'avozova_skip_link_text', 30 );
		$add_text(
			'avozova_skip_link_text',
			__( 'Skip Link Text', 'avozova' ),
			30,
			'sanitize_text_field'
		);

		$add_divider( 'avozova_skip_link_target', 40 );
		$add_text(
			'avozova_skip_link_target',
			__( 'Skip Link Target ID', 'avozova' ),
			40,
			'avozova_sanitize_html_id',
			__( 'ID of your main content element, without "#".', 'avozova' )
		);

		$add_divider( 'avozova_focus_visible_only', 50 );
		$add_toggle(
			'avozova_focus_visible_only',
			__( 'Keyboard-Only Highlight', 'avozova' ),
			50,
			__( 'Show the focus highlight for keyboard users only, not on mouse clicks.', 'avozova' )
		);

		$icon_dots = '<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><circle cx="5" cy="12" r="1.8" fill="currentColor"/><circle cx="12" cy="12" r="1.8" fill="currentColor"/><circle cx="19" cy="12" r="1.8" fill="currentColor"/></svg>';
		$icon_dash = '<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><line x1="2" y1="12" x2="7" y2="12" stroke="currentColor" stroke-width="2"/><line x1="9.5" y1="12" x2="14.5" y2="12" stroke="currentColor" stroke-width="2"/><line x1="17" y1="12" x2="22" y2="12" stroke="currentColor" stroke-width="2"/></svg>';
		$icon_mark = '<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><circle cx="12" cy="12" r="5" fill="currentColor"/></svg>';

		$add_divider( 'avozova_global_highlight_style', 60 );
		$add_radio(
			'avozova_global_highlight_style',
			__( 'Global Highlight', 'avozova' ),
			array(
				'dots' => array(
					'label'  => __( 'Dotted', 'avozova' ),
					'icon'   => $icon_dots,
					'symbol' => '...',
				),
				'dash' => array(
					'label'  => __( 'Dashed', 'avozova' ),
					'icon'   => $icon_dash,
					'symbol' => '-',
				),
			),
			60,
			'Avozova_Radio_2_Control',
			__( 'Outline style shown when an element is focused with the keyboard.', 'avozova' )
		);

		$add_divider( 'avozova_input_highlight_style', 70 );
		$add_radio(
			'avozova_input_highlight_style',
			__( 'Input Highlight', 'avozova' ),
			array(
				'icon' => array(
					'label'  => __( 'Icon', 'avozova' ),
					'icon'   => $icon_mark,
					'symbol' => '●',
				),
				'dots' => array(
					'label'  => __( 'Dotted', 'avozova' ),
					'icon'   => $icon_dots,
					'symbol' => '...',
				),
				'dash' => array(
					'label'  => __( 'Dashed', 'avozova' ),
					'icon'   => $icon_dash,
					'symbol' => '-',
				),
			),
			70,
			'Avozova_Radio_3_Control',
			__( 'Style shown when a form field is focused.', 'avozova' )
		);

		$add_divider( 'avozova_respect_reduced_motion', 80 );
		$add_toggle(
			'avozova_respect_reduced_motion',
			__( 'Respect Reduced Motion', 'avozova' ),
			80,
			__( 'Disable animations for visitors who prefer reduced motion.', 'avozova' )
		);

		$add_divider( 'avozova_underline_links', 90 );
		$add_toggle(
			'avozova_underline_links',
			__( 'Underline Content Links', 'avozova' ),
			90,
			__( 'Links are not distinguished by colour alone.', 'avozova' )
		);

		$add_divider( 'avozova_large_touch_targets', 100 );
		$add_toggle(
			'avozova_large_touch_targets',
			__( 'Large Touch Targets', 'avozova' ),
			100,
			__( 'Make buttons and links at least 44 × 44 px for easier tapping.', 'avozova' )
		);

		$add_divider( 'avozova_forced_colors_support', 110 );
		$add_toggle(
			'avozova_forced_colors_support',
			__( 'High Contrast Mode Support', 'avozova' ),
			110,
			__( 'Keep highlights visible in Windows High Contrast / forced colours mode.', 'avozova' )
		);

		$add_divider( 'avozova_statement_page', 120 );
		$wp_customize->add_setting(
			'avozova_statement_page',
			array(
				'default'           => $defaults['avozova_statement_page'],
				'sanitize_callback' => 'avozova_sanitize_published_page',
			)
		);

		$wp_customize->add_control(
			'avozova_statement_page',
			array(
				'type'           => 'dropdown-pages',
				'section'        => $section,
				'label'          => __( 'Accessibility Statement Page', 'avozova' ),
				'description'    => __( 'Select the page to link in the footer.', 'avozova' ),
				'allow_addition' => false,
				'priority'       => 120,
			)
		);

		$add_divider( 'avozova_statement_link_text', 130 );
		$add_text(
			'avozova_statement_link_text',
			__( 'Statement Link Text', 'avozova' ),
			130,
			'sanitize_text_field'
		);

		/* =====================================================
		 * DESIGN TAB (priorities 210 – 270)
		 * ===================================================== */

		// First setting of the tab: no divider above it.
		$add_color(
			'avozova_global_highlight_color',
			__( 'Global Highlight Color', 'avozova' ),
			210,
			__( 'Pick a colour with at least 3:1 contrast against your page background.', 'avozova' )
		);

		$add_divider( 'avozova_input_highlight_color', 220 );
		$add_color(
			'avozova_input_highlight_color',
			__( 'Input Highlight Color', 'avozova' ),
			220,
			__( 'Colour of the focus highlight on form fields.', 'avozova' )
		);

		$add_divider( 'avozova_highlight_color_dark', 230 );
		$add_color(
			'avozova_highlight_color_dark',
			__( 'Highlight Color on Dark Backgrounds', 'avozova' ),
			230,
			__( 'Used on dark sections (e.g. dark header or footer) so the highlight stays visible.', 'avozova' )
		);

		$add_divider( 'avozova_highlight_width', 240 );
		$add_slider(
			'avozova_highlight_width',
			__( 'Highlight Thickness', 'avozova' ),
			240,
			1,
			6,
			'avozova_sanitize_highlight_width',
			__( 'WCAG recommends at least 2px.', 'avozova' )
		);

		$add_divider( 'avozova_highlight_offset', 250 );
		$add_slider(
			'avozova_highlight_offset',
			__( 'Highlight Offset', 'avozova' ),
			250,
			0,
			6,
			'avozova_sanitize_highlight_offset',
			__( 'Space between the element and its highlight.', 'avozova' )
		);

		$add_divider( 'avozova_skip_link_bg', 260 );
		$add_color(
			'avozova_skip_link_bg',
			__( 'Skip Link Background', 'avozova' ),
			260,
			'',
			'avozova_validate_skip_link_contrast'
		);

		$add_divider( 'avozova_skip_link_text_color', 270 );
		$add_color(
			'avozova_skip_link_text_color',
			__( 'Skip Link Text Color', 'avozova' ),
			270,
			__( 'Must have at least 4.5:1 contrast with the skip link background.', 'avozova' ),
			'avozova_validate_skip_link_contrast'
		);
	}
}

add_action( 'customize_register', 'avozova_register_accessibility_options' );