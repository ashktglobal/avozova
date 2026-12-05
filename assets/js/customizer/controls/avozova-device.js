/**
 * =========================================================
 * Avozova Theme - Device Customizer JavaScript
 * =========================================================
 *
 * Handles:
 * 1. Single Device Visibility Controls
 * 2. Multi Device Visibility Controls
 * 3. Responsive Controls (Desktop / Tablet / Mobile fields)
 * 4. Customizer Setting Synchronization
 * 5. Live Preview Visibility
 * 6. WordPress Native Preview Device Sync
 *
 * Supported Devices:
 * - desktop
 * - tablet
 * - mobile
 * =========================================================
 */

(function () {

    'use strict';

    // Same file do baar load ho to dusri baar init na ho.
    if (window.avozovaDeviceInit) {
        return;
    }
    window.avozovaDeviceInit = true;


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
     * 2. DEVICE VISIBILITY BUTTONS (SINGLE + MULTI)
     * ========================================================= */

    /*
     * Keep the 'active' class and aria-pressed in step.
     */

    function avozovaSetButtonActive(button, isActive) {

        button.classList.toggle('active', isActive);

        button.setAttribute(
            'aria-pressed',
            isActive ? 'true' : 'false'
        );

        // Single switcher: tell the container which device is active, so
        // the CSS can slide the highlight to it.
        if (
            isActive &&
            button.classList.contains('avozova-device-btn') &&
            button.parentNode
        ) {
            button.parentNode.setAttribute(
                'data-active',
                button.getAttribute('data-device')
            );
        }
    }

    function avozovaInitDeviceControls(container) {

        if (!container) {
            return;
        }

        var buttons = container.querySelectorAll(
            '.avozova-device-btn, .avozova-device-multi-btn'
        );

        if (!buttons.length) {
            return;
        }

        buttons.forEach(function (button) {

            if (button.dataset.avozovaDeviceReady === 'true') {
                return;
            }

            button.dataset.avozovaDeviceReady = 'true';

            button.addEventListener('click', function () {

                var hiddenInput = container.querySelector(
                    '.avozova-device-hidden-val'
                );

                if (!hiddenInput) {
                    return;
                }


                /* ---------- MULTI SELECT ---------- */

                if (button.classList.contains('avozova-device-multi-btn')) {

                    avozovaSetButtonActive(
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

                    return;
                }


                /* ---------- SINGLE SELECT ---------- */

                if (button.classList.contains('avozova-device-btn')) {

                    container
                        .querySelectorAll('.avozova-device-btn')
                        .forEach(function (currentButton) {
                            avozovaSetButtonActive(currentButton, false);
                        });

                    avozovaSetButtonActive(button, true);

                    var device = button.getAttribute('data-device');

                    // UI only: this switcher saves nothing. Writing a setting
                    // here made the Customizer refresh the preview (blur /
                    // dark overlay) and mark the page as changed. It only
                    // changes the native preview device, exactly like the
                    // WordPress Desktop / Tablet / Mobile icons do, so the
                    // Responsive controls show the matching field.
                    if (device) {
                        avozovaSetPreviewedDevice(device);
                    }
                }

            });

        });

    }


    function avozovaInitAllDeviceControls() {

        document
            .querySelectorAll('.avozova-device-control-container')
            .forEach(function (container) {
                avozovaInitDeviceControls(container);
            });

    }


    /* =========================================================
     * 3. DEVICE VISIBILITY SETTINGS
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
     * 4. GET CURRENT WordPress PREVIEW DEVICE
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
     * 5. RESPONSIVE CONTROLS (DESKTOP / TABLET / MOBILE FIELDS)
     * ========================================================= */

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


    /*
     * UI only (saves nothing):
     * 1. Highlight the matching button in the single reusable device control.
     * 2. Show only the active device's field in every Responsive control.
     */

    function avozovaSyncResponsiveControls(device) {

        device = device || avozovaGetPreviewedDevice();

        document
            .querySelectorAll('.avozova-device-control-container .avozova-device-btn')
            .forEach(function (button) {

                avozovaSetButtonActive(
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
     * 6. GET PREVIEW IFRAME DOCUMENT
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
     * 7. GET CUSTOMIZER SETTING VALUE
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


    /* =========================================================
     * 8. CHECK WHETHER DEVICE IS SELECTED
     * ========================================================= */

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
     * 9. BUILD LIVE PREVIEW CSS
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


    /* =========================================================
     * 10. APPLY LIVE PREVIEW CSS
     * ========================================================= */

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
     * 11. PREVIEW READY
     * ========================================================= */

    /*
     * The preview frame sends 'ready' every time it (re)loads:
     * first load, refresh after a setting change, page navigation.
     * The live preview style is re-applied each time.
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

        wp.customize.previewer.bind('ready', function () {
            avozovaApplyLivePreview();
        });
    }


    /* =========================================================
     * 12. BIND DEVICE VISIBILITY SETTINGS
     * ========================================================= */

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

            setting.bind(function () {
                avozovaApplyLivePreview();
            });

        });
    }


    /* =========================================================
     * 13. BIND WordPress PREVIEW DEVICE
     * ========================================================= */

    function avozovaBindPreviewedDevice() {

        var deviceState = avozovaGetPreviewedDeviceState();

        if (
            !deviceState ||
            typeof deviceState.bind !== 'function'
        ) {
            return;
        }

        /*
         * Fires when the native Desktop / Tablet / Mobile buttons
         * OR our responsive switcher buttons are clicked.
         */

        deviceState.bind(function (newDevice) {

            avozovaSyncResponsiveControls(newDevice);

            // Give WordPress a moment to resize the preview iframe.
            setTimeout(function () {
                avozovaApplyLivePreview();
            }, 50);

        });
    }


    /* =========================================================
     * 14. CUSTOMIZER READY
     * ========================================================= */

    var avozovaSystemStarted = false;

    function avozovaInitCustomizerDeviceSystem() {

        // Runs once, whichever trigger (ready / load) fires first.
        if (avozovaSystemStarted) {
            return;
        }

        avozovaSystemStarted = true;

        avozovaInitAllDeviceControls();

        avozovaBindVisibilitySettings();

        avozovaBindPreviewedDevice();

        avozovaBindPreviewReady();

        avozovaSyncResponsiveControls();

        // The preview may already be loaded.
        avozovaApplyLivePreview();
    }


    // Observer ke flags upar rakhe hain, kyunki DOM ready ho to
    // avozovaOnDomReady() turant chalta hai aur flag pehle se bane hone chahiye.
    var avozovaObserverTimer   = null;
    var avozovaObserverStarted = false;


    /* =========================================================
     * 15. DOM READY
     * ========================================================= */

    /*
     * If the file loads after the DOM is ready, DOMContentLoaded
     * has already fired, so check readyState instead of waiting.
     */

    function avozovaOnDomReady() {

        avozovaInitAllDeviceControls();

        avozovaSyncResponsiveControls();

        avozovaStartControlsObserver();

    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', avozovaOnDomReady);
    } else {
        avozovaOnDomReady();
    }


    /* =========================================================
     * 16. WordPress CUSTOMIZER READY
     * ========================================================= */

    if (
        typeof wp !== 'undefined' &&
        wp.customize
    ) {

        wp.customize.bind('ready', function () {
            avozovaInitCustomizerDeviceSystem();
        });

        // Safety net: if 'ready' already fired before this script ran.
        window.addEventListener('load', function () {
            avozovaInitCustomizerDeviceSystem();
        });
    }


    /* =========================================================
     * 17. MUTATION OBSERVER
     * ========================================================= */

    /*
     * Controls are embedded lazily when a section opens.
     * Re-initialise buttons and responsive fields for new nodes.
     * Only the Customizer controls area is observed, not the whole page.
     */

    function avozovaStartControlsObserver() {

        // Start once, and only when the browser supports it.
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

            avozovaObserverTimer = setTimeout(function () {

                avozovaInitAllDeviceControls();

                avozovaSyncResponsiveControls();

            }, 50);

        });

        observer.observe(
            target,
            {
                childList: true,
                subtree: true
            }
        );
    }


})();