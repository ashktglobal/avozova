<?php
/**
 * Avozova Theme - Footer Customizer Loader
 *
 * File: inc/customizer/footer/loader.php
 *
 * Loads all Footer Customizer components, controls, and assets (CSS/JS).
 *
 * The Footer Builder's front-end renderer is not loaded here: it lives in
 * inc/render/footer-builder-render.php and is loaded by inc/render/loader.php.
 *
 * @package Avozova
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}


/**
 * =========================================================
 * 1. FOOTER BUILDER, ROWS, WRAPPER & ELEMENTS (REQUIRE LOGIC)
 *
 * Loading order matters:
 * 1. Builder & Rows
 * 2. Wrapper (mirror of the Header loader: Rows, then Wrapper)
 * 3. Elements (inside elements/ subfolder)
 *
 * Note: index.php is intentionally not included.
 * =========================================================
 */

$avozova_footer_files = array(

	// Builder & core layout.
	'builder/builder.php',
	'builder.php',
	'rows.php',
	'wrapper.php',

	// Footer elements (inside elements/ subfolder).
	'elements/widgets.php',
	'elements/footer-menu.php',
	'elements/social.php',
	'elements/copyright.php',
	'elements/html.php',
	'elements/button.php',
);

foreach ( $avozova_footer_files as $avozova_footer_file ) {

	$avozova_footer_path = __DIR__ . '/' . $avozova_footer_file;

	if ( file_exists( $avozova_footer_path ) ) {
		require_once $avozova_footer_path;
	}
}

unset(
	$avozova_footer_files,
	$avozova_footer_file,
	$avozova_footer_path
);


/**
 * =========================================================
 * 2. FOOTER CUSTOMIZER ASSETS (ADMIN SIDE)
 * =========================================================
 */

if ( ! function_exists( 'avozova_footer_customizer_controls_assets' ) ) {

	/**
	 * Enqueue Customizer control styles & scripts for the Footer module.
	 */
	function avozova_footer_customizer_controls_assets() {

		$theme_dir = get_template_directory();
		$theme_uri = get_template_directory_uri();

		$css_rel = '/assets/css/customizer/footer/footer-options.css';
		$js_rel  = '/assets/js/customizer/footer/footer-options.js';

		// Footer Customizer CSS.
		$css_path = $theme_dir . $css_rel;

		if ( file_exists( $css_path ) ) {

			wp_enqueue_style(
				'avozova-footer-customizer-css',
				$theme_uri . $css_rel,
				array(),
				filemtime( $css_path )
			);
		}

		// Footer Customizer JavaScript.
		$js_path = $theme_dir . $js_rel;

		if ( file_exists( $js_path ) ) {

			wp_enqueue_script(
				'avozova-footer-customizer-js',
				$theme_uri . $js_rel,
				array( 'jquery', 'customize-controls' ),
				filemtime( $js_path ),
				true
			);
		}
	}

	add_action(
		'customize_controls_enqueue_scripts',
		'avozova_footer_customizer_controls_assets'
	);
}


/**
 * =========================================================
 * 3. FOOTER FRONTEND ASSETS (FRONTEND SIDE)
 * =========================================================
 */

if ( ! function_exists( 'avozova_footer_frontend_assets' ) ) {

	/**
	 * Enqueue frontend styles for the Footer module.
	 */
	function avozova_footer_frontend_assets() {

		$theme_dir = get_template_directory();
		$theme_uri = get_template_directory_uri();


		/*
		 * -----------------------------------------------------
		 * 3a. FRONTEND CSS
		 * -----------------------------------------------------
		 */

		$styles = array(
			'avozova-footer-frontend-css' => '/assets/css/footer.css',
		);

		foreach ( $styles as $handle => $rel ) {

			$css_path = $theme_dir . $rel;

			if ( file_exists( $css_path ) ) {

				wp_enqueue_style(
					$handle,
					$theme_uri . $rel,
					array(),
					filemtime( $css_path )
				);
			}
		}
	}

	add_action(
		'wp_enqueue_scripts',
		'avozova_footer_frontend_assets'
	);
}