<?php
/**
 * File: inc/customizer/avozova-customizer.php
 *
 * Avozova Theme - Customizer Main
 *
 * Main Customizer architecture and dependency loader.
 * Each module's own loader.php manages its PHP settings, CSS and JS.
 * Global Customizer CSS/JS (avozova-customizer.css/.js) is loaded by controls/loader.php.
 *
 * @package Avozova
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}


/* =========================================================
 * 1. LOAD CORE GLOBALS & HELPERS
 * (Sanitize and generic helpers now load via inc/shared/loader.php).
 *
 * social-helpers.php: shared defaults and sanitizers for the
 * header and footer Social Icons. It must load before the
 * header/footer loaders.
 *
 * avozova-pro-section.php: the "Avozova Pro" section at the top of
 * the Customizer. Not part of the WordPress.org zip.
 * ========================================================= */

$avozova_core_files = array(
	get_template_directory() . '/inc/customizer/social-helpers.php',
	get_template_directory() . '/inc/customizer/avozova-pro-section.php',
);

foreach ( $avozova_core_files as $avozova_core_file ) {
	if ( file_exists( $avozova_core_file ) ) {
		require_once $avozova_core_file;
	}
}


/* =========================================================
 * 2. LOAD ALL MODULE LOADERS
 * ========================================================= */

$avozova_customizer_loaders = array(
	get_template_directory() . '/inc/customizer/controls/loader.php',
	get_template_directory() . '/inc/customizer/global/loader.php',
	get_template_directory() . '/inc/customizer/general/loader.php',
	get_template_directory() . '/inc/customizer/post-types/loader.php',
	get_template_directory() . '/inc/customizer/components/loader.php',
	get_template_directory() . '/inc/customizer/site-identity/loader.php',
	get_template_directory() . '/inc/customizer/sidebar/loader.php',
	get_template_directory() . '/inc/customizer/header/loader.php',
	get_template_directory() . '/inc/customizer/footer/loader.php',
);

foreach ( $avozova_customizer_loaders as $avozova_customizer_loader ) {
	if ( file_exists( $avozova_customizer_loader ) ) {
		require_once $avozova_customizer_loader;
	}
}


/* =========================================================
 * 3. MAIN CUSTOMIZE REGISTER
 * ========================================================= */

function avozova_customize_register( $wp_customize ) {

	/* -----------------------------------------------------
	 * HEADER BUILDER & OPTIONS
	 * ----------------------------------------------------- */

	$wp_customize->add_section(
		'avozova_header',
		array(
			'title'    => __( 'Header', 'avozova' ),
			'priority' => 20,
		)
	);

	if ( function_exists( 'avozova_register_builder_customizer_controls' ) ) {
		avozova_register_builder_customizer_controls( $wp_customize );
	}

	if ( function_exists( 'avozova_register_primary_menu_customizer' ) ) {
		avozova_register_primary_menu_customizer( $wp_customize );
	}

	/* -----------------------------------------------------
	 * SIDEBAR
	 * Registers the Sidebar panel and its sections.
	 * Position in the root list is set in section 4.
	 * ----------------------------------------------------- */

	if ( function_exists( 'avozova_register_sidebar_options' ) ) {
		avozova_register_sidebar_options( $wp_customize );
	}

	/* -----------------------------------------------------
	 * FOOTER BUILDER & OPTIONS
	 * ----------------------------------------------------- */

	$wp_customize->add_section(
		'avozova_footer_builder',
		array(
			'title'    => __( 'Footer', 'avozova' ),
			'priority' => 60,
		)
	);

	if ( function_exists( 'avozova_register_footer_builder_customizer' ) ) {
		avozova_register_footer_builder_customizer( $wp_customize );
	}
}

add_action(
	'customize_register',
	'avozova_customize_register',
	10
);


/* =========================================================
 * 4. FINAL ORDER OF THE CUSTOMIZER ROOT LIST
 *
 * Each ID must match the section/panel ID registered by its
 * module. If an ID is not found, it is skipped and no priority
 * is applied.
 * ========================================================= */

function avozova_reorder_core_customizer_sections( $wp_customize ) {

	$avozova_priorities = array(
		'title_tagline'              => 5,  // Site Identity.
		'avozova_global_panel'       => 10, // Global.
		'avozova_header'             => 20, // Header.
		'nav_menus'                  => 30, // Menus.
		'avozova_general_settings'   => 40, // General.
		'avozova_post_types_panel'   => 50, // Post Types.
		'avozova_sidebar_panel'      => 55, // Sidebar.
		'avozova_footer_builder'     => 60, // Footer.
		'widgets'                    => 70, // Widgets.
		'static_front_page'          => 80, // Homepage Settings.
		'custom_css'                 => 90, // Additional CSS.
	);

	foreach ( $avozova_priorities as $id => $priority ) {

		$item = $wp_customize->get_section( $id );

		if ( ! $item ) {
			$item = $wp_customize->get_panel( $id );
		}

		if ( $item ) {
			$item->priority = $priority;
		}
	}
}

add_action(
	'customize_register',
	'avozova_reorder_core_customizer_sections',
	9999
);


/* =========================================================
 * 5. SMART ASSET RESOLUTION HELPER
 *
 * Helper only. Global Customizer CSS/JS is not enqueued here;
 * that is the job of controls/loader.php (avozova_customizer_core_assets),
 * so the same file is never loaded from two places.
 * ========================================================= */

if ( ! function_exists( 'avozova_enqueue_smart_customizer_asset' ) ) {

	/**
	 * Enqueues the first candidate path that exists.
	 * Returns false when none of the candidates is found.
	 *
	 * @param string       $handle     Asset handle.
	 * @param string       $type       'css' or 'js'.
	 * @param string|array $candidates Relative path(s) from the theme root, with a leading slash.
	 * @param array        $deps       Dependencies.
	 * @param bool         $in_footer  Load scripts in the footer.
	 * @return bool
	 */
	function avozova_enqueue_smart_customizer_asset( $handle, $type, $candidates, $deps = array(), $in_footer = true ) {

		$dir = get_template_directory();
		$uri = get_template_directory_uri();

		foreach ( (array) $candidates as $rel_path ) {

			if ( ! file_exists( $dir . $rel_path ) ) {
				continue;
			}

			$ver = filemtime( $dir . $rel_path );

			if ( 'css' === $type ) {
				wp_enqueue_style( $handle, $uri . $rel_path, $deps, $ver );
			} else {
				wp_enqueue_script( $handle, $uri . $rel_path, $deps, $ver, $in_footer );
			}

			return true;
		}

		return false;
	}
}


/* =========================================================
 * 6. HIDE ELEMENT SECTIONS FROM THE CUSTOMIZER ROOT LIST
 *
 * Sections whose ID starts with one of these prefixes are hidden
 * from the root list. They stay reachable through the sub-panel
 * gear triggers: :not(.open) keeps a section visible while it is open.
 * - avozova_header_     Header element sections and the main Off Canvas section.
 * - avozova_footer_     Footer element sections.
 * - avozova_off_canvas_ Off Canvas Header, Off Canvas Footer and Element Boxes.
 * ========================================================= */

if ( ! function_exists( 'avozova_hide_element_sections_from_root' ) ) {

	function avozova_hide_element_sections_from_root() {
		?>
		<style id="avozova-hide-element-sections">
			#customize-theme-controls .accordion-section[id^="accordion-section-avozova_header_"]:not(.open),
			#customize-theme-controls .accordion-section[id^="accordion-section-avozova_footer_"]:not(.open),
			#customize-theme-controls .accordion-section[id^="accordion-section-avozova_off_canvas_"]:not(.open) {
				display: none !important;
			}

			#customize-theme-controls #accordion-section-avozova_footer_builder,
			#customize-theme-controls #accordion-section-avozova_header_builder,
			#customize-theme-controls #accordion-section-avozova_header {
				display: block !important;
			}
		</style>
		<?php
	}
}

add_action( 'customize_controls_print_styles', 'avozova_hide_element_sections_from_root' );