<?php
/**
 * File: inc/customizer/footer/rows.php
 *
 * Avozova Theme - Footer Builder Rows
 *
 * Footer row defaults, row settings,
 * and row Customizer controls.
 *
 * Design tab (all four-sided options use the reusable Avozova_Dimensions_Control),
 * same order and same options as the Header rows:
 * - Background Color, Border Color
 * - Margin, Padding
 * - Border Width (top / right / bottom / left)
 * - Border Radius (top-left / top-right / bottom-right / bottom-left)
 *
 * Border Width default: 1px on the top side only. This is the mirror
 * of the Header rows (1px on the bottom side) and the same border that
 * style.css draws by default, so the Customizer control shows what the
 * frontend really displays.
 *
 * @package Avozova
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}


/* =========================================================
 * 1. DEFAULT FOOTER LAYOUT
 *
 * Empty by default: no element is pre-added. Elements appear
 * in the Footer Builder only after the user adds them with
 * the plus icon.
 * ========================================================= */

if ( ! function_exists( 'avozova_get_default_footer_layout' ) ) {
	function avozova_get_default_footer_layout() {
		return array(
			'above'   => array(
				'left'   => array(),
				'center' => array(),
				'right'  => array(),
			),
			'primary' => array(
				'left'   => array(),
				'center' => array(),
				'right'  => array(),
			),
			'below'   => array(
				'left'   => array(),
				'center' => array(),
				'right'  => array(),
			),
		);
	}
}


/* =========================================================
 * 2. DEVICE VISIBILITY SANITIZER (fallback)
 *    Defined only if not already provided elsewhere.
 * ========================================================= */

if ( ! function_exists( 'avozova_sanitize_device_visibility' ) ) {
	function avozova_sanitize_device_visibility( $value ) {

		$allowed = array( 'desktop', 'tablet', 'mobile' );
		$items   = array_map( 'trim', explode( ',', (string) $value ) );
		$clean   = array_values( array_intersect( $items, $allowed ) );

		return implode( ',', $clean );
	}
}


/* =========================================================
 * 2b. FOOTER-SPECIFIC HELPERS
 *
 * Footer-only names (avozova_footer_...) so nothing clashes
 * with the Header file.
 * ========================================================= */

/**
 * Returns the default four-sided value as a JSON string.
 *
 * All sides are 0, except the top side, which can be set with $top
 * (used for the default Border Width, 1px on the top).
 *
 * @param string $linked '1' or '0'.
 * @param int    $top    Default value of the top side.
 * @return string JSON string.
 */
if ( ! function_exists( 'avozova_footer_row_default_dimensions' ) ) {

	function avozova_footer_row_default_dimensions( $linked = '1', $top = 0 ) {

		return wp_json_encode(
			array(
				'top'    => $top,
				'right'  => 0,
				'bottom' => 0,
				'left'   => 0,
				'unit'   => 'px',
				'linked' => $linked,
			)
		);
	}
}


/**
 * Turns a device visibility value into a clean list.
 *
 * Accepts "desktop,tablet,mobile" (string) or an array,
 * either a list of names or a name => true/false map.
 *
 * @param mixed $value Raw value.
 * @return string[] Allowed device names.
 */
if ( ! function_exists( 'avozova_footer_row_normalize_devices' ) ) {

	function avozova_footer_row_normalize_devices( $value ) {

		$allowed = array( 'desktop', 'tablet', 'mobile' );
		$found   = array();

		if ( is_array( $value ) ) {

			foreach ( $value as $key => $item ) {

				if ( is_string( $key ) && in_array( $key, $allowed, true ) ) {

					if ( ! empty( $item ) && 'false' !== $item ) {
						$found[] = $key;
					}

				} elseif ( is_string( $item ) ) {

					$found[] = trim( $item );
				}
			}

		} else {

			$found = array_map( 'trim', explode( ',', (string) $value ) );
		}

		return array_values( array_intersect( $allowed, $found ) );
	}
}


if ( ! function_exists( 'avozova_sanitize_footer_device_visibility' ) ) {

	/**
	 * Device Visibility: saved as "desktop,tablet,mobile".
	 *
	 * @param mixed $value Raw value.
	 * @return string
	 */
	function avozova_sanitize_footer_device_visibility( $value ) {

		return implode( ',', avozova_footer_row_normalize_devices( $value ) );
	}
}


if ( ! function_exists( 'avozova_sanitize_footer_width_mode' ) ) {

	/**
	 * Width mode: only "full" or "content".
	 *
	 * @param mixed $value Raw value.
	 * @return string
	 */
	function avozova_sanitize_footer_width_mode( $value ) {

		return ( 'content' === $value ) ? 'content' : 'full';
	}
}


/* =========================================================
 * 2c. SANITIZE CALLBACKS (four-sided values)
 * ========================================================= */

if ( ! function_exists( 'avozova_footer_row_clean_dimensions' ) ) :

	/**
	 * Cleans a four-sided dimensions value and returns it as a JSON string.
	 *
	 * Accepts an array, a JSON string, or (only when $legacy_to_bottom is true)
	 * a plain number. A plain number is the old single Border Width value,
	 * which was drawn on the bottom side only, so it becomes the bottom value.
	 *
	 * Every side must be numeric (or empty). Values are rounded and clamped
	 * between $min and $max, so exponent notation like 1e25 can never reach the CSS.
	 * The unit must be one of $allowed_units, otherwise the first one is used.
	 *
	 * @param mixed    $value            Raw value.
	 * @param int      $min              Lowest allowed number per side.
	 * @param int      $max              Highest allowed number per side.
	 * @param string[] $allowed_units    Allowed CSS units.
	 * @param bool     $legacy_to_bottom Whether a plain number is the old bottom-only width.
	 * @return string JSON string.
	 */
	function avozova_footer_row_clean_dimensions( $value, $min, $max, $allowed_units, $legacy_to_bottom ) {

		if ( is_string( $value ) ) {

			$decoded = json_decode( $value, true );

			if ( is_array( $decoded ) ) {
				$value = $decoded;
			}
		}

		if ( $legacy_to_bottom && is_numeric( $value ) ) {

			$value = array(
				'bottom' => $value,
				'unit'   => 'px',
			);
		}

		if ( ! is_array( $value ) ) {
			$value = array();
		}

		$unit = isset( $value['unit'] ) ? (string) $value['unit'] : '';

		if ( ! in_array( $unit, $allowed_units, true ) ) {
			$unit = $allowed_units[0];
		}

		$result = array();

		foreach ( array( 'top', 'right', 'bottom', 'left' ) as $side ) {

			$raw = isset( $value[ $side ] ) ? trim( (string) $value[ $side ] ) : '';

			if ( '' === $raw || ! is_numeric( $raw ) ) {
				$result[ $side ] = '';
				continue;
			}

			$number          = round( max( $min, min( $max, (float) $raw ) ), 2 );
			$result[ $side ] = (string) $number;
		}

		$result['unit']   = $unit;
		$result['linked'] = ( isset( $value['linked'] ) && '1' === (string) $value['linked'] ) ? '1' : '0';

		return wp_json_encode( $result );
	}

endif;


if ( ! function_exists( 'avozova_sanitize_footer_row_border_width' ) ) :

	/**
	 * Border Width: 0 to 20 per side, units px / em / rem.
	 * An old saved single number is kept as the bottom width.
	 *
	 * @param mixed $value Raw value.
	 * @return string JSON string.
	 */
	function avozova_sanitize_footer_row_border_width( $value ) {

		return avozova_footer_row_clean_dimensions( $value, 0, 20, array( 'px', 'em', 'rem' ), true );
	}

endif;


if ( ! function_exists( 'avozova_sanitize_footer_row_border_radius' ) ) :

	/**
	 * Border Radius: 0 to 1000 per corner, units px / em / rem / %.
	 * Control sides map to corners: top = top-left, right = top-right,
	 * bottom = bottom-right, left = bottom-left.
	 *
	 * @param mixed $value Raw value.
	 * @return string JSON string.
	 */
	function avozova_sanitize_footer_row_border_radius( $value ) {

		return avozova_footer_row_clean_dimensions( $value, 0, 1000, array( 'px', 'em', 'rem', '%' ), false );
	}

endif;


if ( ! function_exists( 'avozova_sanitize_footer_row_spacing' ) ) :

	/**
	 * Padding / Margin: 0 to 1000 per side, units px / em / rem / %.
	 *
	 * @param mixed $value Raw value.
	 * @return string JSON string.
	 */
	function avozova_sanitize_footer_row_spacing( $value ) {

		return avozova_footer_row_clean_dimensions( $value, 0, 1000, array( 'px', 'em', 'rem', '%' ), false );
	}

endif;


if ( ! function_exists( 'avozova_footer_row_read_dimensions' ) ) :

	/**
	 * Reads a saved four-sided value and returns a ready-to-use array:
	 * top, right, bottom, left (numbers, empty = 0), unit, linked.
	 *
	 * @param mixed    $raw              Saved value.
	 * @param int      $max              Highest allowed number per side.
	 * @param string[] $allowed_units    Allowed CSS units.
	 * @param bool     $legacy_to_bottom Whether a plain number is the old bottom-only width.
	 * @return array
	 */
	function avozova_footer_row_read_dimensions( $raw, $max, $allowed_units, $legacy_to_bottom ) {

		$clean = json_decode(
			avozova_footer_row_clean_dimensions( $raw, 0, $max, $allowed_units, $legacy_to_bottom ),
			true
		);

		$result = array();

		foreach ( array( 'top', 'right', 'bottom', 'left' ) as $side ) {
			$result[ $side ] = ( '' === $clean[ $side ] ) ? 0 : (float) $clean[ $side ];
		}

		$result['unit']   = $clean['unit'];
		$result['linked'] = $clean['linked'];

		return $result;
	}

endif;


/* =========================================================
 * 3. FOOTER ROW SETTINGS
 *
 * Padding, Margin, Border Width and Border Radius are returned
 * as arrays: top, right, bottom, left, unit, linked.
 * Border Radius sides map to corners: top = top-left,
 * right = top-right, bottom = bottom-right, left = bottom-left.
 * ========================================================= */

if ( ! function_exists( 'avozova_get_footer_row_settings' ) ) {

	function avozova_get_footer_row_settings( $row_id ) {

		$prefix = 'avozova_footer_' . sanitize_key( $row_id ) . '_footer_';

		$box_units = array( 'px', 'em', 'rem', '%' );

		/*
		 * Device visibility is saved as "desktop,tablet,mobile".
		 */
		$devices = avozova_footer_row_normalize_devices(
			get_theme_mod( $prefix . 'device_visibility', 'desktop,tablet,mobile' )
		);

		$width = get_theme_mod( $prefix . 'width_mode', 'full' );

		return array(
			'height'        => absint( get_theme_mod( $prefix . 'height', 60 ) ),
			'width'         => ( 'content' === $width ) ? 'content' : 'full',
			'background'    => get_theme_mod( $prefix . 'design_background_color', '' ),
			'border_color'  => get_theme_mod( $prefix . 'design_border_color', '' ),

			/* Default: 1px on the top side (mirror of the Header rows). */
			'border_width'  => avozova_footer_row_read_dimensions(
				get_theme_mod( $prefix . 'design_border_width', avozova_footer_row_default_dimensions( '0', 1 ) ),
				20,
				array( 'px', 'em', 'rem' ),
				true
			),

			'border_radius' => avozova_footer_row_read_dimensions(
				get_theme_mod( $prefix . 'design_border_radius', '' ),
				1000,
				$box_units,
				false
			),

			'padding'       => avozova_footer_row_read_dimensions(
				get_theme_mod( $prefix . 'design_padding', '' ),
				1000,
				$box_units,
				false
			),

			'margin'        => avozova_footer_row_read_dimensions(
				get_theme_mod( $prefix . 'design_margin', '' ),
				1000,
				$box_units,
				false
			),

			'visibility'    => array(
				'desktop' => in_array( 'desktop', $devices, true ),
				'tablet'  => in_array( 'tablet', $devices, true ),
				'mobile'  => in_array( 'mobile', $devices, true ),
			),
		);
	}
}


/* =========================================================
 * 4. FOOTER ROW CUSTOMIZER CONTROLS
 * ========================================================= */

if ( ! function_exists( 'avozova_register_footer_row_settings_controls' ) ) {

	function avozova_register_footer_row_settings_controls( $wp_customize, $row_id, $section_id ) {

		$prefix = 'avozova_footer_' . sanitize_key( $row_id ) . '_footer_';


		/* -----------------------------------------------------
		 * Tabs (control ID == setting ID, as before)
		 * ----------------------------------------------------- */

		$wp_customize->add_setting(
			$prefix . 'tab_state',
			array(
				'default'           => 'general',
				'sanitize_callback' => 'sanitize_key',
				'transport'         => 'refresh',
			)
		);

		if ( class_exists( 'Avozova_Tabs_Control' ) ) {

			$wp_customize->add_control(
				new Avozova_Tabs_Control(
					$wp_customize,
					$prefix . 'tab_state',
					array(
						'section'  => $section_id,
						'label'    => '',
						'tabs'     => array(
							'general' => __( 'General', 'avozova' ),
							'design'  => __( 'Design', 'avozova' ),
						),
						'priority' => 10,
					)
				)
			);
		}


		/* =====================================================
		 * GENERAL TAB
		 * ===================================================== */

		/* Row Height */

		$wp_customize->add_setting(
			$prefix . 'height',
			array(
				'default'           => 60,
				'sanitize_callback' => 'absint',
				'transport'         => 'refresh',
			)
		);

		if ( class_exists( 'Avozova_Customize_Slider_Control' ) ) {

			$wp_customize->add_control(
				new Avozova_Customize_Slider_Control(
					$wp_customize,
					$prefix . 'height',
					array(
						'label'       => __( 'Row Height', 'avozova' ),
						'section'     => $section_id,
						'priority'    => 20,
						'input_attrs' => array(
							'min'  => 20,
							'max'  => 200,
							'step' => 1,
							'unit' => 'px',
						),
					)
				)
			);

		} else {

			$wp_customize->add_control(
				$prefix . 'height',
				array(
					'type'        => 'number',
					'section'     => $section_id,
					'label'       => __( 'Row Height (px)', 'avozova' ),
					'priority'    => 20,
					'input_attrs' => array(
						'min'  => 20,
						'max'  => 200,
						'step' => 1,
					),
				)
			);
		}


		/* Row Width Mode */

		$wp_customize->add_setting(
			$prefix . 'width_mode',
			array(
				'default'           => 'full',
				'sanitize_callback' => 'avozova_sanitize_footer_width_mode',
				'transport'         => 'refresh',
			)
		);

		if ( class_exists( 'Avozova_Radio_Card_Customize_Control' ) ) {

			$wp_customize->add_control(
				new Avozova_Radio_Card_Customize_Control(
					$wp_customize,
					$prefix . 'width_mode',
					array(
						'label'         => __( 'Row Width Mode', 'avozova' ),
						'section'       => $section_id,
						'priority'      => 30,
						'wrapper_class' => 'avozova-segmented',
						'choices'       => array(
							'full'    => array(
								'label' => __( 'Full Width', 'avozova' ),
							),
							'content' => array(
								'label' => __( 'Content Width', 'avozova' ),
							),
						),
					)
				)
			);

		} else {

			$wp_customize->add_control(
				$prefix . 'width_mode',
				array(
					'type'     => 'radio',
					'section'  => $section_id,
					'label'    => __( 'Row Width Mode', 'avozova' ),
					'priority' => 30,
					'choices'  => array(
						'full'    => __( 'Full Width', 'avozova' ),
						'content' => __( 'Content Width', 'avozova' ),
					),
				)
			);
		}


		/* Device Visibility */

		$wp_customize->add_setting(
			$prefix . 'device_visibility',
			array(
				'default'           => 'desktop,tablet,mobile',
				'sanitize_callback' => 'avozova_sanitize_footer_device_visibility',
				'transport'         => 'refresh',
			)
		);

		if ( class_exists( 'Avozova_Device_Multi_Control' ) ) {

			$wp_customize->add_control(
				new Avozova_Device_Multi_Control(
					$wp_customize,
					$prefix . 'device_visibility',
					array(
						'label'        => __( 'Device Visibility', 'avozova' ),
						'section'      => $section_id,
						'priority'     => 50,
						'show_divider' => true,
					)
				)
			);
		}


		/* =====================================================
		 * DESIGN TAB ORDER (same as Header):
		 * colours first, then Margin above Padding, then the
		 * border options together (Border Width, Border Radius).
		 * ===================================================== */

		/* Background Color */

		$wp_customize->add_setting(
			$prefix . 'design_background_color',
			array(
				'default'           => '',
				'sanitize_callback' => 'sanitize_hex_color',
				'transport'         => 'refresh',
			)
		);

		if ( class_exists( 'Avozova_Color_Control' ) ) {

			$wp_customize->add_control(
				new Avozova_Color_Control(
					$wp_customize,
					$prefix . 'design_background_color',
					array(
						'label'    => __( 'Background Color', 'avozova' ),
						'section'  => $section_id,
						'priority' => 110,
					)
				)
			);

		} elseif ( class_exists( 'WP_Customize_Color_Control' ) ) {

			$wp_customize->add_control(
				new WP_Customize_Color_Control(
					$wp_customize,
					$prefix . 'design_background_color',
					array(
						'label'    => __( 'Background Color', 'avozova' ),
						'section'  => $section_id,
						'priority' => 110,
					)
				)
			);
		}


		/* Border Color */

		$wp_customize->add_setting(
			$prefix . 'design_border_color',
			array(
				'default'           => '',
				'sanitize_callback' => 'sanitize_hex_color',
				'transport'         => 'refresh',
			)
		);

		if ( class_exists( 'Avozova_Color_Control' ) ) {

			$wp_customize->add_control(
				new Avozova_Color_Control(
					$wp_customize,
					$prefix . 'design_border_color',
					array(
						'label'    => __( 'Border Color', 'avozova' ),
						'section'  => $section_id,
						'priority' => 115,
					)
				)
			);

		} elseif ( class_exists( 'WP_Customize_Color_Control' ) ) {

			$wp_customize->add_control(
				new WP_Customize_Color_Control(
					$wp_customize,
					$prefix . 'design_border_color',
					array(
						'label'    => __( 'Border Color', 'avozova' ),
						'section'  => $section_id,
						'priority' => 115,
					)
				)
			);
		}


		/* Margin & Padding (Margin first, then Padding) */

		$spacing_fields = array(
			'design_margin'  => array( __( 'Margin', 'avozova' ), 120 ),
			'design_padding' => array( __( 'Padding', 'avozova' ), 125 ),
		);

		foreach ( $spacing_fields as $suffix => $field ) {

			$wp_customize->add_setting(
				$prefix . $suffix,
				array(
					'default'           => avozova_footer_row_default_dimensions( '1' ),
					'sanitize_callback' => 'avozova_sanitize_footer_row_spacing',
					'transport'         => 'refresh',
				)
			);

			if ( class_exists( 'Avozova_Dimensions_Control' ) ) {

				$wp_customize->add_control(
					new Avozova_Dimensions_Control(
						$wp_customize,
						$prefix . $suffix,
						array(
							'label'       => $field[0],
							'section'     => $section_id,
							'priority'    => $field[1],
							'input_attrs' => array(
								'unit' => 'px',
							),
						)
					)
				);

			} else {

				$wp_customize->add_control(
					$prefix . $suffix,
					array(
						'type'     => 'text',
						'section'  => $section_id,
						'label'    => $field[0] . ' (JSON)',
						'priority' => $field[1],
					)
				);
			}
		}


		/* Border Width (reusable Dimensions control)
		 *
		 * Four sides (top, right, bottom, left). The old single
		 * number is still understood: it becomes the bottom width.
		 *
		 * Default: 1px on the top side, the mirror of the Header rows
		 * (1px on the bottom side) and the same as the default border
		 * in style.css.
		 */

		$wp_customize->add_setting(
			$prefix . 'design_border_width',
			array(
				'default'           => avozova_footer_row_default_dimensions( '0', 1 ),
				'sanitize_callback' => 'avozova_sanitize_footer_row_border_width',
				'transport'         => 'refresh',
			)
		);

		if ( class_exists( 'Avozova_Dimensions_Control' ) ) {

			$wp_customize->add_control(
				new Avozova_Dimensions_Control(
					$wp_customize,
					$prefix . 'design_border_width',
					array(
						'label'       => __( 'Border Width', 'avozova' ),
						'section'     => $section_id,
						'priority'    => 130,
						'input_attrs' => array(
							'unit' => 'px',
						),
					)
				)
			);

		} else {

			$wp_customize->add_control(
				$prefix . 'design_border_width',
				array(
					'type'     => 'text',
					'section'  => $section_id,
					'label'    => __( 'Border Width', 'avozova' ) . ' (JSON)',
					'priority' => 130,
				)
			);
		}


		/* Border Radius (reusable Dimensions control)
		 *
		 * Four corners. Control sides map to corners:
		 * top = top-left, right = top-right,
		 * bottom = bottom-right, left = bottom-left.
		 */

		$wp_customize->add_setting(
			$prefix . 'design_border_radius',
			array(
				'default'           => avozova_footer_row_default_dimensions( '1' ),
				'sanitize_callback' => 'avozova_sanitize_footer_row_border_radius',
				'transport'         => 'refresh',
			)
		);

		if ( class_exists( 'Avozova_Dimensions_Control' ) ) {

			$wp_customize->add_control(
				new Avozova_Dimensions_Control(
					$wp_customize,
					$prefix . 'design_border_radius',
					array(
						'label'       => __( 'Border Radius', 'avozova' ),
						'section'     => $section_id,
						'priority'    => 135,
						'input_attrs' => array(
							'unit' => 'px',
						),
					)
				)
			);

		} else {

			$wp_customize->add_control(
				$prefix . 'design_border_radius',
				array(
					'type'     => 'text',
					'section'  => $section_id,
					'label'    => __( 'Border Radius', 'avozova' ) . ' (JSON)',
					'priority' => 135,
				)
			);
		}
	}
}