/**
 * File: assets/js/shared/avozova-icons.js
 */
/**
 * Avozova Theme - Icons & Controls Interaction JS
 *
 * Reusable icon interaction handlers.
 *
 * @package Avozova
 */

(function ($) {
    'use strict';

    /* =========================================================
     * HELPERS
     * ---------------------------------------------------------
     * Finds the checkbox that belongs to this row only.
     * First looks inside the row wrapper, then falls back to the
     * first checkbox of the container.
     * ========================================================= */

    function getRowCheckbox($container) {

        var $checkbox = $container
            .find('.avozova-toggle-row-wrapper')
            .first()
            .find('input[type="checkbox"]')
            .first();

        if (!$checkbox.length) {
            $checkbox = $container.find('input[type="checkbox"]').first();
        }

        return $checkbox;
    }

    /* Sets Eye state (visual + aria) from a boolean. */
    function setEyeState($eye, isVisible) {
        $eye
            .toggleClass('inactive', !isVisible)
            .attr('aria-pressed', isVisible ? 'true' : 'false');
    }

    /* Syncs every Eye on the page from its checkbox. */
    function syncAllEyes() {

        $('.avozova-toggle-row-container').each(function () {

            var $container = $(this);
            var $eye       = $container.find('.avozova-row-visibility').first();
            var $checkbox  = getRowCheckbox($container);

            if ($eye.length && $checkbox.length) {
                setEyeState($eye, $checkbox.prop('checked'));
            }
        });
    }


    $(document).ready(function () {


        /* =========================================================
         * 1. GEAR ICON
         * ---------------------------------------------------------
         * Handles reusable Gear active state.
         * The visual rotation itself is controlled by CSS
         * (.active turns the gear right, removing it turns it back).
         * ========================================================= */

        $(document.body)
            .off('click.avozovaGear', '.avozova-row-gear')
            .on('click.avozovaGear', '.avozova-row-gear', function (e) {

                e.preventDefault();
                e.stopPropagation();

                var $gear      = $(this);
                var $container = $gear.closest('.avozova-toggle-row-container');
                var isOpen     = $container.hasClass('is-open');

                $container.toggleClass('is-open', !isOpen);
                $gear
                    .toggleClass('active', !isOpen)
                    .attr('aria-expanded', !isOpen ? 'true' : 'false');
            });


        /* =========================================================
         * 2. EYE / VISIBILITY ICON
         * ---------------------------------------------------------
         * Handles visibility state and syncs it with the
         * WordPress Customizer checkbox.
         * ========================================================= */

        $(document.body)
            .off('click.avozovaEye', '.avozova-row-visibility')
            .on('click.avozovaEye', '.avozova-row-visibility', function (e) {

                e.preventDefault();
                e.stopPropagation();

                var $eye       = $(this);
                var $container = $eye.closest('.avozova-toggle-row-container');
                var $checkbox  = getRowCheckbox($container);

                /* Toggle Eye state. */
                var isVisible = $eye.hasClass('inactive');
                setEyeState($eye, isVisible);

                /* Sync state with WordPress Customizer. */
                $checkbox
                    .prop('checked', isVisible)
                    .trigger('change');
            });


        /* =========================================================
         * 3. CHECKBOX -> EYE SYNC
         * ---------------------------------------------------------
         * If the checkbox changes from somewhere else (Reset,
         * saved value, another script), the Eye follows it.
         * ========================================================= */

        $(document.body)
            .off('change.avozovaEyeSync', '.avozova-toggle-row-container input[type="checkbox"]')
            .on('change.avozovaEyeSync', '.avozova-toggle-row-container input[type="checkbox"]', function () {

                var $checkbox  = $(this);
                var $container = $checkbox.closest('.avozova-toggle-row-container');

                /* Only react to this row's own checkbox. */
                if (!$checkbox.is(getRowCheckbox($container))) {
                    return;
                }

                setEyeState(
                    $container.find('.avozova-row-visibility').first(),
                    $checkbox.prop('checked')
                );
            });


        /* =========================================================
         * 4. INITIAL STATE
         * ---------------------------------------------------------
         * Customizer controls render lazily, so sync once on load
         * and again whenever a section is opened.
         * ========================================================= */

        syncAllEyes();

        if (typeof wp !== 'undefined' && wp.customize) {

            wp.customize.bind('ready', function () {

                syncAllEyes();

                wp.customize.section.each(function (section) {
                    section.expanded.bind(function (isExpanded) {
                        if (isExpanded) {
                            setTimeout(syncAllEyes, 50);
                        }
                    });
                });
            });
        }

    });

})(jQuery);
