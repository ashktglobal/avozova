<?php
/**
 * File: inc/dynamic-css/header/loader.php
 *
 * Avozova Theme — Dynamic CSS: Header Loader
 *
 * Loads all header dynamic CSS output files from here.
 * (Mirror of the Customizer header/loader.php.)
 *
 * @package avozova
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$avozova_dynamic_header_files = array(

	// Header Core.
	'rows',
	'wrapper',

	// Off-Canvas Panel & Sections.
	'off-canvas/off-canvas',
	'off-canvas/off-canvas-header',
	'off-canvas/off-canvas-footer',
	'off-canvas/off-canvas-boxes',

	// Header Elements.
	'elements/menu-toggle',
	'elements/primary-menu',
	'elements/search',
	'elements/social',
	'elements/widget',
);

foreach ( $avozova_dynamic_header_files as $avozova_dynamic_header_file ) {
	$avozova_dynamic_header_path = __DIR__ . '/' . $avozova_dynamic_header_file . '.php';

	if ( file_exists( $avozova_dynamic_header_path ) ) {
		require_once $avozova_dynamic_header_path;
	}
}

unset( $avozova_dynamic_header_files, $avozova_dynamic_header_file, $avozova_dynamic_header_path );