<?php
/**
 * Avozova Theme - Off Canvas Header Dynamic CSS
 *
 * File: inc/dynamic-css/header/off-canvas/off-canvas-header.php
 *
 * Prints the CSS of the "Off Canvas Header" Customizer section.
 *
 * Customizer:
 * inc/customizer/header/off-canvas/off-canvas-header.php
 *
 * Needs these helpers from inc/dynamic-css/header/off-canvas.php
 * (the main Off Canvas dynamic CSS file). When one of them is missing,
 * nothing is printed:
 * - avozova_off_canvas_resolve_color()
 * - avozova_off_canvas_get_filled_sides()
 *
 * Settings read here (an empty value keeps the default of off-canvas.css,
 * section 9a):
 * - avozova_off_canvas_header_bg_color      Header background color.
 * - avozova_off_canvas_header_border_color  Bottom border color.
 * - avozova_off_canvas_header_border_width  Bottom border width in px (0 = none).
 * - avozova_off_canvas_header_padding       Dimensions (top, right, bottom, left).
 * - avozova_off_canvas_header_margin        Dimensions (top, right, bottom, left).
 *
 * Title color: the setting avozova_off_canvas_title_color is registered in the
 * customizer file above, but its CSS variable (--avozova-oc-title-color) is
 * printed by the main file (inc/dynamic-css/header/off-canvas.php, section 2.1).
 * It is not printed again here, so there is one source only.
 *
 * Stylesheet handle: avozova-off-canvas
 * Hook priority 21 = after the main Off Canvas CSS (priority 20).
 *
 * @package Avozova
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}


/* =========================================================
 * 1. HEADER CSS
 * ========================================================= */

if ( ! function_exists( 'avozova_off_canvas_header_css' ) ) :

	/**
	 * CSS of the header settings. Only the values that were set are printed,
	 * so an empty setting keeps the default of off-canvas.css.
	 *
	 * @return string
	 */
	function avozova_off_canvas_header_css() {

		if (
			! function_exists( 'avozova_off_canvas_resolve_color' ) ||
			! function_exists( 'avozova_off_canvas_get_filled_sides' )
		) {
			return '';
		}

		$box = '';

		/* Background. */
		$bg = avozova_off_canvas_resolve_color( 'avozova_off_canvas_header_bg_color', '' );

		if ( '' !== $bg ) {
			$box .= 'background-color:' . $bg . ';';
		}

		/* Padding: only the sides that were filled in. */
		foreach ( avozova_off_canvas_get_filled_sides( 'avozova_off_canvas_header_padding' ) as $side => $value ) {
			$box .= 'padding-' . $side . ':' . $value . ';';
		}

		/* Margin: only the sides that were filled in. */
		$margin = avozova_off_canvas_get_filled_sides( 'avozova_off_canvas_header_margin' );

		foreach ( $margin as $side => $value ) {
			$box .= 'margin-' . $side . ':' . $value . ';';
		}

		/*
		 * off-canvas.css gives the header width:100%. A left or right margin
		 * on top of that pushes the row out of the panel, so with a side
		 * margin the width becomes auto and the row fills the space that is
		 * left (the inner wrapper is a flex column, items stretch).
		 */
		if ( isset( $margin['left'] ) || isset( $margin['right'] ) ) {
			$box .= 'width:auto;';
		}

		/* Bottom border: printed only when a width above 0 is set. */
		$border_width = get_theme_mod( 'avozova_off_canvas_header_border_width', '' );

		if ( '' !== $border_width && is_numeric( $border_width ) && (int) $border_width > 0 ) {

			$border_color = avozova_off_canvas_resolve_color( 'avozova_off_canvas_header_border_color', '' );

			if ( '' === $border_color ) {
				$border_color = 'var(--avozova-color-border)';
			}

			$box .= 'border-bottom:' . min( 10, (int) $border_width ) . 'px solid ' . $border_color . ';';
		}

		return '' === $box
			? ''
			: '.avozova-off-canvas__header{' . $box . '}';
	}

endif;


/* =========================================================
 * 2. ATTACH DYNAMIC CSS
 * ========================================================= */

if ( ! function_exists( 'avozova_off_canvas_header_print_css' ) ) :

	/**
	 * Adds the header CSS to the Off Canvas stylesheet.
	 *
	 * @return void
	 */
	function avozova_off_canvas_header_print_css() {

		if ( ! wp_style_is( 'avozova-off-canvas', 'enqueued' ) ) {
			return;
		}

		$css = avozova_off_canvas_header_css();

		if ( '' !== $css ) {
			wp_add_inline_style( 'avozova-off-canvas', $css );
		}
	}

endif;

add_action( 'wp_enqueue_scripts', 'avozova_off_canvas_header_print_css', 21 );