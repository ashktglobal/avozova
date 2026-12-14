<?php
/**
 * File: inc/customizer-live-preview.php
 *
 * Avozova Theme - Customizer Live Preview Loader
 *
 * Path: inc/customizer-live-preview.php
 *
 * 1. Visibility, Button and Divider settings use 'postMessage' (instant preview, no reload).
 * 2. Enqueues the preview JS (assets/js/customizer-live-preview.js) and passes
 *    it the button and divider defaults. Layout, Site Identity, Global Button and
 *    Global Divider live preview all run from this one file. Do not enqueue it anywhere else.
 * 3. Registers Selective Refresh / Edit Shortcuts (all partials live ONLY
 *    here, not in functions.php).
 *
 * @package Avozova
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/* ---------------------------------------------------------
 * 1. VISIBILITY SETTINGS -> postMessage transport
 * (priority 30: runs after site-identity.php)
 *
 * The preview JS (customizer-live-preview.js, section 3b) rebuilds the
 * same media-query CSS as inc/dynamic-css/site-identity.php, so the
 * preview changes instantly without a reload.
 * --------------------------------------------------------- */
function avozova_live_preview_visibility_transport( $wp_customize ) {

    $ids = array(
        'avozova_site_title_visibility',
        'avozova_tagline_visibility',
        'avozova_logo_visibility',
    );

    foreach ( $ids as $id ) {
        $setting = $wp_customize->get_setting( $id );
        if ( $setting ) {
            $setting->transport = 'postMessage';
        }
    }
}
add_action( 'customize_register', 'avozova_live_preview_visibility_transport', 30 );


/* ---------------------------------------------------------
 * 1b. BUTTON SETTINGS -> transport
 *
 * 'refresh'     : preview reloads itself after every change. Works even if
 *                 the preview JS is missing, old or cached (safe default).
 * 'postMessage' : instant preview without reload, but ONLY works when
 *                 customizer-live-preview.js loads correctly.
 *
 * Default is 'postMessage' (instant preview). The button preview
 * logic is also injected inline (section 2b), so it does not depend on
 * the external JS file path or browser cache.
 *
 * To go back to the reload-based preview, add in functions.php:
 *   add_filter( 'avozova_button_preview_transport', function () { return 'refresh'; } );
 * --------------------------------------------------------- */
function avozova_live_preview_button_transport( $wp_customize ) {

    $transport = apply_filters( 'avozova_button_preview_transport', 'postMessage' );

    if ( ! in_array( $transport, array( 'refresh', 'postMessage' ), true ) ) {
        $transport = 'refresh';
    }

    $ids = array(
        'avozova_button_preset',
        'avozova_primary_btn_text_color',
        'avozova_primary_btn_text_hover_color',
        'avozova_primary_btn_bg_color',
        'avozova_primary_btn_bg_hover_color',
        'avozova_primary_btn_border_color',
        'avozova_primary_btn_border_hover_color',
        'avozova_primary_btn_padding',
        'avozova_primary_btn_margin',
        'avozova_primary_btn_border_width',
        'avozova_primary_btn_border_radius',
    );

    foreach ( $ids as $id ) {
        $setting = $wp_customize->get_setting( $id );
        if ( $setting ) {
            $setting->transport = $transport;
        }
    }
}
add_action( 'customize_register', 'avozova_live_preview_button_transport', 30 );


/* ---------------------------------------------------------
 * 1c. GLOBAL DIVIDER SETTINGS -> postMessage transport
 *
 * The preview JS (customizer-live-preview.js, section 7) swaps the type
 * class and rebuilds the same CSS as inc/dynamic-css/global/divider-options.php.
 *
 * The eye toggles (avozova_global_divider_*_toggle) stay on 'refresh':
 * a switched-off divider is not in the page, so switching it on needs a reload.
 * --------------------------------------------------------- */
function avozova_live_preview_divider_transport( $wp_customize ) {

    $ids = array(
        'avozova_global_divider_type',
        'avozova_global_divider_design_color',
        'avozova_global_divider_design_thickness',
        'avozova_global_divider_design_spacing',
    );

    foreach ( $ids as $id ) {
        $setting = $wp_customize->get_setting( $id );
        if ( $setting ) {
            $setting->transport = 'postMessage';
        }
    }
}
add_action( 'customize_register', 'avozova_live_preview_divider_transport', 30 );


/* ---------------------------------------------------------
 * 2. PREVIEW JS (only inside the Customizer preview iframe)
 * --------------------------------------------------------- */
function avozova_customizer_live_preview_js() {

    $file = get_template_directory() . '/assets/js/customizer-live-preview.js';

    if ( ! file_exists( $file ) ) {

        if ( defined( 'WP_DEBUG' ) && WP_DEBUG ) {
            error_log( 'Avozova: customizer-live-preview.js not found at ' . $file ); // phpcs:ignore WordPress.PHP.DevelopmentFunctions.error_log_error_log -- debug only.
        }

        return;
    }

    wp_enqueue_script(
        'avozova-customizer-preview',
        get_template_directory_uri() . '/assets/js/customizer-live-preview.js',
        array( 'jquery', 'customize-preview' ),
        (string) filemtime( $file ),
        true
    );

    // Same defaults as PHP, so an empty/reset value in the preview
    // falls back to exactly what the frontend would show.
    $preview_data = array();

    if ( function_exists( 'avozova_get_button_defaults' ) ) {
        $preview_data['buttonDefaults'] = avozova_get_button_defaults();
    }

    if ( function_exists( 'avozova_global_divider_defaults' ) ) {
        $preview_data['dividerDefaults'] = avozova_global_divider_defaults();
    }

    if ( function_exists( 'avozova_global_divider_type_choices' ) ) {
        $preview_data['dividerTypes'] = array_keys( avozova_global_divider_type_choices() );
    }

    if ( ! empty( $preview_data ) ) {

        wp_localize_script(
            'avozova-customizer-preview',
            'avozovaPreview',
            $preview_data
        );
    }
}
add_action( 'customize_preview_init', 'avozova_customizer_live_preview_js' );


/* ---------------------------------------------------------
 * 2b. BUTTON LIVE PREVIEW (inline, self-contained)
 *
 * Attached to core's 'customize-preview' script, so it always runs in the
 * preview, even if assets/js/customizer-live-preview.js is missing, cached or
 * enqueued late. Pure JS (no jQuery). Handles preset, colors and box model.
 * --------------------------------------------------------- */
function avozova_customizer_button_inline_preview() {

    $defaults = function_exists( 'avozova_get_button_defaults' )
        ? avozova_get_button_defaults()
        : array();

    $js = <<<'JS'
(function () {
    if ( ! window.wp || ! wp.customize ) { return; }

    var api  = wp.customize;
    var root = document.documentElement;
    var D    = window.avozovaButtonDefaults || {};

    function setVar( name, value ) {
        if ( value === '' || value === null || typeof value === 'undefined' ) {
            root.style.removeProperty( name );
        } else {
            root.style.setProperty( name, value );
        }
    }

    function dim( to, neg ) {
        if ( to === '' || to === null || typeof to === 'undefined' ) { return ''; }
        var data = to, unit = 'px', parts;
        if ( typeof data === 'string' ) {
            data = data.trim();
            if ( data === '' ) { return ''; }
            if ( data.charAt( 0 ) === '{' || data.charAt( 0 ) === '[' ) {
                try { data = JSON.parse( data ); } catch ( e ) { return ''; }
            }
        }
        if ( data && typeof data === 'object' ) {
            if ( Array.isArray( data ) ) {
                parts = data;
            } else {
                if ( /^(px|em|rem|%)$/.test( data.unit ) ) { unit = data.unit; }
                parts = [ data.top, data.right, data.bottom, data.left ];
            }
        } else {
            parts = String( data ).split( /[\s,]+/ ).filter( Boolean );
        }
        if ( ! parts.length || parts.length > 4 ) { return ''; }
        var re  = neg ? /^(-?\d+(?:\.\d+)?)(px|em|rem|%)?$/ : /^(\d+(?:\.\d+)?)(px|em|rem|%)?$/;
        var out = [], has = false;
        for ( var i = 0; i < parts.length; i++ ) {
            var p = ( parts[ i ] === null || typeof parts[ i ] === 'undefined' ) ? '' : String( parts[ i ] ).trim();
            if ( p === '' ) { out.push( '0' ); continue; }
            var m = re.exec( p );
            if ( ! m ) { return ''; }
            has = true;
            out.push( parseFloat( m[ 1 ] ) === 0 ? '0' : m[ 1 ] + ( m[ 2 ] || unit ) );
        }
        return has ? out.join( ' ' ) : '';
    }

    // Colors.
    [
        [ 'avozova_primary_btn_text_color',         '--avozova-primary-btn-text' ],
        [ 'avozova_primary_btn_text_hover_color',   '--avozova-primary-btn-text-hover' ],
        [ 'avozova_primary_btn_bg_color',           '--avozova-primary-btn-bg' ],
        [ 'avozova_primary_btn_bg_hover_color',     '--avozova-primary-btn-bg-hover' ],
        [ 'avozova_primary_btn_border_color',       '--avozova-primary-btn-border' ],
        [ 'avozova_primary_btn_border_hover_color', '--avozova-primary-btn-border-hover' ]
    ].forEach( function ( p ) {
        api( p[ 0 ], function ( setting ) {
            setting.bind( function ( to ) {
                setVar( p[ 1 ], to || D[ p[ 0 ] ] || '' );
            } );
        } );
    } );

    // Box model ("initial" = guaranteed-invalid, so the CSS fallback applies).
    [
        [ 'avozova_primary_btn_padding',       '--avozova-primary-btn-padding',       false ],
        [ 'avozova_primary_btn_margin',        '--avozova-primary-btn-margin',        true ],
        [ 'avozova_primary_btn_border_width',  '--avozova-primary-btn-border-width',  false ],
        [ 'avozova_primary_btn_border_radius', '--avozova-primary-btn-border-radius', false ]
    ].forEach( function ( p ) {
        api( p[ 0 ], function ( setting ) {
            setting.bind( function ( to ) {
                var css = dim( to, p[ 2 ] );
                setVar( p[ 1 ], css === '' ? 'initial' : css );
            } );
        } );
    } );

    // Preset: swap the body class (PHP adds the same class on load).
    api( 'avozova_button_preset', function ( setting ) {
        setting.bind( function ( to ) {
            if ( ! /^preset-[1-6]$/.test( to ) ) { to = 'preset-1'; }
            var body = document.body;
            for ( var i = 1; i <= 6; i++ ) { body.classList.remove( 'avozova-btn-preset-' + i ); }
            body.classList.add( 'avozova-btn-' + to );
        } );
    } );
})();
JS;

    wp_add_inline_script(
        'customize-preview',
        'window.avozovaButtonDefaults=' . wp_json_encode( $defaults ) . ';' . $js
    );
}
add_action( 'customize_preview_init', 'avozova_customizer_button_inline_preview' );


/* ---------------------------------------------------------
 * 3. SELECTIVE REFRESH SHORTCUTS (EDIT SHORTCUTS)
 * --------------------------------------------------------- */

/**
 * Run a callback and return what it echoed OR returned.
 * Returns false when there is nothing, so the Customizer falls back to a
 * full refresh instead of emptying the container in the preview.
 *
 * @param callable $callback Render callback.
 * @return string|false
 */
function avozova_capture_partial_output( $callback ) {

    if ( ! is_callable( $callback ) ) {
        return false;
    }

    ob_start();
    $returned = call_user_func( $callback );
    $echoed   = ob_get_clean();

    if ( '' !== trim( (string) $echoed ) ) {
        return $echoed;
    }

    if ( is_string( $returned ) && '' !== trim( $returned ) ) {
        return $returned;
    }

    return false;
}

function avozova_register_selective_refresh_shortcuts( $wp_customize ) {

    if ( ! isset( $wp_customize->selective_refresh ) ) {
        return;
    }

    // Site Title (handles both markups: .site-title a  and  a.avozova-site-title)
    $wp_customize->selective_refresh->add_partial(
        'blogname',
        array(
            'selector'        => '.site-title a, a.avozova-site-title',
            'render_callback' => function () {
                return get_bloginfo( 'name', 'display' );
            },
        )
    );

    // Site Tagline
    $wp_customize->selective_refresh->add_partial(
        'blogdescription',
        array(
            'selector'        => '.site-description, .avozova-site-description',
            'render_callback' => function () {
                return get_bloginfo( 'description', 'display' );
            },
        )
    );

    // Header Builder
    if ( $wp_customize->get_setting( 'avozova_header_builder_data' ) ) {

        $wp_customize->selective_refresh->add_partial(
            'avozova_header_builder_data',
            array(
                'selector'        => '.avozova-header-container',
                'render_callback' => function () {
                    return avozova_capture_partial_output( 'avozova_render_header_builder' );
                },
            )
        );
    }

    // Off-Canvas elements (content updates without a reload)
    if ( $wp_customize->get_setting( 'avozova_off_canvas_builder_data' ) ) {

        $wp_customize->selective_refresh->add_partial(
            'avozova_off_canvas_builder_data',
            array(
                'selector'        => '.avozova-off-canvas__content',
                'settings'        => array( 'avozova_off_canvas_builder_data' ),
                'render_callback' => function () {

                    if (
                        ! function_exists( 'avozova_render_off_canvas_elements' ) ||
                        ! function_exists( 'avozova_off_canvas_get_enabled_elements' )
                    ) {
                        return false;
                    }

                    return avozova_capture_partial_output(
                        function () {
                            avozova_render_off_canvas_elements( avozova_off_canvas_get_enabled_elements() );
                        }
                    );
                },
            )
        );
    }

    // Footer text: only the setting that really exists gets a partial.
    // (Two partials on the same selector would clash.)
    $footer_defaults = array(
        'avozova_footer_text_setting' => 'Default Footer Text',
        'avozova_footer_text'         => '© 2026 Avozova',
    );

    foreach ( $footer_defaults as $footer_id => $footer_default ) {

        $footer_setting = $wp_customize->get_setting( $footer_id );

        if ( ! $footer_setting ) {
            continue;
        }

        $fallback = ( '' !== (string) $footer_setting->default ) ? $footer_setting->default : $footer_default;

        $wp_customize->selective_refresh->add_partial(
            $footer_id,
            array(
                'selector'        => '.site-info, .avozova-footer-credits',
                'settings'        => array( $footer_id ),
                'render_callback' => function () use ( $footer_id, $fallback ) {
                    return wp_kses_post( get_theme_mod( $footer_id, $fallback ) );
                },
            )
        );

        break; // one footer partial is enough
    }

    // Blog archive: targets ONLY the archive container (never the whole
    // .site-main), and only when the render function exists.
    if (
        $wp_customize->get_setting( 'avozova_blog_archive_layout' ) &&
        function_exists( 'avozova_render_blog_archive' )
    ) {

        $wp_customize->selective_refresh->add_partial(
            'avozova_blog_archive_layout',
            array(
                'selector'        => '.avozova-blog-archive-container',
                'settings'        => array( 'avozova_blog_archive_layout' ),
                'render_callback' => function () {
                    return avozova_capture_partial_output( 'avozova_render_blog_archive' );
                },
            )
        );
    }
}
// Priority 99: all settings are registered by now, so the existence checks are reliable.
add_action( 'customize_register', 'avozova_register_selective_refresh_shortcuts', 99 );