<?php
/**
 * File: inc/customizer/controls/loader.php
 *
 * Avozova Theme - Customizer Controls Loader
 *
 * Master dependency loader for pure Customizer-specific control classes
 * and their respective assets (CSS/JS).
 *
 * @package Avozova
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}


/**
 * =========================================================
 * 1. PURE CUSTOMIZER CONTROLS (PHP FILES)
 * =========================================================
 */

if ( ! function_exists( 'avozova_load_customizer_controls' ) ) {

    /**
     * Load all pure Customizer-specific control PHP files.
     *
     * @return void
     */
    function avozova_load_customizer_controls() {

        $controls_dir = get_template_directory() . '/inc/customizer/controls/';

        $control_files = array(
            'avozova-tabs.php',
            'avozova-alignment.php',
            'avozova-color.php',
            'avozova-dimensions.php',
            'avozova-drawer.php',
            'avozova-gradient.php',
            'avozova-icon-picker.php',
            'avozova-notice.php',
            'avozova-radio-card.php',
            'avozova-radio.php',
            'avozova-repeater.php',
            'avozova-responsive.php',
            'avozova-slider.php',
            'avozova-sortable.php',
            'avozova-subpanel.php',
            'avozova-visibility.php',
        );

        foreach ( $control_files as $file ) {
            $file_path = $controls_dir . $file;
            if ( file_exists( $file_path ) ) {
                require_once $file_path;
            }
        }
    }

    avozova_load_customizer_controls();
}


/**
 * =========================================================
 * 2. CORE CUSTOMIZER STYLES & SCRIPTS
 * =========================================================
 */

if ( ! function_exists( 'avozova_customizer_core_assets' ) ) {

    function avozova_customizer_core_assets() {

        $uri = get_template_directory_uri();

        $core_styles = array(
            'avozova-customizer-css'         => $uri . '/assets/css/customizer/avozova-customizer.css',
            'avozova-admin-style'            => $uri . '/assets/css/customizer/admin-style.css',
            'avozova-customizer-builder-css' => $uri . '/assets/css/customizer/customizer-builder.css',
        );

        foreach ( $core_styles as $handle => $url ) {
            $path = str_replace( get_template_directory_uri(), get_template_directory(), $url );
            if ( file_exists( $path ) ) {
                wp_enqueue_style( $handle, $url, array(), filemtime( $path ) );
            }
        }

        $core_scripts = array(
            array(
                'handle' => 'avozova-customizer-global',
                'path'   => '/assets/js/customizer/avozova-customizer.js',
                'deps'   => array( 'jquery', 'customize-controls' ),
            ),
            array(
                'handle' => 'avozova-builder-js',
                'path'   => '/assets/js/customizer/customizer-builder.js',
                'deps'   => array( 'jquery', 'jquery-ui-sortable', 'customize-controls' ),
            ),
        );

        foreach ( $core_scripts as $script ) {
            $abs_path = get_template_directory() . $script['path'];
            if ( file_exists( $abs_path ) ) {
                wp_enqueue_script(
                    $script['handle'],
                    $uri . $script['path'],
                    $script['deps'],
                    filemtime( $abs_path ),
                    true
                );
            }
        }
    }
}


/**
 * =========================================================
 * 3. REUSABLE CONTROL ASSETS (ADMIN SIDE)
 * =========================================================
 */

if ( ! function_exists( 'avozova_customizer_control_assets' ) ) {

    function avozova_customizer_control_assets() {

        avozova_customizer_core_assets();

        $uri     = get_template_directory_uri();
        $abs_dir = get_template_directory();

        $default_deps  = array( 'jquery', 'customize-controls' );
        $sortable_deps = array( 'jquery', 'jquery-ui-sortable', 'customize-controls' );

        $css_deps = wp_style_is( 'avozova-customizer-css', 'enqueued' )
            ? array( 'avozova-customizer-css' )
            : array();

        $controls = array(
            array(
                'file' => 'avozova-tabs',
                'css'  => 'avozova-tabs-css',
                'js'   => 'avozova-tabs-js',
                'deps' => $default_deps,
            ),
            array(
                'file' => 'avozova-dimensions',
                'css'  => 'avozova-dimensions-css',
                'js'   => 'avozova-dimensions-js',
                'deps' => $default_deps,
            ),
            array(
                'file' => 'avozova-slider',
                'css'  => 'avozova-slider-css',
                'js'   => 'avozova-slider-js',
                'deps' => $default_deps,
            ),
            array(
                'file' => 'avozova-radio-card',
                'css'  => 'avozova-radio-card-css',
                'js'   => 'avozova-radio-card-js',
                'deps' => $default_deps,
            ),
            array(
                'file' => 'avozova-notice',
                'css'  => 'avozova-notice-css',
                'js'   => '',
                'deps' => $default_deps,
            ),
            array(
                'file' => 'avozova-color',
                'css'  => 'avozova-color-control',
                'js'   => 'avozova-color-control',
                'deps' => array( 'jquery', 'wp-color-picker', 'customize-controls' ),
            ),
            array(
                'file' => 'avozova-gradient',
                'css'  => 'avozova-gradient-css',
                'js'   => 'avozova-gradient-js',
                'deps' => $default_deps,
            ),
            array(
                'file' => 'avozova-responsive',
                'css'  => 'avozova-responsive-css',
                'js'   => 'avozova-responsive-js',
                'deps' => $default_deps,
            ),
            array(
                'file' => 'avozova-visibility',
                'css'  => 'avozova-visibility-css',
                'js'   => 'avozova-visibility-js',
                'deps' => $default_deps,
            ),
            array(
                'file' => 'avozova-alignment',
                'css'  => 'avozova-alignment-css',
                'js'   => 'avozova-alignment-js',
                'deps' => $default_deps,
            ),
            array(
                'file' => 'avozova-icon-picker',
                'css'  => 'avozova-icon-picker-css',
                'js'   => 'avozova-icon-picker-js',
                'deps' => $default_deps,
            ),
            array(
                'file' => 'avozova-subpanel',
                'css'  => 'avozova-subpanel-style',
                'js'   => 'avozova-subpanel-script',
                'deps' => $default_deps,
            ),
            array(
                'file' => 'avozova-drawer',
                'css'  => 'avozova-drawer-style',
                'js'   => 'avozova-drawer-script',
                'deps' => $default_deps,
            ),
            array(
                'file' => 'avozova-radio',
                'css'  => 'avozova-radio-css',
                'js'   => 'avozova-radio-js',
                'deps' => $default_deps,
            ),
            array(
                'file' => 'avozova-sortable',
                'css'  => 'avozova-sortable-css',
                'js'   => 'avozova-sortable-js',
                'deps' => $sortable_deps,
            ),
            array(
                'file' => 'avozova-repeater',
                'css'  => 'avozova-repeater-css',
                'js'   => 'avozova-repeater-js',
                'deps' => $sortable_deps,
            ),
            array(
                'file' => 'avozova-wp-editor',
                'css'  => '',
                'js'   => 'avozova-wp-editor-js',
                'deps' => array( 'jquery', 'editor', 'customize-controls' ),
            ),
        );

        wp_enqueue_style( 'wp-color-picker' );

        foreach ( $controls as $control ) {

            if ( ! empty( $control['css'] ) ) {
                $rel_css = '/assets/css/customizer/controls/' . $control['file'] . '.css';
                $abs_css = $abs_dir . $rel_css;
                if ( file_exists( $abs_css ) ) {
                    wp_enqueue_style( $control['css'], $uri . $rel_css, $css_deps, filemtime( $abs_css ) );
                }
            }

            if ( ! empty( $control['js'] ) ) {
                $rel_js = '/assets/js/customizer/controls/' . $control['file'] . '.js';
                $abs_js = $abs_dir . $rel_js;
                if ( file_exists( $abs_js ) ) {
                    wp_enqueue_script( $control['js'], $uri . $rel_js, $control['deps'], filemtime( $abs_js ), true );
                }
            }
        }
    }

    add_action( 'customize_controls_enqueue_scripts', 'avozova_customizer_control_assets' );
}


/**
 * =========================================================
 * 4. GEAR ICON LOCALIZATION
 * =========================================================
 */

if ( ! function_exists( 'avozova_localize_customizer_controls' ) ) {

    function avozova_localize_customizer_controls() {

        if ( ! wp_script_is( 'avozova-subpanel-script', 'enqueued' ) ) {
            return;
        }

        $gear_icon = '';

        if ( function_exists( 'avozova_get_gear_icon_svg' ) ) {
            $gear_icon = avozova_get_gear_icon_svg();

            if ( function_exists( 'avozova_kses_svg' ) ) {
                $gear_icon = avozova_kses_svg( $gear_icon );
            }
        }

        wp_localize_script(
            'avozova-subpanel-script',
            'avozovaCustomizerData',
            array(
                'gearIcon' => is_string( $gear_icon ) ? $gear_icon : '',
            )
        );
    }

    add_action( 'customize_controls_enqueue_scripts', 'avozova_localize_customizer_controls', 20 );
}