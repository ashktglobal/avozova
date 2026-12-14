/**
 * File: assets/js/customizer/controls/avozova-drawer.js
 */
/**
 * Avozova Theme - Reusable Drawer
 *
 * Generic Drawer open / close behavior,
 * keyboard support, and dynamic Customizer
 * control integration.
 *
 * @package Avozova
 */

function avozovaDrawerBoot() {


    /* =========================================================
     * 1. DRAWER HELPERS
     * ========================================================= */

    function getDrawer(trigger) {

        var drawerId = trigger.getAttribute(
            'data-drawer-target'
        );

        return drawerId
            ? document.getElementById(drawerId)
            : null;
    }


    function isOpen(drawer) {

        /*
         * While an open / close animation is running, report the state the
         * drawer is heading to, so aria-expanded and the 'active' class
         * change immediately and not after the animation ends.
         */
        if (drawer._avozovaAnim) {
            return drawer._avozovaOpening === true;
        }

        return !drawer.hidden;
    }


    function syncTrigger(trigger, drawer) {

        var open = isOpen(drawer);

        trigger.classList.toggle(
            'active',
            open
        );

        trigger.setAttribute(
            'aria-expanded',
            open ? 'true' : 'false'
        );
    }


    /*
     * Run a callback at most once per animation frame.
     * The Customizer mutates the DOM a lot, so the observers
     * below are throttled instead of scanning on every mutation.
     */
    function oncePerFrame(callback) {

        var queued = false;

        return function () {

            if (queued) {
                return;
            }

            queued = true;

            window.requestAnimationFrame(function () {

                queued = false;

                callback();
            });
        };
    }


    /* =========================================================
     * 2. DRAWER OPEN / CLOSE
     * ========================================================= */

    /*
     * Smooth open / close.
     * The 'hidden' attribute stays the source of truth (PHP renders it, and
     * init sets it). The drawer is un-hidden before it opens and hidden only
     * after the close animation has finished.
     */
    var DRAWER_OPEN_DURATION  = 340;
    var DRAWER_CLOSE_DURATION = 280;

    /* Fast start, long soft landing (the curve native sheets and drawers use) */
    var DRAWER_EASING = 'cubic-bezier(0.32, 0.72, 0, 1)';

    /*
     * The fade is staggered against the height change, so the content never
     * shows half-clipped: on open it starts fading in at 25% of the time,
     * on close it is fully gone by 55% of the time.
     */
    var DRAWER_FADE_IN_START = 0.25;
    var DRAWER_FADE_OUT_END  = 0.55;


    function canAnimate(drawer) {

        if (typeof drawer.animate !== 'function') {
            return false;
        }

        return !(
            window.matchMedia &&
            window.matchMedia('(prefers-reduced-motion: reduce)').matches
        );
    }


    function finishDrawerAnimation(drawer) {

        var opening = drawer._avozovaOpening === true;

        drawer._avozovaAnim = null;

        drawer.style.overflow = '';
        drawer.hidden         = !opening;
    }


    function runDrawerAnimation(drawer, opening) {

        var style = window.getComputedStyle(drawer);

        var expanded = {
            height: drawer.getBoundingClientRect().height + 'px',
            paddingTop: style.paddingTop,
            paddingBottom: style.paddingBottom,
            borderTopWidth: style.borderTopWidth,
            opacity: 1
        };

        var collapsed = {
            height: '0px',
            paddingTop: '0px',
            paddingBottom: '0px',
            borderTopWidth: '0px',
            opacity: 0
        };

        /*
         * The middle keyframe only sets opacity, so height / padding / border
         * still run straight from the first to the last keyframe (with the
         * main easing), while the opacity gets its own, staggered timing.
         */
        var keyframes;

        if (opening) {

            keyframes = [
                Object.assign({ offset: 0, easing: DRAWER_EASING }, collapsed),
                { offset: DRAWER_FADE_IN_START, opacity: 0, easing: 'ease-out' },
                Object.assign({ offset: 1 }, expanded)
            ];

        } else {

            keyframes = [
                Object.assign({ offset: 0, easing: DRAWER_EASING }, expanded),
                { offset: DRAWER_FADE_OUT_END, opacity: 0, easing: 'linear' },
                Object.assign({ offset: 1 }, collapsed)
            ];
        }

        drawer.style.overflow = 'hidden';
        drawer._avozovaOpening = opening;

        var animation = drawer.animate(
            keyframes,
            {
                duration: opening ? DRAWER_OPEN_DURATION : DRAWER_CLOSE_DURATION,
                easing: 'linear'
            }
        );

        drawer._avozovaAnim = animation;

        animation.onfinish = function () {
            finishDrawerAnimation(drawer);
        };

        animation.oncancel = function () {
            finishDrawerAnimation(drawer);
        };
    }


    /* A fast second click reverses the running animation smoothly */
    function reverseDrawerAnimation(drawer) {

        drawer._avozovaOpening = !drawer._avozovaOpening;

        drawer._avozovaAnim.reverse();
    }


    function openDrawer(drawer) {

        if (drawer._avozovaAnim) {
            reverseDrawerAnimation(drawer);
            return;
        }

        drawer.hidden = false;

        if (canAnimate(drawer)) {
            runDrawerAnimation(drawer, true);
        }
    }


    function closeDrawer(drawer) {

        if (drawer._avozovaAnim) {
            reverseDrawerAnimation(drawer);
            return;
        }

        if (canAnimate(drawer)) {
            runDrawerAnimation(drawer, false);
        } else {
            drawer.hidden = true;
        }
    }


    function toggleDrawer(trigger) {

        var drawer = getDrawer(trigger);

        if (!drawer) {
            return;
        }

        if (isOpen(drawer)) {
            closeDrawer(drawer);
        } else {
            openDrawer(drawer);
        }

        syncTrigger(
            trigger,
            drawer
        );
    }


    /* =========================================================
     * 3. DRAWER INITIALIZATION
     * ========================================================= */

    function initDrawer(trigger) {

        if (
            trigger.getAttribute('data-avozova-init') === '1'
        ) {
            return;
        }

        var drawer = getDrawer(trigger);

        if (!drawer) {
            return;
        }

        trigger.setAttribute(
            'data-avozova-init',
            '1'
        );

        drawer.hidden = true;

        syncTrigger(
            trigger,
            drawer
        );
    }


    function initAllDrawers() {

        document
            .querySelectorAll('.avozova-drawer-trigger')
            .forEach(initDrawer);
    }


    initAllDrawers();


    new MutationObserver(
        oncePerFrame(initAllDrawers)
    ).observe(
        document.body,
        {
            childList: true,
            subtree: true
        }
    );


    /* =========================================================
     * 4. DRAWER TOGGLE (Context-Aware)
     * ========================================================= */

    document.body.addEventListener(
        'click',
        function (e) {

            var trigger = e.target.closest(
                '.avozova-drawer-trigger'
            );

            if (!trigger) {
                return;
            }

            if (!getDrawer(trigger)) {
                return;
            }

            /*
             * Context-aware check:
             * If this drawer is inside a Sortable list (e.g. Blog Archive),
             * clicking anywhere on the box must NOT open the drawer, so the
             * whole box can be dragged easily.
             * To open the drawer, the gear icon ('.avozova-drawer-icon')
             * has to be clicked.
             */
            var isSortableItem = trigger.closest('.avozova-sortable') !== null;

            if (isSortableItem) {

                var isGearClick = e.target.closest('.avozova-drawer-icon');

                if (!isGearClick) {
                    return;
                }
            }

            toggleDrawer(trigger);
        }
    );


    /* =========================================================
     * 5. KEYBOARD SUPPORT
     * ========================================================= */

    document.body.addEventListener(
        'keydown',
        function (e) {

            if (
                e.key !== 'Enter' &&
                e.key !== 'Spacebar' &&
                e.key !== ' '
            ) {
                return;
            }

            if (e.repeat) {
                return;
            }

            var trigger = e.target.closest(
                '.avozova-drawer-trigger'
            );

            if (!trigger) {
                return;
            }

            /* Only when the trigger itself has focus, never a nested control */
            if (e.target !== trigger) {
                return;
            }

            if (!getDrawer(trigger)) {
                return;
            }

            e.preventDefault();

            /*
             * Toggle directly instead of trigger.click(): a synthetic click
             * targets the trigger, not the gear, so the Sortable context
             * check above would block keyboard users from opening the drawer.
             */
            toggleDrawer(trigger);
        }
    );


    /* =========================================================
     * 6. MOVE TARGET CONTROLS INTO DRAWERS
     * ========================================================= */

    function moveControlsIntoDrawers() {

        document
            .querySelectorAll('.avozova-drawer-trigger')
            .forEach(function (trigger) {

                var controlKeys = trigger.getAttribute(
                    'data-drawer-control'
                );

                if (!controlKeys) {
                    return;
                }

                var drawer = getDrawer(trigger);

                if (!drawer) {
                    return;
                }

                var drawerInner = drawer.querySelector(
                    '.avozova-drawer-inner'
                );

                if (!drawerInner) {
                    return;
                }

                controlKeys
                    .split(',')
                    .map(function (key) {
                        return key.trim();
                    })
                    .filter(Boolean)
                    .forEach(function (controlKey) {

                        var control = document.getElementById(
                            'customize-control-' + controlKey
                        );

                        if (!control) {
                            return;
                        }

                        if (
                            !drawerInner.contains(control)
                        ) {
                            drawerInner.appendChild(control);
                        }
                    });
            });
    }


    moveControlsIntoDrawers();


    new MutationObserver(
        oncePerFrame(moveControlsIntoDrawers)
    ).observe(
        document.body,
        {
            childList: true,
            subtree: true
        }
    );


}


/*
 * Run now if the DOM is already ready (script loaded late),
 * otherwise wait for DOMContentLoaded.
 */
if ( document.readyState === 'loading' ) {
    document.addEventListener( 'DOMContentLoaded', avozovaDrawerBoot );
} else {
    avozovaDrawerBoot();
}



/* =========================================================
 * Drawer Eye (show / hide) button
 * Switches the setting linked to the drawer, and does NOT
 * open or close the drawer.
 *
 * Repeater rows (Social Icons) are skipped here: their eye button
 * has its own handler in avozova-repeater.js.
 * ========================================================= */
( function () {
    'use strict';

    function getEyeButton( target ) {
        return target && target.closest
            ? target.closest( '.avozova-drawer-visibility' )
            : null;
    }

    document.addEventListener( 'click', function ( event ) {

        var button = getEyeButton( event.target );

        if ( ! button ) {
            return;
        }

        // Repeater rows (Social Icons) have their own eye handler in
        // avozova-repeater.js. Do not intercept those buttons here.
        if ( button.classList.contains( 'avozova-repeater-visibility' ) ) {
            return;
        }

        event.preventDefault();
        event.stopPropagation();

        var trigger = button.closest( '.avozova-drawer-trigger' );
        var input   = trigger ? trigger.querySelector( 'input[type="checkbox"]' ) : null;

        if ( ! input ) {
            return;
        }

        input.checked = ! input.checked;
        input.dispatchEvent( new Event( 'change', { bubbles: true } ) );

        button.classList.toggle( 'inactive', ! input.checked );
        button.setAttribute( 'aria-pressed', input.checked ? 'true' : 'false' );

    }, true );

    document.addEventListener( 'keydown', function ( event ) {

        if ( 'Enter' !== event.key && ' ' !== event.key ) {
            return;
        }

        if ( getEyeButton( event.target ) ) {
            event.stopPropagation();
        }

    }, true );

} )();