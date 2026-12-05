
<?php
/**
 * Avozova - Sidebar Customizer Loader
 *
 * File: inc/customizer/sidebar/loader.php
 *
 * Both `inc/customizer/avozova-customizer.php` and `general/loader.php` load
 * this file with require_once, so it is never loaded twice. The main file
 * calls `avozova_register_sidebar_options()` inside
 * `avozova_customize_register()`, right after the Header.
 *
 * The function in this file first registers the 'avozova_sidebar_panel'
 * (Sidebar panel). The Main / Top / Bottom Sidebar sections live inside
 * that panel (avozova_sidebar_add_section() in common.php sets
 * 'panel' => 'avozova_sidebar_panel').
 *
 * The panel's place in the root list (priority 55) is set in
 * avozova_reorder_core_customizer_sections() in avozova-customizer.php.
 *
 * IMPORTANT: do NOT add a separate add_action( 'customize_register' ... ) here,
 * or the sections will be registered twice.
 *
 * Order matters: common.php must load first.
 *
 * The Top and Bottom Sidebar sections live in the Avozova Pro plugin
 * and hook onto the 'avozova_register_pro_sidebar_options' action below.
 *
 * Function names, action hooks, panel IDs and asset handles use Avozova prefix.
 *
 * @package Avozova
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}


/**
 * =========================================================
 * 1. SUB-FILES (REQUIRE LOGIC)
 *
 * With a file_exists check, so a missing file does not cause
 * a fatal error on the whole site.
 * =========================================================
 */

$avozova_sidebar_files = array(
	__DIR__ . '/common.php', // Must load first.
	__DIR__ . '/main.php',
);

foreach ( $avozova_sidebar_files as $avozova_sidebar_file ) {
	if ( file_exists( $avozova_sidebar_file ) ) {
		require_once $avozova_sidebar_file;
	}
}

unset( $avozova_sidebar_files, $avozova_sidebar_file );


/**
 * =========================================================
 * 2. SIDEBAR REGISTER CALLBACK
 * =========================================================
 */

if ( ! function_exists( 'avozova_register_sidebar_options' ) ) {

	/**
	 * Registers the Sidebar panel, then the Main Sidebar section,
	 * then lets the Pro plugin add the Top / Bottom sections.
	 *
	 * Called from avozova_customize_register()
	 * in inc/customizer/avozova-customizer.php.
	 *
	 * @param WP_Customize_Manager $wp_customize Customizer manager.
	 * @return void
	 */
	function avozova_register_sidebar_options( $wp_customize ) {

		// The panel must exist before the sections.
		if ( ! $wp_customize->get_panel( 'avozova_sidebar_panel' ) ) {
			$wp_customize->add_panel(
				'avozova_sidebar_panel',
				array(
					'title'       => __( 'Sidebar', 'avozova' ),
					'description' => __( 'Main, Top and Bottom sidebar settings.', 'avozova' ),
					'priority'    => 55,
				)
			);
		}

		if ( function_exists( 'avozova_sidebar_register_main' ) ) {
			avozova_sidebar_register_main( $wp_customize );
		}

		/**
		 * Allow the Pro plugin to register Top and Bottom Sidebar sections.
		 */
		do_action( 'avozova_register_pro_sidebar_options', $wp_customize );
	}
}


/**
 * =========================================================
 * 3. SIDEBAR CUSTOMIZER ASSETS (ADMIN SIDE)
 * =========================================================
 */

if ( ! function_exists( 'avozova_sidebar_customizer_controls_assets' ) ) {

	/**
	 * Enqueue Customizer control styles & scripts for the Sidebar module.
	 * Only files that exist on disk are loaded.
	 *
	 * @return void
	 */
	function avozova_sidebar_customizer_controls_assets() {

		$theme_dir = get_template_directory();
		$theme_uri = get_template_directory_uri();

		$css_rel = '/assets/css/customizer/sidebar/sidebar-options.css';
		$js_rel  = '/assets/js/customizer/sidebar/sidebar-options.js';

		if ( file_exists( $theme_dir . $css_rel ) ) {
			wp_enqueue_style(
				'avozova-sidebar-customizer-css',
				$theme_uri . $css_rel,
				array(),
				filemtime( $theme_dir . $css_rel )
			);
		}

		if ( file_exists( $theme_dir . $js_rel ) ) {
			wp_enqueue_script(
				'avozova-sidebar-customizer-js',
				$theme_uri . $js_rel,
				array( 'jquery', 'customize-controls' ),
				filemtime( $theme_dir . $js_rel ),
				true
			);
		}
	}

	add_action(
		'customize_controls_enqueue_scripts',
		'avozova_sidebar_customizer_controls_assets'
	);
}


/**
 * =========================================================
 * 4. SIDEBAR FRONTEND ASSETS (FRONTEND SIDE)
 * =========================================================
 */

if ( ! function_exists( 'avozova_sidebar_frontend_assets' ) ) {

	/**
	 * Enqueue frontend styles for the Sidebar layout.
	 *
	 * @return void
	 */
	function avozova_sidebar_frontend_assets() {

		$theme_dir = get_template_directory();
		$theme_uri = get_template_directory_uri();

		// Frontend CSS stays in the assets/css root, by rule.
		$css_rel = '/assets/css/sidebar.css';

		if ( file_exists( $theme_dir . $css_rel ) ) {
			wp_enqueue_style(
				'avozova-sidebar-frontend-css',
				$theme_uri . $css_rel,
				array(),
				filemtime( $theme_dir . $css_rel )
			);
		}
	}

	add_action(
		'wp_enqueue_scripts',
		'avozova_sidebar_frontend_assets'
	);
}
