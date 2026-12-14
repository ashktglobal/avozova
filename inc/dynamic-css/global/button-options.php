<?php
/**
 * File: inc/dynamic-css/global/button-options.php
 *
 * =========================================================
 * Avozova - Button Dynamic CSS
 * =========================================================
 *
 * Handles Global > Buttons options and their dynamic CSS output.
 *
 * REQUIRES the button-options file (shared helpers:
 * avozova_get_button_defaults, avozova_sanitize_button_preset,
 * avozova_button_dimension_to_css) to be loaded.
 *
 * @package Avozova
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}


/**
 * =========================================================
 * HELPERS PRESENT?
 * =========================================================
 */

if ( ! function_exists( 'avozova_button_helpers_ready' ) ) {

    function avozova_button_helpers_ready() {

        return function_exists( 'avozova_get_button_defaults' )
            && function_exists( 'avozova_sanitize_button_preset' )
            && function_exists( 'avozova_button_dimension_to_css' );
    }
}


/**
 * =========================================================
 * BODY CLASS (selected preset)
 * =========================================================
 *
 * Adds e.g. "avozova-btn-preset-3" to <body>. The live preview JS
 * swaps this same class, so frontend and preview stay identical.
 */

if ( ! function_exists( 'avozova_button_preset_body_class' ) ) {

    function avozova_button_preset_body_class( $classes ) {

        if ( ! avozova_button_helpers_ready() ) {
            return $classes;
        }

        $defaults = avozova_get_button_defaults();

        $classes[] = 'avozova-btn-' . avozova_sanitize_button_preset(
            get_theme_mod( 'avozova_button_preset', $defaults['avozova_button_preset'] )
        );

        return $classes;
    }
}

add_filter( 'body_class', 'avozova_button_preset_body_class' );


/**
 * =========================================================
 * BUILD BUTTON CSS
 * =========================================================
 */

if ( ! function_exists( 'avozova_get_button_css' ) ) {

    function avozova_get_button_css() {

        $defaults = avozova_get_button_defaults();

        /* ---------------------------------------------
         * Colors -> CSS variables (always with a fallback
         * to the default, never an empty variable)
         * --------------------------------------------- */

        $color_vars = array(
            'avozova_primary_btn_text_color'         => '--avozova-primary-btn-text',
            'avozova_primary_btn_text_hover_color'   => '--avozova-primary-btn-text-hover',
            'avozova_primary_btn_bg_color'           => '--avozova-primary-btn-bg',
            'avozova_primary_btn_bg_hover_color'     => '--avozova-primary-btn-bg-hover',
            'avozova_primary_btn_border_color'       => '--avozova-primary-btn-border',
            'avozova_primary_btn_border_hover_color' => '--avozova-primary-btn-border-hover',
        );

        $vars = array();

        foreach ( $color_vars as $setting_id => $var ) {

            $color        = sanitize_hex_color( get_theme_mod( $setting_id, $defaults[ $setting_id ] ) );
            $vars[ $var ] = $color ? $color : $defaults[ $setting_id ];
        }

        /* ---------------------------------------------
         * Box model -> CSS variables (only when set)
         * --------------------------------------------- */

        $dimension_vars = array(
            'avozova_primary_btn_padding'       => array( '--avozova-primary-btn-padding', false ),
            'avozova_primary_btn_margin'        => array( '--avozova-primary-btn-margin', true ),
            'avozova_primary_btn_border_width'  => array( '--avozova-primary-btn-border-width', false ),
            'avozova_primary_btn_border_radius' => array( '--avozova-primary-btn-border-radius', false ),
        );

        foreach ( $dimension_vars as $setting_id => $config ) {

            $value = avozova_button_dimension_to_css(
                get_theme_mod( $setting_id, '' ),
                $config[1]
            );

            if ( '' !== $value ) {
                $vars[ $config[0] ] = $value;
            }
        }

        $root = '';

        foreach ( $vars as $name => $value ) {
            $root .= $name . ':' . $value . ';';
        }

        /* ---------------------------------------------
         * Rules
         *
         * Scope: WordPress Button block. To style more
         * buttons, append selectors (for example
         * ".wp-element-button") to the lists below.
         *
         * No !important: a block's own colors (has-*-color,
         * is-style-outline) keep priority over the global
         * button style, which is the expected behaviour.
         * --------------------------------------------- */

        $css = <<<CSS
:root{{$root}}

.wp-block-button .wp-block-button__link{
    color:var(--avozova-primary-btn-text);
    background-color:var(--avozova-primary-btn-bg);
    border-style:solid;
    border-color:var(--avozova-primary-btn-border);
    border-width:var(--avozova-primary-btn-border-width,2px);
    border-radius:var(--avozova-primary-btn-border-radius,var(--avozova-preset-radius,0));
    padding:var(--avozova-primary-btn-padding,0.667em 1.333em);
    margin:var(--avozova-primary-btn-margin,0);
}

.wp-block-button .wp-block-button__link:hover{
    color:var(--avozova-primary-btn-text-hover);
    background-color:var(--avozova-primary-btn-bg-hover);
    border-color:var(--avozova-primary-btn-border-hover);
}

/* Presets: radius (1,4 = square | 2,5 = rounded | 3,6 = pill) */
body.avozova-btn-preset-2,
body.avozova-btn-preset-5{--avozova-preset-radius:8px;}
body.avozova-btn-preset-3,
body.avozova-btn-preset-6{--avozova-preset-radius:50px;}

/* Presets 4,5,6: outline (transparent fill, border color as text) */
body.avozova-btn-preset-4 .wp-block-button .wp-block-button__link,
body.avozova-btn-preset-5 .wp-block-button .wp-block-button__link,
body.avozova-btn-preset-6 .wp-block-button .wp-block-button__link{
    background-color:transparent;
    color:var(--avozova-primary-btn-border);
}

body.avozova-btn-preset-4 .wp-block-button .wp-block-button__link:hover,
body.avozova-btn-preset-5 .wp-block-button .wp-block-button__link:hover,
body.avozova-btn-preset-6 .wp-block-button .wp-block-button__link:hover{
    background-color:var(--avozova-primary-btn-bg-hover);
    color:var(--avozova-primary-btn-text-hover);
}
CSS;

        return $css;
    }
}


/**
 * =========================================================
 * OUTPUT BUTTON DYNAMIC CSS
 * =========================================================
 */

if ( ! function_exists( 'avozova_button_options_css' ) ) {

    function avozova_button_options_css() {

        if ( ! avozova_button_helpers_ready() ) {

            if ( defined( 'WP_DEBUG' ) && WP_DEBUG ) {
                error_log( 'Avozova: button helpers missing, load the button-options file before the button CSS file.' );
            }

            return;
        }

        // All values are already sanitized (hex, whitelisted preset, numeric dimensions).
        echo '<style type="text/css" id="avozova-button-options-css-output">' . "\n";
        echo avozova_get_button_css(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
        echo "\n</style>\n";
    }
}

add_action( 'wp_head', 'avozova_button_options_css', 20 );