<?php
/**
 * File: inc/shared/avozova-sanitize.php
 *
 * Avozova - Shared Customizer Sanitizers
 *
 * Sanitizers used by more than one Customizer folder.
 * Add new shared sanitizers here, never inside a section file.
 *
 * @package Avozova
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}


if ( ! function_exists( 'avozova_get_choice_sanitizer' ) ) {

    /**
     * Allow-list sanitizer for choice based settings (radio, select, cards).
     *
     * Usage:
     * 'sanitize_callback' => avozova_get_choice_sanitizer( $choices, $default ),
     *
     * @param array  $choices Allowed choices (the array KEYS are the allowed values).
     * @param string $default Value used when the submitted value is not allowed.
     * @return callable
     */
    function avozova_get_choice_sanitizer( $choices, $default ) {

        // A wrong $choices type must never break the Customizer: nothing is allowed then.
        $choices = is_array( $choices ) ? $choices : array();

        return function ( $value ) use ( $choices, $default ) {

            // Arrays/objects can never be a valid single choice.
            if ( ! is_scalar( $value ) ) {
                return $default;
            }

            $value = (string) $value;

            return array_key_exists( $value, $choices ) ? $value : $default;
        };
    }
}


if ( ! function_exists( 'avozova_get_text_sanitizer' ) ) {

    /**
     * Sanitizer for a short single line text setting (for example a button label).
     *
     * Tags and line breaks are removed, the text is trimmed and cut to
     * $max_length characters. An empty result gives $default, so a label can
     * never end up empty.
     *
     * Usage:
     * 'sanitize_callback' => avozova_get_text_sanitizer( 'Read Article', 40 ),
     *
     * @param string $default    Value used when the submitted text is empty or not text.
     * @param int    $max_length Longest allowed text, in characters.
     * @return callable
     */
    function avozova_get_text_sanitizer( $default, $max_length = 60 ) {

        $max_length = max( 1, absint( $max_length ) );

        return function ( $value ) use ( $default, $max_length ) {

            // Arrays/objects can never be a valid text.
            if ( ! is_scalar( $value ) ) {
                return $default;
            }

            $text = trim( sanitize_text_field( (string) $value ) );

            if ( '' === $text ) {
                return $default;
            }

            return function_exists( 'mb_substr' ) ? mb_substr( $text, 0, $max_length ) : substr( $text, 0, $max_length );
        };
    }
}


if ( ! function_exists( 'avozova_get_number_sanitizer' ) ) {

    /**
     * Sanitizer for number settings with a minimum and a maximum.
     *
     * The value is kept as a string (for example "1.5"), the same way the
     * Slider control saves it. A value that is not a number gives $default,
     * a number outside the range is moved to the nearest limit.
     *
     * The number is written without locale influence (never "1,5"), also on PHP 7.4.
     *
     * Usage:
     * 'sanitize_callback' => avozova_get_number_sanitizer( 0, 5, '1.5' ),
     *
     * @param float        $min     Smallest allowed number.
     * @param float        $max     Largest allowed number.
     * @param string|float $default Value used when the submitted value is not a number.
     * @return callable
     */
    function avozova_get_number_sanitizer( $min, $max, $default ) {

        return function ( $value ) use ( $min, $max, $default ) {

            if ( ! is_scalar( $value ) || ! is_numeric( $value ) ) {
                return (string) $default;
            }

            $number = max( $min, min( $max, (float) $value ) );

            // %F is not locale aware. Trailing zeros and a trailing dot are removed: 1.500000 -> 1.5, 20.000000 -> 20.
            return rtrim( rtrim( sprintf( '%F', $number ), '0' ), '.' );
        };
    }
}


if ( ! function_exists( 'avozova_sanitize_checkbox' ) ) {

    /**
     * Sanitizer for checkbox and toggle settings.
     *
     * Returns '1' for a checked value and '0' for everything else.
     *
     * Usage:
     * 'sanitize_callback' => 'avozova_sanitize_checkbox',
     *
     * @param mixed $checked Submitted value.
     * @return string '1' or '0'.
     */
    function avozova_sanitize_checkbox( $checked ) {

        return (
            true === $checked ||
            1 === $checked ||
            '1' === $checked ||
            'true' === $checked ||
            'on' === $checked
        ) ? '1' : '0';
    }
}


if ( ! function_exists( 'avozova_get_order_sanitizer' ) ) {

    /**
     * Sanitizer for drag and drop order settings (comma separated item keys).
     *
     * Keeps only allowed keys, removes duplicates, and appends any missing key
     * at the end in its default order, so no item can ever get lost.
     *
     * Usage:
     * 'sanitize_callback' => avozova_get_order_sanitizer( array( 'title', 'excerpt' ) ),
     *
     * @param array $allowed_keys Allowed item keys, in default order.
     * @return callable
     */
    function avozova_get_order_sanitizer( $allowed_keys ) {

        $allowed_keys = is_array( $allowed_keys ) ? array_values( $allowed_keys ) : array();

        return function ( $value ) use ( $allowed_keys ) {

            // Accept a comma separated string or an array of keys.
            $keys = is_array( $value ) ? $value : explode( ',', is_scalar( $value ) ? (string) $value : '' );

            // Trim scalar items, drop anything else (nested arrays, objects).
            $keys = array_map(
                function ( $key ) {
                    return is_scalar( $key ) ? trim( (string) $key ) : '';
                },
                $keys
            );

            $keys = array_values( array_unique( array_intersect( $keys, $allowed_keys ) ) );

            foreach ( $allowed_keys as $key ) {
                if ( ! in_array( $key, $keys, true ) ) {
                    $keys[] = $key;
                }
            }

            return implode( ',', $keys );
        };
    }
}


if ( ! function_exists( 'avozova_sanitize_device_list' ) ) {

    /**
     * Sanitizer for device list settings (comma separated device keys).
     *
     * Used by the Multi-Select device visibility control (Avozova_Device_Multi_Control),
     * for example the Site Title, Tagline and Logo visibility settings. Keeps only
     * desktop, tablet and mobile (any letter case), removes duplicates, and always
     * saves them in the same order (desktop, tablet, mobile) so equal selections
     * give equal values.
     *
     * An EMPTY value is valid and stays empty: it means "no device selected",
     * so it must never be replaced with a default device.
     *
     * Usage:
     * 'sanitize_callback' => 'avozova_sanitize_device_list',
     *
     * @param mixed $value Submitted value (comma separated string or array).
     * @return string
     */
    function avozova_sanitize_device_list( $value ) {

        $allowed = array( 'desktop', 'tablet', 'mobile' );

        $devices = is_array( $value ) ? $value : explode( ',', is_scalar( $value ) ? (string) $value : '' );

        $devices = array_map(
            function ( $device ) {
                return is_scalar( $device ) ? strtolower( trim( (string) $device ) ) : '';
            },
            $devices
        );

        // Intersecting in this direction keeps the canonical $allowed order.
        $devices = array_values( array_intersect( $allowed, $devices ) );

        return implode( ',', $devices );
    }
}


if ( ! function_exists( 'avozova_sanitize_color_val' ) ) {

    /**
     * Sanitizer for a color value that may be a hex color, a CSS variable
     * reference (var(--token) or var(--token, #hex)) or a palette key.
     *
     * Moved here from functions.php so every shared sanitizer lives in one file.
     *
     * Usage:
     * 'sanitize_callback' => 'avozova_sanitize_color_val',
     *
     * @param mixed $color Submitted value.
     * @return string The clean value, or '' when it is not valid.
     */
    function avozova_sanitize_color_val( $color ) {

        if ( empty( $color ) || ! is_string( $color ) ) {
            return '';
        }

        $color = trim( $color );

        if ( preg_match( '/^var\(\s*--[A-Za-z0-9_-]+\s*(,\s*#[0-9A-Fa-f]{3,8}\s*)?\)$/', $color ) ) {
            return $color;
        }

        if ( preg_match( '/^palette[A-Za-z0-9_-]*$/', $color ) ) {
            return $color;
        }

        $hex = sanitize_hex_color( $color );

        return $hex ? $hex : '';
    }
}


if ( ! function_exists( 'avozova_sanitize_gradient' ) ) {

    /**
     * Sanitizer for the Gradient box of the Color control row
     * (avozova_render_gradient_box() in inc/customizer/controls/avozova-gradient.php).
     *
     * Accepted values:
     *   ''      no gradient of its own (Desktop: none; Tablet / Mobile: inherit)
     *   'none'  Tablet / Mobile: no gradient on this device, even if a larger
     *           device has one
     *   one gradient in the Gradient box format:
     *     linear-gradient(90deg, #aabbcc 0%, #ddeeff 100%)
     *     radial-gradient(circle, #aabbcc 0%, #ddeeff 100%)
     *
     * A gradient is rebuilt from its parts (avozova_parse_gradient() /
     * avozova_build_gradient() in avozova-helpers.php), so the saved string
     * is always clean. Anything else gives ''.
     *
     * Usage:
     * 'sanitize_callback' => 'avozova_sanitize_gradient',
     *
     * @param mixed $value Submitted value.
     * @return string '', 'none' or the clean gradient.
     */
    function avozova_sanitize_gradient( $value ) {

        if ( ! is_string( $value ) ) {
            return '';
        }

        $value = trim( $value );

        if ( 'none' === $value ) {
            return 'none';
        }

        $gradient = avozova_parse_gradient( $value );

        return null !== $gradient
            ? avozova_build_gradient( $gradient )
            : '';
    }
}


if ( ! function_exists( 'avozova_sanitize_dimensions' ) ) {

	/**
	 * Sanitizer for the Dimensions / Box Model control (Margin, Padding,
	 * Border Width, Border Radius).
	 *
	 * The control saves ONE flat JSON string:
	 * {"top":"","right":"","bottom":"","left":"","unit":"px","linked":"1"}
	 *
	 * Rule (control v2.0): an empty side means "no value" and stays '', so the
	 * CSS file default keeps working. A typed 0 is a real value and is kept.
	 * Negative values are allowed (margins).
	 *
	 * Usage:
	 * 'sanitize_callback' => 'avozova_sanitize_dimensions',
	 *
	 * @param mixed $value Submitted value (JSON string or array).
	 * @return string Clean JSON string.
	 */
	function avozova_sanitize_dimensions( $value ) {

		$allowed_units = array( 'px', '%', 'em', 'rem' );

		$clean = array(
			'top'    => '',
			'right'  => '',
			'bottom' => '',
			'left'   => '',
			'unit'   => 'px',
			'linked' => '1',
		);

		// The control saves a JSON string; an array is accepted too.
		if ( is_string( $value ) && '' !== $value ) {
			$decoded = json_decode( $value, true );
			$value   = is_array( $decoded ) ? $decoded : array();
		}

		if ( ! is_array( $value ) ) {
			return wp_json_encode( $clean );
		}

		foreach ( array( 'top', 'right', 'bottom', 'left' ) as $side ) {

			if ( ! isset( $value[ $side ] ) || ! is_scalar( $value[ $side ] ) ) {
				continue;
			}

			$side_val = trim( (string) $value[ $side ] );

			// Empty box stays empty (no value); anything non numeric is dropped.
			if ( '' === $side_val || ! is_numeric( $side_val ) ) {
				continue;
			}

			// %F is not locale aware (never "1,5"). 1.500000 -> 1.5, 20.000000 -> 20.
			$clean[ $side ] = rtrim( rtrim( sprintf( '%F', (float) $side_val ), '0' ), '.' );
		}

		if (
			isset( $value['unit'] ) &&
			is_scalar( $value['unit'] ) &&
			in_array( (string) $value['unit'], $allowed_units, true )
		) {
			$clean['unit'] = (string) $value['unit'];
		}

		if ( isset( $value['linked'] ) ) {
			$clean['linked'] = (
				true === $value['linked'] ||
				1 === $value['linked'] ||
				'1' === (string) $value['linked']
			) ? '1' : '0';
		}

		return wp_json_encode( $clean );
	}
}