<?php
/**
 * File: inc/dynamic-css/post-types/single-post/single-post-header-options.php
 *
 * Single Post Header - Dynamic CSS
 *
 * Customizer file: inc/customizer/post-types/single-post-header-options.php
 *
 * Only CSS output lives here.
 * - Selectors : edit avozova_single_post_header_css_selectors() below if a class name differs.
 * - Shared helpers (colour) : dynamic-css/post-types/single-post-options.php
 * - Gear drawer fields (choices, defaults, validated value) : inc/single-post-header-render.php
 *
 * CSS-based settings handled here (prefix avozova_single_post_header_):
 *   title_color, meta_color, title_alignment, meta_alignment, design_gap,
 *   design_bg, design_border_color,
 *   design_overlay_color, design_overlay_opacity   (Cover layout only),
 *   featured_image_ratio_type, featured_image_fit  (Featured Image gear drawer)
 *
 * Pro settings (CSS comes from the Avozova Pro plugin, file with the same name
 * and path: inc/dynamic-css/post-types/single-post-header-options.php):
 *   design_margin, design_padding, design_border_width, design_border_radius
 *
 * Title Alignment moves the title (text-align). Meta Alignment moves the meta row
 * (justify-content: the meta is a flex row, so text-align alone does not move it).
 * The old single setting "alignment" is only read as a fallback for sites that saved it before.
 *
 * NOT handled here (PHP work in inc/single-post-header-render.php, not CSS):
 *   show / hide of the header and of each element, elements order, meta order,
 *   the Header Layout itself and the Featured Image > Image Size (it picks the file WordPress prints).
 *
 * Cover layout: inc/single-post-header-render.php adds the class "avozova-single-header--cover"
 * to the header element and prints the featured image as its background-image (inline style).
 * This file only draws the overlay and the layering.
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
if ( ! function_exists( 'avozova_single_post_header_css_selectors' ) ) {
    function avozova_single_post_header_css_selectors() {
        return array(
            'header' => '#avozova-site .avozova-single-header',
            'cover'  => '#avozova-site .avozova-single-header--cover',
            'image'  => '#avozova-site .avozova-single-header .avozova-single-header-image img',
            // More specific than the Single Post > Post Title Color rule, so this one wins when saved.
            'title'  => '#avozova-site .avozova-single-header .avozova-single-title',
            // The meta row itself (a flex row): Alignment moves it with justify-content.
            'meta_row' => '#avozova-site .avozova-single-header .avozova-single-meta',
            // The meta items and the <time> of the date are listed too: another stylesheet can colour them
            // directly, and a colour set on an element beats one that is only inherited from .avozova-single-meta.
            'meta'   => '#avozova-site .avozova-single-header .avozova-single-meta, '
                . '#avozova-site .avozova-single-header .avozova-single-meta .avozova-meta-item, '
                . '#avozova-site .avozova-single-header .avozova-single-meta time, '
                . '#avozova-site .avozova-single-header .avozova-single-meta a',
        );
    }
}

/**
 * Hex colour + opacity (0-100) to an rgba() value.
 *
 * @param string $hex     Hex colour.
 * @param int    $opacity Opacity in percent.
 * @return string
 */
if ( ! function_exists( 'avozova_single_post_header_rgba' ) ) {
    function avozova_single_post_header_rgba( $hex, $opacity ) {

        $hex = sanitize_hex_color( $hex );

        if ( ! $hex ) {
            $hex = '#000000';
        }

        $hex = ltrim( $hex, '#' );

        if ( 3 === strlen( $hex ) ) {
            $hex = $hex[0] . $hex[0] . $hex[1] . $hex[1] . $hex[2] . $hex[2];
        }

        $opacity = min( 100, max( 0, (int) $opacity ) ) / 100;

        return 'rgba(' . hexdec( substr( $hex, 0, 2 ) ) . ',' . hexdec( substr( $hex, 2, 2 ) ) . ',' . hexdec( substr( $hex, 4, 2 ) ) . ',' . $opacity . ')';
    }
}

/**
 * Build and print the Single Post Header CSS.
 */
if ( ! function_exists( 'avozova_single_post_header_dynamic_css' ) ) {
    function avozova_single_post_header_dynamic_css() {

        if ( ! is_singular( 'post' ) ) {
            return;
        }

        $p   = 'avozova_single_post_header';
        $sel = avozova_single_post_header_css_selectors();
        $css = '';

        // 1. Box colours: background and border colour (only when saved).
        // Margin, Padding, Border Width and Border Radius come from the Avozova Pro plugin.
        if ( function_exists( 'avozova_sidebar_css_color_set' ) ) {

            $box = '';
            $bg  = avozova_sidebar_css_color_set( $p . '_design_bg' );

            if ( '' !== $bg ) {
                $box .= 'background-color:' . $bg . ';';
            }

            $border_color = avozova_sidebar_css_color_set( $p . '_design_border_color' );

            if ( '' !== $border_color ) {
                $box .= 'border-color:' . $border_color . ';';
            }

            if ( '' !== $box ) {
                $css .= $sel['header'] . '{' . $box . '}';
            }
        }

        // 2. Text colours.
        if ( function_exists( 'avozova_single_post_color_css' ) ) {
            $css .= avozova_single_post_color_css( $sel['title'], $p . '_title_color' );
            $css .= avozova_single_post_color_css( $sel['meta'], $p . '_meta_color' );
        }

        // 3. Alignment: Title and Meta each have their own setting (only when saved).
        // A site that only saved the old single "alignment" keeps that value for both until the
        // new settings are saved, so an existing look does not change.
        // Title: text-align. Meta is a flex row, so it needs justify-content: "safe" keeps the first
        // item reachable if the row is wider than the box; the plain value before it is the
        // fallback for older browsers.
        $old_alignment   = get_theme_mod( $p . '_alignment', null );
        $title_alignment = get_theme_mod( $p . '_title_alignment', null );
        $meta_alignment  = get_theme_mod( $p . '_meta_alignment', null );

        if ( null === $title_alignment ) {
            $title_alignment = $old_alignment;
        }

        if ( null === $meta_alignment ) {
            $meta_alignment = $old_alignment;
        }

        $flex_map = array(
            'left'   => array( 'flex-start', 'flex-start' ),
            'center' => array( 'center', 'safe center' ),
            'right'  => array( 'flex-end', 'safe flex-end' ),
        );

        if ( is_string( $title_alignment ) && isset( $flex_map[ $title_alignment ] ) ) {
            $css .= $sel['title'] . '{text-align:' . $title_alignment . ';}';
        }

        if ( is_string( $meta_alignment ) && isset( $flex_map[ $meta_alignment ] ) ) {
            $css .= $sel['meta_row'] . '{justify-content:' . $flex_map[ $meta_alignment ][0] . ';justify-content:' . $flex_map[ $meta_alignment ][1] . ';}';
        }

        // 4. Space between the header elements (only when saved).
        $gap = get_theme_mod( $p . '_design_gap', null );

        if ( null !== $gap && is_numeric( $gap ) ) {
            $css .= $sel['header'] . ' > * + *{margin-top:' . absint( $gap ) . 'px;}';
        }

        // 5. Featured Image gear drawer: ratio and fit (each only when saved).
        // The value is checked against the drawer choices by avozova_single_post_header_get_field().
        $ratios = array(
            '1-1'  => '1 / 1',
            '4-3'  => '4 / 3',
            '3-2'  => '3 / 2',
            '16-9' => '16 / 9',
        );

        if ( null !== get_theme_mod( $p . '_featured_image_ratio_type', null ) ) {
            $ratio = avozova_single_post_header_get_field( 'featured_image', 'ratio_type' );

            if ( 'original' === $ratio ) {
                // Each photo keeps its own shape.
                $css .= $sel['image'] . '{aspect-ratio:auto;height:auto;}';
            } elseif ( isset( $ratios[ $ratio ] ) ) {
                $css .= $sel['image'] . '{aspect-ratio:' . $ratios[ $ratio ] . ';}';
            }
        }

        if ( null !== get_theme_mod( $p . '_featured_image_fit', null ) ) {
            $css .= $sel['image'] . '{object-fit:' . avozova_single_post_header_get_field( 'featured_image', 'fit' ) . ';}';
        }

        // 6. Cover layout: image as background (set in the render function), overlay on top, content above the overlay.
        $overlay_color   = get_theme_mod( $p . '_design_overlay_color', '#000000' );
        $overlay_opacity = get_theme_mod( $p . '_design_overlay_opacity', 50 );

        $css .= $sel['cover'] . '{position:relative;background-size:cover;background-position:center;}';
        $css .= $sel['cover'] . '::before{content:"";position:absolute;top:0;right:0;bottom:0;left:0;'
            . 'background:' . avozova_single_post_header_rgba( $overlay_color, $overlay_opacity ) . ';pointer-events:none;}';
        $css .= $sel['cover'] . ' > *{position:relative;}';

        if ( '' === $css ) {
            return;
        }

        echo '<style id="avozova-single-post-header-dynamic-css">' . wp_strip_all_tags( $css ) . '</style>' . "\n"; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- values are sanitized while building; tags stripped.
    }
}

add_action( 'wp_head', 'avozova_single_post_header_dynamic_css', 99 );