/**
 * File: assets/js/customizer/sidebar/sidebar-options.js
 */
/**
 * ==========================================================================
 * AVOZOVA - SIDEBAR OPTIONS CUSTOMIZER JS
 * ==========================================================================
 */

(function($) {
    'use strict';

    $(document).ready(function() {

        /**
         * --------------------------------------------------------------------------
         * 1. Interactive Layout Boxes Control Handler
         * --------------------------------------------------------------------------
         * Toggles active classes natively. All visual styling (borders, backgrounds,
         * and SVG icon colors) are automatically handled via CSS variables.
         */
        $(document).on('click', '.avozova-layout-box-item', function() {
            var $item = $(this);
            var $container = $item.closest('.avozova-design-group');

            // Remove active class from all items in this group.
            $container.find('.avozova-layout-box-item').removeClass('active');

            // Add active class to clicked item.
            $item.addClass('active');

            // Update hidden radio input and trigger change for customizer state.
            var $radio = $item.find('input[type="radio"]');

            if ( $radio.length && ! $radio.prop('checked') ) {
                $radio.prop('checked', true).trigger('change');
            }
        });

    });

})(jQuery);
