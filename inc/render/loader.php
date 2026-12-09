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

// Image ke mutabiq render folder ki sabhi files ke exact naam
$avozova_render_files = array(
    'blog-archive-render.php',
    'divider-render.php',
    'floating-actions.php',
    'search-page-header-render.php',
    'single-page-footer-render.php',
    'single-page-header-render.php',
    'single-post-footer-render.php',
    'single-post-header-render.php',
    'breadcrumb.php',
    'customizer-live-preview.php',
    'ticker.php',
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