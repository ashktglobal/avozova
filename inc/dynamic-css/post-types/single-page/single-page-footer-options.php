<?php
/**
 * File: inc/dynamic-css/post-types/single-page/single-page-footer-options.php
 *
 * Single Page Footer - Dynamic CSS
 *
 * Customizer file: inc/customizer/post-types/single-page-footer-options.php
 *
 * Only CSS output lives here. Same pattern as the Single Post Footer
 * (single-post-footer-options.php).
 * - Selectors : edit avozova_single_page_footer_css_selectors() below if a class name differs.
 * - The footer wrapper (.avozova-single-footer) is printed by avozova_single_page_footer_render()
 *   (inc/render/single-page-footer-render.php), inside the page card, under the content. page.php uses
 *   the same markup and CSS (assets/css/single-post.css) as single.php, so the class is the same.
 * - Post Meta prints the same classes as the Post Footer meta (.avozova-single-meta,
 *   .avozova-meta-item), so its base look is in assets/css/single-post.css.
 * - Shared helper (colour) : dynamic-css/post-types/single-post-options.php
 *
 * CSS-based settings handled here (prefix avozova_single_page_footer_):
 *   title_color            (Share Title colour, Pro plugin)
 *   design_bg              (background of the footer box)
 *   design_divider_color   (the line above Social Share, Pro plugin)
 *   design_meta_color      (colour of Post Meta)
 *   design_border_color    (border colour of the footer box)
 *   alignment              (left / center / right: meta row, Share Title and the share buttons)
 *
 * Pro settings (CSS comes from the Avozova Pro plugin, file with the same name
 * and path: inc/dynamic-css/post-types/single-page-footer-options.php):
 *   design_margin, design_padding, design_border_width, design_border_radius
 *
 * NOT handled here (PHP work in the render file, not CSS):
 *   the footer on / off (avozova_single_page_footer_toggle), Social Share / Post Meta and meta item
 *   on / off, the meta order, Divider Type, Date Type / Format and the Share Title text.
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
if ( ! function_exists( 'avozova_single_page_footer_css_selectors' ) ) {
    function avozova_single_page_footer_css_selectors() {
        return array(
            'footer'   => '#avozova-site .avozova-single-footer',
            // More specific than assets/css/single-post.css, so a saved colour wins.
            'title'    => '#avozova-site .avozova-single-footer .avozova-social-share-title',
            // The line above Social Share is the border-top of .avozova-social-share.
            'divider'  => '#avozova-site .avozova-single-footer .avozova-social-share',
            // The row of share buttons (a flex row, so alignment uses justify-content).
            'buttons'  => '#avozova-site .avozova-single-footer .avozova-social-share-buttons',
            // Post Meta (a flex row) and its text: the row, each item, the date and the author link.
            'meta_row' => '#avozova-site .avozova-single-footer .avozova-single-meta',
            'meta'     => '#avozova-site .avozova-single-footer .avozova-single-meta, '
                . '#avozova-site .avozova-single-footer .avozova-single-meta .avozova-meta-item, '
                . '#avozova-site .avozova-single-footer .avozova-single-meta time, '
                . '#avozova-site .avozova-single-footer .avozova-single-meta a',
        );
    }
}

/**
 * Build and print the Single Page Footer CSS.
 */
if ( ! function_exists( 'avozova_single_page_footer_dynamic_css' ) ) {
    function avozova_single_page_footer_dynamic_css() {

        if ( ! is_singular( 'page' ) ) {
            return;
        }

        // Footer switched off: nothing is printed on the page, so no CSS is needed.
        if ( ! wp_validate_boolean( get_theme_mod( 'avozova_single_page_footer_toggle', true ) ) ) {
            return;
        }

        $p   = 'avozova_single_page_footer';
        $sel = avozova_single_page_footer_css_selectors();
        $css = '';

        // 1. Footer box colours (only when the user saved a colour).
        // Margin, Padding, Border Width and Border Radius come from the Avozova Pro plugin.
        if ( function_exists( 'avozova_sidebar_css_color_set' ) ) {
            $bg = avozova_sidebar_css_color_set( $p . '_design_bg' );

            if ( '' !== $bg ) {
                $css .= $sel['footer'] . '{background-color:' . $bg . ';}';
            }

            // Border colour of the footer box (shows when a Border Width is set).
            $border_color = avozova_sidebar_css_color_set( $p . '_design_border_color' );

            if ( '' !== $border_color ) {
                $css .= $sel['footer'] . '{border-color:' . $border_color . ';}';
            }

            // 2. Divider: the line above Social Share.
            $divider = avozova_sidebar_css_color_set( $p . '_design_divider_color' );

            if ( '' !== $divider ) {
                $css .= $sel['divider'] . '{border-top-color:' . $divider . ';}';
            }
        }

        // 3. Colours of the texts (only when saved): Share Title and the meta row.
        if ( function_exists( 'avozova_single_post_color_css' ) ) {
            $css .= avozova_single_post_color_css( $sel['title'], $p . '_title_color' );
            $css .= avozova_single_post_color_css( $sel['meta'], $p . '_design_meta_color' );
        }

        // 4. Alignment (only when saved): text-align moves the Share Title, justify-content moves the
        // button row and the meta row. "safe" keeps the first item reachable when the row is wider
        // than the screen and scrolls sideways; the plain value before it is the fallback for older browsers.
        $alignment = get_theme_mod( $p . '_alignment', null );
        $flex_map  = array(
            'left'   => array( 'flex-start', 'flex-start' ),
            'center' => array( 'center', 'safe center' ),
            'right'  => array( 'flex-end', 'safe flex-end' ),
        );

        if ( is_string( $alignment ) && isset( $flex_map[ $alignment ] ) ) {

            $justify = 'justify-content:' . $flex_map[ $alignment ][0] . ';justify-content:' . $flex_map[ $alignment ][1] . ';';

            $css .= $sel['footer'] . '{text-align:' . $alignment . ';}';
            $css .= $sel['buttons'] . '{' . $justify . '}';
            $css .= $sel['meta_row'] . '{' . $justify . '}';
        }

        if ( '' === $css ) {
            return;
        }

        echo '<style id="avozova-single-page-footer-dynamic-css">' . wp_strip_all_tags( $css ) . '</style>' . "\n"; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- values are sanitized while building; tags stripped.
    }
}

add_action( 'wp_head', 'avozova_single_page_footer_dynamic_css', 99 );