<?php
/**
 * File: inc/dynamic-css/header/rows.php
 *
 * Avozova Theme - Dynamic CSS: Header Rows
 *
 * Builds the frontend CSS from the Customizer settings of the
 * Above / Primary / Below header rows.
 * (Mirror of customizer/header/rows.php.)
 *
 * All design CSS for a row is generated here and only here.
 * renderer.php must not contain inline styles.
 *
 * @package Avozova_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}


/* =========================================================
 * 1. CONFIG - SELECTORS & BREAKPOINTS
 * ---------------------------------------------------------
 * To change a class name, change it here only.
 * ========================================================= */

if ( ! function_exists( 'avozova_dynamic_header_rows_selectors' ) ) :

	function avozova_dynamic_header_rows_selectors( $row_id ) {

		$row_id = sanitize_html_class( $row_id );

		return array(
			'row'   => '.avozova-header-row.avozova-header-row-' . $row_id,
			'inner' => '.avozova-header-row.avozova-header-row-' . $row_id . ' .avozova-header-container',
		);
	}

endif;

if ( ! function_exists( 'avozova_dynamic_header_rows_breakpoints' ) ) :

	function avozova_dynamic_header_rows_breakpoints() {

		return array(
			'desktop' => '@media (min-width: 1025px)',
			'tablet'  => '@media (min-width: 769px) and (max-width: 1024px)',
			'mobile'  => '@media (max-width: 768px)',
		);
	}

endif;


/* =========================================================
 * 2. HELPERS
 * ========================================================= */

/**
 * Reads the settings of a row (uses the Customizer helper when it exists).
 */
if ( ! function_exists( 'avozova_dynamic_header_rows_get' ) ) :

	function avozova_dynamic_header_rows_get( $row_id ) {

		if ( function_exists( 'avozova_get_row_settings' ) ) {
			return avozova_get_row_settings( $row_id );
		}

		$prefix = 'avozova_header_' . $row_id . '_';

		return array(
			'height'                  => get_theme_mod( $prefix . 'height', 90 ),
			'width_mode'              => get_theme_mod( $prefix . 'width_mode', 'full' ),
			'design_background_color' => get_theme_mod( $prefix . 'design_background_color', '' ),
			'design_border_color'     => get_theme_mod( $prefix . 'design_border_color', '' ),
			'design_border_width'     => get_theme_mod( $prefix . 'design_border_width', '' ),
			'design_border_radius'    => get_theme_mod( $prefix . 'design_border_radius', '' ),
			'design_padding'          => get_theme_mod( $prefix . 'design_padding', '' ),
			'design_margin'           => get_theme_mod( $prefix . 'design_margin', '' ),
			'device_visibility'       => get_theme_mod(
				$prefix . 'device_visibility',
				array(
					'desktop' => true,
					'tablet'  => true,
					'mobile'  => true,
				)
			),
		);
	}

endif;

/**
 * Padding / Margin: builds the CSS lines for each side from a JSON string or an array.
 *
 * - Only the sides that have a value are returned.
 * - If all sides are 0 / empty, nothing is returned, so the value in style.css is not overridden.
 * - A negative padding is not valid CSS, so it becomes 0.
 *   A negative margin is valid CSS, so it is kept as it is.
 *
 * @param mixed  $raw      JSON string or array.
 * @param string $property 'padding' or 'margin'.
 * @return array
 */
if ( ! function_exists( 'avozova_dynamic_header_rows_box' ) ) :

	function avozova_dynamic_header_rows_box( $raw, $property ) {

		$data = is_array( $raw ) ? $raw : json_decode( (string) $raw, true );

		if ( ! is_array( $data ) ) {
			return array();
		}

		$allowed_units = array( 'px', 'em', 'rem', '%', 'vw', 'vh' );

		/* Not sanitize_key(): it removes '%'. The unit is matched directly against the whitelist. */
		$unit = isset( $data['unit'] ) ? (string) $data['unit'] : 'px';

		if ( ! in_array( $unit, $allowed_units, true ) ) {
			$unit = 'px';
		}

		$lines = array();
		$total = 0.0;

		foreach ( array( 'top', 'right', 'bottom', 'left' ) as $side ) {

			if ( ! isset( $data[ $side ] ) || '' === $data[ $side ] || ! is_numeric( $data[ $side ] ) ) {
				continue;
			}

			$value = (float) $data[ $side ];

			/* Padding cannot be negative. */
			if ( 'padding' === $property ) {
				$value = max( 0.0, $value );
			}

			$total += abs( $value );

			$lines[] = $property . '-' . $side . ':' . ( 0.0 === $value ? '0' : $value . $unit );
		}

		if ( 0.0 === $total ) {
			return array();
		}

		return $lines;
	}

endif;

/**
 * Border Width / Border Radius: builds the four-value CSS shorthand (top right bottom left).
 *
 * - An empty or invalid side is treated as 0.
 * - A negative value becomes 0.
 * - If all sides are 0, an empty string is returned. The caller decides what to do
 *   with that (Border Radius: write nothing; Border Width: write border-width:0,
 *   see the builder below).
 * - For Border Radius, the control's sides map to corners like this:
 *   top = top-left, right = top-right, bottom = bottom-right, left = bottom-left.
 *   This is the same order as the CSS border-radius shorthand, so no separate mapping is needed.
 *
 * @param mixed    $raw           JSON string or array.
 * @param string[] $allowed_units Allowed units; the first unit is the fallback.
 * @return string
 */
if ( ! function_exists( 'avozova_dynamic_header_rows_shorthand' ) ) :

	function avozova_dynamic_header_rows_shorthand( $raw, $allowed_units ) {

		$data = is_array( $raw ) ? $raw : json_decode( (string) $raw, true );

		if ( ! is_array( $data ) ) {
			return '';
		}

		$unit = isset( $data['unit'] ) ? (string) $data['unit'] : '';

		if ( ! in_array( $unit, $allowed_units, true ) ) {
			$unit = $allowed_units[0];
		}

		$parts = array();
		$total = 0.0;

		foreach ( array( 'top', 'right', 'bottom', 'left' ) as $side ) {

			$number = ( isset( $data[ $side ] ) && is_numeric( $data[ $side ] ) )
				? max( 0.0, (float) $data[ $side ] )
				: 0.0;

			$total  += $number;
			$parts[] = ( 0.0 === $number ) ? '0' : $number . $unit;
		}

		if ( 0.0 === $total ) {
			return '';
		}

		return implode( ' ', $parts );
	}

endif;


/* =========================================================
 * 3. CSS BUILDER (for one row)
 * ========================================================= */

if ( ! function_exists( 'avozova_dynamic_header_rows_build' ) ) :

	function avozova_dynamic_header_rows_build( $row_id, $breakpoints ) {

		$s         = avozova_dynamic_header_rows_get( $row_id );
		$selectors = avozova_dynamic_header_rows_selectors( $row_id );
		$row       = $selectors['row'];
		$css       = '';


		/* ---------- Row declarations ---------- */

		$declarations = array();

		$height = is_numeric( $s['height'] ) ? (float) $s['height'] : 0;
		if ( $height > 0 ) {
			$declarations[] = 'min-height:' . $height . 'px';
		}

		$bg = sanitize_hex_color( $s['design_background_color'] );
		if ( $bg ) {
			$declarations[] = 'background-color:' . $bg;
		}

		/* ---------- Border Width (all four sides) ---------- */

		$border_raw = $s['design_border_width'];

		/* The old single number used to be the bottom border only, so it goes to the bottom side. */
		if ( is_numeric( $border_raw ) ) {
			$border_raw = array(
				'bottom' => $border_raw,
				'unit'   => 'px',
			);
		}

		$border_width = avozova_dynamic_header_rows_shorthand( $border_raw, array( 'px', 'em', 'rem' ) );

		if ( '' !== $border_width ) {

			$border_color = sanitize_hex_color( $s['design_border_color'] );

			/*
			 * An empty Border Color falls back to the global border token
			 * (--avozova-color-border, set in Global > Colors > Borders),
			 * so the header follows the same color as the rest of the site.
			 * The second value is a safety net in case the variable is missing.
			 * (Not currentColor: that would turn the light border into the text color.)
			 */
			$declarations[] = 'border-style:solid';
			$declarations[] = 'border-color:' . ( $border_color ? $border_color : 'var(--avozova-color-border,#D3DEE8)' );
			$declarations[] = 'border-width:' . $border_width;

		} else {

			/*
			 * The default border now comes from this setting (1px on the bottom side),
			 * and style.css also draws a default border. So when a saved value has
			 * every side at 0, the border is removed here on purpose; otherwise the
			 * style.css border would stay and the 0 in the Customizer would not work.
			 * An empty or invalid value writes nothing.
			 */
			$border_data = is_array( $border_raw ) ? $border_raw : json_decode( (string) $border_raw, true );

			if ( is_array( $border_data ) ) {
				$declarations[] = 'border-width:0';
			}
		}

		/* ---------- Border Radius (all four corners) ---------- */

		$border_radius = avozova_dynamic_header_rows_shorthand( $s['design_border_radius'], array( 'px', 'em', 'rem', '%' ) );

		if ( '' !== $border_radius ) {
			$declarations[] = 'border-radius:' . $border_radius;
		}

		/* ---------- Padding ---------- */

		$padding_lines = avozova_dynamic_header_rows_box( $s['design_padding'], 'padding' );

		/* ---------- Margin ---------- */

		$margin_lines = avozova_dynamic_header_rows_box( $s['design_margin'], 'margin' );

		/*
		 * Left/right margin only works when the row width is "auto".
		 * If style.css sets width:100%, the browser ignores margin-right
		 * (and margin-left pushes the row outside the page). So when a
		 * horizontal margin is set, width:auto and box-sizing are added.
		 */
		$has_horizontal_margin = false;

		foreach ( $margin_lines as $margin_line ) {
			if ( 0 === strpos( $margin_line, 'margin-left' ) || 0 === strpos( $margin_line, 'margin-right' ) ) {
				$has_horizontal_margin = true;
				break;
			}
		}

		if ( $has_horizontal_margin ) {
			$margin_lines[] = 'width:auto';
			$margin_lines[] = 'box-sizing:border-box';
		}

		$declarations = array_merge( $declarations, $padding_lines, $margin_lines );

		if ( ! empty( $declarations ) ) {
			$css .= $row . '{' . implode( ';', $declarations ) . '}';
		}


		/* ---------- Width mode ---------- */

		if ( 'content' === $s['width_mode'] ) {
			$css .= $selectors['inner'] . '{max-width:var(--avozova-container-width,1200px);margin-left:auto;margin-right:auto;}';
		} else {
			$css .= $selectors['inner'] . '{max-width:100%;}';
		}


		/* ---------- Device visibility ---------- */

		$visibility = is_array( $s['device_visibility'] ) ? $s['device_visibility'] : array();

		foreach ( $breakpoints as $device => $media ) {

			if ( isset( $visibility[ $device ] ) && empty( $visibility[ $device ] ) ) {
				$css .= $media . '{' . $row . '{display:none !important;}}';
			}
		}

		return $css;
	}

endif;


/* =========================================================
 * 4. OUTPUT
 * ========================================================= */

if ( ! function_exists( 'avozova_dynamic_header_rows_output' ) ) :

	function avozova_dynamic_header_rows_output() {

		$rows        = array( 'above', 'primary', 'below' );
		$breakpoints = avozova_dynamic_header_rows_breakpoints();
		$css         = '';

		foreach ( $rows as $row_id ) {
			$css .= avozova_dynamic_header_rows_build( $row_id, $breakpoints );
		}

		if ( '' === trim( $css ) ) {
			return;
		}

		/* Every value is whitelisted or sanitized in the builder; tags are stripped as a last safety net. */
		echo '<style id="avozova-dynamic-header-rows">' . wp_strip_all_tags( $css ) . '</style>' . "\n";
	}

endif;

add_action( 'wp_head', 'avozova_dynamic_header_rows_output', 20 );