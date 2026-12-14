<?php
/**
 * File: inc/dynamic-css/post-types/single-post/single-post-footer-options.php
 *
 * Single Post Footer - Dynamic CSS
 *
 * Customizer file: inc/customizer/post-types/single-post-footer-options.php
 *
 * Only CSS output lives here.
 * - Selectors : edit avozova_single_post_footer_css_selectors() below if a class name differs.
 * - The footer wrapper (.avozova-single-footer) is printed by avozova_single_post_footer_render()
 *   (inc/render/single-post-footer-render.php), inside the post card, under the content.
 * - Gear drawer fields (choices, defaults, validated value) : inc/render/single-post-footer-render.php
 *
 * CSS-based settings handled here (prefix avozova_single_post_footer_):
 *   title_color                (Share Title colour)
 *   design_tag_color, design_tag_bg_color                          (Tags)
 *   design_author_name_color, design_author_text_color, design_author_bg_color   (Author Box)
 *   design_meta_color          (Post Meta text colour; the base look is in assets/css/single-post.css)
 *   design_bg                  (background of the footer box)
 *   design_divider_color       (colour of the dividers between the elements; passed to the Divider by the render file)
 *   design_border_color        (border colour of the footer box)
 *   design_gap                 (space between the footer elements)
 *   alignment                  (left / center / right: share title, share buttons, tags, author box)
 *   tags_style                 (Tags gear drawer: pill / plain text)
 *
 * Pro settings (CSS comes from the Avozova Pro plugin, file with the same name
 * and path: inc/dynamic-css/post-types/single-post-footer-options.php):
 *   design_margin, design_padding, design_border_width, design_border_radius
 *
 * NOT handled here (PHP work in the render file, not CSS):
 *   the footer on / off, each element on / off, elements order, the Share Title text,
 *   Author Box > Avatar Size and Author Bio (they change what is printed).
 *
 * The base look of the footer (a column with a 20px gap, pill tags, Author Box) is in assets/css/single-post.css, section 12, and follows the theme colour variables.
 * Only values the user really saved are printed here, so a saved value wins over that file.
 * The one exception is Tag Style "Plain Text", which overrides the pill look (section 0 below).
 *
 * @package Avozova
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * CSS selectors used by this file (one place to edit).
 */
if ( ! function_exists( 'avozova_single_post_footer_css_selectors' ) ) {
    function avozova_single_post_footer_css_selectors() {
        return array(
            'footer'      => '#avozova-site .avozova-single-footer',
            // More specific than assets/css/single-post.css, so a saved colour wins.
            'title'       => '#avozova-site .avozova-single-footer .avozova-social-share-title',
            // The row of share buttons (a flex row, so alignment uses justify-content).
            'buttons'     => '#avozova-site .avozova-single-footer .avozova-social-share-buttons',
            // Tags: the row (flex) and each tag link.
            'tags_row'    => '#avozova-site .avozova-single-footer .avozova-single-tags',
            'tag'         => '#avozova-site .avozova-single-footer .avozova-single-tags a',
            // Author Box: the box (flex), avatar, name and bio.
            'author'      => '#avozova-site .avozova-single-footer .avozova-single-author-box',
            'author_img'  => '#avozova-site .avozova-single-footer .avozova-author-avatar img',
            'author_name' => '#avozova-site .avozova-single-footer .avozova-author-name',
            'author_bio'  => '#avozova-site .avozova-single-footer .avozova-author-bio',
            // Post Meta: the row (a flex row, base look from assets/css/single-post.css) and its text.
            // The items, the <time> and the links are listed too, so a saved colour beats an inherited one.
            'meta_row'    => '#avozova-site .avozova-single-footer .avozova-single-meta',
            'meta'        => '#avozova-site .avozova-single-footer .avozova-single-meta, '
                . '#avozova-site .avozova-single-footer .avozova-single-meta .avozova-meta-item, '
                . '#avozova-site .avozova-single-footer .avozova-single-meta time, '
                . '#avozova-site .avozova-single-footer .avozova-single-meta a',
        );
    }
}

/**
 * Build and print the Single Post Footer CSS.
 */
if ( ! function_exists( 'avozova_single_post_footer_dynamic_css' ) ) {
    function avozova_single_post_footer_dynamic_css() {

        if ( ! is_singular( 'post' ) ) {
            return;
        }

        // Footer switched off: nothing is printed on the page, so no CSS is needed.
        if ( ! wp_validate_boolean( get_theme_mod( 'avozova_single_post_footer_toggle', true ) ) ) {
            return;
        }

        $p   = 'avozova_single_post_footer';
        $sel = avozova_single_post_footer_css_selectors();
        $css = '';

        // Tag Style (Tags gear drawer): pill (default) or plain text.
        $tags_plain = ( 'plain' === avozova_single_post_footer_get_field( 'tags', 'style' ) );

        // 0. Tag Style "Plain Text": overrides the pill look. The base look of every footer element
        // (pill tags, Author Box, the 20px gap) lives in assets/css/single-post.css, section 12.
        if ( $tags_plain ) {
            $css .= $sel['tags_row'] . '{gap:6px 14px;}';
            $css .= $sel['tag'] . '{padding:0;border-radius:0;background:none;}';
        }

        // Margin, Padding, Border Width and Border Radius of the footer box come from the Avozova Pro plugin.

        // 1. Space between the footer elements (only when saved).
        $gap = get_theme_mod( $p . '_design_gap', null );

        if ( null !== $gap && is_numeric( $gap ) ) {
            $css .= $sel['footer'] . '{gap:' . absint( $gap ) . 'px;}';
        }

        // 2. Colours (each only when the user saved one).
        if ( function_exists( 'avozova_sidebar_css_color_set' ) ) {

            // Footer background.
            $bg = avozova_sidebar_css_color_set( $p . '_design_bg' );

            if ( '' !== $bg ) {
                $css .= $sel['footer'] . '{background-color:' . $bg . ';}';
            }

            // Border colour of the footer box (shows when a Border Width is set).
            $border_color = avozova_sidebar_css_color_set( $p . '_design_border_color' );

            if ( '' !== $border_color ) {
                $css .= $sel['footer'] . '{border-color:' . $border_color . ';}';
            }

            // Tag background (not used by the plain text style).
            $tag_bg = avozova_sidebar_css_color_set( $p . '_design_tag_bg_color' );

            if ( '' !== $tag_bg && ! $tags_plain ) {
                $css .= $sel['tag'] . '{background-color:' . $tag_bg . ';}';
            }

            // Author Box background.
            $author_bg = avozova_sidebar_css_color_set( $p . '_design_author_bg_color' );

            if ( '' !== $author_bg ) {
                $css .= $sel['author'] . '{background-color:' . $author_bg . ';}';
            }
        }

        // 3. Text colours (each only when saved).
        if ( function_exists( 'avozova_single_post_color_css' ) ) {
            $css .= avozova_single_post_color_css( $sel['title'], $p . '_title_color' );
            $css .= avozova_single_post_color_css( $sel['tag'], $p . '_design_tag_color' );
            $css .= avozova_single_post_color_css( $sel['author_name'], $p . '_design_author_name_color' );
            $css .= avozova_single_post_color_css( $sel['author_bio'], $p . '_design_author_text_color' );
            $css .= avozova_single_post_color_css( $sel['meta'], $p . '_design_meta_color' );
        }

        // 4. Alignment (only when saved): text-align moves the Share Title and the author text,
        // justify-content moves the flex rows (share buttons, tags, author box). "safe" keeps the
        // first item reachable when a row is wider than the screen; the plain value before it is
        // the fallback for older browsers.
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
            $css .= $sel['tags_row'] . '{' . $justify . '}';
            $css .= $sel['author'] . '{' . $justify . '}';
            $css .= $sel['meta_row'] . '{' . $justify . '}';
        }

        if ( '' === $css ) {
            return;
        }

        echo '<style id="avozova-single-post-footer-dynamic-css">' . wp_strip_all_tags( $css ) . '</style>' . "\n"; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- values are sanitized while building; tags stripped.
    }
}

add_action( 'wp_head', 'avozova_single_post_footer_dynamic_css', 99 );