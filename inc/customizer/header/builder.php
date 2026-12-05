<?php
/**
 * Avozova Theme - Header Builder Loader
 *
 * File: inc/customizer/header/builder.php
 *
 * Loads all Header Builder components from the builder/ folder.
 *
 * Row settings are handled separately by rows.php.
 * Frontend rendering is handled by renderer.php.
 *
 * @package Avozova
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}


/**
 * =========================================================
 * BUILDER FILES (REQUIRE LOGIC)
 *
 * The order is important:
 * 1. Element registry
 * 2. Default layout & sanitization
 * 3. Builder control
 * 4. Customizer registration
 * =========================================================
 */

$avozova_builder_files = array(
	'elements.php',
	'defaults.php',
	'sanitize.php',
	'control.php',
	'customizer.php',
);

foreach ( $avozova_builder_files as $avozova_builder_file ) {

	$avozova_builder_path = __DIR__ . '/builder/' . $avozova_builder_file;

	if ( file_exists( $avozova_builder_path ) ) {
		require_once $avozova_builder_path;
	} elseif ( defined( 'WP_DEBUG' ) && WP_DEBUG ) {
		error_log( 'Avozova header builder: missing file ' . $avozova_builder_path ); // phpcs:ignore WordPress.PHP.DevelopmentFunctions.error_log_error_log -- debug only.
	}
}

unset( $avozova_builder_files, $avozova_builder_file, $avozova_builder_path );