/**
 * File: assets/js/customizer/general/breadcrumb-options.js
 */
/**
 * Avozova Theme - Breadcrumb Customizer Controls
 *
 * One function decides the visibility of every breadcrumb control:
 *
 *   visible = ( Position != 'none' ) AND ( control belongs to the active tab )
 *
 * - Position = 'none'  -> all dependent controls are hidden (like Astra).
 *                         Only the Header Position drawer and the
 *                         General / Design tab bar stay.
 * - Position != 'none' -> controls show according to the active tab.
 *
 * Visibility is applied with CSS classes using !important, so inline
 * .show() / .hide() calls from other scripts (Tabs / Drawer controls)
 * cannot undo it.
 *
 * To add a control later, add its ID to TAB_CONTROLS (and to
 * DEPENDENT_CONTROLS if it must hide when Position is 'none').
 * Drawer controls and Divider controls must be listed too, in the same
 * tab as the controls around them (see the PHP file:
 * inc/customizer/general/breadcrumb-options.php).
 *
 * Design tab Dimensions order: Margin, Padding ('..._dimensions'),
 * Border Width, Border Radius.
 *
 * @package Avozova_Theme
 */

( function ( $, wp ) {
    'use strict';

    if ( ! wp || ! wp.customize ) {
        return;
    }

    var api = wp.customize;

    console.info( 'AVOZOVA Breadcrumb JS loaded (v6)' );

    /* =====================================================
     * CONFIG
     * ===================================================== */

    var DEBUG       = false;
    var SECTION_ID  = 'avozova_breadcrumb_section';
    var TAB_SETTING = 'avozova_breadcrumb_active_tab';
    var POS_SETTING = 'avozova_breadcrumb_header_position';
    var HIDE_VALUE  = 'none';
    var DEFAULT_TAB = 'general';

    var CLASS_HIDE_NONE = 'avozova-bc-hide-none';
    var CLASS_HIDE_TAB  = 'avozova-bc-hide-tab';

    // Gear icon turn on the select boxes (CSS lives in breadcrumb-options.php).
    var CLASS_SELECT_OPEN = 'avozova-select-open';
    var SELECT_BOX        = '#sub-accordion-section-' + SECTION_ID + ' .customize-control-select';

    // Which tab each control belongs to.
    var TAB_CONTROLS = {
        general: [
            'avozova_breadcrumb_header_position',
            'avozova_breadcrumb_header_position_drawer',
            'avozova_breadcrumb_header_divider',
            'avozova_breadcrumb_source',
            'avozova_breadcrumb_source_drawer',
            'avozova_breadcrumb_source_divider',
            'avozova_breadcrumb_separator',
            'avozova_breadcrumb_separator_drawer',
            'avozova_breadcrumb_alignment_divider',
            'avozova_breadcrumb_alignment'
        ],
        design: [
            'avozova_breadcrumb_bg_color',
            'avozova_breadcrumb_text_color',
            'avozova_breadcrumb_link_color',
            'avozova_breadcrumb_separator_color',
            'avozova_breadcrumb_design_divider_1',
            'avozova_breadcrumb_font_size',
            'avozova_breadcrumb_separator_spacing',
            'avozova_breadcrumb_design_divider_2',
            'avozova_breadcrumb_dimensions',
            'avozova_breadcrumb_margin',
            'avozova_breadcrumb_border_width',
            'avozova_breadcrumb_border_radius'
        ]
    };

    // Controls that must hide when Position is 'none'.
    // The Position drawer (and the radio inside it) is NOT here, so the user
    // can always switch Position back.
    var DEPENDENT_CONTROLS = [
        'avozova_breadcrumb_header_divider',
        'avozova_breadcrumb_source',
        'avozova_breadcrumb_source_drawer',
        'avozova_breadcrumb_source_divider',
        'avozova_breadcrumb_separator',
        'avozova_breadcrumb_separator_drawer',
        'avozova_breadcrumb_alignment_divider',
        'avozova_breadcrumb_alignment',
        'avozova_breadcrumb_bg_color',
        'avozova_breadcrumb_text_color',
        'avozova_breadcrumb_link_color',
        'avozova_breadcrumb_separator_color',
        'avozova_breadcrumb_design_divider_1',
        'avozova_breadcrumb_font_size',
        'avozova_breadcrumb_separator_spacing',
        'avozova_breadcrumb_design_divider_2',
        'avozova_breadcrumb_dimensions',
        'avozova_breadcrumb_margin',
        'avozova_breadcrumb_border_width',
        'avozova_breadcrumb_border_radius'
    ];


    /* =====================================================
     * CSS
     * ===================================================== */

    $( '<style id="avozova-bc-visibility">' )
        .text(
            '.' + CLASS_HIDE_NONE + ',.' + CLASS_HIDE_TAB + '{display:none !important;}'
        )
        .appendTo( 'head' );


    /* =====================================================
     * STATE
     * ===================================================== */

    var currentTab = DEFAULT_TAB;
    var userPicked = false; // true once a tab click / setting change happened

    // The tab button the Tabs control currently marks as active
    // (<button class="avozova-tab-btn active" data-tab="...">).
    function readDomTab() {
        var $active = $( '#sub-accordion-section-' + SECTION_ID + ' .avozova-tab-btn.active' ).first();
        return $active.length ? $active.attr( 'data-tab' ) : '';
    }

    function isValidTab( tab ) {
        return !! tab && Object.prototype.hasOwnProperty.call( TAB_CONTROLS, tab );
    }

    function getPosition() {
        var setting  = api( POS_SETTING );
        var position = setting ? setting.get() : '';

        if ( ! position ) {
            var $select = $( '#_customize-input-' + POS_SETTING + ', select[data-customize-setting-link="' + POS_SETTING + '"]' );
            if ( $select.length ) {
                position = $select.val();
            }
        }

        return position || HIDE_VALUE;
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

        var isNone = ( getPosition() === HIDE_VALUE );

        if ( DEBUG ) {
            console.log( 'AVOZOVA Breadcrumb -> none:', isNone, '| tab:', currentTab );
        }

        $.each( TAB_CONTROLS, function ( tabName, ids ) {

            $.each( ids, function ( i, id ) {

                var $container = getContainer( id );

                if ( ! $container.length ) {
                    return;
                }

                var hiddenByNone = isNone && DEPENDENT_CONTROLS.indexOf( id ) !== -1;
                var hiddenByTab  = ( tabName !== currentTab );

                $container
                    .toggleClass( CLASS_HIDE_NONE, hiddenByNone )
                    .toggleClass( CLASS_HIDE_TAB, hiddenByTab );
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
            currentTab  = tab;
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
                    currentTab  = value;
                }
                scheduleUpdate();
            } );
        } );

        // Tab buttons printed by AVOZOVA_Tabs_Control:
        // <button class="avozova-tab-btn" data-tab="general|design">
        $( document ).on(
            'click',
            '#sub-accordion-section-' + SECTION_ID + ' .avozova-tab-btn',
            function () {
                setTab( $( this ).attr( 'data-tab' ) );
            }
        );

        // Gear icon: turns right when a select opens, left when it closes.
        // A native select does not report its open state, so it is tracked:
        // mousedown toggles it, and a change / blur / Escape closes it.
        function setSelectOpen( select, open ) {
            $( select ).closest( '.customize-control-select' ).toggleClass( CLASS_SELECT_OPEN, open );
        }

        $( document ).on( 'mousedown', SELECT_BOX + ' select', function () {
            var $box = $( this ).closest( '.customize-control-select' );
            setSelectOpen( this, ! $box.hasClass( CLASS_SELECT_OPEN ) );
        } );

        $( document ).on( 'change blur', SELECT_BOX + ' select', function () {
            setSelectOpen( this, false );
        } );

        $( document ).on( 'keydown', SELECT_BOX + ' select', function ( e ) {
            if ( 'Escape' === e.key ) {
                setSelectOpen( this, false );
            }
        } );

        // Header Position changed.
        api( POS_SETTING, function ( setting ) {
            setting.bind( scheduleUpdate );
        } );

        $( document ).on(
            'change input',
            '#_customize-input-' + POS_SETTING + ', [data-customize-setting-link="' + POS_SETTING + '"]',
            scheduleUpdate
        );

        // Controls that render late.
        api.control.bind( 'add', function ( control ) {
            if ( control.id.indexOf( 'avozova_breadcrumb_' ) === 0 ) {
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

} )( jQuery, window.wp );