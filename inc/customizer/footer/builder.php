<?php
/**
 * File: inc/customizer/footer/builder.php
 *
 * Avozova Theme - Footer Builder Loader
 *
 * Loads all Footer Builder components.
 *
 * @package Avozova
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Footer Builder directory.
 */
$avozova_footer_builder_dir = __DIR__ . '/builder/';


/**
 * =========================================================
 * 1. ELEMENTS & DEFAULT LAYOUT
 * =========================================================
 */
require_once $avozova_footer_builder_dir . 'elements.php';
require_once $avozova_footer_builder_dir . 'defaults.php';


/**
 * =========================================================
 * 2. SANITIZATION
 * =========================================================
 */
require_once $avozova_footer_builder_dir . 'sanitize.php';


/**
 * =========================================================
 * 3. BUILDER CONTROL
 * =========================================================
 */
require_once $avozova_footer_builder_dir . 'control.php';


/**
 * =========================================================
 * 4. CUSTOMIZER REGISTRATION
 * =========================================================
 */
require_once $avozova_footer_builder_dir . 'customizer.php';

unset( $avozova_footer_builder_dir );