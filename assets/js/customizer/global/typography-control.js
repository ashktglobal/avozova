/**
 * File: assets/js/customizer/global/typography-control.js
 */
/**
 * Avozova — TYPOGRAPHY CONTROL (Drawer fields + Radio Card Preset Mapping)
 *
 * Drawer open / close is handled by avozova-drawer.js.
 * This file only handles:
 *  1. Text Transform buttons
 *  2. Syncing field values into the hidden JSON setting
 *     (Font Size has Desktop / Tablet / Mobile fields; which one is
 *     visible is decided by avozova-device.js)
 *  3. Applying a Preset (radio card) to Headings + Body settings
 */

( function ( $ ) {
    'use strict';

    var DEFAULT_VALUES = {
        'font-family':      'inherit',
        'font-weight':      'inherit',
        'font-size':        '',
        'font-size-tablet': '',
        'font-size-mobile': '',
        'font-size-unit':   'px',
        'line-height':      '',
        'letter-spacing':   '',
        'text-transform':   'none'
    };

    /**
     * Tablet / Mobile placeholders show the size they inherit:
     * mobile -> tablet -> desktop (16 when nothing is set).
     */
    function refreshSizePlaceholders( $fields ) {
        var desktop = $fields.find( '.avozova-field-font-size' ).val() || '16';
        var tablet  = $fields.find( '.avozova-field-font-size-tablet' ).val() || desktop;

        $fields.find( '.avozova-field-font-size-tablet' ).attr( 'placeholder', desktop );
        $fields.find( '.avozova-field-font-size-mobile' ).attr( 'placeholder', tablet );
    }

    // 1. Text Transform Button Group Handler
    $( document ).on( 'click', '.avozova-transform-btn', function ( e ) {
        e.preventDefault();
        var $btn = $( this );
        $btn.addClass( 'active' ).siblings().removeClass( 'active' );

        // Trigger change to update hidden JSON value
        $btn.closest( '.avozova-typography-fields' ).find( '.avozova-field-font-family' ).trigger( 'change' );
    } );

    // 2. Sync Field Values into JSON
    // The hidden input is excluded, otherwise its own change event would loop.
    $( document ).on(
        'input change',
        '.avozova-typography-fields select, .avozova-typography-fields input:not(.avozova-typography-hidden-val)',
        function () {
            var $fields = $( this ).closest( '.avozova-typography-fields' );
            var $hidden = $fields.find( '.avozova-typography-hidden-val' );

            var values = {
                'font-family':      $fields.find( '.avozova-field-font-family' ).val() || 'inherit',
                'font-weight':      $fields.find( '.avozova-field-font-weight' ).val() || 'inherit',
                'font-size':        $fields.find( '.avozova-field-font-size' ).val() || '',
                'font-size-tablet': $fields.find( '.avozova-field-font-size-tablet' ).val() || '',
                'font-size-mobile': $fields.find( '.avozova-field-font-size-mobile' ).val() || '',
                'font-size-unit':   $fields.find( '.avozova-field-font-size-unit' ).val() || 'px',
                'line-height':      $fields.find( '.avozova-field-line-height' ).val() || '',
                'letter-spacing':   $fields.find( '.avozova-field-letter-spacing' ).val() || '',
                'text-transform':   $fields.find( '.avozova-field-text-transform .avozova-transform-btn.active' ).attr( 'data-value' ) || 'none'
            };

            refreshSizePlaceholders( $fields );

            if ( $hidden.length ) {
                $hidden.val( JSON.stringify( values ) ).trigger( 'change' );
            }
        }
    );

    // 3. Preset -> settings
    //
    // The values of every preset are defined once, in PHP
    // (avozova_get_typography_presets). Each preset card carries them as JSON
    // in its data-avozova-values attribute: setting ID => values.

    /**
     * Update the visible drawer fields of a typography control,
     * so they match the values a preset just applied.
     */
    function syncFieldsUI( settingId, values ) {
        var $control = $( '#customize-control-' + settingId );

        if ( ! $control.length ) {
            return;
        }

        $control.find( '.avozova-field-font-family' ).val( values['font-family'] );
        $control.find( '.avozova-field-font-weight' ).val( values['font-weight'] );
        $control.find( '.avozova-field-font-size' ).val( values['font-size'] );
        $control.find( '.avozova-field-font-size-tablet' ).val( values['font-size-tablet'] );
        $control.find( '.avozova-field-font-size-mobile' ).val( values['font-size-mobile'] );
        $control.find( '.avozova-field-font-size-unit' ).val( values['font-size-unit'] );
        $control.find( '.avozova-field-line-height' ).val( values['line-height'] );
        $control.find( '.avozova-field-letter-spacing' ).val( values['letter-spacing'] );

        var $group = $control.find( '.avozova-field-text-transform' );
        $group.find( '.avozova-transform-btn' ).removeClass( 'active' );
        $group.find( '.avozova-transform-btn[data-value="' + values['text-transform'] + '"]' ).addClass( 'active' );

        refreshSizePlaceholders( $control.find( '.avozova-typography-fields' ) );
    }

    // Preset is a reusable Radio Card (real <input type="radio">).
    $( document ).on(
        'change',
        '#customize-control-avozova_typography_preset input[type="radio"]',
        function () {
            if ( typeof wp === 'undefined' || ! wp.customize ) {
                return;
            }

            var payload;

            try {
                payload = JSON.parse( $( this ).attr( 'data-avozova-values' ) || '' );
            } catch ( error ) {
                return;
            }

            if ( ! payload || 'object' !== typeof payload ) {
                return;
            }

            $.each( payload, function ( settingId, fontValues ) {
                // Anything a preset does not list stays at its default.
                var values = $.extend( {}, DEFAULT_VALUES, fontValues );

                wp.customize( settingId, function ( setting ) {
                    setting.set( JSON.stringify( values ) );
                } );

                syncFieldsUI( settingId, values );
            } );
        }
    );

} )( jQuery );