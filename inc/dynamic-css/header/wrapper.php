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
 * - avozova_header_design_shadow
 * - avozova_header_design_sticky
 * - avozova_header_design_sticky_background
 * - avozova_header_design_sticky_shadow
 *
 * Default borders: the three header rows already draw a 1px bottom border
 * (see style.css and header/rows.php), so the wrapper has no border by default.
 * Otherwise the bottom of the header would get a double (2px) line.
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
	 * a value are returned. If all sides are 0, nothing is returned.
	 *
	 * @param mixed  $raw      JSON string or array.
	 * @param string $property 'padding' or 'margin'.
	 * @return array
	 */
	function avozova_dynamic_header_wrapper_box( $raw, $property ) {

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

		return ( 0.0 === $total ) ? array() : $lines;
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

if ( ! function_exists( 'avozova_dynamic_header_wrapper_shadow' ) ) :

	/**
	 * Turns a box shadow preset (none / soft / medium / strong) into a CSS value.
	 *
	 * @param string $key Preset key.
	 * @return string
	 */
	function avozova_dynamic_header_wrapper_shadow( $key ) {

		$map = array(
			'soft'   => '0 2px 8px rgba(31,41,55,0.08)',
			'medium' => '0 4px 16px rgba(31,41,55,0.15)',
			'strong' => '0 8px 28px rgba(31,41,55,0.25)',
		);

		return isset( $map[ $key ] ) ? $map[ $key ] : '';
	}

endif;


/* =========================================================
 * 2. CSS BUILDER
 * ========================================================= */

if ( ! function_exists( 'avozova_dynamic_header_wrapper_build' ) ) :

	function avozova_dynamic_header_wrapper_build() {

		$wrapper      = '#avozova-site .avozova-header';
		$declarations = array();
		$extra_css    = '';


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


		/* ---------- Margin ---------- */

		$margin_lines = avozova_dynamic_header_wrapper_box( get_theme_mod( 'avozova_header_design_margin', '' ), 'margin' );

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

		$shadow = avozova_dynamic_header_wrapper_shadow( get_theme_mod( 'avozova_header_design_shadow', 'none' ) );

		if ( '' !== $shadow ) {
			$declarations[] = 'box-shadow:' . $shadow;
		}


		/* ---------- Sticky ---------- */

		if ( get_theme_mod( 'avozova_header_design_sticky', false ) ) {

			$declarations[] = 'position:sticky';
			$declarations[] = 'top:0';

			// Stick below the admin bar for logged-in users.
			$extra_css .= 'body.admin-bar ' . $wrapper . '{top:32px}';
			$extra_css .= '@media (max-width:782px){body.admin-bar ' . $wrapper . '{top:46px}}';
			$extra_css .= '@media (max-width:600px){body.admin-bar ' . $wrapper . '{top:0}}';

			// State after scrolling (the script below adds the .is-scrolled class).
			$scrolled = array();

			$sticky_bg = sanitize_hex_color( get_theme_mod( 'avozova_header_design_sticky_background', '' ) );

			if ( $sticky_bg ) {
				$scrolled[] = 'background-color:' . $sticky_bg;

				// The rows have their own background that covers the wrapper, so the rows get it too.
				$extra_css .= $wrapper . '.is-scrolled .avozova-header-row{background-color:' . $sticky_bg . '}';
			}

			$sticky_shadow = avozova_dynamic_header_wrapper_shadow( get_theme_mod( 'avozova_header_design_sticky_shadow', 'soft' ) );

			if ( '' !== $sticky_shadow ) {
				$scrolled[] = 'box-shadow:' . $sticky_shadow;
			}

			if ( ! empty( $scrolled ) ) {
				$extra_css .= $wrapper . '.is-scrolled{' . implode( ';', $scrolled ) . '}';
			}
		}


		$css = '';

		if ( ! empty( $declarations ) ) {
			$css .= $wrapper . '{' . implode( ';', $declarations ) . '}';
		}

		return $css . $extra_css;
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


/* =========================================================
 * 4. STICKY SCRIPT
 *
 * Adds the .is-scrolled class to the header while the page is scrolled.
 * It runs only when Sticky Header is on. The script is added with
 * wp_add_inline_script() to its own empty script handle, so it is
 * enqueued the WordPress way (no echoed <script> tag).
 * ========================================================= */

if ( ! function_exists( 'avozova_dynamic_header_wrapper_sticky_script' ) ) :

	function avozova_dynamic_header_wrapper_sticky_script() {

		if ( ! get_theme_mod( 'avozova_header_design_sticky', false ) ) {
			return;
		}

		$script = '(function(){var h=document.querySelector("#avozova-site .avozova-header");if(!h){return;}function t(){h.classList.toggle("is-scrolled",window.scrollY>10);}window.addEventListener("scroll",t,{passive:true});t();})();';

		wp_register_script( 'avozova-header-sticky', false, array(), false, true );
		wp_enqueue_script( 'avozova-header-sticky' );
		wp_add_inline_script( 'avozova-header-sticky', $script );
	}

endif;

add_action( 'wp_enqueue_scripts', 'avozova_dynamic_header_wrapper_sticky_script' );