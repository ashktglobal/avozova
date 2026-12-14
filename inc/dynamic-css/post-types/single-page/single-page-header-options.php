<?php
/**
 * File: inc/dynamic-css/post-types/single-page/single-page-header-options.php
 *
 * Single Page Header - Dynamic CSS
 *
 * Customizer file: inc/customizer/post-types/single-page-header-options.php
 *
 * Only CSS output lives here. Same pattern as the Single Post Header
 * (single-post-header-options.php); a page has no meta, so there is no Meta Color / Meta Alignment.
 * - Selectors : edit avozova_single_page_header_css_selectors() below if a class name differs.
 *   page.php uses the same markup and CSS (assets/css/single-post.css) as single.php.
 * - Shared helpers (colour, rgba) : dynamic-css/post-types/single-post-options.php and
 *   single-post-header-options.php
 * - Gear drawer fields (choices, defaults, validated value) : inc/render/single-page-header-render.php
 *
 * CSS-based settings handled here (prefix avozova_single_page_header_):
 *   title_color, title_alignment, design_gap,
 *   design_bg, design_border_color,
 *   design_overlay_color, design_overlay_opacity   (Cover layout only),
 *   featured_image_ratio_type, featured_image_fit  (Featured Image gear drawer)
 *
 * Pro settings (CSS comes from the Avozova Pro plugin, file with the same name
 * and path: inc/dynamic-css/post-types/single-page-header-options.php):
 *   design_margin, design_padding, design_border_width, design_border_radius
 *
 * NOT handled here (PHP work in inc/render/single-page-header-render.php, not CSS):
 *   show / hide of the header and of each element, elements order, the Header Layout itself
 *   and the Featured Image > Image Size (it picks the file WordPress prints).
 *
 * Only a value the user really saved is applied, so the theme's own look stays untouched
 * until a setting is changed.
 *
 * @package Avozova
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * CSS selectors used by this file (one place to edit).
 */
if ( ! function_exists( 'avozova_single_page_header_css_selectors' ) ) {
    function avozova_single_page_header_css_selectors() {
        return array(
            'header' => '#avozova-site .avozova-single-header',
            'cover'  => '#avozova-site .avozova-single-header--cover',
            'image'  => '#avozova-site .avozova-single-header .avozova-single-header-image img',
            'title'  => '#avozova-site .avozova-single-header .avozova-single-title',
        );
    }
}

/**
 * Print a saved colour as one CSS property (only when saved and valid).
 * Used for Background and Border Color, which are theme settings.
 */
if ( ! function_exists( 'avozova_single_page_header_property_css' ) ) {
    function avozova_single_page_header_property_css( $selector, $property, $mod_name ) {

        $value = get_theme_mod( $mod_name, null );

        if ( ! is_string( $value ) || '' === trim( $value ) ) {
            return '';
        }

        $value = trim( $value );
        $color = sanitize_hex_color( $value );

        if ( ! $color && preg_match( '/^rgba?\(\s*\d{1,3}\s*,\s*\d{1,3}\s*,\s*\d{1,3}\s*(,\s*(0|1|0?\.\d+)\s*)?\)$/', $value ) ) {
            $color = $value;
        }

        if ( ! $color ) {
            return '';
        }

        return $selector . '{' . $property . ':' . $color . ';}';
    }
}

/**
 * Build and print the Single Page Header CSS.
 */
if ( ! function_exists( 'avozova_single_page_header_dynamic_css' ) ) {
    function avozova_single_page_header_dynamic_css() {

        if ( ! is_singular( 'page' ) ) {
            return;
        }

        $p   = 'avozova_single_page_header';
        $sel = avozova_single_page_header_css_selectors();
        $css = '';

        // 1. Box: background and border colour (Margin, Padding, Border Width and Radius come from Avozova Pro).
        $css .= avozova_single_page_header_property_css( $sel['header'], 'background-color', $p . '_design_bg' );
        $css .= avozova_single_page_header_property_css( $sel['header'], 'border-color', $p . '_design_border_color' );

        // 2. Title colour (only when saved).
        if ( function_exists( 'avozova_single_post_color_css' ) ) {
            $css .= avozova_single_post_color_css( $sel['title'], $p . '_title_color' );
        }

        // 3. Title alignment (only when saved).
        $title_alignment = get_theme_mod( $p . '_title_alignment', null );

        if ( in_array( $title_alignment, array( 'left', 'center', 'right' ), true ) ) {
            $css .= $sel['title'] . '{text-align:' . $title_alignment . ';}';
        }

        // 4. Space between the header elements (only when saved).
        $gap = get_theme_mod( $p . '_design_gap', null );

        if ( null !== $gap && is_numeric( $gap ) ) {
            $css .= $sel['header'] . ' > * + *{margin-top:' . absint( $gap ) . 'px;}';
        }

        // 5. Featured Image gear drawer: ratio and fit (each only when saved).
        // The value is checked against the drawer choices by avozova_single_page_header_get_field().
        $ratios = array(
            '1-1'  => '1 / 1',
            '4-3'  => '4 / 3',
            '3-2'  => '3 / 2',
            '16-9' => '16 / 9',
        );

        if ( null !== get_theme_mod( $p . '_featured_image_ratio_type', null ) ) {
            $ratio = avozova_single_page_header_get_field( 'featured_image', 'ratio_type' );

            if ( 'original' === $ratio ) {
                // Each photo keeps its own shape.
                $css .= $sel['image'] . '{aspect-ratio:auto;height:auto;}';
            } elseif ( isset( $ratios[ $ratio ] ) ) {
                $css .= $sel['image'] . '{aspect-ratio:' . $ratios[ $ratio ] . ';}';
            }
        }

        if ( null !== get_theme_mod( $p . '_featured_image_fit', null ) ) {
            $css .= $sel['image'] . '{object-fit:' . avozova_single_page_header_get_field( 'featured_image', 'fit' ) . ';}';
        }

        // 6. Cover layout: image as background (set in the render function), overlay on top, content above the overlay.
        if ( function_exists( 'avozova_single_post_header_rgba' ) ) {
            $overlay_color   = get_theme_mod( $p . '_design_overlay_color', '#000000' );
            $overlay_opacity = get_theme_mod( $p . '_design_overlay_opacity', 50 );

            $css .= $sel['cover'] . '{position:relative;background-size:cover;background-position:center;}';
            $css .= $sel['cover'] . '::before{content:"";position:absolute;top:0;right:0;bottom:0;left:0;'
                . 'background:' . avozova_single_post_header_rgba( $overlay_color, $overlay_opacity ) . ';pointer-events:none;}';
            $css .= $sel['cover'] . ' > *{position:relative;}';
        }

        if ( '' === $css ) {
            return;
        }

        echo '<style id="avozova-single-page-header-dynamic-css">' . wp_strip_all_tags( $css ) . '</style>' . "\n"; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- values are sanitized while building; tags stripped.
    }
}

add_action( 'wp_head', 'avozova_single_page_header_dynamic_css', 99 );