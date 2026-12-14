<?php
/**
 * File: inc/dynamic-css/general/breadcrumb-options.php
 *
 * =========================================================
 * Avozova Theme - Breadcrumb Dynamic CSS
 * =========================================================
 *
 * Path: inc/dynamic-css/general/breadcrumb-options.php
 *
 * Reads the Breadcrumb Customizer settings
 * (inc/customizer/general/breadcrumb-options.php) and prints
 * their CSS in <head>.
 *
 * NOTE: Header Position (none / inside / after / before_title),
 * Source and Separator are NOT CSS matters. They decide what
 * markup is printed, so they are read in inc/breadcrumb.php.
 *
 * Settings handled here:
 *   background / text / link / link hover / separator colors, font size,
 *   separator spacing, alignment, padding, margin, border width
 *   and border radius.
 *
 * Selectors used (change them here if your markup differs):
 *   .avozova-breadcrumb            wrapper
 *   .avozova-breadcrumb a          links
 *   .avozova-breadcrumb-separator  separator
 *   .avozova-breadcrumb-bar        outer bar (Inside / After)
 *   .avozova-breadcrumb--before-title  outer element for Before Title
 *
 * Border Width and Border Radius are printed on the OUTER element
 * (the bar, or the breadcrumb itself for Before Title), the same
 * element that carries the background and the margin. So the border
 * wraps the background, and the radius rounds the background too.
 *
 * Rule for the Dimensions control: an empty box = '' = nothing printed
 * (the stylesheet default stays). A typed 0 is a real value and is printed.
 *
 * @package Avozova
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}


/* =========================================================
 * 1. HELPERS
 * ========================================================= */

if ( ! function_exists( 'avozova_breadcrumb_css_length' ) ) {

    /**
     * Turn a saved spacing value into a safe CSS length.
     *
     * Accepts "12", "12px", "1.5em", "2rem", "5%". A bare number
     * gets the default unit ($unit, px if not given). Anything else
     * (empty, text) returns ''. A negative number is allowed only
     * when $allow_negative is true.
     *
     * @param mixed  $value          Saved value.
     * @param bool   $allow_negative Allow a leading minus (used by Margin).
     * @param string $unit           Unit added to a bare number.
     * @return string
     */
    function avozova_breadcrumb_css_length( $value, $allow_negative = false, $unit = 'px' ) {

        if ( is_int( $value ) || is_float( $value ) ) {
            $value = (string) $value;
        }

        if ( ! is_string( $value ) ) {
            return '';
        }

        $value = trim( $value );

        $pattern = $allow_negative
            ? '/^-?\d*\.?\d+(px|em|rem|%)?$/'
            : '/^\d*\.?\d+(px|em|rem|%)?$/';

        if ( '' === $value || ! preg_match( $pattern, $value, $match ) ) {
            return '';
        }

        return isset( $match[1] ) && '' !== $match[1] ? $value : $value . $unit;
    }
}


if ( ! function_exists( 'avozova_breadcrumb_spacing_declarations' ) ) {

    /**
     * Build "padding-top:..;padding-right:..;..." for one device.
     * Empty sides are skipped, so the stylesheet stays in charge.
     *
     * The unit comes from the 'unit' key of the saved value
     * (px, em, rem or %). A missing or unknown unit becomes px.
     *
     * @param mixed  $device_values  array( 'top' => '', 'right' => '', ..., 'unit' => 'px' ).
     * @param string $property       'padding' or 'margin'.
     * @param bool   $allow_negative Allow negative values (Margin only).
     * @return string
     */
    function avozova_breadcrumb_spacing_declarations( $device_values, $property = 'padding', $allow_negative = false ) {

        if ( ! is_array( $device_values ) ) {
            return '';
        }

        $unit = 'px';

        if ( isset( $device_values['unit'] ) && in_array( $device_values['unit'], array( 'px', 'em', 'rem', '%' ), true ) ) {
            $unit = $device_values['unit'];
        }

        $css = '';

        foreach ( array( 'top', 'right', 'bottom', 'left' ) as $side ) {

            if ( ! isset( $device_values[ $side ] ) ) {
                continue;
            }

            $length = avozova_breadcrumb_css_length( $device_values[ $side ], $allow_negative, $unit );

            if ( '' !== $length ) {
                $css .= $property . '-' . $side . ':' . $length . ';';
            }
        }

        return $css;
    }
}


if ( ! function_exists( 'avozova_breadcrumb_spacing_css' ) ) {

    /**
     * Spacing / padding CSS.
     *
     * The Dimensions control (Avozova_Dimensions_Control) saves ONE set of
     * values as a JSON string:
     *   { "top": "10", "right": "10", "bottom": "10", "left": "10",
     *     "unit": "px", "linked": "1" }
     * That set is printed as the normal (desktop) CSS.
     *
     * A value split per device is read too, in case a responsive control is
     * used later:
     *   { "desktop": { "top": "", ... }, "tablet": { ... }, "mobile": { ... } }
     *
     * @param string $selector       CSS selector to apply the spacing to.
     * @param string $setting        Theme mod name (Padding or Margin setting).
     * @param string $property       'padding' or 'margin'.
     * @param bool   $allow_negative Allow negative values (Margin only).
     * @return string
     */
    function avozova_breadcrumb_spacing_css( $selector, $setting = 'avozova_breadcrumb_dimensions', $property = 'padding', $allow_negative = false ) {

        $raw = get_theme_mod( $setting, array() );

        if ( is_string( $raw ) ) {
            $decoded = json_decode( $raw, true );
            $raw     = is_array( $decoded ) ? $decoded : array();
        }

        if ( ! is_array( $raw ) ) {
            return '';
        }

        // One set of values (what the control saves) = the desktop values.
        if ( ! isset( $raw['desktop'] ) && ! isset( $raw['tablet'] ) && ! isset( $raw['mobile'] ) ) {
            $raw = array( 'desktop' => $raw );
        }

        $css = '';

        $desktop = avozova_breadcrumb_spacing_declarations( isset( $raw['desktop'] ) ? $raw['desktop'] : array(), $property, $allow_negative );
        $tablet  = avozova_breadcrumb_spacing_declarations( isset( $raw['tablet'] ) ? $raw['tablet'] : array(), $property, $allow_negative );
        $mobile  = avozova_breadcrumb_spacing_declarations( isset( $raw['mobile'] ) ? $raw['mobile'] : array(), $property, $allow_negative );

        if ( '' !== $desktop ) {
            $css .= $selector . '{' . $desktop . '}';
        }

        if ( '' !== $tablet ) {
            $css .= '@media (max-width:1024px){' . $selector . '{' . $tablet . '}}';
        }

        if ( '' !== $mobile ) {
            $css .= '@media (max-width:767px){' . $selector . '{' . $mobile . '}}';
        }

        return $css;
    }
}


if ( ! function_exists( 'avozova_breadcrumb_get_dimensions' ) ) {

    /**
     * Read a Dimensions control setting (JSON string or array) into an array.
     *
     * @param string $setting Theme mod name.
     * @return array
     */
    function avozova_breadcrumb_get_dimensions( $setting ) {

        $raw = get_theme_mod( $setting, array() );

        if ( is_string( $raw ) ) {
            $decoded = json_decode( $raw, true );
            $raw     = is_array( $decoded ) ? $decoded : array();
        }

        return is_array( $raw ) ? $raw : array();
    }
}


if ( ! function_exists( 'avozova_breadcrumb_border_css' ) ) {

    /**
     * Border Width CSS.
     *
     * Prints border-top/right/bottom/left-width for every filled side
     * (0 is a real value and is printed). Empty sides print nothing.
     * border-style:solid is added only when at least one side is above 0,
     * because a width without a style draws nothing.
     *
     * A border width cannot be a percentage, so '%' is treated as px.
     *
     * @param string $selector CSS selector for the outer element.
     * @param string $setting  Theme mod name.
     * @return string
     */
    function avozova_breadcrumb_border_css( $selector, $setting = 'avozova_breadcrumb_border_width' ) {

        $data = avozova_breadcrumb_get_dimensions( $setting );

        if ( empty( $data ) ) {
            return '';
        }

        $unit = 'px';

        if ( isset( $data['unit'] ) && in_array( $data['unit'], array( 'em', 'rem' ), true ) ) {
            $unit = $data['unit'];
        }

        $declarations = '';
        $has_border   = false;

        foreach ( array( 'top', 'right', 'bottom', 'left' ) as $side ) {

            if ( ! isset( $data[ $side ] ) || '' === $data[ $side ] || ! is_numeric( $data[ $side ] ) ) {
                continue;
            }

            $number = max( 0, (float) $data[ $side ] );

            if ( $number > 0 ) {
                $has_border = true;
            }

            $declarations .= 'border-' . $side . '-width:' . $number . $unit . ';';
        }

        if ( '' === $declarations ) {
            return '';
        }

        if ( $has_border ) {
            $declarations = 'border-style:solid;' . $declarations;
        }

        return $selector . '{' . $declarations . '}';
    }
}


if ( ! function_exists( 'avozova_breadcrumb_radius_css' ) ) {

    /**
     * Border Radius CSS.
     *
     * The four boxes of the Dimensions control are mapped to corners:
     *   top    (T) = top-left
     *   right  (R) = top-right
     *   bottom (B) = bottom-right
     *   left   (L) = bottom-left
     * Empty boxes print nothing. 0 is a real value and is printed.
     *
     * @param string $selector CSS selector for the outer element.
     * @param string $setting  Theme mod name.
     * @return string
     */
    function avozova_breadcrumb_radius_css( $selector, $setting = 'avozova_breadcrumb_border_radius' ) {

        $data = avozova_breadcrumb_get_dimensions( $setting );

        if ( empty( $data ) ) {
            return '';
        }

        $unit = 'px';

        if ( isset( $data['unit'] ) && in_array( $data['unit'], array( 'px', 'em', 'rem', '%' ), true ) ) {
            $unit = $data['unit'];
        }

        $corners = array(
            'top'    => 'border-top-left-radius',
            'right'  => 'border-top-right-radius',
            'bottom' => 'border-bottom-right-radius',
            'left'   => 'border-bottom-left-radius',
        );

        $declarations = '';

        foreach ( $corners as $side => $property ) {

            if ( ! isset( $data[ $side ] ) || '' === $data[ $side ] || ! is_numeric( $data[ $side ] ) ) {
                continue;
            }

            $declarations .= $property . ':' . max( 0, (float) $data[ $side ] ) . $unit . ';';
        }

        if ( '' === $declarations ) {
            return '';
        }

        return $selector . '{' . $declarations . '}';
    }
}


/* =========================================================
 * 2. BREADCRUMB CSS BUILDER
 * ---------------------------------------------------------
 * Returns the CSS string only. Empty settings add nothing,
 * so the theme's own stylesheet stays in charge.
 * ========================================================= */

if ( ! function_exists( 'avozova_get_breadcrumb_css' ) ) {

    /**
     * Build Breadcrumb dynamic CSS.
     *
     * @return string
     */
    function avozova_get_breadcrumb_css() {

        $wrapper = '.avozova-breadcrumb';
        $outer   = '.avozova-breadcrumb-bar,.avozova-breadcrumb--before-title';
        $links   = '.avozova-breadcrumb a';
        $hover   = '.avozova-breadcrumb a:hover,.avozova-breadcrumb a:focus';
        $sep     = '.avozova-breadcrumb-separator';

        $bg_color    = sanitize_hex_color( get_theme_mod( 'avozova_breadcrumb_bg_color', '' ) );
        $text_color  = sanitize_hex_color( get_theme_mod( 'avozova_breadcrumb_text_color', '#333333' ) );
        $link_color  = sanitize_hex_color( get_theme_mod( 'avozova_breadcrumb_link_color', '' ) );
        $hover_color = sanitize_hex_color( get_theme_mod( 'avozova_breadcrumb_link_hover_color', '' ) );
        $sep_color   = sanitize_hex_color( get_theme_mod( 'avozova_breadcrumb_separator_color', '' ) );
        $font_size   = absint( get_theme_mod( 'avozova_breadcrumb_font_size', 0 ) );
        $sep_space   = min( absint( get_theme_mod( 'avozova_breadcrumb_separator_spacing', 0 ) ), 50 );
        $alignment   = get_theme_mod( 'avozova_breadcrumb_alignment', 'left' );

        $css = '';

        // Background: the full-width bar (Inside / After), or the breadcrumb
        // itself for Before Title, which has no bar.
        if ( $bg_color ) {
            $css .= $outer . '{background-color:' . $bg_color . ';}';
        }

        // Wrapper: text color + font size + alignment.
        $wrapper_declarations = '';

        if ( $text_color ) {
            $wrapper_declarations .= 'color:' . $text_color . ';';
        }

        if ( $font_size > 0 ) {
            $wrapper_declarations .= 'font-size:' . min( $font_size, 100 ) . 'px;';
        }

        // The wrapper is a flex row, so alignment moves the items with
        // justify-content. 'left' is the stylesheet default: nothing to print.
        if ( 'center' === $alignment ) {
            $wrapper_declarations .= 'justify-content:center;text-align:center;';
        } elseif ( 'right' === $alignment ) {
            $wrapper_declarations .= 'justify-content:flex-end;text-align:right;';
        }

        if ( '' !== $wrapper_declarations ) {
            $css .= $wrapper . '{' . $wrapper_declarations . '}';
        }

        // Padding.
        $css .= avozova_breadcrumb_spacing_css( $wrapper );

        // Margin. Applied to the OUTER element
        // (the bar, or the breadcrumb itself for Before Title), so the
        // margin sits outside the background color.
        $css .= avozova_breadcrumb_spacing_css(
            $outer,
            'avozova_breadcrumb_margin',
            'margin',
            true
        );

        // Border Width. Applied to the OUTER element, so the border
        // wraps the background. Empty = no border of its own.
        $css .= avozova_breadcrumb_border_css( $outer, 'avozova_breadcrumb_border_width' );

        // Border Radius. Applied to the OUTER element, so the background
        // and the border are rounded together.
        $css .= avozova_breadcrumb_radius_css( $outer, 'avozova_breadcrumb_border_radius' );

        // Links.
        if ( $link_color ) {
            $css .= $links . '{color:' . $link_color . ';}';
        }

        // Links on hover / keyboard focus.
        if ( $hover_color ) {
            $css .= $hover . '{color:' . $hover_color . ';}';
        }

        // Separator: color + space on its left and right.
        // Spacing 0 = theme default, so nothing is printed.
        $sep_declarations = '';

        if ( $sep_color ) {
            $sep_declarations .= 'color:' . $sep_color . ';';
        }

        if ( $sep_space > 0 ) {
            $sep_declarations .= 'margin-left:' . $sep_space . 'px;margin-right:' . $sep_space . 'px;';
        }

        if ( '' !== $sep_declarations ) {
            $css .= $sep . '{' . $sep_declarations . '}';
        }

        return $css;
    }
}


/* =========================================================
 * 3. BREADCRUMB CSS OUTPUT
 * ========================================================= */

if ( ! function_exists( 'avozova_breadcrumb_options_css' ) ) {

    /**
     * Print Breadcrumb dynamic CSS in <head>.
     *
     * @return void
     */
    function avozova_breadcrumb_options_css() {

        $css = avozova_get_breadcrumb_css();

        if ( '' === $css ) {
            return;
        }
        ?>

        <style type="text/css" id="avozova-breadcrumb-options-css-output">
            <?php echo $css; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- values sanitized in avozova_get_breadcrumb_css(). ?>
        </style>

        <?php
    }
}

add_action( 'wp_head', 'avozova_breadcrumb_options_css' );


/* =========================================================
 * 4. BREADCRUMB STATIC STYLESHEET
 * ---------------------------------------------------------
 * assets/css/avozova-breadcrumb.css holds the base layout.
 * It prints in <head> before the dynamic CSS above, so the
 * Customizer values win. If another file already enqueues
 * a Breadcrumb stylesheet, keep just one of them.
 *
 * The file name here must match the real file name in
 * assets/css/. If the file is called something else
 * (for example breadcrumb-options.css), change the path below
 * or rename the file, otherwise the stylesheet never loads.
 * ========================================================= */

if ( ! function_exists( 'avozova_enqueue_breadcrumb_styles' ) ) {

    /**
     * Enqueue Breadcrumb front-end stylesheet.
     *
     * @return void
     */
    function avozova_enqueue_breadcrumb_styles() {

        $relative_path = 'assets/css/avozova-breadcrumb.css';
        $file_path     = get_theme_file_path( $relative_path );

        if ( ! file_exists( $file_path ) ) {
            return;
        }

        wp_enqueue_style(
            'avozova-breadcrumb',
            get_theme_file_uri( $relative_path ),
            array(),
            (string) filemtime( $file_path )
        );
    }
}

add_action( 'wp_enqueue_scripts', 'avozova_enqueue_breadcrumb_styles' );