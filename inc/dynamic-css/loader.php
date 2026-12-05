<?php
/**
 * =========================================================
 * Avozova Theme - Dynamic CSS Master Controller
 * =========================================================
 *
 * File: inc/dynamic-css/loader.php
 *
 * Requires all modular dynamic-css loader files in the exact
 * same order as they appear in the WordPress Customizer panel.
 *
 * @package Avozova
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/* =========================================================
 * REQUIRE SHARED HELPERS (before any section loader)
 *
 * social-helpers.php: header और footer Social Icons के dynamic CSS
 * के साझा helpers। इसे header/footer loaders से पहले लोड होना है।
 * ========================================================= */

$avozova_dynamic_css_shared_helpers = array(
    'inc/dynamic-css/social-helpers.php',
);

foreach ( $avozova_dynamic_css_shared_helpers as $avozova_dynamic_css_helper ) {
    $avozova_dynamic_css_helper_path = get_theme_file_path( $avozova_dynamic_css_helper );

    if ( file_exists( $avozova_dynamic_css_helper_path ) ) {
        require_once $avozova_dynamic_css_helper_path;
    }
}

/* =========================================================
 * REQUIRE MODULAR LOADERS (Matching Customizer Order)
 * ========================================================= */

$avozova_dynamic_css_sections = array(
    'site-identity', // 1. Site Identity
    'global',        // 2. Global (Colors, Typography, etc.)
    'header',        // 3. Header
    'general',       // 4. General
    'post-types',    // 5. Post Types
    'footer',        // 6. Footer
    'sidebar',       // 7. Sidebar
    'woocommerce',   // 8. WooCommerce
    'components',    // 9. Components (Social Share, etc.)
);

foreach ( $avozova_dynamic_css_sections as $avozova_dynamic_css_section ) {
    // Check if it's the 'components' folder or standard section folders
    if ( 'components' === $avozova_dynamic_css_section ) {
        $avozova_dynamic_css_loader = get_theme_file_path( 'inc/dynamic-css/components/loader.php' );
    } else {
        $avozova_dynamic_css_loader = get_theme_file_path( 'inc/dynamic-css/' . $avozova_dynamic_css_section . '/loader.php' );
    }

    if ( file_exists( $avozova_dynamic_css_loader ) ) {
        require_once $avozova_dynamic_css_loader;
    }
}

unset(
    $avozova_dynamic_css_shared_helpers,
    $avozova_dynamic_css_helper,
    $avozova_dynamic_css_helper_path,
    $avozova_dynamic_css_sections,
    $avozova_dynamic_css_section,
    $avozova_dynamic_css_loader
);