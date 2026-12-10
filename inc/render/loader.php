<?php
/**
 * Render Folder Loader
 *
 * File: inc/render/loader.php
 *
 * Yeh file 'inc/render/' folder ki sabhi files ko saaf-saaf list
 * karke load karti hai.
 *
 * @package Avozova
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$avozova_render_files = array(

	// Header & Footer Builders.
	'header-builder-render.php',
	'footer-builder-render.php',

	// Single Post.
	'single-post-header-render.php',
	'single-post-footer-render.php',

	// Single Page.
	'single-page-header-render.php',
	'single-page-footer-render.php',

	// Archives & Search.
	'blog-archive-render.php',
	'search-page-header-render.php',

	// General / Global Elements.
	'divider-render.php',
	'floating-actions.php',

	// Components & Optional.
	'breadcrumb.php',
	'ticker.php',
	'customizer-live-preview.php',
);

foreach ( $avozova_render_files as $avozova_render_filename ) {
	$avozova_render_file_path = __DIR__ . '/' . $avozova_render_filename;

	if ( file_exists( $avozova_render_file_path ) ) {
		require_once $avozova_render_file_path;
	}
}

unset(
	$avozova_render_files,
	$avozova_render_filename,
	$avozova_render_file_path
);