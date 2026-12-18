<?php
/**
 * File: inc/customizer/header/loader.php
 *
 * Avozova Theme - Header Customizer Loader
 *
 * Loads all Header Customizer components, controls, and assets (CSS/JS).
 *
 * The Header Builder's front-end renderer is not loaded here: it lives in
 * inc/render/header-builder-render.php and is loaded by inc/render/loader.php.
 *
 * @package Avozova
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}


/**
 * =========================================================
 * 1. HEADER BUILDER, ROWS, WRAPPER & ELEMENTS (REQUIRE LOGIC)
 *
 * Loading order (mirror of the Footer loader):
 * 1. Builder
 * 2. Rows, then Wrapper
 * 3. Header elements & Off-Canvas
 *
 * Each entry lists the paths to try, in order; the first file that exists is loaded.
 * Night Mode and Language Switcher are Pro elements and are loaded by the Avozova Pro plugin.
 * =========================================================
 */

$avozova_header_files = array(

	// Header Builder.
	array( 'builder/builder.php', 'builder.php' ),

	// Header Core Logic.
	array( 'rows.php' ),
	array( 'wrapper.php' ),

	// Header Elements & Components.
	array( 'elements/site-identity.php', 'site-identity.php' ),
	array( 'elements/primary-menu.php', 'primary-menu.php' ),
	array( 'elements/social.php', 'social.php' ),
	array( 'elements/search.php', 'search.php' ),
	array( 'elements/html.php', 'html.php' ),
	array( 'elements/html-2.php', 'html-2.php' ),
	array( 'elements/button.php', 'button.php' ),
	array( 'elements/button-2.php', 'button-2.php' ),
	array( 'elements/widget.php', 'widget.php' ),
	array( 'elements/menu-toggle.php', 'menu-toggle.php' ),

	// Off-Canvas Panel & Sections.
	array( 'off-canvas/off-canvas.php', 'off-canvas.php', 'elements/off-canvas.php' ), // Loaded from off-canvas/ first, then header/, then elements/.
	array( 'off-canvas/off-canvas-header.php' ),
	array( 'off-canvas/off-canvas-footer.php' ),
	array( 'off-canvas/off-canvas-boxes.php' ),
);

foreach ( $avozova_header_files as $avozova_header_candidates ) {

	$avozova_header_found = false;

	foreach ( $avozova_header_candidates as $avozova_header_rel ) {

		$avozova_header_path = __DIR__ . '/' . $avozova_header_rel;

		if ( file_exists( $avozova_header_path ) ) {
			require_once $avozova_header_path;
			$avozova_header_found = true;
			break;
		}
	}

	if ( ! $avozova_header_found && defined( 'WP_DEBUG' ) && WP_DEBUG ) {
		error_log( 'Avozova header loader: missing file ' . $avozova_header_candidates[0] ); // phpcs:ignore WordPress.PHP.DevelopmentFunctions.error_log_error_log -- debug only.
	}
}

unset(
	$avozova_header_files,
	$avozova_header_candidates,
	$avozova_header_found,
	$avozova_header_rel,
	$avozova_header_path
);


/**
 * =========================================================
 * 2. HEADER CUSTOMIZER ASSETS (ADMIN SIDE)
 * =========================================================
 */

if ( ! function_exists( 'avozova_header_customizer_controls_assets' ) ) {

	/**
	 * Enqueue Header Customizer control styles and scripts.
	 */
	function avozova_header_customizer_controls_assets() {

		$theme_dir = get_template_directory();
		$theme_uri = get_template_directory_uri();

		// Header Customizer CSS files (handle => relative path).
		$styles = array(
			'avozova-header-customizer-css' => '/assets/css/customizer/header/header-options.css',
			'avozova-search-customizer-css' => '/assets/css/customizer/header/search.css',
		);

		foreach ( $styles as $handle => $css_rel ) {

			$css_path = $theme_dir . $css_rel;

			if ( file_exists( $css_path ) ) {

				wp_enqueue_style(
					$handle,
					$theme_uri . $css_rel,
					array(),
					filemtime( $css_path )
				);
			}
		}

		// Header Customizer JavaScript.
		$js_rel  = '/assets/js/customizer/header/header-options.js';
		$js_path = $theme_dir . $js_rel;

		if ( file_exists( $js_path ) ) {

			wp_enqueue_script(
				'avozova-header-customizer-js',
				$theme_uri . $js_rel,
				array( 'jquery', 'customize-controls' ),
				filemtime( $js_path ),
				true
			);
		}
	}

	add_action(
		'customize_controls_enqueue_scripts',
		'avozova_header_customizer_controls_assets'
	);
}


/**
 * =========================================================
 * 3. HEADER FRONTEND ASSETS (FRONTEND SIDE)
 *
 * The Off-Canvas CSS and JS are enqueued once, by functions.php.
 * =========================================================
 */

if ( ! function_exists( 'avozova_header_frontend_assets' ) ) {

	/**
	 * Enqueue the Header frontend stylesheet.
	 */
	function avozova_header_frontend_assets() {

		$theme_dir = get_template_directory();
		$theme_uri = get_template_directory_uri();

		$css_candidates = array(
			'/assets/css/header/header.css',
			'/assets/css/header.css',
		);

		foreach ( $css_candidates as $css_rel ) {

			$css_path = $theme_dir . $css_rel;

			if ( file_exists( $css_path ) ) {

				wp_enqueue_style(
					'avozova-header-frontend-css',
					$theme_uri . $css_rel,
					array(),
					filemtime( $css_path )
				);

				break;
			}
		}
	}

	add_action(
		'wp_enqueue_scripts',
		'avozova_header_frontend_assets'
	);
}


/**
 * =========================================================
 * 4. HEADER DEFAULT LAYOUT HELPER (FALLBACK)
 *
 * header.php reads the rows 'above', 'primary' and 'below'.
 * The fallback therefore uses the same row keys, and it uses the
 * Customizer default (avozova_default_header_builder) when that exists,
 * so the front end and the Customizer start from the same layout.
 * =========================================================
 */

if ( ! function_exists( 'avozova_get_default_header_layout' ) ) {

	/**
	 * Returns default header layout structure if not defined.
	 *
	 * @return array Header layout configuration.
	 */
	function avozova_get_default_header_layout() {

		static $running = false;

		// Guard: if avozova_default_header_builder() calls this function, do not loop.
		if ( ! $running && function_exists( 'avozova_default_header_builder' ) ) {

			$running = true;
			$layout  = avozova_default_header_builder();
			$running = false;

			if ( is_array( $layout ) && ! empty( $layout ) ) {
				return $layout;
			}
		}

		return array(
			'primary' => array(
				'left'   => array( 'site-identity' ),
				'center' => array(),
				'right'  => array( 'primary-menu' ),
			),
		);
	}
}