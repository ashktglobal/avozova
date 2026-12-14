/**
 * File: assets/js/customizer/controls/avozova-responsive.js
 */
/**
 * =========================================================
 * Avozova Theme - Responsive Device Switcher (Customizer)
 * =========================================================
 *
 * PHP : inc/customizer/controls/avozova-responsive.php
 *
 * Handles:
 * 1. The single-select Desktop / Tablet / Mobile switcher buttons
 *    (.avozova-device-btn). A click changes the Customizer preview
 *    device, like the WordPress Desktop / Tablet / Mobile icons.
 * 2. Responsive controls (.avozova-responsive-control): only the field
 *    of the active device (.avozova-responsive-field) is shown.
 * 3. Sync with the WordPress preview device (both ways).
 *
 * It saves nothing. The multi-select Device Visibility control lives in
 * avozova-visibility.js.
 * =========================================================
 */

(function () {

    'use strict';

    // Same file loaded twice: initialise only once.
    if (window.avozovaResponsiveInit) {
        return;
    }
    window.avozovaResponsiveInit = true;


    /* =========================================================
     * 1. WordPress PREVIEW DEVICE
     * ========================================================= */

    function avozovaGetPreviewedDeviceState() {

        if (
            typeof wp === 'undefined' ||
            !wp.customize
        ) {
            return null;
        }

        // Core keeps it here: wp.customize.previewedDevice.
        if (
            wp.customize.previewedDevice &&
            typeof wp.customize.previewedDevice.get === 'function'
        ) {
            return wp.customize.previewedDevice;
        }

        // Fallback for builds that keep it in the state collection.
        if (typeof wp.customize.state === 'function') {

            var deviceState = wp.customize.state('previewedDevice');

            if (
                deviceState &&
                typeof deviceState.get === 'function'
            ) {
                return deviceState;
            }
        }

        return null;
    }


    function avozovaGetPreviewedDevice() {

        var deviceState = avozovaGetPreviewedDeviceState();

        if (deviceState) {

            var device = deviceState.get();

            if (device) {
                return device;
            }
        }

        return 'desktop';
    }


    /*
     * Change the native Customizer preview device.
     * Falls back to a UI-only sync if the API is not available.
     */

    function avozovaSetPreviewedDevice(device) {

        var deviceState = avozovaGetPreviewedDeviceState();

        if (
            deviceState &&
            typeof deviceState.set === 'function'
        ) {
            deviceState.set(device);
            return;
        }

        avozovaSyncResponsiveControls(device);
    }


    /* =========================================================
     * 2. SWITCHER BUTTONS
     * ========================================================= */

    /*
     * Keep the 'active' class, aria-pressed and the container's
     * data-active (the CSS slides the highlight to it) in step.
     */

    function avozovaSetSwitcherButtonActive(button, isActive) {

        button.classList.toggle('active', isActive);

        button.setAttribute(
            'aria-pressed',
            isActive ? 'true' : 'false'
        );

        if (isActive && button.parentNode) {
            button.parentNode.setAttribute(
                'data-active',
                button.getAttribute('data-device')
            );
        }
    }


    function avozovaInitSwitcherButtons() {

        document
            .querySelectorAll('.avozova-device-control-container .avozova-device-btn')
            .forEach(function (button) {

                if (button.dataset.avozovaResponsiveReady === 'true') {
                    return;
                }

                button.dataset.avozovaResponsiveReady = 'true';

                button.addEventListener('click', function () {

                    var device = button.getAttribute('data-device');

                    // UI only: this switcher saves nothing. Writing a setting
                    // here made the Customizer refresh the preview (blur /
                    // dark overlay) and mark the page as changed. It only
                    // changes the native preview device, so the Responsive
                    // controls show the matching field.
                    if (device) {
                        avozovaSetPreviewedDevice(device);
                    }
                });

            });
    }


    /* =========================================================
     * 3. RESPONSIVE CONTROLS (DESKTOP / TABLET / MOBILE FIELDS)
     * ========================================================= */

    /*
     * UI only (saves nothing):
     * 1. Highlight the matching button in every switcher.
     * 2. Show only the active device's field in every Responsive control.
     */

    function avozovaSyncResponsiveControls(device) {

        device = device || avozovaGetPreviewedDevice();

        document
            .querySelectorAll('.avozova-device-control-container .avozova-device-btn')
            .forEach(function (button) {

                avozovaSetSwitcherButtonActive(
                    button,
                    button.getAttribute('data-device') === device
                );

            });

        document
            .querySelectorAll('.avozova-responsive-control')
            .forEach(function (control) {

                var hasField = control.querySelector(
                    '.avozova-responsive-field[data-device="' + device + '"]'
                );

                // If this control has no field for the device,
                // keep showing the desktop field.
                var target = hasField ? device : 'desktop';

                control
                    .querySelectorAll('.avozova-responsive-field')
                    .forEach(function (field) {

                        field.style.display =
                            field.getAttribute('data-device') === target
                                ? ''
                                : 'none';

                    });

            });
    }


    /* =========================================================
     * 4. FOLLOW THE WordPress PREVIEW DEVICE
     * ========================================================= */

    /*
     * Fires when the native Desktop / Tablet / Mobile buttons
     * OR the switcher buttons are clicked.
     */

    function avozovaBindPreviewedDevice() {

        var deviceState = avozovaGetPreviewedDeviceState();

        if (
            !deviceState ||
            typeof deviceState.bind !== 'function'
        ) {
            return;
        }

        deviceState.bind(function (newDevice) {
            avozovaSyncResponsiveControls(newDevice);
        });
    }


    /* =========================================================
     * 5. START
     * ========================================================= */

    var avozovaStarted         = false;
    var avozovaObserverTimer   = null;
    var avozovaObserverStarted = false;

    function avozovaRefresh() {
        avozovaInitSwitcherButtons();
        avozovaSyncResponsiveControls();
    }


    /*
     * Controls are embedded lazily when a section opens.
     * Re-initialise buttons and responsive fields for new nodes.
     * Only the Customizer controls area is observed.
     */

    function avozovaStartControlsObserver() {

        if (
            avozovaObserverStarted ||
            typeof MutationObserver === 'undefined'
        ) {
            return;
        }

        var target =
            document.getElementById('customize-theme-controls') ||
            document.body;

        if (!target) {
            return;
        }

        avozovaObserverStarted = true;

        var observer = new MutationObserver(function (mutations) {

            var added = mutations.some(function (mutation) {
                return mutation.addedNodes && mutation.addedNodes.length;
            });

            if (!added) {
                return;
            }

            // Debounce: many nodes are added at once when a section opens.
            clearTimeout(avozovaObserverTimer);

            avozovaObserverTimer = setTimeout(avozovaRefresh, 50);

        });

        observer.observe(
            target,
            {
                childList: true,
                subtree: true
            }
        );
    }


    function avozovaStart() {

        // Runs once, whichever trigger (ready / load) fires first.
        if (avozovaStarted) {
            return;
        }

        avozovaStarted = true;

        avozovaBindPreviewedDevice();

        avozovaRefresh();
    }


    /*
     * If the file loads after the DOM is ready, DOMContentLoaded
     * has already fired, so check readyState instead of waiting.
     */

    function avozovaOnDomReady() {
        avozovaRefresh();
        avozovaStartControlsObserver();
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', avozovaOnDomReady);
    } else {
        avozovaOnDomReady();
    }

    if (
        typeof wp !== 'undefined' &&
        wp.customize
    ) {

        wp.customize.bind('ready', avozovaStart);

        // Safety net: if 'ready' already fired before this script ran.
        window.addEventListener('load', avozovaStart);
    }

})();