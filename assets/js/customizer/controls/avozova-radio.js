/**
 * File: assets/js/customizer/controls/avozova-radio.js
 */
/**
 * File Name: avozova-radio.js
 * Description: Interactivity Script for Radio Controls in Avozova Theme.
 */

(function($) {
    'use strict';

    wp.customize.bind('ready', function() {

        /* ==========================================================================
           Segmented Radio Groups Click Handling (2 & 3 Button)
           ========================================================================== */
        $(document).on('click', '.avozova-segmented-label', function(e) {
            var $label = $(this);
            var $radio = $label.find('input[type="radio"]');

            if ($radio.length && !$radio.prop('checked')) {
                $radio.prop('checked', true).trigger('change');
            }
        });

    });

})(jQuery);
