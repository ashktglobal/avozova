<?php
/**
 * File: inc/dynamic-css/header/elements/search.php
 *
 * Avozova Theme - Dynamic CSS for Header Search Element
 *
 * Outputs dynamic CSS for the options that belong to the Search element
 * only: icon size and visibility.
 *
 * Colours (icon, background, border and their hover states), radius,
 * padding and margin of the search toggle button are not handled in this file.
 *
 * The CSS is printed by this file itself through the wp_head hook at the end.
 *
 * @package Avozova_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

if ( ! function_exists( 'avozova_generate_header_search_css' ) ) {

    /**
     * Generate Dynamic CSS for Search Component
     *
     * @return string Generated CSS
     */
    function avozova_generate_header_search_css() {

        $css = '';

        /* -----------------------------------------------------
         * 1. SEARCH ICON SIZE (kept between 10px and 60px,
         *    same as the Customizer slider and sanitize function)
         * ----------------------------------------------------- */
        $search_size = max( 10, min( 60, absint( get_theme_mod( 'avozova_search_size', 18 ) ) ) );

        $css .= '.avozova-search .avozova-search-toggle .avozova-search-icon{font-size:' . $search_size . 'px;}';

        /* -----------------------------------------------------
         * 2. VISIBILITY (1 = visible, 0 = hidden)
         *    Matches avozova_search_sanitize_visibility() and the
         *    default value (1) used in the Customizer setting.
         * ----------------------------------------------------- */
        $visibility = absint( get_theme_mod( 'avozova_search_visibility', 1 ) );

        if ( 0 === $visibility ) {
            $css .= '.avozova-search{display:none !important;}';
        }

        return $css;
    }
}

if ( ! function_exists( 'avozova_output_header_search_css' ) ) {

    /**
     * Print the search dynamic CSS inside <head>.
     * Priority 100 so it loads after the theme stylesheets.
     *
     * @return void
     */
    function avozova_output_header_search_css() {

        $css = avozova_generate_header_search_css();

        if ( '' === $css ) {
            return;
        }

        /* Every value is cast to an integer above; tags are stripped as a last safety net. */
        echo '<style id="avozova-search-dynamic-css">' . wp_strip_all_tags( $css ) . '</style>' . "\n";
    }
}

add_action( 'wp_head', 'avozova_output_header_search_css', 100 );