<?php
/**
 * Avozova - Floating Actions (Renderer)
 *
 * File: inc/render/floating-actions.php
 *
 * Logic only. The HTML lives in template-parts/floating-actions.php,
 * which receives the prepared buttons through $args['buttons'].
 *
 * Actions are listed in avozova_floating_actions_items(), which is the single
 * place to add a new Action later. The visible Actions and their order come
 * from the Customizer:
 *   {toggle}                                  on / off (Scroll to Top and Scroll to Bottom keep
 *                                             their old IDs: avozova_enable_scroll_top, avozova_enable_scroll_bottom)
 *   avozova_floating_actions_order              comma separated Action keys
 *   avozova_floating_actions_{key}_aria_label   Aria Label (gear drawer); empty = default
 *
 * HTML IDs and classes of the Scroll buttons are unchanged
 * (.avozova-scroll-navigation, #avozova-scroll-top, #avozova-scroll-bottom),
 * so script.js and the existing CSS keep working.
 *
 * @package Avozova
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}


/* =========================================================
 * 1. ACTION LIST
 * ========================================================= */

/**
 * Actions that can appear in Floating Actions.
 *
 * Key => label, toggle setting ID, toggle default, HTML id / class, icon name and aria label.
 *
 * @return array
 */
if ( ! function_exists( 'avozova_floating_actions_items' ) ) {
	function avozova_floating_actions_items() {

		return array(
			'scroll_top'    => array(
				'label'   => __( 'Scroll to Top', 'avozova' ),
				'toggle'  => 'avozova_enable_scroll_top',
				'default' => true,
				'id'      => 'avozova-scroll-top',
				'class'   => 'avozova-scroll-top',
				'icon'    => 'arrow-up',
				'aria'    => __( 'Scroll to top', 'avozova' ),
			),
			'scroll_bottom' => array(
				'label'   => __( 'Scroll to Bottom', 'avozova' ),
				'toggle'  => 'avozova_enable_scroll_bottom',
				'default' => false,
				'id'      => 'avozova-scroll-bottom',
				'class'   => 'avozova-scroll-bottom',
				'icon'    => 'arrow-down',
				'aria'    => __( 'Scroll to bottom', 'avozova' ),
			),
		);
	}
}


/* =========================================================
 * 2. ORDER AND VISIBILITY
 * ========================================================= */

/**
 * Action keys in the saved order, without the ones that are switched off.
 *
 * Unknown keys and duplicates are dropped and a key missing from the saved
 * value is appended, so an Action can never disappear because of a bad order value.
 *
 * @return string[]
 */
if ( ! function_exists( 'avozova_floating_actions_ordered_keys' ) ) {
	function avozova_floating_actions_ordered_keys() {

		$items   = avozova_floating_actions_items();
		$allowed = array_keys( $items );
		$saved   = array_map( 'trim', explode( ',', (string) get_theme_mod( 'avozova_floating_actions_order', implode( ',', $allowed ) ) ) );
		$keys    = array_values( array_unique( array_intersect( $saved, $allowed ) ) );
		$keys    = array_merge( $keys, array_diff( $allowed, $keys ) );

		$visible = array();

		foreach ( $keys as $key ) {
			if ( wp_validate_boolean( get_theme_mod( $items[ $key ]['toggle'], $items[ $key ]['default'] ) ) ) {
				$visible[] = $key;
			}
		}

		return $visible;
	}
}


/* =========================================================
 * 3. ICON
 * ========================================================= */

/**
 * Icon markup for one Action.
 *
 * Uses the theme icon set first. If the icon is missing or empty, a built-in
 * arrow is used instead, so the button never disappears or shows up empty.
 *
 * @param string $name Icon name, e.g. arrow-up.
 * @return string Safe SVG markup.
 */
if ( ! function_exists( 'avozova_floating_actions_get_icon' ) ) {
	function avozova_floating_actions_get_icon( $name ) {

		if ( function_exists( 'avozova_get_icon' ) && function_exists( 'avozova_kses_svg' ) ) {

			$icon = avozova_kses_svg( avozova_get_icon( $name ) );

			if ( is_string( $icon ) && '' !== trim( $icon ) ) {
				return $icon;
			}
		}

		// Debug help: tells which icon is missing when WP_DEBUG_LOG is on.
		if ( defined( 'WP_DEBUG' ) && WP_DEBUG ) {
			error_log( 'Avozova Floating Actions: icon "' . $name . '" not found, fallback arrow used.' ); // phpcs:ignore WordPress.PHP.DevelopmentFunctions.error_log_error_log
		}

		// Built-in fallback arrows (static markup, no user input).
		$fallback = array(
			'arrow-up'   => '<path d="M12 19V5M5 12l7-7 7 7"/>',
			'arrow-down' => '<path d="M12 5v14M5 12l7 7 7-7"/>',
		);

		if ( ! isset( $fallback[ $name ] ) ) {
			return '';
		}

		return '<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">'
			. $fallback[ $name ]
			. '</svg>';
	}
}


/* =========================================================
 * 4. RENDER
 * ========================================================= */

/**
 * Prepare the buttons and load the template part.
 *
 * @return void
 */
if ( ! function_exists( 'avozova_floating_actions_render' ) ) {
	function avozova_floating_actions_render() {

		static $printed = false;

		// Prevent duplicate output.
		if ( $printed ) {
			return;
		}

		$items   = avozova_floating_actions_items();
		$buttons = array();

		foreach ( avozova_floating_actions_ordered_keys() as $key ) {

			$item = $items[ $key ];
			$icon = avozova_floating_actions_get_icon( $item['icon'] );

			// Aria Label from the gear drawer; empty = the default label.
			$aria = trim( (string) get_theme_mod( 'avozova_floating_actions_' . $key . '_aria_label', '' ) );

			if ( '' === $aria ) {
				$aria = $item['aria'];
			}

			$buttons[] = array(
				'id'    => $item['id'],
				'class' => $item['class'],
				'aria'  => $aria,
				'icon'  => $icon,
			);
		}

		// No container when no Action is on.
		if ( empty( $buttons ) ) {
			return;
		}

		// The template part must exist, otherwise nothing would be printed.
		if ( '' === locate_template( 'template-parts/floating-actions.php' ) ) {

			if ( defined( 'WP_DEBUG' ) && WP_DEBUG ) {
				error_log( 'Avozova Floating Actions: template-parts/floating-actions.php not found.' ); // phpcs:ignore WordPress.PHP.DevelopmentFunctions.error_log_error_log
			}

			return;
		}

		$printed = true;

		get_template_part(
			'template-parts/floating-actions',
			null,
			array(
				'buttons' => $buttons,
			)
		);
	}
}


/* =========================================================
 * 5. HOOK
 *
 * Prints once in the footer. If another file already calls the
 * renderer on wp_footer, the static $printed flag prevents a second copy.
 * ========================================================= */

add_action( 'wp_footer', 'avozova_floating_actions_render', 20 );


/* =========================================================
 * 6. BACKWARD COMPATIBILITY
 *
 * Old function names, kept so existing calls (functions.php etc.) keep working.
 * ========================================================= */

if ( ! function_exists( 'avozova_render_footer_scroll_navigation' ) ) {
	function avozova_render_footer_scroll_navigation() {
		avozova_floating_actions_render();
	}
}

if ( ! function_exists( 'avozova_render_footer_scroll_top' ) ) {
	function avozova_render_footer_scroll_top() {
		avozova_floating_actions_render();
	}
}