<?php
/**
 * File: inc/dynamic-css/post-types/single-post/single-post-options.php
 *
 * Single Post - Dynamic CSS
 *
 * Customizer file: inc/customizer/post-types/single-post-options.php (section avozova_single_post_section)
 *
 * HTML (single.php, assets/css/single-post.css):
 *   .avozova-single-layout
 *     > .avozova-post-area.avozova-single-post-area
 *       > section.avozova-single-post         (Single Post Wrapper, Global > Wrapper)
 *         > article.avozova-single-post-card  (the post box styled here)
 *     > aside.avozova-sidebar
 *
 * Settings handled here:
 *   avozova_single_post_design_container_bg     (background of the post box)
 *   avozova_single_post_design_border_color     (border colour of the post box)
 *   avozova_single_post_sidebar_layout          (exception for single posts, see common.php)
 *   avozova_single_post_design_text_color       (text colour of the post content)
 *   avozova_single_post_design_heading_color    (H1-H6 colour inside the post content)
 *   avozova_single_post_design_link_color       (link colour inside the post content)
 *   avozova_single_post_design_link_hover_color (link hover / focus colour inside the post content)
 *
 * Pro settings (CSS comes from the Avozova Pro plugin, file with the same name
 * and path: inc/dynamic-css/post-types/single-post-options.php):
 *   avozova_single_post_design_outside_spacing  (margin of the post box)
 *   avozova_single_post_design_inside_spacing   (padding of the post box)
 *   avozova_single_post_design_border_width     (border width of the post box)
 *   avozova_single_post_design_border_radius    (corner radius of the post box)
 *
 * Title and Meta colours are not here: see single-post-header-options.php (Post Header).
 *   avozova_single_post_top_sidebar / _bottom_sidebar  (Hide the Top / Bottom Sidebar area)
 *
 * Shared helpers for the Single Post sub-panels (used by the dynamic CSS of Post Header,
 * Related Posts and Comments):
 *   avozova_single_post_box_css( $selector, $prefix )        bg, border color / width / radius, margin, padding
 *   avozova_single_post_color_css( $selector, $setting_id )   one text colour
 * (The helper is shared, so it is left as it is here. Each sub-panel's Pro dimension
 * settings are separated when that panel's files are split.)
 *
 * Only a value the user really saved is applied, so the theme's own look stays untouched
 * until a setting is changed.
 *
 * Not CSS (done in single.php): Post Title Area / Related Posts / Comments toggles and
 * whether the sidebar is printed at all.
 *
 * @package Avozova
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

if ( ! function_exists( 'avozova_single_post_dynamic_css' ) ) {

    /**
     * Print the Single Post dynamic CSS (single posts only).
     */
    function avozova_single_post_dynamic_css() {

        if ( ! is_singular( 'post' ) ) {
            return;
        }

        $article = '#avozova-site .avozova-single-post-card';
        $content = '#avozova-site .avozova-single-content';
        $css     = '';

        // Margin, Padding, Border Width and Border Radius of the post box come from the Avozova Pro plugin.

        // Background of the post box (only when the user saved a colour).
        if ( function_exists( 'avozova_sidebar_css_color_set' ) ) {
            $bg = avozova_sidebar_css_color_set( 'avozova_single_post_design_container_bg' );

            if ( '' !== $bg ) {
                $css .= $article . '{background-color:' . $bg . ';}';
            }
        }

        // Border colour of the post box (only when saved; shows when a Border Width is set).
        if ( function_exists( 'avozova_sidebar_css_color_set' ) ) {
            $border_color = avozova_sidebar_css_color_set( 'avozova_single_post_design_border_color' );

            if ( '' !== $border_color ) {
                $css .= $article . '{border-color:' . $border_color . ';}';
            }
        }

        // Text, Link and Link Hover colours of the post content (only when saved).
        // Title and Meta colours are set in Post Header (single-post-header-options.php).
        // Text colour goes on .avozova-single-content itself: single-post.css sets a colour
        // directly on it, so a colour on the article would never reach the text.
        if ( function_exists( 'avozova_single_post_color_css' ) ) {
            $css .= avozova_single_post_color_css( $content, 'avozova_single_post_design_text_color' );
            $css .= avozova_single_post_color_css(
                $content . ' h1,' . $content . ' h2,' . $content . ' h3,' . $content . ' h4,' . $content . ' h5,' . $content . ' h6',
                'avozova_single_post_design_heading_color'
            );
            $css .= avozova_single_post_color_css( $content . ' a', 'avozova_single_post_design_link_color' );
            $css .= avozova_single_post_color_css( $content . ' a:hover,' . $content . ' a:focus', 'avozova_single_post_design_link_hover_color' );
        }

        // Hide the Top / Bottom Sidebar area on single posts. "Default" is left to General.
        if ( function_exists( 'avozova_sidebar_area_hide_css' ) ) {
            $css .= avozova_sidebar_area_hide_css( 'single_post', 'single-post' );
        }

        // Sidebar Layout exception. single-post.css puts the sidebar under the post below 992px,
        // so the side-by-side rules start at 993px.
        // Printed only when single posts really have their own layout (a class is set).
        if ( function_exists( 'avozova_sidebar_exception_css' ) && '' !== avozova_sidebar_layout_class( 'single_post' ) ) {
            $css .= avozova_sidebar_exception_css( '#avozova-site .avozova-single-layout', 993 );
        }

        if ( '' === $css ) {
            return;
        }

        echo '<style id="avozova-single-post-dynamic-css">' . wp_strip_all_tags( $css ) . '</style>' . "\n"; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- values are sanitized while building; tags stripped.
    }
}

/**
 * Box CSS shared by the Single Post sub-panels.
 *
 * Reads these settings (all optional, only saved values are printed):
 *   {prefix}_design_bg, {prefix}_design_border_color, {prefix}_design_border_width,
 *   {prefix}_design_border_radius, {prefix}_design_margin, {prefix}_design_padding
 *
 * @param string $selector CSS selector of the box.
 * @param string $prefix   Setting prefix, e.g. avozova_related_posts.
 * @return string CSS rule, or an empty string when nothing was saved.
 */
if ( ! function_exists( 'avozova_single_post_box_css' ) ) {
    function avozova_single_post_box_css( $selector, $prefix ) {

        $decl = '';

        if ( function_exists( 'avozova_container_dimensions_declarations' ) ) {

            $decl .= avozova_container_dimensions_declarations(
                $prefix . '_design_margin',
                array(
                    'top'    => 'margin-top',
                    'right'  => 'margin-right',
                    'bottom' => 'margin-bottom',
                    'left'   => 'margin-left',
                ),
                true
            );

            $decl .= avozova_container_dimensions_declarations(
                $prefix . '_design_padding',
                array(
                    'top'    => 'padding-top',
                    'right'  => 'padding-right',
                    'bottom' => 'padding-bottom',
                    'left'   => 'padding-left',
                )
            );

            // Radius fields are corners: top = top-left, right = top-right,
            // bottom = bottom-right, left = bottom-left.
            $decl .= avozova_container_dimensions_declarations(
                $prefix . '_design_border_radius',
                array(
                    'top'    => 'border-top-left-radius',
                    'right'  => 'border-top-right-radius',
                    'bottom' => 'border-bottom-right-radius',
                    'left'   => 'border-bottom-left-radius',
                )
            );

            $width = avozova_container_dimensions_declarations(
                $prefix . '_design_border_width',
                array(
                    'top'    => 'border-top-width',
                    'right'  => 'border-right-width',
                    'bottom' => 'border-bottom-width',
                    'left'   => 'border-left-width',
                )
            );

            // A border width needs a border style to show up.
            if ( '' !== $width ) {
                $width .= 'border-style:solid;';
            }

            $decl .= $width;
        }

        if ( function_exists( 'avozova_sidebar_css_color_set' ) ) {

            $bg = avozova_sidebar_css_color_set( $prefix . '_design_bg' );

            if ( '' !== $bg ) {
                $decl .= 'background-color:' . $bg . ';';
            }

            $border_color = avozova_sidebar_css_color_set( $prefix . '_design_border_color' );

            if ( '' !== $border_color ) {
                $decl .= 'border-color:' . $border_color . ';';
            }
        }

        return '' === $decl ? '' : $selector . '{' . $decl . '}';
    }
}

/**
 * One text colour rule (only when the user saved a colour).
 *
 * @param string $selector   CSS selector(s).
 * @param string $setting_id Colour setting ID.
 * @return string
 */
if ( ! function_exists( 'avozova_single_post_color_css' ) ) {
    function avozova_single_post_color_css( $selector, $setting_id ) {

        if ( ! function_exists( 'avozova_sidebar_css_color_set' ) ) {
            return '';
        }

        $color = avozova_sidebar_css_color_set( $setting_id );

        return '' === $color ? '' : $selector . '{color:' . $color . ';}';
    }
}

add_action( 'wp_head', 'avozova_single_post_dynamic_css', 99 );