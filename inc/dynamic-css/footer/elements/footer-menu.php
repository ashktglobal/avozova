<?php
/**
 * File: inc/dynamic-css/footer/elements/footer-menu.php
 *
 * Avozova Theme - Footer Menu Dynamic CSS
 *
 * Reads Footer Menu Customizer settings and prints them as front-end CSS.
 * Static (default) CSS lives in assets/css/footer-elements.css (section 2).
 *
 * CSS variables written on the menu wrapper (used by footer-elements.css):
 *  --avozova-footer-sep-color      separator color (empty = link color)
 *
 * @package Avozova
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Dimensions (JSON or array) -> "T R B L" CSS value. Returns '' if invalid.
 */
if ( ! function_exists( 'avozova_fm_dimensions_to_css' ) ) {

	function avozova_fm_dimensions_to_css( $value ) {
		$d = is_array( $value ) ? $value : json_decode( (string) $value, true );

		if ( ! is_array( $d ) ) {
			return '';
		}

		$unit = ( isset( $d['unit'] ) && in_array( $d['unit'], array( 'px', 'em', 'rem', '%' ), true ) ) ? $d['unit'] : 'px';

		$parts = array();
		foreach ( array( 'top', 'right', 'bottom', 'left' ) as $side ) {
			$n       = ( isset( $d[ $side ] ) && is_numeric( $d[ $side ] ) ) ? 0 + $d[ $side ] : 0;
			$parts[] = ( 0 === $n ) ? '0' : $n . $unit;
		}

		return implode( ' ', $parts );
	}
}

/**
 * Build the Footer Menu dynamic CSS string.
 *
 * @return string
 */
if ( ! function_exists( 'avozova_footer_menu_dynamic_css' ) ) {

	function avozova_footer_menu_dynamic_css() {

		$m   = 'avozova_footer_menu_';
		$w   = '.avozova-footer-menu-wrap';
		$css = '';

		/* Text / link color */
		$color = sanitize_hex_color( (string) get_theme_mod( $m . 'color', '' ) );
		if ( $color ) {
			$css .= "{$w} .avozova-footer-menu-list > li > a{color:{$color};}";
		}

		/* Hover color */
		$hover = sanitize_hex_color( (string) get_theme_mod( $m . 'hover_color', '' ) );
		if ( $hover ) {
			$css .= "{$w} .avozova-footer-menu-list > li > a:hover,{$w} .avozova-footer-menu-list > li > a:focus{color:{$hover};}";
		} elseif ( $color ) {
			/* Link color is set but hover color is not: the link color rule above is more
			 * specific than the default hover in footer-elements.css, so without this the
			 * hover color would never change. Keep the theme's hover color. */
			$css .= "{$w} .avozova-footer-menu-list > li > a:hover,{$w} .avozova-footer-menu-list > li > a:focus{color:var(--avozova-color-primary);}";
		}

		/* Font size */
		$font = absint( get_theme_mod( $m . 'font_size', 14 ) );
		if ( $font > 0 ) {
			$css .= "{$w} .avozova-footer-menu-list a{font-size:{$font}px;}";
		}

		/* Menu padding (top-level links) */
		$padding = avozova_fm_dimensions_to_css( get_theme_mod( $m . 'padding', '' ) );
		if ( '' !== $padding && '0 0 0 0' !== $padding ) {
			$css .= "{$w} .avozova-footer-menu-list > li > a{padding:{$padding};}";
		}

		/* Menu margin (whole menu) */
		$margin = avozova_fm_dimensions_to_css( get_theme_mod( $m . 'margin', '' ) );
		if ( '' !== $margin && '0 0 0 0' !== $margin ) {
			$css .= "{$w}{margin:{$margin};}";
		}

		/* CSS variables on the wrapper */
		$vars = '';

		/* Separator color: empty = same as the link color */
		$sep_color = sanitize_hex_color( (string) get_theme_mod( $m . 'separator_color', '' ) );
		if ( $sep_color ) {
			$vars .= "--avozova-footer-sep-color:{$sep_color};";
		} elseif ( $color ) {
			$vars .= "--avozova-footer-sep-color:{$color};";
		}

		if ( '' !== $vars ) {
			$css .= "{$w}{{$vars}}";
		}

		return $css;
	}
}

/**
 * Print the CSS in <head>.
 */
if ( ! function_exists( 'avozova_footer_menu_print_css' ) ) {

	function avozova_footer_menu_print_css() {

		$css = avozova_footer_menu_dynamic_css();

		if ( '' === $css ) {
			return;
		}

		echo '<style id="avozova-footer-menu-dynamic">' . wp_strip_all_tags( $css ) . '</style>' . "\n"; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- values sanitized above.
	}
}

add_action( 'wp_head', 'avozova_footer_menu_print_css', 20 );