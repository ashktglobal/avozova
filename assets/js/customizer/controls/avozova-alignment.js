/**
 * File: assets/js/customizer/controls/avozova-alignment.js
 */
/**
 * Avozova Theme - Alignment Control JS
 *
 * @package Avozova_Theme
 */

( function( $ ) {
    'use strict';

    $( function() {

        /**
         * Keep the active class in sync with the checked radio.
         * Clicking a label checks its radio natively and fires 'change',
         * which also covers programmatic or external value changes.
         */
        $( document ).on( 'change', '.avozova-alignment-button-group input[type="radio"]', function() {
            var $input = $( this );
            var $group = $input.closest( '.avozova-alignment-button-group' );

            $group.find( '.avozova-alignment-btn' ).removeClass( 'active' );
            $input.closest( '.avozova-alignment-btn' ).addClass( 'active' );
        } );

    } );

} )( jQuery );