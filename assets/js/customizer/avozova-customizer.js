/**
 * File: assets/js/customizer/avozova-customizer.js
 */
/**
 * Avozova Customizer - Core Global Utilities & UI Micro-interactions
 * Matches structure and design tokens of avozova-customizer.css
 *
 * Yahan sirf wahi cheezein hain jo kisi ek control ki apni file me nahi hain.
 * Baaki sab apni files me hai:
 *   - Slider control     : slider fill, step buttons, range/number sync, slider reset, unit dropdown
 *   - Dimensions control : link/unlink, 4 boxes, reset box, unit dropdown
 *   - Color control      : popup open/close (bahar click par bhi), swatches, hex, reset
 *
 * @package Avozova
 */

(function($) {
    'use strict';

    $(document).ready(function() {

        /* =========================================================
         * 1. UNIVERSAL RESET ACTION
         * .avozova-slider-reset, .avozova-reset-box-field aur
         * .avozova-popup-reset-btn yahan nahi hain: unhe Slider, Dimensions
         * aur Color ki apni files sambhalti hain.
         * ========================================================= */
        $(document).on('click', '.avozova-reset-action', function(e) {
            e.preventDefault();

            var resetVal = $(this).attr('data-reset_value');

            if (typeof resetVal !== 'undefined') {
                var $container = $(this).closest('.avozova-slider-wrapper, .avozova-stepper-wrapper, .avozova-box-table, .customize-control');
                var $range     = $container.find('.avozova-range-slider');
                var $number    = $container.find('.avozova-cyber-input, .avozova-box-input');

                if ($range.length) {
                    $range.val(resetVal).trigger('input').trigger('change');
                }

                if ($number.length) {
                    $number.val(resetVal).trigger('input').trigger('change');
                }
            }
        });

    });

})(jQuery);