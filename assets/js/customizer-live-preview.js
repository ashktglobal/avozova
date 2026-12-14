/**
 * File: assets/js/customizer-live-preview.js
 */
/**
 * Avozova Theme - Customizer Live Preview
 *
 * Sections:
 *   0. Container / Layout
 *   1. Site Identity - Logo width / Font sizes
 *   2. Site Identity - Colors
 *   3. Site Identity - Margin
 *   3b. Site Identity - Device visibility
 *   4. Global Button - Colors
 *   5. Global Button - Box model (padding, margin, border width, radius)
 *   6. Global Button - Preset
 *   7. Global Divider - Type, color, thickness, spacing (section dividers)
 *
 * Enqueue on `customize_preview_init` with dependencies:
 *   array( 'jquery', 'customize-preview' )
 *
 * Optional localized data: window.avozovaPreview.buttonDefaults,
 * window.avozovaPreview.dividerDefaults, window.avozovaPreview.dividerTypes
 */
( function ( $ ) {
    'use strict';

    if ( typeof wp === 'undefined' || ! wp.customize ) {
        return;
    }

    // If this file is loaded twice, do not initialize a second time.
    if ( window.avozovaPreviewInit ) {
        return;
    }
    window.avozovaPreviewInit = true;

    var root = document.documentElement;

    var buttonDefaults = (
        window.avozovaPreview && window.avozovaPreview.buttonDefaults
    ) ? window.avozovaPreview.buttonDefaults : {};


    /* =========================================================
     * HELPER: CSS VARIABLE SET / CLEAR
     * ========================================================= */

    function setVar( name, value ) {

        if (
            value === '' ||
            value === null ||
            typeof value === 'undefined'
        ) {
            // Empty: remove the inline value so the stylesheet value returns.
            root.style.removeProperty( name );
        } else {
            root.style.setProperty( name, value );
        }
    }


    /* =========================================================
     * HELPER: BIND SETTING TO CSS VARIABLE
     * ========================================================= */

    function bindVar( setting, cssVar, suffix ) {

        wp.customize( setting, function ( value ) {

            value.bind( function ( to ) {

                setVar(
                    cssVar,
                    ( to === '' || to === null || typeof to === 'undefined' )
                        ? ''
                        : to + ( suffix || '' )
                );

            } );

        } );
    }


    /* =========================================================
     * HELPER: BIND COLOR SETTING (site identity)
     * ========================================================= */

    function bindColor( setting, cssVar, selector ) {

        wp.customize( setting, function ( value ) {

            value.bind( function ( to ) {

                setVar( cssVar, to );

                $( selector ).css(
                    'color',
                    to || ''
                );

            } );

        } );
    }


    /* =========================================================
     * HELPER: BUTTON COLOR (falls back to the PHP default)
     * ========================================================= */

    function bindButtonColor( setting, cssVar ) {

        wp.customize( setting, function ( value ) {

            value.bind( function ( to ) {

                var color = to || buttonDefaults[ setting ] || '';

                setVar( cssVar, color );

            } );

        } );
    }


    /* =========================================================
     * HELPER: DIMENSIONS VALUE -> CSS SHORTHAND
     * (same rules as avozova_button_dimension_to_css in PHP)
     * ========================================================= */

    function dimToCss( to, allowNegative ) {

        if ( to === '' || to === null || typeof to === 'undefined' ) {
            return '';
        }

        var data  = to;
        var unit  = 'px';
        var parts;

        if ( typeof data === 'string' ) {

            data = data.trim();

            if ( data === '' ) {
                return '';
            }

            if ( data.charAt( 0 ) === '{' || data.charAt( 0 ) === '[' ) {

                try {
                    data = JSON.parse( data );
                } catch ( e ) {
                    return '';
                }
            }
        }

        if ( data && typeof data === 'object' ) {

            if ( Array.isArray( data ) ) {

                parts = data;

            } else {

                if ( /^(px|em|rem|%)$/.test( data.unit ) ) {
                    unit = data.unit;
                }

                parts = [ data.top, data.right, data.bottom, data.left ];
            }

        } else {

            parts = String( data ).split( /[\s,]+/ ).filter( Boolean );
        }

        if ( ! parts.length || parts.length > 4 ) {
            return '';
        }

        var regex = allowNegative
            ? /^(-?\d+(?:\.\d+)?)(px|em|rem|%)?$/
            : /^(\d+(?:\.\d+)?)(px|em|rem|%)?$/;

        var out = [];
        var has = false;

        for ( var i = 0; i < parts.length; i++ ) {

            var p = ( parts[ i ] === null || typeof parts[ i ] === 'undefined' )
                ? ''
                : String( parts[ i ] ).trim();

            if ( p === '' ) {
                out.push( '0' );
                continue;
            }

            var m = regex.exec( p );

            if ( ! m ) {
                return '';
            }

            has = true;

            out.push(
                parseFloat( m[ 1 ] ) === 0
                    ? '0'
                    : m[ 1 ] + ( m[ 2 ] || unit )
            );
        }

        return has ? out.join( ' ' ) : '';
    }


    /* =========================================================
     * HELPER: BIND DIMENSIONS SETTING TO CSS VARIABLE
     *
     * Empty value -> "initial" (guaranteed-invalid), so the
     * var( --x, fallback ) in the stylesheet uses its fallback,
     * exactly like the frontend when the option is not set.
     * ========================================================= */

    function bindDim( setting, cssVar, allowNegative ) {

        wp.customize( setting, function ( value ) {

            value.bind( function ( to ) {

                var css = dimToCss( to, allowNegative );

                setVar( cssVar, css === '' ? 'initial' : css );

            } );

        } );
    }


    /* =========================================================
     * HELPER: REMOVE A RULE FROM THE PHP-PRINTED STYLE TAG
     *
     * inc/dynamic-css/site-identity.php prints its CSS in
     * <style id="avozova-site-identity-css-output">. When a setting
     * is changed live, the matching PHP rule is removed once so
     * the preview <style> tag becomes the only source.
     * ========================================================= */

    function removePhpRule( regex ) {

        var $phpStyle = $( '#avozova-site-identity-css-output' );

        if ( ! $phpStyle.length ) {
            return;
        }

        $phpStyle.text( $phpStyle.text().replace( regex, '' ) );
    }


    /* =========================================================
     * 0. CONTAINER / LAYOUT
     * ========================================================= */

    var allowedLayouts = [ 'default', 'normal', 'full', 'fluid', 'narrow' ];
    var allowedStyles  = [ 'boxed', 'unboxed' ];

    var layoutClasses = allowedLayouts
        .map( function ( l ) {
            return 'avozova-layout-' + l;
        } )
        .join( ' ' );


    wp.customize( 'avozova_container_layout', function ( value ) {

        value.bind( function ( to ) {

            // A wrong value must never put 'avozova-layout-undefined' on the body.
            if ( allowedLayouts.indexOf( to ) === -1 ) {
                to = 'default';
            }

            $( 'body' )
                .removeClass( layoutClasses )
                .addClass( 'avozova-layout-' + to );

        } );

    } );


    wp.customize( 'avozova_container_style', function ( value ) {

        value.bind( function ( to ) {

            if ( allowedStyles.indexOf( to ) === -1 ) {
                return;
            }

            $( 'body' )
                .removeClass( 'avozova-style-boxed avozova-style-unboxed' )
                .addClass( 'avozova-style-' + to );

        } );

    } );


    bindVar(
        'avozova_container_width',
        '--avozova-container-width',
        'px'
    );

    bindVar(
        'avozova_narrow_container_width',
        '--avozova-narrow-width',
        'px'
    );


    /* =========================================================
     * 1. SITE IDENTITY - LOGO WIDTH / FONT SIZES
     * ========================================================= */

    bindVar(
        'avozova_logo_width',
        '--avozova-logo-width',
        'px'
    );

    bindVar(
        'avozova_title_font_size',
        '--avozova-title-font-size',
        'px'
    );

    bindVar(
        'avozova_tagline_font_size',
        '--avozova-tagline-font-size',
        'px'
    );


    /* =========================================================
     * 2. SITE IDENTITY - COLORS
     * ========================================================= */

    bindColor(
        'avozova_site_title_color',
        '--avozova-site-title-color',
        '.site-title a, .avozova-site-title, .avozova-site-title a'
    );

    bindColor(
        'avozova_tagline_color',
        '--avozova-tagline-color',
        '.site-description, .avozova-site-description'
    );

    bindColor(
        'avozova_logo_color',
        '--avozova-logo-color',
        '.custom-logo-link, .avozova-site-logo'
    );


    /* =========================================================
     * 3. SITE IDENTITY - MARGIN
     * =========================================================
     *
     * PHP prints the saved margin rule only when at least one side
     * is non-zero. To keep preview == frontend, the first change
     * here removes that PHP rule; after that this <style> tag is
     * the only source of the margin in the preview.
     * All sides 0 -> no rule at all (same as the frontend).
     */

    var $marginStyle = $(
        '<style id="avozova-preview-margin"></style>'
    ).appendTo( 'head' );

    var phpMarginRemoved = false;

    function removePhpMarginRule() {

        if ( phpMarginRemoved ) {
            return;
        }

        phpMarginRemoved = true;

        removePhpRule( /\.avozova-site-identity,\s*\.site-branding\s*\{[^}]*\}/ );
    }


    wp.customize(
        'avozova_site_identity_margin',
        function ( value ) {

            value.bind( function ( to ) {

                removePhpMarginRule();

                // Reset / empty: no margin rule.
                if ( to === '' || to === null || typeof to === 'undefined' ) {
                    $marginStyle.text( '' );
                    return;
                }

                var data;

                try {

                    data = typeof to === 'string'
                        ? JSON.parse( to )
                        : to;

                } catch ( e ) {

                    return;
                }


                if ( ! data ) {
                    $marginStyle.text( '' );
                    return;
                }


                var m = [

                    parseInt( data.top, 10 ) || 0,
                    parseInt( data.right, 10 ) || 0,
                    parseInt( data.bottom, 10 ) || 0,
                    parseInt( data.left, 10 ) || 0

                ];


                // All zero: same as the frontend, output nothing.
                if ( ! m[ 0 ] && ! m[ 1 ] && ! m[ 2 ] && ! m[ 3 ] ) {
                    $marginStyle.text( '' );
                    return;
                }


                $marginStyle.text(
                    '.avozova-site-identity, .site-branding { margin: ' +
                    m[ 0 ] + 'px ' +
                    m[ 1 ] + 'px ' +
                    m[ 2 ] + 'px ' +
                    m[ 3 ] + 'px; }'
                );

            } );

        }
    );


    /* =========================================================
     * 3b. SITE IDENTITY - DEVICE VISIBILITY
     * =========================================================
     *
     * Same media queries and selectors as
     * inc/dynamic-css/site-identity.php, so the preview matches
     * the frontend with NO page reload. The media queries follow
     * the preview iframe width, so the Customizer's
     * desktop / tablet / mobile buttons show the right result.
     *
     * The first change removes the PHP-printed visibility rules;
     * after that this <style> tag is the only source.
     */

    var visibilityTargets = [
        [ 'avozova_site_title_visibility', '.site-title, .avozova-site-title' ],
        [ 'avozova_tagline_visibility',    '.site-description, .avozova-site-description' ],
        [ 'avozova_logo_visibility',       '.custom-logo-link, .avozova-site-logo' ]
    ];

    var visibilityQueries = {
        desktop : '@media (min-width: 1025px)',
        tablet  : '@media (min-width: 768px) and (max-width: 1024px)',
        mobile  : '@media (max-width: 767px)'
    };

    var allDevices = [ 'desktop', 'tablet', 'mobile' ];

    var $visibilityStyle = $(
        '<style id="avozova-preview-visibility"></style>'
    ).appendTo( 'head' );

    var phpVisibilityRemoved = false;

    function removePhpVisibilityRules() {

        if ( phpVisibilityRemoved ) {
            return;
        }

        phpVisibilityRemoved = true;

        removePhpRule(
            /@media\s*\([^)]*\)(?:\s*and\s*\([^)]*\))?\s*\{\s*[^{}]+\{\s*display:\s*none\s*!important;\s*\}\s*\}/g
        );
    }

    function hiddenDevices( value ) {

        var shown = String( value || '' )
            .toLowerCase()
            .split( ',' )
            .map( function ( s ) {
                return s.trim();
            } );

        return allDevices.filter( function ( d ) {
            return shown.indexOf( d ) === -1;
        } );
    }

    function rebuildVisibility() {

        var css = '';

        visibilityTargets.forEach( function ( t ) {

            var setting = wp.customize( t[ 0 ] );
            var value   = setting ? setting.get() : 'desktop,tablet,mobile';

            hiddenDevices( value ).forEach( function ( device ) {

                css += visibilityQueries[ device ] +
                    ' { ' + t[ 1 ] + ' { display: none !important; } }\n';

            } );

        } );

        $visibilityStyle.text( css );
    }

    visibilityTargets.forEach( function ( t ) {

        wp.customize( t[ 0 ], function ( value ) {

            value.bind( function () {

                removePhpVisibilityRules();
                rebuildVisibility();

            } );

        } );

    } );


    /* =========================================================
     * 4. GLOBAL BUTTON - COLORS
     * =========================================================
     *
     * Dynamic CSS already uses these variables.
     * Live preview only updates the variables here.
     */

    bindButtonColor( 'avozova_primary_btn_text_color',         '--avozova-primary-btn-text' );
    bindButtonColor( 'avozova_primary_btn_text_hover_color',   '--avozova-primary-btn-text-hover' );
    bindButtonColor( 'avozova_primary_btn_bg_color',           '--avozova-primary-btn-bg' );
    bindButtonColor( 'avozova_primary_btn_bg_hover_color',     '--avozova-primary-btn-bg-hover' );
    bindButtonColor( 'avozova_primary_btn_border_color',       '--avozova-primary-btn-border' );
    bindButtonColor( 'avozova_primary_btn_border_hover_color', '--avozova-primary-btn-border-hover' );


    /* =========================================================
     * 5. GLOBAL BUTTON - BOX MODEL
     * ========================================================= */

    bindDim( 'avozova_primary_btn_padding',       '--avozova-primary-btn-padding',       false );
    bindDim( 'avozova_primary_btn_margin',        '--avozova-primary-btn-margin',        true );
    bindDim( 'avozova_primary_btn_border_width',  '--avozova-primary-btn-border-width',  false );
    bindDim( 'avozova_primary_btn_border_radius', '--avozova-primary-btn-border-radius', false );


    /* =========================================================
     * 6. GLOBAL BUTTON - PRESET
     * =========================================================
     *
     * The setting value is "preset-3". PHP adds the body class
     * "avozova-btn-preset-3"; the same class is swapped here.
     */

    var presetClasses = [ 1, 2, 3, 4, 5, 6 ]
        .map( function ( n ) {
            return 'avozova-btn-preset-' + n;
        } )
        .join( ' ' );

    wp.customize( 'avozova_button_preset', function ( value ) {

        value.bind( function ( to ) {

            if ( ! /^preset-[1-6]$/.test( to ) ) {
                to = 'preset-1';
            }

            $( 'body' )
                .removeClass( presetClasses )
                .addClass( 'avozova-btn-' + to );

        } );

    } );


    /* =========================================================
     * 7. GLOBAL DIVIDER - SECTION DIVIDERS
     * =========================================================
     *
     * Same rules as inc/dynamic-css/global/divider-options.php:
     * the component's custom properties are set on section dividers
     * only (never on :root, so meta and post footer dividers keep
     * their look), and a value equal to its default prints nothing.
     *
     * The first change removes the PHP-printed
     * <style id="avozova-global-divider-dynamic-css">; after that
     * this <style> tag is the only source in the preview.
     *
     * The eye toggles stay on 'refresh': a switched-off divider is
     * not in the page, so switching it on needs a reload.
     */

    var dividerDefaults = (
        window.avozovaPreview && window.avozovaPreview.dividerDefaults
    ) ? window.avozovaPreview.dividerDefaults : {};

    var dividerTypes = (
        window.avozovaPreview && window.avozovaPreview.dividerTypes
    ) ? window.avozovaPreview.dividerTypes : [ 'solid' ];

    var dividerSelector = '.avozova-divider.avozova-section-divider';

    var $dividerStyle = $(
        '<style id="avozova-preview-divider"></style>'
    ).appendTo( 'head' );

    var phpDividerRemoved = false;

    function removePhpDividerStyle() {

        if ( phpDividerRemoved ) {
            return;
        }

        phpDividerRemoved = true;

        $( '#avozova-global-divider-dynamic-css' ).remove();
    }

    function dividerSetting( id ) {

        var setting = wp.customize( id );

        return setting ? setting.get() : '';
    }

    // Only a hex color or var(--token) (optional hex fallback), same as avozova_sanitize_color_val().
    function isDividerColor( color ) {

        return /^#[0-9a-f]{3,8}$/i.test( color ) ||
            /^var\(\s*--[A-Za-z0-9_-]+\s*(,\s*#[0-9A-Fa-f]{3,8}\s*)?\)$/.test( color );
    }

    function rebuildDivider() {

        removePhpDividerStyle();

        var vars = '';

        // Color.
        var color        = String( dividerSetting( 'avozova_global_divider_design_color' ) || '' ).trim();
        var colorDefault = String( dividerDefaults.avozova_global_divider_design_color || '' );

        if (
            color !== '' &&
            isDividerColor( color ) &&
            color.toLowerCase() !== colorDefault.toLowerCase()
        ) {
            vars += '--avozova-divider-color:' + color + ';';
        }

        // Thickness (1-10).
        var thickness        = parseInt( dividerSetting( 'avozova_global_divider_design_thickness' ), 10 );
        var thicknessDefault = parseInt( dividerDefaults.avozova_global_divider_design_thickness, 10 );

        if ( thickness > 0 && thickness !== thicknessDefault ) {
            vars += '--avozova-divider-thickness:' + Math.min( 10, thickness ) + 'px;';
        }

        // Spacing (0-120, same space above and below).
        var spacing        = parseInt( dividerSetting( 'avozova_global_divider_design_spacing' ), 10 );
        var spacingDefault = parseInt( dividerDefaults.avozova_global_divider_design_spacing, 10 );

        if ( ! isNaN( spacing ) && spacing >= 0 && spacing !== spacingDefault ) {
            spacing = Math.min( 120, spacing );
            vars   += '--avozova-divider-mt:' + spacing + 'px;--avozova-divider-mb:' + spacing + 'px;';
        }

        $dividerStyle.text( vars !== '' ? dividerSelector + '{' + vars + '}' : '' );
    }

    [
        'avozova_global_divider_design_color',
        'avozova_global_divider_design_thickness',
        'avozova_global_divider_design_spacing'
    ].forEach( function ( id ) {

        wp.customize( id, function ( value ) {

            value.bind( rebuildDivider );

        } );

    } );

    // Type: swap the type class on every section divider (the other classes stay).
    wp.customize( 'avozova_global_divider_type', function ( value ) {

        value.bind( function ( to ) {

            if ( dividerTypes.indexOf( to ) === -1 ) {
                to = 'solid';
            }

            var $dividers = $( dividerSelector );

            dividerTypes.forEach( function ( type ) {
                $dividers.removeClass( 'avozova-divider--' + type );
            } );

            $dividers.addClass( 'avozova-divider--' + to );

        } );

    } );


} )( jQuery );