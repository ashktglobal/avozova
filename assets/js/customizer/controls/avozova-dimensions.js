/**
 * File: assets/js/customizer/controls/avozova-dimensions.js
 */
/**
 * Avozova Customizer - Dimensions Control Interactivity with Icon Swap
 *
 * @version 2.1 (empty box = '' , 0 = real value, unit dropdown scoped)
 *
 * The control works in both directions:
 *   - typing in the boxes updates the Customizer setting
 *   - when the setting changes from outside (for example a preset
 *     picked in the radio cards) the boxes, unit and link icon
 *     update to match
 *
 * Rule: an empty box means "no value". It is saved as '' so the
 * default from the theme CSS files stays in effect. A typed 0 is a
 * real value: it is shown as 0 and saved as '0'.
 *
 * v2.1: the unit dropdown selectors are limited to
 * .avozova-box-model-wrapper, so they no longer clash with the
 * unit dropdown of the Slider control (same class names).
 */

( function( $, api ) {
    'use strict';

    // If this file is loaded twice, do not initialize a second time.
    if ( window.avozovaDimensionsInit ) {
        return;
    }
    window.avozovaDimensionsInit = true;
    window.avozovaDimensionsVersion = '2.1-scoped-unit-dropdown';

    var NS           = '.avozovaDim';
    var SIDES        = [ 'top', 'right', 'bottom', 'left' ];
    var UNITS        = [ 'px', '%', 'em', 'rem' ];
    var CONTROL_TYPE = 'avozova_box_model';


    /* =========================================================
     * HELPERS
     * ========================================================= */

    function avozovaSetLinkedState( $wrapper, isLinked ) {
        var $btn  = $wrapper.find( '.avozova-link-sides-btn' );
        var $icon = $btn.find( '.dashicons' );

        if ( isLinked ) {
            $btn.addClass( 'linked' );
            $icon.removeClass( 'dashicons-editor-unlink' ).addClass( 'dashicons-admin-links' );
        } else {
            $btn.removeClass( 'linked' );
            $icon.removeClass( 'dashicons-admin-links' ).addClass( 'dashicons-editor-unlink' );
        }
    }

    function avozovaSetUnit( $wrapper, unit ) {
        $wrapper.find( '.avozova-unit-label' ).text( unit );
        $wrapper.find( '.avozova-unit-option' ).each( function() {
            var $opt = $( this );
            $opt.toggleClass( 'active', $opt.attr( 'data-unit' ) === unit );
        } );
    }

    // Only the Dimensions control dropdowns are closed (not the Slider's).
    function avozovaCloseDropdowns( $except ) {
        var $all = $( '.avozova-box-model-wrapper .avozova-unit-dropdown' );
        if ( $except && $except.length ) {
            $all = $all.not( $except );
        }
        $all.removeClass( 'open' ).css( 'display', 'none' );
    }

    /**
     * What a side shows in its box. Empty stays empty (T / R / B / L
     * placeholder is visible). 0 is shown as "0".
     */
    function avozovaDisplaySide( value ) {
        if ( value === undefined || value === null || value === '' ) {
            return '';
        }

        return String( value );
    }

    /**
     * What a side SAVES. An empty box is saved as '' (no value),
     * so the CSS default is used on the front end.
     */
    function avozovaSaveSide( value ) {
        if ( value === undefined || value === null || value === '' || isNaN( parseFloat( value ) ) ) {
            return '';
        }

        return String( value );
    }

    /**
     * Setting value (JSON string or object) -> plain object.
     */
    function avozovaNormalizeValue( value ) {
        if ( 'string' === typeof value && '' !== value ) {
            try {
                value = JSON.parse( value );
            } catch ( err ) {
                value = {};
            }
        }

        return ( value && 'object' === typeof value ) ? value : {};
    }

    /**
     * Reads the current values from the boxes.
     * Empty box -> '' (no value).
     */
    function avozovaReadUi( $wrapper ) {
        var ui = {};

        $.each( SIDES, function( i, side ) {
            ui[ side ] = avozovaSaveSide( $wrapper.find( '.avozova-box-input[data-side="' + side + '"]' ).val() );
        } );

        ui.unit   = $wrapper.find( '.avozova-unit-label' ).text().trim() || 'px';
        ui.linked = $wrapper.find( '.avozova-link-sides-btn' ).hasClass( 'linked' ) ? '1' : '0';

        return ui;
    }

    /**
     * Boxes -> Customizer setting.
     */
    function avozovaUpdateCustomizerValue( $wrapper ) {
        var jsonVal = JSON.stringify( avozovaReadUi( $wrapper ) );
        var $hidden = $wrapper.find( '.avozova-box-model-hidden-val' );

        if ( $hidden.length ) {
            $hidden.val( jsonVal ).trigger( 'change' );
        }

        var $control = $wrapper.closest( '.customize-control' );
        if ( $control.length ) {
            var controlId = $control.attr( 'id' );
            if ( controlId ) {
                var settingName = controlId.replace( 'customize-control-', '' );
                if ( settingName && api && api.has( settingName ) ) {
                    api( settingName ).set( jsonVal );
                }
            }
        }
    }

    /**
     * Customizer setting -> boxes.
     * Does nothing when the boxes already show the same values, so it
     * never overwrites what the user is typing.
     */
    function avozovaSyncFromSetting( $wrapper, rawValue ) {
        var data = avozovaNormalizeValue( rawValue );
        var next = {};

        $.each( SIDES, function( i, side ) {
            next[ side ] = avozovaDisplaySide( data[ side ] );
        } );

        next.unit   = ( -1 !== $.inArray( data.unit, UNITS ) ) ? data.unit : 'px';
        next.linked = ( data.linked === undefined || String( data.linked ) === '1' || data.linked === true ) ? '1' : '0';

        var current = avozovaReadUi( $wrapper );
        var changed = false;

        $.each( SIDES, function( i, side ) {
            if ( avozovaDisplaySide( current[ side ] ) !== next[ side ] ) {
                changed = true;
            }
        } );

        if ( current.unit !== next.unit || current.linked !== next.linked ) {
            changed = true;
        }

        if ( ! changed ) {
            return;
        }

        $.each( SIDES, function( i, side ) {
            $wrapper.find( '.avozova-box-input[data-side="' + side + '"]' ).val( next[ side ] );
        } );

        avozovaSetUnit( $wrapper, next.unit );
        avozovaSetLinkedState( $wrapper, '1' === next.linked );
    }

    function avozovaBindControl( control ) {
        if ( ! control || ! control.params || CONTROL_TYPE !== control.params.type ) {
            return;
        }

        // The boxes exist only after the control content is rendered.
        control.deferred.embedded.done( function() {
            control.setting.bind( function( value ) {
                var $wrapper = control.container.find( '.avozova-box-model-wrapper' );

                if ( $wrapper.length ) {
                    avozovaSyncFromSetting( $wrapper, value );
                }
            } );
        } );
    }


    /* =========================================================
     * SETTING -> BOXES (runs once Customizer is ready)
     * ========================================================= */

    if ( api ) {
        api.bind( 'ready', function() {
            api.control.each( avozovaBindControl );
            api.control.bind( 'add', avozovaBindControl );
        } );
    }


    /* =========================================================
     * BOXES -> SETTING (click and input handlers)
     * ========================================================= */

    $( document ).ready( function() {

        // Remove old (non-namespaced) handlers first, so nothing fires twice.
        // NOTE: the off() line for '.avozova-reset-btn' was removed on purpose: that class is
        // shared with the Color control's reset, and off() could also remove that control's handler.
        $( document ).off( 'click', '.avozova-link-sides-btn, .avozova-link-sides-btn *' );
        $( document ).off( 'input change', '.avozova-box-input' );
        $( document ).off( 'click', '.avozova-unit-wrapper, .avozova-unit-label' );
        $( document ).off( 'click', '.avozova-unit-option' );
        $( document ).off( NS );


        /**
         * 1. LINK / UNLINK BUTTON
         */
        $( document ).on( 'click' + NS, '.avozova-link-sides-btn, .avozova-link-sides-btn *', function( e ) {
            e.preventDefault();
            e.stopPropagation();

            var $btn = $( this ).closest( '.avozova-link-sides-btn' );
            if ( ! $btn.length ) {
                return;
            }

            var $wrapper = $btn.closest( '.avozova-box-model-wrapper' );
            var $table   = $wrapper.find( '.avozova-single-box-table' );

            if ( ! $wrapper.length || ! $table.length ) {
                return;
            }

            var willLink = ! $btn.hasClass( 'linked' );

            avozovaSetLinkedState( $wrapper, willLink );

            if ( willLink ) {
                // When linking, give every box the first filled value.
                var valToUse = '';
                $table.find( '.avozova-box-input' ).each( function() {
                    var v = $( this ).val();
                    if ( v !== '' ) {
                        valToUse = v;
                        return false;
                    }
                } );

                if ( valToUse !== '' ) {
                    $table.find( '.avozova-box-input' ).val( valToUse );
                }
            }

            avozovaUpdateCustomizerValue( $wrapper );
        } );


        /**
         * 2. INPUT (linked mode keeps all four boxes in sync, unlinked changes only that side)
         */
        $( document ).on( 'input' + NS + ' change' + NS, '.avozova-box-input', function() {
            var $input   = $( this );
            var $wrapper = $input.closest( '.avozova-box-model-wrapper' );
            var $table   = $wrapper.find( '.avozova-single-box-table' );
            var $btn     = $wrapper.find( '.avozova-link-sides-btn' );

            if ( ! $wrapper.length || ! $table.length ) {
                return;
            }

            if ( $btn.hasClass( 'linked' ) ) {
                $table.find( '.avozova-box-input' ).not( $input ).val( $input.val() );
            }

            avozovaUpdateCustomizerValue( $wrapper );
        } );


        /**
         * 3. RESET (puts the default JSON back)
         * The click is listened for on the square box (.avozova-reset-box-field). A click on the
         * icon inside bubbles up to it, so the handler runs only once.
         * The default value comes from data-default of the inner .avozova-reset-btn.
         */
        $( document ).on( 'click' + NS, '.avozova-box-model-wrapper .avozova-reset-box-field', function( e ) {
            e.preventDefault();

            var $box     = $( this );
            var $wrapper = $box.closest( '.avozova-box-model-wrapper' );
            var $table   = $wrapper.find( '.avozova-single-box-table' );

            if ( ! $wrapper.length ) {
                return;
            }

            var defaults   = {};
            var rawDefault = $box.find( '.avozova-reset-btn' ).attr( 'data-default' ) || $box.attr( 'data-default' );

            if ( rawDefault ) {
                try {
                    defaults = JSON.parse( rawDefault ) || {};
                } catch ( err ) {
                    defaults = {};
                }
            }

            $.each( SIDES, function( i, side ) {
                // An empty default leaves the box empty, and '' is saved.
                $table.find( '.avozova-box-input[data-side="' + side + '"]' ).val( avozovaDisplaySide( defaults[ side ] ) );
            } );

            avozovaSetUnit( $wrapper, defaults.unit || 'px' );

            var linked = ( defaults.linked === undefined ) ? true : ( String( defaults.linked ) === '1' || defaults.linked === true );
            avozovaSetLinkedState( $wrapper, linked );

            avozovaUpdateCustomizerValue( $wrapper );
        } );


        /**
         * 4. UNIT DROPDOWN
         * The selectors are limited to .avozova-box-model-wrapper, so they do not clash with
         * the unit dropdown of the Slider control (same class names).
         */
        $( document ).on( 'click' + NS, '.avozova-box-model-wrapper .avozova-unit-wrapper, .avozova-box-model-wrapper .avozova-unit-label', function( e ) {
            e.stopPropagation();

            var $unitWrapper = $( this ).closest( '.avozova-unit-wrapper' );
            var $dropdown    = $unitWrapper.find( '.avozova-unit-dropdown' );
            var wasOpen      = $dropdown.hasClass( 'open' );

            avozovaCloseDropdowns( $dropdown );

            if ( wasOpen ) {
                $dropdown.removeClass( 'open' ).css( 'display', 'none' );
            } else {
                $dropdown.addClass( 'open' ).css( 'display', 'block' );
            }
        } );

        $( document ).on( 'click' + NS, function( e ) {
            if ( ! $( e.target ).closest( '.avozova-box-model-wrapper .avozova-unit-wrapper' ).length ) {
                avozovaCloseDropdowns();
            }
        } );

        $( document ).on( 'click' + NS, '.avozova-box-model-wrapper .avozova-unit-option', function( e ) {
            e.preventDefault();
            e.stopPropagation();

            var $option      = $( this );
            var $wrapper     = $option.closest( '.avozova-box-model-wrapper' );
            var selectedUnit = $option.attr( 'data-unit' ) || $option.text().trim();

            avozovaSetUnit( $wrapper, selectedUnit );
            avozovaCloseDropdowns();

            avozovaUpdateCustomizerValue( $wrapper );
        } );

    } );

} )( jQuery, window.wp && window.wp.customize );