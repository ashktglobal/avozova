<?php
/**
 * Avozova Customizer - General Master Controller
 *
 * File: inc/customizer/general/loader.php
 *
 * @package Avozova
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}


/**
 * =========================================================
 * 1. REGISTER GENERAL PANEL
 * =========================================================
 */

if ( ! function_exists( 'avozova_register_general_panel' ) ) {

	function avozova_register_general_panel( $wp_customize ) {
		$wp_customize->add_panel(
			'avozova_general_settings',
			array(
				'title'    => __( 'General', 'avozova' ),
				'priority' => 40,
			)
		);
	}

	add_action( 'customize_register', 'avozova_register_general_panel', 5 );
}


/**
 * =========================================================
 * 2. SUB-FILES & DEPENDENCIES (REQUIRE LOGIC)
 *
 * Har file file_exists check ke saath load hoti hai.
 * Sidebar loader apne module folder mein rehta hai, aur
 * require_once ki wajah se do baar load nahi hoga.
 *
 * Block Editor ab Pro plugin ke Global panel mein hai
 * (inc/customizer/global/block-editor-options.php).
 *
 * Scroll Navigation ab Floating Actions mein hai
 * (floating-actions-options.php). Purani scroll-navigation-options.php
 * is list se hata di gayi hai, taaki wahi settings aur section do baar
 * register na hon.
 * =========================================================
 */

$avozova_general_files = array(
	__DIR__ . '/breadcrumb-options.php',
	dirname( __DIR__ ) . '/sidebar/loader.php',
	__DIR__ . '/floating-actions-options.php',
	__DIR__ . '/accessibility-options.php',
	__DIR__ . '/misc-options.php',
);

foreach ( $avozova_general_files as $avozova_general_file ) {
	if ( file_exists( $avozova_general_file ) ) {
		require_once $avozova_general_file;
	}
}

unset( $avozova_general_files, $avozova_general_file );


/**
 * =========================================================
 * 3. GENERAL CUSTOMIZER ASSETS (ADMIN SIDE)
 * =========================================================
 */

if ( ! function_exists( 'avozova_general_customizer_controls_assets' ) ) {

	/**
	 * Enqueue Customizer control styles & scripts for the General module.
	 * Sirf wahi files load hoti hain jo disk par maujood hain.
	 */
	function avozova_general_customizer_controls_assets() {

		$theme_dir = get_template_directory();
		$theme_uri = get_template_directory_uri();

		$css_rel = '/assets/css/customizer/general/';
		$js_rel  = '/assets/js/customizer/general/';

		$styles = array(
			'avozova-general-customizer-css'    => array( 'general-options.css', array() ),
			'avozova-breadcrumb-options-css'    => array( 'breadcrumb-options.css', array() ),
			'avozova-accessibility-options-css' => array( 'accessibility-options.css', array() ),
		);

		$scripts = array(
			'avozova-general-customizer-js'    => 'general-options.js',
			'avozova-breadcrumb-options-js'    => 'breadcrumb-options.js',
			'avozova-accessibility-options-js' => 'accessibility-options.js',
		);

		foreach ( $styles as $handle => $item ) {
			$path = $theme_dir . $css_rel . $item[0];

			if ( file_exists( $path ) ) {
				wp_enqueue_style(
					$handle,
					$theme_uri . $css_rel . $item[0],
					$item[1],
					filemtime( $path )
				);
			}
		}

		foreach ( $scripts as $handle => $file ) {
			$path = $theme_dir . $js_rel . $file;

			if ( file_exists( $path ) ) {
				wp_enqueue_script(
					$handle,
					$theme_uri . $js_rel . $file,
					array( 'jquery', 'customize-controls' ),
					filemtime( $path ),
					true
				);
			}
		}
	}

	add_action( 'customize_controls_enqueue_scripts', 'avozova_general_customizer_controls_assets' );
}


/**
 * =========================================================
 * 4. GENERAL FRONTEND ASSETS (FRONTEND SIDE)
 * =========================================================
 */

if ( ! function_exists( 'avozova_general_frontend_assets' ) ) {

	/**
	 * Enqueue frontend styles & scripts for General components.
	 */
	function avozova_general_frontend_assets() {

		$theme_dir = get_template_directory();
		$theme_uri = get_template_directory_uri();

		// General frontend JS: pehle script.js (current naam), phir general.js.
		$js_candidates = array(
			'/assets/js/general/script.js',
			'/assets/js/general/general.js',
		);

		foreach ( $js_candidates as $js_rel ) {
			if ( file_exists( $theme_dir . $js_rel ) ) {
				wp_enqueue_script(
					'avozova-general-fe-js',
					$theme_uri . $js_rel,
					array( 'jquery' ),
					filemtime( $theme_dir . $js_rel ),
					true
				);
				break;
			}
		}
	}

	add_action( 'wp_enqueue_scripts', 'avozova_general_frontend_assets' );
}