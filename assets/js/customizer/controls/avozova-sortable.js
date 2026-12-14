/**
 * File: assets/js/customizer/controls/avozova-sortable.js
 */
/**
 * Avozova Theme - Reusable Sortable (Drag & Drop) Control
 *
 * Moves the item controls (for example the drawer rows) into the sortable
 * list, makes the entire item box draggable, and saves the new order in
 * the control's own setting as a comma separated list of item keys.
 *
 * @package Avozova_Theme
 */

( function ( $, wp ) {
    'use strict';

    var api = wp && wp.customize ? wp.customize : null;

    /* =========================================================
     * 1. HELPERS
     * ========================================================= */

    function getItems( $root ) {
        try {
            return JSON.parse( $root.attr( 'data-items' ) ) || {};
        } catch ( error ) {
            return {};
        }
    }

    function getDefaultKeys( $root ) {
        return Object.keys( getItems( $root ) );
    }

    function getList( $root ) {
        return $root.find( '.avozova-sortable-list' ).first();
    }

    function getSetting( $root ) {
        var settingId = $root.attr( 'data-setting' );
        return ( api && settingId ) ? api( settingId ) : null;
    }

    function findItem( $list, key ) {
        return $list.children( '.avozova-sortable-item' ).filter( function () {
            return $( this ).attr( 'data-key' ) === key;
        } );
    }

    /* =========================================================
     * 2. ORDER (read saved order / write new order)
     * ========================================================= */

    function getOrderedKeys( $root ) {
        var setting = getSetting( $root );
        var value   = setting ? String( setting.get() || '' ) : '';
        var allowed = getDefaultKeys( $root );

        var keys = value
            .split( ',' )
            .map( function ( key ) {
                return String( key ).trim();
            } )
            .filter( function ( key, index, list ) {
                return key && allowed.indexOf( key ) !== -1 && list.indexOf( key ) === index;
            } );

        allowed.forEach( function ( key ) {
            if ( keys.indexOf( key ) === -1 ) {
                keys.push( key );
            }
        } );

        return keys;
    }

    function applyOrder( $root ) {
        var $list = getList( $root );

        getOrderedKeys( $root ).forEach( function ( key ) {
            var $item = findItem( $list, key );

            if ( $item.length ) {
                $list.append( $item );
            }
        } );
    }

    function saveOrder( $root ) {
        var setting = getSetting( $root );
        var keys    = [];

        getList( $root )
            .children( '.avozova-sortable-item' )
            .each( function () {
                keys.push( $( this ).attr( 'data-key' ) );
            } );

        getDefaultKeys( $root ).forEach( function ( key ) {
            if ( keys.indexOf( key ) === -1 ) {
                keys.push( key );
            }
        } );

        if ( setting ) {
            setting.set( keys.join( ',' ) );
            showSavedNotice( $root );
        }
    }

    /* =========================================================
     * 2.1 SAVED NOTICE
     *
     * A small badge (styled in avozova-sortable.css) that appears for a
     * moment after the order changes. The label comes from the
     * data-saved-label attribute printed by avozova-sortable.php.
     * The element is a live region, so screen readers announce it too.
     * ========================================================= */

    function ensureNotice( $root ) {
        var $list   = getList( $root );
        var $notice = $list.children( '.avozova-sortable-saved-notice' ).first();

        if ( ! $notice.length && $root.attr( 'data-saved-label' ) ) {
            $notice = $( '<span class="avozova-sortable-saved-notice" role="status" aria-live="polite"></span>' );
            $list.append( $notice );
        }

        return $notice;
    }

    function showSavedNotice( $root ) {
        var $notice = ensureNotice( $root );
        var label   = $root.attr( 'data-saved-label' );

        if ( ! $notice.length || ! label ) {
            return;
        }

        window.clearTimeout( $notice.data( 'hideTimer' ) );
        window.clearTimeout( $notice.data( 'clearTimer' ) );

        $notice.text( label ).addClass( 'is-visible' );

        $notice.data( 'hideTimer', window.setTimeout( function () {
            $notice.removeClass( 'is-visible' );

            // Empty the text after the fade-out so the next save is announced again
            $notice.data( 'clearTimer', window.setTimeout( function () {
                $notice.text( '' );
            }, 400 ) );
        }, 1800 ) );
    }

    /* =========================================================
     * 3. MOVE ITEM CONTROLS INTO THE LIST
     * ========================================================= */

    function attachItems( $root ) {
        var items = getItems( $root );
        var $list = getList( $root );
        var added = false;

        $.each( items, function ( key, controlId ) {
            var control = null;
            var $body;

            // 1. Find the control through the Customizer API
            if ( api && typeof api.control === 'function' ) {
                var controlInstance = api.control( controlId );
                if ( controlInstance && controlInstance.container ) {
                    control = controlInstance.container.get( 0 );
                }
            }

            // 2. If the API does not return it, look it up by DOM id
            if ( ! control ) {
                control = document.getElementById( 'customize-control-' + controlId );
            }

            if ( ! control ) {
                return;
            }

            var $item = findItem( $list, key );

            // Create the sortable item if it does not exist yet
            if ( ! $item.length ) {
                $item = $( '<div class="avozova-sortable-item"></div>' ).attr( 'data-key', key );
                $body = $( '<div class="avozova-sortable-body"></div>' );

                $body.append( control );
                $item.append( $body );
                $list.append( $item );

                added = true;
            } else {
                // The item exists but the control is not inside it: move it in
                $body = $item.find( '.avozova-sortable-body' ).first();

                if ( $body.length && ! $.contains( $body.get( 0 ), control ) ) {
                    $body.empty().append( control );
                    added = true;
                }
            }
        } );

        if ( added ) {
            applyOrder( $root );

            if ( $list.data( 'ui-sortable' ) ) {
                $list.sortable( 'refresh' );
            }
        }
    }

    /* =========================================================
     * 4. SORTABLE INITIALIZATION (Whole Box Draggable)
     * ========================================================= */

    function initSortable( $root ) {
        var $list = getList( $root );

        if (
            $root.data( 'avozovaSortableReady' ) ||
            ! $list.length ||
            ! $.fn.sortable
        ) {
            return;
        }

        $root.data( 'avozovaSortableReady', true );

        // Create the (empty) live region now, so screen readers register it
        // before the first announcement.
        ensureNotice( $root );

        $list.sortable( {
            items: '> .avozova-sortable-item',
            // A drag starts only after the pointer moves 5px, so a slightly
            // shaky click on the box is never mistaken for a drag.
            distance: 5,
            // No handle: the whole box is used to drag.
            // A drag never starts on these elements, so the gear, the eye and
            // form controls keep working. '.avozova-drawer-content' protects the
            // open drawer body (color picker, sliders, radio buttons, labels),
            // which lives inside the item and must never start a drag.
            cancel: 'input, textarea, button, select, option, .avozova-drawer-icon, .avozova-drawer-visibility, .avozova-drawer-content',
            axis: 'y',
            tolerance: 'pointer',
            forcePlaceholderSize: true,
            placeholder: 'avozova-sortable-placeholder',
            update: function () {
                saveOrder( $root );
            }
        } );
    }

    function initAll() {
        $( '.avozova-sortable' ).each( function () {
            var $root = $( this );

            if ( ! getSetting( $root ) ) {
                return;
            }

            attachItems( $root );
            initSortable( $root );
        } );
    }

    /* =========================================================
     * 5. KEYBOARD SUPPORT (Arrow Up / Arrow Down)
     * ========================================================= */

    $( document ).on( 'keydown', '.avozova-sortable-item', function ( event ) {

        if ( 'ArrowUp' !== event.key && 'ArrowDown' !== event.key ) {
            return;
        }

        if ( event.altKey || event.ctrlKey || event.metaKey || event.shiftKey ) {
            return;
        }

        /*
         * React only when focus is on the item row itself (its trigger or
         * handle). Arrow keys pressed inside an open drawer (select, number
         * input, range slider, radio buttons...) must keep their own meaning
         * and must never reorder the list.
         */
        if ( ! $( event.target ).is( '.avozova-sortable-item, .avozova-drawer-trigger, .avozova-sortable-handle' ) ) {
            return;
        }

        var $item       = $( this );
        var $root       = $item.closest( '.avozova-sortable' );
        var focusTarget = event.target;
        var $target;

        if ( 'ArrowUp' === event.key ) {
            $target = $item.prev( '.avozova-sortable-item' );

            if ( $target.length ) {
                $item.insertBefore( $target );
            }
        } else {
            $target = $item.next( '.avozova-sortable-item' );

            if ( $target.length ) {
                $item.insertAfter( $target );
            }
        }

        event.preventDefault();

        if ( ! $target.length ) {
            return;
        }

        saveOrder( $root );

        // Moving a node in the DOM drops its focus: give it back to the
        // element that had it, and keep it visible inside the scrolling panel.
        focusTarget.focus();

        if ( focusTarget.scrollIntoView ) {
            focusTarget.scrollIntoView( { block: 'nearest' } );
        }
    } );

    /* =========================================================
     * 6. START
     * ========================================================= */

    $( function () {
        initAll();

        if ( api ) {
            api.bind( 'ready', initAll );

            // Whenever any section is opened, move its controls into the
            // sortable list (the section's controls render lazily).
            var bindSection = function ( section ) {
                if ( ! section || ! section.expanded ) {
                    return;
                }

                section.expanded.bind( function ( isExpanded ) {
                    if ( isExpanded ) {
                        setTimeout( function () {
                            initAll();
                        }, 200 );
                    }
                } );
            };

            if ( api.section && typeof api.section.each === 'function' ) {
                api.section.each( bindSection );
                api.section.bind( 'add', bindSection );
            }
        }

        // MutationObserver: runs again automatically, but only when a sortable
        // or a Customizer control is added. Drag placeholders, notices and
        // other DOM changes are ignored, and only the controls pane is watched.
        function mutationNeedsInit( mutations ) {
            var selector = '.avozova-sortable, .customize-control';

            for ( var i = 0; i < mutations.length; i++ ) {
                var added = mutations[ i ].addedNodes;

                for ( var j = 0; j < added.length; j++ ) {
                    var node = added[ j ];

                    if ( 1 !== node.nodeType ) {
                        continue;
                    }

                    if ( node.matches( selector ) || node.querySelector( selector ) ) {
                        return true;
                    }
                }
            }

            return false;
        }

        var observerTimeout;
        var observer = new MutationObserver( function ( mutations ) {
            if ( ! mutationNeedsInit( mutations ) ) {
                return;
            }

            clearTimeout( observerTimeout );
            observerTimeout = setTimeout( function () {
                initAll();
            }, 100 );
        } );

        observer.observe( document.getElementById( 'customize-theme-controls' ) || document.body, {
            childList: true,
            subtree: true
        } );
    } );

} )( jQuery, window.wp );