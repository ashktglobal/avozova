<?php
/**
 * File: inc/dynamic-css/footer/elements/social.php
 *
 * Avozova - Footer Social Icons Dynamic CSS
 *
 * File name - social.php
 * Location  - inc/dynamic-css/footer/social.php
 *
 * Reads the Customizer colour settings (avozova_footer_social_*) and prints
 * them as --avozova-social-* CSS variables on .avozova-footer-social-icons.
 * All layout and styling rules live in assets/css/social-icons.css, which is
 * shared with the header element. The header prints the same variable names on
 * .avozova-social-icons, so each element only sees its own values.
 *
 * Icon size, gap, margin, padding, border width and border radius are Pro
 * settings. Their CSS variables are printed by Avozova Pro
 * (inc/dynamic-css/footer/social.php in the plugin) on the same selector.
 *
 * @package Avozova
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}


/* =========================================================
 * 1. CSS GENERATOR
 * ========================================================= */

/**
 * Build the variables block for the Footer Social Icons element.
 *
 * @return string CSS, or an empty string when nothing is set.
 */
if ( ! function_exists( 'avozova_generate_footer_social_css' ) ) {

	function avozova_generate_footer_social_css() {

		$vars = '';

		$colors = array(
			'color'          => 'avozova_footer_social_color',
			'hover-color'    => 'avozova_footer_social_hover_color',
			'bg-color'       => 'avozova_footer_social_bg_color',
			'bg-hover-color' => 'avozova_footer_social_bg_hover_color',
		);

		foreach ( $colors as $name => $mod ) {
			$color = sanitize_hex_color( (string) get_theme_mod( $mod, '' ) );
			if ( $color ) {
				$vars .= '--avozova-social-' . $name . ':' . $color . ';';
			}
		}

		if ( '' === $vars ) {
			return '';
		}

		return '.avozova-footer-social-icons{' . $vars . '}';
	}
}


/* =========================================================
 * 2. FRONT-END OUTPUT
 * ========================================================= */

/**
 * Attach the generated variables to the shared Social Icons stylesheet.
 *
 * The handle must match the one used where social-icons.css is enqueued
 * (avozova_theme_enqueue_styles() in functions.php), and that stylesheet must
 * be registered before this runs (priority 20).
 */
if ( ! function_exists( 'avozova_footer_social_dynamic_css' ) ) {

	function avozova_footer_social_dynamic_css() {
		$handle = 'avozova-social-icons';

		$css = avozova_generate_footer_social_css();

		if ( '' !== $css ) {
			wp_add_inline_style( $handle, $css );
		}
	}
}

add_action( 'wp_enqueue_scripts', 'avozova_footer_social_dynamic_css', 20 );