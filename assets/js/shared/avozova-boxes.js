/**
 * File: assets/js/shared/avozova-boxes.js
 */
/**
 * Avozova Theme - Boxes Customizer Interactivity
 *
 * Shows or hides the box controls in the Customizer as soon as
 * the box count changes.
 *
 * The PHP active_callback controls the server-side state; this
 * script keeps the Customizer UI in sync instantly.
 *
 * Count limits come from PHP (AVOZOVA_Box_Base::MIN_BOXES,
 * MAX_BOXES and DEFAULT_BOXES) through wp_localize_script as
 * window.avozovaBoxesData. The fallback values below are used only
 * if that data is missing.
 *
 * Control IDs (created in PHP):
 *   avozova_box_{N}_title, avozova_box_{N}_desc, avozova_box_{N}_link
 *
 * @package AVOZOVA_Theme
 */

( function( $, api ) {
    'use strict';

    var data          = window.avozovaBoxesData || {};
    var MIN_BOXES     = parseInt( data.min, 10 )          || 1;
    var MAX_BOXES     = parseInt( data.max, 10 )          || 20;
    var DEFAULT_COUNT = parseInt( data.defaultCount, 10 ) || 4;
    var FIELDS        = [ 'title', 'desc', 'link' ];


    /**
     * Converts a value to an integer between MIN_BOXES and
     * MAX_BOXES. Returns DEFAULT_COUNT for an invalid value.
     */
    function toCount( value ) {

        var count = parseInt( value, 10 );

        if (
            isNaN( count ) ||
            count < MIN_BOXES ||
            count > MAX_BOXES
        ) {
            return DEFAULT_COUNT;
        }

        return count;
    }


    /**
     * Activates or deactivates the three controls of every box
     * according to the count.
     *
     * control.active is WordPress's own state, so this stays
     * compatible with the PHP active_callback.
     */
    function syncBoxControls( count ) {

        var box;

        for ( box = MIN_BOXES; box <= MAX_BOXES; box++ ) {

            $.each( FIELDS, function( index, field ) {

                var control = api.control(
                    'avozova_box_' + box + '_' + field
                );

                if ( control ) {
                    control.active.set( box <= count );
                }
            } );
        }
    }


    /**
     * Customizer ready.
     */
    api.bind( 'ready', function() {

        api( 'avozova_boxes_count_setting', function( setting ) {

            // Sync the initial state immediately.
            syncBoxControls( toCount( setting.get() ) );

            // Sync again whenever the count changes.
            setting.bind( function( newCount ) {
                syncBoxControls( toCount( newCount ) );
            } );
        } );
    } );

} )( jQuery, wp.customize );