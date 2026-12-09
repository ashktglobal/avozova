<?php
/**
 * Avozova - Global > Divider Dynamic CSS
 *
 * File: inc/dynamic-css/global/divider-options.php
 * Mirrors: inc/customizer/global/divider-options.php
 *
 * Sets the shared Divider component's custom properties on section dividers only
 * (.avozova-section-divider), never on :root, so the meta and post footer
 * dividers keep their own look. A value is printed only when it differs from
 * the default; the default look comes from assets/css/shared/avozova-divider.css.
 *
 * @package Avozova
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

if ( ! function_exists( 'avozova_global_divider_dynamic_css' ) ) {

    function avozova_global_divider_dynamic_css() {

        if ( ! function_exists( 'avozova_global_divider_defaults' ) ) {
            return;
        }

        $defaults = avozova_global_divider_defaults();
        $selector = '.avozova-divider.avozova-section-divider';
        $vars     = '';

        // Color: a hex or var(--token) only (a palette key is not a CSS value), and only when changed.
        $color_id = 'avozova_global_divider_design_color';
        $color    = get_theme_mod( $color_id, $defaults[ $color_id ] );
        $color    = is_string( $color ) ? trim( $color ) : '';

        if (
            '' !== $color
            && 0 !== strpos( $color, 'palette' )
            && '' !== avozova_sanitize_color_val( $color )
            && 0 !== strcasecmp( $color, (string) $defaults[ $color_id ] )
        ) {
            $vars .= '--avozova-divider-color:' . $color . ';';
        }

        // Thickness.
        $thickness_id = 'avozova_global_divider_design_thickness';
        $thickness    = absint( get_theme_mod( $thickness_id, $defaults[ $thickness_id ] ) );

        if ( $thickness > 0 && $thickness !== absint( $defaults[ $thickness_id ] ) ) {
            $vars .= '--avozova-divider-thickness:' . $thickness . 'px;';
        }

        // Spacing (same space above and below).
        $spacing_id = 'avozova_global_divider_design_spacing';
        $spacing    = absint( get_theme_mod( $spacing_id, $defaults[ $spacing_id ] ) );

        if ( $spacing !== absint( $defaults[ $spacing_id ] ) ) {
            $vars .= '--avozova-divider-mt:' . $spacing . 'px;--avozova-divider-mb:' . $spacing . 'px;';
        }

        if ( '' === $vars ) {
            return;
        }

        /* Numbers are cast, the color is hex / var() only; tags are stripped as a last safety net. */
        echo '<style id="avozova-global-divider-dynamic-css">' . wp_strip_all_tags( $selector . '{' . $vars . '}' ) . '</style>' . "\n";
    }
}

add_action( 'wp_head', 'avozova_global_divider_dynamic_css', 99 );