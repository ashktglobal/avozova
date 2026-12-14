<?php
/**
 * File: inc/dynamic-css/social-helpers.php
 *
 * Avozova Theme - Social Icons Shared Helpers (Dynamic CSS side)
 *
 * File name - social-helpers.php
 * Location  - inc/dynamic-css/social-helpers.php
 *
 * Helpers used by both inc/dynamic-css/header/social.php and
 * inc/dynamic-css/footer/social.php to turn Customizer values into
 * --avozova-social-* CSS variables.
 *
 * Must be loaded before the header and footer dynamic CSS loaders.
 *
 * @package Avozova
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}


/**
 * Read a dimensions setting (top/right/bottom/left/unit) as a clean array.
 *
 * @param string $mod Theme mod name.
 * @return array
 */
if ( ! function_exists( 'avozova_social_get_dimensions' ) ) {
	function avozova_social_get_dimensions( $mod ) {
		$value = get_theme_mod( $mod, array() );

		if ( is_string( $value ) ) {
			$decoded = json_decode( $value, true );
			$value   = is_array( $decoded ) ? $decoded : array();
		}

		return is_array( $value ) ? $value : array();
	}
}

/**
 * Format a number for CSS output.
 *
 * Always uses a dot as the decimal separator (independent of the server
 * locale) and removes useless trailing zeros: 8.5000 -> 8.5, 10.0000 -> 10.
 *
 * @param int|float|string $number Numeric value.
 * @return string
 */
if ( ! function_exists( 'avozova_social_format_number' ) ) {
	function avozova_social_format_number( $number ) {
		$formatted = number_format( (float) $number, 4, '.', '' );

		return rtrim( rtrim( $formatted, '0' ), '.' );
	}
}

/**
 * Turn a dimensions array into CSS variable declarations.
 *
 * Example: avozova_social_dimension_vars( $padding, 'padding', array( 'px', 'em', 'rem', '%' ), false )
 * returns "--avozova-social-padding-top:8px;--avozova-social-padding-right:8px;..."
 *
 * A side is skipped when it is not numeric, or when it is negative and
 * negative values are not allowed. Nothing is printed when the unit is
 * not allowed for this property.
 *
 * @param array  $values         Dimension values.
 * @param string $name           Variable name part (margin, padding, border, radius).
 * @param array  $allowed_units  Units that are valid CSS for this property.
 * @param bool   $allow_negative Whether negative values are valid CSS for this property.
 * @return string
 */
if ( ! function_exists( 'avozova_social_dimension_vars' ) ) {
	function avozova_social_dimension_vars( $values, $name, $allowed_units, $allow_negative ) {
		$unit = isset( $values['unit'] ) ? $values['unit'] : 'px';

		if ( ! in_array( $unit, $allowed_units, true ) ) {
			return '';
		}

		$css = '';

		foreach ( array( 'top', 'right', 'bottom', 'left' ) as $side ) {
			if ( ! isset( $values[ $side ] ) || ! is_numeric( $values[ $side ] ) ) {
				continue;
			}

			if ( ! $allow_negative && (float) $values[ $side ] < 0 ) {
				continue;
			}

			$css .= '--avozova-social-' . $name . '-' . $side . ':' . avozova_social_format_number( $values[ $side ] ) . $unit . ';';
		}

		return $css;
	}
}