<?php
/**
 * Avozova Theme - Off Canvas Element Boxes Dynamic CSS
 *
 * File: inc/dynamic-css/header/off-canvas/off-canvas-boxes.php
 *
 * Prints the CSS of the free settings of the "Element Boxes" Customizer
 * section. Every element of the Off Canvas sits in its own box
 * (.avozova-off-canvas__item, off-canvas.css section 10b).
 *
 * Free settings printed here:
 * - box_border_color  (border color of each box)
 * - divider_color     (color of the line between the elements; the line is
 *                      printed by template-parts/header/off-canvas.php when
 *                      "Item Divider" is on)
 *
 * All the other box and divider settings (style, width, gap, padding, margin,
 * border width, border style, border radius, background color, hover border
 * color, glow, divider thickness, length and opacity) are Pro settings. Their
 * CSS is printed by the Avozova Pro plugin
 * (inc/dynamic-css/header/off-canvas/off-canvas-boxes.php in the plugin).
 *
 * Customizer:
 * - inc/customizer/header/off-canvas/off-canvas-boxes.php (theme: section,
 *   tabs, the free Box Border Color and the free Divider Color)
 * - inc/customizer/header/off-canvas/off-canvas-boxes.php (Avozova Pro plugin:
 *   all the other box settings)
 *
 * Needs these helpers from inc/dynamic-css/header/off-canvas.php
 * (the main Off Canvas dynamic CSS file). When one of them is missing,
 * nothing is printed:
 * - avozova_off_canvas_resolve_color(), avozova_off_canvas_color_var()
 *
 * A setting that was never saved prints nothing, so the default of
 * off-canvas.css stays.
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
 * 1. BOXES CSS
 * ========================================================= */

if ( ! function_exists( 'avozova_off_canvas_boxes_css' ) ) :

	/**
	 * CSS of the free element box settings.
	 *
	 * @return string
	 */
	function avozova_off_canvas_boxes_css() {

		if (
			! function_exists( 'avozova_off_canvas_resolve_color' ) ||
			! function_exists( 'avozova_off_canvas_color_var' )
		) {
			return '';
		}

		$m   = 'avozova_off_canvas_';
		$css = '';


		/* -------------------------------------------------
		 * 1.1 BOX BORDER COLOR
		 * ------------------------------------------------- */

		$box_border_color = avozova_off_canvas_resolve_color( $m . 'box_border_color', '' );

		if ( '' !== $box_border_color ) {
			$css .= '.avozova-off-canvas__item{border-color:' . $box_border_color . ';}';
		}


		/* -------------------------------------------------
		 * 1.2 DIVIDER COLOR
		 * ------------------------------------------------- */

		/*
		 * Variable of the Divider component (avozova-divider.css). The default
		 * (drawer text color) is in off-canvas.css, section 16.
		 */
		$divider = avozova_off_canvas_color_var( $m . 'divider_color', '--avozova-divider-color' );

		if ( '' !== $divider ) {
			$css .= '.avozova-off-canvas__divider{' . $divider . '}';
		}

		return $css;
	}

endif;


/* =========================================================
 * 2. ATTACH DYNAMIC CSS
 * ========================================================= */

if ( ! function_exists( 'avozova_off_canvas_boxes_print_css' ) ) :

	/**
	 * Adds the box CSS to the Off Canvas stylesheet.
	 *
	 * @return void
	 */
	function avozova_off_canvas_boxes_print_css() {

		if ( ! wp_style_is( 'avozova-off-canvas', 'enqueued' ) ) {
			return;
		}

		$css = avozova_off_canvas_boxes_css();

		if ( '' !== $css ) {
			wp_add_inline_style( 'avozova-off-canvas', $css );
		}
	}

endif;

add_action( 'wp_enqueue_scripts', 'avozova_off_canvas_boxes_print_css', 21 );