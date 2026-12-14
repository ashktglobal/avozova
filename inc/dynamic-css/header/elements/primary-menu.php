<?php
/**
 * File: inc/dynamic-css/header/elements/primary-menu.php
 *
 * Avozova Theme - Primary Menu Dynamic CSS
 *
 * Reads Primary Menu Customizer settings and prints them as front-end CSS.
 * Static (default) CSS lives in the theme stylesheet, not here.
 *
 * @package Avozova
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Dimensions (JSON or array) -> "T R B L" CSS value. Returns '' if invalid.
 */
if ( ! function_exists( 'avozova_pm_dimensions_to_css' ) ) {

	function avozova_pm_dimensions_to_css( $value ) {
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
 * Build the Primary Menu dynamic CSS string.
 *
 * @return string
 */
if ( ! function_exists( 'avozova_primary_menu_dynamic_css' ) ) {

	function avozova_primary_menu_dynamic_css() {

		$m   = 'avozova_primary_menu_';
		$w   = '.avozova-primary-menu-wrap';
		$css = '';

		/* Text / link color */
		$color = sanitize_hex_color( (string) get_theme_mod( $m . 'color', '' ) );
		if ( $color ) {
			$css .= "{$w} .avozova-menu > li > a{color:{$color};}";
		}

		/* Font size */
		$font = absint( get_theme_mod( $m . 'font_size', 16 ) );
		if ( $font > 0 ) {
			$css .= "{$w} .avozova-menu a{font-size:{$font}px;}";
		}

		/* Menu padding (links) */
		$padding = avozova_pm_dimensions_to_css( get_theme_mod( $m . 'padding', '' ) );
		if ( '' !== $padding ) {
			$css .= "{$w} .avozova-menu > li > a{padding:{$padding};}";
		}

		/* Menu margin (list items) */
		$margin = avozova_pm_dimensions_to_css( get_theme_mod( $m . 'margin', '' ) );
		if ( '' !== $margin && '0 0 0 0' !== $margin ) {
			$css .= "{$w} .avozova-menu > li{margin:{$margin};}";
		}

		/* Submenu background */
		$bg = sanitize_hex_color( (string) get_theme_mod( $m . 'submenu_bg', '' ) );
		if ( $bg ) {
			$css .= "{$w} .avozova-menu .sub-menu{background:{$bg};}";
		}

		/* Submenu top offset (+ hover bridge so the submenu doesn't close) */
		$offset = absint( get_theme_mod( $m . 'submenu_top_offset', 0 ) );
		if ( $offset > 0 ) {
			$css .= "{$w} .avozova-menu > li > .sub-menu{margin-top:{$offset}px;}";
			$css .= "{$w} .avozova-menu > li > .sub-menu::before{content:'';position:absolute;left:0;right:0;top:-{$offset}px;height:{$offset}px;}";
		}

		/* Submenu border: width + color */
		$bw = avozova_pm_dimensions_to_css( get_theme_mod( $m . 'border_width', '' ) );
		if ( '' !== $bw && '0 0 0 0' !== $bw ) {
			$bc   = sanitize_hex_color( (string) get_theme_mod( $m . 'border_color', '' ) );
			$bc   = $bc ? $bc : 'currentColor';
			$css .= "{$w} .avozova-menu .sub-menu{border-style:solid;border-width:{$bw};border-color:{$bc};}";
		}

		/* Submenu border radius */
		$br = avozova_pm_dimensions_to_css( get_theme_mod( $m . 'border_radius', '' ) );
		if ( '' !== $br && '0 0 0 0' !== $br ) {
			$css .= "{$w} .avozova-menu .sub-menu{border-radius:{$br};}";
		}

		/* Dropdown icon (+ / -): size + color.
		 * Written as CSS variables on :root, so the Header menu and the
		 * Off-Canvas menu (same icon rules in header-elements.css 1.7) both follow.
		 * The size is always ODD, so the plus stays exactly centered in its box. */
		$icon_size = absint( get_theme_mod( $m . 'icon_size', 23 ) );
		$icon_size = min( 41, max( 19, $icon_size ) );
		if ( 0 === $icon_size % 2 ) {
			++$icon_size;
		}
		$icon_color = sanitize_hex_color( (string) get_theme_mod( $m . 'icon_color', '' ) );

		/* Border color / width / radius: also drive the item boxes and the icon box
		 * (the submenu border above uses the same Customizer values). */
		$box_border = sanitize_hex_color( (string) get_theme_mod( $m . 'border_color', '' ) );

		$root_vars = '';
		if ( $box_border ) {
			$root_vars .= "--avozova-pm-border-color:{$box_border};";
		}
		/* Border width / radius: only when the Customizer value is not 0,
		 * so the default boxes (1px item box, 2px icon box, sharp) stay. */
		if ( '' !== $bw && '0 0 0 0' !== $bw && false === strpos( $bw, '%' ) ) {
			$root_vars .= "--avozova-pm-border-width:{$bw};";
		}
		if ( '' !== $br && '0 0 0 0' !== $br ) {
			$root_vars .= "--avozova-pm-border-radius:{$br};";
		}
		if ( 23 !== $icon_size ) {
			$root_vars .= "--avozova-pm-icon-size:{$icon_size}px;";
		}
		if ( $icon_color ) {
			$root_vars .= "--avozova-pm-icon-color:{$icon_color};";
		}
		if ( '' !== $root_vars ) {
			$css .= ':root{' . $root_vars . '}';
		}

		return $css;
	}
}

/**
 * Body classes for the Primary Menu style switches.
 * header-elements.css (section 1.9) turns them into the visual change.
 * Defaults (boxed items, boxed icon, fill on) add no class.
 */
if ( ! function_exists( 'avozova_primary_menu_body_classes' ) ) {

	function avozova_primary_menu_body_classes( $classes ) {

		$m = 'avozova_primary_menu_';

		if ( 'plain' === sanitize_key( get_theme_mod( $m . 'item_style', 'boxed' ) ) ) {
			$classes[] = 'avozova-pm-items-plain';
		}

		$icon_style = sanitize_key( get_theme_mod( $m . 'icon_style', 'box' ) );
		if ( 'plain' === $icon_style ) {
			$classes[] = 'avozova-pm-icon-plain';
		} elseif ( 'none' === $icon_style ) {
			$classes[] = 'avozova-pm-icon-none';
		}

		if ( ! rest_sanitize_boolean( get_theme_mod( $m . 'icon_fill', true ) ) ) {
			$classes[] = 'avozova-pm-fill-off';
		}

		return $classes;
	}
}

add_filter( 'body_class', 'avozova_primary_menu_body_classes' );

/**
 * Print the CSS in <head>.
 */
if ( ! function_exists( 'avozova_primary_menu_print_css' ) ) {

	function avozova_primary_menu_print_css() {

		$css = avozova_primary_menu_dynamic_css();

		if ( '' === $css ) {
			return;
		}

		echo '<style id="avozova-primary-menu-dynamic">' . wp_strip_all_tags( $css ) . '</style>' . "\n"; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- values sanitized above.
	}
}

add_action( 'wp_head', 'avozova_primary_menu_print_css', 20 );