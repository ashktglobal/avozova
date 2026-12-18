<?php
/**
 * File: inc/shared/avozova-helpers.php
 *
 * Avozova - Shared Customizer Helpers
 *
 * Small functions used by more than one Customizer folder.
 * Add new shared helpers here, never inside a section file.
 *
 * @package Avozova
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}


if ( ! function_exists( 'avozova_add_drawer_field_control' ) ) {

    /**
     * Add one drawer field as a real Customizer control.
     *
     * The control is created in the given section like any other control; the
     * drawer's `drawer_target` option makes avozova-drawer.js move it inside the drawer.
     *
     * $field['control'] decides which reusable control is used:
     *  - radio_2 : Avozova_Radio_2_Control (2 segmented buttons)
     *  - radio_3 : Avozova_Radio_3_Control (3 segmented buttons)
     *  - radio   : Avozova_Radio_Control   (standard radio list, any number of choices)
     *  - select  : core dropdown
     *  - text    : core single line text box (no choices; optional $field['max_length'])
     *
     * If the control class is missing (or $field['control'] is unknown), the field
     * falls back to the core radio control, so the setting never ends up without a
     * control, and the problem is written to the log when WP_DEBUG is on.
     *
     * @param WP_Customize_Manager $wp_customize Customizer manager.
     * @param string               $section      Section ID the control belongs to.
     * @param string               $setting_id   Setting (and control) ID.
     * @param array                $field        label, control, choices (max_length for text).
     * @param int                  $priority     Control priority.
     * @return void
     */
    function avozova_add_drawer_field_control( $wp_customize, $section, $setting_id, $field, $priority ) {

        $type = isset( $field['control'] ) ? (string) $field['control'] : '';

        $args = array(
            'section'  => $section,
            'label'    => isset( $field['label'] ) ? $field['label'] : '',
            'priority' => $priority,
            'choices'  => ( isset( $field['choices'] ) && is_array( $field['choices'] ) ) ? $field['choices'] : array(),
        );

        if ( 'select' === $type ) {
            $args['type'] = 'select';
            $wp_customize->add_control( $setting_id, $args );
            return;
        }

        if ( 'text' === $type ) {
            unset( $args['choices'] );

            $args['type'] = 'text';

            if ( isset( $field['max_length'] ) ) {
                $args['input_attrs'] = array( 'maxlength' => absint( $field['max_length'] ) );
            }

            $wp_customize->add_control( $setting_id, $args );
            return;
        }

        $classes = array(
            'radio_2' => 'Avozova_Radio_2_Control',
            'radio_3' => 'Avozova_Radio_3_Control',
            'radio'   => 'Avozova_Radio_Control',
        );

        if ( isset( $classes[ $type ] ) && class_exists( $classes[ $type ] ) ) {
            $class = $classes[ $type ];
            $wp_customize->add_control( new $class( $wp_customize, $setting_id, $args ) );
            return;
        }

        // Fallback: core radio control, so the setting is never left without a control.
        if ( defined( 'WP_DEBUG' ) && WP_DEBUG ) {
            error_log( sprintf( 'Avozova: no control class for drawer field "%1$s" (control type "%2$s"). Using the core radio control.', $setting_id, $type ) ); // phpcs:ignore WordPress.PHP.DevelopmentFunctions.error_log_error_log -- debug only.
        }

        $args['type'] = 'radio';
        $wp_customize->add_control( $setting_id, $args );
    }
}


if ( ! function_exists( 'avozova_get_breakpoints' ) ) {

    /**
     * Shared responsive breakpoints (desktop-first).
     *
     * Every responsive feature (colors, device visibility, ...) must read its
     * breakpoints from here, so they can never drift apart.
     *
     * - tablet : widest screen (px) that still counts as Tablet.
     * - mobile : widest screen (px) that still counts as Mobile.
     *
     * Result:
     *   Desktop : (tablet + 1)px and above
     *   Tablet  : (mobile + 1)px up to tablet px
     *   Mobile  : mobile px and below
     *
     * Mobile is 575px on purpose: the Customizer's Tablet preview is 6in (576px)
     * wide and its Mobile preview is 320px wide.
     *
     * Child themes and plugins can change them with the 'avozova_breakpoints' filter.
     *
     * @return array { tablet: int, mobile: int }
     */
    function avozova_get_breakpoints() {

        $defaults = array(
            'tablet' => 1024,
            'mobile' => 575,
        );

        $breakpoints = apply_filters( 'avozova_breakpoints', $defaults );

        // A filter must return an array; anything else falls back to the defaults.
        if ( ! is_array( $breakpoints ) ) {
            return $defaults;
        }

        $tablet = isset( $breakpoints['tablet'] ) ? absint( $breakpoints['tablet'] ) : 0;
        $mobile = isset( $breakpoints['mobile'] ) ? absint( $breakpoints['mobile'] ) : 0;

        // Invalid values (zero, or mobile not smaller than tablet): use defaults.
        if ( $mobile < 1 || $tablet <= $mobile ) {
            return $defaults;
        }

        return array(
            'tablet' => $tablet,
            'mobile' => $mobile,
        );
    }
}


if ( ! function_exists( 'avozova_get_device_definitions' ) ) {

    /**
     * Shared device list: Desktop, Tablet, Mobile with their Customizer icon and label.
     *
     * Used by every control that shows device buttons, so they always list the same
     * devices in the same order:
     *  - Responsive switcher  : inc/customizer/controls/avozova-responsive.php
     *  - Visibility control   : inc/customizer/controls/avozova-visibility.php
     *
     * Where each device starts and ends on the front end: avozova_get_breakpoints().
     *
     * @return array device key => array( icon: dashicon class, label: string )
     */
    function avozova_get_device_definitions() {

        return array(

            'desktop' => array(
                'icon'  => 'dashicons-desktop',
                'label' => __( 'Desktop View', 'avozova' ),
            ),

            'tablet' => array(
                'icon'  => 'dashicons-tablet',
                'label' => __( 'Tablet View', 'avozova' ),
            ),

            'mobile' => array(
                'icon'  => 'dashicons-smartphone',
                'label' => __( 'Mobile View', 'avozova' ),
            ),

        );
    }
}


if ( ! function_exists( 'avozova_add_responsive_color_settings' ) ) {

    /**
     * Register the Tablet and Mobile settings of a Responsive color.
     *
     * The Desktop setting ($setting_id) is registered by the caller as usual.
     * This adds "<setting id>_tablet" and "<setting id>_mobile". Their default is
     * empty, which means "inherit from the larger device".
     *
     * Pass the SAME sanitize callback as the Desktop setting, so all three
     * devices accept the same values. For the Gradient box of a responsive
     * Color control, register its "<gradient id>_tablet" / "_mobile"
     * settings with this helper too and pass 'avozova_sanitize_gradient'.
     *
     * Call it BEFORE creating the control that uses these settings.
     *
     * @param WP_Customize_Manager $wp_customize      Customizer manager.
     * @param string               $setting_id        Desktop setting ID.
     * @param callable|string      $sanitize_callback Sanitizer for Tablet and Mobile.
     * @return void
     */
    function avozova_add_responsive_color_settings(
        $wp_customize,
        $setting_id,
        $sanitize_callback = 'sanitize_hex_color'
    ) {

        foreach ( array( 'tablet', 'mobile' ) as $device ) {

            $wp_customize->add_setting(
                $setting_id . '_' . $device,
                array(
                    'default'           => '',
                    'sanitize_callback' => $sanitize_callback,
                    'transport'         => 'refresh',
                )
            );
        }
    }
}


if ( ! function_exists( 'avozova_get_global_palette_colors' ) ) {

    /**
     * The Global Palette colors (Global > Colors), as clean hex colors.
     *
     * The swatches of the Color popup and the Gradient box popup read them
     * from here, so both always show the same palette.
     *
     * When avozova_global_palette is not saved yet, the default palette
     * (the Avozova preset from avozova_get_palette_presets()) is used.
     *
     * @return array List of hex colors.
     */
    function avozova_get_global_palette_colors() {

        $colors = json_decode(
            (string) get_theme_mod( 'avozova_global_palette', '' ),
            true
        );

        if ( ! is_array( $colors ) && function_exists( 'avozova_get_palette_presets' ) ) {

            $presets = avozova_get_palette_presets();

            $colors = isset( $presets['avozova']['colors'] )
                ? $presets['avozova']['colors']
                : array();
        }

        if ( ! is_array( $colors ) ) {
            return array();
        }

        $clean = array();

        foreach ( $colors as $color ) {

            $hex = is_string( $color ) ? sanitize_hex_color( $color ) : '';

            if ( $hex ) {
                $clean[] = $hex;
            }
        }

        return $clean;
    }
}


if ( ! function_exists( 'avozova_get_color_input_value' ) ) {

    /**
     * Value for an <input type="color">, which accepts #rrggbb only.
     *
     * #rgb is expanded to #rrggbb. Anything else (empty, a gradient, a
     * CSS variable) gives #000000, because the input cannot show it.
     * The input then only shows a starting color; nothing is saved.
     *
     * Used by the Color control popup and the Gradient box popup.
     * The JS files use the same rule (avozovaPickerValue / gradientPickerValue).
     *
     * @param mixed $color Color value.
     * @return string #rrggbb.
     */
    function avozova_get_color_input_value( $color ) {

        $color = is_string( $color ) ? trim( $color ) : '';

        if ( preg_match( '/^#([0-9a-f])([0-9a-f])([0-9a-f])$/i', $color, $m ) ) {
            $color = '#' . $m[1] . $m[1] . $m[2] . $m[2] . $m[3] . $m[3];
        }

        return preg_match( '/^#[0-9a-f]{6}$/i', $color )
            ? $color
            : '#000000';
    }
}


if ( ! function_exists( 'avozova_parse_gradient' ) ) {

    /**
     * Read a gradient value of the Gradient box (Color control row).
     *
     * The only accepted format (the one avozova-gradient.js writes):
     *   linear-gradient(90deg, #aabbcc 0%, #ddeeff 100%)
     *   radial-gradient(circle, #aabbcc 0%, #ddeeff 100%)
     *
     * Keep this pattern in step with GRADIENT_RE in
     * assets/js/customizer/controls/avozova-gradient.js.
     *
     * Used by:
     *  - avozova_sanitize_gradient() (avozova-sanitize.php)
     *  - Dynamic CSS that prints a gradient setting
     *
     * @param mixed $value Saved or submitted value.
     * @return array|null { type: linear|radial, angle: int, stops: array of { color, position } },
     *                    or null when the value is not a gradient in this format.
     */
    function avozova_parse_gradient( $value ) {

        if ( ! is_string( $value ) ) {
            return null;
        }

        $pattern = '/^(?:linear-gradient\(\s*(\d{1,3})deg|radial-gradient\(\s*circle)'
            . '\s*,\s*(#(?:[0-9a-f]{3}){1,2})\s+(\d{1,3})%'
            . '\s*,\s*(#(?:[0-9a-f]{3}){1,2})\s+(\d{1,3})%'
            . '\s*\)$/i';

        if ( ! preg_match( $pattern, trim( $value ), $m ) ) {
            return null;
        }

        $color_one = sanitize_hex_color( $m[2] );
        $color_two = sanitize_hex_color( $m[4] );

        if ( ! $color_one || ! $color_two ) {
            return null;
        }

        // Group 1 (the angle) is empty for a radial gradient.
        $is_linear = '' !== $m[1];

        return array(
            'type'  => $is_linear ? 'linear' : 'radial',
            'angle' => $is_linear ? min( 360, absint( $m[1] ) ) : 90,
            'stops' => array(
                array(
                    'color'    => $color_one,
                    'position' => min( 100, absint( $m[3] ) ),
                ),
                array(
                    'color'    => $color_two,
                    'position' => min( 100, absint( $m[5] ) ),
                ),
            ),
        );
    }
}


if ( ! function_exists( 'avozova_build_gradient' ) ) {

    /**
     * Write a parsed gradient (from avozova_parse_gradient()) back as CSS.
     *
     * The result is in the same format avozova-gradient.js writes, so a parsed
     * and rebuilt value is always clean and the same for equal gradients.
     *
     * @param array $gradient { type, angle, stops: array of { color, position } }.
     * @return string CSS gradient, or '' when $gradient is not usable.
     */
    function avozova_build_gradient( $gradient ) {

        if (
            ! is_array( $gradient ) ||
            empty( $gradient['stops'] ) ||
            ! is_array( $gradient['stops'] )
        ) {
            return '';
        }

        $stops = array();

        foreach ( $gradient['stops'] as $stop ) {

            $color = isset( $stop['color'] ) ? sanitize_hex_color( $stop['color'] ) : '';

            if ( ! $color ) {
                return '';
            }

            $position = isset( $stop['position'] ) ? min( 100, absint( $stop['position'] ) ) : 0;

            $stops[] = $color . ' ' . $position . '%';
        }

        $stops = implode( ', ', $stops );

        if ( isset( $gradient['type'] ) && 'radial' === $gradient['type'] ) {
            return 'radial-gradient(circle, ' . $stops . ')';
        }

        $angle = isset( $gradient['angle'] ) ? min( 360, absint( $gradient['angle'] ) ) : 90;

        return 'linear-gradient(' . $angle . 'deg, ' . $stops . ')';
    }
}


if ( ! function_exists( 'avozova_get_gradient_presets' ) ) {

    /**
     * Ready-made gradients for the Gradient box popup.
     *
     * Twelve fixed gradients of their own, shown as two rows of six:
     *   Row 1  vivid
     *   Row 2  soft (light backgrounds) and dark
     * They are not the Global Palette presets (those belong to the Color
     * popup). All Linear 135deg, two stops at 0% and 100%, so every
     * preset fills the popup fields and can be fine-tuned there.
     *
     * Values are built with avozova_build_gradient(), so they always
     * match the one format the sanitizer and the JS accept.
     *
     * @return array Preset key => array( label: string, value: gradient string ).
     */
    function avozova_get_gradient_presets() {

        $list = array(
            // Row 1: vivid.
            'sunset'   => array( __( 'Sunset', 'avozova' ),   '#ff7e5f', '#feb47b' ),
            'rose'     => array( __( 'Rose', 'avozova' ),     '#f857a6', '#ff5858' ),
            'purple'   => array( __( 'Purple', 'avozova' ),   '#7f00ff', '#e100ff' ),
            'royal'    => array( __( 'Royal', 'avozova' ),    '#4776e6', '#8e54e9' ),
            'ocean'    => array( __( 'Ocean', 'avozova' ),    '#2193b0', '#6dd5ed' ),
            'emerald'  => array( __( 'Emerald', 'avozova' ),  '#11998e', '#38ef7d' ),

            // Row 2: soft and dark.
            'peach'    => array( __( 'Peach', 'avozova' ),    '#ffecd2', '#fcb69f' ),
            'lavender' => array( __( 'Lavender', 'avozova' ), '#e0c3fc', '#8ec5fc' ),
            'mint'     => array( __( 'Mint', 'avozova' ),     '#d4fc79', '#96e6a1' ),
            'sky'      => array( __( 'Sky', 'avozova' ),      '#a1c4fd', '#c2e9fb' ),
            'graphite' => array( __( 'Graphite', 'avozova' ), '#232526', '#414345' ),
            'midnight' => array( __( 'Midnight', 'avozova' ), '#0f2027', '#2c5364' ),
        );

        $presets = array();

        foreach ( $list as $key => $preset ) {

            $value = avozova_build_gradient(
                array(
                    'type'  => 'linear',
                    'angle' => 135,
                    'stops' => array(
                        array(
                            'color'    => $preset[1],
                            'position' => 0,
                        ),
                        array(
                            'color'    => $preset[2],
                            'position' => 100,
                        ),
                    ),
                )
            );

            if ( '' === $value ) {
                continue;
            }

            $presets[ $key ] = array(
                'label' => $preset[0],
                'value' => $value,
            );
        }

        return $presets;
    }
}


if ( ! function_exists( 'avozova_dimensions_css' ) ) {

	/**
	 * Turn one Dimensions control value into CSS declarations.
	 *
	 * The control saves ONE flat JSON string:
	 * {"top":"","right":"","bottom":"","left":"","unit":"px","linked":"1"}
	 *
	 * Per side declarations are printed (never a shorthand), because an EMPTY
	 * side means "no value": that side is skipped so the CSS file default keeps
	 * working. A typed 0 is a real value and is printed as 0 (no unit).
	 *
	 * border-radius maps the four boxes clockwise from the top left corner
	 * (T = top left, R = top right, B = bottom right, L = bottom left).
	 *
	 * border-width also prints the matching border-<side>-style:solid, because a
	 * width alone is invisible when the element has no border yet. Only the sides
	 * that got a width are touched, so an existing border stays as it is.
	 *
	 * Usage:
	 * $css .= '.selector{' . avozova_dimensions_css( 'padding', get_theme_mod( $id, $default ) ) . '}';
	 *
	 * @param string $property margin | padding | border-width | border-radius.
	 * @param mixed  $value    Saved setting value (JSON string or array).
	 * @return string CSS declarations, or '' when nothing is set.
	 */
	function avozova_dimensions_css( $property, $value ) {

		$map = array(

			'margin' => array(
				'top'    => 'margin-top',
				'right'  => 'margin-right',
				'bottom' => 'margin-bottom',
				'left'   => 'margin-left',
			),

			'padding' => array(
				'top'    => 'padding-top',
				'right'  => 'padding-right',
				'bottom' => 'padding-bottom',
				'left'   => 'padding-left',
			),

			'border-width' => array(
				'top'    => 'border-top-width',
				'right'  => 'border-right-width',
				'bottom' => 'border-bottom-width',
				'left'   => 'border-left-width',
			),

			'border-radius' => array(
				'top'    => 'border-top-left-radius',
				'right'  => 'border-top-right-radius',
				'bottom' => 'border-bottom-right-radius',
				'left'   => 'border-bottom-left-radius',
			),
		);

		$property = (string) $property;

		if ( ! isset( $map[ $property ] ) ) {
			return '';
		}

		// The control saves a JSON string; an array is accepted too.
		if ( is_string( $value ) && '' !== $value ) {
			$decoded = json_decode( $value, true );
			$value   = is_array( $decoded ) ? $decoded : array();
		}

		if ( ! is_array( $value ) ) {
			return '';
		}

		$allowed_units = array( 'px', '%', 'em', 'rem' );
		$unit          = 'px';

		if (
			isset( $value['unit'] ) &&
			is_scalar( $value['unit'] ) &&
			in_array( (string) $value['unit'], $allowed_units, true )
		) {
			$unit = (string) $value['unit'];
		}

		$css = '';

		foreach ( $map[ $property ] as $side => $css_property ) {

			if ( ! isset( $value[ $side ] ) || ! is_scalar( $value[ $side ] ) ) {
				continue;
			}

			$side_val = trim( (string) $value[ $side ] );

			// Empty side = no value: the CSS file default stays in effect.
			if ( '' === $side_val || ! is_numeric( $side_val ) ) {
				continue;
			}

			// %F is not locale aware (never "1,5"). 1.500000 -> 1.5, 20.000000 -> 20.
			$number = rtrim( rtrim( sprintf( '%F', (float) $side_val ), '0' ), '.' );

			// A plain 0 needs no unit.
			$css .= $css_property . ':' . $number . ( '0' === $number ? '' : $unit ) . ';';

			if ( 'border-width' === $property ) {
				$css .= 'border-' . $side . '-style:solid;';
			}
		}

		return $css;
	}
}