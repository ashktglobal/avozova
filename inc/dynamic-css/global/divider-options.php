<?php
/**
 * File: inc/dynamic-css/global/divider-options.php
 *
 * Avozova - Global > Divider Dynamic CSS
 *
 * Mirrors: inc/customizer/global/divider-options.php
 *
 * Free settings only: Divider Color and Thickness. The Pro settings (Gradient End Color,
 * Opacity, Width, Margin) are printed by the Avozova Pro plugin
 * (inc/dynamic-css/global/divider-options.php in the plugin).
 *
 * Sets the shared Divider component's custom properties on section dividers only
 * (.avozova-section-divider), never on :root, so the meta and post footer
 * dividers keep their own look. A value is printed only when it differs from
 * the default; the default look comes from assets/css/shared/avozova-divider.css.
 *
 * Shared helper (used by the plugin, keep it here): avozova_global_divider_css_color().
 *
 * @package Avozova
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

if ( ! function_exists( 'avozova_global_divider_css_color' ) ) {

    /**
     * A divider color ready for CSS, or '' when it is empty, not valid, a palette key
     * (not a CSS value) or still the default.
     *
     * Shared with the Avozova Pro plugin.
     *
     * @param string $id       Setting ID.
     * @param array  $defaults Divider defaults.
     * @return string
     */
    function avozova_global_divider_css_color( $id, $defaults ) {

        $default = isset( $defaults[ $id ] ) ? (string) $defaults[ $id ] : '';
        $color   = get_theme_mod( $id, $default );
        $color   = is_string( $color ) ? trim( $color ) : '';

        if (
            '' === $color
            || 0 === strpos( $color, 'palette' )
            || '' === avozova_sanitize_color_val( $color )
            || 0 === strcasecmp( $color, $default )
        ) {
            return '';
        }

        return $color;
    }
}

if ( ! function_exists( 'avozova_global_divider_dynamic_css' ) ) {

    function avozova_global_divider_dynamic_css() {

        if ( ! function_exists( 'avozova_global_divider_defaults' ) ) {
            return;
        }

        $defaults = avozova_global_divider_defaults();
        $selector = '.avozova-divider.avozova-section-divider';
        $vars     = '';

        // Color.
        $color = avozova_global_divider_css_color( 'avozova_global_divider_design_color', $defaults );

        if ( '' !== $color ) {
            $vars .= '--avozova-divider-color:' . $color . ';';
        }

        // Thickness (1-10 px).
        $thickness_id = 'avozova_global_divider_design_thickness';
        $default      = isset( $defaults[ $thickness_id ] ) ? absint( $defaults[ $thickness_id ] ) : 1;
        $thickness    = min( 10, absint( get_theme_mod( $thickness_id, $default ) ) );

        if ( $thickness > 0 && $thickness !== $default ) {
            $vars .= '--avozova-divider-thickness:' . $thickness . 'px;';
        }

        if ( '' === $vars ) {
            return;
        }

        /* Numbers are cast, the color is hex / var() only; tags are stripped as a last safety net. */
        echo '<style id="avozova-global-divider-dynamic-css">' . wp_strip_all_tags( $selector . '{' . $vars . '}' ) . '</style>' . "\n";
    }
}

add_action( 'wp_head', 'avozova_global_divider_dynamic_css', 99 );