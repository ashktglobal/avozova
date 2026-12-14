/**
 * File: assets/js/customizer/post-types/single-page-options.js
 */
/**
 * Avozova Theme - Single Page Customizer Controls Script
 */

jQuery(document).ready(function($) {

    // Radio Image Control Change Handler (Active class toggle).
    $(document).on('change', '.avozova-radio-image-group input[type="radio"]', function() {
        var $group = $(this).closest('.avozova-radio-image-group');

        $group.find('.avozova-layout-card').removeClass('active');
        $(this).closest('.avozova-layout-card').addClass('active');
    });

    // Radio Buttonset Control Change Handler (Active class toggle).
    $(document).on('change', '.avozova-buttonset-group input[type="radio"]', function() {
        var $group = $(this).closest('.avozova-buttonset-group');

        $group.find('.avozova-buttonset-item').removeClass('active');
        $(this).closest('.avozova-buttonset-item').addClass('active');
    });

});