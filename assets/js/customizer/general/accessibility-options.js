/**
 * File: assets/js/customizer/general/accessibility-options.js
 */
/**
 * Avozova Theme - Accessibility Options Customizer Script
 *
 * 1. General / Design tabs: shows only the controls of the active tab.
 * 2. Dependencies:
 *      - Site Accessibility OFF  -> every other control is hidden.
 *      - Skip Link OFF           -> skip link text / target / colors are hidden.
 *      - No Statement Page       -> Statement Link Text is hidden.
 * 3. Radio button-set: marks the clicked button as active.
 *
 * Visibility uses CSS classes with !important, so inline .show() / .hide()
 * calls from other scripts (Tabs / Drawer controls) cannot undo it.
 *
 * To add a control later, add its ID to TAB_CONTROLS (and to a dependency
 * list below if needed). Dividers must be listed too.
 *
 * @package Avozova_Theme
 */

( function ( $, wp ) {
    'use strict';

    if ( ! wp || ! wp.customize ) {
        return;
    }

    var api = wp.customize;


    /* =====================================================
     * CONFIG
     * ===================================================== */

    var SECTION_ID  = 'avozova_accessibility_section';
    var TAB_SETTING = 'avozova_accessibility_active_tab';
    var DEFAULT_TAB = 'general';

    var MASTER         = 'avozova_site_accessibility';
    var SKIP           = 'avozova_skip_link';
    var STATEMENT_PAGE = 'avozova_statement_page';
    var STATEMENT_TEXT = 'avozova_statement_link_text';

    var CLASS_HIDE_TAB = 'avozova-a11y-hide-tab';
    var CLASS_HIDE_DEP = 'avozova-a11y-hide-dep';

    // Which tab each control belongs to.
    var TAB_CONTROLS = {
        general: [
            'avozova_site_accessibility',
            'avozova_skip_link',
            'avozova_skip_link_text',
            'avozova_skip_link_target',
            'avozova_accessibility_divider_1',
            'avozova_focus_visible_only',
            'avozova_global_highlight_style',
            'avozova_input_highlight_style',
            'avozova_accessibility_divider_2',
            'avozova_respect_reduced_motion',
            'avozova_underline_links',
            'avozova_large_touch_targets',
            'avozova_forced_colors_support',
            'avozova_statement_page',
            'avozova_statement_link_text'
        ],
        design: [
            'avozova_global_highlight_color',
            'avozova_input_highlight_color',
            'avozova_highlight_color_dark',
            'avozova_accessibility_divider_3',
            'avozova_highlight_width',
            'avozova_highlight_offset',
            'avozova_accessibility_divider_4',
            'avozova_skip_link_bg',
            'avozova_skip_link_text_color'
        ]
    };

    // Hidden when Skip to Content Link is OFF.
    var SKIP_DEPENDENT = [
        'avozova_skip_link_text',
        'avozova_skip_link_target',
        'avozova_skip_link_bg',
        'avozova_skip_link_text_color'
    ];


    /* =====================================================
     * CSS
     * ===================================================== */

    $( '<style id="avozova-a11y-visibility">' )
        .text( '.' + CLASS_HIDE_TAB + ',.' + CLASS_HIDE_DEP + '{display:none !important;}' )
        .appendTo( 'head' );


    /* =====================================================
     * STATE & HELPERS
     * ===================================================== */

    var currentTab = DEFAULT_TAB;
    var userPicked = false; // true once a tab click / setting change happened

    function isValidTab( tab ) {
        return !! tab && Object.prototype.hasOwnProperty.call( TAB_CONTROLS, tab );
    }

    // The tab button the Tabs control currently marks as active.
    function readDomTab() {
        var $active = $( '#sub-accordion-section-' + SECTION_ID + ' .avozova-tab-btn.active' ).first();
        return $active.length ? $active.attr( 'data-tab' ) : '';
    }

    function getValue( id ) {
        return api( id ) ? api( id ).get() : undefined;
    }

    // Toggle values can arrive as true / 1 / '1' / 'true'.
    function isOn( value ) {
        return true === value || 1 === value || '1' === value || 'true' === value;
    }

    function getContainer( id ) {
        var control = api.control( id );

        if ( control && control.container && control.container.length ) {
            return control.container;
        }

        return $( '#customize-control-' + id );
    }


    /* =====================================================
     * CORE
     * ===================================================== */

    function updateControlsVisibility() {

        // Until the user picks a tab, follow what the Tabs control shows.
        if ( ! userPicked ) {
            var domTab = readDomTab();
            if ( isValidTab( domTab ) ) {
                currentTab = domTab;
            }
        }

        var masterOn = isOn( getValue( MASTER ) );
        var skipOn   = isOn( getValue( SKIP ) );
        var hasPage  = parseInt( getValue( STATEMENT_PAGE ), 10 ) > 0;

        $.each( TAB_CONTROLS, function ( tabName, ids ) {

            $.each( ids, function ( i, id ) {

                var $container = getContainer( id );

                if ( ! $container.length ) {
                    return;
                }

                var hiddenByTab = ( tabName !== currentTab );
                var hiddenByDep = false;

                // The master toggle itself always stays visible.
                if ( MASTER !== id ) {
                    if ( ! masterOn ) {
                        hiddenByDep = true;
                    } else if ( -1 !== SKIP_DEPENDENT.indexOf( id ) && ! skipOn ) {
                        hiddenByDep = true;
                    } else if ( STATEMENT_TEXT === id && ! hasPage ) {
                        hiddenByDep = true;
                    }
                }

                $container
                    .toggleClass( CLASS_HIDE_TAB, hiddenByTab )
                    .toggleClass( CLASS_HIDE_DEP, hiddenByDep );
            } );
        } );
    }

    // Run now, and once more after other scripts finish their own pass.
    function scheduleUpdate() {
        updateControlsVisibility();
        setTimeout( updateControlsVisibility, 50 );
    }

    function setTab( tab ) {
        if ( isValidTab( tab ) ) {
            userPicked = true;
            currentTab = tab;
            scheduleUpdate();
        }
    }


    /* =====================================================
     * INIT
     * ===================================================== */

    api.bind( 'ready', function () {

        // Active tab from the setting.
        api( TAB_SETTING, function ( setting ) {
            if ( isValidTab( setting.get() ) ) {
                currentTab = setting.get();
            }

            setting.bind( function ( value ) {
                if ( isValidTab( value ) ) {
                    userPicked = true;
                    currentTab = value;
                }
                scheduleUpdate();
            } );
        } );

        // Tab buttons printed by AVOZOVA_Tabs_Control.
        $( document ).on(
            'click',
            '#sub-accordion-section-' + SECTION_ID + ' .avozova-tab-btn',
            function () {
                setTab( $( this ).attr( 'data-tab' ) );
            }
        );

        // Settings that other controls depend on.
        $.each( [ MASTER, SKIP, STATEMENT_PAGE ], function ( i, id ) {
            api( id, function ( setting ) {
                setting.bind( scheduleUpdate );
            } );
        } );

        // Controls that render late.
        api.control.bind( 'add', function ( control ) {
            if ( 0 === control.id.indexOf( 'avozova_' ) ) {
                control.deferred.embedded.done( scheduleUpdate );
            }
        } );

        // Section opened.
        api.section( SECTION_ID, function ( section ) {
            section.expanded.bind( function ( isExpanded ) {
                if ( isExpanded ) {
                    setTimeout( scheduleUpdate, 200 );
                }
            } );
        } );

        setTimeout( updateControlsVisibility, 300 );
    } );


    /* =====================================================
     * RADIO BUTTON-SET (active state)
     * ===================================================== */

    $( document ).on( 'click', '.avozova-radio-button-set .avozova-radio-btn', function () {

        var $btn   = $( this );
        var $input = $btn.find( 'input[type="radio"]' );

        // A label click also fires a second click on the input inside it:
        // do nothing if this button is already the active, checked one.
        if ( $btn.hasClass( 'active' ) && $input.prop( 'checked' ) ) {
            return;
        }

        $btn.siblings().removeClass( 'active' );
        $btn.addClass( 'active' );
        $input.prop( 'checked', true ).trigger( 'change' );
    } );

} )( jQuery, window.wp );