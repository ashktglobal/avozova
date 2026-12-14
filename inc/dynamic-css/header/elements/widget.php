<?php
/**
 * File: inc/dynamic-css/header/elements/widget.php
 *
 * Avozova — Dynamic CSS: Header Widget Area
 *
 * Reads the settings registered in the Header Widget Area Customizer
 * section (avozova_header_widget) and attaches the CSS to the
 * 'avozova-header-elements' stylesheet handle.
 *
 * Where each setting is applied:
 *  - Wrapper (.avozova-header-widget-area): text colour, gap.
 *  - Each widget (.avozova-header-widget-area .widget): background,
 *    padding, margin, border width, border radius, so every widget
 *    gets its own box.
 *
 * Border radius sides map to corners (CSS order):
 * top = top-left, right = top-right, bottom = bottom-right, left = bottom-left.
 *
 * @package Avozova
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

if ( ! function_exists( 'avozova_header_widget_number' ) ) :

    /**
     * Number to a clean string, never with a comma (not locale aware).
     *
     * @param mixed $value Saved number.
     * @return string Empty string when the value is not a number.
     */
    function avozova_header_widget_number( $value ) {

        if ( ! is_scalar( $value ) || '' === trim( (string) $value ) || ! is_numeric( $value ) ) {
            return '';
        }

        return rtrim( rtrim( sprintf( '%F', (float) $value ), '0' ), '.' );
    }

endif;


if ( ! function_exists( 'avozova_header_widget_box_value' ) ) :

    /**
     * Converts a saved dimensions value (array or JSON) into a 4-value CSS string.
     *
     * Order: top right bottom left.
     *
     * @param array|string $raw Saved array or JSON string.
     * @return string Empty string when no side has a numeric value.
     */
    function avozova_header_widget_box_value( $raw ) {

        $data = is_array( $raw ) ? $raw : json_decode( (string) $raw, true );

        if ( ! is_array( $data ) ) {
            return '';
        }

        $unit   = ( ! empty( $data['unit'] ) && in_array( $data['unit'], array( 'px', 'em', 'rem', '%' ), true ) ) ? $data['unit'] : 'px';
        $values = array();
        $has    = false;

        foreach ( array( 'top', 'right', 'bottom', 'left' ) as $side ) {

            $number = avozova_header_widget_number( isset( $data[ $side ] ) ? $data[ $side ] : '' );

            if ( '' !== $number ) {
                $values[] = $number . $unit;
                $has      = true;
            } else {
                $values[] = '0';
            }
        }

        return $has ? implode( ' ', $values ) : '';
    }

endif;


if ( ! function_exists( 'avozova_header_widget_build_css' ) ) :

    /**
     * Builds the CSS for the Header Widget Area element.
     *
     * @return string
     */
    function avozova_header_widget_build_css() {

        $text_color   = sanitize_hex_color( get_theme_mod( 'avozova_header_widget_color', '' ) );
        $title_color  = sanitize_hex_color( get_theme_mod( 'avozova_header_widget_title_color', '' ) );
        $link_color   = sanitize_hex_color( get_theme_mod( 'avozova_header_widget_link_color', '' ) );
        $link_hover   = sanitize_hex_color( get_theme_mod( 'avozova_header_widget_link_hover_color', '' ) );
        $bg_color     = sanitize_hex_color( get_theme_mod( 'avozova_header_widget_bg_color', '' ) );
        $border_color = sanitize_hex_color( get_theme_mod( 'avozova_header_widget_border_color', '' ) );
        $border_width = avozova_header_widget_box_value( get_theme_mod( 'avozova_header_widget_border_width', '' ) );
        $radius       = avozova_header_widget_box_value( get_theme_mod( 'avozova_header_widget_border_radius', '' ) );
        $gap          = avozova_header_widget_number( get_theme_mod( 'avozova_header_widget_gap', '' ) );
        $margin       = avozova_header_widget_box_value( get_theme_mod( 'avozova_header_widget_margin', '' ) );
        $padding      = avozova_header_widget_box_value( get_theme_mod( 'avozova_header_widget_padding', '' ) );

        /* Placeholder text shown only inside the Customizer preview. */
        $css = '.avozova-header-widget-area .avozova-widget-placeholder{font-size:13px;opacity:0.7;}';

        /* Wrapper: layout and inherited text colour only. */
        $wrapper = array();

        if ( $text_color ) {
            $wrapper[] = 'color:' . $text_color . ';';
        }

        if ( '' !== $gap ) {
            $wrapper[] = 'gap:' . $gap . 'px;';
        }

        if ( ! empty( $wrapper ) ) {
            $css .= '.avozova-header-widget-area{' . implode( '', $wrapper ) . '}';
        }

        /* Each widget: its own box (background, margin, padding, border, radius). */
        $widget = array();

        if ( $bg_color ) {
            $widget[] = 'background-color:' . $bg_color . ';';
        }

        if ( '' !== $margin ) {
            $widget[] = 'margin:' . $margin . ';';
        }

        if ( '' !== $padding ) {
            $widget[] = 'padding:' . $padding . ';';
        }

        /* Border shows only when a width is set. No colour set = theme border token. */
        if ( '' !== $border_width ) {
            $widget[] = 'border-style:solid;';
            $widget[] = 'border-width:' . $border_width . ';';
            $widget[] = 'border-color:' . ( $border_color ? $border_color : 'var(--avozova-color-border)' ) . ';';
        }

        /* Radius: top-left top-right bottom-right bottom-left. */
        if ( '' !== $radius ) {
            $widget[] = 'border-radius:' . $radius . ';';
        }

        if ( ! empty( $widget ) ) {
            $css .= '.avozova-header-widget-area .widget{' . implode( '', $widget ) . '}';
        }

        /* Widget titles. */
        if ( $title_color ) {
            $css .= '.avozova-header-widget-area .widget-title{color:' . $title_color . ';}';
        }

        /* Links inside the widget area. */
        if ( $link_color ) {
            $css .= '.avozova-header-widget-area a{color:' . $link_color . ';}';
        }

        if ( $link_hover ) {
            $css .= '.avozova-header-widget-area a:hover,.avozova-header-widget-area a:focus{color:' . $link_hover . ';}';
        }

        return $css;
    }

endif;


if ( ! function_exists( 'avozova_header_widget_print_css' ) ) :

    /**
     * Attaches the dynamic CSS to the header elements stylesheet.
     *
     * @return void
     */
    function avozova_header_widget_print_css() {

        $css = avozova_header_widget_build_css();

        if ( '' !== $css ) {
            wp_add_inline_style( 'avozova-header-elements', $css );
        }
    }

endif;

/* Priority 20: runs after the 'avozova-header-elements' handle is enqueued (priority 10). */
add_action( 'wp_enqueue_scripts', 'avozova_header_widget_print_css', 20 );