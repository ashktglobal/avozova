/**
 * File: assets/js/customizer/controls/avozova-radio-card.js
 */
/**
 * Avozova Theme - Radio Card Control JS
 *
 * Adds the "is-active" class to the selected radio card, both on
 * load and whenever the selection changes.
 *
 * @package Avozova
 */
( function( $ ) {
    'use strict';

    var WRAPPER = '.avozova-radio-cards-wrapper';
    var ITEM    = '.avozova-radio-card-item';

    /**
     * Marks the item of the checked radio as active inside a wrapper.
     */
    function syncWrapper( $wrapper ) {

        $wrapper.find( ITEM ).each( function() {

            var $item = $( this );

            $item.toggleClass(
                'is-active',
                $item.find( 'input[type="radio"]' ).prop( 'checked' )
            );
        } );
    }


    $( function() {

        // Initial state: the saved choice is highlighted on load.
        $( WRAPPER ).each( function() {
            syncWrapper( $( this ) );
        } );

        // Selection changes.
        $( document ).on( 'change', WRAPPER + ' input[type="radio"]', function() {
            syncWrapper( $( this ).closest( WRAPPER ) );
        } );
    } );

} )( jQuery );