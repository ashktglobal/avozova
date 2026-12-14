<?php
/**
 * File: inc/dynamic-css/post-types/related-posts-options.php
 *
 * Related Posts - Dynamic CSS
 *
 * Customizer file: inc/customizer/post-types/related-posts-options.php
 *
 * Only CSS output lives here.
 * - Selectors : edit avozova_related_posts_css_selectors() below if a class name differs.
 * - Shared helpers (colour) : dynamic-css/post-types/single-post-options.php
 *
 * CSS-based settings handled here (prefix avozova_related_posts_):
 *   title_color,
 *   design_bg, design_border_color
 *
 * Pro settings (CSS comes from the Avozova Pro plugin, file with the same name
 * and path: inc/dynamic-css/post-types/related-posts-options.php):
 *   design_margin, design_padding, design_border_radius, design_border_width
 *
 * NOT handled here (template work in single.php, not CSS):
 *   show / hide of Related Posts, Number of Posts.
 *
 * Only a value the user really saved is applied, so the theme's own look stays untouched
 * until a setting is changed.
 *
 * @package Avozova_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * CSS selectors used by this file (one place to edit).
 */
if ( ! function_exists( 'avozova_related_posts_css_selectors' ) ) {
    function avozova_related_posts_css_selectors() {
        return array(
            'box'   => '#avozova-site .avozova-related-posts',
            'title' => '#avozova-site .avozova-related-posts .avozova-related-posts-title',
        );
    }
}

/**
 * Build and print the Related Posts CSS.
 */
if ( ! function_exists( 'avozova_related_posts_dynamic_css' ) ) {
    function avozova_related_posts_dynamic_css() {

        if ( ! is_singular( 'post' ) ) {
            return;
        }

        $p   = 'avozova_related_posts';
        $sel = avozova_related_posts_css_selectors();
        $css = '';

        // Box colours: background and border colour (only when saved).
        // Margin, Padding, Border Radius and Border Width come from the Avozova Pro plugin.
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
                $css .= $sel['box'] . '{' . $box . '}';
            }
        }

        // Title colour.
        if ( function_exists( 'avozova_single_post_color_css' ) ) {
            $css .= avozova_single_post_color_css( $sel['title'], $p . '_title_color' );
        }

        if ( '' === $css ) {
            return;
        }

        echo '<style id="avozova-related-posts-dynamic-css">' . wp_strip_all_tags( $css ) . '</style>' . "\n"; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- values are sanitized while building; tags stripped.
    }
}

add_action( 'wp_head', 'avozova_related_posts_dynamic_css', 99 );