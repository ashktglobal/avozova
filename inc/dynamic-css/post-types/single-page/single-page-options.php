<?php
/**
 * File: inc/dynamic-css/post-types/single-page/single-page-options.php
 *
 * Single Page - Dynamic CSS
 *
 * Customizer file: inc/customizer/post-types/single-page-options.php (section avozova_single_page_section)
 *
 * HTML (page.php, assets/css/single-post.css):
 *   .avozova-single-layout
 *     > .avozova-post-area.avozova-single-page-area
 *       > section.avozova-single-page          (Single Page Wrapper, Global > Wrapper)
 *         > article.avozova-single-post-card.avozova-single-page-card  (the page box styled here)
 *     > aside.avozova-sidebar
 *
 * Settings handled here:
 *   avozova_single_page_design_container_bg   (background of the page box)
 *   avozova_single_page_design_border_color   (border colour of the page box)
 *   avozova_single_page_design_text_color       (text colour of the page content)
 *   avozova_single_page_design_heading_color    (H1-H6 colour inside the page content)
 *   avozova_single_page_design_link_color       (link colour inside the page content)
 *   avozova_single_page_design_link_hover_color (link hover / focus colour inside the page content)
 *   avozova_single_page_sidebar_layout        (exception for single pages, see common.php)
 *   avozova_single_page_top_sidebar / _bottom_sidebar  (Hide the Top / Bottom Sidebar area)
 *
 * Pro settings: Margin, Padding, Border Width and Border Radius of the page box
 * (avozova_single_page_design_margin / _padding / _border_width / _border_radius)
 * are printed by the Avozova Pro plugin (inc/dynamic-css/post-types/
 * single-page-options.php in the plugin), after this CSS. They have no default
 * look (empty / 0), so nothing is printed here for them.
 *
 * Title colour is not here: see single-page-header-options.php (Page Header).
 * Shared helper (one text colour rule): avozova_single_post_color_css() in
 * dynamic-css/post-types/single-post-options.php.
 * The helper avozova_container_dimensions_declarations() (Global > Container dynamic
 * CSS) is used by the plugin.
 *
 * Only a value the user really saved is applied, so the theme's own look stays untouched
 * until a setting is changed.
 *
 * Not CSS (done in page.php): Page Header / Page Footer switches and whether the sidebar is
 * printed at all.
 *
 * @package Avozova
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

if ( ! function_exists( 'avozova_single_page_dynamic_css' ) ) {

    /**
     * Print the Single Page dynamic CSS (pages only).
     */
    function avozova_single_page_dynamic_css() {

        if ( ! is_singular( 'page' ) ) {
            return;
        }

        $article = '#avozova-site .avozova-single-page-card';
        $content = '#avozova-site .avozova-single-page-card .avozova-single-content';
        $css     = '';

        // Background and border colour of the page box (only when the user saved a colour).
        if ( function_exists( 'avozova_sidebar_css_color_set' ) ) {

            $bg = avozova_sidebar_css_color_set( 'avozova_single_page_design_container_bg' );

            if ( '' !== $bg ) {
                $css .= $article . '{background-color:' . $bg . ';}';
            }

            // Shows when a Border Width is set (a Pro setting, printed by the plugin).
            $border_color = avozova_sidebar_css_color_set( 'avozova_single_page_design_border_color' );

            if ( '' !== $border_color ) {
                $css .= $article . '{border-color:' . $border_color . ';}';
            }
        }

        // Text, Heading, Link and Link Hover colours of the page content (only when saved).
        // Title colour is set in Page Header (single-page-header-options.php).
        // Text colour goes on .avozova-single-content itself: single-post.css sets a colour
        // directly on it, so a colour on the article would never reach the text.
        if ( function_exists( 'avozova_single_post_color_css' ) ) {
            $css .= avozova_single_post_color_css( $content, 'avozova_single_page_design_text_color' );
            $css .= avozova_single_post_color_css(
                $content . ' h1,' . $content . ' h2,' . $content . ' h3,' . $content . ' h4,' . $content . ' h5,' . $content . ' h6',
                'avozova_single_page_design_heading_color'
            );
            $css .= avozova_single_post_color_css( $content . ' a', 'avozova_single_page_design_link_color' );
            $css .= avozova_single_post_color_css( $content . ' a:hover,' . $content . ' a:focus', 'avozova_single_page_design_link_hover_color' );
        }

        // Hide the Top / Bottom Sidebar area on single pages. "Default" is left to General.
        if ( function_exists( 'avozova_sidebar_area_hide_css' ) ) {
            $css .= avozova_sidebar_area_hide_css( 'single_page', 'page' );
        }

        // Sidebar Layout exception. single-post.css puts the sidebar under the page below 992px,
        // so the side-by-side rules start at 993px.
        // Printed only when single pages really have their own layout (a class is set).
        if ( function_exists( 'avozova_sidebar_exception_css' ) && '' !== avozova_sidebar_layout_class( 'single_page' ) ) {
            $css .= avozova_sidebar_exception_css( '#avozova-site .avozova-single-layout', 993 );
        }

        if ( '' === $css ) {
            return;
        }

        echo '<style id="avozova-single-page-dynamic-css">' . wp_strip_all_tags( $css ) . '</style>' . "\n"; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- values are sanitized while building; tags stripped.
    }
}

add_action( 'wp_head', 'avozova_single_page_dynamic_css', 99 );