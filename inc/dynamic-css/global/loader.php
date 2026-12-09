<?php
/**
 * =========================================================
 * Avozova Theme - Global Dynamic CSS Sub-Master
 * =========================================================
 *
 * File: inc/dynamic-css/global/loader.php
 *
 * Requires the 4 Global panel modular output files —
 * mirrors inc/customizer/global/ structure.
 *
 * Container and Toggle options are provided by the premium
 * plugin and are intentionally not loaded here.
 *
 * @package Avozova
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}


/* =========================================================
 * REQUIRE MODULAR SUB-FILES
 * ========================================================= */

require_once get_theme_file_path( 'inc/dynamic-css/global/typography-options.php' );
require_once get_theme_file_path( 'inc/dynamic-css/global/color-options.php' );
require_once get_theme_file_path( 'inc/dynamic-css/global/button-options.php' );
require_once get_theme_file_path( 'inc/dynamic-css/global/divider-options.php' );