<?php
/**
 * File: inc/dynamic-css/header/wrapper.php
 *
 * Avozova Theme - Dynamic CSS: Header Wrapper
 *
 * CSS of <header class="avozova-header">, the wrapper around all three rows.
 * The settings come from the Design tab of the header builder:
 * - avozova_header_design_background
 * - avozova_header_design_border_color
 * - avozova_header_design_border_width
 * - avozova_header_design_border_radius
 * - avozova_header_design_margin
 * - avozova_header_design_padding
 *
 * Box Shadow and Sticky (avozova_header_design_shadow, _sticky,
 * _sticky_background, _sticky_shadow) are Pro features. Their CSS and the
 * sticky script are printed by the Avozova Pro plugin, in its own
 * inc/dynamic-css/header/wrapper.php.
 *
 * Default borders: the three header rows already draw a 1px bottom border
 * (see style.css and header/rows.php), so the wrapper has no border by default.
 * Otherwise the bottom of the header would get a double (2px) line.
 *
 * Default margin: Bottom 32px, the same space style.css gives the header
 * (margin-bottom: var(--avozova-space-5)) and the same default the Customizer
 * shows (avozova_header_wrapper_margin_default() in
 * inc/customizer/header/wrapper.php). While the saved Margin equals
 * this default, nothing is printed and style.css stays in charge. Once the
 * user changes it, every side with a number is printed, 0 included, so the
 * bottom margin can also be removed completely.
 *
 * @package Avozova_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}


/* =========================================================
 * 1. HELPERS
 * ========================================================= */

if ( ! function_exists( 'avozova_dynamic_header_wrapper_box' ) ) :

	/**
	 * Margin / Padding: the CSS line of each side. Only the sides that have
	 * a value are returned. If all sides are 0, nothing is returned, unless
	 * $keep_zero is true (then 0 is printed too, to override style.css).
	 *
	 * @param mixed  $raw       JSON string or array.
	 * @param string $property  'padding' or 'margin'.
	 * @param bool   $keep_zero Return the lines even when all sides are 0.
	 * @return array
	 */
	function avozova_dynamic_header_wrapper_box( $raw, $property, $keep_zero = false ) {

		$data = is_array( $raw ) ? $raw : json_decode( (string) $raw, true );

		if ( ! is_array( $data ) ) {
			return array();
		}

		$unit = isset( $data['unit'] ) ? (string) $data['unit'] : 'px';

		if ( ! in_array( $unit, array( 'px', 'em', 'rem', '%', 'vw', 'vh' ), true ) ) {
			$unit = 'px';
		}

		$lines = array();
		$total = 0.0;

		foreach ( array( 'top', 'right', 'bottom', 'left' ) as $side ) {

			if ( ! isset( $data[ $side ] ) || '' === $data[ $side ] || ! is_numeric( $data[ $side ] ) ) {
				continue;
			}

			$value = (float) $data[ $side ];

			// is_numeric() accepts "1e999" too (INF), so the value must be finite.
			if ( ! is_finite( $value ) ) {
				continue;
			}

			// Padding cannot be negative.
			if ( 'padding' === $property ) {
				$value = max( 0.0, $value );
			}

			$total  += abs( $value );
			$lines[] = $property . '-' . $side . ':' . ( 0.0 === $value ? '0' : $value . $unit );
		}

		return ( 0.0 === $total && ! $keep_zero ) ? array() : $lines;
	}

endif;

if ( ! function_exists( 'avozova_dynamic_header_wrapper_is_default_box' ) ) :

	/**
	 * Checks whether a saved four-sided value is the same as its default
	 * (same unit and the same number on every side).
	 *
	 * @param mixed $raw     Saved value (JSON string or array).
	 * @param array $default Default value as an array.
	 * @return bool
	 */
	function avozova_dynamic_header_wrapper_is_default_box( $raw, $default ) {

		$data = is_array( $raw ) ? $raw : json_decode( (string) $raw, true );

		// Nothing valid saved: the default (style.css) applies.
		if ( ! is_array( $data ) ) {
			return true;
		}

		$unit = isset( $data['unit'] ) ? (string) $data['unit'] : 'px';

		if ( $unit !== $default['unit'] ) {
			return false;
		}

		foreach ( array( 'top', 'right', 'bottom', 'left' ) as $side ) {

			if ( ! isset( $data[ $side ] ) || ! is_numeric( $data[ $side ] ) ) {
				return false;
			}

			if ( (float) $data[ $side ] !== (float) $default[ $side ] ) {
				return false;
			}
		}

		return true;
	}

endif;

if ( ! function_exists( 'avozova_dynamic_header_wrapper_border' ) ) :

	/**
	 * Border width: the border line of each side. A side with 0 is skipped.
	 *
	 * @param mixed  $raw   JSON string or array.
	 * @param string $color Border color (hex value or CSS variable).
	 * @return array
	 */
	function avozova_dynamic_header_wrapper_border( $raw, $color ) {

		$data = is_array( $raw ) ? $raw : json_decode( (string) $raw, true );

		if ( ! is_array( $data ) || ! $color ) {
			return array();
		}

		$lines = array();

		foreach ( array( 'top', 'right', 'bottom', 'left' ) as $side ) {

			if ( ! isset( $data[ $side ] ) || ! is_numeric( $data[ $side ] ) ) {
				continue;
			}

			$value = (float) $data[ $side ];

			if ( is_finite( $value ) && $value > 0 ) {
				$lines[] = 'border-' . $side . ':' . $value . 'px solid ' . $color;
			}
		}

		return $lines;
	}

endif;

if ( ! function_exists( 'avozova_dynamic_header_wrapper_radius' ) ) :

	/**
	 * Border radius: shorthand for the 4 corners. Returns '' if all are 0.
	 * top = top-left, right = top-right, bottom = bottom-right, left = bottom-left.
	 *
	 * @param mixed $raw JSON string or array.
	 * @return string
	 */
	function avozova_dynamic_header_wrapper_radius( $raw ) {

		$data = is_array( $raw ) ? $raw : json_decode( (string) $raw, true );

		if ( ! is_array( $data ) ) {
			return '';
		}

		$unit = isset( $data['unit'] ) ? (string) $data['unit'] : 'px';

		if ( ! in_array( $unit, array( 'px', 'em', 'rem', '%' ), true ) ) {
			$unit = 'px';
		}

		$parts = array();
		$total = 0.0;

		foreach ( array( 'top', 'right', 'bottom', 'left' ) as $side ) {

			$n = 0.0;

			if ( isset( $data[ $side ] ) && is_numeric( $data[ $side ] ) ) {

				$n = (float) $data[ $side ];

				// Treat INF as 0.
				$n = is_finite( $n ) ? max( 0.0, $n ) : 0.0;
			}

			$total  += $n;
			$parts[] = ( 0.0 === $n ) ? '0' : $n . $unit;
		}

		return ( 0.0 === $total ) ? '' : implode( ' ', $parts );
	}

endif;


/* =========================================================
 * 2. CSS BUILDER
 * ========================================================= */

if ( ! function_exists( 'avozova_dynamic_header_wrapper_build' ) ) :

	function avozova_dynamic_header_wrapper_build() {

		$wrapper      = '#avozova-site .avozova-header';
		$declarations = array();


		/* ---------- Background Color ----------
		 * Empty by default: style.css gives the header its color token.
		 */

		$bg = sanitize_hex_color( get_theme_mod( 'avozova_header_design_background', '' ) );

		if ( $bg ) {
			$declarations[] = 'background-color:' . $bg;
		}


		/* ---------- Border (Color + Width) ----------
		 * An empty Border Color falls back to the theme border token,
		 * the same color the header rows use.
		 */

		$border_color = sanitize_hex_color( get_theme_mod( 'avozova_header_design_border_color', '' ) );

		if ( ! $border_color ) {
			$border_color = 'var(--avozova-color-border)';
		}

		$border_width_default = wp_json_encode(
			array(
				'top'    => 0,
				'right'  => 0,
				'bottom' => 0,
				'left'   => 0,
				'unit'   => 'px',
				'linked' => '0',
			)
		);

		$declarations = array_merge(
			$declarations,
			avozova_dynamic_header_wrapper_border(
				get_theme_mod( 'avozova_header_design_border_width', $border_width_default ),
				$border_color
			)
		);


		/* ---------- Border Radius ---------- */

		$radius = avozova_dynamic_header_wrapper_radius( get_theme_mod( 'avozova_header_design_border_radius', '' ) );

		if ( '' !== $radius ) {
			$declarations[] = 'border-radius:' . $radius;
		}


		/* ---------- Padding ---------- */

		$declarations = array_merge(
			$declarations,
			avozova_dynamic_header_wrapper_box( get_theme_mod( 'avozova_header_design_padding', '' ), 'padding' )
		);


		/* ---------- Margin ----------
		 * Default: Bottom 32px (same as style.css and the Customizer).
		 * Equal to the default: nothing is printed, style.css applies.
		 * Changed: every side with a number is printed, 0 included.
		 */

		$margin_default = array(
			'top'    => 0,
			'right'  => 0,
			'bottom' => 32,
			'left'   => 0,
			'unit'   => 'px',
			'linked' => '0',
		);

		$margin_raw   = get_theme_mod( 'avozova_header_design_margin', wp_json_encode( $margin_default ) );
		$margin_lines = array();

		if ( ! avozova_dynamic_header_wrapper_is_default_box( $margin_raw, $margin_default ) ) {
			$margin_lines = avozova_dynamic_header_wrapper_box( $margin_raw, 'margin', true );
		}

		$has_horizontal_margin = false;

		foreach ( $margin_lines as $margin_line ) {

			$is_side = ( 0 === strpos( $margin_line, 'margin-left' ) || 0 === strpos( $margin_line, 'margin-right' ) );

			// A left/right margin of 0 does not need width:auto.
			if ( $is_side && ':0' !== substr( $margin_line, -2 ) ) {
				$has_horizontal_margin = true;
				break;
			}
		}

		// Left/right margin only works when the width is auto.
		if ( $has_horizontal_margin ) {
			$margin_lines[] = 'width:auto';
			$margin_lines[] = 'box-sizing:border-box';
		}

		$declarations = array_merge( $declarations, $margin_lines );


		$css = '';

		if ( ! empty( $declarations ) ) {
			$css .= $wrapper . '{' . implode( ';', $declarations ) . '}';
		}

		return $css;
	}

endif;


/* =========================================================
 * 3. OUTPUT
 * ========================================================= */

if ( ! function_exists( 'avozova_dynamic_header_wrapper_output' ) ) :

	function avozova_dynamic_header_wrapper_output() {

		$css = avozova_dynamic_header_wrapper_build();

		if ( '' === trim( $css ) ) {
			return;
		}

		echo '<style id="avozova-dynamic-header-wrapper">' . wp_strip_all_tags( $css ) . '</style>' . "\n";
	}

endif;

add_action( 'wp_head', 'avozova_dynamic_header_wrapper_output', 20 );