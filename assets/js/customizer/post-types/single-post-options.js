/**
 * File: assets/js/customizer/post-types/single-post-options.js
 */
/**
 * Avozova Theme - Single Post Customizer Scripts
 */

jQuery(document).ready(function($) {
    // Radio Card & Buttonset Click Handling for Active state
    $(document).on('click', '.avozova-layout-card, .avozova-buttonset-item', function() {
        var $group = $(this).closest('.avozova-radio-image-group, .avozova-radio-buttonset-group');
        $group.find('.avozova-layout-card, .avozova-buttonset-item').removeClass('active');
        $(this).addClass('active');
        $(this).find('input[type="radio"]').prop('checked', true).trigger('change');
    });
});