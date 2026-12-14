<?php
/**
 * File: inc/dynamic-css/footer/wrapper.php
 *
 * Avozova Theme - Dynamic CSS: Footer Wrapper
 *
 * CSS of <footer class="avozova-footer">, the wrapper around all three rows.
 * The settings come from the Design tab of footer/builder.php:
 * - avozova_footer_design_background
 * - avozova_footer_design_border_color
 * - avozova_footer_design_border_width
 * - avozova_footer_design_border_radius
 * - avozova_footer_design_margin
 * - avozova_footer_design_padding
 * - avozova_footer_design_shadow
 *
 * Same pattern as the header (inc/dynamic-css/header/wrapper.php): same helper
 * names, same order of rules, same defaults. The header also has the Sticky
 * options, which make no sense for a footer.
 *
 * Default borders: the three footer rows already draw a 1px top border
 * (see style.css 14.5 and footer/rows.php), so the wrapper has no border by
 * default. Otherwise the top of the footer would get a double (2px) line.
 * This default is the same as the Customizer default in footer/wrapper.php.
 *
 * @package Avozova_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}


/* =========================================================
 * 1. HELPERS
 * ========================================================= */

if ( ! function_exists( 'avozova_dynamic_footer_wrapper_box' ) ) :

	/**
	 * Margin / Padding: the CSS line of each side. Only the sides that have
	 * a value are returned. If all sides are 0, nothing is returned.
	 *
	 * @param mixed  $raw      JSON string or array.
	 * @param string $property 'padding' or 'margin'.
	 * @return array
	 */
	function avozova_dynamic_footer_wrapper_box( $raw, $property ) {

		$data = is_array( $raw ) ? $raw : json_decode( (string) $raw, true );

		if ( ! is_array( $data ) ) {
			return array();
		}

		/* Not sanitize_key(): it removes '%'. The unit is matched directly against the whitelist. */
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

			// Padding cannot be negative. A negative margin is valid CSS, so it is kept.
			if ( 'padding' === $property ) {
				$value = max( 0.0, $value );
			}

			$total  += abs( $value );
			$lines[] = $property . '-' . $side . ':' . ( 0.0 === $value ? '0' : $value . $unit );
		}

		return ( 0.0 === $total ) ? array() : $lines;
	}

endif;

if ( ! function_exists( 'avozova_dynamic_footer_wrapper_border' ) ) :

	/**
	 * Border width: the border line of each side. A side with 0 is skipped.
	 *
	 * @param mixed  $raw   JSON string or array.
	 * @param string $color Border color (hex value or CSS variable).
	 * @return array
	 */
	function avozova_dynamic_footer_wrapper_border( $raw, $color ) {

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

if ( ! function_exists( 'avozova_dynamic_footer_wrapper_radius' ) ) :

	/**
	 * Border radius: shorthand for the 4 corners. Returns '' if all are 0.
	 * top = top-left, right = top-right, bottom = bottom-right, left = bottom-left.
	 *
	 * @param mixed $raw JSON string or array.
	 * @return string
	 */
	function avozova_dynamic_footer_wrapper_radius( $raw ) {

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

if ( ! function_exists( 'avozova_dynamic_footer_wrapper_shadow' ) ) :

	/**
	 * Turns a box shadow preset (none / soft / medium / strong) into a CSS value.
	 *
	 * The footer sits at the bottom of the page, so its shadow is cast
	 * upward (negative y offset). This is the mirror of the header shadow.
	 *
	 * @param string $key Preset key.
	 * @return string
	 */
	function avozova_dynamic_footer_wrapper_shadow( $key ) {

		$map = array(
			'soft'   => '0 -2px 8px rgba(31,41,55,0.08)',
			'medium' => '0 -4px 16px rgba(31,41,55,0.15)',
			'strong' => '0 -8px 28px rgba(31,41,55,0.25)',
		);

		return isset( $map[ $key ] ) ? $map[ $key ] : '';
	}

endif;


/* =========================================================
 * 2. CSS BUILDER
 * ========================================================= */

if ( ! function_exists( 'avozova_dynamic_footer_wrapper_build' ) ) :

	function avozova_dynamic_footer_wrapper_build() {

		$wrapper      = '#avozova-site .avozova-footer';
		$declarations = array();


		/* ---------- Background Color ----------
		 * Empty by default: style.css gives the footer its color token.
		 */

		$bg = sanitize_hex_color( get_theme_mod( 'avozova_footer_design_background', '' ) );

		if ( $bg ) {
			$declarations[] = 'background-color:' . $bg;
		}


		/* ---------- Border (Color + Width) ----------
		 * An empty Border Color falls back to the theme border token,
		 * the same color the footer rows use.
		 */

		$border_color = sanitize_hex_color( get_theme_mod( 'avozova_footer_design_border_color', '' ) );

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
			avozova_dynamic_footer_wrapper_border(
				get_theme_mod( 'avozova_footer_design_border_width', $border_width_default ),
				$border_color
			)
		);


		/* ---------- Border Radius ---------- */

		$radius = avozova_dynamic_footer_wrapper_radius( get_theme_mod( 'avozova_footer_design_border_radius', '' ) );

		if ( '' !== $radius ) {
			$declarations[] = 'border-radius:' . $radius;
		}


		/* ---------- Padding ---------- */

		$declarations = array_merge(
			$declarations,
			avozova_dynamic_footer_wrapper_box( get_theme_mod( 'avozova_footer_design_padding', '' ), 'padding' )
		);


		/* ---------- Margin ---------- */

		$margin_lines = avozova_dynamic_footer_wrapper_box( get_theme_mod( 'avozova_footer_design_margin', '' ), 'margin' );

		$has_horizontal_margin = false;

		foreach ( $margin_lines as $margin_line ) {
			if ( 0 === strpos( $margin_line, 'margin-left' ) || 0 === strpos( $margin_line, 'margin-right' ) ) {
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


		/* ---------- Box Shadow ---------- */

		$shadow = avozova_dynamic_footer_wrapper_shadow( get_theme_mod( 'avozova_footer_design_shadow', 'none' ) );

		if ( '' !== $shadow ) {
			$declarations[] = 'box-shadow:' . $shadow;
		}


		if ( empty( $declarations ) ) {
			return '';
		}

		return $wrapper . '{' . implode( ';', $declarations ) . '}';
	}

endif;


/* =========================================================
 * 3. OUTPUT
 * ========================================================= */

if ( ! function_exists( 'avozova_dynamic_footer_wrapper_output' ) ) :

	function avozova_dynamic_footer_wrapper_output() {

		$css = avozova_dynamic_footer_wrapper_build();

		if ( '' === trim( $css ) ) {
			return;
		}

		echo '<style id="avozova-dynamic-footer-wrapper">' . wp_strip_all_tags( $css ) . '</style>' . "\n";
	}

endif;

add_action( 'wp_head', 'avozova_dynamic_footer_wrapper_output', 20 );