/**
 * File: assets/js/customizer/controls/avozova-subpanel.js
 */
/**
 * Avozova - Sub-Panel Trigger Framework Logic
 *
 * Clicking the gear icon of an .avozova-subpanel-trigger moves the user to the
 * Customizer section (or panel) named in its data-subpanel attribute.
 *
 * Other icons of the trigger (see Avozova_SubPanel_Trigger_Control):
 * - Eye button   (.avozova-subpanel-visibility): switches the setting linked to
 *                the trigger. It does NOT open the section.
 * - Close button (.avozova-subpanel-close): no logic here. Its click action belongs to
 *                the component that uses the trigger.
 * - Toggle switch (.avozova-card-toggle): no logic here. The checkbox is linked
 *                to the control's setting through data-customize-setting-link, so
 *                the Customizer saves it by itself. It does NOT open the section.
 *
 * Special target:
 * - avozova_menu_shortcut : opens the menu assigned to the Off Canvas Menu
 *                           location, or Menu Locations if none is assigned.
 *
 * Generic sub-panel behaviour (no per-section code needed):
 * - Back button : a section opened from a trigger goes back to the section
 *                 that holds that trigger.
 * - Hide in list: a trigger created with 'hide_in_list' => true hides the
 *                 sub-panel row from the panel list.
 *
 * Note: Drawer open/close is handled ONLY by avozova-drawer.js.
 * Do not add drawer toggle logic here, or the drawer will be
 * toggled twice on a single click.
 *
 * @package Avozova
 */

( function( $ ) {
    'use strict';

    /**
     * Focus a Customizer section or panel by ID.
     *
     * @param {string} id Section or panel ID.
     * @return {boolean} True when a target was found.
     */
    function focusTarget( id ) {

        var api = wp.customize;

        if ( api.section( id ) ) {
            api.section( id ).focus();
            return true;
        }

        if ( api.panel( id ) ) {
            api.panel( id ).focus();
            return true;
        }

        return false;
    }

    /**
     * Open the menu used by the Off Canvas Menu location.
     * Falls back to Menu Locations, then to the Menus panel.
     */
    function openOffCanvasMenu() {

        var location = wp.customize( 'nav_menu_locations[avozova_off_canvas]' );
        var menuId   = location ? parseInt( location.get(), 10 ) : 0;

        if ( menuId > 0 && focusTarget( 'nav_menu[' + menuId + ']' ) ) {
            return;
        }

        if ( focusTarget( 'menu_locations' ) ) {
            return;
        }

        focusTarget( 'nav_menus' );
    }

    $( document ).ready( function() {

        /* Click on a trigger box. */
        $( document ).on( 'click', '.avozova-subpanel-trigger', function( e ) {

            /* Eye button, close button and toggle switch never open the section. */
            if ( $( e.target ).closest( '.avozova-card-action, .avozova-card-toggle', this ).length ) {
                return;
            }

            /* Only the gear icon (or anything inside it) should react,
             * the rest of the box stays inactive. */
            var $gear = $( e.target ).closest(
                '.avozova-card-icon, .avozova-gear-icon, .dashicons, svg, i',
                this
            );

            if ( 0 === $gear.length ) {
                return;
            }

            e.preventDefault();
            e.stopPropagation();

            var targetId = $( this ).attr( 'data-subpanel' );

            if ( typeof wp === 'undefined' || ! wp.customize || ! targetId ) {
                return;
            }

            if ( 'avozova_menu_shortcut' === targetId ) {
                openOffCanvasMenu();
                return;
            }

            focusTarget( targetId );
        } );

        /* Eye button: switch the linked setting, do not open the section. */
        $( document ).on( 'click', '.avozova-subpanel-visibility', function( e ) {

            e.preventDefault();

            var $button = $( this );
            var $input  = $button
                .closest( '.avozova-subpanel-trigger' )
                .find( '.avozova-subpanel-visibility-input' );

            if ( 0 === $input.length ) {
                return;
            }

            var visible = ! $input.prop( 'checked' );

            $input.prop( 'checked', visible ).trigger( 'change' );

            $button
                .toggleClass( 'inactive', ! visible )
                .attr( 'aria-pressed', visible ? 'true' : 'false' );
        } );

        /* Back button inside the Site Title & Logo section:
         * go straight back to Site Identity. */
        $( document ).on( 'click', '#customize-section-avozova_site_title_logo_section .customize-section-back', function( e ) {

            e.preventDefault();

            if ( typeof wp !== 'undefined' && wp.customize && wp.customize.section( 'title_tagline' ) ) {
                wp.customize.section( 'title_tagline' ).focus();
            }
        } );

    } );

    /* ---------------------------------------------------------
     * Generic sub-panel parents (reusable).
     *
     * Every Avozova_SubPanel_Trigger_Control knows its own section
     * (control.section()) and the section it opens (subpanel_id).
     * So the back target and the "hide in list" option need no
     * per-section code: a new sub-panel only needs its trigger.
     * --------------------------------------------------------- */
    if ( typeof wp !== 'undefined' && wp.customize ) {

        wp.customize.bind( 'ready', function() {

            var api      = wp.customize;
            var parentOf = {};

            api.control.each( function( control ) {

                var p = control.params || {};

                if ( 'avozova_subpanel_trigger' !== p.type || ! p.subpanel_id || ! api.section( p.subpanel_id ) ) {
                    return;
                }

                // Sub-panel section ID => section that holds its trigger.
                parentOf[ p.subpanel_id ] = control.section();

                // Hide the sub-panel row from the panel list (opt-in).
                if ( p.hide_in_list ) {

                    var sub  = api.section( p.subpanel_id );
                    var head = sub.headContainer || sub.container;

                    if ( head && head[0] ) {
                        head[0].style.setProperty( 'display', 'none', 'important' );
                    }
                }
            } );

            /* Back button: return to the section that holds the trigger. */
            $( document ).on( 'click', '.customize-section-back', function() {

                var $section = $( this ).closest( '.control-section' );
                var id       = ( $section.attr( 'id' ) || '' ).replace( /^(sub-)?accordion-section-/, '' );

                if ( parentOf[ id ] && api.section( parentOf[ id ] ) ) {
                    api.section( parentOf[ id ] ).focus();
                }
            } );
        } );
    }

} )( jQuery );