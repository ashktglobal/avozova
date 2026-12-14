<?php
/**
 * File: inc/dynamic-css/general/misc-options.php
 *
 * Dynamic CSS for Misc Options (Smooth Scroll)
 *
 * @package avozova
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

if ( ! function_exists( 'avozova_misc_dynamic_css' ) ) {

    function avozova_misc_dynamic_css() {

        $custom_css = '';

        // Check karte hain ki Customizer me Smooth Scroll ON hai ya nahi
        if ( get_theme_mod( 'avozova_smooth_scroll', true ) ) {
            $custom_css .= 'html { scroll-behavior: smooth; }';
        }

        // Agar CSS bani hai toh use main stylesheet ke sath attach karein
        if ( ! empty( $custom_css ) ) {
            wp_add_inline_style( 'avozova-theme-style', $custom_css );
        }
    }
}
add_action( 'wp_enqueue_scripts', 'avozova_misc_dynamic_css', 20 );