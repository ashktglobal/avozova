<?php
/**
 * File: inc/dynamic-css/general/floating-actions-options.php
 *
 * Avozova - Floating Actions Dynamic CSS
 *
 * Customizer: inc/customizer/general/floating-actions-options.php
 * Renderer  : inc/render/floating-actions.php
 *
 * Prints the colours, icon size and position of the Floating Actions buttons,
 * and the default look of the buttons (margin 0, padding 10px, border 1px,
 * radius 4px).
 *
 * Margin, Padding, Border Width and Border Radius are Pro settings. Their CSS
 * is printed by the Avozova Pro plugin (inc/dynamic-css/general/
 * floating-actions-options.php in the plugin) after this CSS, so a saved Pro
 * value wins over the defaults here. The helper
 * avozova_floating_actions_box_css() stays in this file because the plugin
 * uses it.
 *
 * @package Avozova
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Read one saved colour.
 */
if ( ! function_exists( 'avozova_floating_actions_get_color' ) ) {
	function avozova_floating_actions_get_color( $mod, $default ) {

		$value = get_theme_mod( $mod, $default );
		$color = is_string( $value ) ? sanitize_hex_color( $value ) : '';

		return $color ? $color : $default;
	}
}

/**
 * Build declarations from a Dimensions table.
 *
 * Shared with the Avozova Pro plugin (margin, padding, border width and
 * border radius).
 */
if ( ! function_exists( 'avozova_floating_actions_box_css' ) ) {
	function avozova_floating_actions_box_css( $mod, $default_number, $map, $allowed_units ) {

		$value = get_theme_mod( $mod, null );

		if ( null === $value ) {
			$value = array(
				'top'    => $default_number,
				'right'  => $default_number,
				'bottom' => $default_number,
				'left'   => $default_number,
			);
		} elseif ( is_string( $value ) ) {
			$value = json_decode( $value, true );
		}

		if ( ! is_array( $value ) ) {
			return '';
		}

		$unit = isset( $value['unit'] ) ? (string) $value['unit'] : '';

		if ( ! in_array( $unit, $allowed_units, true ) ) {
			$unit = $allowed_units[0];
		}

		$css = '';

		foreach ( $map as $side => $property ) {

			if ( ! isset( $value[ $side ] ) || '' === $value[ $side ] || ! is_numeric( $value[ $side ] ) ) {
				continue;
			}

			$number = (float) $value[ $side ];

			// Negative values are allowed only for margins.
			if ( $number < 0 && 0 !== strpos( $property, 'margin' ) ) {
				continue;
			}

			$css .= $property . ':' . $number . $unit . ';';
		}

		return $css;
	}
}

/**
 * Build Floating Actions CSS.
 */
if ( ! function_exists( 'avozova_floating_actions_build_css' ) ) {
	function avozova_floating_actions_build_css() {

		$icon_color   = avozova_floating_actions_get_color( 'avozova_scroll_top_icon_color', '#ffffff' );
		$icon_hover   = avozova_floating_actions_get_color( 'avozova_scroll_top_icon_hover_color', '#ffffff' );
		$bg_color     = avozova_floating_actions_get_color( 'avozova_scroll_top_bg_color', '#0073aa' );
		$bg_hover     = avozova_floating_actions_get_color( 'avozova_scroll_top_bg_hover_color', '#005177' );
		$border_color = avozova_floating_actions_get_color( 'avozova_scroll_top_border_color', '#0073aa' );
		$border_hover = avozova_floating_actions_get_color( 'avozova_scroll_top_border_hover_color', '#005177' );

		$icon_size = min( 50, max( 10, absint( get_theme_mod( 'avozova_scroll_top_icon_size', 15 ) ) ) );

		$position = (string) get_theme_mod( 'avozova_scroll_top_position', 'right' );

		if ( ! in_array( $position, array( 'left', 'center', 'right' ), true ) ) {
			$position = 'right';
		}

		/*
		 * DOM selectors: must match the renderer markup
		 * (inc/render/floating-actions.php) and the base CSS.
		 */
		$container = 'body .avozova-scroll-navigation';
		$buttons   = $container . ' .avozova-scroll-top,' . $container . ' .avozova-scroll-bottom';
		$hover     = $container . ' .avozova-scroll-top:hover,' . $container . ' .avozova-scroll-bottom:hover';
		$icons     = $container . ' .avozova-scroll-top svg,' . $container . ' .avozova-scroll-bottom svg';

		$css = '';

		// Position of the whole container.
		if ( 'left' === $position ) {
			$css .= $container . '{left:24px;right:auto;}';
			$css .= '@media (max-width:480px){' . $container . '{left:16px;}}';
		} elseif ( 'center' === $position ) {
			$css .= $container . '{left:50%;right:auto;transform:translateX(-50%);}';
		}

		/*
		 * Buttons: colours and the default look. Margin, padding, border width
		 * and border radius are Pro settings: the plugin prints a saved value
		 * after this rule. Without a saved value (or without the plugin) these
		 * defaults stay, so border-style:solid never falls back to the browser's
		 * 3px "medium" border.
		 */
		$css .= $buttons . '{'
			. 'background-color:' . $bg_color . ';'
			. 'color:' . $icon_color . ';'
			. 'border-style:solid;'
			. 'border-color:' . $border_color . ';'
			. 'border-width:1px;'
			. 'border-radius:4px;'
			. 'margin:0;'
			. 'padding:10px;'
			. '}';

		// Hover.
		$css .= $hover . '{'
			. 'background-color:' . $bg_hover . ';'
			. 'color:' . $icon_hover . ';'
			. 'border-color:' . $border_hover . ';'
			. '}';

		// Icon size.
		$css .= $icons . '{width:' . $icon_size . 'px;height:' . $icon_size . 'px;}';

		return $css;
	}
}

/**
 * Attach Dynamic CSS to the Floating Actions stylesheet.
 */
if ( ! function_exists( 'avozova_floating_actions_enqueue_css' ) ) {
	function avozova_floating_actions_enqueue_css() {

		if (
			function_exists( 'avozova_floating_actions_ordered_keys' ) &&
			empty( avozova_floating_actions_ordered_keys() )
		) {
			return;
		}

		/*
		 * Handle: must match the Floating Actions stylesheet handle
		 * registered in functions.php.
		 */
		wp_add_inline_style(
			'avozova-floating-actions',
			wp_strip_all_tags( avozova_floating_actions_build_css() )
		);
	}
}

add_action( 'wp_enqueue_scripts', 'avozova_floating_actions_enqueue_css', 20 );