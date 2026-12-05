<?php
/**
 * Avozova Theme - Footer Wrapper
 *
 * File: inc/customizer/footer/wrapper.php
 *
 * Customizer settings of the <footer class="avozova-footer"> element that
 * wraps all three Footer rows (Above / Primary / Below).
 *
 * Handles (Design tab of the Footer Builder section):
 * - Background Color
 * - Border Color
 * - Margin
 * - Padding
 * - Border Width
 * - Border Radius
 * - Box Shadow
 *
 * Same pattern as the header (avozova_register_header_wrapper_controls() in
 * inc/customizer/header/builder/customizer.php): same helper names, same
 * sanitizers, same order and same defaults. The header also has the Sticky
 * options, which make no sense for a footer.
 *
 * Design tab order. Rule: Colors -> Size -> Divider -> Dimensions.
 * - Colours: Background Color (110), Border Color (111)
 * - Dimensions: Margin (112), Padding (113), Border Width (114), Border Radius (115)
 * - Box Shadow (116)
 *
 * Border Width default: 0 on all sides. The three footer rows already draw
 * their own 1px top border (style.css 14.5), so a default wrapper border would
 * stack on the first row's border and make a 2px line.
 *
 * builder.php calls avozova_register_footer_wrapper_controls(), so the
 * "avozova_footer_builder" section always exists before these controls are added.
 *
 * @package Avozova
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}


/* =========================================================
 * 1. DEFAULTS
 * ========================================================= */

if ( ! function_exists( 'avozova_footer_wrapper_box_default' ) ) :

	/**
	 * Default JSON of a four-sided value.
	 *
	 * @param string $linked '1' or '0'.
	 * @return string
	 */
	function avozova_footer_wrapper_box_default( $linked = '1' ) {

		return wp_json_encode(
			array(
				'top'    => 0,
				'right'  => 0,
				'bottom' => 0,
				'left'   => 0,
				'unit'   => 'px',
				'linked' => $linked,
			)
		);
	}

endif;


/* =========================================================
 * 2. SANITIZERS
 * ========================================================= */

if ( ! function_exists( 'avozova_footer_wrapper_clean_box' ) ) :

	/**
	 * Cleans a four-sided value and returns a JSON string.
	 *
	 * Every side must be a finite number (or empty). Numbers are clamped
	 * between $min and $max. The unit must be one of $units, otherwise
	 * the first one is used.
	 *
	 * @param mixed    $value Raw value (array or JSON string).
	 * @param float    $min   Lowest allowed number per side.
	 * @param float    $max   Highest allowed number per side.
	 * @param string[] $units Allowed CSS units.
	 * @return string
	 */
	function avozova_footer_wrapper_clean_box( $value, $min, $max, $units ) {

		$data = is_array( $value ) ? $value : json_decode( (string) $value, true );

		if ( ! is_array( $data ) ) {
			$data = array();
		}

		$clean = array();

		foreach ( array( 'top', 'right', 'bottom', 'left' ) as $side ) {

			$clean[ $side ] = '';

			// is_numeric() accepts values like "1e999" (INF), so also check is_finite().
			if ( isset( $data[ $side ] ) && is_numeric( $data[ $side ] ) ) {

				$number = 0 + $data[ $side ];

				if ( is_finite( $number ) ) {
					$clean[ $side ] = (string) round( max( $min, min( $max, $number ) ), 2 );
				}
			}
		}

		$unit = isset( $data['unit'] ) ? (string) $data['unit'] : '';

		$clean['unit']   = in_array( $unit, $units, true ) ? $unit : $units[0];
		$clean['linked'] = ( isset( $data['linked'] ) && in_array( (string) $data['linked'], array( '1', 'true' ), true ) ) ? '1' : '0';

		return wp_json_encode( $clean );
	}

endif;

if ( ! function_exists( 'avozova_sanitize_footer_wrapper_border_width' ) ) :

	/**
	 * Border Width: 0 to 20 per side. The Dynamic CSS always draws borders in px.
	 *
	 * @param mixed $value Raw value.
	 * @return string
	 */
	function avozova_sanitize_footer_wrapper_border_width( $value ) {

		return avozova_footer_wrapper_clean_box( $value, 0, 20, array( 'px' ) );
	}

endif;

if ( ! function_exists( 'avozova_sanitize_footer_wrapper_border_radius' ) ) :

	/**
	 * Border Radius: 0 to 1000 per corner, units px / % / em / rem.
	 * top = top-left, right = top-right, bottom = bottom-right, left = bottom-left.
	 *
	 * @param mixed $value Raw value.
	 * @return string
	 */
	function avozova_sanitize_footer_wrapper_border_radius( $value ) {

		return avozova_footer_wrapper_clean_box( $value, 0, 1000, array( 'px', '%', 'em', 'rem' ) );
	}

endif;

if ( ! function_exists( 'avozova_sanitize_footer_wrapper_margin' ) ) :

	/**
	 * Margin: -1000 to 1000 per side, units px / % / em / rem.
	 *
	 * @param mixed $value Raw value.
	 * @return string
	 */
	function avozova_sanitize_footer_wrapper_margin( $value ) {

		return avozova_footer_wrapper_clean_box( $value, -1000, 1000, array( 'px', '%', 'em', 'rem' ) );
	}

endif;

if ( ! function_exists( 'avozova_sanitize_footer_wrapper_padding' ) ) :

	/**
	 * Padding: 0 to 1000 per side, units px / % / em / rem.
	 *
	 * @param mixed $value Raw value.
	 * @return string
	 */
	function avozova_sanitize_footer_wrapper_padding( $value ) {

		return avozova_footer_wrapper_clean_box( $value, 0, 1000, array( 'px', '%', 'em', 'rem' ) );
	}

endif;

if ( ! function_exists( 'avozova_sanitize_footer_shadow' ) ) :

	/**
	 * Allows only the shadow presets. Anything else becomes none.
	 *
	 * @param mixed $value Raw value.
	 * @return string
	 */
	function avozova_sanitize_footer_shadow( $value ) {

		$allowed = array( 'none', 'soft', 'medium', 'strong' );

		return in_array( $value, $allowed, true ) ? $value : 'none';
	}

endif;


/* =========================================================
 * 3. REGISTER WRAPPER CONTROLS
 *
 * Called from builder.php, after the Footer Builder section
 * is available. Controls stay in the Design tab (the "design"
 * keyword in the ID is what the tabs JS looks for).
 * ========================================================= */

if ( ! function_exists( 'avozova_register_footer_wrapper_controls' ) ) :

	/**
	 * Registers the Footer Wrapper settings and controls.
	 *
	 * @param WP_Customize_Manager $wp_customize Customizer manager.
	 * @param string               $section_id   Section ID of the Footer Builder.
	 */
	function avozova_register_footer_wrapper_controls( $wp_customize, $section_id = 'avozova_footer_builder' ) {


		/* ---------- Background Color (priority 110) ----------
		 *
		 * Empty by default: style.css gives the footer its color.
		 */

		$wp_customize->add_setting(
			'avozova_footer_design_background',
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
					'avozova_footer_design_background',
					array(
						'label'    => __( 'Background Color', 'avozova' ),
						'section'  => $section_id,
						'priority' => 110,
						'default'  => '',
					)
				)
			);

		} elseif ( class_exists( 'WP_Customize_Color_Control' ) ) {

			$wp_customize->add_control(
				new WP_Customize_Color_Control(
					$wp_customize,
					'avozova_footer_design_background',
					array(
						'label'    => __( 'Background Color', 'avozova' ),
						'section'  => $section_id,
						'priority' => 110,
					)
				)
			);
		}


		/* ---------- Border Color (priority 111) ----------
		 *
		 * Empty by default: the theme border token is used.
		 */

		$wp_customize->add_setting(
			'avozova_footer_design_border_color',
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
					'avozova_footer_design_border_color',
					array(
						'label'    => __( 'Border Color', 'avozova' ),
						'section'  => $section_id,
						'priority' => 111,
						'default'  => '',
					)
				)
			);

		} elseif ( class_exists( 'WP_Customize_Color_Control' ) ) {

			$wp_customize->add_control(
				new WP_Customize_Color_Control(
					$wp_customize,
					'avozova_footer_design_border_color',
					array(
						'label'    => __( 'Border Color', 'avozova' ),
						'section'  => $section_id,
						'priority' => 111,
					)
				)
			);
		}


		/* ---------- Border Width, T R B L (priority 114) ----------
		 *
		 * Default: 0 on all sides (the rows already have a border).
		 * Shown after Margin (112) and Padding (113).
		 */

		$wp_customize->add_setting(
			'avozova_footer_design_border_width',
			array(
				'default'           => avozova_footer_wrapper_box_default( '0' ),
				'sanitize_callback' => 'avozova_sanitize_footer_wrapper_border_width',
				'transport'         => 'refresh',
			)
		);

		if ( class_exists( 'Avozova_Dimensions_Control' ) ) {

			$wp_customize->add_control(
				new Avozova_Dimensions_Control(
					$wp_customize,
					'avozova_footer_design_border_width',
					array(
						'label'       => __( 'Border Width', 'avozova' ),
						'section'     => $section_id,
						'priority'    => 114,
						'input_attrs' => array( 'unit' => 'px' ),
					)
				)
			);

		} else {

			$wp_customize->add_control(
				'avozova_footer_design_border_width',
				array(
					'type'     => 'text',
					'section'  => $section_id,
					'label'    => __( 'Border Width (JSON)', 'avozova' ),
					'priority' => 114,
				)
			);
		}


		/* ---------- Border Radius, 4 corners (priority 115) ---------- */

		$wp_customize->add_setting(
			'avozova_footer_design_border_radius',
			array(
				'default'           => avozova_footer_wrapper_box_default( '1' ),
				'sanitize_callback' => 'avozova_sanitize_footer_wrapper_border_radius',
				'transport'         => 'refresh',
			)
		);

		if ( class_exists( 'Avozova_Dimensions_Control' ) ) {

			$wp_customize->add_control(
				new Avozova_Dimensions_Control(
					$wp_customize,
					'avozova_footer_design_border_radius',
					array(
						'label'       => __( 'Border Radius', 'avozova' ),
						'section'     => $section_id,
						'priority'    => 115,
						'input_attrs' => array( 'unit' => 'px' ),
					)
				)
			);

		} else {

			$wp_customize->add_control(
				'avozova_footer_design_border_radius',
				array(
					'type'     => 'text',
					'section'  => $section_id,
					'label'    => __( 'Border Radius (JSON)', 'avozova' ),
					'priority' => 115,
				)
			);
		}


		/* ---------- Margin (112) & Padding (113) ---------- */

		$spacing_fields = array(
			'avozova_footer_design_margin'  => array( __( 'Margin', 'avozova' ), 112, 'avozova_sanitize_footer_wrapper_margin' ),
			'avozova_footer_design_padding' => array( __( 'Padding', 'avozova' ), 113, 'avozova_sanitize_footer_wrapper_padding' ),
		);

		foreach ( $spacing_fields as $field_id => $field ) {

			$wp_customize->add_setting(
				$field_id,
				array(
					'default'           => avozova_footer_wrapper_box_default( '1' ),
					'sanitize_callback' => $field[2],
					'transport'         => 'refresh',
				)
			);

			if ( class_exists( 'Avozova_Dimensions_Control' ) ) {

				$wp_customize->add_control(
					new Avozova_Dimensions_Control(
						$wp_customize,
						$field_id,
						array(
							'label'       => $field[0],
							'section'     => $section_id,
							'priority'    => $field[1],
							'input_attrs' => array( 'unit' => 'px' ),
						)
					)
				);

			} else {

				$wp_customize->add_control(
					$field_id,
					array(
						'type'     => 'text',
						'section'  => $section_id,
						'label'    => $field[0] . ' (JSON)',
						'priority' => $field[1],
					)
				);
			}
		}


		/* ---------- Box Shadow (priority 116) ---------- */

		$wp_customize->add_setting(
			'avozova_footer_design_shadow',
			array(
				'default'           => 'none',
				'sanitize_callback' => 'avozova_sanitize_footer_shadow',
				'transport'         => 'refresh',
			)
		);

		$wp_customize->add_control(
			'avozova_footer_design_shadow',
			array(
				'label'    => __( 'Box Shadow', 'avozova' ),
				'section'  => $section_id,
				'type'     => 'select',
				'priority' => 116,
				'choices'  => array(
					'none'   => __( 'None', 'avozova' ),
					'soft'   => __( 'Soft', 'avozova' ),
					'medium' => __( 'Medium', 'avozova' ),
					'strong' => __( 'Strong', 'avozova' ),
				),
			)
		);
	}

endif;