<?php
/**
 * File: inc/customizer/global/button-options.php
 *
 * Avozova Theme Customizer - Button Options UI
 *
 * @package Avozova
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}


/**
 * =========================================================
 * 1. SHARED DATA, HELPERS AND SANITIZATION
 * =========================================================
 *
 * Defaults, presets and dimension handling live ONLY here.
 * The dynamic CSS file and the live-preview loader read them
 * from here, so values can never go out of step.
 */

if ( ! function_exists( 'avozova_get_button_defaults' ) ) {

	/**
	 * Default values (setting id => default).
	 *
	 * @return array
	 */
	function avozova_get_button_defaults() {

		return array(
			'avozova_button_preset'                  => 'preset-1',
			'avozova_primary_btn_text_color'         => '#ffffff',
			'avozova_primary_btn_text_hover_color'   => '#ffffff',
			'avozova_primary_btn_bg_color'           => '#0073aa',
			'avozova_primary_btn_bg_hover_color'     => '#005177',
			'avozova_primary_btn_border_color'       => '#0073aa',
			'avozova_primary_btn_border_hover_color' => '#005177',
		);
	}
}

if ( ! function_exists( 'avozova_get_button_presets' ) ) {

	/**
	 * Button presets (key => label).
	 *
	 * @return array
	 */
	function avozova_get_button_presets() {

		return array(
			'preset-1' => __( 'Solid Rectangular', 'avozova' ),
			'preset-2' => __( 'Solid Rounded', 'avozova' ),
			'preset-3' => __( 'Solid Pill', 'avozova' ),
			'preset-4' => __( 'Outline Rectangular', 'avozova' ),
			'preset-5' => __( 'Outline Rounded', 'avozova' ),
			'preset-6' => __( 'Outline Pill', 'avozova' ),
		);
	}
}

if ( ! function_exists( 'avozova_sanitize_button_preset' ) ) {

	/**
	 * Only a key from avozova_get_button_presets() is accepted.
	 *
	 * @param mixed $value Submitted value.
	 * @return string
	 */
	function avozova_sanitize_button_preset( $value ) {

		$value = is_string( $value ) ? sanitize_key( $value ) : '';

		return array_key_exists( $value, avozova_get_button_presets() )
			? $value
			: 'preset-1';
	}
}

if ( ! function_exists( 'avozova_sanitize_button_tab' ) ) {

	/**
	 * Only 'primary' or 'secondary' (GENERAL / DESIGN) is accepted.
	 *
	 * @param mixed $value Submitted value.
	 * @return string
	 */
	function avozova_sanitize_button_tab( $value ) {

		return in_array( $value, array( 'primary', 'secondary' ), true )
			? $value
			: 'primary';
	}
}

if ( ! function_exists( 'avozova_button_dimension_to_css' ) ) {

	/**
	 * Convert a Dimensions control value into a safe CSS shorthand.
	 *
	 * Accepts: JSON object {"top":..,"right":..,"bottom":..,"left":..,"unit":..},
	 * "10,20,10,20", "10px 20px", or a single "10".
	 * Unitless numbers become px. Returns '' for empty or invalid input,
	 * so nothing unsafe ever reaches the stylesheet.
	 *
	 * @param mixed $value          Stored value.
	 * @param bool  $allow_negative Allow negative numbers (margin).
	 * @return string
	 */
	function avozova_button_dimension_to_css( $value, $allow_negative = false ) {

		if ( is_string( $value ) ) {

			$value = trim( $value );

			if ( '' === $value ) {
				return '';
			}

			if ( in_array( $value[0], array( '{', '[' ), true ) ) {

				$decoded = json_decode( $value, true );

				if ( ! is_array( $decoded ) ) {
					return '';
				}

				$value = $decoded;
			}
		}

		$unit = 'px';

		if ( is_array( $value ) ) {

			if (
				isset( $value['unit'] ) &&
				in_array( $value['unit'], array( 'px', 'em', 'rem', '%' ), true )
			) {
				$unit = $value['unit'];
			}

			if (
				isset( $value['top'] ) || isset( $value['right'] ) ||
				isset( $value['bottom'] ) || isset( $value['left'] )
			) {
				$parts = array(
					isset( $value['top'] ) ? $value['top'] : '',
					isset( $value['right'] ) ? $value['right'] : '',
					isset( $value['bottom'] ) ? $value['bottom'] : '',
					isset( $value['left'] ) ? $value['left'] : '',
				);
			} else {
				$parts = array_values( $value );
			}

		} elseif ( is_scalar( $value ) ) {

			$parts = preg_split( '/[\s,]+/', (string) $value, -1, PREG_SPLIT_NO_EMPTY );

		} else {

			return '';
		}

		if ( empty( $parts ) || count( $parts ) > 4 ) {
			return '';
		}

		$regex = $allow_negative
			? '/^(-?\d+(?:\.\d+)?)(px|em|rem|%)?$/'
			: '/^(\d+(?:\.\d+)?)(px|em|rem|%)?$/';

		$out = array();
		$has = false;

		foreach ( $parts as $part ) {

			$part = is_scalar( $part ) ? trim( (string) $part ) : '';

			if ( '' === $part ) {
				$out[] = '0';
				continue;
			}

			if ( ! preg_match( $regex, $part, $m ) ) {
				return '';
			}

			$has   = true;
			$u     = ( isset( $m[2] ) && '' !== $m[2] ) ? $m[2] : $unit;
			$out[] = ( 0.0 === (float) $m[1] ) ? '0' : $m[1] . $u;
		}

		return $has ? implode( ' ', $out ) : '';
	}
}

if ( ! function_exists( 'avozova_sanitize_button_dimension' ) ) {

	/**
	 * Sanitize a Dimensions value. The stored format is preserved
	 * (JSON stays JSON, text stays text), only unsafe data is removed.
	 *
	 * @param mixed $value Submitted value.
	 * @return string
	 */
	function avozova_sanitize_button_dimension( $value ) {

		if ( ! is_string( $value ) ) {
			return '';
		}

		$value = trim( $value );

		if ( '' === $value ) {
			return '';
		}

		if ( '{' === $value[0] ) {

			$decoded = json_decode( $value, true );

			if ( ! is_array( $decoded ) ) {
				return '';
			}

			$clean = array();

			foreach ( $decoded as $key => $val ) {

				$key = preg_replace( '/[^A-Za-z0-9_\-]/', '', (string) $key );

				if ( '' === $key ) {
					continue;
				}

				if ( in_array( $key, array( 'top', 'right', 'bottom', 'left' ), true ) ) {

					$val         = is_scalar( $val ) ? trim( (string) $val ) : '';
					$clean[ $key ] = preg_match( '/^-?\d*\.?\d+$/', $val ) ? $val : '';

				} elseif ( is_bool( $val ) || is_int( $val ) || is_float( $val ) ) {

					$clean[ $key ] = $val;

				} elseif ( is_string( $val ) ) {

					$clean[ $key ] = sanitize_text_field( $val );
				}
			}

			return wp_json_encode( $clean );
		}

		$value = sanitize_text_field( $value );

		return '' !== avozova_button_dimension_to_css( $value, true ) ? $value : '';
	}
}


/**
 * =========================================================
 * 2. BUTTON PRESETS CONTROL
 * =========================================================
 */

if ( class_exists( 'WP_Customize_Control' ) && ! class_exists( 'Avozova_Button_Presets_Control' ) ) {

	class Avozova_Button_Presets_Control extends WP_Customize_Control {

		public $type = 'avozova_button_presets';

		public function render_content() {

			$defaults    = avozova_get_button_defaults();
			$default_val = isset( $this->setting->default )
				? $this->setting->default
				: $defaults['avozova_button_preset'];

			$current_val = $this->value();
			?>

			<span class="customize-control-title">

				<?php echo esc_html( $this->label ); ?>

				<span class="avozova-reset-action">

					<span
						class="dashicons dashicons-image-rotate avozova-reset-btn"
						data-default="<?php echo esc_attr( $default_val ); ?>"
						title="<?php esc_attr_e( 'Reset to default', 'avozova' ); ?>"
					></span>

				</span>

			</span>

			<?php if ( ! empty( $this->description ) ) : ?>

				<span class="description customize-control-description">
					<?php echo wp_kses_post( $this->description ); ?>
				</span>

			<?php endif; ?>


			<div class="avozova-button-presets-grid">

				<?php

				foreach ( avozova_get_button_presets() as $key => $label ) {

					$active = ( $current_val === $key ) ? 'active' : '';

					echo '<div class="avozova-preset-item ' . esc_attr( $active ) . '" data-preset="' . esc_attr( $key ) . '" title="' . esc_attr( $label ) . '">';

					echo '<span class="avozova-sample-btn ' . esc_attr( $key ) . '">' . esc_html__( 'Button', 'avozova' ) . '</span>';

					echo '</div>';
				}

				?>

			</div>


			<input
				type="hidden"
				<?php $this->link(); ?>
				value="<?php echo esc_attr( $current_val ); ?>"
			/>

			<?php
		}
	}
}


/**
 * =========================================================
 * 3. REGISTER BUTTON OPTIONS
 * =========================================================
 */

if ( ! function_exists( 'avozova_register_button_options' ) ) {

	function avozova_register_button_options( $wp_customize ) {

		$defaults = avozova_get_button_defaults();

		/* ---------------------------------------------------------
		 * BUTTONS SECTION
		 * --------------------------------------------------------- */

		$wp_customize->add_section(
			'avozova_buttons_section',
			array(
				'title'    => __( 'Buttons', 'avozova' ),
				'panel'    => 'avozova_global_panel',
				'priority' => 40,
			)
		);


		/* ---------------------------------------------------------
		 * 1. GENERAL / DESIGN TABS
		 *
		 * Tab keys ('primary' / 'secondary') must stay the same, the
		 * tabs JS (getControlTab) decides by exact control IDs which
		 * control shows in which tab. Do not rename the IDs below.
		 * --------------------------------------------------------- */

		$wp_customize->add_setting(
			'avozova_button_active_tab',
			array(
				'default'           => 'primary',
				'sanitize_callback' => 'avozova_sanitize_button_tab',
				'transport'         => 'postMessage',
			)
		);

		if ( class_exists( 'Avozova_Tabs_Control' ) ) {

			$wp_customize->add_control(
				new Avozova_Tabs_Control(
					$wp_customize,
					'avozova_button_active_tab',
					array(
						'section'  => 'avozova_buttons_section',
						'priority' => 10,
						'tabs'     => array(
							'primary'   => __( 'GENERAL', 'avozova' ),
							'secondary' => __( 'DESIGN', 'avozova' ),
						),
					)
				)
			);
		}


		/* ---------------------------------------------------------
		 * 2. BUTTON PRESETS (Priority 15)
		 * --------------------------------------------------------- */

		$wp_customize->add_setting(
			'avozova_button_preset',
			array(
				'default'           => $defaults['avozova_button_preset'],
				'sanitize_callback' => 'avozova_sanitize_button_preset',
				'transport'         => 'postMessage',
			)
		);

		if ( class_exists( 'Avozova_Button_Presets_Control' ) ) {

			$wp_customize->add_control(
				new Avozova_Button_Presets_Control(
					$wp_customize,
					'avozova_button_preset',
					array(
						'label'    => __( 'Button Presets', 'avozova' ),
						'section'  => 'avozova_buttons_section',
						'priority' => 15,
					)
				)
			);
		}


		/* ---------------------------------------------------------
		 * 3-5. COLORS (Priority 20 to 35)
		 * Order: Background Color → Border Color → Text Color
		 * (each with its hover setting)
		 * --------------------------------------------------------- */

		$colors = array(
			array(
				'id'       => 'avozova_primary_btn_bg_color',
				'hover'    => 'avozova_primary_btn_bg_hover_color',
				'label'    => __( 'Background Color', 'avozova' ),
				'priority' => 20,
			),
			array(
				'id'       => 'avozova_primary_btn_border_color',
				'hover'    => 'avozova_primary_btn_border_hover_color',
				'label'    => __( 'Border Color', 'avozova' ),
				'priority' => 30,
			),
			array(
				'id'       => 'avozova_primary_btn_text_color',
				'hover'    => 'avozova_primary_btn_text_hover_color',
				'label'    => __( 'Text Color', 'avozova' ),
				'priority' => 35,
			),
		);

		foreach ( $colors as $color ) {

			foreach ( array( $color['id'], $color['hover'] ) as $setting_id ) {

				$wp_customize->add_setting(
					$setting_id,
					array(
						'default'           => $defaults[ $setting_id ],
						'sanitize_callback' => 'sanitize_hex_color',
						'transport'         => 'postMessage',
					)
				);
			}

			if ( class_exists( 'Avozova_Color_Control' ) ) {

				$wp_customize->add_control(
					new Avozova_Color_Control(
						$wp_customize,
						$color['id'],
						array(
							'label'         => $color['label'],
							'section'       => 'avozova_buttons_section',
							'priority'      => $color['priority'],
							'default'       => $defaults[ $color['id'] ],
							'setting_hover' => $color['hover'],
						)
					)
				);
			}
		}


		/* ---------------------------------------------------------
		 * 6-9. BOX MODEL (Priority 40 to 50)
		 * Order: Margin → Padding → Border Width → Border Radius
		 * --------------------------------------------------------- */

		$dimensions = array(
			array( 'avozova_primary_btn_margin',        __( 'Margin', 'avozova' ),        40 ),
			array( 'avozova_primary_btn_padding',       __( 'Padding', 'avozova' ),       42 ),
			array( 'avozova_primary_btn_border_width',  __( 'Border Width', 'avozova' ),  45 ),
			array( 'avozova_primary_btn_border_radius', __( 'Border Radius', 'avozova' ), 50 ),
		);

		foreach ( $dimensions as $dim ) {

			$wp_customize->add_setting(
				$dim[0],
				array(
					'default'           => '',
					'sanitize_callback' => 'avozova_sanitize_button_dimension',
					'transport'         => 'postMessage',
				)
			);

			if ( class_exists( 'Avozova_Dimensions_Control' ) ) {

				$wp_customize->add_control(
					new Avozova_Dimensions_Control(
						$wp_customize,
						$dim[0],
						array(
							'label'       => $dim[1],
							'section'     => 'avozova_buttons_section',
							'priority'    => $dim[2],
							'input_attrs' => array(
								'unit' => 'px',
							),
						)
					)
				);
			}
		}
	}
}

add_action( 'customize_register', 'avozova_register_button_options' );