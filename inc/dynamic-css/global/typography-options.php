<?php
/**
 * File: inc/dynamic-css/global/typography-options.php
 *
 * Avozova — Typography & Global Options Dynamic CSS Generator
 *
 * Prints the typography CSS in wp_head.
 *
 * Font Size has a Desktop, a Tablet and a Mobile value (desktop-first):
 * - Desktop value : the normal rule.
 * - Tablet value  : @media (max-width: tablet breakpoint)
 * - Mobile value  : @media (max-width: mobile breakpoint), printed after
 *                   the Tablet rule, so an empty Mobile value inherits Tablet.
 *
 * The media rules of a selector are printed right after its own rule, so
 * an individual heading (H1-H6) keeps winning over the Headings master
 * rule, as before. Breakpoints come from avozova_get_breakpoints()
 * (shared helpers), the same source the color and device visibility
 * engines use.
 *
 * @package Avozova
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly
}


/**
 * Build a CSS font size ("16px") from a saved number and unit.
 *
 * Returns an empty string when the size is not a number above zero.
 *
 * @param mixed  $size Saved font size.
 * @param string $unit Saved unit (px, em or rem).
 * @return string
 */
if ( ! function_exists( 'avozova_get_typography_size_css' ) ) {

    function avozova_get_typography_size_css( $size, $unit ) {

        if ( ! is_scalar( $size ) || ! is_numeric( $size ) || (float) $size <= 0 ) {
            return '';
        }

        if ( ! in_array( $unit, array( 'px', 'em', 'rem' ), true ) ) {
            $unit = 'px';
        }

        return (float) $size . $unit;
    }
}


/**
 * Generate and inject dynamic CSS for typography and global options into wp_head.
 */
if ( ! function_exists( 'avozova_typography_dynamic_css' ) ) {

    function avozova_typography_dynamic_css() {

        $breakpoints = function_exists( 'avozova_get_breakpoints' )
            ? avozova_get_breakpoints()
            : array(
                'tablet' => 1024,
                'mobile' => 575,
            );

        $tablet_max = (int) $breakpoints['tablet'];
        $mobile_max = (int) $breakpoints['mobile'];

        $css = '';

        // Helper function to parse typography JSON mod safely
        $parse_typo = function ( $mod_key, $selector ) use ( $tablet_max, $mobile_max ) {

            $mod_val = get_theme_mod( $mod_key, '' );

            if ( ! is_string( $mod_val ) || '' === $mod_val ) {
                return '';
            }

            $data = json_decode( $mod_val, true );

            if ( ! is_array( $data ) ) {
                return '';
            }

            $unit   = ! empty( $data['font-size-unit'] ) ? $data['font-size-unit'] : 'px';
            $styles = array();

            if ( ! empty( $data['font-family'] ) && 'inherit' !== $data['font-family'] ) {
                $styles[] = 'font-family: ' . esc_attr( $data['font-family'] ) . ';';
            }
            if ( ! empty( $data['font-weight'] ) && 'inherit' !== $data['font-weight'] ) {
                $styles[] = 'font-weight: ' . esc_attr( $data['font-weight'] ) . ';';
            }

            $size = avozova_get_typography_size_css( isset( $data['font-size'] ) ? $data['font-size'] : '', $unit );
            if ( '' !== $size ) {
                $styles[] = 'font-size: ' . $size . ';';
            }

            if ( ! empty( $data['line-height'] ) ) {
                $styles[] = 'line-height: ' . esc_attr( $data['line-height'] ) . ';';
            }
            if ( ! empty( $data['letter-spacing'] ) ) {
                $styles[] = 'letter-spacing: ' . esc_attr( $data['letter-spacing'] ) . 'px;';
            }
            if ( ! empty( $data['text-transform'] ) && 'none' !== $data['text-transform'] ) {
                $styles[] = 'text-transform: ' . esc_attr( $data['text-transform'] ) . ';';
            }

            $output = '';

            if ( ! empty( $styles ) ) {
                $output .= $selector . ' { ' . implode( ' ', $styles ) . ' }' . "\n";
            }

            // Tablet, then Mobile (Mobile after Tablet, so it inherits Tablet when empty).
            $device_keys = array(
                'font-size-tablet' => $tablet_max,
                'font-size-mobile' => $mobile_max,
            );

            foreach ( $device_keys as $key => $max_width ) {

                $device_size = avozova_get_typography_size_css( isset( $data[ $key ] ) ? $data[ $key ] : '', $unit );

                if ( '' === $device_size ) {
                    continue;
                }

                $output .= '@media screen and (max-width: ' . (int) $max_width . 'px) { '
                    . $selector . ' { font-size: ' . $device_size . '; } }' . "\n";
            }

            return $output;
        };

        // 1. Body Font
        $css .= $parse_typo( 'avozova_body', 'body' );

        // 2. Headings Master Font (Applies to all H1-H6 if set)
        $css .= $parse_typo( 'avozova_headings', 'h1, h2, h3, h4, h5, h6' );

        // 3. Individual Headings Override (H1 to H6)
        $css .= $parse_typo( 'avozova_h1', 'h1' );
        $css .= $parse_typo( 'avozova_h2', 'h2' );
        $css .= $parse_typo( 'avozova_h3', 'h3' );
        $css .= $parse_typo( 'avozova_h4', 'h4' );
        $css .= $parse_typo( 'avozova_h5', 'h5' );
        $css .= $parse_typo( 'avozova_h6', 'h6' );

        // 4. Paragraph Margin Bottom
        $p_margin = get_theme_mod( 'avozova_paragraph_margin_bottom', '1.5' );
        if ( '' !== $p_margin ) {
            $css .= 'p { margin-bottom: ' . floatval( $p_margin ) . 'em; }' . "\n";
        }

        // 5. Underline Content Links Toggle
        $underline_links = get_theme_mod( 'avozova_underline_content_links', '1' );
        if ( '1' === $underline_links ) {
            $css .= '.entry-content a, .post-content a { text-decoration: underline; }' . "\n";
        } else {
            $css .= '.entry-content a, .post-content a { text-decoration: none; }' . "\n";
        }

        // Output generated CSS safely if not empty
        if ( ! empty( $css ) ) {
            echo '<style id="avozova-dynamic-typography-css">' . "\n" . wp_strip_all_tags( $css ) . "\n" . '</style>' . "\n";
        }
    }

    add_action( 'wp_head', 'avozova_typography_dynamic_css', 20 );
}