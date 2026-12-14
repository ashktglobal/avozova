<?php
/**
 * File: functions.php
 *
 * Avozova
 * Core Theme Functions
 *
 * @package Avozova
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}


/* =========================================================
 * 1. REQUIRE CORE FILES
 * ========================================================= */

// 1. Shared Components Loader (Loads sanitize, helpers, icons, divider, boxes, toggle, breadcrumb, and ticker)
require_once get_template_directory() . '/inc/shared/loader.php';

// 2. Customizer Main Setup & Controls Loader
require_once get_template_directory() . '/inc/customizer/avozova-customizer.php';

// 3. Dynamic CSS Loader
require_once get_template_directory() . '/inc/dynamic-css/loader.php';

// 4. All files in the render folder are loaded automatically through its loader.php.
require_once get_template_directory() . '/inc/render/loader.php';

// 4b. Admin-only files (boxes in the page and post editors). Loaded only inside wp-admin.
if ( is_admin() ) {
    require_once get_template_directory() . '/inc/admin/loader.php';
}

// Social Share is handled by the Pro plugin, not by the theme.

// 5. Customizer Live Preview (Inside inc/ folder)
if ( file_exists( get_template_directory() . '/inc/customizer-live-preview.php' ) ) {
    require_once get_template_directory() . '/inc/customizer-live-preview.php';
}

// 6. Custom Auto Updater (Inside inc/ folder)
if ( file_exists( get_template_directory() . '/inc/updater.php' ) ) {
    require_once get_template_directory() . '/inc/updater.php';
}

// Widget areas (Main Sidebar, Header, Footer) are registered in inc/shared/widget-areas.php.


/* =========================================================
 * 1b. ASSET VERSION HELPER
 * ========================================================= */

if ( ! function_exists( 'avozova_asset_version' ) ) {

    /**
     * Returns the file modification time as the asset version.
     * Falls back to the theme version when the file is missing.
     *
     * @param string $relative_path Path relative to the theme root, with a leading slash.
     * @return int|string
     */
    function avozova_asset_version( $relative_path ) {

        $path = get_template_directory() . $relative_path;

        if ( file_exists( $path ) ) {
            return filemtime( $path );
        }

        return wp_get_theme( get_template() )->get( 'Version' );
    }
}


/* =========================================================
 * 2. THEME SETUP
 * ========================================================= */

if ( ! function_exists( 'avozova_theme_setup' ) ) {

    function avozova_theme_setup() {

        // Makes the theme translation-ready (needed for themes distributed outside WordPress.org).
        load_theme_textdomain( 'avozova', get_template_directory() . '/languages' );

        add_theme_support( 'automatic-feed-links' );

        add_theme_support( 'title-tag' );

        add_theme_support( 'post-thumbnails' );

        add_theme_support(
            'custom-logo',
            array(
                'height'      => 100,
                'width'       => 400,
                'flex-height' => true,
                'flex-width'  => true,
            )
        );

        add_theme_support(
            'html5',
            array(
                'search-form',
                'comment-form',
                'comment-list',
                'gallery',
                'caption',
                'style',
                'script',
            )
        );

        register_nav_menus(
            array(
                'primary'    => __( 'Primary Menu', 'avozova' ),
                'off-canvas' => __( 'Off Canvas Menu', 'avozova' ),
                'footer'     => __( 'Footer Menu', 'avozova' ),
            )
        );

        // Customizer selective refresh (edit shortcuts) support.
        add_theme_support( 'customize-selective-refresh-widgets' );

        /*
         * Block editor support (recommended by the WordPress.org theme check).
         */

        // Core's default block styles on the front end.
        add_theme_support( 'wp-block-styles' );

        // Embeds (YouTube, Vimeo ...) keep their aspect ratio on every screen size.
        add_theme_support( 'responsive-embeds' );

        // "Wide width" and "Full width" alignment for blocks.
        // The .alignwide / .alignfull classes are styled in style.css.
        add_theme_support( 'align-wide' );
    }
}

add_action( 'after_setup_theme', 'avozova_theme_setup' );


/* =========================================================
 * 2b. CONTENT WIDTH
 *
 * Required by the WordPress.org theme check. Used by core for
 * embeds and large images. Adjust the value to the theme's
 * default content width.
 * ========================================================= */

if ( ! function_exists( 'avozova_content_width' ) ) {

    function avozova_content_width() {

        // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited -- Standard WordPress theme global.
        $GLOBALS['content_width'] = apply_filters( 'avozova_content_width', 1200 );
    }
}

add_action( 'after_setup_theme', 'avozova_content_width', 0 );


/* =========================================================
 * 3. FRONTEND STYLES
 * ========================================================= */

if ( ! function_exists( 'avozova_theme_enqueue_styles' ) ) {

    function avozova_theme_enqueue_styles() {

        $uri = get_template_directory_uri();

        // Main stylesheet (style.css).
        wp_enqueue_style(
            'avozova-theme-style',
            get_stylesheet_uri(),
            array(),
            avozova_asset_version( '/style.css' )
        );

        // Header elements (navigation, search, button, social icons).
        wp_enqueue_style(
            'avozova-header-elements',
            $uri . '/assets/css/header-elements.css',
            array( 'avozova-theme-style' ),
            avozova_asset_version( '/assets/css/header-elements.css' )
        );

        // Footer elements (site title, menu, HTML, copyright, widget area, button, social).
        wp_enqueue_style(
            'avozova-footer-elements',
            $uri . '/assets/css/footer-elements.css',
            array( 'avozova-theme-style' ),
            avozova_asset_version( '/assets/css/footer-elements.css' )
        );

        // Floating Actions (global frontend component).
        wp_enqueue_style(
            'avozova-floating-actions',
            $uri . '/assets/css/floating-actions.css',
            array( 'avozova-theme-style' ),
            avozova_asset_version( '/assets/css/floating-actions.css' )
        );


        wp_enqueue_style(
            'avozova-off-canvas',
            $uri . '/assets/css/off-canvas.css',
            array(),
            avozova_asset_version( '/assets/css/off-canvas.css' )
        );

        wp_enqueue_style(
            'avozova-social-icons',
            $uri . '/assets/css/social-icons.css',
            array(),
            avozova_asset_version( '/assets/css/social-icons.css' )
        );

        wp_enqueue_style(
            'avozova-sidebar',
            $uri . '/assets/css/sidebar.css',
            array(),
            avozova_asset_version( '/assets/css/sidebar.css' )
        );

        // Blocks inside widgets of all three sidebars (default margin / padding).
        // Enqueued styles print at wp_head priority 8, before the Customizer
        // block options CSS (priority 100), so Customizer values win over these defaults.
        wp_enqueue_style(
            'avozova-blocks',
            $uri . '/assets/css/blocks.css',
            array( 'avozova-sidebar' ),
            avozova_asset_version( '/assets/css/blocks.css' )
        );

        wp_enqueue_style(
            'avozova-buttons',
            $uri . '/assets/css/buttons.css',
            array(),
            avozova_asset_version( '/assets/css/buttons.css' )
        );

        wp_enqueue_style(
            'avozova-blog',
            $uri . '/assets/css/blog.css',
            array(),
            avozova_asset_version( '/assets/css/blog.css' )
        );

        wp_enqueue_style(
            'avozova-single-post',
            $uri . '/assets/css/single-post.css',
            array( 'avozova-blog' ),
            avozova_asset_version( '/assets/css/single-post.css' )
        );

        if ( is_search() ) {
            wp_enqueue_style(
                'avozova-search',
                $uri . '/assets/css/search.css',
                array( 'avozova-blog' ),
                avozova_asset_version( '/assets/css/search.css' )
            );
        }
    }
}

add_action( 'wp_enqueue_scripts', 'avozova_theme_enqueue_styles' );


/* =========================================================
 * 4. FRONTEND SCRIPTS
 * ========================================================= */

if ( ! function_exists( 'avozova_theme_enqueue_scripts' ) ) {

    function avozova_theme_enqueue_scripts() {

        $uri = get_template_directory_uri();

        wp_enqueue_script(
            'avozova-theme-script',
            $uri . '/script.js',
            array(),
            avozova_asset_version( '/script.js' ),
            true
        );

        wp_enqueue_script(
            'avozova-off-canvas',
            $uri . '/assets/js/off-canvas.js',
            array(),
            avozova_asset_version( '/assets/js/off-canvas.js' ),
            true
        );

        wp_enqueue_script(
            'avozova-player',
            $uri . '/assets/js/avozova-player.js',
            array(),
            avozova_asset_version( '/assets/js/avozova-player.js' ),
            true
        );

        if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
            wp_enqueue_script( 'comment-reply' );
        }
    }
}

add_action( 'wp_enqueue_scripts', 'avozova_theme_enqueue_scripts' );


/* =========================================================
 * 5. SCROLL NAVIGATION
 * ========================================================= */

if ( ! function_exists( 'avozova_scroll_to_top_button' ) ) {

    function avozova_scroll_to_top_button() {

        if ( function_exists( 'avozova_render_footer_scroll_navigation' ) ) {

            avozova_render_footer_scroll_navigation();

        } elseif ( function_exists( 'avozova_render_footer_scroll_top' ) ) {

            avozova_render_footer_scroll_top();
        }
    }
}

add_action( 'wp_footer', 'avozova_scroll_to_top_button' );


/* =========================================================
 * 6. COLOR SANITIZATION
 * ========================================================= */

if ( ! function_exists( 'avozova_sanitize_color_val' ) ) {

    function avozova_sanitize_color_val( $color ) {

        if ( empty( $color ) || ! is_string( $color ) ) {
            return '';
        }

        $color = trim( $color );

        if ( preg_match( '/^var\(\s*--[A-Za-z0-9_-]+\s*(,\s*#[0-9A-Fa-f]{3,8}\s*)?\)$/', $color ) ) {
            return $color;
        }

        if ( preg_match( '/^palette[A-Za-z0-9_-]*$/', $color ) ) {
            return $color;
        }

        $hex = sanitize_hex_color( $color );

        return $hex ? $hex : '';
    }
}