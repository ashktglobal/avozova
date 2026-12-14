/**
 * File: assets/js/customizer/controls/avozova-visibility.js
 */
/**
 * =========================================================
 * Avozova Theme - Device Visibility Control (Customizer)
 * =========================================================
 *
 * PHP : inc/customizer/controls/avozova-visibility.php
 *
 * Handles:
 * 1. The multi-select Device Visibility buttons (.avozova-device-multi-btn):
 *    the user picks the devices an element shows on; the value is saved
 *    as "desktop,tablet,mobile".
 * 2. Live preview of the Site Title / Tagline / Logo visibility settings
 *    for the current preview device.
 *
 * The single-select Responsive switcher (changes the preview device,
 * saves nothing) lives in avozova-responsive.js. This file only READS
 * the preview device; it never changes it.
 *
 * Supported devices: desktop, tablet, mobile.
 * =========================================================
 */

(function () {

    'use strict';

    // Same file loaded twice: initialise only once.
    if (window.avozovaVisibilityInit) {
        return;
    }
    window.avozovaVisibilityInit = true;


    /* =========================================================
     * 1. UPDATE CUSTOMIZER SETTING
     * ========================================================= */

    function avozovaUpdateCustomizerSetting(hiddenInput, value) {

        if (!hiddenInput) {
            return;
        }

        hiddenInput.value = value;

        var settingId = hiddenInput.getAttribute(
            'data-customize-setting-link'
        );

        if (
            settingId &&
            typeof wp !== 'undefined' &&
            wp.customize
        ) {

            var setting = wp.customize(settingId);

            if (setting) {
                setting.set(value);
                return;
            }
        }

        hiddenInput.dispatchEvent(
            new Event('change', {
                bubbles: true
            })
        );
    }


    /* =========================================================
     * 2. MULTI-SELECT VISIBILITY BUTTONS
     * ========================================================= */

    function avozovaSetVisibilityButtonActive(button, isActive) {

        button.classList.toggle('active', isActive);

        button.setAttribute(
            'aria-pressed',
            isActive ? 'true' : 'false'
        );
    }


    function avozovaInitVisibilityButtons() {

        document
            .querySelectorAll('.avozova-device-control-container .avozova-device-multi-btn')
            .forEach(function (button) {

                if (button.dataset.avozovaVisibilityReady === 'true') {
                    return;
                }

                button.dataset.avozovaVisibilityReady = 'true';

                button.addEventListener('click', function () {

                    var container = button.closest('.avozova-device-control-container');

                    if (!container) {
                        return;
                    }

                    var hiddenInput = container.querySelector(
                        '.avozova-device-hidden-val'
                    );

                    if (!hiddenInput) {
                        return;
                    }

                    avozovaSetVisibilityButtonActive(
                        button,
                        !button.classList.contains('active')
                    );

                    var activeDevices = [];

                    container
                        .querySelectorAll('.avozova-device-multi-btn.active')
                        .forEach(function (activeButton) {

                            var activeDevice =
                                activeButton.getAttribute('data-device');

                            if (activeDevice) {
                                activeDevices.push(activeDevice);
                            }
                        });

                    var newValue = activeDevices.join(',');

                    if (hiddenInput.value !== newValue) {
                        avozovaUpdateCustomizerSetting(hiddenInput, newValue);
                    }
                });

            });
    }


    /* =========================================================
     * 3. SITE IDENTITY VISIBILITY SETTINGS (LIVE PREVIEW)
     * ========================================================= */

    var avozovaDeviceVisibilitySettings = {

        avozova_site_title_visibility: [
            '.site-title',
            '.avozova-site-title'
        ],

        avozova_tagline_visibility: [
            '.site-description',
            '.avozova-site-description'
        ],

        avozova_logo_visibility: [
            '.custom-logo-link',
            '.avozova-site-logo'
        ]

    };


    /* =========================================================
     * 4. READ THE WordPress PREVIEW DEVICE (read only)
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


    /* =========================================================
     * 5. PREVIEW IFRAME DOCUMENT
     * ========================================================= */

    function avozovaGetPreviewDocument() {

        var iframe = null;

        if (
            typeof wp !== 'undefined' &&
            wp.customize &&
            wp.customize.previewer &&
            wp.customize.previewer.iframe &&
            wp.customize.previewer.iframe.length
        ) {
            iframe = wp.customize.previewer.iframe[0];
        }

        if (!iframe) {
            iframe = document.querySelector('#customize-preview iframe');
        }

        if (!iframe || !iframe.contentDocument) {
            return null;
        }

        return iframe.contentDocument;
    }


    /* =========================================================
     * 6. SETTING VALUE AND DEVICE CHECK
     * ========================================================= */

    /*
     * Returns null when the setting is not registered, so the preview
     * does not hide an element just because its setting is missing.
     * An empty string still means "no device selected".
     */

    function avozovaGetVisibilityValue(settingId) {

        if (
            typeof wp === 'undefined' ||
            !wp.customize
        ) {
            return null;
        }

        var setting = wp.customize(settingId);

        if (!setting) {
            return null;
        }

        var value = setting();

        if (Array.isArray(value)) {
            return value.join(',');
        }

        if (
            typeof value === 'undefined' ||
            value === null
        ) {
            return '';
        }

        return String(value);
    }


    function avozovaIsDeviceSelected(value, device) {

        if (
            typeof value === 'undefined' ||
            value === null
        ) {
            return false;
        }

        if (Array.isArray(value)) {
            return value.indexOf(device) !== -1;
        }

        value = String(value).trim();

        // Empty value means: no device selected.
        if (!value) {
            return false;
        }

        return value
            .split(',')
            .map(function (item) {
                return item.trim();
            })
            .filter(function (item) {
                return item !== '';
            })
            .indexOf(device) !== -1;
    }


    /* =========================================================
     * 7. BUILD AND APPLY LIVE PREVIEW CSS
     * ========================================================= */

    function avozovaBuildPreviewCSS(currentDevice) {

        var css = '';

        Object.keys(avozovaDeviceVisibilitySettings).forEach(function (settingId) {

            var value = avozovaGetVisibilityValue(settingId);

            // Setting not registered: leave the element alone.
            if (value === null) {
                return;
            }

            var selectors = avozovaDeviceVisibilitySettings[settingId];

            if (!avozovaIsDeviceSelected(value, currentDevice)) {

                css +=
                    selectors.join(',\n') +
                    ' {\n' +
                    '    display: none !important;\n' +
                    '}\n\n';
            }

        });

        return css;
    }


    function avozovaApplyLivePreview() {

        var previewDocument = avozovaGetPreviewDocument();

        if (!previewDocument || !previewDocument.head) {
            return;
        }

        var currentDevice = avozovaGetPreviewedDevice();

        var oldStyle = previewDocument.getElementById(
            'avozova-device-visibility-preview-css'
        );

        if (oldStyle) {
            oldStyle.remove();
        }

        var style = previewDocument.createElement('style');

        style.id = 'avozova-device-visibility-preview-css';

        style.textContent =
            '/* Avozova Device Visibility - Customizer Live Preview - ' +
            currentDevice +
            ' */\n\n' +
            avozovaBuildPreviewCSS(currentDevice);

        previewDocument.head.appendChild(style);
    }


    /* =========================================================
     * 8. LIVE PREVIEW BINDINGS
     * ========================================================= */

    /*
     * The preview frame sends 'ready' every time it (re)loads:
     * first load, refresh after a setting change, page navigation.
     */

    function avozovaBindPreviewReady() {

        if (
            typeof wp === 'undefined' ||
            !wp.customize ||
            !wp.customize.previewer ||
            typeof wp.customize.previewer.bind !== 'function'
        ) {
            return;
        }

        wp.customize.previewer.bind('ready', avozovaApplyLivePreview);
    }


    function avozovaBindVisibilitySettings() {

        if (
            typeof wp === 'undefined' ||
            !wp.customize
        ) {
            return;
        }

        Object.keys(avozovaDeviceVisibilitySettings).forEach(function (settingId) {

            var setting = wp.customize(settingId);

            if (!setting) {
                return;
            }

            setting.bind(avozovaApplyLivePreview);

        });
    }


    /*
     * The preview device changed (native buttons or the Responsive
     * switcher): re-apply the preview CSS for the new device.
     * Read only: this never changes the device.
     */

    function avozovaBindPreviewedDevice() {

        var deviceState = avozovaGetPreviewedDeviceState();

        if (
            !deviceState ||
            typeof deviceState.bind !== 'function'
        ) {
            return;
        }

        deviceState.bind(function () {

            // Give WordPress a moment to resize the preview iframe.
            setTimeout(avozovaApplyLivePreview, 50);

        });
    }


    /* =========================================================
     * 9. START
     * ========================================================= */

    var avozovaStarted         = false;
    var avozovaObserverTimer   = null;
    var avozovaObserverStarted = false;


    /*
     * Controls are embedded lazily when a section opens.
     * Re-initialise the buttons for new nodes.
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

            avozovaObserverTimer = setTimeout(avozovaInitVisibilityButtons, 50);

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

        avozovaInitVisibilityButtons();

        avozovaBindVisibilitySettings();

        avozovaBindPreviewedDevice();

        avozovaBindPreviewReady();

        // The preview may already be loaded.
        avozovaApplyLivePreview();
    }


    /*
     * If the file loads after the DOM is ready, DOMContentLoaded
     * has already fired, so check readyState instead of waiting.
     */

    function avozovaOnDomReady() {
        avozovaInitVisibilityButtons();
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