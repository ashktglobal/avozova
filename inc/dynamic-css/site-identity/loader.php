<?php
/**
 * File: inc/dynamic-css/site-identity/loader.php
 *
 * Avozova Theme — Dynamic CSS: Site Identity Loader
 *
 * @package avozova
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$avozova_dynamic_site_identity_files = array(
	'site-identity',
);

foreach ( $avozova_dynamic_site_identity_files as $avozova_dynamic_site_identity_file ) {
	$avozova_dynamic_site_identity_path = __DIR__ . '/' . $avozova_dynamic_site_identity_file . '.php';

	if ( file_exists( $avozova_dynamic_site_identity_path ) ) {
		require_once $avozova_dynamic_site_identity_path;
	}
}

unset( $avozova_dynamic_site_identity_files, $avozova_dynamic_site_identity_file, $avozova_dynamic_site_identity_path );