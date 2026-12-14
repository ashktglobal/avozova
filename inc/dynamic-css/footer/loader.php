<?php
/**
 * File: inc/dynamic-css/footer/loader.php
 *
 * Avozova Theme — Dynamic CSS: Footer Loader
 *
 * Footer के सारे dynamic CSS आउटपुट फाइलें यहीं से लोड होती हैं।
 * (Customizer वाले footer/loader.php का मिरर)
 *
 * @package avozova
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$avozova_dynamic_footer_files = array(
	'wrapper',
	'rows',
	'elements/widgets',
	'elements/footer-menu',
	'elements/social',
	'elements/button',
	'elements/html',
	'elements/copyright',
);

foreach ( $avozova_dynamic_footer_files as $avozova_dynamic_footer_file ) {
	$avozova_dynamic_footer_path = __DIR__ . '/' . $avozova_dynamic_footer_file . '.php';

	if ( file_exists( $avozova_dynamic_footer_path ) ) {
		require_once $avozova_dynamic_footer_path;
	}
}

unset( $avozova_dynamic_footer_files, $avozova_dynamic_footer_file, $avozova_dynamic_footer_path );