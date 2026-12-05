<?php
/**
 * Avozova Theme — Dynamic CSS: Sidebar Loader
 *
 * File: inc/dynamic-css/sidebar/loader.php
 *
 * Top and Bottom Sidebar dynamic CSS (top.php, bottom.php)
 * lives in the Avozova Pro plugin.
 *
 * The common.php collector looks for their builder functions.
 * If the Pro plugin is inactive, those functions are skipped silently.
 *
 * @package Avozova
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

$avozova_dynamic_sidebar_files = array(
    'common',
    'main',
);

foreach ( $avozova_dynamic_sidebar_files as $avozova_dynamic_sidebar_file ) {

    $avozova_dynamic_sidebar_path = __DIR__ . '/' . $avozova_dynamic_sidebar_file . '.php';

    if ( file_exists( $avozova_dynamic_sidebar_path ) ) {
        require_once $avozova_dynamic_sidebar_path;
    }
}

unset(
    $avozova_dynamic_sidebar_files,
    $avozova_dynamic_sidebar_file,
    $avozova_dynamic_sidebar_path
);