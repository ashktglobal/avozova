/**
 * File: assets/js/customizer/global/color-options.js
 */
/**
 * Avozova Theme - Global Palette Presets
 *
 * Put this code in the SAME file that held the old preset-card click
 * script, so no enqueue change is needed.
 *
 * The preset cards are Radio Cards (avozova-radio-card.php). Each card's
 * input carries its 12 colors in data-avozova-values: {"colors":[...]}.
 *
 * When a card is selected, this script saves those colors in the
 * avozova_global_palette setting. The Color Control script listens to that
 * setting and redraws the swatches in every color popup.
 *
 * The palette can only change through these cards, so clicking the card
 * that is already selected needs no action.
 *
 * @package Avozova
 */

jQuery(document).ready(function($) {
    'use strict';


    /* =========================================================
     * CONFIG
     * ========================================================= */

    var PRESET_INPUT  = 'input.avozova-radio-card-input' +
        '[name="_customize-radio-avozova_global_palette_preset"]';

    var PALETTE_SETTING = 'avozova_global_palette';

    var HEX = /^#(?:[0-9a-f]{3}|[0-9a-f]{6})$/i;


    /* =========================================================
     * HELPER: READ THE COLORS OF A CARD
     *
     * Returns an array of valid hex colors, or an empty array.
     * ========================================================= */

    function avozovaGetPresetColors($input) {

        var raw = $input.attr('data-avozova-values');

        if (!raw) {
            return [];
        }

        try {

            var data = JSON.parse(raw);

            if (!data || !Array.isArray(data.colors)) {
                return [];
            }

            return data.colors.filter(function(color) {
                return 'string' === typeof color && HEX.test(color);
            });

        } catch (e) {

            console.error('Invalid Avozova preset data', e);
            return [];

        }
    }


    /* =========================================================
     * PRESET CARD SELECTED
     * ========================================================= */

    $(document).on('change', PRESET_INPUT, function() {

        if (typeof wp === 'undefined' || !wp.customize) {
            return;
        }

        var colors = avozovaGetPresetColors($(this));

        if (!colors.length) {
            return;
        }

        var setting = wp.customize(PALETTE_SETTING);

        if (!setting) {
            return;
        }

        setting.set(JSON.stringify(colors));

    });

});