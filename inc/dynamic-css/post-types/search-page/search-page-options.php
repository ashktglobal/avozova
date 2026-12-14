<?php
/**
 * File: inc/dynamic-css/post-types/search-page/search-page-options.php
 *
 * Search Page - Dynamic CSS
 *
 * Customizer file: inc/customizer/post-types/search-page/search-page-options.php
 *
 * HTML (search.php):
 *   .avozova-main-layout
 *     > .avozova-post-area.avozova-search-area
 *         > .avozova-search-results                 the search section (Search Results Wrapper)
 *             > header.page-header > h1.page-title > span
 *     > .avozova-sidebar
 *
 * The header is found by its place inside the search section
 * (.avozova-search-results > .page-header), so the "Nothing Found" header
 * (inside section.no-results) is not styled by these rules.
 *
 * @package AVOZOVA_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Read a saved colour (hex, rgb() or rgba()) from the Customizer.
 *
 * @param string $mod Theme modification ID.
 * @return string
 */
if ( ! function_exists( 'avozova_search_page_get_color' ) ) {
    function avozova_search_page_get_color( $mod ) {

        $value = trim( (string) get_theme_mod( $mod, '' ) );

        if ( '' === $value ) {
            return '';
        }

        $hex = sanitize_hex_color( $value );

        if ( $hex ) {
            return $hex;
        }

        if ( preg_match( '/^rgba?\(\s*\d{1,3}\s*,\s*\d{1,3}\s*,\s*\d{1,3}\s*(,\s*(0|1|0?\.\d+)\s*)?\)$/i', $value ) ) {
            return $value;
        }

        return '';
    }
}

if ( ! function_exists( 'avozova_search_page_dynamic_css' ) ) {

    /**
     * Print the Search Page dynamic CSS.
     *
     * @return void
     */
    function avozova_search_page_dynamic_css() {

        if ( ! is_search() ) {
            return;
        }

        $header = '#avozova-site .avozova-search-results > .page-header';
        $title  = $header . ' .page-title';
        $css    = '';

        // Alignment (only when saved).
        if (
            function_exists( 'avozova_sidebar_mod_is_set' )
            && avozova_sidebar_mod_is_set( 'avozova_search_page_title_align' )
        ) {
            $align = sanitize_key( (string) get_theme_mod( 'avozova_search_page_title_align', '' ) );

            if ( in_array( $align, array( 'left', 'center', 'right' ), true ) ) {
                $css .= $header . '{text-align:' . $align . ';}';
            }
        }

        // Font size (only when saved).
        if (
            function_exists( 'avozova_sidebar_mod_is_set' )
            && avozova_sidebar_mod_is_set( 'avozova_search_page_title_size' )
        ) {
            $size = min( 60, max( 14, absint( get_theme_mod( 'avozova_search_page_title_size', 0 ) ) ) );

            $css .= $title . '{font-size:' . $size . 'px;}';
        }

        // Colours (only when saved).
        $bg_color   = avozova_search_page_get_color( 'avozova_search_page_title_bg_color' );
        $text_color = avozova_search_page_get_color( 'avozova_search_page_title_color' );
        $word_color = avozova_search_page_get_color( 'avozova_search_page_title_highlight_color' );

        if ( '' !== $bg_color ) {
            $css .= $header . '{background:' . $bg_color . ' !important;}';
        }

        if ( '' !== $text_color ) {
            $css .= $title . '{color:' . $text_color . ' !important;}';
        }

        if ( '' !== $word_color ) {
            $css .= $title . ' span{color:' . $word_color . ' !important;}';
        }

        // Hide Top / Bottom Sidebar areas on the search page.
        if ( function_exists( 'avozova_sidebar_area_hide_css' ) ) {
            $css .= avozova_sidebar_area_hide_css( 'search', 'search' );
        }

        // Sidebar Layout exception.
        if (
            function_exists( 'avozova_sidebar_exception_css' )
            && function_exists( 'avozova_sidebar_layout_class' )
            && '' !== avozova_sidebar_layout_class( 'search' )
        ) {
            $css .= avozova_sidebar_exception_css( '#avozova-site .avozova-main-layout', 769 );
        }

        if ( '' === $css ) {
            return;
        }

        echo '<style id="avozova-search-page-dynamic-css">' . wp_strip_all_tags( $css ) . '</style>' . "\n"; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- values are sanitized while building; tags stripped.
    }
}

add_action( 'wp_head', 'avozova_search_page_dynamic_css', 99 );