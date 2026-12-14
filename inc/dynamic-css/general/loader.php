<?php
/**
 * File: inc/dynamic-css/general/loader.php
 *
 * Avozova Theme — Dynamic CSS: General Loader
 *
 * Block options now live in the Pro plugin's Global panel
 * (inc/dynamic-css/global/block-options.php).
 *
 * @package avozova
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

$avozova_dynamic_general_files = array(
    'breadcrumb-options',
    'floating-actions-options', // यहाँ नाम अपडेट कर दिया गया है
    'accessibility-options',
    'misc-options',
);

foreach ( $avozova_dynamic_general_files as $avozova_dynamic_general_file ) {

    $avozova_dynamic_general_path = __DIR__ . '/' . $avozova_dynamic_general_file . '.php';

    if ( file_exists( $avozova_dynamic_general_path ) ) {
        require_once $avozova_dynamic_general_path;
    }
}

unset(
    $avozova_dynamic_general_files,
    $avozova_dynamic_general_file,
    $avozova_dynamic_general_path
);