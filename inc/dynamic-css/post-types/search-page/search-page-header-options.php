<?php
/**
 * File: inc/dynamic-css/post-types/search-page/search-page-header-options.php
 *
 * Avozova Theme - Search Page Header - Dynamic CSS
 *
 * Customizer file: inc/customizer/post-types/search-page/search-page-header-options.php
 * Render file: inc/render/search-page-header-render.php
 *
 * Header box: background, shadow.
 * Title: colour, text transform, font weight.
 *
 * Selector: the header inside the search section wrapper
 * (.avozova-search-results > .page-header, search.php).
 *
 * Pro settings (Border Color, Search Word Color, Results Count Color, Divider
 * Color, Margin, Padding, Border Width, Border Radius) are printed by the
 * Avozova Pro plugin (inc/dynamic-css/post-types/search-page/
 * search-page-header-options.php in the plugin), after this CSS.
 * The helper functions of this file are shared with the plugin.
 *
 * Alignment and Font Size are handled by search-page-options.php.
 *
 * @package AVOZOVA_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Read a theme mod, with fallback to its legacy Avozova ID.
 *
 * Shared with the Avozova Pro plugin.
 *
 * @param string $mod     Theme mod ID.
 * @param mixed  $default Default value.
 * @return mixed
 */
if ( ! function_exists( 'avozova_search_page_header_get_mod' ) ) {
    function avozova_search_page_header_get_mod( $mod, $default = '' ) {

        $value = get_theme_mod( $mod, null );

        if ( null !== $value ) {
            return $value;
        }

        if ( 0 === strpos( $mod, 'avozova_' ) ) {
            $legacy_mod = 'avozova_' . substr( $mod, 8 );
            $legacy     = get_theme_mod( $legacy_mod, null );

            if ( null !== $legacy ) {
                return $legacy;
            }
        }

        return $default;
    }
}

/**
 * Read one saved colour.
 *
 * Shared with the Avozova Pro plugin.
 *
 * @param string $mod Theme mod ID.
 * @return string
 */
if ( ! function_exists( 'avozova_search_page_header_get_color' ) ) {
    function avozova_search_page_header_get_color( $mod ) {

        $value = avozova_search_page_header_get_mod( $mod, '' );

        if ( ! is_string( $value ) || '' === trim( $value ) ) {
            return '';
        }

        $value = trim( $value );

        $hex = sanitize_hex_color( $value );

        if ( $hex ) {
            return $hex;
        }

        if ( function_exists( 'avozova_sanitize_color_val' ) ) {
            return (string) avozova_sanitize_color_val( $value );
        }

        return '';
    }
}

/**
 * Read a saved Dimensions value.
 *
 * Shared with the Avozova Pro plugin.
 *
 * @param string $mod Theme mod ID.
 * @return array
 */
if ( ! function_exists( 'avozova_search_page_header_get_box_value' ) ) {
    function avozova_search_page_header_get_box_value( $mod ) {

        $value = avozova_search_page_header_get_mod( $mod, '' );

        if ( is_string( $value ) ) {
            $value = json_decode( $value, true );
        }

        return is_array( $value ) ? $value : array();
    }
}

/**
 * Build declarations from a Dimensions value.
 *
 * Shared with the Avozova Pro plugin.
 *
 * @param array $value          Dimensions value.
 * @param array $map            Side => CSS property.
 * @param array $allowed_units  Allowed CSS units.
 * @param bool  $allow_negative Whether negative numbers are allowed.
 * @return string
 */
if ( ! function_exists( 'avozova_search_page_header_box_declarations' ) ) {
    function avozova_search_page_header_box_declarations( $value, $map, $allowed_units, $allow_negative ) {

        if ( empty( $value ) || empty( $allowed_units ) ) {
            return '';
        }

        $unit = isset( $value['unit'] ) ? (string) $value['unit'] : '';

        if ( ! in_array( $unit, $allowed_units, true ) ) {
            $unit = $allowed_units[0];
        }

        $css = '';

        foreach ( $map as $side => $property ) {

            if (
                ! isset( $value[ $side ] )
                || '' === $value[ $side ]
                || ! is_numeric( $value[ $side ] )
            ) {
                continue;
            }

            $number = (float) $value[ $side ];

            if ( ! $allow_negative && $number < 0 ) {
                continue;
            }

            $css .= $property . ':' . $number . $unit . ';';
        }

        return $css;
    }
}

/**
 * Build the Search Page Header CSS.
 *
 * @return string
 */
if ( ! function_exists( 'avozova_search_page_header_build_css' ) ) {
    function avozova_search_page_header_build_css() {

        $bg    = avozova_search_page_header_get_color( 'avozova_search_page_title_bg_color' );
        $title = avozova_search_page_header_get_color( 'avozova_search_page_title_color' );

        // Shadow.
        $shadow_map = array(
            'none'   => 'none',
            'soft'   => '0 2px 8px rgba(0,0,0,0.08)',
            'strong' => '0 8px 24px rgba(0,0,0,0.18)',
        );

        $shadow_key = (string) avozova_search_page_header_get_mod( 'avozova_search_page_header_design_shadow', 'default' );

        // Title typography.
        $text_transform = function_exists( 'avozova_search_page_header_get_field' )
            ? avozova_search_page_header_get_field( 'title', 'text_transform' )
            : 'default';

        $font_weight = function_exists( 'avozova_search_page_header_get_field' )
            ? avozova_search_page_header_get_field( 'title', 'font_weight' )
            : 'default';

        $base = ':is(#avozova-site, body) .avozova-search-results > .page-header';
        $css  = '';

        // Header box.
        $box = '';

        if ( '' !== $bg ) {
            $box .= '--avozova-color-surface:' . $bg . ';background:' . $bg . ' !important;';
        }

        if ( isset( $shadow_map[ $shadow_key ] ) ) {
            $box .= 'box-shadow:' . $shadow_map[ $shadow_key ] . ';';
        }

        if ( '' !== $box ) {
            $css .= $base . '{' . $box . '}';
        }

        // Title.
        $title_css = '';

        if ( '' !== $title ) {
            $title_css .= '--avozova-color-heading:' . $title . ';color:' . $title . ' !important;';
        }

        if ( '' !== $text_transform && 'default' !== $text_transform ) {
            $title_css .= 'text-transform:' . $text_transform . ';';
        }

        if ( '' !== $font_weight && 'default' !== $font_weight ) {
            $title_css .= 'font-weight:' . $font_weight . ';';
        }

        if ( '' !== $title_css ) {
            $css .= $base . ' .page-title{' . $title_css . '}';
        }

        return $css;
    }
}

/**
 * Attach the CSS to the Search stylesheet.
 *
 * @return void
 */
if ( ! function_exists( 'avozova_search_page_header_enqueue_css' ) ) {
    function avozova_search_page_header_enqueue_css() {

        if ( ! is_search() ) {
            return;
        }

        $css = avozova_search_page_header_build_css();

        if ( '' === $css ) {
            return;
        }

        wp_add_inline_style( 'avozova-search', wp_strip_all_tags( $css ) );
    }
}

add_action( 'wp_enqueue_scripts', 'avozova_search_page_header_enqueue_css', 20 );