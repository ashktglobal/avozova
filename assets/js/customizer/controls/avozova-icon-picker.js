/**
 * File: assets/js/customizer/controls/avozova-icon-picker.js
 */
(function ($) {
    'use strict';

    $(document).ready(function () {

        var customTimers = {};

        // Repeater के अंदर वाले pickers को avozova-repeater.js संभालता है,
        // इसलिए यहाँ के हैंडलर उन पर कुछ नहीं करेंगे (दोहरे क्लिक की समस्या से बचाव)
        function inRepeater(el) {
            return $(el).closest('.avozova-repeater-container').length > 0;
        }

        // Helper: Update hidden input value for Customizer
        function updateSavedValue($wrapper) {
            var $hiddenInput = $wrapper.find('.avozova-icon-picker-saved-value');
            var activeType = $wrapper.find('.avozova-toggle-btn.active').data('source') || 'library';
            var iconValue = '';

            if ('library' === activeType) {
                var $active = $wrapper.find('.avozova-modal-icon-btn.active');
                if ($active.length) {
                    iconValue = $active.data('icon');
                } else {
                    // Nothing highlighted (e.g. saved icon is not in the grid): keep what was saved
                    try {
                        var saved = JSON.parse($hiddenInput.val() || '{}');
                        iconValue = ('library' === saved.type && saved.value) ? saved.value : 'facebook';
                    } catch (err) {
                        iconValue = 'facebook';
                    }
                }
            } else {
                iconValue = $wrapper.find('.avozova-custom-svg-input').val();
            }

            var payload = JSON.stringify({
                type: activeType,
                value: iconValue
            });

            // Do nothing if nothing changed (avoids needless preview refreshes)
            if ($hiddenInput.val() === payload) {
                return;
            }

            $hiddenInput.val(payload).trigger('change');
        }

        function closeModal($modal) {
            $modal.hide();
        }

        function openModal($wrapper) {
            var $modal = $wrapper.find('.avozova-icon-modal');
            var $search = $modal.find('.avozova-icon-search-input');

            // Reset search every time it opens
            $search.val('');
            $modal.find('.avozova-modal-icon-btn').show();

            $modal.show();
            $search.trigger('focus');
        }

        // 1. Toggle between "Icon Library" and "Custom"
        $(document).on('click', '.avozova-toggle-btn', function (e) {
            if (inRepeater(this)) {
                return;
            }
            e.preventDefault();
            var $btn = $(this);
            var $wrapper = $btn.closest('.avozova-icon-picker-wrapper');
            var source = $btn.data('source');

            $wrapper.find('.avozova-toggle-btn').removeClass('active');
            $btn.addClass('active');

            if ('library' === source) {
                $wrapper.find('.avozova-icon-library-section').show();
                $wrapper.find('.avozova-icon-custom-section').hide();
            } else {
                $wrapper.find('.avozova-icon-library-section').hide();
                $wrapper.find('.avozova-icon-custom-section').show();
                closeModal($wrapper.find('.avozova-icon-modal'));
            }

            updateSavedValue($wrapper);
        });

        // 2. Open/Close Icon Library Modal
        $(document).on('click', '.avozova-icon-preview-box', function (e) {
            if (inRepeater(this)) {
                return;
            }
            e.preventDefault();
            var $wrapper = $(this).closest('.avozova-icon-picker-wrapper');
            var $modal = $wrapper.find('.avozova-icon-modal');

            if ($modal.is(':visible')) {
                closeModal($modal);
            } else {
                openModal($wrapper);
            }
        });

        // Keyboard: Enter / Space on the preview box and the close button
        $(document).on('keydown', '.avozova-icon-preview-box, .avozova-icon-modal-close', function (e) {
            if (inRepeater(this)) {
                return;
            }
            if (13 === e.which || 32 === e.which) {
                e.preventDefault();
                $(this).trigger('click');
            }
        });

        $(document).on('click', '.avozova-icon-modal-close', function () {
            if (inRepeater(this)) {
                return;
            }
            closeModal($(this).closest('.avozova-icon-modal'));
        });

        // Close on Escape
        $(document).on('keydown', '.avozova-icon-modal', function (e) {
            if (inRepeater(this)) {
                return;
            }
            if (27 === e.which) {
                e.stopPropagation();
                closeModal($(this));
            }
        });

        // Close when clicking anywhere outside the open modal / its preview box
        // (repeater के मोडल को भी बंद कर देता है, दोनों फ़ाइलों में व्यवहार एक जैसा है)
        $(document).on('mousedown', function (e) {
            var $target = $(e.target);
            if ($target.closest('.avozova-icon-modal, .avozova-icon-preview-box').length) {
                return;
            }
            $('.avozova-icon-modal:visible').each(function () {
                closeModal($(this));
            });
        });

        // 3. Icon Selection inside Modal Grid
        $(document).on('click', '.avozova-modal-icon-btn', function (e) {
            if (inRepeater(this)) {
                return;
            }
            e.preventDefault();
            var $btn = $(this);
            var $wrapper = $btn.closest('.avozova-icon-picker-wrapper');
            var svgHtml = $btn.html();

            $wrapper.find('.avozova-modal-icon-btn').removeClass('active');
            $btn.addClass('active');

            // Update preview box SVG
            $wrapper.find('.avozova-preview-render').html(svgHtml);

            // Close modal
            closeModal($wrapper.find('.avozova-icon-modal'));

            updateSavedValue($wrapper);
        });

        // 4. Live Search in Modal Grid (name, label and extra words, e.g. "twitter" finds X)
        $(document).on('input', '.avozova-icon-search-input', function () {
            if (inRepeater(this)) {
                return;
            }
            var term = $.trim($(this).val().toLowerCase());
            var $grid = $(this).closest('.avozova-icon-modal').find('.avozova-icon-modal-grid');

            $grid.find('.avozova-modal-icon-btn').each(function () {
                var haystack = String($(this).data('terms') || $(this).data('icon') || '').toLowerCase();
                $(this).toggle('' === term || haystack.indexOf(term) > -1);
            });
        });

        // 5. Custom SVG input change (debounced: every save refreshes the preview)
        $(document).on('input propertychange', '.avozova-custom-svg-input', function () {
            if (inRepeater(this)) {
                return;
            }
            var $wrapper = $(this).closest('.avozova-icon-picker-wrapper');
            var key = $wrapper.index('.avozova-icon-picker-wrapper');

            clearTimeout(customTimers[key]);
            customTimers[key] = setTimeout(function () {
                updateSavedValue($wrapper);
            }, 500);
        });

        // Leaving the textarea saves immediately
        $(document).on('change', '.avozova-custom-svg-input', function () {
            if (inRepeater(this)) {
                return;
            }
            var $wrapper = $(this).closest('.avozova-icon-picker-wrapper');
            var key = $wrapper.index('.avozova-icon-picker-wrapper');
            clearTimeout(customTimers[key]);
            updateSavedValue($wrapper);
        });

    });

})(jQuery);