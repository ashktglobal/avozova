<?php
/**
 * Avozova Theme Customizer - Global Master Controller
 *
 * File: inc/customizer/global/loader.php
 *
 * @package Avozova
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}


/**
 * =========================================================
 * 1. REGISTER GLOBAL PANEL
 *
 * Priority 5 par register hota hai, taaki sub-files ke sections
 * (priority 10) is panel ke andar judh sakein.
 * =========================================================
 */

if ( ! function_exists( 'avozova_register_global_panel' ) ) {

    function avozova_register_global_panel( $wp_customize ) {

        $wp_customize->add_panel(
            'avozova_global_panel',
            array(
                'title'    => __( 'Global', 'avozova' ),
                'priority' => 10,
            )
        );
    }

    add_action(
        'customize_register',
        'avozova_register_global_panel',
        5
    );
}


/**
 * =========================================================
 * 2. GLOBAL SUB-FILES (REQUIRE LOGIC)
 *
 * file_exists check ke saath, taaki koi file missing ho to
 * poori site par fatal error na aaye.
 *
 * Note: Container aur Toggle options ab plugin (premium)
 * mein shift ho chuke hain, isliye yahan load nahi hote.
 * =========================================================
 */

$avozova_global_files = array(
    'typography-options.php',
    'color-options.php',
    'button-options.php',
    'divider-options.php',
);

foreach ( $avozova_global_files as $avozova_global_file ) {

    $avozova_global_path = __DIR__ . '/' . $avozova_global_file;

    if ( file_exists( $avozova_global_path ) ) {
        require_once $avozova_global_path;
    }
}

unset(
    $avozova_global_files,
    $avozova_global_file,
    $avozova_global_path
);


/**
 * =========================================================
 * 3. GLOBAL CUSTOMIZER ASSETS (ADMIN SIDE)
 * =========================================================
 */

if ( ! function_exists( 'avozova_global_customizer_controls_assets' ) ) {

    /**
     * Enqueue Customizer control styles & scripts for the Global module.
     * Sirf wahi files load hoti hain jo disk par maujood hain.
     */
    function avozova_global_customizer_controls_assets() {

        $theme_dir = get_template_directory();
        $theme_uri = get_template_directory_uri();

        $css_rel = '/assets/css/customizer/global/';
        $js_rel  = '/assets/js/customizer/global/';

        $styles = array(
            'avozova-global-typography-control-css' => 'typography-control.css',
            'avozova-global-color-customizer-css'   => 'color-options.css',
            'avozova-global-button-control-css'     => 'button-control.css',
        );

        $scripts = array(
            'avozova-global-typography-control-js' => 'typography-control.js',
            'avozova-global-color-customizer-js'   => 'color-options.js',
            'avozova-global-button-control-js'     => 'button-control.js',
            'avozova-global-customizer-js'         => 'global-options.js',
        );

        foreach ( $styles as $handle => $file ) {

            $path = $theme_dir . $css_rel . $file;

            if ( file_exists( $path ) ) {

                wp_enqueue_style(
                    $handle,
                    $theme_uri . $css_rel . $file,
                    array(),
                    filemtime( $path )
                );
            }
        }

        foreach ( $scripts as $handle => $file ) {

            $path = $theme_dir . $js_rel . $file;

            if ( file_exists( $path ) ) {

                wp_enqueue_script(
                    $handle,
                    $theme_uri . $js_rel . $file,
                    array( 'jquery', 'customize-controls' ),
                    filemtime( $path ),
                    true
                );
            }
        }
    }

    add_action(
        'customize_controls_enqueue_scripts',
        'avozova_global_customizer_controls_assets'
    );
}


/**
 * =========================================================
 * 4. GLOBAL FRONTEND ASSETS (FRONTEND SIDE)
 * =========================================================
 */

if ( ! function_exists( 'avozova_global_frontend_assets' ) ) {

    /**
     * Enqueue frontend styles for Global components.
     */
    function avozova_global_frontend_assets() {

        $theme_dir = get_template_directory();
        $theme_uri = get_template_directory_uri();

        $css_rel = '/assets/css/';

        $styles = array(
            'avozova-buttons-css'      => 'buttons.css',
            'avozova-social-icons-css' => 'social-icons.css',
        );

        foreach ( $styles as $handle => $file ) {

            $path = $theme_dir . $css_rel . $file;

            if ( file_exists( $path ) ) {

                wp_enqueue_style(
                    $handle,
                    $theme_uri . $css_rel . $file,
                    array(),
                    filemtime( $path )
                );
            }
        }
    }

    add_action(
        'wp_enqueue_scripts',
        'avozova_global_frontend_assets'
    );
}