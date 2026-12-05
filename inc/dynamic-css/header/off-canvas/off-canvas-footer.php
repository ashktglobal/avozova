<?php
/**
 * Avozova Theme - Off Canvas Footer Dynamic CSS
 *
 * File: inc/dynamic-css/header/off-canvas/off-canvas-footer.php
 *
 * Prints the CSS of the "Off Canvas Footer" Customizer section.
 *
 * Customizer:
 * inc/customizer/header/off-canvas/off-canvas-footer.php
 *
 * Needs these helpers from inc/dynamic-css/header/off-canvas.php
 * (the main Off Canvas dynamic CSS file). When one of them is missing,
 * nothing is printed:
 * - avozova_off_canvas_resolve_color()
 * - avozova_off_canvas_get_filled_sides()
 *
 * Settings read here (an empty value keeps the default of off-canvas.css,
 * section 9b):
 * - avozova_off_canvas_footer_text_color    Text color.
 * - avozova_off_canvas_footer_bg_color      Footer background color.
 * - avozova_off_canvas_footer_border_color  Top border color.
 * - avozova_off_canvas_footer_font_size     Font size in px (10 to 24).
 * - avozova_off_canvas_footer_border_width  Top border width in px (0 = none).
 * - avozova_off_canvas_footer_padding       Dimensions (top, right, bottom, left).
 * - avozova_off_canvas_footer_margin        Dimensions (top, right, bottom, left).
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
 * 1. FOOTER CSS
 * ========================================================= */

if ( ! function_exists( 'avozova_off_canvas_footer_css' ) ) :

	/**
	 * CSS of the footer settings. Only the values that were set are printed,
	 * so an empty setting keeps the default of off-canvas.css.
	 *
	 * @return string
	 */
	function avozova_off_canvas_footer_css() {

		if (
			! function_exists( 'avozova_off_canvas_resolve_color' ) ||
			! function_exists( 'avozova_off_canvas_get_filled_sides' )
		) {
			return '';
		}

		$box = '';

		/* Text color. */
		$text_color = avozova_off_canvas_resolve_color( 'avozova_off_canvas_footer_text_color', '' );

		if ( '' !== $text_color ) {
			$box .= 'color:' . $text_color . ';';
		}

		/* Background. */
		$bg = avozova_off_canvas_resolve_color( 'avozova_off_canvas_footer_bg_color', '' );

		if ( '' !== $bg ) {
			$box .= 'background-color:' . $bg . ';';
		}

		/* Font size. */
		$font_size = get_theme_mod( 'avozova_off_canvas_footer_font_size', '' );

		if ( '' !== $font_size && is_numeric( $font_size ) ) {
			$box .= 'font-size:' . min( 24, max( 10, (int) $font_size ) ) . 'px;';
		}

		/*
		 * Padding: only the sides that were filled in.
		 * off-canvas.css adds the phone home-bar space to the bottom padding
		 * (env(safe-area-inset-bottom)). A saved bottom value keeps that
		 * space, so the text stays clear of the home bar.
		 */
		foreach ( avozova_off_canvas_get_filled_sides( 'avozova_off_canvas_footer_padding' ) as $side => $value ) {

			if ( 'bottom' === $side ) {
				$box .= 'padding-bottom:calc(' . $value . ' + env(safe-area-inset-bottom, 0px));';
			} else {
				$box .= 'padding-' . $side . ':' . $value . ';';
			}
		}

		/* Margin: only the sides that were filled in. */
		$margin = avozova_off_canvas_get_filled_sides( 'avozova_off_canvas_footer_margin' );

		foreach ( $margin as $side => $value ) {
			$box .= 'margin-' . $side . ':' . $value . ';';
		}

		/*
		 * off-canvas.css gives the footer width:100%. A left or right margin
		 * on top of that pushes the footer out of the panel, so with a side
		 * margin the width becomes auto and the footer fills the space that
		 * is left (the inner wrapper is a flex column, items stretch).
		 */
		if ( isset( $margin['left'] ) || isset( $margin['right'] ) ) {
			$box .= 'width:auto;';
		}

		/* Top border: the default of off-canvas.css is 1px, so 0 must be printed too. */
		$border_width = get_theme_mod( 'avozova_off_canvas_footer_border_width', '' );

		if ( '' !== $border_width && is_numeric( $border_width ) ) {
			$box .= 'border-top-width:' . min( 10, (int) $border_width ) . 'px;';
		}

		$border_color = avozova_off_canvas_resolve_color( 'avozova_off_canvas_footer_border_color', '' );

		if ( '' !== $border_color ) {
			$box .= 'border-top-color:' . $border_color . ';';
		}

		return '' === $box
			? ''
			: '.avozova-off-canvas__footer{' . $box . '}';
	}

endif;


/* =========================================================
 * 2. ATTACH DYNAMIC CSS
 * ========================================================= */

if ( ! function_exists( 'avozova_off_canvas_footer_print_css' ) ) :

	/**
	 * Adds the footer CSS to the Off Canvas stylesheet.
	 *
	 * @return void
	 */
	function avozova_off_canvas_footer_print_css() {

		if ( ! wp_style_is( 'avozova-off-canvas', 'enqueued' ) ) {
			return;
		}

		$css = avozova_off_canvas_footer_css();

		if ( '' !== $css ) {
			wp_add_inline_style( 'avozova-off-canvas', $css );
		}
	}

endif;

add_action( 'wp_enqueue_scripts', 'avozova_off_canvas_footer_print_css', 21 );