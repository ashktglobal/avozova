<?php
/**
 * File: inc/shared/loader.php
 *
 * Avozova - Shared Components Loader
 *
 * Master loader for shared PHP files, CSS assets, and JS assets
 * used across both frontend and customizer.
 *
 * @package Avozova
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * =========================================================
 * 1. LOAD SHARED PHP FILES
 * =========================================================
 */
if ( ! function_exists( 'avozova_load_shared_components' ) ) {
    function avozova_load_shared_components() {
        $shared_dir = get_template_directory() . '/inc/shared/';

        $shared_files = array(
            'avozova-sanitize.php',
            'avozova-helpers.php',
            'avozova-visibility-css.php', // Device Visibility CSS (uses the sanitizer and breakpoints above).
            'avozova-icons.php',
            'avozova-divider.php',
            'avozova-boxes.php',
            'avozova-toggle.php',
            'breadcrumb.php',
            'block-areas.php',
            'widget-areas.php', // Central registry of all widget areas (header, footer, Pro).
            'page-settings.php', // Hide header / footer / sidebar / title on a single Page.
            'post-settings.php', // The same for a single blog post.
        );

        foreach ( $shared_files as $file ) {
            $file_path = $shared_dir . $file;
            if ( file_exists( $file_path ) ) {
                require_once $file_path;
            }
        }
    }
    avozova_load_shared_components();
}

/**
 * =========================================================
 * 2. ENQUEUE SHARED CSS & JS ASSETS
 * =========================================================
 */
if ( ! function_exists( 'avozova_enqueue_shared_assets' ) ) {
    function avozova_enqueue_shared_assets() {
        $uri     = get_template_directory_uri();
        $abs_dir = get_template_directory();

        // ---- A. Enqueue Shared CSS Stylesheets ----
        $css_dir        = '/assets/css/shared/';
        $styles_to_load = array(
            array( 'handle' => 'avozova-boxes',   'file' => 'avozova-boxes.css' ),
            array( 'handle' => 'avozova-divider', 'file' => 'avozova-divider.css' ),
            array( 'handle' => 'avozova-icons',   'file' => 'avozova-icons.css' ),
            array( 'handle' => 'avozova-toggle',  'file' => 'avozova-toggle.css' ),
        );

        foreach ( $styles_to_load as $style ) {
            $rel_path = $css_dir . $style['file'];
            $abs_path = $abs_dir . $rel_path;

            if ( file_exists( $abs_path ) ) {
                wp_enqueue_style(
                    $style['handle'],
                    $uri . $rel_path,
                    array(),
                    filemtime( $abs_path )
                );
            }
        }

        // ---- B. Enqueue Shared JavaScript Files ----
        $js_dir          = '/assets/js/shared/';
        $scripts_to_load = array(
            array( 'handle' => 'avozova-icons',  'file' => 'avozova-icons.js',  'deps' => array( 'jquery' ) ),
            array( 'handle' => 'avozova-toggle', 'file' => 'avozova-toggle.js', 'deps' => array( 'jquery' ) ),
        );

        // This one works with the Customizer controls, so it needs their script and stays off the website.
        if ( doing_action( 'customize_controls_enqueue_scripts' ) ) {
            $scripts_to_load[] = array( 'handle' => 'avozova-boxes', 'file' => 'avozova-boxes.js', 'deps' => array( 'jquery', 'customize-controls' ) );
        }

        foreach ( $scripts_to_load as $script ) {
            $rel_path = $js_dir . $script['file'];
            $abs_path = $abs_dir . $rel_path;

            if ( file_exists( $abs_path ) ) {
                wp_enqueue_script(
                    $script['handle'],
                    $uri . $rel_path,
                    $script['deps'],
                    filemtime( $abs_path ),
                    true // Load in footer
                );
            }
        }
    }

    add_action( 'wp_enqueue_scripts', 'avozova_enqueue_shared_assets' );
    add_action( 'customize_controls_enqueue_scripts', 'avozova_enqueue_shared_assets' );
}