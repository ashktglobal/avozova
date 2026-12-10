<?php
/**
 * Avozova - Device Visibility CSS
 *
 * File: inc/shared/avozova-visibility-css.php
 *
 * Builds the front-end CSS that hides an element on the devices the user did
 * NOT select in a Visibility setting. Shared: any dynamic CSS file passes its
 * own rules and prints the result.
 *
 *   $css = avozova_get_visibility_css(
 *       array(
 *           'avozova_site_title_visibility' => array(
 *               'selector' => '.site-title',
 *               'default'  => 'desktop,tablet,mobile',
 *           ),
 *       )
 *   );
 *
 * Holds:
 *  1. avozova_get_active_visibility_devices() - a saved Visibility value as a
 *     clean device list (also used by the HTML and Menu Toggle dynamic CSS).
 *  2. avozova_get_visibility_css()            - the CSS for a set of rules.
 *
 * Customizer side (the Desktop / Tablet / Mobile buttons):
 *   inc/customizer/controls/avozova-visibility.php
 * Device breakpoints: avozova_get_breakpoints() (inc/shared/avozova-helpers.php)
 *
 * @package Avozova
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}


/* =========================================================
 * 1. SAVED VALUE -> CLEAN DEVICE LIST
 * ========================================================= */

if ( ! function_exists( 'avozova_get_active_visibility_devices' ) ) {

	/**
	 * Convert a saved Visibility value into a clean device array.
	 *
	 * Always returns only allowed devices, without duplicates, in the
	 * fixed order desktop, tablet, mobile. An explicitly empty value means
	 * that no device has been selected.
	 *
	 * @param mixed  $value   Saved Customizer value ("desktop,tablet" or an array).
	 * @param string $default Device(s) used when the value is neither a string nor an array.
	 * @return array
	 */
	function avozova_get_active_visibility_devices( $value, $default = 'desktop' ) {

		$allowed = array( 'desktop', 'tablet', 'mobile' );

		if ( is_array( $value ) ) {

			$devices = $value;

		} elseif ( is_string( $value ) ) {

			$value = trim( $value );

			// An explicitly empty value means that no device has been selected.
			if ( '' === $value ) {
				return array();
			}

			$devices = explode( ',', $value );

		} else {

			$devices = explode( ',', (string) $default );
		}

		// Trim scalar items, drop anything else (nested arrays, objects).
		$devices = array_map(
			function ( $device ) {
				return is_scalar( $device ) ? trim( (string) $device ) : '';
			},
			$devices
		);

		// Intersecting in this direction keeps the canonical $allowed order.
		return array_values( array_intersect( $allowed, $devices ) );
	}
}


/* =========================================================
 * 2. VISIBILITY CSS FOR A SET OF RULES
 * ========================================================= */

if ( ! function_exists( 'avozova_get_visibility_css' ) ) {

	/**
	 * CSS that hides each element on the devices that are not selected.
	 *
	 * Breakpoints (desktop-first, from avozova_get_breakpoints()):
	 *   Desktop : above the tablet breakpoint
	 *   Tablet  : above the mobile breakpoint, up to the tablet breakpoint
	 *   Mobile  : up to the mobile breakpoint
	 *
	 * A rule without a selector or a default is skipped, so a mistake never
	 * hides content. A saved empty value means "no device selected": the
	 * element is hidden everywhere.
	 *
	 * @param array $rules Setting ID => array( selector: string, default: string ).
	 * @return string CSS, or '' when nothing needs hiding.
	 */
	function avozova_get_visibility_css( $rules ) {

		if ( empty( $rules ) || ! is_array( $rules ) ) {
			return '';
		}

		$breakpoints = function_exists( 'avozova_get_breakpoints' )
			? avozova_get_breakpoints()
			: array(
				'tablet' => 1024,
				'mobile' => 575,
			);

		$tablet_max  = (int) $breakpoints['tablet'];
		$mobile_max  = (int) $breakpoints['mobile'];
		$desktop_min = $tablet_max + 1;
		$tablet_min  = $mobile_max + 1;

		$media = array(
			'desktop' => "@media screen and (min-width: {$desktop_min}px)",
			'tablet'  => "@media screen and (min-width: {$tablet_min}px) and (max-width: {$tablet_max}px)",
			'mobile'  => "@media screen and (max-width: {$mobile_max}px)",
		);

		$css = '';

		foreach ( $rules as $setting_id => $rule ) {

			if ( empty( $rule['selector'] ) || ! isset( $rule['default'] ) ) {
				continue;
			}

			$devices = avozova_get_active_visibility_devices(
				get_theme_mod( $setting_id, $rule['default'] ),
				$rule['default']
			);

			foreach ( $media as $device => $query ) {

				if ( in_array( $device, $devices, true ) ) {
					continue;
				}

				$css .= $query . " {\n";
				$css .= '    ' . $rule['selector'] . " { display: none !important; }\n";
				$css .= "}\n";
			}
		}

		return $css;
	}
}