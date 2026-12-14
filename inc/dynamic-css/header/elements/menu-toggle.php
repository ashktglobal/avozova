<?php
/**
 * File: inc/dynamic-css/header/elements/menu-toggle.php
 *
 * Avozova Theme - Dynamic CSS
 *
 * One place for all CSS that is generated from Customizer settings.
 * Element files (header-html.php, header-menu-toggle.php, ...) only hold
 * render code, sanitize callbacks and Customizer controls.
 *
 * How it works:
 *  1. Every element has one section function that RETURNS a CSS string
 *     (it never echoes). Sections are listed in avozova_dynamic_css_get_sections().
 *  2. avozova_dynamic_css_print() joins all sections and prints ONE <style> tag in wp_head.
 *  3. Shared helpers (box model, border width, border radius, device visibility)
 *     are reused by every section.
 *
 * Add a new element:
 *  - write function avozova_dynamic_css_{element}() that returns a CSS string, and
 *  - add it to avozova_dynamic_css_get_sections() (or use the avozova_dynamic_css_sections filter).
 *
 * Every value that reaches the CSS must come from a sanitize function of the
 * element (whitelist / clamp), never from raw get_theme_mod().
 *
 * @package Avozova_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/* =========================================================
 * 1. ENGINE
 * ========================================================= */

if ( ! function_exists( 'avozova_dynamic_css_get_sections' ) ) {

    /**
     * Section id => callback that returns a CSS string.
     *
     * @return array
     */
    function avozova_dynamic_css_get_sections() {

        $sections = array(
            'header-html' => 'avozova_dynamic_css_header_html',
            'menu-toggle' => 'avozova_dynamic_css_menu_toggle',
        );

        return apply_filters( 'avozova_dynamic_css_sections', $sections );
    }
}

if ( ! function_exists( 'avozova_dynamic_css_build' ) ) {

    /**
     * Joins the CSS of all sections. A broken or missing section is skipped,
     * it can never stop the other sections.
     *
     * @return string
     */
    function avozova_dynamic_css_build() {

        $css = '';

        foreach ( avozova_dynamic_css_get_sections() as $callback ) {

            if ( ! is_callable( $callback ) ) {
                continue;
            }

            $part = (string) call_user_func( $callback );

            if ( '' === trim( $part ) ) {
                continue;
            }

            $css .= $part . "\n";
        }

        return $css;
    }
}

if ( ! function_exists( 'avozova_dynamic_css_print' ) ) {

    function avozova_dynamic_css_print() {

        $css = avozova_dynamic_css_build();

        if ( '' === trim( $css ) ) {
            return;
        }

        /* Every value is whitelisted in the section functions; tags are stripped as a last safety net. */
        echo '<style id="avozova-dynamic-css">' . "\n" . wp_strip_all_tags( $css ) . '</style>' . "\n";
    }
}

add_action( 'wp_head', 'avozova_dynamic_css_print', 100 );


/* =========================================================
 * 2. SHARED HELPERS
 * ========================================================= */

if ( ! function_exists( 'avozova_dynamic_css_box' ) ) {

    /**
     * margin-* / padding-* declarations from an ALREADY CLEANED dimensions array
     * (top, right, bottom, left, unit).
     *
     * @param array  $box      Output of the element's clean_dimensions function.
     * @param string $property 'padding' or 'margin'.
     * @return string
     */
    function avozova_dynamic_css_box( $box, $property ) {

        if ( empty( $box ) || ! is_array( $box ) || ! isset( $box['unit'] ) ) {
            return '';
        }

        $css = '';

        foreach ( array( 'top', 'right', 'bottom', 'left' ) as $side ) {
            if ( isset( $box[ $side ] ) && '' !== $box[ $side ] ) {
                $css .= $property . '-' . $side . ':' . $box[ $side ] . $box['unit'] . ';';
            }
        }

        return $css;
    }
}

if ( ! function_exists( 'avozova_dynamic_css_border_width' ) ) {

    /**
     * Per-side border declarations from an ALREADY CLEANED dimensions array
     * (top, right, bottom, left, unit).
     *
     * Only sides with a value are printed. For each of those sides the style
     * (solid), the width and the colour are printed, so a side that is not set
     * is never affected (no accidental default "medium" border).
     * '0' is a real value (border removed on that side). An empty side prints nothing.
     *
     * @param array  $box   Output of the element's border width sanitize function.
     * @param string $color Hex colour. Empty string = currentColor.
     * @return string
     */
    function avozova_dynamic_css_border_width( $box, $color = '' ) {

        if ( empty( $box ) || ! is_array( $box ) || ! isset( $box['unit'] ) ) {
            return '';
        }

        $color = ( '' !== (string) $color ) ? $color : 'currentColor';
        $css   = '';

        foreach ( array( 'top', 'right', 'bottom', 'left' ) as $side ) {
            if ( isset( $box[ $side ] ) && '' !== $box[ $side ] ) {
                $css .= 'border-' . $side . '-style:solid;';
                $css .= 'border-' . $side . '-width:' . $box[ $side ] . $box['unit'] . ';';
                $css .= 'border-' . $side . '-color:' . $color . ';';
            }
        }

        return $css;
    }
}

if ( ! function_exists( 'avozova_dynamic_css_border_radius' ) ) {

    /**
     * Per-corner border-radius declarations from an ALREADY CLEANED dimensions array.
     * The four fields follow the CSS corner order:
     *  top = top-left, right = top-right, bottom = bottom-right, left = bottom-left.
     *
     * Only corners with a value are printed (an empty corner = the preset decides).
     * '0' is a real value (square corner).
     *
     * @param array $box Output of the element's border radius sanitize function.
     * @return string
     */
    function avozova_dynamic_css_border_radius( $box ) {

        if ( empty( $box ) || ! is_array( $box ) || ! isset( $box['unit'] ) ) {
            return '';
        }

        $corners = array(
            'top'    => 'border-top-left-radius',
            'right'  => 'border-top-right-radius',
            'bottom' => 'border-bottom-right-radius',
            'left'   => 'border-bottom-left-radius',
        );

        $css = '';

        foreach ( $corners as $field => $property ) {
            if ( isset( $box[ $field ] ) && '' !== $box[ $field ] ) {
                $css .= $property . ':' . $box[ $field ] . $box['unit'] . ';';
            }
        }

        return $css;
    }
}

if ( ! function_exists( 'avozova_dynamic_css_visibility' ) ) {

    /**
     * Device visibility CSS: selected devices stay visible, the others get display:none.
     * Same breakpoints as the theme's device visibility engine:
     * desktop >= 1025px, tablet 768-1024px, mobile <= 767px.
     *
     * Requires avozova_get_active_visibility_devices() (device visibility file).
     * An empty saved value means "hidden everywhere".
     *
     * @param string $selector   CSS selector of the element.
     * @param string $setting_id Visibility setting id.
     * @param string $default    Default value of the setting.
     * @return string
     */
    function avozova_dynamic_css_visibility( $selector, $setting_id, $default = 'desktop,tablet,mobile' ) {

        if ( ! function_exists( 'avozova_get_active_visibility_devices' ) ) {
            return '';
        }

        $saved_value    = get_theme_mod( $setting_id, $default );
        $active_devices = avozova_get_active_visibility_devices( $saved_value, 'desktop' );
        $css            = '';

        if ( ! in_array( 'desktop', $active_devices, true ) ) {
            $css .= '@media screen and (min-width:1025px){' . $selector . '{display:none !important;}}';
        }

        if ( ! in_array( 'tablet', $active_devices, true ) ) {
            $css .= '@media screen and (min-width:768px) and (max-width:1024px){' . $selector . '{display:none !important;}}';
        }

        if ( ! in_array( 'mobile', $active_devices, true ) ) {
            $css .= '@media screen and (max-width:767px){' . $selector . '{display:none !important;}}';
        }

        return $css;
    }
}


/* =========================================================
 * 3. SECTION: HEADER HTML / TEXT
 *    Uses from header-html.php: avozova_header_html_should_output(),
 *    avozova_header_html_clean_dimensions(), avozova_sanitize_header_html_*()
 * ========================================================= */

if ( ! function_exists( 'avozova_dynamic_css_header_html' ) ) {

    function avozova_dynamic_css_header_html() {

        if (
            ! function_exists( 'avozova_header_html_should_output' ) ||
            ! function_exists( 'avozova_header_html_clean_dimensions' ) ||
            ! avozova_header_html_should_output()
        ) {
            return '';
        }

        $wrapper   = '.avozova-header-html';
        $inner     = $wrapper . ' :where(p,li,blockquote)';
        $inner_all = $wrapper . ' :where(p,h1,h2,h3,h4,h5,h6,li,blockquote)';
        $css       = '';

        /* No extra space above the first and below the last block of the content */
        $css .= $wrapper . ' > :first-child{margin-top:0;}';
        $css .= $wrapper . ' > :last-child{margin-bottom:0;}';

        /* Placeholder style (Customizer preview only) */
        if ( is_customize_preview() ) {
            $css .= $wrapper . '.avozova-header-html--empty{outline:1px dashed #8c8f94;outline-offset:2px;padding:6px 10px;opacity:.7;font-style:italic;}';
        }

        /* ---------- Wrapper declarations ---------- */
        $rules = '';

        $text_color = sanitize_hex_color( (string) get_theme_mod( 'avozova_header_html_color', '' ) );
        if ( $text_color ) {
            $rules .= 'color:' . $text_color . ';';
        }

        $font_size_desktop = (int) avozova_sanitize_header_html_font_size( get_theme_mod( 'avozova_header_html_font_size', '' ) );
        $font_size_tablet  = (int) avozova_sanitize_header_html_font_size( get_theme_mod( 'avozova_header_html_font_size_tablet', '' ) );
        $font_size_mobile  = (int) avozova_sanitize_header_html_font_size( get_theme_mod( 'avozova_header_html_font_size_mobile', '' ) );

        if ( $font_size_desktop > 0 ) {
            $rules .= 'font-size:' . $font_size_desktop . 'px;';
        }

        $font_weight = avozova_sanitize_header_html_font_weight( get_theme_mod( 'avozova_header_html_font_weight', '' ) );
        if ( '' !== $font_weight ) {
            $rules .= 'font-weight:' . $font_weight . ';';
        }

        $line_height = avozova_sanitize_header_html_line_height( get_theme_mod( 'avozova_header_html_line_height', '' ) );
        if ( '' !== $line_height ) {
            $rules .= 'line-height:' . $line_height . ';';
        }

        $background = sanitize_hex_color( (string) get_theme_mod( 'avozova_header_html_bg_color', '' ) );
        if ( $background ) {
            $rules .= 'background-color:' . $background . ';';
        }

        $rules .= avozova_dynamic_css_box( avozova_header_html_clean_dimensions( get_theme_mod( 'avozova_header_html_padding', array() ), false ), 'padding' );
        $rules .= avozova_dynamic_css_box( avozova_header_html_clean_dimensions( get_theme_mod( 'avozova_header_html_margin', array() ), true ), 'margin' );

        /* Border: printed only when a style and a width are chosen */
        $border_style = avozova_sanitize_header_html_border_style( get_theme_mod( 'avozova_header_html_border_style', '' ) );
        $border_width = (int) avozova_sanitize_header_html_border_width( get_theme_mod( 'avozova_header_html_border_width', '' ) );
        if ( '' !== $border_style && $border_width > 0 ) {
            $border_color = sanitize_hex_color( (string) get_theme_mod( 'avozova_header_html_border_color', '' ) );
            $rules       .= 'border-style:' . $border_style . ';';
            $rules       .= 'border-width:' . $border_width . 'px;';
            $rules       .= 'border-color:' . ( $border_color ? $border_color : 'currentColor' ) . ';';
        }

        $border_radius = (int) avozova_sanitize_header_html_border_radius( get_theme_mod( 'avozova_header_html_border_radius', '' ) );
        if ( $border_radius > 0 ) {
            $rules .= 'border-radius:' . $border_radius . 'px;';
        }

        if ( '' !== $rules ) {
            $css .= $wrapper . '{' . $rules . '}';
        }

        /* ---------- Inner tags must follow the wrapper settings (theme CSS can override them) ---------- */
        if ( $text_color ) {
            $css .= $inner_all . '{color:inherit;}';
        }

        /*
         * Headings (h1-h6) are intentionally NOT forced to inherit font-size,
         * font-weight and line-height, so their natural hierarchy is kept.
         * Colour is the only property that also applies to headings.
         */
        $inherit = '';
        if ( $font_size_desktop > 0 || $font_size_tablet > 0 || $font_size_mobile > 0 ) {
            $inherit .= 'font-size:inherit;';
        }
        if ( '' !== $font_weight ) {
            $inherit .= 'font-weight:inherit;';
        }
        if ( '' !== $line_height ) {
            $inherit .= 'line-height:inherit;';
        }
        if ( '' !== $inherit ) {
            $css .= $inner . '{' . $inherit . '}';
        }

        /* ---------- Responsive font size (desktop value is the base above) ---------- */
        if ( $font_size_tablet > 0 ) {
            $css .= '@media screen and (max-width:1024px){' . $wrapper . '{font-size:' . $font_size_tablet . 'px;}}';
        }

        if ( $font_size_mobile > 0 ) {
            $css .= '@media screen and (max-width:767px){' . $wrapper . '{font-size:' . $font_size_mobile . 'px;}}';
        }

        /* ---------- Links (doubled class = higher specificity than typical theme link rules) ---------- */
        $link_selector = $wrapper . $wrapper . ' a';

        $link_color = sanitize_hex_color( (string) get_theme_mod( 'avozova_header_html_link_color', '' ) );
        if ( $link_color ) {
            $css .= $link_selector . '{color:' . $link_color . ';}';
        }

        $link_hover_color = sanitize_hex_color( (string) get_theme_mod( 'avozova_header_html_link_hover_color', '' ) );
        if ( $link_hover_color ) {
            $css .= $link_selector . ':hover{color:' . $link_hover_color . ';}';
        }

        /* ---------- Visibility ---------- */
        $css .= avozova_dynamic_css_visibility( $wrapper, 'avozova_header_html_visibility' );

        return $css;
    }
}


/* =========================================================
 * 4. SECTION: MENU TOGGLE
 *    Uses from header-menu-toggle.php: avozova_menu_toggle_get_presets(),
 *    avozova_menu_toggle_clean_dimensions(), avozova_sanitize_menu_toggle_*()
 *
 *    Padding, Margin, Border Width and Border Radius are dimensions arrays
 *    (top, right, bottom, left, unit, linked) from AVOZOVA_Dimensions_Control.
 *
 *    Order: base -> active preset -> open animation -> design settings
 *    -> hover -> visibility. Later rules win, so user settings always
 *    override the preset defaults.
 * ========================================================= */

if ( ! function_exists( 'avozova_dynamic_css_menu_toggle' ) ) {

    function avozova_dynamic_css_menu_toggle() {

        if (
            ! function_exists( 'avozova_menu_toggle_get_presets' ) ||
            ! function_exists( 'avozova_menu_toggle_clean_dimensions' )
        ) {
            return '';
        }

        $style   = avozova_sanitize_menu_toggle_style( get_theme_mod( 'avozova_menu_toggle_style', 'classic' ) );
        $presets = avozova_menu_toggle_get_presets();
        $preset  = $presets[ $style ];
        $base    = '.avozova-menu-toggle';
        $icon    = $base . ' .avozova-menu-icon';
        $css     = '';

        /* ---------- Variables ---------- */
        $size       = avozova_sanitize_menu_toggle_size( get_theme_mod( 'avozova_menu_toggle_size', 18 ) );
        $bar        = avozova_sanitize_menu_toggle_bar( get_theme_mod( 'avozova_menu_toggle_bar', 2 ) );
        $gap        = avozova_sanitize_menu_toggle_gap( get_theme_mod( 'avozova_menu_toggle_gap', 4 ) );
        $label_size = avozova_sanitize_menu_toggle_label_size( get_theme_mod( 'avozova_menu_toggle_label_size', 14 ) );

        /*
         * ---------- Base ----------
         * The box itself (42px size, border, radius, colours, hover) comes from the theme's
         * button CSS and is NOT repeated here. Only what the theme CSS does not define:
         * the variables, the three lines and the label.
         */
        $css .= $base . '{--avozova-tg-size:' . $size . 'px;--avozova-tg-bar:' . $bar . 'px;--avozova-tg-gap:' . $gap . 'px;--avozova-tg-label:' . $label_size . 'px;}';
        $css .= $base . ':focus-visible{outline:2px solid var(--avozova-color-primary,currentColor);outline-offset:2px;}';
        $css .= $icon . '{position:relative;display:block;flex:none;width:var(--avozova-tg-size);height:calc(var(--avozova-tg-bar) * 3 + var(--avozova-tg-gap) * 2);}';
        $css .= $icon . ' i{position:absolute;left:0;display:block;width:100%;height:var(--avozova-tg-bar);background-color:currentColor;border-radius:var(--avozova-tg-bar);'
              . 'transition:transform .25s ease,top .25s ease,opacity .2s ease,width .25s ease;}';
        $css .= $icon . ' i:nth-child(1){top:0;}';
        $css .= $icon . ' i:nth-child(2){top:calc(var(--avozova-tg-bar) + var(--avozova-tg-gap));}';
        $css .= $icon . ' i:nth-child(3){top:calc((var(--avozova-tg-bar) + var(--avozova-tg-gap)) * 2);}';
        $css .= $base . ' .avozova-menu-label{font-size:var(--avozova-tg-label);font-weight:600;line-height:1;}';

        /* ---------- Active preset only ---------- */
        if ( ! empty( $preset['css'] ) ) {
            $css .= str_replace( '{b}', '.avozova-menu-toggle--' . $style, $preset['css'] );
        }

        /* ---------- Open animation (X). The class is only added for presets that support it. ---------- */
        if ( avozova_sanitize_menu_toggle_checkbox( get_theme_mod( 'avozova_menu_toggle_open_x', 0 ) ) ) {
            $centre = 'calc(var(--avozova-tg-bar) + var(--avozova-tg-gap))';

            foreach ( array( '[aria-expanded="true"]', '.is-active' ) as $state ) {
                $open = '.avozova-menu-toggle--x' . $state . ' .avozova-menu-icon i';
                $css .= $open . ':nth-child(1){top:' . $centre . ';width:100%;transform:rotate(45deg);}';
                $css .= $open . ':nth-child(2){opacity:0;}';
                $css .= $open . ':nth-child(3){top:' . $centre . ';width:100%;transform:rotate(-45deg);}';
            }
        }

        /* ---------- Design settings (override the preset) ---------- */
        $rules = '';

        $color = sanitize_hex_color( (string) get_theme_mod( 'avozova_menu_toggle_color', '' ) );
        if ( $color ) {
            $rules .= 'color:' . $color . ';';
        }

        $background = sanitize_hex_color( (string) get_theme_mod( 'avozova_menu_toggle_bg_color', '' ) );
        if ( $background ) {
            $rules .= 'background-color:' . $background . ';';
        }

        $rules .= avozova_dynamic_css_box( avozova_menu_toggle_clean_dimensions( get_theme_mod( 'avozova_menu_toggle_padding', array() ), false ), 'padding' );
        $rules .= avozova_dynamic_css_box( avozova_menu_toggle_clean_dimensions( get_theme_mod( 'avozova_menu_toggle_margin', array() ), true ), 'margin' );

        /* Border width: per side (style + width + colour only for the sides that have a value) */
        $border_width = avozova_sanitize_menu_toggle_border_width( get_theme_mod( 'avozova_menu_toggle_border_width', array() ) );
        $border_color = sanitize_hex_color( (string) get_theme_mod( 'avozova_menu_toggle_border_color', '' ) );
        $rules       .= avozova_dynamic_css_border_width( $border_width, $border_color ? $border_color : '' );

        /* Border radius: per corner (empty corner = the preset decides) */
        $border_radius = avozova_sanitize_menu_toggle_border_radius( get_theme_mod( 'avozova_menu_toggle_border_radius', array() ) );
        $rules        .= avozova_dynamic_css_border_radius( $border_radius );

        if ( '' !== $rules ) {
            $css .= $base . '{' . $rules . '}';
        }

        /* ---------- Hover / keyboard focus ---------- */
        $hover_rules = '';

        $hover_color = sanitize_hex_color( (string) get_theme_mod( 'avozova_menu_toggle_hover_color', '' ) );
        if ( $hover_color ) {
            $hover_rules .= 'color:' . $hover_color . ';';
        }

        $hover_bg = sanitize_hex_color( (string) get_theme_mod( 'avozova_menu_toggle_bg_hover_color', '' ) );
        if ( $hover_bg ) {
            $hover_rules .= 'background-color:' . $hover_bg . ';';
        }

        if ( '' !== $hover_rules ) {
            $css .= $base . ':hover,' . $base . ':focus-visible{' . $hover_rules . '}';
        }

        /* ---------- Visibility ---------- */
        $css .= avozova_dynamic_css_visibility( $base, 'avozova_menu_toggle_visibility' );

        return $css;
    }
}