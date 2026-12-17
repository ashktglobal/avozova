/**
 * File: assets/js/customizer/controls/avozova-color.js
 */
/**
 * Avozova Theme - Color Control Interactivity
 *
 * Modes:
 * 1. Single Color
 * 2. Dual Color (Normal + Hover)
 * 3. Responsive Color (Desktop / Tablet / Mobile)
 * 4. Color + Gradient box in the Hover slot (the box itself is
 *    assets/js/customizer/controls/avozova-gradient.js)
 *
 * Features:
 * - Double-load protection
 * - WordPress Customizer setting synchronization
 * - Global palette selection
 * - Global palette swatches follow the avozova_global_palette setting
 * - HEX input validation
 * - Native color picker synchronization
 * - Responsive color inheritance
 * - Single and dual reset support
 * - Popup open / close management
 * - Accessibility state synchronization
 * - Empty box letter (N / H): .avozova-is-empty when nothing applies
 * - "Color is behind a gradient" state on the Normal box
 *
 * Reset rule: reset always goes back to the control's own default
 * (data-default-color / data-hover-default). An empty default means
 * "no color" - reset clears the value, it never invents white or black.
 *
 * Events (the Color control and the Gradient box never read each other's
 * markup):
 * - TRIGGERS 'avozova:color-reset'     on the field after the outer reset (↺),
 *                                      so its Gradient box resets too.
 * - LISTENS  'avozova:gradient-change' from a Gradient box, with the gradient
 *                                      that now applies ('' when none).
 */

jQuery(document).ready(function($) {
    'use strict';


    /* =========================================================
     * INITIALIZATION GUARD
     * ========================================================= */

    if (window.avozovaColorControlInit) {
        return;
    }

    window.avozovaColorControlInit = true;


    /* =========================================================
     * HELPER: PAINT A COLOR BOX
     * ========================================================= */

    /*
     * Shows the color, or the box's letter (N / H) when no color applies.
     */

    function avozovaPaintColor($button, color) {

        $button
            .css('background-color', color || '')
            .toggleClass('avozova-is-empty', !color);
    }


    /* =========================================================
     * HELPER: UPDATE CUSTOMIZER SETTING
     * ========================================================= */

    function avozovaUpdateColorSetting($hiddenVal, color) {

        if (!$hiddenVal.length) {
            return;
        }

        $hiddenVal.val(color);

        var settingName = $hiddenVal.attr(
            'data-customize-setting-link'
        );

        var isUpdated = false;

        if (
            settingName &&
            typeof wp !== 'undefined' &&
            wp.customize
        ) {

            var setting = wp.customize(settingName);

            if (setting) {
                setting.set(color);
                isUpdated = true;
            }
        }

        /*
         * Fallback for native Customizer binding.
         */

        if (!isUpdated) {
            $hiddenVal.trigger('change');
        }

        /*
         * Refresh inherited responsive colors.
         */

        avozovaRefreshResponsiveColors(
            $hiddenVal.closest('.avozova-color-control-wrap')
        );
    }


    /* =========================================================
     * HELPER: RESPONSIVE COLOR INHERITANCE
     * ========================================================= */

    /*
     * Inheritance chain:
     *
     * Desktop -> Tablet -> Mobile
     *
     * Empty Tablet:
     * Inherits Desktop.
     *
     * Empty Mobile:
     * Inherits Tablet, or Desktop if Tablet is empty.
     */

    function avozovaRefreshResponsiveColors($wrap) {

        var $control = $wrap.closest(
            '.avozova-responsive-control'
        );

        if (!$control.length) {
            return;
        }

        var inherited = '';

        $control.find('.avozova-responsive-field').each(function() {

            var $field = $(this);

            var own = $.trim(
                $field
                    .find('.avozova-color-hidden-val')
                    .first()
                    .val() || ''
            );

            var shown = own || inherited;

            var $button = $field
                .find('.avozova-color-select-btn')
                .toggleClass(
                    'avozova-is-inherited',
                    !own && !!shown
                );

            avozovaPaintColor($button, shown);

            if (own) {
                inherited = own;
            }

        });
    }


    /* =========================================================
     * HELPER: GET INHERITED COLOR
     * ========================================================= */

    function avozovaGetInheritedColor($wrap) {

        var color = '';

        $wrap.prevAll('.avozova-responsive-field').each(function() {

            var value = $.trim(
                $(this)
                    .find('.avozova-color-hidden-val')
                    .first()
                    .val() || ''
            );

            if (value) {
                color = value;
                return false;
            }

        });

        return color;
    }


    /* =========================================================
     * HELPER: RESOLVE RESET COLOR
     * ========================================================= */

    /*
     * Desktop:
     * Reset to the control's default color (empty if no default).
     *
     * Tablet / Mobile:
     * Reset to empty value (inherit).
     */

    function avozovaResolveResetColor($wrap, defaultAttr) {

        var device = $wrap.attr('data-device');

        if (device && 'desktop' !== device) {
            return '';
        }

        return defaultAttr || '';
    }


    /* =========================================================
     * HELPER: NATIVE COLOR PICKER VALUE
     * ========================================================= */

    /*
     * Native color picker accepts #rrggbb only.
     *
     * #RGB is expanded to #RRGGBB.
     * Invalid values fall back to black.
     */

    function avozovaPickerValue(color) {

        color = $.trim(color || '');

        if (/^#[0-9a-f]{3}$/i.test(color)) {

            color = '#' +
                color.charAt(1) + color.charAt(1) +
                color.charAt(2) + color.charAt(2) +
                color.charAt(3) + color.charAt(3);
        }

        return /^#[0-9a-f]{6}$/i.test(color)
            ? color
            : '#000000';
    }


    /* =========================================================
     * HELPER: POPUP OPEN / CLOSE
     * ========================================================= */

    function avozovaSetPopupOpen($popup, isOpen) {

        if (!$popup.length) {
            return;
        }

        $popup.toggle(isOpen);

        var $wrap = $popup.closest(
            '.avozova-color-control-wrap'
        );

        /*
         * Reset all trigger states.
         */

        $wrap
            .find('.avozova-color-select-btn')
            .attr('aria-expanded', 'false');

        /*
         * Update only the active trigger.
         */

        var target = $popup.attr('data-active-target') || 'normal';

        var $trigger = $wrap.find(
            '.avozova-color-select-btn[data-color-target="' +
            target +
            '"]'
        );

        /*
         * Single / Responsive fallback.
         */

        if (!$trigger.length) {

            $trigger = $wrap.find(
                '.avozova-color-select-btn'
            );

        }

        $trigger.attr(
            'aria-expanded',
            isOpen ? 'true' : 'false'
        );
    }


    function avozovaCloseAllPopups($except) {

        $('.avozova-color-popup')
            .not($except || $())
            .each(function() {

                avozovaSetPopupOpen(
                    $(this),
                    false
                );

            });
    }


    /* =========================================================
     * HELPER: GET ACTIVE COLOR ELEMENTS
     * ========================================================= */

    function avozovaGetActiveElements($wrap, target) {

        var $toggleBtn = $wrap.find(
            '.avozova-color-select-btn[data-color-target="' +
            target +
            '"]'
        );

        var $hiddenVal = $wrap.find(
            '.avozova-color-hidden-val[data-color-target="' +
            target +
            '"]'
        );

        /*
         * Single / Responsive fallback.
         */

        if (!$toggleBtn.length) {
            $toggleBtn = $wrap.find(
                '.avozova-color-select-btn'
            );
        }

        if (!$hiddenVal.length) {
            $hiddenVal = $wrap.find(
                '.avozova-color-hidden-val'
            );
        }

        return {
            button: $toggleBtn,
            hidden: $hiddenVal
        };
    }


    /* =========================================================
     * 1. TOGGLE COLOR POPUP
     * ========================================================= */

    $(document).on(
        'click',
        '.avozova-color-select-btn',
        function(e) {

            e.preventDefault();
            e.stopPropagation();

            var $wrap = $(this).closest(
                '.avozova-color-control-wrap'
            );

            var $popup = $wrap.find(
                '.avozova-color-popup'
            );

            if (!$popup.length) {
                return;
            }

            var target = $(this).attr(
                'data-color-target'
            ) || 'normal';

            /*
             * Store active target.
             */

            $popup.attr(
                'data-active-target',
                target
            );

            /*
             * Get active setting.
             */

            var elements = avozovaGetActiveElements(
                $wrap,
                target
            );

            var currentValue = elements.hidden.val() || '';

            /*
             * Update dual popup reset default.
             * Empty default stays empty (no white / black fallback).
             */

            var $popupResetBtn = $popup.find(
                '.avozova-popup-reset-btn'
            );

            if ($wrap.hasClass('avozova-color-control-row')) {

                var $dualReset = $wrap.find(
                    '.avozova-dual-reset-btn'
                );

                if (target === 'hover') {

                    $popupResetBtn.attr(
                        'data-default-color',
                        $dualReset.attr('data-hover-default') || ''
                    );

                } else {

                    $popupResetBtn.attr(
                        'data-default-color',
                        $dualReset.attr('data-default-color') || ''
                    );

                }
            }

            /*
             * Synchronize popup inputs.
             */

            $popup
                .find('.avozova-color-input-field')
                .val(currentValue);

            $popup
                .find('.avozova-native-color-picker')
                .val(
                    avozovaPickerValue(
                        currentValue ||
                        avozovaGetInheritedColor($wrap)
                    )
                );

            /*
             * Close other popups.
             */

            avozovaCloseAllPopups($popup);

            /*
             * Toggle current popup.
             */

            avozovaSetPopupOpen(
                $popup,
                !$popup.is(':visible')
            );

        }
    );


    /* =========================================================
     * 2. CLOSE POPUP BUTTON
     * ========================================================= */

    $(document).on(
        'click',
        '.avozova-popup-close',
        function(e) {

            e.preventDefault();
            e.stopPropagation();

            var $wrap = $(this).closest(
                '.avozova-color-control-wrap'
            );

            avozovaSetPopupOpen(
                $wrap.find('.avozova-color-popup'),
                false
            );

        }
    );


    /* =========================================================
     * 3. CLOSE POPUP OUTSIDE
     * ========================================================= */

    /*
     * Any click that is not on a color box or inside a color popup closes
     * the color popups, also a click on the Gradient box in the same row,
     * so only one popup is open at a time.
     */

    $(document).on('click', function(e) {

        if (
            !$(e.target).closest(
                '.avozova-color-popup, .avozova-color-select-btn'
            ).length
        ) {

            avozovaCloseAllPopups();

        }

    });


    /* =========================================================
     * 4. PREVENT POPUP CLOSE INSIDE
     * ========================================================= */

    $(document).on(
        'click',
        '.avozova-color-popup',
        function(e) {

            e.stopPropagation();

        }
    );


    /* =========================================================
     * 5. GLOBAL PALETTE SWATCH CLICK
     * ========================================================= */

    $(document).on(
        'click',
        '.avozova-global-swatch-dot',
        function(e) {

            e.preventDefault();

            var $wrap = $(this).closest(
                '.avozova-color-control-wrap'
            );

            var $popup = $wrap.find(
                '.avozova-color-popup'
            );

            var target = $popup.attr(
                'data-active-target'
            ) || 'normal';

            var selectedColor = $(this).attr(
                'data-color'
            );

            if (!selectedColor) {
                return;
            }

            var elements = avozovaGetActiveElements(
                $wrap,
                target
            );

            /*
             * Update popup inputs.
             */

            $wrap
                .find('.avozova-color-input-field')
                .val(selectedColor);

            $wrap
                .find('.avozova-native-color-picker')
                .val(
                    avozovaPickerValue(selectedColor)
                );

            /*
             * Update trigger button.
             */

            avozovaPaintColor(
                elements.button,
                selectedColor
            );

            /*
             * Update Customizer setting.
             */

            avozovaUpdateColorSetting(
                elements.hidden,
                selectedColor
            );

            /*
             * Close popup.
             */

            avozovaSetPopupOpen(
                $popup,
                false
            );

        }
    );


    /* =========================================================
     * 6. MANUAL HEX INPUT
     * ========================================================= */

    $(document).on(
        'input change',
        '.avozova-color-input-field',
        function() {

            var $input = $(this);

            var $wrap = $input.closest(
                '.avozova-color-control-wrap'
            );

            var $popup = $wrap.find(
                '.avozova-color-popup'
            );

            var target = $popup.attr(
                'data-active-target'
            ) || 'normal';

            var val = $.trim(
                $input.val() || ''
            );

            /*
             * Validate HEX.
             */

            if (
                !/^#[0-9a-f]{6}$/i.test(val) &&
                !/^#[0-9a-f]{3}$/i.test(val)
            ) {
                return;
            }

            var elements = avozovaGetActiveElements(
                $wrap,
                target
            );

            /*
             * Synchronize native picker.
             */

            $wrap
                .find('.avozova-native-color-picker')
                .val(
                    avozovaPickerValue(val)
                );

            /*
             * Update trigger.
             */

            avozovaPaintColor(
                elements.button,
                val
            );

            /*
             * Update Customizer setting.
             */

            avozovaUpdateColorSetting(
                elements.hidden,
                val
            );

        }
    );


    /* =========================================================
     * 7. NATIVE COLOR PICKER
     * ========================================================= */

    $(document).on(
        'input change',
        '.avozova-native-color-picker',
        function() {

            var $picker = $(this);

            var $wrap = $picker.closest(
                '.avozova-color-control-wrap'
            );

            var $popup = $wrap.find(
                '.avozova-color-popup'
            );

            var target = $popup.attr(
                'data-active-target'
            ) || 'normal';

            var val = $picker.val();

            if (!val) {
                return;
            }

            var elements = avozovaGetActiveElements(
                $wrap,
                target
            );

            /*
             * Synchronize HEX input.
             */

            $wrap
                .find('.avozova-color-input-field')
                .val(val);

            /*
             * Update trigger.
             */

            avozovaPaintColor(
                elements.button,
                val
            );

            /*
             * Update Customizer setting.
             */

            avozovaUpdateColorSetting(
                elements.hidden,
                val
            );

        }
    );


    /* =========================================================
     * 8. POPUP RESET BUTTON
     * ========================================================= */

    $(document).on(
        'click',
        '.avozova-popup-reset-btn',
        function(e) {

            e.preventDefault();
            e.stopPropagation();

            var $wrap = $(this).closest(
                '.avozova-color-control-wrap'
            );

            var $popup = $wrap.find(
                '.avozova-color-popup'
            );

            var target = $popup.attr(
                'data-active-target'
            ) || 'normal';

            /*
             * Desktop: control default (empty if none).
             * Tablet / Mobile: empty (inherit).
             */

            var defaultColor = avozovaResolveResetColor(
                $wrap,
                $(this).attr('data-default-color')
            );

            var elements = avozovaGetActiveElements(
                $wrap,
                target
            );

            /*
             * Update HEX input.
             */

            $wrap
                .find('.avozova-color-input-field')
                .val(defaultColor);

            /*
             * Update native picker.
             */

            $wrap
                .find('.avozova-native-color-picker')
                .val(
                    avozovaPickerValue(
                        defaultColor ||
                        avozovaGetInheritedColor($wrap)
                    )
                );

            /*
             * Update trigger.
             */

            avozovaPaintColor(
                elements.button,
                defaultColor
            );

            /*
             * Update Customizer setting.
             */

            avozovaUpdateColorSetting(
                elements.hidden,
                defaultColor
            );

        }
    );


    /* =========================================================
     * 9. EXTERNAL BOX RESET
     * ========================================================= */

    /*
     * Scoped to the Color Control only.
     *
     * Does not interfere with other controls such as Dimensions.
     */

    $(document).on(
        'click',
        '.avozova-color-control-wrap .avozova-reset-box-field, ' +
        '.avozova-color-control-wrap .avozova-color-reset-btn',
        function(e) {

            e.preventDefault();
            e.stopPropagation();

            var $wrap = $(this).closest(
                '.avozova-color-control-wrap'
            );

            var $dualReset = $wrap.find(
                '.avozova-dual-reset-btn'
            );


            /* =================================================
             * DUAL COLOR RESET
             * ================================================= */

            if ($dualReset.length) {

                /*
                 * Empty default stays empty (no override).
                 */

                var normalDefault =
                    $dualReset.attr('data-default-color') || '';

                var hoverDefault =
                    $dualReset.attr('data-hover-default') || '';


                /*
                 * Reset Normal.
                 */

                var normalElements = avozovaGetActiveElements(
                    $wrap,
                    'normal'
                );

                avozovaPaintColor(
                    normalElements.button,
                    normalDefault
                );

                avozovaUpdateColorSetting(
                    normalElements.hidden,
                    normalDefault
                );


                /*
                 * Reset Hover.
                 */

                var hoverElements = avozovaGetActiveElements(
                    $wrap,
                    'hover'
                );

                avozovaPaintColor(
                    hoverElements.button,
                    hoverDefault
                );

                avozovaUpdateColorSetting(
                    hoverElements.hidden,
                    hoverDefault
                );

            }


            /* =================================================
             * SINGLE / RESPONSIVE COLOR RESET
             * ================================================= */

            else {

                /*
                 * Read default from reset wrapper first.
                 */

                var defaultAttr =
                    $(this).attr('data-default-color');

                if (!defaultAttr) {

                    defaultAttr = $(this)
                        .find('.avozova-reset-btn')
                        .attr('data-default-color');

                }

                var defaultColor = avozovaResolveResetColor(
                    $wrap,
                    defaultAttr
                );

                var $hiddenVal = $wrap.find(
                    '.avozova-color-hidden-val'
                );

                var $toggleBtn = $wrap.find(
                    '.avozova-color-select-btn'
                );

                /*
                 * Update Customizer setting.
                 */

                avozovaUpdateColorSetting(
                    $hiddenVal,
                    defaultColor
                );

                /*
                 * Refresh popup inputs.
                 */

                $wrap
                    .find('.avozova-color-input-field')
                    .val(defaultColor);

                $wrap
                    .find('.avozova-native-color-picker')
                    .val(
                        avozovaPickerValue(
                            defaultColor ||
                            avozovaGetInheritedColor($wrap)
                        )
                    );

                /*
                 * Update trigger.
                 */

                avozovaPaintColor(
                    $toggleBtn,
                    defaultColor
                );

                /*
                 * The same reset clears this field's Gradient box
                 * (avozova-gradient.js listens).
                 */

                $wrap.trigger('avozova:color-reset');

            }


            /* =================================================
             * CLOSE POPUP
             * ================================================= */

            avozovaSetPopupOpen(
                $wrap.find('.avozova-color-popup'),
                false
            );

        }
    );


    /* =========================================================
     * 10. COLOR BEHIND A GRADIENT
     * ========================================================= */

    /*
     * A Gradient box in the Hover slot tells which gradient now applies.
     * While one applies, the Normal box shows that its color is behind it
     * (styled in avozova-color.css).
     */

    $(document).on('avozova:gradient-change', function(e, applied) {

        $(e.target)
            .closest('.avozova-color-control-wrap')
            .find('.avozova-color-select-btn')
            .first()
            .toggleClass('avozova-is-behind-gradient', !!applied);

    });


    /* =========================================================
     * 11. INITIAL RESPONSIVE COLOR REFRESH
     * ========================================================= */

    $('.avozova-responsive-control').each(function() {

        avozovaRefreshResponsiveColors(
            $(this).find('.avozova-responsive-field').first()
        );

    });


    /* =========================================================
     * 12. GLOBAL PALETTE CHANGE
     * ========================================================= */

    /*
     * The swatches in every popup follow the avozova_global_palette
     * setting. When a palette preset is chosen, the setting changes
     * and all swatch grids are redrawn here from the new colors.
     *
     * The swatch click handler (section 5) is delegated, so the new
     * dots work without any extra binding.
     */

    function avozovaRenderGlobalSwatches(paletteJson) {

        var colors = [];

        try {

            var decoded = JSON.parse(paletteJson);

            if (Array.isArray(decoded)) {
                colors = decoded;
            }

        } catch (e) {

            return;

        }

        colors = colors.filter(function(color) {
            return 'string' === typeof color &&
                /^#(?:[0-9a-f]{3}|[0-9a-f]{6})$/i.test(color);
        });

        if (!colors.length) {
            return;
        }

        $('.avozova-global-swatches-grid').each(function() {

            var $grid = $(this).empty();

            $.each(colors, function(index, color) {

                $('<span>', {
                    'class': 'avozova-global-swatch-dot',
                    'data-color': color,
                    'title': color
                })
                    .css('background-color', color)
                    .appendTo($grid);

            });

        });
    }

    if (typeof wp !== 'undefined' && wp.customize) {

        wp.customize('avozova_global_palette', function(setting) {

            setting.bind(avozovaRenderGlobalSwatches);

        });

    }


});