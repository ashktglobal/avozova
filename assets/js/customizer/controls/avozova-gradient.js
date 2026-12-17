/**
 * File: assets/js/customizer/controls/avozova-gradient.js
 */
/**
 * Avozova Theme - Gradient Box Interactivity
 *
 * Works with avozova_render_gradient_box() (inc/customizer/controls/avozova-gradient.php),
 * the Gradient box that the Color control places in the Hover slot of its row:
 *
 *   [Normal] [Gradient] [↺]
 *
 * Features:
 * - Double-load protection
 * - Compact popup that opens as a flyout beside the Customizer sidebar,
 *   over the preview (under the swatch on narrow screens)
 * - Linear / Radial, angle, two color stops, Global Palette, Clear
 * - Responsive inheritance (Desktop -> Tablet -> Mobile), with 'none'
 *   for "no gradient on this device"
 * - Empty box shows its letter (data-letter, styled in the CSS)
 * - Closes on outside click, click into the preview, Escape,
 *   device change and section change
 *
 * Saved values:
 *   ''      no gradient of its own (Desktop: none; Tablet / Mobile: inherit)
 *   'none'  Tablet / Mobile: no gradient on this device
 *   linear-gradient(90deg, #aabbcc 0%, #ddeeff 100%)
 *   radial-gradient(circle, #aabbcc 0%, #ddeeff 100%)
 * Keep GRADIENT_RE in step with avozova_parse_gradient()
 * in inc/shared/avozova-helpers.php.
 *
 * Events (so the Color control and the Gradient box never read each
 * other's markup):
 * - LISTENS  'avozova:color-reset'     triggered by avozova-color.js on the
 *                                      field after its reset (↺). The box of
 *                                      that field goes back to ''.
 * - TRIGGERS 'avozova:gradient-change' on the box, with the gradient that now
 *                                      applies ('' when none). avozova-color.js
 *                                      uses it to show that the color is
 *                                      behind a gradient.
 *
 * The popup is moved into the Customizer's root layer (.wp-full-overlay)
 * while it is open, so the sidebar's overflow and transforms cannot clip it,
 * and moved back when it closes. Not into <body>: the whole Customizer sits
 * in .wp-full-overlay with a very high z-index of its own, so a popup in
 * <body> would be hidden behind it.
 * Popup and box find each other through jQuery data, never by DOM nesting.
 */

jQuery(function($) {
    'use strict';


    /* =========================================================
     * INITIALIZATION GUARD
     * ========================================================= */

    if (window.avozovaGradientInit) {
        return;
    }

    window.avozovaGradientInit = true;


    /* =========================================================
     * HELPER: GRADIENT VALUES
     * ========================================================= */

    var GRADIENT_RE = new RegExp(
        '^(?:linear-gradient\\(\\s*(\\d{1,3})deg|radial-gradient\\(\\s*circle)' +
        '\\s*,\\s*(#(?:[0-9a-f]{3}){1,2})\\s+(\\d{1,3})%' +
        '\\s*,\\s*(#(?:[0-9a-f]{3}){1,2})\\s+(\\d{1,3})%' +
        '\\s*\\)$',
        'i'
    );

    function gradientIsHex(value) {

        return /^#(?:[0-9a-f]{3}){1,2}$/i.test(
            $.trim(value || '')
        );
    }

    function gradientClamp(value, min, max) {

        value = parseInt(value, 10);

        if (isNaN(value)) {
            value = min;
        }

        return Math.min(max, Math.max(min, value));
    }

    /*
     * Gradient string -> { type, angle, stops[] }, or null.
     */

    function gradientParse(value) {

        var m = GRADIENT_RE.exec($.trim(value || ''));

        if (!m) {
            return null;
        }

        return {
            type: undefined !== m[1] ? 'linear' : 'radial',
            angle: undefined !== m[1] ? gradientClamp(m[1], 0, 360) : 90,
            stops: [
                { color: m[2], position: gradientClamp(m[3], 0, 100) },
                { color: m[4], position: gradientClamp(m[5], 0, 100) }
            ]
        };
    }

    /*
     * { type, angle, stops[] } -> gradient string.
     */

    function gradientBuild(data) {

        var stops = $.map(data.stops, function(stop) {
            return stop.color + ' ' + stop.position + '%';
        }).join(', ');

        if ('radial' === data.type) {
            return 'radial-gradient(circle, ' + stops + ')';
        }

        return 'linear-gradient(' + data.angle + 'deg, ' + stops + ')';
    }

    /*
     * Native color picker accepts #rrggbb only.
     * Same rule as avozova_get_color_input_value() in avozova-helpers.php.
     */

    function gradientPickerValue(color) {

        color = $.trim(color || '');

        if (/^#[0-9a-f]{3}$/i.test(color)) {

            color = '#' +
                color.charAt(1) + color.charAt(1) +
                color.charAt(2) + color.charAt(2) +
                color.charAt(3) + color.charAt(3);
        }

        return /^#[0-9a-f]{6}$/i.test(color) ? color : '#000000';
    }


    /* =========================================================
     * HELPER: BOX <-> POPUP
     * ========================================================= */

    function gradientPopupOf($box) {

        var $popup = $box.data('avozovaGradientPopup');

        if (!$popup) {

            $popup = $box.find('.avozova-gradient-popup').first();

            $box.data('avozovaGradientPopup', $popup);
            $popup.data('avozovaGradientBox', $box);
        }

        return $popup;
    }

    function gradientBoxOfPopup($popup) {

        return $popup.data('avozovaGradientBox') || $();
    }

    /*
     * Device of the box's field ('' when the control is not responsive).
     */

    function gradientDevice($box) {

        return $box.closest('[data-device]').attr('data-device') || '';
    }


    /* =========================================================
     * HELPER: WHAT APPLIES (RESPONSIVE INHERITANCE)
     * ========================================================= */

    function gradientOwnValue($box) {

        return $.trim(
            $box.find('.avozova-gradient-hidden-val').first().val() || ''
        );
    }

    /*
     * Walk the boxes of one control from Desktop to Mobile.
     *
     *   ''      -> inherits what applies on the larger device
     *   'none'  -> nothing applies (and the smaller devices inherit nothing)
     *   gradient-> that gradient applies
     *
     * Returns the boxes with what applies on each.
     */

    function gradientResolve($anyBox) {

        var $control = $anyBox.closest('.avozova-responsive-control');

        var $boxes = $control.length
            ? $control.find('.avozova-gradient-box')
            : $anyBox;

        var applied = '';
        var result  = [];

        $boxes.each(function() {

            var own = gradientOwnValue($(this));

            if ('none' === own) {
                applied = '';
            } else if (own) {
                applied = own;
            }

            result.push({
                box: $(this),
                applied: applied,
                inherited: '' === own && '' !== applied
            });

        });

        return result;
    }

    /*
     * Paint every box of the control and tell the Color control
     * what applies now.
     */

    function gradientRefresh($anyBox) {

        $.each(gradientResolve($anyBox), function(index, item) {

            var $button = item.box.find('.avozova-gradient-select-btn');

            $button
                .css('background', item.applied || '')
                .toggleClass('avozova-is-empty', !item.applied)
                .toggleClass('avozova-is-inherited', item.inherited);

            item.box
                .toggleClass('is-active', !!item.applied)
                .trigger('avozova:gradient-change', [item.applied]);

        });
    }

    function gradientAppliedValue($box) {

        var applied = '';

        $.each(gradientResolve($box), function(index, item) {

            if (item.box.is($box)) {
                applied = item.applied;
                return false;
            }

        });

        return applied;
    }


    /* =========================================================
     * HELPER: SAVE
     * ========================================================= */

    function gradientSave($box, value) {

        var $hidden = $box.find('.avozova-gradient-hidden-val').first();

        if (!$hidden.length) {
            return;
        }

        $hidden.val(value);

        /*
         * Single-setting link: set the setting directly.
         * Multi-setting key link (the Color control's 'gradient' keys):
         * the Customizer syncs the input on 'change'.
         */

        var settingName = $hidden.attr('data-customize-setting-link');

        if (
            settingName &&
            typeof wp !== 'undefined' &&
            wp.customize &&
            wp.customize(settingName)
        ) {
            wp.customize(settingName).set(value);
        } else {
            $hidden.trigger('change');
        }

        gradientRefresh($box);
    }


    /* =========================================================
     * HELPER: POPUP FIELDS
     * ========================================================= */

    function gradientReadFields($popup) {

        var stops = [];

        $popup.find('.avozova-gradient-stop').each(function() {

            var $stop = $(this);

            var color = $.trim(
                $stop.find('.avozova-gradient-stop-hex').val() || ''
            );

            if (!gradientIsHex(color)) {
                color = $stop.find('.avozova-gradient-stop-color').val();
            }

            stops.push({
                color: color,
                position: gradientClamp(
                    $stop.find('.avozova-gradient-stop-pos').val(),
                    0,
                    100
                )
            });

        });

        return {
            type: 'radial' === $popup
                .find('.avozova-gradient-type-btn.is-active')
                .attr('data-type') ? 'radial' : 'linear',
            angle: gradientClamp(
                $popup.find('.avozova-gradient-angle').val(),
                0,
                360
            ),
            stops: stops
        };
    }

    /*
     * Update what only displays the value (type buttons, angle
     * visibility, preview). Input fields are left alone so typing
     * is never interrupted.
     */

    function gradientRefreshUi($popup, data) {

        $popup.find('.avozova-gradient-type-btn').each(function() {

            var isActive = $(this).attr('data-type') === data.type;

            $(this)
                .toggleClass('is-active', isActive)
                .attr('aria-pressed', isActive ? 'true' : 'false');

        });

        $popup
            .find('.avozova-gradient-angle-wrap')
            .toggle('linear' === data.type);

        $popup
            .find('.avozova-gradient-preview')
            .css('background', gradientBuild(data));
    }

    function gradientWriteFields($popup, data) {

        $popup.find('.avozova-gradient-angle').val(data.angle);

        $popup.find('.avozova-gradient-stop').each(function(index) {

            var stop = data.stops[index];

            if (!stop) {
                return;
            }

            $(this)
                .find('.avozova-gradient-stop-color')
                .val(gradientPickerValue(stop.color));

            $(this)
                .find('.avozova-gradient-stop-hex')
                .val(stop.color);

            $(this)
                .find('.avozova-gradient-stop-pos')
                .val(stop.position);

        });

        gradientRefreshUi($popup, data);
    }

    /*
     * Build the gradient from the popup fields and save it.
     */

    function gradientApply($popup) {

        var $box = gradientBoxOfPopup($popup);

        if (!$box.length) {
            return;
        }

        var data = gradientReadFields($popup);

        gradientRefreshUi($popup, data);

        gradientSave($box, gradientBuild(data));
    }


    /* =========================================================
     * HELPER: POSITION (FLYOUT)
     * ========================================================= */

    function gradientSpace() {

        var space = parseFloat(
            window.getComputedStyle(document.documentElement)
                .getPropertyValue('--avozova-space-2')
        );

        return isNaN(space) ? 8 : space;
    }

    /*
     * Flyout: beside the sidebar's right edge, level with the swatch,
     * over the preview.
     *
     * When the preview is hidden or too narrow (small screens, collapsed
     * sidebar), the popup opens under the swatch instead.
     */

    function gradientPosition($popup) {

        var $box   = gradientBoxOfPopup($popup);
        var button = $box.find('.avozova-gradient-select-btn')[0];

        if (!button) {
            return;
        }

        var rect = button.getBoundingClientRect();

        // Swatch scrolled out of view or hidden: nothing to attach to.
        if (!rect.width || rect.bottom < 0 || rect.top > window.innerHeight) {
            gradientClose($popup);
            return;
        }

        var space   = gradientSpace();
        var width   = $popup.outerWidth();
        var height  = $popup.outerHeight();
        var winW    = window.innerWidth;
        var winH    = window.innerHeight;
        var sidebar = document.getElementById('customize-controls');

        var sidebarRight = sidebar
            ? sidebar.getBoundingClientRect().right
            : 0;

        var isFlyout = !!sidebar &&
            !$('.wp-full-overlay').hasClass('collapsed') &&
            sidebarRight + space + width <= winW;

        var left;
        var top;

        if (isFlyout) {

            left = sidebarRight + space;
            top  = rect.top;

        } else {

            left = rect.left + (rect.width / 2) - (width / 2);
            top  = rect.bottom + space;

            if (top + height > winH - space) {
                top = rect.top - height - space;
            }
        }

        left = Math.min(Math.max(left, space), winW - width - space);
        top  = Math.min(Math.max(top, space), winH - height - space);

        $popup
            .toggleClass('is-flyout', isFlyout)
            .css({
                left: left + 'px',
                top: top + 'px'
            });
    }


    /* =========================================================
     * HELPER: OPEN / CLOSE
     * ========================================================= */

    /*
     * Where an open popup lives: the Customizer's root layer, so it stacks
     * above the sidebar and the preview. <body> only outside the Customizer.
     */

    function gradientLayer() {

        var $layer = $('.wp-full-overlay').first();

        return $layer.length ? $layer : $(document.body);
    }

    function gradientOpenPopups() {

        return $('.avozova-gradient-popup.is-open');
    }

    function gradientClose($popup) {

        if (!$popup || !$popup.length || !$popup.hasClass('is-open')) {
            return;
        }

        var $box = gradientBoxOfPopup($popup);

        $popup.hide().removeClass('is-open is-flyout');

        if ($box.length) {

            $box
                .find('.avozova-gradient-select-btn')
                .attr('aria-expanded', 'false');

            // Back inside its box.
            $popup.appendTo($box);
        }
    }

    function gradientCloseAll($except) {

        gradientOpenPopups().not($except || $()).each(function() {
            gradientClose($(this));
        });
    }

    function gradientOpen($box) {

        var $popup = gradientPopupOf($box);

        if (!$popup.length) {
            return;
        }

        gradientCloseAll($popup);

        /*
         * Fill the fields from the gradient that applies now (own or
         * inherited). With none, the neutral starting fields stay.
         */

        var current = gradientParse(gradientAppliedValue($box));

        if (current) {
            gradientWriteFields($popup, current);
        } else {
            gradientRefreshUi($popup, gradientReadFields($popup));
        }

        $popup.appendTo(gradientLayer()).addClass('is-open').show();

        gradientPosition($popup);

        $box
            .find('.avozova-gradient-select-btn')
            .attr('aria-expanded', 'true');
    }

    function gradientFocusSwatch($box) {

        if ($box && $box.length) {
            $box.find('.avozova-gradient-select-btn').trigger('focus');
        }
    }


    /* =========================================================
     * 1. SWATCH: TOGGLE POPUP
     * ========================================================= */

    $(document).on('click', '.avozova-gradient-select-btn', function(e) {

        e.preventDefault();

        var $box   = $(this).closest('.avozova-gradient-box');
        var $popup = gradientPopupOf($box);

        if ($popup.hasClass('is-open')) {
            gradientClose($popup);
        } else {
            gradientOpen($box);
        }
    });


    /* =========================================================
     * 2. CLOSE BUTTON
     * ========================================================= */

    $(document).on('click', '.avozova-gradient-close', function(e) {

        e.preventDefault();

        var $popup = $(this).closest('.avozova-gradient-popup');
        var $box   = gradientBoxOfPopup($popup);

        gradientClose($popup);
        gradientFocusSwatch($box);
    });


    /* =========================================================
     * 3. TYPE: LINEAR / RADIAL
     * ========================================================= */

    $(document).on('click', '.avozova-gradient-type-btn', function(e) {

        e.preventDefault();

        var $popup = $(this).closest('.avozova-gradient-popup');

        $(this)
            .addClass('is-active')
            .siblings('.avozova-gradient-type-btn')
            .removeClass('is-active');

        gradientApply($popup);
        gradientPosition($popup);
    });


    /* =========================================================
     * 4. ANGLE + COLOR STOPS
     * ========================================================= */

    $(document).on(
        'input change',
        '.avozova-gradient-angle, ' +
        '.avozova-gradient-stop-color, ' +
        '.avozova-gradient-stop-hex, ' +
        '.avozova-gradient-stop-pos',
        function() {

            var $field = $(this);
            var $popup = $field.closest('.avozova-gradient-popup');
            var $stop  = $field.closest('.avozova-gradient-stop');

            /*
             * Hex typed: apply only when valid, keep the picker in sync.
             */

            if ($field.hasClass('avozova-gradient-stop-hex')) {

                var hex = $.trim($field.val() || '');

                if (!gradientIsHex(hex)) {
                    return;
                }

                $stop
                    .find('.avozova-gradient-stop-color')
                    .val(gradientPickerValue(hex));
            }

            /*
             * Picker moved: keep the hex field in sync.
             */

            if ($field.hasClass('avozova-gradient-stop-color')) {

                $stop
                    .find('.avozova-gradient-stop-hex')
                    .val($field.val());
            }

            gradientApply($popup);
        }
    );


    /* =========================================================
     * 5. ACTIVE COLOR STOP
     * ========================================================= */

    /*
     * The active stop is the one the Global Palette fills (section 6).
     */

    $(document).on('click focusin', '.avozova-gradient-stop', function() {

        $(this)
            .addClass('is-active')
            .siblings('.avozova-gradient-stop')
            .removeClass('is-active');
    });


    /* =========================================================
     * 6. GLOBAL PALETTE SWATCH
     * ========================================================= */

    $(document).on('click', '.avozova-gradient-swatch-dot', function(e) {

        e.preventDefault();

        var color = $(this).attr('data-color');

        if (!gradientIsHex(color)) {
            return;
        }

        var $popup = $(this).closest('.avozova-gradient-popup');

        var $stop = $popup.find('.avozova-gradient-stop.is-active');

        if (!$stop.length) {
            $stop = $popup.find('.avozova-gradient-stop').first();
        }

        $stop.find('.avozova-gradient-stop-hex').val(color);
        $stop.find('.avozova-gradient-stop-color').val(gradientPickerValue(color));

        gradientApply($popup);
    });


    /* =========================================================
     * 7. CLEAR (INSIDE THE POPUP)
     * ========================================================= */

    /*
     * Desktop / Single: '' (no gradient; the background color shows).
     * Tablet / Mobile : 'none' (no gradient on this device, even if a
     *                   larger device has one).
     */

    $(document).on('click', '.avozova-gradient-clear', function(e) {

        e.preventDefault();

        var $popup = $(this).closest('.avozova-gradient-popup');
        var $box   = gradientBoxOfPopup($popup);

        if (!$box.length) {
            return;
        }

        var device = gradientDevice($box);

        gradientSave(
            $box,
            (device && 'desktop' !== device) ? 'none' : ''
        );

        gradientClose($popup);
        gradientFocusSwatch($box);
    });


    /* =========================================================
     * 8. COLOR CONTROL RESET (↺)
     * ========================================================= */

    /*
     * avozova-color.js triggers 'avozova:color-reset' on the field it
     * reset. The gradient default is always '' (Desktop: none; Tablet /
     * Mobile: inherit).
     */

    $(document).on('avozova:color-reset', function(e) {

        $(e.target).find('.avozova-gradient-box').each(function() {

            var $box = $(this);

            gradientClose(gradientPopupOf($box));

            gradientSave($box, '');

        });
    });


    /* =========================================================
     * 9. CLOSE: OUTSIDE CLICK, PREVIEW CLICK, ESCAPE
     * ========================================================= */

    $(document).on('mousedown', function(e) {

        var $target = $(e.target);

        if (
            $target.closest('.avozova-gradient-popup').length ||
            $target.closest('.avozova-gradient-select-btn').length
        ) {
            return;
        }

        gradientCloseAll();
    });

    /*
     * A click inside the preview iframe never reaches this document,
     * but it moves the focus to the iframe. Other reasons for a window
     * blur (the browser's own color picker window, switching apps) keep
     * the popup open.
     */

    $(window).on('blur', function() {

        window.setTimeout(function() {

            var active = document.activeElement;

            if (active && 'IFRAME' === active.tagName) {
                gradientCloseAll();
            }

        }, 0);
    });

    $(document).on('keydown', function(e) {

        if ('Escape' !== e.key) {
            return;
        }

        gradientOpenPopups().each(function() {

            var $box = gradientBoxOfPopup($(this));

            gradientClose($(this));
            gradientFocusSwatch($box);
        });
    });


    /* =========================================================
     * 10. KEEP THE POPUP NEXT TO ITS SWATCH
     * ========================================================= */

    /*
     * Capture phase: the sidebar panels scroll inside their own
     * containers, and scroll events do not bubble.
     */

    document.addEventListener('scroll', function(e) {

        // Scrolling inside the popup itself must not move it.
        if ($(e.target).closest('.avozova-gradient-popup').length) {
            return;
        }

        gradientOpenPopups().each(function() {
            gradientPosition($(this));
        });

    }, true);

    $(window).on('resize', function() {

        gradientOpenPopups().each(function() {
            gradientPosition($(this));
        });
    });


    /* =========================================================
     * 11. CLOSE ON DEVICE / SECTION CHANGE
     * ========================================================= */

    if (typeof wp !== 'undefined' && wp.customize) {

        wp.customize.bind('ready', function() {

            if (wp.customize.previewedDevice) {
                wp.customize.previewedDevice.bind(function() {
                    gradientCloseAll();
                });
            }

            $.each(['expandedSection', 'expandedPanel'], function(index, name) {

                if (wp.customize.state && wp.customize.state(name)) {
                    wp.customize.state(name).bind(function() {
                        gradientCloseAll();
                    });
                }
            });
        });
    }


    /* =========================================================
     * 12. GLOBAL PALETTE CHANGE
     * ========================================================= */

    /*
     * The swatches follow the avozova_global_palette setting.
     * The click handler (section 6) is delegated, so redrawn dots
     * work without any extra binding.
     */

    function gradientRenderSwatches(paletteJson) {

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
            return 'string' === typeof color && gradientIsHex(color);
        });

        if (!colors.length) {
            return;
        }

        $('.avozova-gradient-swatch-grid').each(function() {

            var $grid = $(this).empty();

            $.each(colors, function(index, color) {

                $('<button>', {
                    'type': 'button',
                    'class': 'avozova-gradient-swatch-dot',
                    'data-color': color,
                    'title': color,
                    'aria-label': color
                })
                    .css('background-color', color)
                    .appendTo($grid);

            });

        });
    }

    if (typeof wp !== 'undefined' && wp.customize) {

        wp.customize('avozova_global_palette', function(setting) {
            setting.bind(gradientRenderSwatches);
        });
    }


    /* =========================================================
     * 13. INITIAL STATE
     * ========================================================= */

    /*
     * One refresh per control is enough: it walks all its devices.
     */

    var refreshed = [];

    $('.avozova-gradient-box').each(function() {

        var $control = $(this).closest('.avozova-responsive-control');
        var key      = $control.length ? $control[0] : this;

        if (-1 !== $.inArray(key, refreshed)) {
            return;
        }

        refreshed.push(key);

        gradientRefresh($(this));
    });


});