<?php
/**
 * Site Identity Master Loader
 *
 * File: inc/customizer/site-identity/loader.php
 *
 * @package Avozova_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}


/**
 * =========================================================
 * 1. SUB-FILES (REQUIRE LOGIC)
 *
 * file_exists check ke saath, taaki file missing ho to
 * poori site par fatal error na aaye.
 * =========================================================
 */

$avozova_site_identity_file = __DIR__ . '/site-identity.php';

if ( file_exists( $avozova_site_identity_file ) ) {
	require_once $avozova_site_identity_file;
}

unset( $avozova_site_identity_file );


/**
 * =========================================================
 * 2. SITE IDENTITY CUSTOMIZER ASSETS (ADMIN SIDE)
 *
 * Har file pehle apne section folder mein dhoondhi jaati hai,
 * phir purani jagah par. Files section folder mein move karne ke
 * baad fallback paths hata sakte hain.
 * =========================================================
 */

if ( ! function_exists( 'avozova_site_identity_customizer_controls_assets' ) ) {

	/**
	 * Enqueue Customizer control styles & scripts for the Site Identity module.
	 */
	function avozova_site_identity_customizer_controls_assets() {

		$theme_dir = get_template_directory();
		$theme_uri = get_template_directory_uri();

		$css_candidates = array(
			'/assets/css/customizer/site-identity/site-identity.css',
			'/assets/css/customizer/site-identity.css',
			'/assets/css/site-identity.css',
		);

		$js_candidates = array(
			'/assets/js/customizer/site-identity/site-identity.js',
			'/assets/js/customizer/site-identity.js',
			'/assets/js/site-identity.js',
		);

		foreach ( $css_candidates as $rel ) {
			if ( file_exists( $theme_dir . $rel ) ) {
				wp_enqueue_style(
					'avozova-site-identity-customizer-css',
					$theme_uri . $rel,
					array(),
					filemtime( $theme_dir . $rel )
				);
				break;
			}
		}

		foreach ( $js_candidates as $rel ) {
			if ( file_exists( $theme_dir . $rel ) ) {
				wp_enqueue_script(
					'avozova-site-identity-customizer-js',
					$theme_uri . $rel,
					array( 'jquery', 'customize-controls' ),
					filemtime( $theme_dir . $rel ),
					true
				);
				break;
			}
		}
	}

	add_action( 'customize_controls_enqueue_scripts', 'avozova_site_identity_customizer_controls_assets' );
}