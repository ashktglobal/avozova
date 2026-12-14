<?php
/**
 * File: inc/dynamic-css/header/off-canvas/off-canvas.php
 *
 * Avozova Theme - Off Canvas Dynamic CSS
 *
 * Generates dynamic CSS from the Off Canvas Customizer settings of the theme.
 *
 * Customizer:
 * inc/customizer/header/off-canvas.php
 *
 * Frontend stylesheet handle:
 * avozova-off-canvas
 *
 * Supported opening styles:
 * - slide-right
 * - slide-left
 * - full-screen
 * - dropdown
 * - fade
 *
 * Panel title:
 * - Title Color prints the variable --avozova-oc-title-color.
 *
 * Pro settings: the CSS of the Pro settings (Overlay Opacity, panel size and
 * spacing, animation, menu and close button) is printed by the Avozova Pro
 * plugin (inc/dynamic-css/header/off-canvas.php in the plugin). The helper
 * functions of this file (avozova_off_canvas_*) are shared with the plugin.
 *
 * Element boxes: the CSS of the boxes (.avozova-off-canvas__item) is printed
 * by inc/dynamic-css/header/off-canvas/off-canvas-boxes.php, not here. That file
 * uses the helper functions of this file.
 *
 * Responsive behaviour:
 * - Mobile and tablet (up to 1024px): the full-viewport layout, margin 0 and
 *   radius 0 come from assets/css/off-canvas.css (section 14).
 *
 * @package Avozova_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}


/* =========================================================
 * 1. HELPERS
 * ========================================================= */

/**
 * Convert a hex color to an "r,g,b" string.
 *
 * @param string $hex Hex color (#fff or #ffffff).
 * @return string
 */
if ( ! function_exists( 'avozova_off_canvas_hex_to_rgb' ) ) {

    function avozova_off_canvas_hex_to_rgb( $hex ) {

        $hex = ltrim( (string) $hex, '#' );

        if ( 3 === strlen( $hex ) ) {
            $hex = $hex[0] . $hex[0]
                . $hex[1] . $hex[1]
                . $hex[2] . $hex[2];
        }

        if ( 6 !== strlen( $hex ) || ! ctype_xdigit( $hex ) ) {
            return '0,0,0';
        }

        return hexdec( substr( $hex, 0, 2 ) ) . ','
            . hexdec( substr( $hex, 2, 2 ) ) . ','
            . hexdec( substr( $hex, 4, 2 ) );
    }
}


/**
 * Format a number for CSS using a dot decimal separator.
 *
 * @param float|int|string $number Numeric value.
 * @return string
 */
if ( ! function_exists( 'avozova_off_canvas_format_number' ) ) {

    function avozova_off_canvas_format_number( $number ) {

        $formatted = number_format( (float) $number, 4, '.', '' );
        $formatted = rtrim( rtrim( $formatted, '0' ), '.' );

        if ( '' === $formatted || '-0' === $formatted ) {
            return '0';
        }

        return $formatted;
    }
}


/**
 * Resolve a Customizer color value.
 *
 * Supports valid values accepted by the theme color sanitizer.
 *
 * @param string $mod     Theme modification ID.
 * @param string $default Fallback color.
 * @return string
 */
if ( ! function_exists( 'avozova_off_canvas_resolve_color' ) ) {

    function avozova_off_canvas_resolve_color( $mod, $default ) {

        $value = get_theme_mod( $mod, $default );

        /* No color chosen: stay empty so the theme tokens (and Night Mode) apply. */
        if ( ! is_string( $value ) || '' === trim( $value ) ) {
            return $default;
        }

        if ( function_exists( 'avozova_sanitize_color_val' ) ) {
            $color = avozova_sanitize_color_val( $value );
        } else {
            $color = sanitize_hex_color( $value );
        }

        return is_string( $color ) && '' !== $color
            ? $color
            : $default;
    }
}


/**
 * Read and validate the Off Canvas opening style.
 *
 * The renderer is responsible for adding the corresponding modifier
 * class to the Off Canvas markup.
 *
 * @return string
 */
if ( ! function_exists( 'avozova_off_canvas_get_opening_style' ) ) {

    function avozova_off_canvas_get_opening_style() {

        $style = get_theme_mod(
            'avozova_off_canvas_opening_style',
            'slide-right'
        );

        $allowed_styles = array(
            'slide-right',
            'slide-left',
            'full-screen',
            'dropdown',
            'fade',
        );

        return in_array( $style, $allowed_styles, true )
            ? $style
            : 'slide-right';
    }
}


/**
 * Read a Dimensions control value.
 *
 * Expected structure:
 * array(
 *     'top'    => '0',
 *     'right'  => '0',
 *     'bottom' => '0',
 *     'left'   => '0',
 *     'unit'   => 'px',
 * )
 *
 * Returns null when the setting has not been saved.
 *
 * Shared with the Avozova Pro plugin (panel padding, margin, radius).
 *
 * @param string $setting_id Theme modification ID.
 * @return array|null
 */
if ( ! function_exists( 'avozova_off_canvas_get_sides' ) ) {

    function avozova_off_canvas_get_sides( $setting_id ) {

        $value = get_theme_mod( $setting_id, null );

        if ( is_string( $value ) ) {
            $decoded = json_decode( $value, true );

            if ( is_array( $decoded ) ) {
                $value = $decoded;
            }
        }

        if ( ! is_array( $value ) || empty( $value ) ) {
            return null;
        }

        $unit = isset( $value['unit'] )
            ? (string) $value['unit']
            : 'px';

        if ( ! in_array( $unit, array( 'px', 'em', 'rem', '%' ), true ) ) {
            $unit = 'px';
        }

        $sides = array();

        foreach ( array( 'top', 'right', 'bottom', 'left' ) as $side ) {

            $side_value = isset( $value[ $side ] )
                ? trim( (string) $value[ $side ] )
                : '';

            if ( '' === $side_value || ! is_numeric( $side_value ) ) {
                $side_value = '0';
            }

            $sides[ $side ] = avozova_off_canvas_format_number(
                $side_value
            ) . $unit;
        }

        return $sides;
    }
}


/**
 * Read a Dimensions control value side by side.
 *
 * Unlike avozova_off_canvas_get_sides(), an empty side is skipped
 * (it keeps the theme default), so only the sides the user filled in
 * are returned, each with its unit (for example 'top' => '12px').
 *
 * @param string $setting_id Theme modification ID.
 * @return array
 */
if ( ! function_exists( 'avozova_off_canvas_get_filled_sides' ) ) {

    function avozova_off_canvas_get_filled_sides( $setting_id ) {

        $value = get_theme_mod( $setting_id, array() );

        if ( is_string( $value ) ) {
            $decoded = json_decode( $value, true );

            if ( is_array( $decoded ) ) {
                $value = $decoded;
            }
        }

        if ( ! is_array( $value ) ) {
            return array();
        }

        $unit = isset( $value['unit'] )
            ? (string) $value['unit']
            : 'px';

        if ( ! in_array( $unit, array( 'px', 'em', 'rem', '%' ), true ) ) {
            $unit = 'px';
        }

        $sides = array();

        foreach ( array( 'top', 'right', 'bottom', 'left' ) as $side ) {

            $side_value = isset( $value[ $side ] )
                ? trim( (string) $value[ $side ] )
                : '';

            if ( '' === $side_value || ! is_numeric( $side_value ) ) {
                continue;
            }

            $sides[ $side ] = avozova_off_canvas_format_number(
                $side_value
            ) . $unit;
        }

        return $sides;
    }
}


/**
 * Read a number setting. Returns null when it was never saved, so the
 * default of off-canvas.css stays in charge. The value is kept inside min/max.
 *
 * @param string $setting_id Theme modification ID.
 * @param float  $min        Smallest allowed value.
 * @param float  $max        Largest allowed value.
 * @return float|null
 */
if ( ! function_exists( 'avozova_off_canvas_get_number' ) ) {

    function avozova_off_canvas_get_number( $setting_id, $min, $max ) {

        $value = get_theme_mod( $setting_id, null );

        if ( null === $value || '' === $value || ! is_numeric( $value ) ) {
            return null;
        }

        return min( $max, max( $min, (float) $value ) );
    }
}


/**
 * One CSS variable declaration from a number setting ('' when not saved).
 *
 * @param string $setting_id Theme modification ID.
 * @param string $var_name   CSS variable name.
 * @param float  $min        Smallest allowed value.
 * @param float  $max        Largest allowed value.
 * @param string $unit       CSS unit.
 * @return string
 */
if ( ! function_exists( 'avozova_off_canvas_number_var' ) ) {

    function avozova_off_canvas_number_var( $setting_id, $var_name, $min, $max, $unit ) {

        $number = avozova_off_canvas_get_number( $setting_id, $min, $max );

        return null === $number
            ? ''
            : $var_name . ':' . avozova_off_canvas_format_number( $number ) . $unit . ';';
    }
}


/**
 * One CSS variable declaration from a color setting ('' when not chosen).
 *
 * @param string $setting_id Theme modification ID.
 * @param string $var_name   CSS variable name.
 * @return string
 */
if ( ! function_exists( 'avozova_off_canvas_color_var' ) ) {

    function avozova_off_canvas_color_var( $setting_id, $var_name ) {

        $color = avozova_off_canvas_resolve_color( $setting_id, '' );

        return '' === $color ? '' : $var_name . ':' . $color . ';';
    }
}


/**
 * A select setting: the saved value when it is in the allowed list.
 *
 * @param string $setting_id Theme modification ID.
 * @param array  $allowed    Allowed values.
 * @param string $default    Value used when nothing valid is saved.
 * @return string
 */
if ( ! function_exists( 'avozova_off_canvas_get_choice' ) ) {

    function avozova_off_canvas_get_choice( $setting_id, $allowed, $default ) {

        $value = get_theme_mod( $setting_id, $default );

        return in_array( $value, $allowed, true ) ? $value : $default;
    }
}


/* =========================================================
 * 2. DYNAMIC CSS GENERATOR
 * ========================================================= */

/**
 * Generate Off Canvas dynamic CSS.
 *
 * @return string
 */
if ( ! function_exists( 'avozova_generate_off_canvas_css' ) ) {

    function avozova_generate_off_canvas_css() {

        /* -------------------------------------------------
         * 2.1 COLORS AND OVERLAY
         * ------------------------------------------------- */

        /*
         * Colors: an empty value means "not chosen in the Customizer".
         * Then no variable is printed, and off-canvas.css falls back to
         * the theme tokens (--avozova-color-surface / -text / -heading),
         * so Night Mode and the theme colors also reach the drawer.
         */
        $bg = avozova_off_canvas_resolve_color(
            'avozova_off_canvas_bg_color',
            ''
        );

        $text = avozova_off_canvas_resolve_color(
            'avozova_off_canvas_text_color',
            ''
        );

        $title_color = avozova_off_canvas_resolve_color(
            'avozova_off_canvas_title_color',
            ''
        );

        $overlay = avozova_off_canvas_resolve_color(
            'avozova_off_canvas_overlay_color',
            ''
        );

        /*
         * Overlay Opacity is a Pro setting. The theme always uses the
         * default (50%). When Avozova Pro has a saved opacity, the plugin
         * prints --avozova-oc-overlay again after this CSS, and that wins.
         */
        $opacity = 50 / 100;

        if ( '' !== $overlay && sanitize_hex_color( $overlay ) ) {

            $overlay_css = 'rgba('
                . avozova_off_canvas_hex_to_rgb( $overlay )
                . ','
                . avozova_off_canvas_format_number( $opacity )
                . ')';

        } else {

            /* No overlay color chosen: use the theme heading color. */
            $overlay_base = ( '' !== $overlay )
                ? $overlay
                : 'var(--avozova-color-heading)';

            $overlay_css = 'color-mix(in srgb, '
                . $overlay_base
                . ' '
                . round( $opacity * 100 )
                . '%, transparent)';
        }

        $vars = '';

        if ( '' !== $bg ) {
            $vars .= '--avozova-oc-bg:' . $bg . ';';
        }

        if ( '' !== $text ) {
            $vars .= '--avozova-oc-text:' . $text . ';';
        }

        /* Panel title color (empty = the title follows the drawer text color). */
        if ( '' !== $title_color ) {
            $vars .= '--avozova-oc-title-color:' . $title_color . ';';
        }

        $vars .= '--avozova-oc-overlay:' . $overlay_css . ';';

        $css = ':root{' . $vars . '}';


        /* -------------------------------------------------
         * 2.2 OPENING STYLE
         * ------------------------------------------------- */

        /*
         * Validate the selected style so invalid saved values
         * never become an accepted Off Canvas configuration.
         *
         * The renderer and frontend stylesheet handle the
         * modifier class and its actual animation.
         */
        $opening_style = avozova_off_canvas_get_opening_style();

        /*
         * Animation rules remain in the frontend stylesheet.
         */


        /* -------------------------------------------------
         * 2.3 CONTENT ALIGNMENT
         * ------------------------------------------------- */

        $align = get_theme_mod(
            'avozova_off_canvas_content_align',
            'left'
        );

        $align = in_array(
            $align,
            array( 'left', 'center', 'right' ),
            true
        ) ? $align : 'left';

        $flex_map = array(
            'left'   => 'flex-start',
            'center' => 'center',
            'right'  => 'flex-end',
        );

        $css .= '.avozova-off-canvas__content{';
        $css .= 'text-align:' . $align . ';';
        $css .= '}';

        $css .= '.avozova-off-canvas__content > *{';
        $css .= 'text-align:' . $align . ';';
        $css .= 'justify-content:' . $flex_map[ $align ] . ';';
        $css .= '}';

        $css .= '.avozova-off-canvas__contact{';
        $css .= 'align-items:' . $flex_map[ $align ] . ';';
        $css .= '}';

        /*
         * Menu items that have a submenu are flex rows (text + arrow).
         * The frontend stylesheet puts the arrow at the far edge for
         * Left alignment (space-between). For Center and Right the row
         * follows the chosen alignment, so the text stays aligned.
         */
        if ( 'left' !== $align ) {
            $css .= '.avozova-off-canvas__navigation-list li.menu-item-has-children > a{';
            $css .= 'justify-content:' . $flex_map[ $align ] . ';';
            $css .= '}';
        }

        return $css;
    }
}


/* =========================================================
 * 3. ATTACH DYNAMIC CSS
 * ========================================================= */

/**
 * Attach generated CSS to the existing Off Canvas stylesheet.
 *
 * Important:
 * The stylesheet must be enqueued using the same handle:
 * avozova-off-canvas
 */
if ( ! function_exists( 'avozova_print_off_canvas_dynamic_css' ) ) {

    function avozova_print_off_canvas_dynamic_css() {

        if ( ! wp_style_is( 'avozova-off-canvas', 'enqueued' ) ) {
            return;
        }

        wp_add_inline_style(
            'avozova-off-canvas',
            avozova_generate_off_canvas_css()
        );
    }
}

/*
 * Priority 20 allows the stylesheet to be enqueued before
 * the generated CSS is attached.
 */
add_action(
    'wp_enqueue_scripts',
    'avozova_print_off_canvas_dynamic_css',
    20
);