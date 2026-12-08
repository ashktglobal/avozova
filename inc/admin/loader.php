<?php
/**
 * Avozova - Admin Loader
 *
 * File: inc/admin/loader.php
 *
 * Loads the files that are needed only inside wp-admin (the boxes in the
 * page and post editors). functions.php requires this file only when
 * is_admin() is true, so visitors of the site never load these files.
 *
 * @package Avozova
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'avozova_load_admin_files' ) ) {

	/**
	 * Require every admin-only file listed below.
	 *
	 * @return void
	 */
	function avozova_load_admin_files() {

		$admin_dir = get_template_directory() . '/inc/admin/';

		$admin_files = array(
			'page-settings-box.php',
			'post-settings-box.php',
		);

		foreach ( $admin_files as $file ) {

			$file_path = $admin_dir . $file;

			if ( file_exists( $file_path ) ) {
				require_once $file_path;
			}
		}
	}

	avozova_load_admin_files();
}